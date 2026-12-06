<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    private function own(Booking $booking): Booking
    {
        abort_unless($booking->user_id === auth()->id(), 404);

        return $booking->load(['pet', 'doctor', 'rating']);
    }

    public function create(Booking $booking)
    {
        $this->own($booking);

        if ($booking->status !== 'completed') {
            return redirect()->route('booking.show', $booking)
                ->with('error', 'Penilaian hanya bisa diberikan setelah kunjungan selesai.');
        }

        if ($booking->rating) {
            return redirect()->route('rating.thanks', $booking);
        }

        return view('rating.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $this->own($booking);

        abort_unless($booking->status === 'completed', 403);

        if ($booking->rating) {
            return redirect()->route('rating.thanks', $booking);
        }

        $data = $request->validate([
            'stars' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'stars.required' => 'Pilih jumlah bintang terlebih dahulu.',
        ]);

        $booking->rating()->create([
            'doctor_id' => $booking->doctor_id,
            'user_id' => $request->user()->id,
            'stars' => $data['stars'],
            'comment' => $data['comment'] ?? null,
        ]);

        return redirect()->route('rating.thanks', $booking);
    }

    public function thanks(Booking $booking)
    {
        $this->own($booking);

        if (! $booking->rating) {
            return redirect()->route('rating.create', $booking);
        }

        return view('rating.thanks', compact('booking'));
    }
}
