<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        // Ambil semua user dengan role karyawan
        $karyawan = User::where('role', 'karyawan')->get();
        return view('karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role'  => 'karyawan',
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambah');
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $request->validate([
            'name'  => 'required',
            'email' => 'required|unique:users,email,' . $karyawan->id,
            'password' => 'nullable|min:6'
        ]);

        // Update data
        $karyawan->name  = $request->name;
        $karyawan->email = $request->email;

        // Update password kalau diisi
        if ($request->filled('password')) {
            $karyawan->password = Hash::make($request->password);
        }

        $karyawan->save();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diupdate');
    }

    public function destroy($id)
    {
        User::where('id', $id)->delete();

        return back()->with('success', 'Karyawan berhasil dihapus');
    }
}
