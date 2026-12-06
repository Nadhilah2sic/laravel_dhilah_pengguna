@extends('layouts.admin')
@section('title', 'Kelola Booking')
@section('crumb', 'Verifikasi Booking')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Kelola Booking</h1>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">+ Tambah Booking</a>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap gap-2">
        <input name="q" value="{{ $search }}" class="input max-w-xs" placeholder="Cari kode / hewan / pemilik">
        <select name="status" class="input max-w-[200px]">
            <option value="">Semua status</option>
            @foreach (\App\Models\Booking::STATUS_LABELS as $k => $l)
                <option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="card mt-4 overflow-x-auto p-0">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Hewan / Pemilik</th>
                    <th class="px-4 py-3">Dokter</th><th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Status</th><th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $b->code }}</td>
                        <td class="px-4 py-3">{{ $b->pet->name }}<span class="block text-xs text-slate-400">{{ $b->owner->name }}</span></td>
                        <td class="px-4 py-3">{{ $b->doctor->name }}</td>
                        <td class="px-4 py-3">{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}<span class="block text-xs text-slate-400">{{ $b->time_label }}</span></td>
                        <td class="px-4 py-3"><span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline">Detail</a>
                                <a href="{{ route('admin.bookings.edit', $b) }}" class="btn btn-outline">Ubah</a>
                                <form method="POST" action="{{ route('admin.bookings.destroy', $b) }}" onsubmit="return confirm('Hapus booking {{ $b->code }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</div>
@endsection
