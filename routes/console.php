<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\RealizationTransaction;
use App\Models\CashBudget;
use App\Models\PhysicalRealization;
use App\Models\Year;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('check:db', function () {
    $this->info("=== STATUS DATABASE SIPA ANGGARAN ===");
    $this->line("Tahun Anggaran  : " . Year::count() . " record");
    $this->line("Program         : " . Program::count() . " record");
    $this->line("Kegiatan        : " . Activity::count() . " record");
    $this->line("Sub Kegiatan    : " . SubActivity::count() . " record (Total Pagu: Rp " . number_format(SubActivity::sum('pagu'), 0, ',', '.') . ")");
    $this->line("Rekening Belanja: " . Account::count() . " record (Total Pagu: Rp " . number_format(Account::sum('pagu'), 0, ',', '.') . ")");
    $this->line("Anggaran Kas    : " . CashBudget::count() . " record (Total: Rp " . number_format(CashBudget::sum('total'), 0, ',', '.') . ")");
    $this->line("Realisasi SPJ   : " . RealizationTransaction::count() . " transaksi (Total Realisasi: Rp " . number_format(RealizationTransaction::sum('jumlah'), 0, ',', '.') . ")");
    $this->line("Realisasi Fisik : " . PhysicalRealization::count() . " tahapan");
});

