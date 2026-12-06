@extends('layouts.admin')
@section('title', 'Dashboard Klinik')
@section('crumb', 'Dashboard')

@section('content')
@php
    $maxVal = max($trend->max('value'), 1);
    $top = max(4, (int) (ceil($maxVal / 4) * 4));   // batas atas sumbu Y, kelipatan 4
    $W = 640; $H = 190; $padL = 30; $padR = 10; $padT = 10; $padB = 24;
    $plotW = $W - $padL - $padR; $plotH = $H - $padT - $padB;
    $n = max($trend->count() - 1, 1);
    $pts = $trend->values()->map(fn ($p, $i) => [
        round($padL + $plotW * $i / $n, 1),
        round($padT + $plotH - ($p['value'] / $top) * $plotH, 1),
    ]);
    $line = $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
    $area = $padL.','.($padT + $plotH).' '.$line.' '.($padL + $plotW).','.($padT + $plotH);
@endphp

<div class="mx-auto max-w-6xl">
    @include('partials.flash')

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Klinik</h1>
            <p class="text-xs text-slate-500">{{ today()->locale('id')->translatedFormat('l, j F Y') }} · Ringkasan aktivitas klinik hari ini.</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="btn btn-outline">Lihat Laporan <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
    </div>

    {{-- Kartu statistik --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $cards = [
                ['Booking hari ini', $stats['bookingsToday'],
                    $stats['delta'] === null ? 'Belum ada pembanding minggu lalu' : (($stats['delta'] >= 0 ? '↑ ' : '↓ ').abs($stats['delta']).'% dari pekan lalu'),
                    'bg-teal-50 text-teal-600', 'calendar'],
                ['Perlu verifikasi', $stats['pending'], $stats['newPending'].' permintaan baru hari ini', 'bg-amber-50 text-amber-600', 'clipboard-check'],
                ['Antrean aktif', $stats['activeQueue'],
                    $stats['nextQueue'] ? 'Berikutnya: '.$stats['nextQueue']->queue_number.' · '.substr($stats['nextQueue']->booking_time, 0, 5) : 'Tidak ada antrean',
                    'bg-violet-50 text-violet-600', 'list'],
                ['Kunjungan selesai', $stats['completedToday'], $stats['completedPct'].'% booking hari ini', 'bg-emerald-50 text-emerald-600', 'check-circle'],
            ];
        @endphp
        @foreach ($cards as [$label, $value, $sub, $tint, $icon])
            <div class="card">
                <div class="flex items-start justify-between">
                    <p class="text-xs text-slate-500">{{ $label }}</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $tint }}"><x-icon :name="$icon" class="h-4 w-4" /></span>
                </div>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $value }}</p>
                <p class="mt-1 text-[11px] text-slate-400">{{ $sub }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        {{-- Tren booking --}}
        <div class="card lg:col-span-2">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Tren Booking</h2>
                    <p class="text-[11px] text-slate-400">{{ $trendFrom->locale('id')->translatedFormat('j M') }} – {{ $trendTo->locale('id')->translatedFormat('j M Y') }}</p>
                </div>
                <span class="flex items-center gap-1.5 text-[11px] text-slate-500"><span class="h-2 w-2 rounded-full bg-teal-500"></span> Booking masuk</span>
            </div>

            <svg viewBox="0 0 {{ $W }} {{ $H }}" class="mt-3 w-full" role="img" aria-label="Grafik jumlah booking masuk 7 hari terakhir">
                @foreach (range(0, 4) as $g)
                    @php $y = $padT + $plotH - ($plotH * $g / 4); @endphp
                    <line x1="{{ $padL }}" x2="{{ $W - $padR }}" y1="{{ $y }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-width="1"/>
                    <text x="{{ $padL - 6 }}" y="{{ $y + 3 }}" text-anchor="end" font-size="10" fill="#94a3b8">{{ (int) ($top * $g / 4) }}</text>
                @endforeach
                <polygon points="{{ $area }}" fill="#14b8a6" fill-opacity="0.12"/>
                <polyline points="{{ $line }}" fill="none" stroke="#14b8a6" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                @foreach ($pts as $i => $p)
                    <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3.5" fill="#fff" stroke="#14b8a6" stroke-width="2"><title>{{ $trend[$i]['label'] }}: {{ $trend[$i]['value'] }} booking</title></circle>
                    <text x="{{ $p[0] }}" y="{{ $H - 6 }}" text-anchor="middle" font-size="10" fill="#94a3b8">{{ $trend[$i]['label'] }}</text>
                @endforeach
            </svg>
        </div>

        {{-- Aktivitas hari ini --}}
        <div class="card flex flex-col">
            <h2 class="text-sm font-bold text-slate-800">Aktivitas hari ini</h2>
            <div class="mt-4 flex items-center justify-between">
                <p class="text-xs text-slate-500">Menunggu verifikasi</p>
                <span class="badge bg-amber-100 text-amber-700">● Menunggu</span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['pending'] }} booking</p>
            <p class="mt-1 text-xs text-slate-400">Verifikasi data sebelum jadwal kunjungan dimulai.</p>
            <a href="{{ route('admin.verification') }}" class="btn btn-primary mt-auto w-full">Periksa Booking <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
    </div>

    {{-- Booking terbaru --}}
    <div class="card mt-4">
        <h2 class="text-sm font-bold text-slate-800">Booking Terbaru</h2>
        <div class="mt-3 overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] text-slate-500">
                    <tr>
                        <th class="px-3 py-2 font-medium">ID Booking / Hewan</th>
                        <th class="px-3 py-2 font-medium">Dokter</th>
                        <th class="px-3 py-2 font-medium">Jadwal</th>
                        <th class="px-3 py-2 font-medium">Status</th>
                        <th class="px-3 py-2 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recent as $b)
                        <tr>
                            <td class="px-3 py-3"><span class="block text-xs font-bold text-slate-800">{{ $b->code }}</span><span class="text-[11px] text-slate-400">{{ $b->pet->name }} · {{ $b->owner->name }}</span></td>
                            <td class="px-3 py-3 text-xs text-slate-700">{{ $b->doctor->name }}</td>
                            <td class="px-3 py-3 text-xs text-slate-700">{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}<span class="block text-[11px] text-slate-400">{{ $b->time_label }}</span></td>
                            <td class="px-3 py-3"><span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span></td>
                            <td class="px-3 py-3"><a href="{{ route('admin.bookings.show', $b) }}" class="text-xs font-semibold text-teal-600 hover:underline">Periksa →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-6 text-center text-sm text-slate-500">Belum ada booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 text-right"><a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua booking →</a></div>
    </div>
</div>
@endsection
