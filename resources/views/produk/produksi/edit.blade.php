@extends('layouts.app')

@section('title', 'Edit Produksi')

@section('content')
<div class="row">
    <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3" style="margin-top: 60px;">
        <div class="x_panel">
            <div class="x_title">
                <h2>Edit Produksi <small>edit data produksi</small></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>

            <div class="x_content">
                <form action="{{ route('produksi.update', $data->id) }}" method="POST" class="form-horizontal form-label-left">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="control-label col-md-3">Produk *</label>
                        <div class="col-md-6">
                            <select name="produk_id" class="form-control" required>
                                <option disabled selected>-- Pilih Produk --</option>
                                @foreach($produk as $p)
                                    <option value="{{ $p->id }}" {{ $p->id == $data->produk_id ? 'selected' : '' }}>
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Jumlah *</label>
                        <div class="col-md-6">
                            <input type="number" name="jumlah" value="{{ $data->jumlah }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Tanggal Produksi *</label>
                        <div class="col-md-6">
                            <input type="date" name="tanggal_produksi" value="{{ $data->tanggal_produksi }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-3">
                            <a href="{{ route('produksi.index') }}" class="btn btn-primary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection
