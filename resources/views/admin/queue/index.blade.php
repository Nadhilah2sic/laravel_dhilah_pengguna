@extends('layouts.admin')
@section('title', 'Manajemen Antrean')
@section('crumb', 'Manajemen Antrean')

@section('content')
<div class="mx-auto max-w-6xl">
    @include('partials.flash')

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Antrean</h1>
            <p class="text-xs text-slate-500">{{ $date->locale('id')->translatedFormat('l, j F Y') }}@if ($date->isToday()) · Hari ini @endif</p>
        </div>
        <form method="GET" class="flex items-end gap-2">
            <div>
                <label class="label" for="tanggal">Tanggal</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ $date->toDateString() }}" class="input">
            </div>
            <button class="btn btn-outline">Tampilkan</button>
            @unless ($date->isToday())
                <a href="{{ route('admin.queue') }}" class="btn btn-outline">Hari ini</a>
            @endunless
        </form>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="card"><p class="text-xs text-slate-500">Antrean menunggu</p><p class="mt-1 text-3xl font-bold text-slate-900">{{ $waiting->count() }}</p></div>
        <div class="card"><p class="text-xs text-slate-500">Sudah selesai</p><p class="mt-1 text-3xl font-bold text-emerald-600">{{ $done->count() }}</p></div>
        <div class="card">
            <p class="text-xs text-slate-500">Berikutnya</p>
            @if ($next)
                <p class="mt-1 text-3xl font-bold text-blue-600">{{ $next->queue_number }}</p>
                <p class="text-[11px] text-slate-400">{{ $next->pet->name }} · {{ $next->time_label }}</p>
            @else
                <p class="mt-1 text-sm text-slate-500">Tidak ada antrean menunggu.</p>
            @endif
        </div>
    </div>

    @forelse ($byDoctor as $doctorName => $rows)
        <div class="card mt-4">
            <h2 class="text-sm font-bold text-slate-800">{{ $doctorName }} <span class="font-normal text-slate-400">· {{ $rows->count() }} kunjungan</span></h2>
            <ul class="mt-2 divide-y divide-slate-100">
                @foreach ($rows as $b)
                    <li class="py-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-16 items-center justify-center rounded-lg {{ $b->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }} text-sm font-bold">{{ $b->queue_number }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $b->pet->name }} <span class="font-normal text-slate-400">· {{ $b->owner->name }}</span></p>
                                    <p class="text-xs text-slate-500">{{ $b->time_label }} · {{ \Illuminate\Support\Str::limit($b->complaint, 70) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span>
                                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline">Detail</a>
                            </div>
                        </div>

                        @if ($b->status === 'approved')
                            <details class="mt-2">
                                <summary class="cursor-pointer text-xs font-semibold text-blue-600 hover:underline">Selesaikan kunjungan</summary>
                                <form method="POST" action="{{ route('admin.bookings.complete', $b) }}" class="mt-2 space-y-2">
                                    @csrf
                                    <label class="label" for="notes-{{ $b->id }}">Catatan dokter</label>
                                    <textarea id="notes-{{ $b->id }}" name="doctor_notes" rows="2" class="input" required placeholder="Diagnosa, tindakan, saran perawatan…"></textarea>
                                    <button class="btn btn-primary">Tandai selesai</button>
                                </form>
                            </details>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @empty
        <div class="card mt-4 py-10 text-center text-sm text-slate-500">Belum ada antrean untuk tanggal ini. Antrean dibuat otomatis saat booking disetujui.</div>
    @endforelse
</div>
@endsection
