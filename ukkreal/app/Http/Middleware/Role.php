<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Role
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Jika user belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika role user ada di dalam daftar role yang diizinkan
        if (in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        // Jika role tidak sesuai → kembalikan ke dashboard dengan pesan error
        return redirect()->route('dashboard')->with('error', 'Anda tidak punya akses ke halaman ini.');
    }
}
