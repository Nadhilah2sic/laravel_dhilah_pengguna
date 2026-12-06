@extends('layouts.admin.app')

@section('content')
    @include('admin.partials.page-header', [
        'title'       => 'Data User',
        'subtitle'    => 'List data seluruh user',
        'breadcrumbs' => ['User' => null],
        'actionUrl'   => route('user.create'),
        'actionLabel' => 'Tambah User',
    ])

    @include('admin.partials.alert')

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-user" class="table table-centered table-nowrap mb-0 rounded">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0">No</th>
                                    <th class="border-0">Nama</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Dibuat</th>
                                    <th class="border-0 rounded-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dataUser as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                                        <td>
                                            @include('admin.partials.table-actions', [
                                                'editUrl'   => route('user.edit', $item->id),
                                                'deleteUrl' => route('user.destroy', $item->id),
                                                'confirm'   => 'Hapus user ini?',
                                            ])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-gray-500">Belum ada data user.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
