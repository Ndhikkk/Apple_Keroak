<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\RekapController;

// AUTH
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// PRODUK MASTER
Route::resource('produk', ProdukController::class)->middleware('auth');

// PRODUKSI DAN DISTRIBUSI
Route::resource('produksi', ProduksiController::class)->middleware('auth');
Route::resource('distribusi', DistribusiController::class)->middleware('auth');

// TRANSAKSI
Route::resource('transaksi', TransaksiController::class)->middleware('auth');

// DATA KARYAWAN - KHUSUS ADMIN
Route::middleware(['auth'])->group(function () {
    Route::resource('karyawan', KaryawanController::class);
});


// REKAP
Route::get('/rekap', [RekapController::class, 'index'])
    ->middleware('auth')
    ->name('rekap.index');


// DEFAULT
Route::get('/', function () {
    return view('welcome');
});
