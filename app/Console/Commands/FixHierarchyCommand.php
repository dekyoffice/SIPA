<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\RealizationTransaction;
use Illuminate\Support\Facades\DB;

class FixHierarchyCommand extends Command
{
    protected $signature = 'sipa:fix-hierarchy';
    protected $description = 'Perbaiki relasi hierarki Program -> Kegiatan -> Sub Kegiatan berdasarkan kode SIPD';

    public function handle()
    {
        $this->info('Memperbaiki relasi hierarki Program - Kegiatan - Sub Kegiatan...');

        $programs = Program::all();
        $this->info("Ditemukan {$programs->count()} program.");

        foreach ($programs as $prog) {
            $this->line("Program: [{$prog->id}] {$prog->kode} - {$prog->nama}");
        }

        // 1. Perbaiki program_id pada setiap kegiatan
        // Format kode kegiatan: 2.16.02.1.01 -> prefix program: 2.16.02
        $activities = Activity::all();
        foreach ($activities as $act) {
            // Ambil prefix program (3 segmen pertama, e.g. "2.16.02")
            $parts = explode('.', $act->kode);
            if (count($parts) >= 3) {
                $progCode = $parts[0] . '.' . $parts[1] . '.' . $parts[2];
                $matchedProg = Program::where('kode', $progCode)
                    ->where('tahun_anggaran_id', $act->tahun_anggaran_id)
                    ->first();

                if ($matchedProg && $act->program_id != $matchedProg->id) {
                    $this->info("Memperbarui Kegiatan [{$act->kode}] -> Program [{$matchedProg->kode}] (ID: {$matchedProg->id})");
                    $act->program_id = $matchedProg->id;
                    $act->save();
                }
            }
        }

        // 2. Perbaiki kegiatan_id pada setiap sub kegiatan
        // Format kode sub kegiatan: 2.16.02.1.01.01 -> prefix kegiatan: 2.16.02.1.01
        $subActivities = SubActivity::all();
        foreach ($subActivities as $sub) {
            $parts = explode('.', $sub->kode);
            if (count($parts) >= 5) {
                $actCode = $parts[0] . '.' . $parts[1] . '.' . $parts[2] . '.' . $parts[3] . '.' . $parts[4];
                $matchedAct = Activity::where('kode', $actCode)
                    ->where('tahun_anggaran_id', $sub->tahun_anggaran_id)
                    ->first();

                if ($matchedAct && $sub->kegiatan_id != $matchedAct->id) {
                    $this->info("Memperbarui Sub Kegiatan [{$sub->kode}] -> Kegiatan [{$matchedAct->kode}] (ID: {$matchedAct->id})");
                    $sub->kegiatan_id = $matchedAct->id;
                    $sub->save();
                }
            }
        }

        // 3. Update transaksi_realisasi agar program_id dan kegiatan_id sinkron dengan sub_kegiatan_id
        $transactions = RealizationTransaction::all();
        foreach ($transactions as $trx) {
            if ($trx->sub_kegiatan_id) {
                $sub = SubActivity::with('kegiatan.program')->find($trx->sub_kegiatan_id);
                if ($sub && $sub->kegiatan) {
                    $changed = false;
                    if ($trx->kegiatan_id != $sub->kegiatan_id) {
                        $trx->kegiatan_id = $sub->kegiatan_id;
                        $changed = true;
                    }
                    if ($sub->kegiatan->program_id && $trx->program_id != $sub->kegiatan->program_id) {
                        $trx->program_id = $sub->kegiatan->program_id;
                        $changed = true;
                    }
                    if ($changed) {
                        $trx->save();
                    }
                }
            }
        }

        // 4. Hitung ulang pagu program dari kegiatan & sub kegiatannya jika perlu
        foreach ($programs as $prog) {
            $totalPaguKegiatan = Activity::where('program_id', $prog->id)->sum('pagu');
            if ($totalPaguKegiatan > 0 && $prog->pagu != $totalPaguKegiatan) {
                $this->info("Menyesuaikan pagu Program [{$prog->kode}] dari Rp " . number_format($prog->pagu) . " menjadi Rp " . number_format($totalPaguKegiatan));
                $prog->pagu = $totalPaguKegiatan;
                $prog->save();
            }
        }

        $this->info('Hierarki berhasil diperbaiki dengan sukses!');
        return Command::SUCCESS;
    }
}
