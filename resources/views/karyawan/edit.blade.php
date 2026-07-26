@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="center_col" role="main">
    <div class="row">
        <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3" style="margin-top: 60px;">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Edit Karyawan <small>edit data karyawan</small></h2>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" class="form-horizontal">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="form-group">
                            <label class="control-label col-md-3">Nama *</label>
                            <div class="col-md-6">
                                <input type="text" name="name"
                                       value="{{ old('name', $karyawan->name) }}"
                                       class="form-control" required>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label class="control-label col-md-3">Email *</label>
                            <div class="col-md-6">
                                <input type="email" name="email"
                                       value="{{ old('email', $karyawan->email) }}"
                                       class="form-control" required>
                            </div>
                        </div>

                        {{-- Password (opsional) --}}
                        <div class="form-group">
                            <label class="control-label col-md-3">Password</label>
                            <div class="col-md-6">
                                <input id="password" name="password" type="password" class="form-control"
                                       placeholder="Isi jika ingin mengganti password">
                                <span id="togglePassword" style="cursor:pointer;"><i class="fa fa-eye"></i> open</span>
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-3">
                                <a href="{{ route('karyawan.index') }}" class="btn btn-primary">Cancel</a>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    var input = document.getElementById('password');
    if (input.type === "password") {
        input.type = "text";
        this.innerHTML = '<i class="fa fa-eye-slash"></i> close';
    } else {
        input.type = "password";
        this.innerHTML = '<i class="fa fa-eye"></i> open';
    }
});
</script>
@endsection
