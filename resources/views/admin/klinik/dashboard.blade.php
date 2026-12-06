<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Klinik — KHP Vet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-admin.css') }}">
</head>
<body>
<div class="shell">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo"><img src="{{ asset('assets/images/logo-khp-vet.png') }}" alt="Logo KHP Vet"></span>
            <span class="brand-name">KHP Vet</span>
        </div>

        <nav class="menu">
            <p class="menu-label">Ringkasan</p>
            <a href="{{ route('dashboard.index') }}" class="active">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>

            <p class="menu-label">Manajemen</p>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                Jadwal Dokter
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                Verifikasi Booking
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Manajemen Antrean
            </a>

            <p class="menu-label">Transaksi</p>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>
                Rekap Rating Dokter
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
                Laporan
            </a>
        </nav>

        <div class="sidebar-bottom menu">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ================= MAIN ================= --}}
    <div class="main">
        <header class="topbar">
            <div class="crumb">Klinik / Dashboard</div>
            <div class="top-right">
                <label class="search">
                    <svg class="ic" style="width:15px;height:15px" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari booking, pemilik...">
                </label>
                <span class="bell" aria-label="Notifikasi">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                </span>
                <div class="profile">
                    <div class="avatar">{{ $initials }}</div>
                    <div>
                        <div class="profile-name">{{ $user->name }}</div>
                        <div class="profile-role">Admin Klinik</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>Dashboard Klinik</h1>
                    <p>{{ $today }} · Ringkasan aktivitas klinik hari ini.</p>
                </div>
                <a href="#" class="btn-outline">
                    Lihat Laporan
                    <svg class="ic" viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
            </div>

            {{-- Kartu statistik --}}
            <section class="stats">
                @foreach ($stats as $s)
                    <div class="card stat">
                        <div>
                            <div class="label">{{ $s['label'] }}</div>
                            <div class="value">{{ $s['value'] }}</div>
                            <div class="note">{{ $s['note'] }}</div>
                        </div>
                        <span class="stat-icon tone-{{ $s['tone'] }}">
                            @switch($s['icon'])
                                @case('calendar')
                                    <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    @break
                                @case('clipboard')
                                    <svg class="ic" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                                    @break
                                @case('list')
                                    <svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                                    @break
                                @case('check')
                                    <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                    @break
                            @endswitch
                        </span>
                    </div>
                @endforeach
            </section>

            {{-- Grafik + aktivitas --}}
            <section class="grid-2">
                <div class="card panel">
                    <h2>Tren Booking</h2>
                    <p class="sub">{{ $chart['range'] }}</p>

                    <div class="chart-meta">
                        <span>Jumlah booking</span>
                        <span class="legend"><i></i> Booking masuk</span>
                    </div>

                    <div class="chart">
                        <div class="chart-y">
                            <span>40</span><span>30</span><span>20</span><span>10</span><span>0</span>
                        </div>
                        <div class="chart-body">
                            <div class="plot">
                                @foreach ([0, 25, 50, 75, 100] as $top)
                                    <span class="gl" style="top: {{ $top }}%"></span>
                                @endforeach
                                <svg viewBox="0 0 1000 200" preserveAspectRatio="none" aria-label="Grafik tren booking">
                                    <defs>
                                        <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0" stop-color="#14b8a6" stop-opacity=".18"/>
                                            <stop offset="1" stop-color="#14b8a6" stop-opacity=".04"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="{{ $chart['area'] }}" fill="url(#areaFill)"/>
                                    <path d="{{ $chart['line'] }}" fill="none" stroke="#14b8a6" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                                </svg>
                            </div>
                            <div class="chart-x">
                                @foreach ($chart['labels'] as $i => $label)
                                    <span style="left: {{ $i * 100 / (count($chart['labels']) - 1) }}%">{{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card panel activity">
                    <h2>Aktivitas hari ini</h2>
                    <div class="row">
                        <span>Menunggu verifikasi</span>
                        <span class="pill pill-wait">Menunggu</span>
                    </div>
                    <div class="big">{{ $pending }} booking</div>
                    <p class="hint">Verifikasi data sebelum jadwal kunjungan dimulai.</p>
                    <a href="#" class="btn-primary">
                        Periksa Booking
                        <svg class="ic" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </section>

            {{-- Booking terbaru --}}
            <section class="card table-card">
                <h2>Booking Terbaru</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Booking / Hewan</th>
                                <th>Dokter</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $b)
                                <tr>
                                    <td>
                                        <div class="code">{{ $b['kode'] }}</div>
                                        <div class="meta">{{ $b['hewan'] }}</div>
                                    </td>
                                    <td>{{ $b['dokter'] }}</td>
                                    <td>
                                        <div>{{ $b['tanggal'] }}</div>
                                        <div class="meta">{{ $b['jam'] }}</div>
                                    </td>
                                    <td><span class="pill pill-{{ $b['tone'] }}">{{ $b['status'] }}</span></td>
                                    <td><a href="#" class="act">Periksa →</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="#" class="all-link">Lihat semua booking →</a>
            </section>
        </main>
    </div>
</div>
</body>
</html>
