@extends('layouts.app')
@section('title', 'Jadwal Dokter')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Jadwal Dokter</h1>
    <p class="text-sm text-slate-500">Lihat hari praktik setiap dokter sebelum membuat booking.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($doctors as $doctor)
            <div class="card">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-700">{{ mb_substr(str_replace('drh. ', '', $doctor->name), 0, 1) }}</span>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $doctor->name }}</p>
                            <p class="text-xs text-slate-500">{{ $doctor->specialization }}</p>
                        </div>
                    </div>
                    @if ($doctor->ratings_count)
                        <span class="badge bg-amber-100 text-amber-700">★ {{ number_format($doctor->ratings_avg_stars, 1) }} ({{ $doctor->ratings_count }})</span>
                    @endif
                </div>

                @if ($doctor->bio)
                    <p class="mt-3 text-xs leading-relaxed text-slate-500">{{ $doctor->bio }}</p>
                @endif

                <table class="mt-4 w-full text-sm">
                    @forelse ($doctor->schedules as $s)
                        <tr class="border-t border-slate-100">
                            <td class="py-1.5 text-slate-600">{{ $s->day_name }}</td>
                            <td class="py-1.5 text-right font-medium text-slate-800">{{ $s->range }} WIB</td>
                        </tr>
                    @empty
                        <tr><td class="py-1.5 text-slate-500">Belum ada jadwal.</td></tr>
                    @endforelse
                </table>
            </div>
        @empty
            <div class="card md:col-span-2 text-sm text-slate-500">Belum ada dokter aktif.</div>
        @endforelse
    </div>

    @auth
        <div class="mt-6"><a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary">Buat Booking Baru</a></div>
    @else
        <div class="mt-6"><a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk Booking</a></div>
    @endauth
</div>
@endsection
