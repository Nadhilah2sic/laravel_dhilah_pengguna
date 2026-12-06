@extends('layouts.admin.app')

@section('content')
    @include('admin.partials.page-header', [
        'title'       => 'Tambah Pelanggan',
        'subtitle'    => 'Form untuk menambahkan data pelanggan baru.',
        'breadcrumbs' => ['Pelanggan' => route('pelanggan.index'), 'Tambah Pelanggan' => null],
        'actionUrl'   => route('pelanggan.index'),
        'actionLabel' => 'Kembali',
        'actionClass' => 'btn-primary',
    ])

    @include('admin.partials.alert')

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    @include('admin.pelanggan._form', [
                        'action' => route('pelanggan.store'),
                        'method' => 'POST',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
