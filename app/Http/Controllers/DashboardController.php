<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya admin yang sudah login yang boleh membuka dashboard
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        $now   = Carbon::now()->locale('id');
        $user  = Auth::user();

        // Inisial nama untuk avatar (maks. 2 huruf)
        $initials = collect(preg_split('/\s+/', trim($user->name)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');

        // ---- Data ringkasan (contoh/statik sesuai desain; ganti dengan query asli nanti) ----
        $stats = [
            ['label' => 'Booking hari ini', 'value' => 24, 'note' => '↑ 12% dari kemarin',    'tone' => 'mint',   'icon' => 'calendar'],
            ['label' => 'Perlu verifikasi',  'value' => 8,  'note' => '3 permintaan baru',      'tone' => 'orange', 'icon' => 'clipboard'],
            ['label' => 'Antrean aktif',     'value' => 12, 'note' => '2 sedang diperiksa',     'tone' => 'violet', 'icon' => 'list'],
            ['label' => 'Kunjungan selesai', 'value' => 16, 'note' => '67% booking hari ini',   'tone' => 'green',  'icon' => 'check'],
        ];

        // ---- Grafik tren booking 7 hari terakhir ----
        $values = [3, 15, 7, 28, 18, 33, 40];
        $days   = collect(range(7, 1))->map(fn ($i) => $now->copy()->subDays($i));
        $chart  = $this->buildChart($values, 40);
        $chart['labels'] = $days->map(fn ($d) => $d->translatedFormat('j M'))->all();
        $chart['range']  = $days->first()->translatedFormat('j F') . ' – ' . $days->last()->translatedFormat('j F Y');

        $bookings = [
            ['kode' => 'BK-2026-0031', 'hewan' => 'Milo · Nadia Putri',  'dokter' => 'drh. Rina Maharani', 'tanggal' => '2 Nov 2026',  'jam' => '09.00 – 09.30', 'status' => 'Disetujui', 'tone' => 'blue'],
            ['kode' => 'BK-2026-0028', 'hewan' => 'Milo · Nadia Putri',  'dokter' => 'drh. Salsa Putri',   'tanggal' => '28 Okt 2026', 'jam' => '10.00 – 10.30', 'status' => 'Selesai',   'tone' => 'green'],
        ];

        return view('admin.klinik.dashboard', [
            'user'       => $user,
            'initials'   => $initials,
            'today'      => $now->translatedFormat('l, j F Y'),
            'stats'      => $stats,
            'chart'      => $chart,
            'pending'    => 8,
            'bookings'   => $bookings,
        ]);
    }

    /**
     * Ubah deret angka menjadi path SVG yang halus (kurva Catmull-Rom -> Bezier).
     * Area gambar: 1000 x 200 (x: kiri-kanan, y: 0 = nilai maks, 200 = nol).
     */
    private function buildChart(array $values, int $max): array
    {
        $w = 1000; $h = 200;
        $n = count($values);
        $pts = [];
        foreach ($values as $i => $v) {
            $pts[] = [$i * $w / ($n - 1), $h - ($v / $max) * $h];
        }

        $d = sprintf('M%.1f,%.1f', $pts[0][0], $pts[0][1]);
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $pts[max($i - 1, 0)];
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            $p3 = $pts[min($i + 2, $n - 1)];
            $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
            $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
            $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
            $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;
            // Jaga agar kurva tidak keluar dari area gambar
            $c1y = min(max($c1y, 0), $h);
            $c2y = min(max($c2y, 0), $h);
            $d .= sprintf(' C%.1f,%.1f %.1f,%.1f %.1f,%.1f', $c1x, $c1y, $c2x, $c2y, $p2[0], $p2[1]);
        }

        return [
            'line' => $d,
            'area' => $d . " L{$w},{$h} L0,{$h} Z",
            'max'  => $max,
        ];
    }
}
