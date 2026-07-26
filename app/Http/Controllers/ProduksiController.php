<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukProduksi;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index()
    {
        if(auth()->user()->role === 'karyawan') {
            $data = ProdukProduksi::with(['user', 'produk'])
                ->where('user_id', auth()->id())
                ->get();
        } else {
            $data = ProdukProduksi::with(['user', 'produk'])->get();
        }

        return view('produk.produksi.index', compact('data'));
    }


    public function create()
    {
        if(auth()->user()->role == 'admin') {
            abort(403, "Admin tidak boleh menambah data");
        }

        $produk = Produk::all();
        return view('produk.produksi.create', compact('produk'));
    }

    public function store(Request $req)
    {

        $req->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer',
            'tanggal_produksi' => 'required|date',
        ]);

        ProdukProduksi::create([
            'produk_id' => $req->produk_id,
            'jumlah' => $req->jumlah,
            'tanggal_produksi' => $req->tanggal_produksi,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('produksi.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = ProdukProduksi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $data->user_id !== auth()->id()) {
        abort(403);}

        $produk = Produk::all();
        return view('produk.produksi.edit', compact('data','produk'));
    }

    public function update(Request $req, $id)
    {
        $data = ProdukProduksi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $data->user_id !== auth()->id()) {
        abort(403);}

        $req->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer',
            'tanggal_produksi' => 'required|date',
        ]);

        $data->update([
            'produk_id' => $req->produk_id,
            'jumlah' => $req->jumlah,
            'tanggal_produksi' => $req->tanggal_produksi,
        ]);

        return redirect()->route('produksi.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $data = ProdukProduksi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $data->user_id !== auth()->id()) {
        abort(403);}

        $data->delete();

        return redirect()->route('produksi.index')->with('success','Data berhasil dihapus!');
    }
}
