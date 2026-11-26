<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Program;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;

class CleanDuplicatesCommand extends Command
{
    protected $signature = 'sipa:clean-duplicates';
    protected $description = 'Bersihkan duplikasi program dan kaitkan kegiatan ke program unik';

    public function handle()
    {
        $this->info('Memeriksa duplikasi program...');

        $programs = Program::all();
        $uniqueCodes = $programs->pluck('kode')->unique();

        foreach ($uniqueCodes as $code) {
            $progs = Program::where('kode', $code)->orderBy('id')->get();
            if ($progs->count() > 1) {
                $primary = $progs->first();
                $this->info("Program [{$code}] memiliki {$progs->count()} entri. Menggunakan ID {$primary->id} sebagai utama.");

                for ($i = 1; $i < $progs->count(); $i++) {
                    $dup = $progs[$i];
                    // Pindahkan kegiatan dari duplicate ke primary
                    Activity::where('program_id', $dup->id)->update(['program_id' => $primary->id]);
                    DB::table('transaksi_realisasi')->where('program_id', $dup->id)->update(['program_id' => $primary->id]);
                    $dup->delete();
                    $this->info("Menghapus program duplikat ID {$dup->id}");
                }
            }
        }

        // Pastikan kegiatan terkait dengan benar
        $activities = Activity::all();
        foreach ($activities as $act) {
            $parts = explode('.', $act->kode);
            if (count($parts) >= 3) {
                $progCode = $parts[0] . '.' . $parts[1] . '.' . $parts[2];
                $matchedProg = Program::where('kode', $progCode)->first();
                if ($matchedProg) {
                    $act->program_id = $matchedProg->id;
                    $act->save();
                }
            }
        }

        // Update pagu program
        foreach (Program::all() as $prog) {
            $totalPagu = Activity::where('program_id', $prog->id)->sum('pagu');
            if ($totalPagu > 0) {
                $prog->pagu = $totalPagu;
                $prog->save();
            }
        }

        $this->info('Pembersihan selesai! Total program aktif sekarang: ' . Program::count());
        return Command::SUCCESS;
    }
}
