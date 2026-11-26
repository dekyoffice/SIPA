<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceIndicator extends Model
{
    protected $table = 'indikator_kinerja';

    protected $fillable = [
        'tahun_anggaran_id', 'sub_kegiatan_id', 'jenis',
        'tolok_ukur', 'target_teks', 'target_nilai',
        'satuan', 'realisasi_teks', 'realisasi_nilai', 'diperbarui_oleh',
    ];

    protected $casts = [
        'target_nilai'    => 'decimal:2',
        'realisasi_nilai' => 'decimal:2',
    ];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function subKegiatan()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function subActivity()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function diperbaruiOleh(){ return $this->belongsTo(User::class, 'diperbarui_oleh'); }

    // Hitung persentase capaian
    public function getPersentaseCapaianAttribute(): float
    {
        if (!$this->target_nilai || $this->target_nilai <= 0) return 0;
        return round(($this->realisasi_nilai / $this->target_nilai) * 100, 2);
    }
}
