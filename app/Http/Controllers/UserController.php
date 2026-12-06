<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Daftar seluruh user.
     */
    public function index()
    {
        $data['dataUser'] = User::orderBy('name')->get();
        return view('admin.user.index', $data);
    }

    /**
     * Form tambah user.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Simpan user baru (password di-hash dengan Hash::make).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], $this->messages(), $this->attributes());

        $data['name']     = $validated['name'];
        $data['email']    = $validated['email'];
        $data['password'] = Hash::make($validated['password']);

        User::create($data);

        return redirect()->route('user.index')->with('success', 'Penambahan Data User Berhasil!');
    }

    /**
     * Form edit user.
     */
    public function edit(string $id)
    {
        $data['dataUser'] = User::findOrFail($id);
        return view('admin.user.edit', $data);
    }

    /**
     * Update user. Password hanya diganti bila kolom password diisi.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ], $this->messages(), $this->attributes());

        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Perubahan Data User Berhasil!');
    }

    /**
     * Hapus user.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data User Berhasil Dihapus!');
    }

    /**
     * Pesan validasi (Bahasa Indonesia).
     */
    private function messages(): array
    {
        return [
            'required'            => ':attribute wajib diisi.',
            'email'               => 'Format :attribute tidak valid.',
            'max'                 => ':attribute maksimal :max karakter.',
            'min'                 => ':attribute minimal :min karakter.',
            'unique'              => ':attribute sudah digunakan.',
            'confirmed'           => 'Konfirmasi :attribute tidak cocok.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name'     => 'Nama',
            'email'    => 'Email',
            'password' => 'Password',
        ];
    }
}
