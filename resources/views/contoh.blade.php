@extends('layouts.layout')

@section('title', 'Contoh Halaman ' . $nomor . ' - ProjectSIA')

@section('content')
<h1 class="h3 text-gray-800 mb-4">
    Contoh Halaman {{ $nomor }}
</h1>

<div class="card shadow-sm">
    <div class="card-header font-weight-bold text-primary">
        Menu Level 1 - {{ $nomor }}
    </div>

    <div class="card-body">
        <p>
            Kamu berhasil membuka halaman
            {{ $nomor }} melalui menu bertingkat.
        </p>

        <p class="text-muted mb-0">
            Halaman ini merupakan contoh navigasi template.
            Isi transaksi akuntansi belum ditentukan pada pertemuan 9.
        </p>
    </div>
</div>
@endsection