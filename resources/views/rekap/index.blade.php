@extends('layouts.main')

@section('title', 'Rekap')

@section('content')

<div class="x_panel">
    <div class="x_title">
        <h2>Rekap <small>Rekap Laporan Produk</small></h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">
        <table id="datatable" class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Total Produksi</th>
                <th>Total Distribusi</th>
                <th>Total Terjual (Transaksi)</th>
                <th>Karyawan yang Menginput</th>
            </tr>
            </thead>

            <tbody>
            @foreach($rekap as $r)
                <tr>
                    <td>{{ $r['produk'] }}</td>
                    <td>{{ $r['total_produksi'] }}</td>
                    <td>{{ $r['total_distribusi'] }}</td>
                    <td>{{ $r['total_transaksi'] }}</td>
                    <td>{{ $r['karyawan'] ?: '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
              <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="dashboard_graph">

                <div class="row x_title">
                  <div class="col-md-6">
                    <h3>Grafik Penjualan <small>penjualan produk</small></h3>
                  </div>
                  <div class="col-md-6">
                    <div id="reportrange" class="pull-right" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc">
                      <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                      <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                    </div>
                  </div>
                </div>

                <div class="col-md-9 col-sm-9 col-xs-12">
                  <div id="chart_plot_01" class="demo-placeholder"></div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-12 bg-white">
                  <div class="x_title">
                    <h2>Transaksi</h2>
                    <div class="clearfix"></div>
                  </div>

                  <div class="col-md-12 col-sm-12 col-xs-6">
                    <div>
                      <p>I Gadget 17 promek</p>
                      <div class="">
                        <div class="progress progress_sm" style="width: 76%;">
                          <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="75"></div>
                        </div>
                      </div>
                    </div>
                    <div>
                      <p>Xiaumiang 271T</p>
                      <div class="">
                        <div class="progress progress_sm" style="width: 76%;">
                          <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="35"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12 col-sm-12 col-xs-6">
                    <div>
                      <p>Samsul S25+++</p>
                      <div class="">
                        <div class="progress progress_sm" style="width: 76%;">
                          <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="84"></div>
                        </div>
                      </div>
                    </div>
                    <div>
                      <p>Oddo A1</p>
                      <div class="">
                        <div class="progress progress_sm" style="width: 76%;">
                          <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="100"></div>
                        </div>
                      </div>
                    </div>
                    <div>
                      <p>Realyou Narto 50A</p>
                      <div class="">
                        <div class="progress progress_sm" style="width: 76%;">
                          <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="100"></div>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>

                <div class="clearfix"></div>
              </div>
            </div>

          </div>
</div>

@endsection
