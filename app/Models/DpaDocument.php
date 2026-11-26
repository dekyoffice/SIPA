<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DpaDocument extends Model
{
    protected $table = 'dokumen_dpa';

    protected $fillable = [
        'tahun_anggaran_id', 'tahun', 'kategori',
        'judul', 'nomor_dpa', 'nama_berkas', 'path_berkas',
        'ukuran_berkas', 'jumlah_halaman', 'catatan', 'status', 'diunggah_oleh',
    ];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function diunggahOleh()   { return $this->belongsTo(User::class, 'diunggah_oleh'); }

    // Helper label kategori
    public function getKategoriLabelAttribute(): string
    {
        return $this->kategori === 'MURNI' ? 'DPA Murni' : 'DPA Perubahan';
    }

    // Helper: ukuran file manusia
    public function getUkuranBerkasFormatAttribute(): string
    {
        $bytes = $this->ukuran_berkas;
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }

    // URL publik file
    public function getBerkasUrlAttribute(): string
    {
        return asset('storage/' . $this->path_berkas);
    }
}
