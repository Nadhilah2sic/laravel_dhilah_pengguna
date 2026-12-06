@extends('layouts.admin')
@section('title', 'Kelola Dokter')
@section('crumb', 'Jadwal Dokter')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Kelola Dokter</h1>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">+ Tambah Dokter</a>
    </div>

    <div class="mt-5 grid gap-4 md:grid-cols-2">
        @foreach ($doctors as $d)
            <div class="card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $d->name }}</p>
                        <p class="text-xs text-slate-500">{{ $d->specialization }}
                            @if ($d->ratings_count) · ★ {{ number_format($d->ratings_avg_stars, 1) }} ({{ $d->ratings_count }}) @endif
                        </p>
                    </div>
                    <span class="badge {{ $d->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <p class="mt-3 text-xs text-slate-500">
                    {{ $d->schedules->map(fn ($s) => $s->day_name.' '.$s->range)->implode(' · ') ?: 'Belum ada jadwal praktik.' }}
                </p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.doctors.edit', $d) }}" class="btn btn-outline">Ubah</a>
                    <form method="POST" action="{{ route('admin.doctors.destroy', $d) }}" onsubmit="return confirm('Hapus / nonaktifkan {{ $d->name }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline text-red-600">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
