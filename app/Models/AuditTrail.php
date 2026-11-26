<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditTrail extends Model
{
    protected $table = 'jejak_audit';

    protected $fillable = [
        'tahun_anggaran_id', 'pengguna_id', 'nama_pengguna', 'role_pengguna',
        'aksi', 'jenis_entitas', 'nama_entitas',
        'nilai_lama', 'nilai_baru', 'detail',
        'alamat_ip', 'terjadi_pada',
    ];

    protected $casts = ['terjadi_pada' => 'datetime'];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function pengguna()      { return $this->belongsTo(User::class, 'pengguna_id'); }

    /**
     * Helper statis untuk mencatat aktivitas ke jejak_audit.
     * Dipanggil dari controller manapun dengan:
     *   AuditTrail::log('TAMBAH', 'Program', 'Nama Program', ['year_id' => 1, 'old' => [...], 'new' => [...]]);
     */
    public static function log(string $aksi, string $jenisEntitas, string $namaEntitas = '', array $opsi = []): void
    {
        try {
            $pengguna = auth()->user();
            self::create([
                'tahun_anggaran_id' => $opsi['year_id'] ?? null,
                'pengguna_id'       => $pengguna?->id,
                'nama_pengguna'     => $pengguna?->nama_lengkap ?? 'Sistem',
                'role_pengguna'     => $pengguna?->role ?? '-',
                'aksi'              => strtoupper($aksi),
                'jenis_entitas'     => $jenisEntitas,
                'nama_entitas'      => $namaEntitas,
                'nilai_lama'        => isset($opsi['old']) ? json_encode($opsi['old'], JSON_UNESCAPED_UNICODE) : null,
                'nilai_baru'        => isset($opsi['new']) ? json_encode($opsi['new'], JSON_UNESCAPED_UNICODE) : null,
                'detail'            => $opsi['details'] ?? null,
                'alamat_ip'         => request()->ip(),
                'terjadi_pada'      => now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan sampai error audit trail menghentikan proses utama
            \Illuminate\Support\Facades\Log::warning('Gagal mencatat jejak audit: ' . $e->getMessage());
        }
    }
}
