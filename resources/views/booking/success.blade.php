@extends('layouts.app')
@section('title', 'Booking Berhasil')

@section('content')
<div class="mx-auto max-w-xl px-4 py-12">
    <div class="text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-teal-100 text-2xl text-teal-600">✓</span>
        <h1 class="mt-4 text-2xl font-bold text-slate-900">Booking berhasil dikirim!</h1>
        <p class="text-sm text-slate-500">Terima kasih. Kami akan segera memproses booking untuk {{ $booking->pet->name }}.</p>
    </div>

    <div class="card mt-6">
        <h2 class="text-sm font-bold text-slate-800">Detail permintaan booking</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-xs text-slate-400">Kode booking</dt><dd class="font-bold text-slate-900">{{ $booking->code }}</dd></div>
            <div><dt class="text-xs text-slate-400">Hewan</dt><dd class="font-medium text-slate-800">{{ $booking->pet->name }} — {{ trim($booking->pet->species.' '.$booking->pet->breed) }}</dd></div>
            <div><dt class="text-xs text-slate-400">Dokter</dt><dd class="font-medium text-slate-800">{{ $booking->doctor->name }}</dd></div>
            <div><dt class="text-xs text-slate-400">Jadwal kunjungan</dt><dd class="font-medium text-slate-800">{{ $booking->date_label }}, {{ $booking->time_label }}</dd></div>
        </dl>
        <div class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-800">
            <b>Menunggu konfirmasi klinik.</b> Nomor antrian akan muncul di detail booking setelah disetujui admin.
        </div>
        <div class="mt-5 space-y-2">
            <a href="{{ route('booking.show', $booking) }}" class="btn btn-primary btn-block">Lihat Detail Booking</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline btn-block">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection
