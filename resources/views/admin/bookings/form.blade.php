@extends('layouts.admin')
@section('title', $booking->exists ? 'Ubah Booking '.$booking->code : 'Tambah Booking')
@section('crumb', 'Verifikasi Booking')

@section('content')
@php
    $curOwner = old('user_id', $booking->user_id);
    $curPet = old('pet_id', $booking->pet_id);
    $curStatus = old('status', $booking->status ?: 'pending');
    $curTime = old('booking_time', $booking->exists ? substr($booking->booking_time, 0, 5) : '');
    $curDate = old('booking_date', $booking->booking_date?->toDateString());
@endphp
<div class="mx-auto max-w-3xl px-4 py-8">
    <a href="{{ $booking->exists ? route('admin.bookings.show', $booking) : route('admin.bookings.index') }}" class="text-xs font-medium text-blue-600 hover:underline">← Kembali</a>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $booking->exists ? 'Ubah Booking '.$booking->code : 'Tambah Booking' }}</h1>
    <p class="text-sm text-slate-500">{{ $booking->exists ? 'Perbarui data kunjungan, jadwal, atau status.' : 'Buat booking atas nama pemilik hewan (misalnya pasien yang mendaftar lewat telepon / WhatsApp).' }}</p>

    <form method="POST" action="{{ $booking->exists ? route('admin.bookings.update', $booking) : route('admin.bookings.store') }}" class="card mt-5 space-y-4">
        @csrf
        @if ($booking->exists) @method('PUT') @endif

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label class="label" for="user_id">Pemilik</label>
                <select id="user_id" name="user_id" class="input @error('user_id') input-error @enderror" required>
                    <option value="">— Pilih pemilik —</option>
                    @foreach ($owners as $o)
                        <option value="{{ $o->id }}" @selected((string) $curOwner === (string) $o->id)>{{ $o->name }} ({{ $o->phone }})</option>
                    @endforeach
                </select>
                @error('user_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="pet_id">Hewan</label>
                <select id="pet_id" name="pet_id" class="input @error('pet_id') input-error @enderror" required>
                    <option value="">— Pilih hewan —</option>
                    @foreach ($owners as $o)
                        @foreach ($o->pets as $p)
                            <option value="{{ $p->id }}" data-owner="{{ $o->id }}" @selected((string) $curPet === (string) $p->id)>{{ $p->emoji }} {{ $p->name }} — {{ $p->species }}</option>
                        @endforeach
                    @endforeach
                    <option value="new" @selected($curPet === 'new')>＋ Hewan baru…</option>
                </select>
                @error('pet_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div id="newPet" class="grid gap-3 rounded-lg border border-dashed border-slate-300 p-3 sm:grid-cols-2" hidden>
            <div>
                <label class="label" for="new_pet_name">Nama hewan baru</label>
                <input id="new_pet_name" name="new_pet_name" value="{{ old('new_pet_name') }}" class="input @error('new_pet_name') input-error @enderror">
                @error('new_pet_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="new_pet_species">Jenis hewan</label>
                <select id="new_pet_species" name="new_pet_species" class="input @error('new_pet_species') input-error @enderror">
                    @foreach (\App\Models\Pet::SPECIES as $s)
                        <option value="{{ $s }}" @selected(old('new_pet_species') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('new_pet_species')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <div>
                <label class="label" for="doctor_id">Dokter</label>
                <select id="doctor_id" name="doctor_id" class="input @error('doctor_id') input-error @enderror" required>
                    <option value="">— Pilih dokter —</option>
                    @foreach ($doctors as $d)
                        <option value="{{ $d->id }}" @selected((string) old('doctor_id', $booking->doctor_id) === (string) $d->id)>{{ $d->name }}{{ $d->is_active ? '' : ' (nonaktif)' }}</option>
                    @endforeach
                </select>
                @error('doctor_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="booking_date">Tanggal</label>
                <input id="booking_date" type="date" name="booking_date" value="{{ $curDate }}" class="input @error('booking_date') input-error @enderror" required>
                @error('booking_date')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="booking_time">Jam</label>
                <select id="booking_time" name="booking_time" class="input @error('booking_time') input-error @enderror" required>
                    @if ($curTime)<option value="{{ $curTime }}" selected>{{ $curTime }}</option>@endif
                </select>
                <p id="slotsHint" class="mt-1 text-[11px] text-slate-400">Pilih dokter dan tanggal untuk melihat jam kosong.</p>
                @error('booking_time')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="label" for="complaint">Keluhan</label>
            <textarea id="complaint" name="complaint" rows="3" class="input @error('complaint') input-error @enderror" required>{{ old('complaint', $booking->complaint) }}</textarea>
            @error('complaint')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="notes">Catatan pemilik (opsional)</label>
            <textarea id="notes" name="notes" rows="2" class="input @error('notes') input-error @enderror">{{ old('notes', $booking->notes) }}</textarea>
            @error('notes')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="border-t border-slate-100 pt-4">
            <label class="label" for="status">Status</label>
            <select id="status" name="status" class="input max-w-xs" required>
                @foreach (\App\Models\Booking::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" @selected($curStatus === $k)>{{ $l }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
            <p class="mt-1 text-[11px] text-slate-400">Nomor antrian dibuat otomatis saat status “Disetujui”.</p>
        </div>

        <div id="rejectBox" hidden>
            <label class="label" for="admin_message">Alasan penolakan</label>
            <textarea id="admin_message" name="admin_message" rows="2" class="input @error('admin_message') input-error @enderror">{{ old('admin_message', $booking->admin_message) }}</textarea>
            @error('admin_message')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div id="doneBox" hidden>
            <label class="label" for="doctor_notes">Catatan dokter</label>
            <textarea id="doctor_notes" name="doctor_notes" rows="3" class="input @error('doctor_notes') input-error @enderror" placeholder="Diagnosa, tindakan, saran perawatan…">{{ old('doctor_notes', $booking->doctor_notes) }}</textarea>
            @error('doctor_notes')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ $booking->exists ? route('admin.bookings.show', $booking) : route('admin.bookings.index') }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">{{ $booking->exists ? 'Simpan Perubahan' : 'Simpan Booking' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const $ = (id) => document.getElementById(id);
    const owner = $('user_id'), pet = $('pet_id'), doctor = $('doctor_id'), date = $('booking_date');
    const time = $('booking_time'), hint = $('slotsHint');
    const slotUrl = @json(route('admin.bookings.slots'));
    const ignoreId = @json($booking->id);
    let wantedTime = @json($curTime);

    // Hewan hanya yang milik pemilik terpilih
    function filterPets() {
        [...pet.options].forEach((o) => {
            if (!o.value) return;
            o.hidden = o.value !== 'new' && o.dataset.owner !== owner.value;
        });
        const cur = pet.selectedOptions[0];
        if (cur && cur.hidden) pet.value = '';
        $('newPet').hidden = pet.value !== 'new';
    }

    async function loadSlots() {
        if (!doctor.value || !date.value) { hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam kosong.'; return; }
        hint.textContent = 'Memuat jam…';
        try {
            const q = new URLSearchParams({doctor_id: doctor.value, date: date.value});
            if (ignoreId) q.set('ignore', ignoreId);
            const res = await fetch(`${slotUrl}?${q}`, {headers: {'Accept': 'application/json'}});
            const data = await res.json();
            const keep = wantedTime || time.value;
            time.innerHTML = '';
            const slots = data.slots || [];
            if (!slots.length) {
                hint.textContent = 'Tidak ada jam kosong pada tanggal ini (dokter tidak praktik / penuh).';
                return;
            }
            hint.textContent = slots.length + ' jam tersedia.';
            time.add(new Option('— Pilih jam —', ''));
            slots.forEach((t) => time.add(new Option(t, t, false, t === keep)));
            wantedTime = null;
        } catch (e) { hint.textContent = 'Gagal memuat jam. Muat ulang halaman.'; }
    }

    function toggleStatus() {
        $('rejectBox').hidden = $('status').value !== 'rejected';
        $('doneBox').hidden = $('status').value !== 'completed';
    }

    owner.addEventListener('change', filterPets);
    pet.addEventListener('change', () => { $('newPet').hidden = pet.value !== 'new'; });
    doctor.addEventListener('change', () => { wantedTime = null; loadSlots(); });
    date.addEventListener('change', () => { wantedTime = null; loadSlots(); });
    $('status').addEventListener('change', toggleStatus);

    filterPets(); toggleStatus(); loadSlots();
</script>
@endpush
