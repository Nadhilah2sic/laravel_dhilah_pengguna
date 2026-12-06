@extends('layouts.admin')
@section('title', 'Verifikasi Booking')
@section('crumb', 'Verifikasi Booking')

@section('content')
<div class="mx-auto max-w-6xl">
    @include('partials.flash')

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Booking</h1>
            <p class="text-xs text-slate-500">Setujui atau tolak booking yang masuk. Nomor antrean dibuat otomatis saat disetujui.</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-outline"><x-icon name="plus" class="h-4 w-4" /> Tambah Booking</a>
    </div>

    <div class="mt-5 space-y-3">
        @forelse ($bookings as $b)
            <div class="card">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-slate-500">{{ $b->code }}</p>
                        <p class="text-base font-bold text-slate-900">{{ $b->pet->name }} <span class="text-sm font-normal text-slate-400">· {{ $b->pet->species }}</span></p>
                        <p class="text-xs text-slate-500">Pemilik: {{ $b->owner->name }}@if ($b->owner->phone) · {{ $b->owner->phone }}@endif</p>
                    </div>
                    <div class="text-right text-xs text-slate-600">
                        <p class="font-semibold text-slate-800">{{ $b->booking_date->locale('id')->translatedFormat('l, j F Y') }}</p>
                        <p>{{ $b->time_label }} · {{ $b->doctor->name }}</p>
                    </div>
                </div>

                <p class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700"><span class="text-xs font-semibold text-slate-500">Keluhan:</span> {{ $b->complaint }}</p>

                <div class="mt-3 flex flex-wrap items-start gap-2">
                    <form method="POST" action="{{ route('admin.bookings.approve', $b) }}">
                        @csrf
                        <button class="btn btn-success">Setujui</button>
                    </form>

                    <details class="group min-w-[260px] flex-1">
                        <summary class="btn btn-outline inline-flex cursor-pointer list-none text-red-600">Tolak</summary>
                        <form method="POST" action="{{ route('admin.bookings.reject', $b) }}" class="mt-2 space-y-2">
                            @csrf
                            <label class="label" for="reason-{{ $b->id }}">Alasan penolakan</label>
                            <textarea id="reason-{{ $b->id }}" name="admin_message" rows="2" class="input" required placeholder="Mis. dokter berhalangan, silakan pilih jam lain."></textarea>
                            <button class="btn btn-danger">Kirim penolakan</button>
                        </form>
                    </details>

                    <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline ml-auto">Detail</a>
                </div>
            </div>
        @empty
            <div class="card py-10 text-center">
                <p class="text-2xl">🎉</p>
                <p class="mt-1 text-sm font-semibold text-slate-800">Semua booking sudah diverifikasi.</p>
                <p class="text-xs text-slate-500">Booking baru dari pemilik hewan akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    @if ($processed->isNotEmpty())
        <div class="card mt-6">
            <h2 class="text-sm font-bold text-slate-800">Baru diproses</h2>
            <ul class="mt-2 divide-y divide-slate-100">
                @foreach ($processed as $b)
                    <li class="flex items-center justify-between gap-3 py-2 text-sm">
                        <span><span class="font-semibold text-slate-800">{{ $b->code }}</span> <span class="text-slate-400">· {{ $b->pet->name }} · {{ $b->owner->name }}</span></span>
                        <span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
