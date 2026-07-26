<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\ProdukProduksi;
use App\Models\ProdukDistribusi;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // =======================
        // TOTAL PRODUK
        // =======================
        $totalProduk = Produk::count();

        // =======================
        // TOTAL PRODUKSI / DISTRIBUSI / TRANSAKSI
        // =======================
        if ($user->role === 'karyawan') {
            $totalProduksi = ProdukProduksi::where('user_id', $user->id)->sum('jumlah');
            $totalDistribusi = ProdukDistribusi::where('user_id', $user->id)->sum('jumlah');
            $totalTransaksi = Transaksi::where('user_id', $user->id)->sum('jumlah');

            // Data Produksi per Hari
            $produksiPerHari = ProdukProduksi::selectRaw('DATE(created_at) as hari, SUM(jumlah) as total')
                ->where('user_id', $user->id)
                ->groupBy('hari')
                ->orderBy('hari')
                ->get();

            // Data Distribusi per Hari
            $distribusiPerHari = ProdukDistribusi::selectRaw('DATE(created_at) as hari, SUM(jumlah) as total')
                ->where('user_id', $user->id)
                ->groupBy('hari')
                ->orderBy('hari')
                ->get();

        } else {
            $totalProduksi = ProdukProduksi::sum('jumlah');
            $totalDistribusi = ProdukDistribusi::sum('jumlah');
            $totalTransaksi = Transaksi::sum('jumlah');

            // Data Produksi per Hari
            $produksiPerHari = ProdukProduksi::selectRaw('DATE(created_at) as hari, SUM(jumlah) as total')
                ->groupBy('hari')
                ->orderBy('hari')
                ->get();

            // Data Distribusi per Hari
            $distribusiPerHari = ProdukDistribusi::selectRaw('DATE(created_at) as hari, SUM(jumlah) as total')
                ->groupBy('hari')
                ->orderBy('hari')
                ->get();
        }

        // =======================
        // TAMPILKAN VIEW SESUAI ROLE
        // =======================
        $data = [
            'totalProduk'       => $totalProduk,
            'totalProduksi'     => $totalProduksi,
            'totalDistribusi'   => $totalDistribusi,
            'totalTransaksi'    => $totalTransaksi,
            'produksiPerHari'   => $produksiPerHari,
            'distribusiPerHari' => $distribusiPerHari,
        ];

        if ($user->role === 'admin') {
            return view('dashboard.admin', $data);
        }

        if ($user->role === 'karyawan') {
            return view('dashboard.karyawan', $data);
        }

        abort(403, 'Akses ditolak.');
    }
}
