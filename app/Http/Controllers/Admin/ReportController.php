<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Rating;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);

        $base = fn () => Booking::whereBetween('booking_date', [$from->toDateString(), $to->toDateString()]);

        $byStatus = $base()->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        $perDoctor = $base()
            ->selectRaw("doctor_id, COUNT(*) as total, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->groupBy('doctor_id')
            ->get();

        $names = Doctor::pluck('name', 'id');

        $avgRatings = Rating::join('bookings', 'bookings.id', '=', 'ratings.booking_id')
            ->whereBetween('bookings.booking_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('ratings.doctor_id as doctor_id, AVG(ratings.stars) as avg_stars')
            ->groupBy('ratings.doctor_id')
            ->pluck('avg_stars', 'doctor_id');

        $bookings = $base()
            ->with(['pet', 'doctor', 'owner'])
            ->orderByDesc('booking_date')
            ->orderByDesc('booking_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'total' => (int) $byStatus->sum(),
            'byStatus' => $byStatus,
            'perDoctor' => $perDoctor,
            'names' => $names,
            'avgRatings' => $avgRatings,
            'bookings' => $bookings,
        ]);
    }

    /** Unduh laporan sebagai CSV (bisa dibuka di Excel). */
    public function export(Request $request)
    {
        [$from, $to] = $this->range($request);
        $filename = 'laporan-booking-'.$from->toDateString().'_'.$to->toDateString().'.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar
            fputcsv($out, ['Kode', 'Tanggal', 'Jam', 'Hewan', 'Jenis', 'Pemilik', 'Telepon', 'Dokter', 'Keluhan', 'Status', 'Antrian', 'Rating']);

            Booking::with(['pet', 'doctor', 'owner', 'rating'])
                ->whereBetween('booking_date', [$from->toDateString(), $to->toDateString()])
                ->chunkById(200, function ($rows) use ($out) {
                    foreach ($rows as $b) {
                        fputcsv($out, [
                            $b->code,
                            $b->booking_date->toDateString(),
                            substr($b->booking_time, 0, 5),
                            $b->pet?->name,
                            $b->pet?->species,
                            $b->owner?->name,
                            $b->owner?->phone,
                            $b->doctor?->name,
                            $b->complaint,
                            $b->status_label,
                            $b->queue_number,
                            $b->rating?->stars,
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Rentang tanggal laporan: default bulan ini; urutan terbalik dibetulkan otomatis. */
    private function range(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $from = $request->filled('dari') ? Carbon::parse($request->dari) : today()->startOfMonth();
        $to = $request->filled('sampai') ? Carbon::parse($request->sampai) : today()->endOfMonth();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from->startOfDay(), $to->startOfDay()];
    }
}
