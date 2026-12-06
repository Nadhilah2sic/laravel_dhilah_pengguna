<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class VerificationController extends Controller
{
    /** Daftar booking yang menunggu persetujuan admin. */
    public function index()
    {
        $bookings = Booking::with(['pet', 'doctor', 'owner'])
            ->where('status', 'pending')
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        $processed = Booking::with(['pet', 'doctor', 'owner'])
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('admin.verification.index', compact('bookings', 'processed'));
    }
}
