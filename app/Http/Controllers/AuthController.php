<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * AuthController - Mengelola proses Login dan Logout pengguna SIPA.
 * - Tidak ada registrasi mandiri (Superadmin yang membuat akun)
 * - Dilengkapi proteksi rate limiting (anti brute force)
 * - Mencatat semua aktivitas login/logout ke jejak_audit
 */
class AuthController extends Controller
{
    /** Tampilkan halaman login */
    public function tampilLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dasbor');
        }
        return view('auth.login');
    }

    /** Proses login dengan username dan password */
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|min:6',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.max'      => 'Username terlalu panjang.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        // === PROTEKSI BRUTE FORCE: Maksimal 5 percobaan per menit per IP ===
        $kunciThrottle = 'login.' . Str::lower($request->username) . '.' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunciThrottle, 5)) {
            $detik = RateLimiter::availableIn($kunciThrottle);
            return back()->withErrors([
                'username' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik.",
            ])->withInput();
        }

        $pengguna = User::where('username', $request->username)->first();

        // Validasi pengguna dan kata sandi
        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            RateLimiter::hit($kunciThrottle, 60); // Hitung percobaan gagal
            return back()->withErrors([
                'username' => 'Username atau kata sandi tidak sesuai.',
            ])->withInput(['username' => $request->username]);
        }

        // Cek apakah akun aktif
        if (!$pengguna->is_aktif) {
            RateLimiter::hit($kunciThrottle, 60);
            return back()->withErrors([
                'username' => 'Akun Anda telah dinonaktifkan. Hubungi Superadmin.',
            ])->withInput(['username' => $request->username]);
        }

        // Login berhasil - reset rate limiter
        RateLimiter::clear($kunciThrottle);

        Auth::login($pengguna, $request->boolean('ingat_saya'));
        $request->session()->regenerate(); // Cegah Session Fixation Attack

        // Catat di jejak audit
        AuditTrail::log('LOGIN', 'Autentikasi', $pengguna->nama_lengkap, [
            'details' => 'Login berhasil dari IP: ' . $request->ip(),
        ]);

        return redirect()->intended(route('dasbor'))
            ->with('sukses', 'Selamat datang, ' . $pengguna->nama_lengkap . '!');
    }

    /** Proses logout */
    public function prosesLogout(Request $request)
    {
        $namaPengguna = Auth::user()?->nama_lengkap;

        AuditTrail::log('LOGOUT', 'Autentikasi', $namaPengguna ?? '');

        Auth::logout();
        $request->session()->invalidate();     // Hapus semua data sesi
        $request->session()->regenerateToken(); // Regenerasi CSRF Token

        return redirect()->route('login')
            ->with('sukses', 'Anda telah berhasil keluar dari sistem SIPA.');
    }
}
