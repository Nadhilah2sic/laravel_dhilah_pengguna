<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    private const DRAFT = 'booking_draft';

    /* ------------------------------------------------------------------ *
     |  Wizard: Langkah 1 — Data hewan
     * ------------------------------------------------------------------ */
    public function createPet(Request $request)
    {
        // ?baru=1 memulai booking dari awal
        if ($request->boolean('baru')) {
            $request->session()->forget(self::DRAFT);
        }

        $pets = $request->user()->pets()->orderBy('name')->get();
        $draft = session(self::DRAFT, []);

        // ?hewan=ID memilih hewan tertentu (dari dashboard)
        if (
            $request->filled('hewan') &&
            ($pet = $pets->firstWhere('id', (int) $request->hewan))
        ) {
            $draft = array_merge($draft, [
                'pet_id' => $pet->id,
                'name' => $pet->name,
                'species' => $pet->species,
                'breed' => $pet->breed,
                'gender' => $pet->gender,
                'age' => $pet->age,
            ]);
        }

        return view('booking.step1', compact('pets', 'draft'));
    }

    public function storePet(Request $request)
    {
        $data = $request->validate([
            'pet_id' => [
                'nullable',
                Rule::exists('pets', 'id')
                    ->where('user_id', $request->user()->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', Rule::in(Pet::SPECIES)],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['Jantan', 'Betina'])],
            'age' => ['nullable', 'string', 'max:50'],
            'complaint' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'complaint.required' => 'Keluhan utama wajib diisi.',
        ]);

        $draft = array_merge(session(self::DRAFT, []), $data);

        $request->session()->put(self::DRAFT, $draft);

        return redirect()->route('booking.schedule');
    }

    /* ------------------------------------------------------------------ *
     |  Wizard: Langkah 2 — Dokter & jadwal
     * ------------------------------------------------------------------ */
    public function schedule(Request $request)
    {
        $draft = session(self::DRAFT);

        if (! $draft || empty($draft['name'])) {
            return redirect()->route('booking.create');
        }

        $doctors = Doctor::active()
            ->with('schedules')
            ->withAvg('ratings', 'stars')
            ->get();

        return view('booking.step2', compact('draft', 'doctors'));
    }

    public function storeSchedule(Request $request)
    {
        if (! session(self::DRAFT)) {
            return redirect()->route('booking.create');
        }

        $data = $request->validate([
            'doctor_id' => [
                'required',
                Rule::exists('doctors', 'id')
                    ->where('is_active', true),
            ],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . now()->addDays(60)->toDateString(),
            ],
            'booking_time' => [
                'required',
                'date_format:H:i',
            ],
        ], [
            'doctor_id.required' => 'Pilih dokter terlebih dahulu.',
            'booking_date.required' => 'Pilih tanggal kunjungan.',
            'booking_date.after_or_equal' =>
                'Tanggal tidak boleh sebelum hari ini.',
            'booking_time.required' => 'Pilih jam kunjungan.',
        ]);

        $doctor = Doctor::findOrFail($data['doctor_id']);

        if (! in_array(
            $data['booking_time'],
            $doctor->availableSlots($data['booking_date']),
            true
        )) {
            throw ValidationException::withMessages([
                'booking_time' =>
                    'Jam tersebut tidak tersedia. Silakan pilih jam lain.',
            ]);
        }

        $request->session()->put(
            self::DRAFT,
            array_merge(session(self::DRAFT), $data)
        );

        return redirect()->route('booking.confirm');
    }

    /** Endpoint JSON untuk memuat jam kosong dokter. */
    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'doctor_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'ignore' => ['nullable', 'integer'],
        ]);

        $doctor = Doctor::active()->find($request->doctor_id);

        // 'ignore' hanya berlaku untuk booking milik pengguna sendiri
        // (saat mengubah booking).
        $ignore = $request->user()
            ->bookings()
            ->whereKey($request->integer('ignore'))
            ->value('id');

        return response()->json([
            'slots' => $doctor
                ? $doctor->availableSlots($request->date, $ignore)
                : [],
        ]);
    }

    /* ------------------------------------------------------------------ *
     |  Wizard: Langkah 3 — Konfirmasi
     * ------------------------------------------------------------------ */
    public function confirm()
    {
        $draft = session(self::DRAFT);

        if (! $draft || empty($draft['doctor_id'])) {
            return redirect()->route('booking.create');
        }

        $doctor = Doctor::findOrFail($draft['doctor_id']);

        $date = \Carbon\Carbon::parse($draft['booking_date'])
            ->locale('id')
            ->translatedFormat('l, j F Y');

        return view('booking.step3', compact('draft', 'doctor', 'date'));
    }

    /* ------------------------------------------------------------------ *
     |  Simpan booking + kirim ke ADMIN
     * ------------------------------------------------------------------ */
    public function store(Request $request)
    {
        $draft = session(self::DRAFT);

        if (! $draft || empty($draft['doctor_id'])) {
            return redirect()->route('booking.create');
        }

        $user = $request->user();

        try {
            $booking = DB::transaction(function () use ($draft, $user) {

                // Kunci baris dokter agar dua booking tidak mengambil jam yang sama.
                $doctor = Doctor::whereKey($draft['doctor_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! in_array(
                    $draft['booking_time'],
                    $doctor->availableSlots($draft['booking_date']),
                    true
                )) {
                    throw ValidationException::withMessages([
                        'booking_time' =>
                            'Maaf, jam tersebut baru saja diambil pemilik lain. Pilih jam lain.',
                    ]);
                }

                $petData = [
                    'name' => $draft['name'],
                    'species' => $draft['species'],
                    'breed' => $draft['breed'] ?? null,
                    'gender' => $draft['gender'] ?? null,
                    'age' => $draft['age'] ?? null,
                ];

                if (! empty($draft['pet_id'])) {
                    $pet = $user->pets()->findOrFail($draft['pet_id']);
                    $pet->update($petData);
                } else {
                    $pet = $user->pets()->create($petData);
                }

                // Simpan booking di database PENGGUNA.
                $booking = Booking::create([
                    'code' => Booking::generateCode(),
                    'user_id' => $user->id,
                    'pet_id' => $pet->id,
                    'doctor_id' => $doctor->id,
                    'booking_date' => $draft['booking_date'],
                    'booking_time' => $draft['booking_time'],
                    'complaint' => $draft['complaint'],
                    'notes' => $draft['notes'] ?? null,
                    'status' => 'pending',
                ]);

                /*
                 * ==========================================================
                 * KIRIM DATA BOOKING KE PROJECT ADMIN
                 * ==========================================================
                 *
                 * ADMIN_API_URL diambil dari .env Project Pengguna.
                 *
                 * Contoh:
                 * ADMIN_API_URL=http://127.0.0.1:8000/api
                 */
                $apiUrl = rtrim(
                    config('services.admin_api.url'),
                    '/'
                ) . '/bookings';

                $apiResponse = Http::timeout(10)
                    ->acceptJson()
                    ->post($apiUrl, [
                        'code' => $booking->code,
                        'user_id' => $booking->user_id,
                        'pet_id' => $booking->pet_id,
                        'doctor_id' => $booking->doctor_id,
                        'booking_date' =>
                            $booking->booking_date->format('Y-m-d'),
                        'booking_time' => $booking->booking_time,
                        'complaint' => $booking->complaint,
                        'notes' => $booking->notes,
                        'status' => $booking->status,
                    ]);

                /*
                 * Kalau Admin tidak berhasil menerima data,
                 * booking lokal juga tidak dianggap berhasil.
                 */
                if ($apiResponse->failed()) {
                    throw new \RuntimeException(
                        'Booking gagal dikirim ke aplikasi Admin.'
                    );
                }

                return $booking;
            });

        } catch (ValidationException $e) {

            // Kembali ke langkah 2 agar pengguna memilih jam lain.
            return redirect()
                ->route('booking.schedule')
                ->withErrors($e->errors());

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Booking gagal dikirim ke sistem Admin. Silakan coba lagi.'
                );
        }

        $request->session()->forget(self::DRAFT);

        return redirect()->route('booking.success', $booking);
    }

    /* ------------------------------------------------------------------ *
     |  Setelah booking
     * ------------------------------------------------------------------ */
    private function own(Booking $booking): Booking
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            404
        );

        return $booking->load([
            'pet',
            'doctor',
            'rating',
            'owner',
        ]);
    }

    public function success(Booking $booking)
    {
        return view('booking.success', [
            'booking' => $this->own($booking),
        ]);
    }

    public function history(Request $request)
    {
        $filter = $request->query('status');

        $bookings = $request->user()
            ->bookings()
            ->with(['pet', 'doctor', 'rating'])
            ->when(
                $filter,
                fn ($q) => $q->where('status', $filter)
            )
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(10)
            ->withQueryString();

        return view(
            'booking.history',
            compact('bookings', 'filter')
        );
    }

    public function show(Booking $booking)
    {
        return view('booking.show', [
            'booking' => $this->own($booking),
        ]);
    }

    public function cancel(Booking $booking)
    {
        $this->own($booking);

        if (! $booking->can_cancel) {
            return back()->with(
                'error',
                'Booking ini tidak dapat dibatalkan.'
            );
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('booking.show', $booking)
            ->with(
                'success',
                'Booking berhasil dibatalkan.'
            );
    }

    /* ------------------------------------------------------------------ *
     |  Ubah (jadwal ulang) & hapus booking oleh pemilik
     * ------------------------------------------------------------------ */
    public function edit(Booking $booking)
    {
        $this->own($booking);

        if (! $booking->can_edit) {
            return redirect()
                ->route('booking.show', $booking)
                ->with(
                    'error',
                    'Booking hanya dapat diubah selama masih menunggu konfirmasi.'
                );
        }

        $doctors = Doctor::active()
            ->with('schedules')
            ->withAvg('ratings', 'stars')
            ->get();

        return view(
            'booking.edit',
            compact('booking', 'doctors')
        );
    }

    public function update(
        Request $request,
        Booking $booking
    ) {
        $this->own($booking);

        if (! $booking->can_edit) {
            return redirect()
                ->route('booking.show', $booking)
                ->with(
                    'error',
                    'Booking hanya dapat diubah selama masih menunggu konfirmasi.'
                );
        }

        $data = $request->validate([
            'doctor_id' => [
                'required',
                Rule::exists('doctors', 'id')
                    ->where('is_active', true),
            ],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . now()->addDays(60)->toDateString(),
            ],
            'booking_time' => [
                'required',
                'date_format:H:i',
            ],
            'complaint' => [
                'required',
                'string',
                'max:1000',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'doctor_id.required' =>
                'Pilih dokter terlebih dahulu.',
            'booking_date.required' =>
                'Pilih tanggal kunjungan.',
            'booking_date.after_or_equal' =>
                'Tanggal tidak boleh sebelum hari ini.',
            'booking_time.required' =>
                'Pilih jam kunjungan.',
            'complaint.required' =>
                'Keluhan utama wajib diisi.',
        ]);

        try {
            DB::transaction(function () use (
                $data,
                $booking
            ) {

                $doctor = Doctor::whereKey($data['doctor_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Jam miliknya sendiri tidak dihitung sebagai terisi.
                if (! in_array(
                    $data['booking_time'],
                    $doctor->availableSlots(
                        $data['booking_date'],
                        $booking->id
                    ),
                    true
                )) {
                    throw ValidationException::withMessages([
                        'booking_time' =>
                            'Jam tersebut tidak tersedia. Silakan pilih jam lain.',
                    ]);
                }

                $booking->update($data);
            });

        } catch (ValidationException $e) {

            return back()
                ->withErrors($e->errors())
                ->withInput();
        }

        return redirect()
            ->route('booking.show', $booking)
            ->with(
                'success',
                'Booking berhasil diperbarui.'
            );
    }

    public function destroy(Booking $booking)
    {
        $this->own($booking);

        if (! $booking->can_delete) {
            return back()->with(
                'error',
                'Hanya booking yang dibatalkan atau ditolak yang dapat dihapus. Batalkan dulu bila masih aktif.'
            );
        }

        $booking->delete();

        return redirect()
            ->route('booking.history')
            ->with(
                'success',
                'Booking berhasil dihapus dari riwayat.'
            );
    }
}

