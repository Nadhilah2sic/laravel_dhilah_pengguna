{{--
    Partial form Pelanggan (dipakai create & edit)
    Param : $action, $method (POST|PUT), $pelanggan (opsi, saat edit)
    Nilai input: old() (repopulate) -> fallback data model.
--}}
<form action="{{ $action }}" method="POST">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="row mb-4">
        <div class="col-lg-4 col-sm-6">
            <div class="mb-3">
                <label for="first_name" class="form-label">First name</label>
                <input type="text" id="first_name" name="first_name"
                    class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name', $pelanggan->first_name ?? '') }}" required>
                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last name</label>
                <input type="text" id="last_name" name="last_name"
                    class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name', $pelanggan->last_name ?? '') }}" required>
                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="col-lg-4 col-sm-6">
            <div class="mb-3">
                <label for="birthday" class="form-label">Birthday</label>
                <input type="date" id="birthday" name="birthday"
                    class="form-control @error('birthday') is-invalid @enderror"
                    value="{{ old('birthday', $pelanggan->birthday ?? '') }}" required>
                @error('birthday') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                @php $gender = old('gender', $pelanggan->gender ?? ''); @endphp
                <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach (['Male', 'Female', 'Other'] as $opt)
                        <option value="{{ $opt }}" @selected($gender === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="col-lg-4 col-sm-12">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $pelanggan->email ?? '') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" id="phone" name="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $pelanggan->phone ?? '') }}" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @include('admin.partials.form-buttons', ['cancelUrl' => route('pelanggan.index')])
        </div>
    </div>
</form>
