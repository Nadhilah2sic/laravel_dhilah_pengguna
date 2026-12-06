<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $bookings = Booking::with(['pet', 'doctor', 'owner'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhereHas('pet', fn ($p) => $p->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('owner', fn ($o) => $o->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['pet', 'doctor', 'owner', 'rating']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        // Dikunci agar dua admin yang menyetujui bersamaan tidak mendapat nomor antrian kembar.
        $approved = DB::transaction(function () use ($booking) {
            $fresh = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $fresh || $fresh->status !== 'pending') {
                return null;
            }

            $fresh->update([
                'status' => 'approved',
                'queue_number' => Booking::generateQueueNumber($fresh->booking_date->toDateString()),
                'admin_message' => null,
            ]);

            return $fresh;
        });

        if (! $approved) {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat disetujui.');
        }

        return back()->with('success', "Booking {$approved->code} disetujui dengan antrian {$approved->queue_number}.");
    }

    public function reject(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'admin_message' => ['required', 'string', 'max:500'],
        ], ['admin_message.required' => 'Alasan penolakan wajib diisi.']);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat ditolak.');
        }

        $booking->update(['status' => 'rejected', 'admin_message' => $data['admin_message']]);

        return back()->with('success', "Booking {$booking->code} ditolak.");
    }

    public function complete(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'doctor_notes' => ['required', 'string', 'max:2000'],
        ], ['doctor_notes.required' => 'Catatan dokter wajib diisi.']);

        if ($booking->status !== 'approved') {
            return back()->with('error', 'Hanya booking yang disetujui yang dapat diselesaikan.');
        }

        $booking->update([
            'status' => 'completed',
            'doctor_notes' => $data['doctor_notes'],
            'completed_at' => now(),
        ]);

        return back()->with('success', "Kunjungan {$booking->code} ditandai selesai.");
    }

    /* ------------------------------------------------------------------ *
     |  Tambah / Ubah / Hapus booking oleh admin
     * ------------------------------------------------------------------ */
    public function create()
    {
        return view('admin.bookings.form', array_merge($this->formData(), [
            'booking' => new Booking(['status' => 'pending', 'booking_date' => today()]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $booking = DB::transaction(function () use ($data) {
            Doctor::whereKey($data['doctor_id'])->lockForUpdate()->first();

            $this->ensureSlotAvailable($data, null);

            $data['pet_id'] = $this->resolvePet($data);
            $data['code'] = Booking::generateCode();

            return Booking::create($this->payload($data, new Booking()));
        });

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->code} berhasil ditambahkan.");
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.form', array_merge($this->formData(), compact('booking')));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validated($request, $booking);

        DB::transaction(function () use ($data, $booking) {
            Doctor::whereKey($data['doctor_id'])->lockForUpdate()->first();

            $changed = (int) $data['doctor_id'] !== $booking->doctor_id
                || $data['booking_date'] !== $booking->booking_date->toDateString()
                || $data['booking_time'] !== substr($booking->booking_time, 0, 5)
                // dari status yang tidak menahan jam (batal/ditolak) kembali menjadi aktif
                || ! in_array($booking->status, Booking::SLOT_STATUSES, true);

            if ($changed) {
                $this->ensureSlotAvailable($data, $booking);
            }

            $data['pet_id'] = $this->resolvePet($data);

            $booking->update($this->payload($data, $booking));
        });

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->code} berhasil diperbarui.");
    }

    public function destroy(Booking $booking)
    {
        $code = $booking->code;
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', "Booking {$code} berhasil dihapus.");
    }

    /** Jam kosong dokter pada tanggal tertentu (untuk form admin). */
    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'doctor_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'ignore' => ['nullable', 'integer'],
        ]);

        $doctor = Doctor::find($request->doctor_id);

        return response()->json([
            'slots' => $doctor ? $doctor->availableSlots($request->date, $request->integer('ignore') ?: null) : [],
        ]);
    }

    private function formData(): array
    {
        return [
            'owners' => User::where('role', 'owner')->with('pets')->orderBy('name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request, ?Booking $booking = null): array
    {
        $status = $request->input('status');
        $active = in_array($status, Booking::ACTIVE_STATUSES, true);

        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'owner')],
            'pet_id' => ['required'],
            'new_pet_name' => ['nullable', 'required_if:pet_id,new', 'string', 'max:100'],
            'new_pet_species' => ['nullable', 'required_if:pet_id,new', Rule::in(Pet::SPECIES)],
            'doctor_id' => ['required', Rule::exists('doctors', 'id')],
            'booking_date' => array_filter([
                'required', 'date',
                // Booking aktif baru tidak boleh di masa lalu; riwayat lama (selesai dsb.) boleh.
                (! $booking && $active) ? 'after_or_equal:today' : null,
            ]),
            'booking_time' => ['required', 'date_format:H:i'],
            'complaint' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(array_keys(Booking::STATUS_LABELS))],
            'admin_message' => [Rule::requiredIf($status === 'rejected'), 'nullable', 'string', 'max:500'],
            'doctor_notes' => [Rule::requiredIf($status === 'completed'), 'nullable', 'string', 'max:2000'],
        ], [
            'user_id.required' => 'Pilih pemilik hewan.',
            'pet_id.required' => 'Pilih hewan.',
            'new_pet_name.required_if' => 'Nama hewan baru wajib diisi.',
            'new_pet_species.required_if' => 'Jenis hewan baru wajib dipilih.',
            'doctor_id.required' => 'Pilih dokter.',
            'booking_date.required' => 'Tanggal kunjungan wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking aktif tidak boleh sebelum hari ini.',
            'booking_time.required' => 'Pilih jam kunjungan.',
            'complaint.required' => 'Keluhan wajib diisi.',
            'admin_message.required' => 'Alasan penolakan wajib diisi.',
            'doctor_notes.required' => 'Catatan dokter wajib diisi untuk kunjungan yang selesai.',
        ]);

        // Hewan yang dipilih harus milik pemilik tersebut.
        if ($data['pet_id'] !== 'new'
            && ! Pet::whereKey($data['pet_id'])->where('user_id', $data['user_id'])->exists()) {
            throw ValidationException::withMessages(['pet_id' => 'Hewan tidak sesuai dengan pemilik yang dipilih.']);
        }

        return $data;
    }

    /** Pastikan jam masih kosong (hanya untuk booking yang masih aktif: menunggu / disetujui). */
    private function ensureSlotAvailable(array $data, ?Booking $booking): void
    {
        if (! in_array($data['status'], Booking::ACTIVE_STATUSES, true)) {
            return;
        }

        $doctor = Doctor::findOrFail($data['doctor_id']);
        $slots = $doctor->availableSlots($data['booking_date'], $booking?->id);

        if (! in_array($data['booking_time'], $slots, true)) {
            throw ValidationException::withMessages([
                'booking_time' => 'Jam tersebut tidak tersedia (dokter tidak praktik atau jam sudah terisi).',
            ]);
        }
    }

    private function resolvePet(array $data): int
    {
        if ($data['pet_id'] === 'new') {
            return Pet::create([
                'user_id' => $data['user_id'],
                'name' => $data['new_pet_name'],
                'species' => $data['new_pet_species'],
            ])->id;
        }

        return (int) $data['pet_id'];
    }

    /** Susun kolom booking sesuai status (nomor antrian, waktu selesai, dsb.). */
    private function payload(array $data, Booking $booking): array
    {
        $status = $data['status'];

        $queue = $booking->queue_number;
        if (in_array($status, ['approved', 'completed'], true)) {
            $queue ??= Booking::generateQueueNumber($data['booking_date']);
        } else {
            $queue = null;
        }

        return [
            'code' => $data['code'] ?? $booking->code,
            'user_id' => $data['user_id'],
            'pet_id' => $data['pet_id'],
            'doctor_id' => $data['doctor_id'],
            'booking_date' => $data['booking_date'],
            'booking_time' => $data['booking_time'],
            'complaint' => $data['complaint'],
            'notes' => $data['notes'] ?? null,
            'status' => $status,
            'queue_number' => $queue,
            'admin_message' => $status === 'rejected' ? ($data['admin_message'] ?? null) : null,
            'doctor_notes' => $status === 'completed' ? ($data['doctor_notes'] ?? null) : null,
            'completed_at' => $status === 'completed' ? ($booking->completed_at ?? now()) : null,
        ];
    }
}
