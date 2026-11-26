<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CekRole;
use App\Http\Middleware\CekAktif;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Daftarkan alias middleware untuk digunakan di route
        $middleware->alias([
            'cek.role'  => CekRole::class,
            'cek.aktif' => CekAktif::class,
        ]);

        // CekAktif berjalan global untuk semua pengguna yang sudah login
        $middleware->appendToGroup('web', CekAktif::class);

        // Enkripsi cookie sesi (keamanan tambahan)
        $middleware->encryptCookies();

        // Validasi CSRF Token untuk semua POST/PUT/DELETE (sudah bawaan Laravel, ini memasttiakan aktif)
        $middleware->validateCsrfTokens();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Tangani error 403 (akses ditolak) dengan halaman yang ramah
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['pesan' => 'Akses ditolak.'], 403);
            }
            return response()->view('errors.403', ['pesan' => $e->getMessage()], 403);
        });
    })->create();
