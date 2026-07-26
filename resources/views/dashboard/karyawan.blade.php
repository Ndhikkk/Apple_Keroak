@extends('layouts.main')

@section('title', 'Dashboard Karyawan')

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
                <h2>Produksi Kamu</h2>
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
                <h2>Distribusi Kamu</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content text-center" style="font-size: 32px; font-weight: bold;">
                {{ $totalDistribusi }}
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Transaksi Kamu</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content text-center" style="font-size: 32px; font-weight: bold;">
                {{ $totalTransaksi }}
            </div>
        </div>
    </div>

</div>

@endsection
