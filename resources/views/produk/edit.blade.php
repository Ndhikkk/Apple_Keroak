@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="row">
    <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3 col-sm-offset-2" style="margin-top: 60px;">
        <div class="x_panel">
            <div class="x_title">
                <h2>Edit Produk <small>edit data produk</small></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>

            <div class="x_content">
                <form class="form-horizontal form-label-left"
                      action="{{ route('produk.update', $produk->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">
                            Nama Produk <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" name="nama_produk"
                                   value="{{ $produk->nama_produk }}"
                                   class="form-control col-md-7 col-xs-12" required>
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="{{ route('produk.index') }}"
                               class="btn btn-primary">Cancel</a>

                            <button type="submit"
                                    class="btn btn-success">Update</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
