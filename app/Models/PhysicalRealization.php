<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhysicalRealization extends Model
{
    protected $table = 'realisasi_fisik';

    protected $fillable = [
        'tahun_anggaran_id', 'sub_kegiatan_id', 'jenis', 'tahapan_pelaksanaan', 'waktu', 'bobot_tahapan', 'diperbarui_oleh',
        'januari','februari','maret','april','mei','juni',
        'juli','agustus','september','oktober','november','desember',
    ];

    protected $casts = [
        'bobot_tahapan' => 'decimal:2',
        'januari'       => 'decimal:2', 'februari'  => 'decimal:2',
        'maret'         => 'decimal:2', 'april'     => 'decimal:2',
        'mei'           => 'decimal:2', 'juni'      => 'decimal:2',
        'juli'          => 'decimal:2', 'agustus'   => 'decimal:2',
        'september'     => 'decimal:2', 'oktober'   => 'decimal:2',
        'november'      => 'decimal:2', 'desember'  => 'decimal:2',
    ];

    public static array $monthNames = [
        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember',
    ];

    public function tahunAnggaran() { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function subKegiatan()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function subActivity()   { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function diperbaruiOleh(){ return $this->belongsTo(User::class, 'diperbarui_oleh'); }
}
