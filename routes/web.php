<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\TahunAnggaranController;
use App\Http\Controllers\DinasController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\SubKegiatanController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\AnggaranKasController;
use App\Http\Controllers\RealisasiKeuanganController;
use App\Http\Controllers\RealisasiFisikController;
use App\Http\Controllers\DpaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\TargetBulananController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DrillDownController;

/*
|--------------------------------------------------------------------------
| Route Autentikasi (Publik - tanpa login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
});

Route::match(['get', 'post'], '/logout', [AuthController::class, 'prosesLogout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Route Utama (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Redirect root ke dasbor
    Route::get('/', fn() => redirect()->route('dasbor'));
    Route::get('/dashboard', fn() => redirect()->route('dasbor'))->name('dashboard');

    // ====================================================
    // AKSES BERKAS DOKUMEN & BUKTI SPJ (STORAGE)
    // ====================================================
    Route::get('/storage/{path}', function ($path) {
        $cleanPath = str_replace(['..', '\\'], ['', '/'], $path);
        $filePath = storage_path('app/public/' . $cleanPath);

        if (!file_exists($filePath)) {
            abort(404, 'Berkas bukti fisik tidak ditemukan di penyimpanan server.');
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
        ]);
    })->where('path', '.*')->name('storage.file');

    // ====================================================
    // DASBOR - Semua role bisa akses
    // ====================================================
    Route::get('/dasbor', [DashboardController::class, 'index'])->name('dasbor');

    // ====================================================
    // DOKUMEN DPA - Semua role bisa lihat, hanya Superadmin bisa upload/hapus
    // ====================================================
    Route::prefix('dpa')->name('dpa.')->group(function () {
        Route::get('/', [DpaController::class, 'index'])->name('index');
        Route::get('/{dpa}/pratinjau', [DpaController::class, 'pratinjau'])->name('pratinjau');
        Route::get('/{dpa}/unduh', [DpaController::class, 'unduh'])->name('unduh');

        // Hanya Superadmin yang bisa upload dan hapus
        Route::middleware('cek.role:SUPERADMIN')->group(function () {
            Route::post('/unggah', [DpaController::class, 'simpanUnggah'])->name('simpan-unggah');
            Route::delete('/{dpa}', [DpaController::class, 'hapus'])->name('hapus');
        });
    });

    // ====================================================
    // LAPORAN & MONITORING - Semua role bisa akses
    // ====================================================
    // Drill Down Penelusuran Anggaran
    Route::get('/drill-down', [DrillDownController::class, 'index'])->name('drill-down.index');

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/kurva-s', [LaporanController::class, 'kurvaS'])->name('kurva-s');
        Route::get('/realisasi', [LaporanController::class, 'realisasi'])->name('realisasi');
        Route::get('/realisasi/export-excel', [LaporanController::class, 'exportRealisasiExcel'])->name('realisasi.export-excel');
        Route::get('/anggaran', [LaporanController::class, 'anggaran'])->name('anggaran');
        Route::get('/anggaran/export-excel', [LaporanController::class, 'exportAnggaranExcel'])->name('anggaran.export-excel');
        Route::get('/sub-kegiatan', [LaporanController::class, 'subKegiatan'])->name('sub-kegiatan');
        Route::get('/sub-kegiatan/export-excel', [LaporanController::class, 'exportSubKegiatanExcel'])->name('sub-kegiatan.export-excel');
        Route::get('/monitoring-rekening', [LaporanController::class, 'monitoringRekening'])->name('monitoring-rekening');
        Route::get('/monitoring-rekening/export-excel', [LaporanController::class, 'exportMonitoringRekeningExcel'])->name('monitoring-rekening.export-excel');
        Route::get('/perbandingan-tahun', [LaporanController::class, 'perbandinganTahun'])->name('perbandingan-tahun');
        Route::get('/perbandingan-tahun/export-excel', [LaporanController::class, 'exportPerbandinganTahunExcel'])->name('perbandingan-tahun.export-excel');
    });

    // ====================================================
    // INPUT DATA - Superadmin dan Operator
    // ====================================================
    Route::middleware('cek.role:SUPERADMIN,OPERATOR')->group(function () {

        // Anggaran Kas
        Route::prefix('anggaran-kas')->name('anggaran-kas.')->group(function () {
            Route::get('/', [AnggaranKasController::class, 'index'])->name('index');
            Route::get('/{subKegiatan}/edit', [AnggaranKasController::class, 'edit'])->name('edit');
            Route::put('/{subKegiatan}', [AnggaranKasController::class, 'simpan'])->name('simpan');
        });

        // Target Bulanan (Baseline Kurva S)
        Route::prefix('target-bulanan')->name('target-bulanan.')->group(function () {
            Route::get('/', [TargetBulananController::class, 'index'])->name('index');
            Route::post('/', [TargetBulananController::class, 'simpan'])->name('simpan');
        });

        // Realisasi Keuangan (SPJ)
        Route::prefix('realisasi-keuangan')->name('realisasi-keuangan.')->group(function () {
            Route::get('/', [RealisasiKeuanganController::class, 'index'])->name('index');
            Route::get('/export-excel', [RealisasiKeuanganController::class, 'exportExcel'])->name('export-excel');
            Route::get('/template-excel', [RealisasiKeuanganController::class, 'templateExcel'])->name('template-excel');
            Route::post('/import-excel', [RealisasiKeuanganController::class, 'importExcel'])->name('import-excel');
            Route::post('/simpan-massal', [RealisasiKeuanganController::class, 'simpanMassal'])->name('simpan-massal');
            Route::get('/daftar-berkas-excel', [RealisasiKeuanganController::class, 'daftarBerkasExcel'])->name('daftar-berkas-excel');
            Route::get('/ambil-berkas-excel/{id}', [RealisasiKeuanganController::class, 'ambilBerkasExcel'])->where('id', '.*')->name('ambil-berkas-excel');
            Route::delete('/hapus-berkas-excel/{id}', [RealisasiKeuanganController::class, 'hapusBerkasExcel'])->name('hapus-berkas-excel');
            Route::get('/tambah', [RealisasiKeuanganController::class, 'tambah'])->name('tambah');
            Route::post('/', [RealisasiKeuanganController::class, 'simpan'])->name('simpan');
            Route::get('/{transaksi}/edit', [RealisasiKeuanganController::class, 'edit'])->name('edit');
            Route::put('/{transaksi}', [RealisasiKeuanganController::class, 'update'])->name('update');
            Route::delete('/{transaksi}', [RealisasiKeuanganController::class, 'hapus'])->name('hapus');
        });

        // Realisasi Fisik & Capaian Kinerja
        Route::prefix('realisasi-fisik')->name('realisasi-fisik.')->group(function () {
            Route::get('/', [RealisasiFisikController::class, 'index'])->name('index');
            Route::get('/export-excel', [RealisasiFisikController::class, 'exportExcel'])->name('export-excel');
            Route::get('/template-excel', [RealisasiFisikController::class, 'templateExcel'])->name('template-excel');
            Route::post('/import-excel', [RealisasiFisikController::class, 'importExcel'])->name('import-excel');
            Route::get('/{subKegiatan}', [RealisasiFisikController::class, 'detail'])->name('detail');
            Route::post('/{subKegiatan}/simpan', [RealisasiFisikController::class, 'simpan'])->name('simpan');
            Route::post('/{subKegiatan}/kinerja', [RealisasiFisikController::class, 'simpanKinerja'])->name('simpan-kinerja');
        });
    });

    // ====================================================
    // MASTER DATA & PENGATURAN - Hanya Superadmin
    // ====================================================
    Route::middleware('cek.role:SUPERADMIN')->group(function () {

        // Manajemen Pengguna
        Route::prefix('pengguna')->name('pengguna.')->group(function () {
            Route::get('/', [PenggunaController::class, 'index'])->name('index');
            Route::post('/', [PenggunaController::class, 'simpan'])->name('simpan');
            Route::put('/{pengguna}', [PenggunaController::class, 'update'])->name('update');
            Route::delete('/{pengguna}', [PenggunaController::class, 'hapus'])->name('hapus');
            Route::patch('/{pengguna}/toggle-aktif', [PenggunaController::class, 'toggleAktif'])->name('toggle-aktif');
        });

        // Tahun Anggaran
        Route::prefix('tahun-anggaran')->name('tahun-anggaran.')->group(function () {
            Route::get('/', [TahunAnggaranController::class, 'index'])->name('index');
            Route::post('/', [TahunAnggaranController::class, 'simpan'])->name('simpan');
            Route::patch('/{tahun}/aktifkan', [TahunAnggaranController::class, 'aktifkan'])->name('aktifkan');
            Route::patch('/{tahun}/kunci', [TahunAnggaranController::class, 'kunci'])->name('kunci');
            Route::delete('/{tahun}', [TahunAnggaranController::class, 'hapus'])->name('hapus');
        });

        // Master Dinas/Bidang
        Route::resource('dinas', DinasController::class)->parameters(['dinas' => 'dinas'])->except(['show', 'create', 'edit']);

        // Master Program
        Route::resource('program', ProgramController::class)->parameters(['program' => 'program'])->except(['show', 'create', 'edit']);

        // Master Kegiatan
        Route::resource('kegiatan', KegiatanController::class)->parameters(['kegiatan' => 'kegiatan'])->except(['show', 'create', 'edit']);

        // Master Sub Kegiatan & Import/Export Excel
        Route::get('/sub-kegiatan/export-excel', [SubKegiatanController::class, 'exportExcel'])->name('sub-kegiatan.export-excel');
        Route::get('/sub-kegiatan/template-excel', [SubKegiatanController::class, 'templateExcel'])->name('sub-kegiatan.template-excel');
        Route::post('/sub-kegiatan/import-excel', [SubKegiatanController::class, 'importExcel'])->name('sub-kegiatan.import-excel');
        Route::resource('sub-kegiatan', SubKegiatanController::class)->parameters(['sub-kegiatan' => 'subKegiatan'])->except(['show', 'create', 'edit']);

        // Master Rekening Belanja & Import/Export Excel
        Route::get('/rekening/export-excel', [RekeningController::class, 'exportExcel'])->name('rekening.export-excel');
        Route::get('/rekening/template-excel', [RekeningController::class, 'templateExcel'])->name('rekening.template-excel');
        Route::post('/rekening/import-excel', [RekeningController::class, 'importExcel'])->name('rekening.import-excel');
        Route::resource('rekening', RekeningController::class)->parameters(['rekening' => 'rekening'])->except(['show', 'create', 'edit']);

        // Audit Trail
        Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index');
        Route::get('/audit-trail/export', [AuditTrailController::class, 'export'])->name('audit-trail.export');

        // Backup & Restore
        Route::prefix('backup')->name('backup.')->group(function () {
            Route::get('/', [BackupController::class, 'index'])->name('index');
            Route::get('/export-json', [BackupController::class, 'exportJson'])->name('export-json');
            Route::get('/export-csv', [BackupController::class, 'exportCsv'])->name('export-csv');
            Route::post('/import-json', [BackupController::class, 'importJson'])->name('import-json');
        });
    });
});
