<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    /** Antrean kunjungan pada satu tanggal (default hari ini). */
    public function index(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);

        $date = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : today();

        $bookings = Booking::with(['pet', 'doctor', 'owner'])
            ->whereDate('booking_date', $date->toDateString())
            ->whereIn('status', ['approved', 'completed'])
            ->orderBy('booking_time')
            ->orderBy('queue_number')
            ->get();

        $waiting = $bookings->where('status', 'approved');

        return view('admin.queue.index', [
            'date' => $date,
            'bookings' => $bookings,
            'waiting' => $waiting,
            'done' => $bookings->where('status', 'completed'),
            'next' => $waiting->first(),
            'byDoctor' => $bookings->groupBy(fn ($b) => $b->doctor->name),
        ]);
    }
}
