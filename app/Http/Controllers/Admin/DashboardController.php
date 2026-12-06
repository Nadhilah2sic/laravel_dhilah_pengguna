<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $countFor = fn ($date) => Booking::whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'approved', 'completed'])
            ->count();

        $bookingsToday = $countFor($today);
        $sameDayLastWeek = $countFor($today->copy()->subWeek());
        $delta = $sameDayLastWeek > 0
            ? (int) round(($bookingsToday - $sameDayLastWeek) / $sameDayLastWeek * 100)
            : null;

        $pending = Booking::where('status', 'pending')->count();
        $newPending = Booking::where('status', 'pending')->whereDate('created_at', $today)->count();

        $activeQuery = Booking::whereDate('booking_date', $today)->where('status', 'approved');
        $activeQueue = (clone $activeQuery)->count();
        $nextQueue = (clone $activeQuery)->orderBy('booking_time')->first();

        $completedToday = Booking::whereDate('booking_date', $today)->where('status', 'completed')->count();
        $completedPct = $bookingsToday > 0 ? (int) round($completedToday / $bookingsToday * 100) : 0;

        // Tren 7 hari terakhir: jumlah booking yang masuk (dibuat) per hari.
        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
        $perDay = Booking::whereDate('created_at', '>=', $days->first()->toDateString())
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $trend = $days->map(fn ($d) => [
            'label' => $d->locale('id')->translatedFormat('j M'),
            'value' => (int) ($perDay[$d->toDateString()] ?? 0),
        ])->values();

        $recent = Booking::with(['pet', 'doctor', 'owner'])->latest()->latest('id')->take(5)->get();

        return view('admin.dashboard', [
            'stats' => compact('bookingsToday', 'delta', 'pending', 'newPending', 'activeQueue', 'nextQueue', 'completedToday', 'completedPct'),
            'trend' => $trend,
            'trendFrom' => $days->first(),
            'trendTo' => $days->last(),
            'recent' => $recent,
        ]);
    }
}
