<?php

namespace App\Http\Controllers;

use App\Models\Doctor;

class HomeController extends Controller
{
    public function index()
    {
        $doctors = Doctor::active()->with('schedules')->take(3)->get();

        return view('home', compact('doctors'));
    }

    public function schedule()
    {
        $doctors = Doctor::active()->with('schedules')->withAvg('ratings', 'stars')->withCount('ratings')->get();

        return view('schedule', compact('doctors'));
    }
}
