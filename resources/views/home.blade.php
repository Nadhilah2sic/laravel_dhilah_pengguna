@extends('layouts.app')
@section('title', 'Sahabat sehat untuk setiap anabul')

@section('content')
{{-- Hero --}}
<section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-12 md:grid-cols-2">
    <div>
        <span class="badge bg-teal-100 text-teal-700">🩺 Klinik hewan terpercaya</span>
        <h1 class="mt-4 text-4xl font-extrabold leading-tight text-slate-900">Sahabat sehat untuk setiap anabul.</h1>
        <p class="mt-3 max-w-md text-sm text-slate-600">
            Pemeriksaan rutin, vaksinasi, hingga perawatan khusus. Booking online dari rumah,
            pilih dokter dan jam yang Anda mau, lalu datang tanpa antre lama.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            @auth
                <a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary">Booking Sekarang →</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang →</a>
            @endauth
            <a href="{{ route('schedule') }}" class="btn btn-outline">Cek Jadwal Dokter</a>
        </div>
        <ul class="mt-4 flex flex-wrap gap-4 text-xs text-slate-500">
            <li>✔ Tanpa antre lama</li><li>✔ Dokter berpengalaman</li><li>✔ Notifikasi status booking</li>
        </ul>
    </div>
    <div class="relative w-full">
        <div class="w-full min-h-[380px] md:min-h-[460px] rounded-3xl bg-white p-4 shadow-sm flex items-center justify-center overflow-hidden">
            @include('partials.pets-illustration')
        </div>
        <div class="absolute -bottom-5 left-4 right-4 md:right-auto rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs shadow-sm">
            <p class="font-semibold text-slate-800">Jam buka: {{ config('clinic.hours') }}</p>
            <p class="text-slate-500">Jl. Kayangan No.29, Limbungan Baru, Rumbai, Kota Pekanbaru</p>
        </div>
    </div>
</section>

{{-- Layanan --}}
<section id="layanan" class="mx-auto max-w-6xl px-4 py-10">
    <h2 class="text-lg font-bold text-slate-900">Perawatan tepat, untuk setiap kebutuhan</h2>
    <div class="mt-5 grid gap-4 md:grid-cols-3">
        @foreach ([
            ['🩺', 'Pemeriksaan Umum', 'Cek kesehatan menyeluruh, pemeriksaan fisik, dan konsultasi keluhan harian anabul Anda.'],
            ['💉', 'Vaksin & Treatment', 'Program vaksinasi lengkap, obat cacing, dan perawatan pencegahan kutu serta jamur.'],
            ['✂️', 'Mandi & Bulu', 'Grooming higienis: mandi, potong kuku, dan perawatan bulu agar tetap bersih dan nyaman.'],
        ] as [$icon, $title, $text])
            <div class="card">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">{{ $icon }}</span>
                <h3 class="mt-3 text-sm font-bold text-slate-800">{{ $title }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Cara booking --}}
<section id="cara" class="mx-auto max-w-6xl px-4 py-10">
    <div class="card flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Booking mudah dalam 3 langkah</h2>
            <ol class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
                <li><b class="text-blue-600">1.</b> Isi data hewan & keluhan</li>
                <li><b class="text-blue-600">2.</b> Pilih dokter, tanggal & jam</li>
                <li><b class="text-blue-600">3.</b> Konfirmasi & kirim booking</li>
            </ol>
        </div>
        <a href="{{ auth()->check() ? route('booking.create', ['baru' => 1]) : route('register') }}" class="btn btn-primary">Mulai Booking</a>
    </div>
</section>

@if ($doctors->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 pb-14 pt-4">
    <div class="flex items-end justify-between">
        <h2 class="text-lg font-bold text-slate-900">Dokter kami</h2>
        <a href="{{ route('schedule') }}" class="text-sm font-medium text-blue-600 hover:underline">Lihat semua jadwal →</a>
    </div>
    <div class="mt-5 grid gap-4 md:grid-cols-3">
        @foreach ($doctors as $doctor)
            <div class="card">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-700">{{ mb_substr(str_replace('drh. ', '', $doctor->name), 0, 1) }}</span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $doctor->name }}</p>
                        <p class="text-xs text-slate-500">{{ $doctor->specialization }}</p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-500">{{ $doctor->bio }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection