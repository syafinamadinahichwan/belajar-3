
@extends('layouts.layout')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Input Kas Keluar</h1>
<hr>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">

        <form action="{{ route('kaskeluar.store') }}" method="POST">

            @csrf

            <div class="form-group row">

                <div class="col-md-5">
                    <label>Nomor Transaksi</label>

                    <input type="text" name="notrans"
                           class="form-control"
                           value="{{ $nomor }}" readonly>
                </div>

                <div class="col-md-5">
                    <label>Tanggal Transaksi</label>

                    <input type="date" name="tgltr"
                           class="form-control"
                           value="{{ old('tgltr',date('Y-m-d')) }}"
                           required>
                </div>

            </div>

            <div class="form-group row">
                <div class="col-md-10">

                    <label>Memo</label>

                    <textarea name="memo"
                              class="form-control"
                              required>{{ old('memo') }}</textarea>

                </div>
            </div>

            <hr>

            <div class="form-group row">

                <div class="col-md-6">
                    <label>Akun</label>

                    @for($i=1;$i<=3;$i++)

                        <select name="idakun{{ $i }}"
                                class="form-control mb-2">

                            <option value="0">--Pilih Akun--</option>

                            @foreach($akun as $akn)

                                <option value="{{ $akn->id }}"
                                    {{ old('idakun'.$i)==$akn->id ? 'selected' : '' }}>

                                    {{ $akn->kdakun }} |
                                    {{ $akn->nmakun }}

                                </option>

                            @endforeach

                        </select>

                    @endfor
                </div>

                <div class="col-md-4">

                    <label>Jumlah Pengeluaran</label>

                    @for($i=1;$i<=3;$i++)

                        <input type="number"
                               id="txt{{ $i }}"
                               name="txt{{ $i }}"
                               class="form-control mb-2"
                               value="{{ old('txt'.$i,0) }}"
                               min="0"
                               oninput="sum()">

                    @endfor

                </div>

            </div>

            <div class="form-group row">
                <div class="col-md-10">

                    <label>Total Pengeluaran</label>

                    <input type="number" id="total"
                           name="total"
                           class="form-control"
                           value="0" readonly>

                </div>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('kaskeluar.index') }}"
               class="btn btn-primary">
                Kembali
            </a>

        </form>

    </div>
</div>

<script>
function sum() {
    let total = 0;

    for (let i = 1; i <= 3; i++) {
        total += Number(
            document.getElementById('txt' + i).value
        ) || 0;
    }

    document.getElementById('total').value = total;
}

sum();
</script>

@endsection
