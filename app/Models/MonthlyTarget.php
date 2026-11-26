<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyTarget extends Model
{
    protected $table = 'target_bulanan';

    protected $fillable = [
        'tahun_anggaran_id', 'bulan', 'nama_bulan', 'target_persentase', 'catatan',
    ];

    protected $casts = ['target_persentase' => 'decimal:2'];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
}
