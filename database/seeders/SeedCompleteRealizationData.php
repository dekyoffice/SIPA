<?php

namespace Database\Seeders;

use App\Models\Year;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\CashBudget;
use App\Models\MonthlyTarget;
use App\Models\RealizationTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeedCompleteRealizationData extends Seeder
{
    public function run(): void
    {
        $tahun = Year::where('is_aktif', true)->first() ?? Year::first();
        if (!$tahun) return;

        $subKegiatans = SubActivity::where('tahun_anggaran_id', $tahun->id)->get();

        // 1. PASTIKAN SETIAP SUB KEGIATAN PUNYA REKENING BELANJA SESUAI DPA
        foreach ($subKegiatans as $sub) {
            if ($sub->rekeningBelanja()->count() === 0) {
                // Buat 2-3 rekening belanja default per sub kegiatan
                Account::create([
                    'tahun_anggaran_id' => $tahun->id,
                    'sub_kegiatan_id'   => $sub->id,
                    'kode'              => '5.1.02.01.01.0024',
                    'nama'              => 'Belanja Jasa Tenaga Ahli & Konsultansi SPBE',
                    'pagu'              => $sub->pagu * 0.60,
                    'jenis_belanja'     => 'Belanja Barang dan Jasa',
                    'keterangan'        => 'Honorarium dan jasa pihak ketiga operasional',
                ]);
                Account::create([
                    'tahun_anggaran_id' => $tahun->id,
                    'sub_kegiatan_id'   => $sub->id,
                    'kode'              => '5.1.02.02.01.0061',
                    'nama'              => 'Belanja Pemeliharaan & Lisensi Sistem Informasi',
                    'pagu'              => $sub->pagu * 0.40,
                    'jenis_belanja'     => 'Belanja Barang dan Jasa',
                    'keterangan'        => 'Pemeliharaan berkala dan langganan sistem',
                ]);
            }

            // 2. SET ANGGARAN KAS 12 BULAN BALANCE 100%
            $pagu = (float) $sub->pagu;
            
            // Pola distribusi 12 bulan (total 100%)
            // Jan: 5%, Feb: 5%, Mar: 10%, Apr: 10%, Mei: 10%, Jun: 15%, Jul: 10%, Ags: 10%, Sep: 10%, Okt: 10%, Nov: 10%, Des: 5%
            $persenKas = [
                'januari' => 0.05, 'februari' => 0.05, 'maret' => 0.10,
                'april' => 0.10, 'mei' => 0.10, 'juni' => 0.15,
                'juli' => 0.10, 'agustus' => 0.10, 'september' => 0.10,
                'oktober' => 0.10, 'november' => 0.05, 'desember' => 0.00
            ];

            $kasData = [
                'tahun_anggaran_id' => $tahun->id,
                'sub_kegiatan_id'   => $sub->id,
                'status'            => 'FINAL',
                'catatan'           => 'Rencana penarikan kas telah disahkan TAPD TA 2026',
            ];

            $totalDistribusi = 0;
            $keys = array_keys($persenKas);
            for ($k = 0; $k < count($keys); $k++) {
                $bulanKey = $keys[$k];
                if ($k === count($keys) - 1) {
                    // Masukkan sisa agar tepat 100% balance
                    $kasData[$bulanKey] = round($pagu - $totalDistribusi, 2);
                } else {
                    $alokasiBln = round($pagu * $persenKas[$bulanKey], 2);
                    $kasData[$bulanKey] = $alokasiBln;
                    $totalDistribusi += $alokasiBln;
                }
            }
            $kasData['total'] = $pagu;

            CashBudget::updateOrCreate(
                ['tahun_anggaran_id' => $tahun->id, 'sub_kegiatan_id' => $sub->id],
                $kasData
            );
        }

        // 3. TARGET BULANAN KUMULATIF (100% TOTAL)
        $targetMap = [
            1 => 5.0, 2 => 5.0, 3 => 10.0,
            4 => 10.0, 5 => 10.0, 6 => 15.0,
            7 => 10.0, 8 => 10.0, 9 => 10.0,
            10 => 10.0, 11 => 10.0, 12 => 5.0
        ];
        $namaBln = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
            7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        foreach ($targetMap as $bln => $persen) {
            MonthlyTarget::updateOrCreate(
                ['tahun_anggaran_id' => $tahun->id, 'bulan' => $bln],
                ['nama_bulan' => $namaBln[$bln], 'target_persentase' => $persen]
            );
        }

        // 4. TRANSAKSI REALISASI SPJ REALISTIS (Bulan Januari - Juni 2026)
        if (RealizationTransaction::where('tahun_anggaran_id', $tahun->id)->count() < 5) {
            $transaksiDummy = [
                [
                    'nomor_spj'   => 'SPJ/001/APTIKA/I/2026',
                    'tanggal'     => '2026-01-20',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Sewa Akses Bandwidth Dedicated Jaringan Intra Pemprov Kalbar (Bulan Januari)',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/002/APTIKA/I/2026',
                    'tanggal'     => '2026-01-28',
                    'sub_kode'    => '2.16.03.1.02.0037',
                    'uraian'      => 'Pembayaran Lisensi Sistem Monitoring Pusat Kendali (Command Center / SOC)',
                    'jumlah'      => 126229912,
                    'vendor'      => 'PT Cyber Security Nusantara',
                ],
                [
                    'nomor_spj'   => 'SPJ/003/APTIKA/II/2026',
                    'tanggal'     => '2026-02-18',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Layanan Internet OPD & UPTD se-Kalimantan Barat (Bulan Februari)',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/004/APTIKA/II/2026',
                    'tanggal'     => '2026-02-25',
                    'sub_kode'    => '2.16.03.1.02.0033',
                    'uraian'      => 'Honorarium Tenaga Ahli Integrasi Modul Aplikasi Khusus Layanan Publik SPBE',
                    'jumlah'      => 14844250,
                    'vendor'      => 'Tim Pengembang Software Aptika',
                ],
                [
                    'nomor_spj'   => 'SPJ/005/APTIKA/III/2026',
                    'tanggal'     => '2026-03-20',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Layanan Akses Internet OPD Bulan Maret 2026',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/006/APTIKA/III/2026',
                    'tanggal'     => '2026-03-26',
                    'sub_kode'    => '2.16.03.1.02.0034',
                    'uraian'      => 'Belanja Rapat Koordinasi Penyusunan Arsitektur & Peta Rencana SPBE Prov. Kalbar',
                    'jumlah'      => 37521500,
                    'vendor'      => 'Hotel Mercure Pontianak',
                ],
                [
                    'nomor_spj'   => 'SPJ/007/APTIKA/IV/2026',
                    'tanggal'     => '2026-04-20',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Layanan Akses Internet OPD Bulan April 2026',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/008/APTIKA/IV/2026',
                    'tanggal'     => '2026-04-28',
                    'sub_kode'    => '2.16.03.1.01.0004',
                    'uraian'      => 'Pengadaan Perpanjangan Domain kalbarprov.go.id dan Subdomain OPD Resmi',
                    'jumlah'      => 31325000,
                    'vendor'      => 'PANDI / CV Borneo Solusindo',
                ],
                [
                    'nomor_spj'   => 'SPJ/009/APTIKA/V/2026',
                    'tanggal'     => '2026-05-20',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Layanan Akses Internet OPD Bulan Mei 2026',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/010/APTIKA/V/2026',
                    'tanggal'     => '2026-05-27',
                    'sub_kode'    => '2.16.03.1.02.0035',
                    'uraian'      => 'Fasilitasi Bimtek & Sosialisasi Literasi Keamanan SPBE bagi Pejabat Pengelola IT OPD',
                    'jumlah'      => 177773575,
                    'vendor'      => 'Event Organizer Borneo Digital',
                ],
                [
                    'nomor_spj'   => 'SPJ/011/APTIKA/VI/2026',
                    'tanggal'     => '2026-06-22',
                    'sub_kode'    => '2.16.03.1.02.0032',
                    'uraian'      => 'Pembayaran Layanan Akses Internet OPD Bulan Juni 2026 (Penutupan Semester I)',
                    'jumlah'      => 429962458,
                    'vendor'      => 'PT Telkom Indonesia (Persero) Tbk',
                ],
                [
                    'nomor_spj'   => 'SPJ/012/APTIKA/VI/2026',
                    'tanggal'     => '2026-06-25',
                    'sub_kode'    => '2.16.03.1.02.0037',
                    'uraian'      => 'Pemeliharaan Rutin Server Room & Cloud Management Node Pusat Kendali (Semester I)',
                    'jumlah'      => 75737947,
                    'vendor'      => 'PT Data Komunikasi Nusantara',
                ],
            ];

            foreach ($transaksiDummy as $tx) {
                $sub = SubActivity::where('kode', $tx['sub_kode'])->first();
                if (!$sub) continue;

                $rek = $sub->rekeningBelanja()->first();
                if (!$rek) continue;

                RealizationTransaction::create([
                    'tahun_anggaran_id'    => $tahun->id,
                    'sub_kegiatan_id'      => $sub->id,
                    'rekening_belanja_id'  => $rek->id,
                    'program_id'           => $sub->kegiatan?->program_id,
                    'kegiatan_id'          => $sub->kegiatan_id,
                    'nomor_spj'            => $tx['nomor_spj'],
                    'tanggal'              => $tx['tanggal'],
                    'uraian'               => $tx['uraian'],
                    'jumlah'               => $tx['jumlah'],
                    'penerima_atau_vendor' => $tx['vendor'],
                    'catatan'              => 'Bukti SPJ telah diverifikasi dan disetujui PPTK / Bendahara Pengeluaran Pembantu',
                    'nama_dokumen'         => $tx['nomor_spj'] . '.pdf',
                    'dibuat_oleh'          => 1,
                ]);
            }
        }

        $this->command->info('SeedCompleteRealizationData sukses! Anggaran Kas, Target Bulanan, dan SPJ Keuangan terisi lengkap.');
    }
}
