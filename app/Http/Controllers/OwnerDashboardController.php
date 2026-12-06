<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

/**
 * Dashboard pemilik hewan (halaman setelah login pemilik).
 */
class OwnerDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = [
            'pets' => $user->pets()->count(),
            'active' => $user->bookings()->whereIn('status', Booking::ACTIVE_STATUSES)->count(),
            'done' => $user->bookings()->where('status', 'completed')->count(),
        ];

        // Kunjungan terdekat: booking yang masih berjalan dan jadwalnya belum lewat.
        $upcoming = $user->bookings()
            ->with(['pet', 'doctor'])
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first();

        $pets = $user->pets()->latest()->take(4)->get();

        return view('dashboard', compact('stats', 'upcoming', 'pets'));
    }
}
