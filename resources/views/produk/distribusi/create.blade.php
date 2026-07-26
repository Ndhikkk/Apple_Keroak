@extends('layouts.app')

@section('content')
<div class="center_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3 col-sm-offset-2" style="margin-top: 60px;">
        <div class="x_panel">
          <div class="x_title">
            <h2>Tambah Produksi <small>input data produksi</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
            </ul>
            <div class="clearfix"></div>
          </div>

          <div class="x_content">
            <br />

            <form id="demo-form2" data-parsley-validate 
                  class="form-horizontal form-label-left" 
                  action="{{ route('distribusi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Pilih Produk <span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="produk_id" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach($produk as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Jumlah <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="number" name="jumlah"  class="form-control col-md-7 col-xs-12" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tanggal Kirim <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" name="tanggal_kirim"  class="form-control col-md-7 col-xs-12" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tujuan Distribusi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tujuan_distribusi"  class="form-control col-md-7 col-xs-12" required>
                    </div>
                </div>

                <div class="ln_solid"></div>

                <div class="form-group">
                  <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                    <a class="btn btn-primary" href="{{ route('distribusi.index') }}">Cancel</a>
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
