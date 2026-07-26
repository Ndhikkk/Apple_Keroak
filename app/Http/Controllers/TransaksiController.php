<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Produk;

class TransaksiController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transaksi = Transaksi::with('produk')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $produk = Produk::all();
        return view('transaksi.create', compact('produk'));
    }

    // Menyimpan transaksi baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            // Pastikan nilai jenis_transaksi hanya enum yang valid
            'jenis_transaksi' => 'required|in:masuk,keluar,penjualan',
            'tanggal_transaksi' => 'required|date',
        ]);

        Transaksi::create([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'jenis_transaksi' => $request->jenis_transaksi,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    // Menampilkan form edit transaksi
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::all();
        return view('transaksi.edit', compact('transaksi', 'produk'));
    }

    // Mengupdate transaksi yang sudah ada
    public function update(Request $request, $id)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'jenis_transaksi' => 'required|in:masuk,keluar,penjualan',
            'tanggal_transaksi' => 'required|date',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'jenis_transaksi' => $request->jenis_transaksi,
            'tanggal_transaksi' => $request->tanggal_transaksi,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    // Menghapus transaksi berdasarkan id
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
