<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukDistribusi;
use Illuminate\Http\Request;

class DistribusiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role === 'karyawan') {
            $distribusi = ProdukDistribusi::with(['user', 'produk'])
                ->where('user_id', auth()->id())
                ->get();
        } else {
            $distribusi = ProdukDistribusi::with(['user', 'produk'])->get();
        }

        return view('produk.distribusi.index', compact('distribusi'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        // Mengirim data produk untuk pilihan dropdown
        $produk = Produk::all();
        return view('produk.distribusi.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',  // gunakan produk_id bukan nama_produk
            'jumlah' => 'required|integer',
            'tujuan_distribusi' => 'required',
            'tanggal_kirim' => 'required|date',
        ]);

        ProdukDistribusi::create([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'tujuan_distribusi' => $request->tujuan_distribusi,
            'tanggal_kirim' => $request->tanggal_kirim,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        // Cari data distribusi berdasarkan id
        $distribusi = ProdukDistribusi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $distribusi->user_id !== auth()->id()) {
        abort(403);}

        // Kirim data distribusi yang mau diedit, dan produk untuk dropdown
        $produk = Produk::all();
        return view('produk.distribusi.edit', compact('distribusi', 'produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $distribusi = ProdukDistribusi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $distribusi->user_id !== auth()->id()) {
        abort(403);}

        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer',
            'tujuan_distribusi' => 'required',
            'tanggal_kirim' => 'required|date',
        ]);

        $distribusi->update([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'tujuan_distribusi' => $request->tujuan_distribusi,
            'tanggal_kirim' => $request->tanggal_kirim,
            // user_id biasanya tidak diubah di update
        ]);

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $distribusi = ProdukDistribusi::findOrFail($id);

        if(auth()->user()->role === 'karyawan' && $data->user_id !== auth()->id()) {
        abort(403);}

        $distribusi->delete();

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil dihapus!');
    }
}
