@extends('layouts.app')
@section('title', 'Ubah Data Hewan')

@section('content')
<div class="mx-auto max-w-xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Ubah data {{ $pet->name }}</h1>
    <form method="POST" action="{{ route('pets.update', $pet) }}" class="card mt-5 space-y-3">
        @csrf @method('PUT')
        @include('pets._fields')
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('pets.index') }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
