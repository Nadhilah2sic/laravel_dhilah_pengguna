@extends('layouts.admin')
@section('title', 'Rekap Rating Dokter')
@section('crumb', 'Rekap Rating Dokter')

@section('content')
<div class="mx-auto max-w-6xl">
    <h1 class="text-2xl font-bold text-slate-900">Rekap Rating Dokter</h1>
    <p class="text-xs text-slate-500">Penilaian dari pemilik hewan setelah kunjungan selesai.</p>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="card">
            <p class="text-xs text-slate-500">Rata-rata keseluruhan</p>
            <p class="mt-1 text-4xl font-bold text-slate-900">{{ $average ? number_format($average, 1) : '—' }} <span class="text-xl text-amber-400">★</span></p>
            <p class="text-[11px] text-slate-400">dari {{ $total }} penilaian</p>

            <div class="mt-4 space-y-1.5">
                @foreach ([5, 4, 3, 2, 1] as $s)
                    @php $c = (int) ($distribution[$s] ?? 0); $pct = $total ? round($c / $total * 100) : 0; @endphp
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-6 text-slate-500">{{ $s }} ★</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-amber-400" style="width: {{ $pct }}%"></div></div>
                        <span class="w-6 text-right text-slate-400">{{ $c }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Per dokter</h2>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($doctors as $d)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <a href="{{ route('admin.ratings', ['dokter' => $d->id]) }}" class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800 hover:underline">{{ $d->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $d->specialization }}@unless ($d->is_active) · nonaktif @endunless</p>
                        </a>
                        <div class="text-right">
                            @if ($d->ratings_count)
                                <p class="text-sm font-bold text-slate-800">{{ number_format($d->ratings_avg_stars, 1) }} <span class="text-amber-400">★</span></p>
                                <p class="text-[11px] text-slate-400">{{ $d->ratings_count }} penilaian</p>
                            @else
                                <p class="text-xs text-slate-400">Belum ada penilaian</p>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">Belum ada dokter terdaftar.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="card mt-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">Ulasan terbaru @if ($doctorId) <span class="font-normal text-slate-400">· difilter per dokter</span> @endif</h2>
            @if ($doctorId)<a href="{{ route('admin.ratings') }}" class="text-xs font-medium text-blue-600 hover:underline">Tampilkan semua</a>@endif
        </div>
        <ul class="mt-2 divide-y divide-slate-100">
            @forelse ($reviews as $r)
                <li class="py-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-slate-800">{{ $r->doctor->name }}</p>
                        <p class="text-sm text-amber-400">{{ str_repeat('★', $r->stars) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $r->stars) }}</span></p>
                    </div>
                    <p class="text-sm text-slate-600">{{ $r->comment ?: 'Tanpa ulasan tertulis.' }}</p>
                    <p class="text-[11px] text-slate-400">{{ $r->booking?->owner?->name }} · {{ $r->booking?->pet?->name }} · {{ $r->created_at->locale('id')->translatedFormat('j M Y') }}</p>
                </li>
            @empty
                <li class="py-6 text-center text-sm text-slate-500">Belum ada ulasan.</li>
            @endforelse
        </ul>
        <div class="mt-3">{{ $reviews->links() }}</div>
    </div>
</div>
@endsection
