@extends('layouts.app')
@section('title', 'Buat Booking — Data Hewan')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Buat Booking Baru</h1>
    <p class="mb-5 text-sm text-slate-500">Isi kebutuhan kunjungan dengan langkah-langkah berikut.</p>

    @include('booking._stepper', ['step' => 1])

    <form method="POST" action="{{ route('booking.store-pet') }}" class="grid gap-4 lg:grid-cols-3">
        @csrf
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Data hewan</h2>
            <p class="mb-4 text-xs text-slate-500">Langkah 1 dari 3 · Pilih hewan atau tambahkan hewan baru.</p>

            <div class="space-y-3">
                <div>
                    <label class="label" for="pet_id">Pilih hewan</label>
                    <select id="pet_id" name="pet_id" class="input">
                        <option value="">+ Hewan baru</option>
                        @foreach ($pets as $pet)
                            <option value="{{ $pet->id }}"
                                data-name="{{ $pet->name }}" data-species="{{ $pet->species }}"
                                data-breed="{{ $pet->breed }}" data-gender="{{ $pet->gender }}" data-age="{{ $pet->age }}"
                                @selected((string) old('pet_id', $draft['pet_id'] ?? '') === (string) $pet->id)>
                                {{ $pet->name }} — {{ trim($pet->species.' '.$pet->breed) }}
                            </option>
                        @endforeach
                    </select>
                    @error('pet_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                @php
                    $v = fn ($k) => old($k, $draft[$k] ?? '');
                @endphp
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama hewan</label>
                        <input id="name" name="name" value="{{ $v('name') }}" class="input @error('name') input-error @enderror" required>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="species">Jenis hewan</label>
                        <select id="species" name="species" class="input" required>
                            @foreach (\App\Models\Pet::SPECIES as $s)
                                <option value="{{ $s }}" @selected($v('species') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('species')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="breed">Ras</label>
                        <input id="breed" name="breed" value="{{ $v('breed') }}" class="input">
                    </div>
                    <div>
                        <label class="label" for="gender">Jenis kelamin</label>
                        <select id="gender" name="gender" class="input">
                            <option value="">— Pilih —</option>
                            @foreach (['Jantan', 'Betina'] as $g)
                                <option value="{{ $g }}" @selected($v('gender') === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="age">Usia</label>
                        <input id="age" name="age" value="{{ $v('age') }}" class="input" placeholder="Contoh: 2 tahun">
                    </div>
                </div>

                <div>
                    <label class="label" for="complaint">Keluhan utama</label>
                    <textarea id="complaint" name="complaint" rows="3" class="input @error('complaint') input-error @enderror" placeholder="Ceritakan gejala yang dialami hewan Anda" required>{{ $v('complaint') }}</textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Semakin jelas keluhan, semakin siap dokter menangani.</p>
                    @error('complaint')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="notes">Catatan tambahan (opsional)</label>
                    <input id="notes" name="notes" value="{{ $v('notes') }}" class="input" placeholder="Riwayat alergi, obat yang sedang dikonsumsi, dll.">
                </div>
            </div>

            <div class="mt-5 flex justify-between">
                <a href="{{ route('dashboard') }}" class="btn btn-outline">Batal</a>
                <button class="btn btn-primary">Lanjutkan →</button>
            </div>
        </div>

        <aside class="space-y-3">
            <div class="card">
                <h3 class="text-sm font-bold text-slate-800">Hewan terpilih</h3>
                <div class="mt-3 flex items-center gap-3">
                    <span id="sideEmoji" class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">🐾</span>
                    <div>
                        <p id="sideName" class="text-sm font-semibold text-slate-800">—</p>
                        <p id="sideDesc" class="text-xs text-slate-500">Isi data hewan di samping</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-teal-200 bg-teal-50 p-4 text-xs text-teal-800">
                Data hewan akan tersimpan otomatis di akun Anda setelah booking dikirim, sehingga lain kali tidak perlu mengisi ulang.
            </div>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const $ = (id) => document.getElementById(id);
    const emojis = {Kucing: '🐱', Anjing: '🐶', Kelinci: '🐰', Burung: '🐦'};

    function refreshSide() {
        $('sideName').textContent = $('name').value || '—';
        const desc = [($('species').value + ' ' + $('breed').value).trim(), $('gender').value, $('age').value].filter(Boolean).join(' · ');
        $('sideDesc').textContent = desc || 'Isi data hewan di samping';
        $('sideEmoji').textContent = emojis[$('species').value] || '🐾';
    }

    $('pet_id').addEventListener('change', (e) => {
        const o = e.target.selectedOptions[0];
        $('name').value = o.dataset.name || '';
        $('species').value = o.dataset.species || 'Kucing';
        $('breed').value = o.dataset.breed || '';
        $('gender').value = o.dataset.gender || '';
        $('age').value = o.dataset.age || '';
        refreshSide();
    });
    ['name', 'species', 'breed', 'gender', 'age'].forEach((id) => $(id).addEventListener('input', refreshSide));
    refreshSide();
</script>
@endpush
