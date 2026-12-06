<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('schedules')->withAvg('ratings', 'stars')->withCount('ratings')->orderBy('name')->get();

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors.form', ['doctor' => new Doctor(['is_active' => true]), 'schedules' => collect()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $doctor = Doctor::create($data['doctor']);
        $this->syncSchedules($doctor, $data['schedules']);

        return redirect()->route('admin.doctors.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        $schedules = $doctor->schedules->keyBy('day_of_week');

        return view('admin.doctors.form', compact('doctor', 'schedules'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->validated($request);

        $doctor->update($data['doctor']);
        $this->syncSchedules($doctor, $data['schedules']);

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->bookings()->exists()) {
            // Sudah punya riwayat booking: nonaktifkan saja agar riwayat tetap utuh.
            $doctor->update(['is_active' => false]);

            return back()->with('success', 'Dokter memiliki riwayat booking, jadi dinonaktifkan (tidak dihapus).');
        }

        $doctor->delete();

        return back()->with('success', 'Dokter berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'specialization' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'schedule' => ['nullable', 'array'],
            'schedule.*.start' => ['nullable', 'date_format:H:i'],
            'schedule.*.end' => ['nullable', 'date_format:H:i'],
            'slot_minutes' => ['required', 'integer', 'in:15,20,30,45,60'],
        ]);

        $schedules = [];
        foreach ((array) $request->input('schedule', []) as $day => $row) {
            if (empty($row['active'])) {
                continue;
            }
            if (empty($row['start']) || empty($row['end']) || $row['start'] >= $row['end']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'schedule' => 'Jam praktik harus diisi dan jam selesai harus setelah jam mulai.',
                ]);
            }
            $schedules[(int) $day] = ['start' => $row['start'], 'end' => $row['end']];
        }

        return [
            'doctor' => [
                'name' => $request->input('name'),
                'specialization' => $request->input('specialization'),
                'bio' => $request->input('bio'),
                'is_active' => $request->boolean('is_active'),
            ],
            'schedules' => ['rows' => $schedules, 'slot' => (int) $request->input('slot_minutes', 30)],
        ];
    }

    private function syncSchedules(Doctor $doctor, array $schedules): void
    {
        $doctor->schedules()->delete();

        foreach ($schedules['rows'] as $day => $row) {
            $doctor->schedules()->create([
                'day_of_week' => $day,
                'start_time' => $row['start'],
                'end_time' => $row['end'],
                'slot_minutes' => $schedules['slot'],
            ]);
        }
    }
}
