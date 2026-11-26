<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubActivity extends Model
{
    protected $table = 'sub_kegiatan';

    protected $fillable = [
        'tahun_anggaran_id', 'kegiatan_id', 'kode', 'nama',
        'pagu', 'target', 'keterangan', 'status',
    ];

    protected $casts = ['pagu' => 'decimal:2'];

    public function tahunAnggaran()         { return $this->belongsTo(Year::class, 'tahun_anggaran_id'); }
    public function kegiatan()              { return $this->belongsTo(Activity::class, 'kegiatan_id'); }
    public function activity()              { return $this->belongsTo(Activity::class, 'kegiatan_id'); }
    public function rekeningBelanja()       { return $this->hasMany(Account::class, 'sub_kegiatan_id'); }
    public function accounts()              { return $this->hasMany(Account::class, 'sub_kegiatan_id'); }
    public function anggaranKas()           { return $this->hasOne(CashBudget::class, 'sub_kegiatan_id'); }
    public function cashBudget()            { return $this->hasOne(CashBudget::class, 'sub_kegiatan_id'); }
    public function cashBudgets()           { return $this->hasMany(CashBudget::class, 'sub_kegiatan_id'); }
    public function transaksiRealisasi()    { return $this->hasMany(RealizationTransaction::class, 'sub_kegiatan_id'); }
    public function realizationTransactions(){ return $this->hasMany(RealizationTransaction::class, 'sub_kegiatan_id'); }
    public function realisasiFisik()        { return $this->hasMany(PhysicalRealization::class, 'sub_kegiatan_id'); }
    public function physicalRealizations()   { return $this->hasMany(PhysicalRealization::class, 'sub_kegiatan_id'); }
    public function rencanaFisik()          { return $this->hasMany(PhysicalRealization::class, 'sub_kegiatan_id')->where('jenis', 'RENCANA'); }
    public function realisasiFisikNyata()   { return $this->hasMany(PhysicalRealization::class, 'sub_kegiatan_id')->where('jenis', 'REALISASI'); }
    public function indikatorKinerja()      { return $this->hasMany(PerformanceIndicator::class, 'sub_kegiatan_id'); }
    public function performanceIndicators()  { return $this->hasMany(PerformanceIndicator::class, 'sub_kegiatan_id'); }

    // Hitung total realisasi keuangan sub kegiatan ini
    public function getTotalRealisasiAttribute(): float
    {
        return (float) $this->transaksiRealisasi()->sum('jumlah');
    }

    public function getTotalRealizationAttribute(): float
    {
        return $this->getTotalRealisasiAttribute();
    }

    // Hitung persentase realisasi keuangan
    public function getPersentaseRealisasiAttribute(): float
    {
        if ($this->pagu <= 0) return 0;
        return round(($this->total_realisasi / $this->pagu) * 100, 2);
    }

    public function getRealizationPercentageAttribute(): float
    {
        return $this->getPersentaseRealisasiAttribute();
    }
}
