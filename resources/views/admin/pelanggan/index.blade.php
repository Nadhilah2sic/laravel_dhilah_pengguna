@extends('layouts.admin.app')

@section('content')
    @include('admin.partials.page-header', [
        'title'       => 'Data Pelanggan',
        'subtitle'    => 'List data seluruh pelanggan',
        'breadcrumbs' => ['Pelanggan' => null],
        'actionUrl'   => route('pelanggan.create'),
        'actionLabel' => 'Tambah Pelanggan',
    ])

    @include('admin.partials.alert')

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-pelanggan" class="table table-centered table-nowrap mb-0 rounded">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0">First Name</th>
                                    <th class="border-0">Last Name</th>
                                    <th class="border-0">Birthday</th>
                                    <th class="border-0">Gender</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Phone</th>
                                    <th class="border-0 rounded-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPelanggan as $item)
                                    <tr>
                                        <td>{{ $item->first_name }}</td>
                                        <td>{{ $item->last_name }}</td>
                                        <td>{{ $item->birthday }}</td>
                                        <td>{{ $item->gender }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>
                                            @include('admin.partials.table-actions', [
                                                'editUrl'   => route('pelanggan.edit', $item->pelanggan_id),
                                                'deleteUrl' => route('pelanggan.destroy', $item->pelanggan_id),
                                                'confirm'   => 'Hapus pelanggan ini?',
                                            ])
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
