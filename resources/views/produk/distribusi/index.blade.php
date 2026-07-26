@extends('layouts.main')

@section('title', 'Distribusi')

@section('content')

<div class="">
    <div class="page-title"></div>

    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Data Distribusi <small>tabel distribusi</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li>
                <a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>

          <div class="x_content">

            @if(auth()->user()->role == 'karyawan')
              <a href="{{ route('distribusi.create') }}" class="btn btn-primary btn-xs">
                + Tambah Distribusi
              </a>
            @endif

            <table id="datatable" class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Produk</th>
                  <th>Jumlah</th>
                  <th>Tanggal Kirim</th>
                  <th>Tujuan</th>
                  <th>Pegawai</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                @php $no = 1; @endphp
                @foreach($distribusi as $d)
                <tr>
                  <td>{{ $no++ }}</td>
                  <td>{{ $d->produk->nama_produk }}</td>
                  <td>{{ $d->jumlah }}</td>
                  <td>{{ $d->tanggal_kirim }}</td>
                  <td>{{ $d->tujuan_distribusi }}</td>
                  <td>{{ $d->user->name }}</td>

                  <td>
                    @if (auth()->user()->role == 'admin' || 
                        (auth()->user()->role == 'karyawan' && $d->user_id == auth()->id()))

                      <a href="{{ route('distribusi.edit', $d->id) }}" 
                         class="btn btn-info btn-xs">Edit</a>

                      <form action="{{ route('distribusi.destroy', $d->id) }}" 
                            method="POST" 
                            style="display:inline;" 
                            onsubmit="return confirm('Hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                      </form>

                    @else
                      <i>Tidak ada aksi</i>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>

            </table>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<!-- /page content -->

@endsection
