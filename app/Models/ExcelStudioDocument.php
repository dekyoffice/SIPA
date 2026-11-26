<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExcelStudioDocument extends Model
{
    use HasFactory;

    protected $table = 'dokumen_excel_studio';

    protected $fillable = [
        'tahun_anggaran_id',
        'nama_file',
        'ukuran_bytes',
        'tipe_format',
        'jumlah_baris',
        'jumlah_transaksi',
        'total_nominal',
        'workbook_json',
        'dibuat_oleh',
    ];

    protected $casts = [
        'ukuran_bytes'     => 'integer',
        'jumlah_baris'     => 'integer',
        'jumlah_transaksi' => 'integer',
        'total_nominal'    => 'decimal:2',
    ];

    public function tahunAnggaran()
    {
        return $this->belongsTo(Year::class, 'tahun_anggaran_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
