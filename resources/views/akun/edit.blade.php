
@extends('layouts.layout')

@section('content')

<form action="{{ route('akun.update', [$akun->id]) }}" method="POST">
    @csrf
    @method('PUT')

    <fieldset>
        <legend>Input Data Akun</legend>

        <div class="form-group row">

            <div class="col-md-5">
                <label for="kode">Kode Akun</label>
                <input
                    id="kode"
                    type="text"
                    name="kode"
                    class="form-control"
                    value="{{ $akun->kdakun }}"
                >
            </div>

            <div class="col-md-5">
                <label for="nama">Nama Akun</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    class="form-control"
                    value="{{ $akun->nmakun }}"
                >
            </div>

        </div>

        <div class="form-group row">

            <div class="col-md-5">
                <label for="klasifikasi">Klasifikasi Akun</label>

                <select
                    id="klasifikasi"
                    name="klasifikasi"
                    class="form-control"
                >

                    <option value="">--Pilih Klasifikasi--</option>

                    <option value="Harta"
                        {{ $akun->klasifikasi == 'Harta' ? 'selected' : '' }}>
                        Harta
                    </option>

                    <option value="Kewajiban"
                        {{ $akun->klasifikasi == 'Kewajiban' ? 'selected' : '' }}>
                        Kewajiban
                    </option>

                    <option value="Modal"
                        {{ $akun->klasifikasi == 'Modal' ? 'selected' : '' }}>
                        Modal
                    </option>

                    <option value="Pendapatan"
                        {{ $akun->klasifikasi == 'Pendapatan' ? 'selected' : '' }}>
                        Pendapatan
                    </option>

                    <option value="Biaya Atas Pendapatan"
                        {{ $akun->klasifikasi == 'Biaya Atas Pendapatan' ? 'selected' : '' }}>
                        Biaya Atas Pendapatan
                    </option>

                    <option value="Pengeluaran Operasional"
                        {{ $akun->klasifikasi == 'Pengeluaran Operasional' ? 'selected' : '' }}>
                        Pengeluaran Operasional
                    </option>

                    <option value="Pendapatan Lain"
                        {{ $akun->klasifikasi == 'Pendapatan Lain' ? 'selected' : '' }}>
                        Pendapatan Lain
                    </option>

                </select>
            </div>

            <div class="col-md-5">
                <label for="subklas">Sub Klasifikasi</label>

                <input
                    id="subklas"
                    type="text"
                    name="subklas"
                    class="form-control"
                    value="{{ $akun->subklasifikasi }}"
                >
            </div>

        </div>

        <div class="col-md-10">

            <input
                type="submit"
                class="btn btn-success btn-send"
                value="Update"
            >

            <input
                type="button"
                class="btn btn-primary btn-send"
                value="Kembali"
                onclick="history.go(-1)"
            >

        </div>

        <hr>

    </fieldset>
</form>

@endsection
