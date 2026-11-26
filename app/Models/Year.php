<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Year extends Model
{
    protected $table = 'tahun_anggaran';

    protected $fillable = [
        'tahun', 'nama', 'is_aktif', 'is_terkunci',
        'status_anggaran', 'catatan', 'finalisasi_pada', 'finalisasi_oleh',
    ];

    protected $casts = [
        'is_aktif'        => 'boolean',
        'is_terkunci'     => 'boolean',
        'finalisasi_pada' => 'datetime',
    ];

    public function dinas()            { return $this->hasMany(Department::class, 'tahun_anggaran_id'); }
    public function program()          { return $this->hasMany(Program::class, 'tahun_anggaran_id'); }
    public function kegiatan()         { return $this->hasMany(Activity::class, 'tahun_anggaran_id'); }
    public function subKegiatan()      { return $this->hasMany(SubActivity::class, 'tahun_anggaran_id'); }
    public function rekeningBelanja()  { return $this->hasMany(Account::class, 'tahun_anggaran_id'); }
    public function anggaranKas()      { return $this->hasMany(CashBudget::class, 'tahun_anggaran_id'); }
    public function targetBulanan()    { return $this->hasMany(MonthlyTarget::class, 'tahun_anggaran_id'); }
    public function dokumenDpa()       { return $this->hasMany(DpaDocument::class, 'tahun_anggaran_id'); }
    public function jejakAudit()       { return $this->hasMany(AuditTrail::class, 'tahun_anggaran_id'); }
    public function difinalisasiOleh() { return $this->belongsTo(User::class, 'finalisasi_oleh'); }
}
