<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukProduksi;
use App\Models\ProdukDistribusi;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index()
    {
        // Admin = lihat semua data
        // Karyawan = hanya data dia

        if (auth()->user()->role === 'karyawan') {
            $produksi = ProdukProduksi::where('user_id', auth()->id())->get();
            $distribusi = ProdukDistribusi::where('user_id', auth()->id())->get();
            $transaksi = Transaksi::where('user_id', auth()->id())->get();
        } else {
            $produksi = ProdukProduksi::all();
            $distribusi = ProdukDistribusi::all();
            $transaksi = Transaksi::all();
        }

        // Rekap total per produk
        $rekap = [];

        foreach (Produk::all() as $produk) {
            $id = $produk->id;

            $rekap[] = [
                'produk' => $produk->nama_produk,

                'total_produksi' => $produksi->where('produk_id', $id)->sum('jumlah'),
                'total_distribusi' => $distribusi->where('produk_id', $id)->sum('jumlah'),
                'total_transaksi' => $transaksi->where('produk_id', $id)->sum('jumlah'),

                // karyawan yang menjual / input transaksi
                'karyawan' => $transaksi->where('produk_id', $id)
                                        ->pluck('user.name')
                                        ->unique()
                                        ->join(', ')
            ];
        }

        return view('rekap.index', compact('rekap'));
    }
}
