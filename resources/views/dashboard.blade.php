@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->first_name }}! 👋</h1>
            <p class="text-sm text-slate-500">Senang melihat Anda kembali. Berikut ringkasan akun Anda.</p>
        </div>
        <a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary">Buat Booking Baru</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Hewan terdaftar', $stats['pets'], 'Hewan Anda', '🐾', 'bg-teal-50'],
            ['Booking aktif', $stats['active'], 'Menunggu / disetujui', '📅', 'bg-amber-50'],
            ['Kunjungan selesai', $stats['done'], 'Total riwayat', '✅', 'bg-violet-50'],
        ] as [$label, $value, $sub, $icon, $bg])
            <div class="card flex items-start justify-between">
                <div>
                    <p class="text-xs text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</p>
                    <p class="text-[11px] text-slate-400">{{ $sub }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $bg }}">{{ $icon }}</span>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        {{-- Kunjungan terdekat --}}
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Kunjungan terdekat</h2>

            @if ($upcoming)
                <div class="mt-3 flex items-start justify-between gap-3">
                    <p class="text-xs text-slate-400">{{ $upcoming->code }}</p>
                    <span class="badge {{ $upcoming->status_color }}">{{ $upcoming->status_label }}</span>
                </div>
                <div class="mt-2 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">{{ $upcoming->pet->emoji }}</span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $upcoming->pet->name }}</p>
                        <p class="text-xs text-slate-500">{{ $upcoming->pet->description }}</p>
                    </div>
                </div>
                <dl class="mt-4 grid gap-3 text-xs sm:grid-cols-3">
                    <div><dt class="text-slate-400">Dokter</dt><dd class="font-semibold text-slate-800">{{ $upcoming->doctor->name }}</dd></div>
                    <div><dt class="text-slate-400">Jadwal</dt><dd class="font-semibold text-slate-800">{{ $upcoming->booking_date->locale('id')->translatedFormat('j F Y') }} · {{ $upcoming->time_label }}</dd></div>
                    <div><dt class="text-slate-400">Keluhan</dt><dd class="font-semibold text-slate-800">{{ \Illuminate\Support\Str::limit($upcoming->complaint, 40) }}</dd></div>
                </dl>
                <div class="mt-4 flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <div>
                        <p class="text-[11px] text-slate-400">Nomor antrian</p>
                        <p class="text-xl font-extrabold text-slate-900">{{ $upcoming->queue_number ?? '—' }}</p>
                    </div>
                    <a href="{{ route('booking.show', $upcoming) }}" class="btn btn-outline">Lihat Detail</a>
                </div>
            @else
                <div class="mt-4 rounded-lg bg-slate-50 p-6 text-center">
                    <p class="text-sm text-slate-500">Belum ada kunjungan yang dijadwalkan.</p>
                    <a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary mt-3">Buat Booking</a>
                </div>
            @endif
        </div>

        {{-- Hewan kesayangan --}}
        <div class="card">
            <h2 class="text-sm font-bold text-slate-800">Hewan kesayangan</h2>
            <ul class="mt-3 space-y-2">
                @forelse ($pets as $pet)
                    <li>
                        <a href="{{ route('booking.create', ['baru' => 1, 'hewan' => $pet->id]) }}" class="flex items-center gap-3 rounded-lg border border-slate-100 p-2 hover:bg-slate-50" title="Booking untuk {{ $pet->name }}">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-lg">{{ $pet->emoji }}</span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">{{ $pet->name }}</span>
                                <span class="block text-[11px] text-slate-500">{{ $pet->description }}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="text-xs text-slate-500">Belum ada hewan. Tambahkan saat membuat booking atau lewat tombol di bawah.</li>
                @endforelse
            </ul>
            <a href="{{ route('pets.index') }}" class="btn btn-outline btn-block mt-3">Kelola Data Hewan</a>
        </div>
    </div>
</div>
@endsection
