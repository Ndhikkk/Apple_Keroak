@extends('layouts.main')

@section('title', 'Transaksi')

@section('content')



  <div class="clearfix"></div>

  <div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">

        <div class="x_title">
          <h2>Transaksi</h2>
          <ul class="nav navbar-right panel_toolbox">
            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
          </ul>
          <div class="clearfix"></div>
        </div>

        <div class="x_content">

          @if(auth()->user()->role == 'karyawan')
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-xs">+ Tambah Transaksi</a>
            <br><br>
          @endif

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          @if($transaksi->isEmpty())
            <p>Tidak ada data transaksi.</p>
          @else

          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>
              @foreach($transaksi as $t)
              <tr>
                <td>{{ $t->produk ? $t->produk->nama_produk : '-' }}</td>
                <td>{{ $t->jumlah }}</td>
                <td>{{ ucfirst($t->jenis_transaksi) }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d-m-Y') }}</td>
                <td>
                  <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-info btn-xs">Edit</a>

                  <form action="{{ route('transaksi.destroy', $t->id) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus?');"
                        style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-xs">Hapus</button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

          @endif

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
