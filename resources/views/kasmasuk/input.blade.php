
@extends('layouts.layout')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Input Kas Masuk</h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Tambah Data Kas Masuk
            </h6>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('kasmasuk.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label>No Transaksi</label>

                    <input type="text"
                           name="notrans"
                           class="form-control"
                           value="{{ $nomor }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label>Tanggal Transaksi</label>

                    <input type="date"
                           name="tgltr"
                           class="form-control"
                           value="{{ old('tgltr', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Memo</label>

                    <textarea name="memo"
                              class="form-control"
                              required>{{ old('memo') }}</textarea>
                </div>

                <input type="hidden"
                       name="idkm"
                       value="{{ $nomorawal ?? '' }}">

                <hr>

                <h5>Data Akun yang Digunakan</h5>

                @for ($i = 1; $i <= 3; $i++)

                <div class="row">

                    <div class="col-md-8">

                        <div class="form-group">

                            <label>Akun {{ $i }}</label>

                            <select name="idakun{{ $i }}"
                                    class="form-control">

                                <option value="0">
                                    -- Pilih Akun --
                                </option>

                                @foreach ($akun as $a)

                                <option value="{{ $a->id }}"
                                    {{ old('idakun'.$i) == $a->id ? 'selected' : '' }}>

                                    {{ $a->kdakun }} | {{ $a->nmakun }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="form-group">

                            <label>Jumlah {{ $i }}</label>

                            <input type="number"
                                   name="txt{{ $i }}"
                                   id="txt{{ $i }}"
                                   class="form-control"
                                   value="{{ old('txt'.$i, 0) }}"
                                   min="0"
                                   oninput="hitungTotal()">

                        </div>

                    </div>

                </div>

                @endfor

                <hr>

                <div class="form-group">

                    <label>Total Pemasukan</label>

                    <input type="number"
                           name="total"
                           id="total"
                           class="form-control"
                           value="0"
                           readonly>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('kasmasuk.index') }}"
                   class="btn btn-primary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<script>

    function hitungTotal() {

        let jumlah1 = parseFloat(
            document.getElementById('txt1').value
        ) || 0;

        let jumlah2 = parseFloat(
            document.getElementById('txt2').value
        ) || 0;

        let jumlah3 = parseFloat(
            document.getElementById('txt3').value
        ) || 0;

        document.getElementById('total').value =
            jumlah1 + jumlah2 + jumlah3;
    }

    hitungTotal();

</script>

@endsection
