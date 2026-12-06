@php
    $user = auth()->user();
    $active = fn (string ...$patterns) => request()->routeIs(...$patterns) ? 'nav-link-active' : '';
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
        <a href="{{ $user ? route('dashboard') : route('home') }}">
            @include('partials.logo')
        </a>

        <nav class="flex items-center gap-4 sm:gap-6">
            @guest
                <a href="{{ route('home') }}#layanan" class="nav-link hidden sm:inline">Layanan</a>
                <a href="{{ route('schedule') }}" class="nav-link hidden sm:inline {{ $active('schedule') }}">Dokter Kami</a>
                <a href="{{ route('home') }}#cara" class="nav-link hidden sm:inline">Cara Booking</a>
                <a href="{{ route('login') }}" class="nav-link {{ $active('login') }}">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}" class="nav-link {{ $active('dashboard') }}">Dashboard</a>
                <a href="{{ route('schedule') }}" class="nav-link {{ $active('schedule') }}">Jadwal Dokter</a>
                <a href="{{ route('booking.history') }}" class="nav-link {{ $active('booking.history', 'booking.show', 'rating.*') }}">Riwayat Booking</a>

                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-500 text-xs font-bold text-white">{{ $user->initials }}</span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-xs font-semibold text-slate-800">{{ $user->name }}</span>
                            <span class="block text-[11px] text-slate-500">Pemilik hewan</span>
                        </span>
                    </summary>
                    <div class="absolute right-0 mt-2 w-48 rounded-lg border border-slate-200 bg-white p-1 shadow-lg">
                        <a href="{{ route('pets.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Data hewan saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="block w-full rounded-md px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                        </form>
                    </div>
                </details>
            @endauth
        </nav>
    </div>
</header>
