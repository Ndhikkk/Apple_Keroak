@extends('layouts.main')

@section('title', 'Produksi')

@section('content')

<div class="">
    <div class="page-title"></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Data Produksi <small>tabel produksi</small></h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    @if(auth()->user()->role == 'karyawan')
                        <a href="{{ route('produksi.create') }}" class="btn btn-primary btn-xs">
                            + Tambah Produksi
                        </a>
                    @endif

                    @if(session('success'))
                        <p class="label label-success">{{ session('success') }}</p>
                    @endif

                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Tanggal Produksi</th>
                                <th>Pegawai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        @php $no = 1; @endphp
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $item->produk->nama_produk }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>{{ $item->tanggal_produksi }}</td>
                            <td>{{ $item->user->name }}</td>

                            <td>
                                @if(auth()->user()->role == 'admin' || 
                                    (auth()->user()->role == 'karyawan' && $item->user_id == auth()->id()))

                                    <a href="{{ route('produksi.edit', $item->id) }}" class="btn btn-info btn-xs">
                                        Edit
                                    </a>

                                    <form action="{{ route('produksi.destroy', $item->id) }}"
                                          method="POST" style="display:inline;"
                                          onsubmit="return confirm('Hapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-xs">Hapus</button>
                                    </form>

                                @else
                                    <i>Tidak ada aksi</i>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
