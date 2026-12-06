@extends('layouts.app')
@section('title', 'Ubah Booking '.$booking->code)

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8">
    @include('partials.flash')
    <a href="{{ route('booking.show', $booking) }}" class="text-xs font-medium text-blue-600 hover:underline">← Detail booking</a>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">Ubah Booking</h1>
    <p class="text-sm text-slate-500">{{ $booking->code }} · {{ $booking->pet->emoji }} {{ $booking->pet->name }}. Perubahan hanya bisa dilakukan selama booking masih menunggu konfirmasi.</p>

    <form method="POST" action="{{ route('booking.update', $booking) }}" class="card mt-5 space-y-4">
        @csrf @method('PUT')

        <div>
            <p class="label">Pilih dokter</p>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($doctors as $doctor)
                    <label class="cursor-pointer">
                        <input type="radio" name="doctor_id" value="{{ $doctor->id }}" class="peer sr-only" required
                               @checked((string) old('doctor_id', $booking->doctor_id) === (string) $doctor->id)>
                        <span class="block rounded-lg border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200">
                            <span class="block text-sm font-bold text-slate-800">{{ $doctor->name }}</span>
                            <span class="block text-xs text-slate-500">{{ $doctor->specialization }}
                                @if ($doctor->ratings_avg_stars) · ★ {{ number_format($doctor->ratings_avg_stars, 1) }} @endif
                            </span>
                            <span class="mt-1 block text-[11px] text-slate-400">Praktik: {{ $doctor->schedules->map(fn ($s) => mb_substr($s->day_name, 0, 3))->implode(', ') ?: '—' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('doctor_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="booking_date">Tanggal kunjungan</label>
            <input id="booking_date" type="date" name="booking_date"
                   min="{{ today()->toDateString() }}" max="{{ today()->addDays(60)->toDateString() }}"
                   value="{{ old('booking_date', $booking->booking_date->toDateString()) }}" class="input sm:max-w-xs @error('booking_date') input-error @enderror" required>
            @error('booking_date')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <p class="label">Jam tersedia</p>
            <div id="slots" class="flex flex-wrap gap-2 text-sm"></div>
            <p id="slotsHint" class="text-xs text-slate-400">Pilih dokter dan tanggal untuk melihat jam yang tersedia.</p>
            @error('booking_time')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="complaint">Keluhan utama</label>
            <textarea id="complaint" name="complaint" rows="3" class="input @error('complaint') input-error @enderror" required>{{ old('complaint', $booking->complaint) }}</textarea>
            @error('complaint')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="notes">Catatan tambahan (opsional)</label>
            <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes', $booking->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('booking.show', $booking) }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan</button>
            <button class="btn btn-primary">Batal</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@php $currentTime = old('booking_time', substr($booking->booking_time, 0, 5)); @endphp
<script>
    const slotsBox = document.getElementById('slots');
    const hint = document.getElementById('slotsHint');
    const dateInput = document.getElementById('booking_date');
    const selectedTime = @json($currentTime);
    const slotUrl = @json(route('booking.slots'));
    const ignoreId = @json($booking->id);

    async function loadSlots() {
        const doctor = document.querySelector('input[name=doctor_id]:checked');
        slotsBox.innerHTML = '';
        if (!doctor || !dateInput.value) { hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam yang tersedia.'; hint.hidden = false; return; }

        hint.textContent = 'Memuat jam…'; hint.hidden = false;
        try {
            const res = await fetch(`${slotUrl}?doctor_id=${doctor.value}&date=${dateInput.value}&ignore=${ignoreId}`, {headers: {'Accept': 'application/json'}});
            const data = await res.json();
            if (!data.slots || !data.slots.length) {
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

    document.querySelectorAll('input[name=doctor_id]').forEach((r) => r.addEventListener('change', loadSlots));
    dateInput.addEventListener('change', loadSlots);
    loadSlots();
</script>
@endpush
