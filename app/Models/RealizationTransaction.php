<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealizationTransaction extends Model
{
    protected $table = 'transaksi_realisasi';

    protected $fillable = [
        'tahun_anggaran_id', 'rekening_belanja_id', 'sub_kegiatan_id', 'kegiatan_id', 'program_id',
        'tanggal', 'nomor_spj', 'uraian', 'jumlah',
        'penerima_atau_vendor', 'catatan', 'nama_dokumen', 'path_dokumen', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'integer',
    ];

    public function tahunAnggaran()   { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function rekeningBelanja() { return $this->belongsTo(Account::class, 'rekening_belanja_id'); }
    public function account()         { return $this->belongsTo(Account::class, 'rekening_belanja_id'); }
    public function subKegiatan()     { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function subActivity()     { return $this->belongsTo(SubActivity::class, 'sub_kegiatan_id'); }
    public function kegiatan()        { return $this->belongsTo(Activity::class, 'kegiatan_id'); }
    public function activity()        { return $this->belongsTo(Activity::class, 'kegiatan_id'); }
    public function program()         { return $this->belongsTo(Program::class, 'program_id'); }
    public function dibuatOleh()      { return $this->belongsTo(User::class, 'dibuat_oleh'); }
    public function createdBy()       { return $this->belongsTo(User::class, 'dibuat_oleh'); }

    /**
     * Mendapatkan daftar semua berkas bukti SPJ (support multi-files)
     */
    public function getDaftarBerkasAttribute(): array
    {
        if (empty($this->path_dokumen)) {
            return [];
        }

        if (str_starts_with(trim($this->path_dokumen), '[')) {
            $decoded = json_decode($this->path_dokumen, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [
            [
                'nama' => $this->nama_dokumen ?: basename($this->path_dokumen),
                'path' => $this->path_dokumen,
            ]
        ];
    }
}
