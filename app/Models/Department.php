<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'dinas';

    protected $fillable = [
        'tahun_anggaran_id', 'kode', 'nama', 'total_anggaran',
        'nama_kepala', 'nip_kepala', 'pangkat_kepala',
        'nama_pejabat', 'nip_pejabat', 'pangkat_pejabat',
    ];

    protected $casts = ['total_anggaran' => 'integer'];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function program()       { return $this->hasMany(Program::class, 'dinas_id'); }
}
