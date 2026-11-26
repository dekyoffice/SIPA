<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'tahun_anggaran_id', 'program_id', 'kode', 'nama',
        'pagu', 'target', 'keterangan', 'status',
    ];

    protected $casts = ['pagu' => 'decimal:2'];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function program()       { return $this->belongsTo(Program::class, 'program_id'); }
    public function subKegiatan()   { return $this->hasMany(SubActivity::class, 'kegiatan_id'); }
    public function subActivities() { return $this->hasMany(SubActivity::class, 'kegiatan_id'); }
}
