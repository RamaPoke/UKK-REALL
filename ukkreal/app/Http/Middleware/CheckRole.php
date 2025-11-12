<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            if ($request->user()) {
                // Redirect ke dashboard sesuai role
                if ($request->user()->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                } elseif ($request->user()->isPetugas()) {
                    return redirect()->route('petugas.dashboard');
                } else {
                    return redirect()->route('pengguna.dashboard');
                }
            }
            return redirect()->route('auth.login');
        }

        return $next($request);
    }
}
