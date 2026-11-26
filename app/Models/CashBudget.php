<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashBudget extends Model
{
    protected $table = 'anggaran_kas';

    protected $fillable = [
        'tahun_anggaran_id', 'sub_kegiatan_id', 'status', 'is_terkunci', 'catatan', 'bulan_terkunci', 'total',
        'januari','februari','maret','april','mei','juni',
        'juli','agustus','september','oktober','november','desember',
    ];

    protected $casts = [
        'is_terkunci'    => 'boolean',
        'bulan_terkunci' => 'array',
        'total'          => 'decimal:2',
        'januari'        => 'decimal:2', 'februari'  => 'decimal:2',
        'maret'          => 'decimal:2', 'april'     => 'decimal:2',
        'mei'            => 'decimal:2', 'juni'      => 'decimal:2',
        'juli'           => 'decimal:2', 'agustus'   => 'decimal:2',
        'september'      => 'decimal:2', 'oktober'   => 'decimal:2',
        'november'       => 'decimal:2', 'desember'  => 'decimal:2',
    ];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function subKegiatan()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function subActivity()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
}
