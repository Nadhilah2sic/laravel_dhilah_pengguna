@extends('layouts.admin')
@section('title', 'Booking '.$booking->code)
@section('crumb', 'Verifikasi Booking')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    @include('partials.flash')
    <a href="{{ route('admin.bookings.index') }}" class="text-xs font-medium text-blue-600 hover:underline">← Semua booking</a>
    <div class="mt-1 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900">{{ $booking->code }}</h1>
        <span class="badge {{ $booking->status_color }}">{{ $booking->status_label }}</span>
        @if ($booking->queue_number)<span class="badge bg-slate-900 text-white">Antrian {{ $booking->queue_number }}</span>@endif
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Hewan & pemilik</h2>
                <dl class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-400">Hewan</dt><dd class="font-medium">{{ $booking->pet->name }} — {{ $booking->pet->description }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Pemilik</dt><dd class="font-medium">{{ $booking->owner->name }}</dd></div>
                    <div><dt class="text-xs text-slate-400">WhatsApp</dt><dd class="font-medium"><a class="text-blue-600 hover:underline" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $booking->owner->phone)) }}">{{ $booking->owner->phone }}</a></dd></div>
                    <div><dt class="text-xs text-slate-400">Email</dt><dd class="font-medium">{{ $booking->owner->email }}</dd></div>
                </dl>
            </div>
            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Kunjungan</h2>
                <dl class="mt-3 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Dokter</dt><dd class="font-medium">{{ $booking->doctor->name }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Jadwal</dt><dd class="font-medium">{{ $booking->date_label }}, {{ $booking->time_label }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Keluhan</dt><dd>{{ $booking->complaint }}</dd></div>
                    @if ($booking->notes)<div><dt class="text-xs text-slate-400">Catatan pemilik</dt><dd>{{ $booking->notes }}</dd></div>@endif
                    @if ($booking->admin_message)<div><dt class="text-xs text-slate-400">Alasan penolakan</dt><dd>{{ $booking->admin_message }}</dd></div>@endif
                    @if ($booking->doctor_notes)<div><dt class="text-xs text-slate-400">Catatan dokter</dt><dd>{{ $booking->doctor_notes }}</dd></div>@endif
                    @if ($booking->rating)<div><dt class="text-xs text-slate-400">Penilaian</dt><dd class="text-amber-500">{{ str_repeat('★', $booking->rating->stars) }} <span class="text-slate-600">{{ $booking->rating->comment }}</span></dd></div>@endif
                </dl>
            </div>
        </div>

        <aside class="space-y-4">
            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Kelola data</h2>
                <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-outline btn-block mt-3">Ubah booking</a>
                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Hapus booking {{ $booking->code }}? Tindakan ini tidak dapat dibatalkan.')" class="mt-2">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline btn-block text-red-600">Hapus booking</button>
                </form>
            </div>
            @if ($booking->status === 'pending')
                <div class="card">
                    <h2 class="text-sm font-bold text-slate-800">Tinjau booking</h2>
                    <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="mt-3">
                        @csrf
                        <button class="btn btn-success btn-block">Setujui & beri nomor antrian</button>
                    </form>
                    <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                        @csrf
                        <label class="label" for="admin_message">Alasan penolakan</label>
                        <textarea id="admin_message" name="admin_message" rows="2" class="input @error('admin_message') input-error @enderror" required>{{ old('admin_message') }}</textarea>
                        @error('admin_message')<p class="field-error">{{ $message }}</p>@enderror
                        <button class="btn btn-danger btn-block">Tolak booking</button>
                    </form>
                </div>
            @elseif ($booking->status === 'approved')
                <div class="card">
                    <h2 class="text-sm font-bold text-slate-800">Selesaikan kunjungan</h2>
                    <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}" class="mt-3 space-y-2">
                        @csrf
                        <label class="label" for="doctor_notes">Catatan dokter</label>
                        <textarea id="doctor_notes" name="doctor_notes" rows="4" class="input @error('doctor_notes') input-error @enderror" placeholder="Diagnosa, tindakan, saran perawatan…" required>{{ old('doctor_notes') }}</textarea>
                        @error('doctor_notes')<p class="field-error">{{ $message }}</p>@enderror
                        <button class="btn btn-primary btn-block">Tandai selesai</button>
                    </form>
                </div>
            @else
                <div class="card text-sm text-slate-500">Tidak ada aksi untuk booking berstatus “{{ $booking->status_label }}”.</div>
            @endif
        </aside>
    </div>
</div>
@endsection
