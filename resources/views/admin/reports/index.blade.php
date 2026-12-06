@extends('layouts.admin')
@section('title', 'Laporan')
@section('crumb', 'Laporan')

@section('content')
<div class="mx-auto max-w-6xl">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Booking</h1>
            <p class="text-xs text-slate-500">{{ $from->locale('id')->translatedFormat('j F Y') }} – {{ $to->locale('id')->translatedFormat('j F Y') }}</p>
        </div>
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <div><label class="label" for="dari">Dari</label><input id="dari" type="date" name="dari" value="{{ $from->toDateString() }}" class="input"></div>
            <div><label class="label" for="sampai">Sampai</label><input id="sampai" type="date" name="sampai" value="{{ $to->toDateString() }}" class="input"></div>
            <button class="btn btn-primary">Terapkan</button>
        </form>
    </div>

    <div class="mt-3 flex flex-wrap gap-2 print:hidden">
        <a href="{{ route('admin.reports.export', ['dari' => $from->toDateString(), 'sampai' => $to->toDateString()]) }}" class="btn btn-outline"><x-icon name="download" class="h-4 w-4" /> Unduh CSV</a>
        <button type="button" onclick="window.print()" class="btn btn-outline"><x-icon name="printer" class="h-4 w-4" /> Cetak</button>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="card"><p class="text-xs text-slate-500">Total booking</p><p class="mt-1 text-3xl font-bold text-slate-900">{{ $total }}</p></div>
        @foreach (\App\Models\Booking::STATUS_LABELS as $key => $label)
            <div class="card"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 text-3xl font-bold text-slate-900">{{ (int) ($byStatus[$key] ?? 0) }}</p></div>
        @endforeach
    </div>

    <div class="card mt-4">
        <h2 class="text-sm font-bold text-slate-800">Per dokter</h2>
        <div class="mt-2 overflow-x-auto">
            <table class="w-full min-w-[480px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] text-slate-500"><tr><th class="px-3 py-2 font-medium">Dokter</th><th class="px-3 py-2 font-medium">Total booking</th><th class="px-3 py-2 font-medium">Selesai</th><th class="px-3 py-2 font-medium">Rata-rata rating</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perDoctor as $row)
                        <tr>
                            <td class="px-3 py-2.5 font-medium text-slate-800">{{ $names[$row->doctor_id] ?? '—' }}</td>
                            <td class="px-3 py-2.5">{{ $row->total }}</td>
                            <td class="px-3 py-2.5">{{ (int) $row->completed }}</td>
                            <td class="px-3 py-2.5">{{ isset($avgRatings[$row->doctor_id]) ? number_format($avgRatings[$row->doctor_id], 1).' ★' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-5 text-center text-slate-500">Tidak ada data pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <h2 class="text-sm font-bold text-slate-800">Daftar booking</h2>
        <div class="mt-2 overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] text-slate-500"><tr><th class="px-3 py-2 font-medium">Kode</th><th class="px-3 py-2 font-medium">Hewan / Pemilik</th><th class="px-3 py-2 font-medium">Dokter</th><th class="px-3 py-2 font-medium">Jadwal</th><th class="px-3 py-2 font-medium">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $b)
                        <tr>
                            <td class="px-3 py-2.5 text-xs font-bold text-slate-800"><a href="{{ route('admin.bookings.show', $b) }}" class="hover:underline">{{ $b->code }}</a></td>
                            <td class="px-3 py-2.5 text-xs">{{ $b->pet->name }}<span class="block text-slate-400">{{ $b->owner->name }}</span></td>
                            <td class="px-3 py-2.5 text-xs">{{ $b->doctor->name }}</td>
                            <td class="px-3 py-2.5 text-xs">{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}<span class="block text-slate-400">{{ $b->time_label }}</span></td>
                            <td class="px-3 py-2.5"><span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-5 text-center text-slate-500">Tidak ada booking pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 print:hidden">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
