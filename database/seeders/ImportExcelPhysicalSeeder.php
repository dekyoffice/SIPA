<?php

namespace Database\Seeders;

use App\Models\Year;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\PhysicalRealization;
use App\Models\PerformanceIndicator;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ImportExcelPhysicalSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('../scratch_excel/excel_structured_summary.json');
        if (!File::exists($jsonPath)) {
            $this->command->error("File excel_structured_summary.json not found at: {$jsonPath}");
            return;
        }

        $data = json_decode(File::get($jsonPath), true);
        $tahun = Year::firstOrCreate(
            ['tahun' => '2026'],
            ['keterangan' => 'Tahun Anggaran 2026', 'is_aktif' => true, 'is_dikunci' => false]
        );

        $dinas = Department::first();

        foreach ($data as $item) {
            $kodeSub = $item['kodeSubKegiatan'];
            $namaSub = $item['subKegiatan'];
            $pagu = $item['nilaiAnggaran'];

            // Kode Program & Kegiatan
            $kodeProg = '2.16.03';
            $namaProg = $item['program'] ?: 'Program Pengelolaan Aplikasi Informatika';
            
            $program = Program::firstOrCreate(
                ['tahun_anggaran_id' => $tahun->id, 'kode' => $kodeProg],
                ['dinas_id' => $dinas?->id, 'nama' => $namaProg]
            );

            $kodeKeg = substr($kodeSub, 0, strrpos($kodeSub, '.'));
            $namaKeg = $item['kegiatan'] ?: 'Kegiatan Pengelolaan e-government di Lingkup Pemerintah Daerah Provinsi';

            $kegiatan = Activity::firstOrCreate(
                ['tahun_anggaran_id' => $tahun->id, 'kode' => $kodeKeg],
                ['program_id' => $program->id, 'nama' => $namaKeg]
            );

            // Sub Kegiatan
            $subKegiatan = SubActivity::updateOrCreate(
                ['tahun_anggaran_id' => $tahun->id, 'kode' => $kodeSub],
                [
                    'kegiatan_id' => $kegiatan->id,
                    'nama' => $namaSub,
                    'pagu' => $pagu,
                    'keterangan' => $item['kendala'] ?? null,
                    'status' => 'Dalam Proses',
                ]
            );

            // Bersihkan dan masukkan Tahapan Fisik
            PhysicalRealization::where('sub_kegiatan_id', $subKegiatan->id)->delete();
            foreach ($item['tahapanFisik'] as $tf) {
                // Konversi desimal 0.05 -> 5 (%)
                $bobotPersen = ($tf['bobotTotal'] <= 1 && $tf['bobotTotal'] > 0) ? ($tf['bobotTotal'] * 100) : $tf['bobotTotal'];
                
                $m = $tf['monthly'];
                $jan = ($m['jan'] <= 1 && $m['jan'] > 0) ? ($m['jan'] * 100) : $m['jan'];
                $feb = ($m['feb'] <= 1 && $m['feb'] > 0) ? ($m['feb'] * 100) : $m['feb'];
                $mar = ($m['mar'] <= 1 && $m['mar'] > 0) ? ($m['mar'] * 100) : $m['mar'];
                $apr = ($m['apr'] <= 1 && $m['apr'] > 0) ? ($m['apr'] * 100) : $m['apr'];
                $mei = ($m['mei'] <= 1 && $m['mei'] > 0) ? ($m['mei'] * 100) : $m['mei'];
                $jun = ($m['jun'] <= 1 && $m['jun'] > 0) ? ($m['jun'] * 100) : $m['jun'];
                $jul = ($m['jul'] <= 1 && $m['jul'] > 0) ? ($m['jul'] * 100) : $m['jul'];
                $ags = ($m['ags'] <= 1 && $m['ags'] > 0) ? ($m['ags'] * 100) : $m['ags'];
                $sep = ($m['sep'] <= 1 && $m['sep'] > 0) ? ($m['sep'] * 100) : $m['sep'];
                $okt = ($m['okt'] <= 1 && $m['okt'] > 0) ? ($m['okt'] * 100) : $m['okt'];
                $nov = ($m['nov'] <= 1 && $m['nov'] > 0) ? ($m['nov'] * 100) : $m['nov'];
                $des = ($m['des'] <= 1 && $m['des'] > 0) ? ($m['des'] * 100) : $m['des'];

                PhysicalRealization::create([
                    'tahun_anggaran_id' => $tahun->id,
                    'sub_kegiatan_id' => $subKegiatan->id,
                    'jenis' => 'RENCANA',
                    'tahapan_pelaksanaan' => $tf['namaTahapan'],
                    'waktu' => 'Triwulan I - IV',
                    'bobot_tahapan' => round($bobotPersen, 2),
                    'januari' => round($jan, 2),
                    'februari' => round($feb, 2),
                    'maret' => round($mar, 2),
                    'april' => round($apr, 2),
                    'mei' => round($mei, 2),
                    'juni' => round($jun, 2),
                    'juli' => round($jul, 2),
                    'agustus' => round($ags, 2),
                    'september' => round($sep, 2),
                    'oktober' => round($okt, 2),
                    'november' => round($nov, 2),
                    'desember' => round($des, 2),
                ]);
            }

            // Bersihkan dan masukkan Indikator Kinerja
            PerformanceIndicator::where('sub_kegiatan_id', $subKegiatan->id)->delete();
            foreach ($item['indikator'] as $ind) {
                $jenis = str_contains(strtoupper($ind['tipe']), 'OUTPUT') ? 'OUTPUT' : 'OUTCOME';
                $targetVal = is_numeric($ind['target']) ? (float)$ind['target'] * 100 : (float)filter_var($ind['target'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $realisasiVal = is_numeric($ind['realisasi']) ? (float)$ind['realisasi'] * 100 : (float)filter_var($ind['realisasi'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

                PerformanceIndicator::create([
                    'tahun_anggaran_id' => $tahun->id,
                    'sub_kegiatan_id' => $subKegiatan->id,
                    'jenis' => $jenis,
                    'tolok_ukur' => $ind['tolokUkur'],
                    'target_teks' => (string) $ind['target'],
                    'target_nilai' => $targetVal ?: 1,
                    'satuan' => is_numeric($ind['target']) ? '%' : 'Dokumen/Laporan',
                    'realisasi_teks' => (string) $ind['realisasi'],
                    'realisasi_nilai' => $realisasiVal ?: 0,
                ]);
            }
        }

        $this->command->info("Audit & Sinkronisasi 6 Sub Kegiatan Bidang Aptika berhasil dimuat ke database!");
    }
}
