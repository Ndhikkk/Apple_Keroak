@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="center_col" role="main">
    <div class="">
        <div class="row">
            <div class="col-md-6 col-sm-8 col-xs-12 col-md-offset-3 col-sm-offset-2" style="margin-top: 60px;">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Tambah Karyawan <small>input data karyawan</small></h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>

                    <div class="x_content">
                        <form class="form-horizontal form-label-left" action="{{ route('karyawan.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Name *</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" name="name" class="form-control col-md-7 col-xs-12" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Email *</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input name="email" type="email" class="form-control col-md-7 col-xs-12" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Password *</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input id="password" name="password" type="password" class="form-control col-md-7 col-xs-12" required>
                                    <span id="togglePassword" style="cursor:pointer;"><i class="fa fa-eye"></i> open</span>
                                </div>
                            </div>

                            <div class="ln_solid"></div>

                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <a class="btn btn-primary" href="{{ route('karyawan.index') }}">Cancel</a>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                    <button type="submit">Done</button>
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
