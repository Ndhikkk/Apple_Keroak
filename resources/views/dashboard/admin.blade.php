@extends('layouts.main')

@section('title', 'Dashboard Admin')

@section('content')

<div class="row">

    <!-- Total Produk -->
    <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Total Produk</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content text-center" style="font-size: 32px; font-weight: bold;">
                {{ $totalProduk }}
            </div>
        </div>
    </div>

    <!-- Total Produksi -->
    <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Total Produksi</h2>
                <small>{{ \Carbon\Carbon::now()->format('d-m-Y') }}</small>
                <div class="clearfix"></div>
            </div>
            <div class="x_content text-center" style="font-size: 32px; font-weight: bold;">
                {{ $totalProduksi }}
            </div>
        </div>
    </div>

    <!-- Total Distribusi -->
    <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Total Distribusi</h2>
                <small>{{ \Carbon\Carbon::now()->format('d-m-Y') }}</small>
                <div class="clearfix"></div>
            </div>
            <div class="x_content text-center" style="font-size: 32px; font-weight: bold;">
                {{ $totalDistribusi }}
            </div>
        </div>
    </div>

</div>

<div class="row">

    <!-- Tabel Produksi per Hari -->
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Produksi per Hari</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total Produksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produksiPerHari as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->hari)->format('d-m-Y') }}</td>
                                <td>{{ $item->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Distribusi per Hari -->
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Distribusi per Hari</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total Distribusi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distribusiPerHari as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->hari)->format('d-m-Y') }}</td>
                                <td>{{ $item->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
