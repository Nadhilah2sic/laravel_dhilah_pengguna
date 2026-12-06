@extends('layouts.admin.app')

@section('content')
    @include('admin.partials.page-header', [
        'title'       => 'Edit Pelanggan',
        'subtitle'    => 'Form untuk mengedit data pelanggan.',
        'breadcrumbs' => ['Pelanggan' => route('pelanggan.index'), 'Edit Pelanggan' => null],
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
                        'action'    => route('pelanggan.update', $dataPelanggan->pelanggan_id),
                        'method'    => 'PUT',
                        'pelanggan' => $dataPelanggan,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
