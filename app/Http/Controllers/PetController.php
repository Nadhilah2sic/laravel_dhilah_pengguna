<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', Rule::in(Pet::SPECIES)],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['Jantan', 'Betina'])],
            'age' => ['nullable', 'string', 'max:50'],
        ];
    }

    private function own(Pet $pet): Pet
    {
        abort_unless($pet->user_id === auth()->id(), 404);

        return $pet;
    }

    public function index()
    {
        $pets = auth()->user()->pets()->withCount('bookings')->latest()->get();

        return view('pets.index', compact('pets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $request->user()->pets()->create($data);

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Pet $pet)
    {
        return view('pets.edit', ['pet' => $this->own($pet)]);
    }

    public function update(Request $request, Pet $pet)
    {
        $this->own($pet)->update($request->validate($this->rules()));

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $this->own($pet);

        if ($pet->bookings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Hewan ini masih memiliki booking aktif, tidak dapat dihapus.');
        }

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}
