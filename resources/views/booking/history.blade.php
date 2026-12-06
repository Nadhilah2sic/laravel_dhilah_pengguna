@extends('layouts.app')
@section('title', 'Riwayat Booking')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Booking</h1>
            <p class="text-sm text-slate-500">Semua booking yang pernah Anda buat.</p>
        </div>
        <a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary">Buat Booking Baru</a>
    </div>

    <div class="mt-5 flex flex-wrap gap-2 text-xs">
        <a href="{{ route('booking.history') }}" class="badge {{ $filter ? 'bg-white text-slate-600 border border-slate-200' : 'bg-blue-500 text-white' }}">Semua</a>
        @foreach (\App\Models\Booking::STATUS_LABELS as $key => $label)
            <a href="{{ route('booking.history', ['status' => $key]) }}" class="badge {{ $filter === $key ? 'bg-blue-500 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="mt-4 space-y-3">
        @forelse ($bookings as $b)
            <div class="card flex flex-wrap items-center justify-between gap-3 hover:border-blue-300">
                <a href="{{ route('booking.show', $b) }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">{{ $b->pet->emoji }}</span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $b->pet->name }} <span class="font-normal text-slate-400">· {{ $b->code }}</span></p>
                        <p class="text-xs text-slate-500">{{ $b->doctor->name }} · {{ $b->booking_date->locale('id')->translatedFormat('j F Y') }}, {{ $b->time_label }}</p>
                    </div>
                </a>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($b->status === 'completed' && ! $b->rating)
                        <span class="badge bg-amber-100 text-amber-700">Belum dinilai</span>
                    @endif
                    <span class="badge {{ $b->status_color }}">{{ $b->status_label }}</span>
                    <a href="{{ route('booking.show', $b) }}" class="btn btn-outline">Detail</a>
                    @if ($b->can_edit)
                        <a href="{{ route('booking.edit', $b) }}" class="btn btn-outline">Ubah</a>
                    @endif
                    @if ($b->can_delete)
                        <form method="POST" action="{{ route('booking.destroy', $b) }}" onsubmit="return confirm('Hapus booking {{ $b->code }} dari riwayat?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline text-red-600">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="card text-center text-sm text-slate-500">Belum ada booking{{ $filter ? ' dengan status ini' : '' }}.</div>
        @endforelse
    </div>

    <div class="mt-5">{{ $bookings->links() }}</div>
</div>
@endsection
