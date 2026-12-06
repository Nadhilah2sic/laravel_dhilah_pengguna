@extends('layouts.app')
@section('title', 'Buat Booking — Dokter & Jadwal')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Buat Booking Baru</h1>
    <p class="mb-5 text-sm text-slate-500">Pilih dokter, tanggal, dan jam kunjungan.</p>

    @include('booking._stepper', ['step' => 2])

    <form method="POST" action="{{ route('booking.store-schedule') }}" class="grid gap-4 lg:grid-cols-3">
        @csrf
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Dokter & jadwal</h2>
            <p class="mb-4 text-xs text-slate-500">Langkah 2 dari 3</p>

            <p class="label">Pilih dokter</p>
            @if ($doctors->isEmpty())
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                    Belum ada dokter aktif, jadi jadwal belum bisa dipilih. Silakan hubungi klinik atau coba lagi nanti.
                </div>
            @endif
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($doctors as $doctor)
                    <label class="cursor-pointer">
                        <input type="radio" name="doctor_id" value="{{ $doctor->id }}" class="peer sr-only"
                               data-days="{{ $doctor->schedules->pluck('day_of_week')->implode(',') }}"
                               @checked((string) old('doctor_id', $draft['doctor_id'] ?? '') === (string) $doctor->id)>
                        <span class="block rounded-lg border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200">
                            <span class="block text-sm font-bold text-slate-800">{{ $doctor->name }}</span>
                            <span class="block text-xs text-slate-500">{{ $doctor->specialization }}
                                @if ($doctor->ratings_avg_stars) · ★ {{ number_format($doctor->ratings_avg_stars, 1) }} @endif
                            </span>
                            <span class="mt-1 block text-[11px] text-slate-400">
                                Praktik: {{ $doctor->schedules->map(fn ($s) => mb_substr($s->day_name, 0, 3))->implode(', ') ?: '—' }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('doctor_id')<p class="field-error">{{ $message }}</p>@enderror

            <div class="mt-4">
                <label class="label" for="booking_date">Tanggal kunjungan</label>
                <input id="booking_date" type="date" name="booking_date"
                       min="{{ today()->toDateString() }}" max="{{ today()->addDays(60)->toDateString() }}"
                       value="{{ old('booking_date', $draft['booking_date'] ?? '') }}" class="input sm:max-w-xs @error('booking_date') input-error @enderror" required>
                @error('booking_date')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="mt-4">
                <p class="label">Jam tersedia</p>
                <div id="slots" class="flex flex-wrap gap-2 text-sm"></div>
                <p id="slotsHint" class="text-xs text-slate-400">Pilih dokter dan tanggal untuk melihat jam yang tersedia.</p>
                @error('booking_time')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="mt-5 flex justify-between">
                <a href="{{ route('booking.create') }}" class="btn btn-outline">← Kembali</a>
                <button class="btn btn-primary" @disabled($doctors->isEmpty())>Lanjutkan →</button>
            </div>
        </div>

        <aside class="card h-fit">
            <h3 class="text-sm font-bold text-slate-800">Hewan terpilih</h3>
            <p class="mt-2 text-sm font-semibold text-slate-800">{{ $draft['name'] }}</p>
            <p class="text-xs text-slate-500">{{ collect([trim(($draft['species'] ?? '').' '.($draft['breed'] ?? '')), $draft['gender'] ?? null, $draft['age'] ?? null])->filter()->implode(' · ') }}</p>
            <p class="mt-3 text-xs text-slate-400">Keluhan</p>
            <p class="text-xs text-slate-700">{{ \Illuminate\Support\Str::limit($draft['complaint'], 120) }}</p>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const slotsBox = document.getElementById('slots');
    const hint = document.getElementById('slotsHint');
    const dateInput = document.getElementById('booking_date');
    const selectedTime = @json(old('booking_time', $draft['booking_time'] ?? ''));
    const slotUrl = @json(route('booking.slots'));

    async function loadSlots() {
        const doctor = document.querySelector('input[name=doctor_id]:checked');
        slotsBox.innerHTML = '';
        if (!doctor || !dateInput.value) { hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam yang tersedia.'; hint.hidden = false; return; }

        hint.textContent = 'Memuat jam…'; hint.hidden = false;
        try {
            const res = await fetch(`${slotUrl}?doctor_id=${doctor.value}&date=${dateInput.value}`, {headers: {'Accept': 'application/json'}});
            const data = await res.json();
            if (!data.slots || !data.slots.length) {
                const days = (doctor.dataset.days || '').split(',').filter(Boolean).map(Number).sort();
                const dow = new Date(dateInput.value + 'T00:00:00').getDay();
                const names = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                if (days.length && !days.includes(dow)) {
                    hint.textContent = `Dokter tidak praktik pada hari ${names[dow]}. Hari praktik: ${days.map((d) => names[d]).join(', ')}.`;
                    return;
                }
                hint.textContent = 'Tidak ada jam tersedia pada tanggal ini. Coba tanggal atau dokter lain.';
                return;
            }
            hint.hidden = true;
            data.slots.forEach((t) => {
                const label = document.createElement('label');
                label.className = 'cursor-pointer';
                label.innerHTML = `<input type="radio" name="booking_time" value="${t}" class="peer sr-only" ${t === selectedTime ? 'checked' : ''} required>
                    <span class="block rounded-lg border border-slate-200 px-3 py-1.5 font-medium text-slate-700 transition hover:bg-slate-50 peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white">${t}</span>`;
                slotsBox.appendChild(label);
            });
        } catch (e) {
            hint.textContent = 'Gagal memuat jam. Muat ulang halaman.';
        }
    }

    document.querySelectorAll('input[name=doctor_id]').forEach((r) => r.addEventListener('change', () => { loadSlots(); }));
    dateInput.addEventListener('change', loadSlots);
    loadSlots();
</script>
@endpush
