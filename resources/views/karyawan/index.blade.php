@extends('layouts.main')

@section('title', 'Karyawan')

@section('content')

<div class="">
    <div class="page-title"></div>

    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Data Karyawan <small>tabel karyawan</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
            </ul>
            <div class="clearfix"></div>
          </div>

          <div class="x_content">
            <a href="{{ route('karyawan.create') }}" class="btn btn-primary btn-xs">+ Tambah Karyawan</a><br><br>

            @if(session('success'))
            <p class="label label-success">{{ session('success') }}</p>
            @endif

            <table id="datatable" class="table table-striped table-bordered">
              <thead>
               <tr>
                   <th>No</th>
                   <th>Nama</th>
                   <th>Email</th>
                   <th>Aksi</th>
               </tr>
              </thead>

              @php 
                $no=1; 
              @endphp
              @foreach($karyawan as $k)
              <tr>
                  <td>{{ $no++ }}</td>
                  <td>{{ $k->name }}</td>
                  <td>{{ $k->email }}</td>
                  <td>
                    <a href="{{ route('karyawan.edit', $k->id) }}" class="btn btn-info btn-xs">Edit</a> |
                    <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i> Hapus</button>
                    </form>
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
