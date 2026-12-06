<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = $request->integer('dokter') ?: null;

        $doctors = Doctor::withAvg('ratings', 'stars')->withCount('ratings')->orderBy('name')->get();

        $distribution = Rating::selectRaw('stars, COUNT(*) as c')->groupBy('stars')->pluck('c', 'stars');
        $total = (int) $distribution->sum();
        $average = $total ? round(Rating::avg('stars'), 1) : null;

        $reviews = Rating::with(['doctor', 'booking.pet', 'booking.owner'])
            ->when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.ratings.index', compact('doctors', 'distribution', 'total', 'average', 'reviews', 'doctorId'));
    }
}
