@extends('layouts.app')
@section('title', 'Masuk')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v={{ @filemtime(public_path('assets/css/login.css')) }}">
@endpush

@section('content')
<main class="login-page">
    <div class="login-wrap">
        {{-- Kiri: sapaan + ilustrasi --}}
        <section class="login-intro">
            <h1>Senang melihat Anda kembali.</h1>
            <p>Temani setiap langkah sehat Milo dan Bruno. Jadwal kunjungan berikutnya selalu dalam jangkauan.</p>

            <img src="{{ asset('assets/images/login-pets.png') }}" alt="Anjing dan kucing peliharaan" class="login-pets">

            <div class="login-secure">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.4 7.5 9.5 4.4-1.1 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m9 12 2.2 2.2L15.5 10"/></svg>
                <span>Data Anda aman dan terlindungi.</span>
            </div>
        </section>

        {{-- Kanan: kartu form --}}
        <section class="login-card">
            <h2>Masuk ke {{ config('clinic.name') }}</h2>
            <p class="login-card-sub">Kelola perawatan hewan kesayangan Anda.</p>

            @include('partials.flash')

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <label class="login-label" for="email">Alamat email</label>
                <div class="login-field">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                    <span class="login-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7.5 8 6 8-6"/></svg>
                    </span>
                </div>

                <label class="login-label" for="password">Kata sandi</label>
                <div class="login-field">
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="login-field-icon login-toggle" id="togglePassword" aria-label="Tampilkan kata sandi">
                        <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9.9 5.2A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.5 6.6A17 17 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 4.3-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="m3 3 18 18"/></svg>
                    </button>
                </div>

                <div class="login-row">
                    <label class="login-check">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span class="login-check-box" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        </span>
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="login-link login-link-sm">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="login-submit">
                    <span>Masuk</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <p class="login-foot">Belum punya akun? <a href="{{ route('register') }}" class="login-link">Daftar</a></p>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        var btn = document.getElementById('togglePassword');
        var input = document.getElementById('password');
        if (!btn || !input) return;
        // Awal: kata sandi tersembunyi -> ikon "mata dicoret"
        btn.classList.add('is-hidden');
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.classList.toggle('is-hidden', !show);
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>
@endpush
