@extends('layouts.app')
@section('title', 'Beri Penilaian Dokter')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Beri Penilaian</h1>
    <p class="mb-5 text-sm text-slate-500">Bagikan pengalaman kunjungan {{ $booking->pet->name }} (ID {{ $booking->code }}).</p>

    <div class="grid gap-4 lg:grid-cols-3">
        <form method="POST" action="{{ route('rating.store', $booking) }}" class="card lg:col-span-2">
            @csrf
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-700">{{ mb_substr(str_replace('drh. ', '', $booking->doctor->name), 0, 1) }}</span>
                <div>
                    <p class="text-sm font-bold text-slate-800">Bagaimana pelayanan dokter?</p>
                    <p class="text-xs text-slate-500">{{ $booking->doctor->name }} · {{ $booking->booking_date->locale('id')->translatedFormat('j F Y') }}</p>
                </div>
            </div>

            <fieldset class="my-6 text-center">
                <legend class="sr-only">Jumlah bintang</legend>
                <div class="star-rating flex flex-row-reverse justify-center gap-1 text-4xl">
                    @foreach ([5, 4, 3, 2, 1] as $n)
                        <input type="radio" id="star{{ $n }}" name="stars" value="{{ $n }}" class="sr-only" data-label="{{ \App\Models\Rating::LABELS[$n] }}" @checked((int) old('stars') === $n)>
                        <label for="star{{ $n }}" class="cursor-pointer text-slate-300 transition" title="{{ $n }} bintang">★</label>
                    @endforeach
                </div>
                <p id="starLabel" class="mt-2 text-sm font-semibold text-slate-700">Pilih bintang</p>
                @error('stars')<p class="field-error">{{ $message }}</p>@enderror
            </fieldset>

            <label class="label" for="comment">Ulasan Anda (opsional)</label>
            <textarea id="comment" name="comment" rows="3" maxlength="500" class="input" placeholder="Ceritakan pengalaman Anda…">{{ old('comment') }}</textarea>

            <button class="btn btn-primary btn-block mt-4">Kirim Penilaian</button>
            <a href="{{ route('booking.show', $booking) }}" class="mt-3 block text-center text-xs text-slate-500 hover:underline">Kembali ke Detail Booking</a>
        </form>

        <aside class="space-y-4">
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                Penilaian Anda membantu dokter dan klinik meningkatkan layanan untuk anabul lainnya.
            </div>
            <div class="card">
                <h3 class="text-sm font-bold text-slate-800">Kunjungan yang dinilai</h3>
                <p class="mt-2 text-sm font-semibold text-slate-800">{{ $booking->pet->name }}</p>
                <p class="text-xs text-slate-500">{{ $booking->pet->description }}</p>
                <p class="mt-2 text-xs text-slate-400">Tanggal</p>
                <p class="text-xs text-slate-700">{{ $booking->booking_date->locale('id')->translatedFormat('j F Y') }}, {{ $booking->time_label }}</p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Bintang disusun terbalik (flex-row-reverse) supaya efek "isi sampai bintang terpilih" bisa pakai CSS saja.
    const label = document.getElementById('starLabel');
    document.querySelectorAll('input[name=stars]').forEach((el) => {
        el.addEventListener('change', () => { label.textContent = el.value + '/5 · ' + el.dataset.label; });
        if (el.checked) label.textContent = el.value + '/5 · ' + el.dataset.label;
    });
</script>
@endpush
