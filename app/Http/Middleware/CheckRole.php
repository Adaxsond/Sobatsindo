<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    // Variabel ...$roles akan menangkap angka berapapun yang kamu tulis di web.php
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Jika role_id user ada di dalam daftar angka yang diizinkan, silakan masuk!
        if (in_array(Auth::user()->role_id, $roles)) {
            return $next($request);
        }

        // Kalau tidak ada di daftar, TENDANG!
        abort(403, 'AKSES DITOLAK: Anda tidak memiliki izin untuk masuk ke halaman ini!');
    }
}