@extends('layouts.app')
@section('title', 'Manajemen Antrean')
@section('breadcrumb', 'Manajemen Antrean')
@section('page_title', 'Manajemen Antrean')
@section('content')
<div class="page-intro"><div><p class="page-desc">Pantau urutan kunjungan dokter berdasarkan tanggal.</p></div><form method="GET" class="date-filter"><input type="date" name="date" value="{{ $date }}" class="input"><button class="btn btn-primary">Tampilkan</button></form></div>
<div class="panel"><div class="panel-head"><div><h2>Antrean {{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('l, j F Y') }}</h2><p>{{ $bookings->count() }} kunjungan terjadwal</p></div></div><div class="queue-grid">
@forelse($bookings as $b)<div class="queue-card"><div class="queue-number">{{ $b->queue_number ?? '-' }}</div><div class="queue-main"><strong>{{ $b->pet->name }}</strong><span>{{ $b->owner->name }} · {{ $b->doctor->name }}</span><span>{{ $b->time_label }} · {{ $b->status_label }}</span></div><a href="{{ route('admin.bookings.show',$b) }}" class="action-link">Detail →</a></div>@empty<div class="empty-state">Belum ada antrean untuk tanggal ini.</div>@endforelse
</div></div>
@endsection
