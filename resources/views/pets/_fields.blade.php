@php $p = $pet ?? null; @endphp
<div class="grid gap-3 sm:grid-cols-2">
    <div>
        <label class="label" for="name">Nama hewan</label>
        <input id="name" name="name" value="{{ old('name', $p?->name) }}" class="input @error('name') input-error @enderror" placeholder="Contoh: Milo" required>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="species">Jenis hewan</label>
        <select id="species" name="species" class="input @error('species') input-error @enderror" required>
            @foreach (\App\Models\Pet::SPECIES as $s)
                <option value="{{ $s }}" @selected(old('species', $p?->species) === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('species')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="breed">Ras</label>
        <input id="breed" name="breed" value="{{ old('breed', $p?->breed) }}" class="input" placeholder="Contoh: Persia">
    </div>
    <div>
        <label class="label" for="gender">Jenis kelamin</label>
        <select id="gender" name="gender" class="input">
            <option value="">— Pilih —</option>
            @foreach (['Jantan', 'Betina'] as $g)
                <option value="{{ $g }}" @selected(old('gender', $p?->gender) === $g)>{{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="age">Usia</label>
        <input id="age" name="age" value="{{ old('age', $p?->age) }}" class="input" placeholder="Contoh: 2 tahun">
    </div>
</div>
