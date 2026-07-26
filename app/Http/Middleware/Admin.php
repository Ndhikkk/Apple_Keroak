<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Admin
{
    public function handle($request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek apakah role user adalah admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses sebagai admin.');
        }

        return $next($request);
    }
}
    