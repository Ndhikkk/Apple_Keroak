<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\ProdukProduksi;
use App\Models\ProdukDistribusi;


class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();

        if (auth()->user()->role === 'karyawan') {
            $produksi = ProdukProduksi::where('user_id', auth()->id())->get();
            $distribusi = ProdukDistribusi::where('user_id', auth()->id())->get();
        } else {
            $produksi = ProdukProduksi::all();
            $distribusi = ProdukDistribusi::all();
        }

        return view('produk.index', compact('produk', 'produksi', 'distribusi'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'nama_produk' => $request->nama_produk,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}