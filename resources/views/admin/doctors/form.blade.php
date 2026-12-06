@extends('layouts.admin')
@section('title', $doctor->exists ? 'Ubah Dokter' : 'Tambah Dokter')
@section('crumb', 'Jadwal Dokter')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">{{ $doctor->exists ? 'Ubah' : 'Tambah' }} Dokter</h1>

    <form method="POST" action="{{ $doctor->exists ? route('admin.doctors.update', $doctor) : route('admin.doctors.store') }}" class="card mt-5 space-y-4">
        @csrf
        @if ($doctor->exists) @method('PUT') @endif

        <div>
            <label class="label" for="name">Nama dokter</label>
            <input id="name" name="name" value="{{ old('name', $doctor->name) }}" class="input @error('name') input-error @enderror" placeholder="drh. Nama Lengkap" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="specialization">Spesialisasi</label>
            <input id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization ?: 'Dokter Umum') }}" class="input" required>
        </div>
        <div>
            <label class="label" for="bio">Profil singkat</label>
            <textarea id="bio" name="bio" rows="3" class="input">{{ old('bio', $doctor->bio) }}</textarea>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $doctor->is_active))> Dokter aktif (tampil saat booking)
        </label>

        <div>
            <p class="label">Jadwal praktik</p>
            @error('schedule')<p class="field-error mb-2">{{ $message }}</p>@enderror
            <div class="space-y-2">
                @foreach (\App\Models\Doctor::DAYS as $day => $name)
                    @php
                        $s = $schedules[$day] ?? null;
                        $on = old("schedule.$day.active", $s ? 1 : 0);
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 rounded-lg border border-slate-200 px-3 py-2">
                        <label class="flex w-28 items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="checkbox" name="schedule[{{ $day }}][active]" value="1" class="rounded border-slate-300" @checked($on)> {{ $name }}
                        </label>
                        <input type="time" name="schedule[{{ $day }}][start]" value="{{ old("schedule.$day.start", $s ? substr($s->start_time, 0, 5) : '09:00') }}" class="input w-32">
                        <span class="text-xs text-slate-400">sampai</span>
                        <input type="time" name="schedule[{{ $day }}][end]" value="{{ old("schedule.$day.end", $s ? substr($s->end_time, 0, 5) : '15:00') }}" class="input w-32">
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="label" for="slot_minutes">Durasi per pasien</label>
            <select id="slot_minutes" name="slot_minutes" class="input max-w-[200px]">
                @foreach ([15, 20, 30, 45, 60] as $m)
                    <option value="{{ $m }}" @selected((int) old('slot_minutes', $schedules->first()->slot_minutes ?? 30) === $m)>{{ $m }} menit</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
