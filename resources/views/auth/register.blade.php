@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="mx-auto grid max-w-5xl items-center gap-10 px-4 py-10 md:grid-cols-2">
    <div class="hidden md:block">
        <h1 class="text-3xl font-extrabold leading-tight text-slate-900">Satu akun, semua kebutuhan anabul.</h1>
        <p class="mt-2 text-sm text-slate-600">Atur data hewan, booking dokter, dan pantau riwayat kunjungan dalam satu tempat.</p>
        <div class="mt-6 aspect-[360/220] max-w-sm rounded-3xl bg-white p-4 shadow-sm">@include('partials.pets-illustration')</div>
        <ul class="mt-5 space-y-2 text-sm text-slate-600">
            <li>✔ Booking cepat, tanpa telepon</li>
            <li>✔ Pantau status & nomor antrian</li>
            <li>✔ Data hewan tersimpan aman</li>
        </ul>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-bold text-slate-900">Buat akun pemilik</h2>
        <p class="mb-4 text-xs text-slate-500">Lengkapi data berikut untuk mulai booking.</p>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" placeholder="Nama lengkap Anda" required autofocus>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" placeholder="nama@email.com" required>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" class="input @error('phone') input-error @enderror" placeholder="08xxxxxxxxxx" required>
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="input @error('password') input-error @enderror" placeholder="Minimal 8 karakter" required>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Konfirmasi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ulangi kata sandi" required>
            </div>
            <label class="flex items-start gap-2 text-xs text-slate-600">
                <input type="checkbox" name="terms" value="1" class="mt-0.5 rounded border-slate-300" @checked(old('terms'))>
                <span>Saya menyetujui syarat & ketentuan penggunaan {{ config('clinic.name') }}.</span>
            </label>
            @error('terms')<p class="field-error">{{ $message }}</p>@enderror

            <button class="btn btn-primary btn-block">Daftar →</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Masuk</a></p>
    </div>
</div>
@endsection
