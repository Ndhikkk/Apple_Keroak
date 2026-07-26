@extends('layouts.main')

@section('title', 'Produk')

@section('content')

<div class="x_panel">
    <div class="x_title">
        <h2>Data Produk</h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">

        @if(auth()->user()->role == 'admin')
            <a href="{{ route('produk.create') }}" class="btn btn-primary btn-xs">
                + Tambah Produk
            </a>
        @endif

        <table id="datatable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @php $no = 1; @endphp
                @foreach($produk as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>
                        <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-info btn-xs">
                            Edit
                        </a>

                        @if(auth()->user()->role == 'admin')
                        <form action="{{ route('produk.destroy', $item->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus produk?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-xs">
                                Hapus
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection
