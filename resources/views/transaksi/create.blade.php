@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="center_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3 col-sm-offset-2" style="margin-top: 60px;">
        
        <div class="x_panel">
          <div class="x_title">
            <h2>Tambah Transaksi <small>input data transaksi</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
            </ul>
            <div class="clearfix"></div>
          </div>

          <div class="x_content">
            <br>

            <form class="form-horizontal form-label-left"
                  action="{{ route('transaksi.store') }}" method="POST">
              @csrf

              {{-- PRODUK --}}
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12">
                    Pilih Produk <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="produk_id" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Produk --</option>
                    @foreach($produk as $p)
                      <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              {{-- JUMLAH --}}
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12">
                    Jumlah <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="number" name="jumlah" class="form-control" required>
                </div>
              </div>

              {{-- JENIS --}}
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12">
                    Jenis <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="jenis_transaksi" class="form-control" required>
                    <option value="penjualan">Penjualan</option>
                  </select>
                </div>
              </div>

              {{-- TANGGAL --}}
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12">
                    Tanggal <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="date" name="tanggal_transaksi" class="form-control" required>
                </div>
              </div>

              <div class="ln_solid"></div>

              {{-- BUTTON --}}
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <a href="{{ route('transaksi.index') }}" class="btn btn-primary">Cancel</a>
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
