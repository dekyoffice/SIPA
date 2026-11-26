<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware CekRole
 * Memastikan pengguna yang login memiliki role yang sesuai.
 * Contoh penggunaan di route: middleware('cek.role:SUPERADMIN')
 * Atau multi-role: middleware('cek.role:SUPERADMIN,OPERATOR')
 */
class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $pengguna = auth()->user();

        // Jika role pengguna tidak termasuk dalam role yang diizinkan
        if (!in_array($pengguna->role, $roles)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
