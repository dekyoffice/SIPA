<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'rekening_belanja';

    protected $fillable = [
        'tahun_anggaran_id', 'sub_kegiatan_id', 'kode', 'nama',
        'pagu', 'jenis_belanja', 'keterangan',
        'januari','februari','maret','april','mei','juni',
        'juli','agustus','september','oktober','november','desember',
    ];

    protected $casts = [
        'pagu'      => 'decimal:2',
        'januari'   => 'decimal:2', 'februari'  => 'decimal:2',
        'maret'     => 'decimal:2', 'april'     => 'decimal:2',
        'mei'       => 'decimal:2', 'juni'      => 'decimal:2',
        'juli'      => 'decimal:2', 'agustus'   => 'decimal:2',
        'september' => 'decimal:2', 'oktober'   => 'decimal:2',
        'november'  => 'decimal:2', 'desember'  => 'decimal:2',
    ];

    public function tahunAnggaran()     { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function subKegiatan()       { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function subActivity()       { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function transaksiRealisasi(){ return $this->hasMany(RealizationTransaction::class, 'rekening_belanja_id'); }
    public function transactions()      { return $this->hasMany(RealizationTransaction::class, 'rekening_belanja_id'); }

    // Total realisasi akun ini
    public function getTotalRealisasiAttribute(): float
    {
        return (float) $this->transaksiRealisasi()->sum('jumlah');
    }

    public function getTotalRealizationAttribute(): float
    {
        return $this->getTotalRealisasiAttribute();
    }
}
