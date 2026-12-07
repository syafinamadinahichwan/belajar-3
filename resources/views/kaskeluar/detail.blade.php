
@extends('layouts.layout')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Detail Kas Keluar</h1>
<hr>

<div class="card shadow mb-4">
    <div class="card-body">

        <div class="form-group row">

            <div class="col-md-5">
                <label>Nomor Transaksi</label>

                <input type="text" class="form-control"
                       value="{{ $kaskeluar->nokk }}" disabled>
            </div>

            <div class="col-md-5">
                <label>Tanggal Transaksi</label>

                <input type="date" class="form-control"
                       value="{{ $kaskeluar->tglkk }}" disabled>
            </div>

        </div>

        <div class="form-group row">
            <div class="col-md-10">

                <label>Memo</label>

                <textarea class="form-control"
                          disabled>{{ $kaskeluar->memokk }}</textarea>

            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-10">

                <label>Total Pengeluaran</label>

                <input type="text" class="form-control"
                       value="Rp {{ number_format($kaskeluar->jmkk,0,',','.') }}"
                       disabled>

            </div>
        </div>

        <hr>

        <h6>Data Akun Yang Digunakan</h6>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead>
                    <tr class="text-center">
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Jumlah Debit</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kaskeluardet as $detail)

                    <tr>
                        <td>{{ $detail->kdakun }}</td>
                        <td>{{ $detail->nmakun }}</td>

                        <td class="text-right">
                            Rp {{ number_format($detail->nilcr,0,',','.') }}
                        </td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

        <a href="{{ route('kaskeluar.index') }}"
           class="btn btn-primary">
            Kembali
        </a>

    </div>
</div>

@endsection
