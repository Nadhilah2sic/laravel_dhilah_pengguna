@extends('layouts.app')
@section('title', 'Data Hewan')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    <h1 class="text-2xl font-bold text-slate-900">Data Hewan</h1>
    <p class="text-sm text-slate-500">Kelola hewan peliharaan Anda agar booking lebih cepat.</p>

    <a href="{{ route('dashboard') }}" class="btn btn-outline mt-3">← Kembali</a>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="space-y-3 lg:col-span-2">
            @forelse ($pets as $pet)
                <div class="card flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-2xl">{{ $pet->emoji }}</span>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $pet->name }}</p>
                            <p class="text-xs text-slate-500">{{ $pet->description }}</p>
                            <p class="text-[11px] text-slate-400">{{ $pet->bookings_count }} booking</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('booking.create', ['baru' => 1, 'hewan' => $pet->id]) }}" class="btn btn-primary">Booking</a>
                        <a href="{{ route('pets.edit', $pet) }}" class="btn btn-outline">Ubah</a>
                        <form method="POST" action="{{ route('pets.destroy', $pet) }}" onsubmit="return confirm('Hapus data {{ $pet->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline text-red-600">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card text-sm text-slate-500">Belum ada hewan terdaftar.</div>
            @endforelse
        </div>

        <div class="card h-fit">
            <h2 class="mb-3 text-sm font-bold text-slate-800">Tambah hewan</h2>
            <form method="POST" action="{{ route('pets.store') }}" class="space-y-3">
                @csrf
                @include('pets._fields')
                <button class="btn btn-primary btn-block">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection