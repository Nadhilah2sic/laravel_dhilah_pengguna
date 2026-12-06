@extends('layouts.app')
@section('title', 'Terima Kasih')

@section('content')
<div class="mx-auto max-w-md px-4 py-14 text-center">
    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-teal-100 text-2xl">💙</span>
    <h1 class="mt-4 text-2xl font-bold text-slate-900">Terima kasih atas penilaian Anda!</h1>
    <p class="text-sm text-slate-500">Masukan Anda membantu kami memberikan layanan terbaik untuk anabul.</p>

    <div class="card mt-6 text-left">
        <p class="text-sm font-bold text-slate-800">{{ $booking->doctor->name }}</p>
        <p class="mt-1 text-xl text-amber-500">{{ str_repeat('★', $booking->rating->stars) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $booking->rating->stars) }}</span></p>
        @if ($booking->rating->comment)
            <p class="mt-2 text-sm text-slate-600">“{{ $booking->rating->comment }}”</p>
        @endif
        <p class="mt-3 text-[11px] text-slate-400">Dikirim {{ $booking->rating->created_at->locale('id')->translatedFormat('j F Y, H:i') }}</p>
    </div>

    <div class="mt-5 space-y-2">
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-block">Kembali ke Dashboard</a>
        <a href="{{ route('booking.show', $booking) }}" class="btn btn-outline btn-block">Lihat Detail Booking</a>
    </div>
</div>
@endsection
