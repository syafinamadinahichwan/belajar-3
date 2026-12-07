
@extends('layouts.layout')

@section('content')

<style>
    /* Tampilan tabel Data Pengguna */
    .user-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    #dataTable {
        width: 100% !important;
        table-layout: auto;
        border-collapse: collapse;
    }

    #dataTable th,
    #dataTable td {
        white-space: nowrap;
        vertical-align: middle;
        padding: 12px 10px;
        height: auto;
    }

    #dataTable th {
        text-align: center;
    }

    #dataTable th:last-child,
    #dataTable td:last-child {
        min-width: 160px;
        text-align: center;
    }

    #dataTable td:last-child .btn {
        display: inline-block !important;
        white-space: nowrap;
        margin: 3px;
    }

    #dataTable td:last-child a {
        word-break: normal;
        overflow-wrap: normal;
    }
</style>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Pengguna</h1>
</div>

<hr>

<div class="card-header py-3" align="right">
    <a href="{{ route('user.create') }}"
       class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i>
        Tambah
    </a>
</div>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div class="card-body">

        <div class="table-responsive user-table-wrapper">

            <table class="table table-bordered"
                   id="dataTable"
                   width="100%"
                   cellspacing="0">

                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($user as $usr)
                    <tr>
                        <td>{{ $usr->username }}</td>
                        <td>{{ $usr->name }}</td>
                        <td>{{ $usr->email }}</td>
                        <td>{{ $usr->roles }}</td>
                        <td>{{ $usr->status }}</td>

                        <td align="center">

                            <a href="{{ route('user.edit', [$usr->id]) }}"
                               class="btn btn-sm btn-success shadow-sm">
                                <i class="fas fa-edit fa-sm text-white-50"></i>
                                Edit
                            </a>

                            <a href="/user/hapus/{{ $usr->id }}"
                               onclick="return confirm('Yakin Ingin menghapus data?')"
                               class="btn btn-sm btn-danger shadow-sm">
                                <i class="fas fa-trash-alt fa-sm text-white-50"></i>
                                Hapus
                            </a>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
