
@extends('layouts.layout')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Detail Kas Masuk
    </h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">
                Detail Transaksi Kas Masuk
            </h6>

        </div>

        <div class="card-body">

            <div class="form-group">

                <label>No Transaksi</label>

                <input type="text"
                       class="form-control"
                       value="{{ $kasmasuk->nokm }}"
                       disabled>

            </div>

            <div class="form-group">

                <label>Tanggal Transaksi</label>

                <input type="date"
                       class="form-control"
                       value="{{ $kasmasuk->tglkm }}"
                       disabled>

            </div>

            <div class="form-group">

                <label>Memo</label>

                <textarea class="form-control"
                          disabled>{{ $kasmasuk->memokm }}</textarea>

            </div>

            <div class="form-group">

                <label>Total Pemasukan</label>

                <input type="text"
                       class="form-control"
                       value="Rp {{ number_format($kasmasuk->jmlkmd, 0, ',', '.') }}"
                       disabled>

            </div>

            <hr>

            <h5 class="mb-3">
                Data Akun yang Digunakan
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>Kode Akun</th>
                            <th>Nama Akun</th>
                            <th>Jumlah Debit</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($kasmasukdet as $det)

                        <tr>

                            <td>{{ $det->kdakun }}</td>

                            <td>{{ $det->nmakun }}</td>

                            <td>
                                Rp {{ number_format($det->nildb, 0, ',', '.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3" class="text-center">
                                Belum ada detail transaksi
                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <a href="{{ route('kasmasuk.index') }}"
               class="btn btn-primary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection
