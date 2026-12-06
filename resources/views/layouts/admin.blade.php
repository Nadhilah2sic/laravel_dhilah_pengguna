<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — {{ config('clinic.name', 'KHP Vet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $user = auth()->user();
    $pendingCount = \App\Models\Booking::where('status', 'pending')->count();

    $menu = [
        'RINGKASAN' => [
            ['Dashboard', 'grid', 'admin.dashboard', ['admin.dashboard']],
        ],
        'MANAJEMEN' => [
            ['Jadwal Dokter', 'calendar', 'admin.doctors.index', ['admin.doctors.*']],
            ['Verifikasi Booking', 'clipboard-check', 'admin.verification', ['admin.verification', 'admin.bookings.*']],
            ['Manajemen Antrean', 'list', 'admin.queue', ['admin.queue']],
        ],
        'TRANSAKSI' => [
            ['Rekap Rating Dokter', 'star', 'admin.ratings', ['admin.ratings']],
            ['Laporan', 'chart', 'admin.reports', ['admin.reports', 'admin.reports.*']],
        ],
    ];
@endphp
<body class="min-h-screen bg-[#eef4fd] text-slate-800 antialiased">

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-60 flex-col bg-[#12335f] px-4 py-5 text-slate-200 shadow-xl lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-1">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-500"><x-icon name="paw" class="h-6 w-6" /></span>
            <span class="text-lg font-bold text-white">{{ config('clinic.name', 'KHP Vet') }}</span>
        </a>

        <nav class="mt-6 flex-1 space-y-5 overflow-y-auto">
            @foreach ($menu as $group => $items)
                <div>
                    <p class="px-3 text-[10px] font-semibold tracking-widest text-slate-400">{{ $group }}</p>
                    <ul class="mt-2 space-y-1">
                        @foreach ($items as [$label, $icon, $route, $patterns])
                            @php $active = request()->routeIs(...$patterns); @endphp
                            <li>
                                <a href="{{ route($route) }}"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-blue-500 text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <x-icon :name="$icon" class="h-4 w-4" />
                                    <span class="flex-1">{{ $label }}</span>
                                    @if ($route === 'admin.verification' && $pendingCount > 0)
                                        <span class="rounded-full bg-amber-400 px-1.5 text-[10px] font-bold text-amber-950">{{ $pendingCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 pt-3">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                <x-icon name="logout" class="h-4 w-4" /> Keluar
            </button>
        </form>
    </aside>

    <div class="lg:pl-60">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-slate-200/70 bg-white/95 px-4 backdrop-blur lg:px-8">
            <button type="button" id="sidebarToggle" class="rounded-lg p-1.5 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <x-icon name="menu" />
            </button>
            <p class="hidden text-xs text-slate-500 sm:block">Klinik / <span class="font-medium text-slate-700">@yield('crumb', 'Dashboard')</span></p>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="relative ml-auto w-full max-w-xs">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input name="q" value="{{ request()->routeIs('admin.bookings.index') ? request('q') : '' }}" placeholder="Cari booking, pemilik…"
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-9 pr-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </form>

            <a href="{{ route('admin.verification') }}" class="relative rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" aria-label="Booking menunggu verifikasi">
                <x-icon name="bell" class="h-5 w-5" />
                @if ($pendingCount > 0)
                    <span class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">{{ $pendingCount }}</span>
                @endif
            </a>

            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">{{ $user->initials }}</span>
                <span class="hidden leading-tight sm:block">
                    <span class="block text-xs font-semibold text-slate-800">{{ $user->name }}</span>
                    <span class="block text-[11px] text-slate-500">Admin Klinik</span>
                </span>
            </div>
        </header>

        <main class="px-4 py-6 lg:px-8">
            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            const s = document.getElementById('sidebar');
            s.classList.toggle('hidden');
            s.classList.toggle('flex');
        });
    </script>
    @stack('scripts')
</body>
</html>
