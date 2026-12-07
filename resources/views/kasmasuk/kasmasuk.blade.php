
@extends('layouts.layout')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Kas Masuk</h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <a href="{{ route('kasmasuk.create') }}"
               class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No Transaksi</th>
                            <th>Tanggal</th>
                            <th>Memo</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kasmasuk as $km)

                        <tr>
                            <td>{{ $km->nokm }}</td>
                            <td>{{ $km->tglkm }}</td>
                            <td>{{ $km->memokm }}</td>
                            <td>
                                Rp {{ number_format($km->jmlkmd, 0, ',', '.') }}
                            </td>

                            <td class="text-nowrap">

                                <a href="{{ route('kasmasuk.show', $km->id) }}"
                                   class="btn btn-dark btn-sm">
                                    Detail
                                </a>

                                <form action="{{ route('kasmasuk.destroy', $km->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data Kas Masuk
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
