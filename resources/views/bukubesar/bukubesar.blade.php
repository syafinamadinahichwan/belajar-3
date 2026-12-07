
@extends('layouts.layout')

@section('content')

<style>
    .bb-table th,
    .bb-table td {
        vertical-align: middle !important;
        padding: 12px !important;
        height: auto !important;
    }

    .bb-table th {
        white-space: nowrap;
    }

    .bb-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .bb-masuk {
        background-color: #e4f7ec;
        color: #198754;
    }

    .bb-keluar {
        background-color: #fde8eb;
        color: #dc3545;
    }

    .bb-summary {
        border-radius: 12px;
        background-color: #ffffff;
    }

    .bb-nominal {
        white-space: nowrap;
        font-weight: 600;
    }
</style>

@php
    $totalMasuk = $bukubesar->filter(function ($bb) {
        return str_starts_with($bb->notran, 'KM-');
    })->sum(function ($bb) {
        return $bb->jmldb + $bb->jmlcr;
    });

    $totalKeluar = $bukubesar->filter(function ($bb) {
        return str_starts_with($bb->notran, 'KK-');
    })->sum(function ($bb) {
        return $bb->jmldb + $bb->jmlcr;
    });
@endphp

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Data Buku Besar
    </h1>

    <!-- Ringkasan Transaksi -->

    <div class="row">

        <!-- Total Kas Masuk -->

        <div class="col-md-6 mb-4">

            <div class="card border-left-success shadow-sm
                        h-100 py-2 bb-summary">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold
                                        text-success text-uppercase mb-2">

                                Total Kas Masuk

                            </div>

                            <div class="h4 mb-0 font-weight-bold text-success">

                                Rp {{ number_format($totalMasuk, 0, ',', '.') }}

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-arrow-down fa-2x text-success"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Total Kas Keluar -->

        <div class="col-md-6 mb-4">

            <div class="card border-left-danger shadow-sm
                        h-100 py-2 bb-summary">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold
                                        text-danger text-uppercase mb-2">

                                Total Kas Keluar

                            </div>

                            <div class="h4 mb-0 font-weight-bold text-danger">

                                Rp {{ number_format($totalKeluar, 0, ',', '.') }}

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-arrow-up fa-2x text-danger"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Tabel Buku Besar -->

    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">

                <i class="fas fa-book mr-2"></i>
                Data Transaksi Buku Besar

            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover bb-table mb-0">

                    <thead>

                        <tr>
                            <th>No Transaksi</th>
                            <th>Tanggal Transaksi</th>
                            <th>Jenis Transaksi</th>
                            <th>Catatan</th>
                            <th class="text-right">Debet</th>
                            <th class="text-right">Kredit</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($bukubesar as $bb)

                        <tr>

                            <td class="font-weight-bold text-nowrap">

                                {{ $bb->notran }}

                            </td>

                            <td class="text-nowrap">

                                {{ $bb->tgltran
                                    ? date('d/m/Y', strtotime($bb->tgltran))
                                    : '-' }}

                            </td>

                            <td>

                                @if (str_starts_with($bb->notran, 'KM-'))

                                    <span class="bb-badge bb-masuk">

                                        <i class="fas fa-arrow-down"></i>
                                        Kas Masuk

                                    </span>

                                @elseif (str_starts_with($bb->notran, 'KK-'))

                                    <span class="bb-badge bb-keluar">

                                        <i class="fas fa-arrow-up"></i>
                                        Kas Keluar

                                    </span>

                                @else

                                    <span class="badge badge-secondary">

                                        Transaksi Lain

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $bb->catatan }}

                            </td>

                            <td class="text-right bb-nominal
                                {{ $bb->jmldb > 0 ? 'text-success' : 'text-muted' }}">

                                Rp {{ number_format($bb->jmldb, 0, ',', '.') }}

                            </td>

                            <td class="text-right bb-nominal
                                {{ $bb->jmlcr > 0 ? 'text-danger' : 'text-muted' }}">

                                Rp {{ number_format($bb->jmlcr, 0, ',', '.') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center py-4 text-muted">

                                <i class="fas fa-inbox fa-2x mb-3"></i>

                                <p class="mb-0">
                                    Belum ada data transaksi
                                </p>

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
