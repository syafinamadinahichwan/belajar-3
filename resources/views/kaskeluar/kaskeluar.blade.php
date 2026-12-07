
@extends('layouts.layout')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Data Kas Keluar</h1>
<hr>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow mb-4">

    <div class="card-header py-3 text-right">
        <a href="{{ route('kaskeluar.create') }}"
           class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered"
                   id="dataTable" width="100%" cellspacing="0">

                <thead>
                    <tr class="text-center">
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Memo</th>
                        <th>Jumlah</th>
                        <th style="min-width:160px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kaskeluar as $kk)
                    <tr>
                        <td>{{ $kk->nokk }}</td>
                        <td>{{ $kk->tglkk }}</td>
                        <td>{{ $kk->memokk }}</td>
                        <td class="text-right">
                            Rp {{ number_format($kk->jmkk,0,',','.') }}
                        </td>

                        <td class="text-center text-nowrap">

                            <a href="{{ route('kaskeluar.show',$kk->id) }}"
                               class="btn btn-dark btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>

                            <form action="{{ route('kaskeluar.destroy',$kk->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin Ingin Menghapus Data?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>

                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</div>

@endsection
