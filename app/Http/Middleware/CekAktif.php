<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware CekAktif
 * Memastikan akun pengguna yang login statusnya masih aktif.
 * Jika akun dinonaktifkan oleh Superadmin, pengguna akan di-logout otomatis.
 */
class CekAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !auth()->user()->is_aktif) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah dinonaktifkan. Hubungi Superadmin untuk informasi lebih lanjut.');
        }

        return $next($request);
    }
}
