<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'program';

    protected $fillable = [
        'tahun_anggaran_id', 'dinas_id', 'kode', 'nama',
        'pagu', 'keterangan', 'status',
    ];

    protected $casts = ['pagu' => 'decimal:2'];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function dinas()         { return $this->belongsTo(Department::class, 'dinas_id'); }
    public function kegiatan()      { return $this->hasMany(Activity::class, 'program_id'); }
    public function activities()    { return $this->hasMany(Activity::class, 'program_id'); }

    // Total pagu dari semua sub kegiatan di bawah program ini
    public function getTotalSubKegiatanPaguAttribute()
    {
        return $this->kegiatan->sum(fn($k) => $k->subKegiatan->sum('pagu'));
    }
}
