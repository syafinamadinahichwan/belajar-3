
@extends('layouts.layout')

@section('content')

<style>
    .akun-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .akun-table {
        width: 100%;
        table-layout: auto;
        font-size: 13px;
        border-collapse: collapse;
    }

    .akun-table th {
        background-color: #f8f9fc;
        color: #5a5c69;
        text-align: center;
        vertical-align: middle !important;
        padding: 10px 8px !important;
        white-space: nowrap;
    }

    .akun-table td {
        padding: 9px 8px !important;
        vertical-align: middle !important;
    }

    .akun-table th:last-child,
    .akun-table td:last-child {
        min-width: 145px;
        text-align: center;
        white-space: nowrap;
    }

    .akun-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 6px;
    }

    .akun-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
        font-size: 12px;
        padding: 5px 9px;
        margin: 0;
    }

    .akun-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .akun-add {
        margin-bottom: 15px;
    }
</style>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        Data Akun Rekening
    </h1>
</div>

<hr>

<div class="akun-card">

    <div class="akun-add text-right">
        <a href="{{ route('akun.create') }}"
           class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm"></i>
            Tambah
        </a>
    </div>

    <div class="akun-table-wrapper">

        <table class="table table-bordered akun-table"
               id="dataTable"
               cellspacing="0">

            <thead>
                <tr>
                    <th>Kode Akun</th>
                    <th>Nama Akun</th>
                    <th>Sub Klasifikasi</th>
                    <th>Klasifikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($akun as $akn)
                <tr>
                    <td>{{ $akn->kdakun }}</td>
                    <td>{{ $akn->nmakun }}</td>
                    <td>{{ $akn->subklasifikasi }}</td>
                    <td>{{ $akn->klasifikasi }}</td>

                    <td>
                        <div class="akun-actions">

                            <a href="{{ route('akun.edit', [$akn->id]) }}"
                               class="btn btn-sm btn-success">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>

                            <a href="/akun/hapus/{{ $akn->id }}"
                               onclick="return confirm('Yakin Ingin menghapus data?')"
                               class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                                Hapus
                            </a>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection
