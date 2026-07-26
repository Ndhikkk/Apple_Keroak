<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ==============================
    // TAMPILKAN FORM LOGIN
    // ==============================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ==============================
    // PROSES LOGIN
    // ==============================
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ambil email + password dari form
        $credentials = $request->only('email', 'password');

        // cek login
        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // kalau admin -> dashboard admin
            if ($user->role == 'admin') {
                return redirect()->route('dashboard');
            }

            // kalau karyawan -> dashboard karyawan
            if ($user->role == 'karyawan') {
                return redirect()->route('dashboard');
            }
        }

        // kalau gagal login
        return back()->with('error', 'Email atau password salah!');
    }

    // ==============================
    // LOGOUT
    // ==============================
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
