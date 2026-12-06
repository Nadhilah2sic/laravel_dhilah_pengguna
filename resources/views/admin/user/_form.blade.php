{{--
    Partial form User (dipakai create & edit)
    Param : $action, $method (POST|PUT), $user (opsi, saat edit)
    - old() untuk repopulate setelah validasi gagal (password tidak pernah diisi ulang)
    - saat edit, password boleh dikosongkan (tidak diubah)
--}}
@php $isEdit = isset($user); @endphp

<form action="{{ $action }}" method="POST" autocomplete="off">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name ?? '') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email ?? '') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="col-lg-6">
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    autocomplete="new-password" @required(!$isEdit)>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @else
                    <div class="form-text">
                        {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="form-control" autocomplete="new-password" @required(!$isEdit)>
            </div>

            @include('admin.partials.form-buttons', ['cancelUrl' => route('user.index')])
        </div>
    </div>
</form>
