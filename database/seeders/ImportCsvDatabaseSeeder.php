<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Year;
use App\Models\Department;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\RealizationTransaction;
use App\Models\CashBudget;
use App\Models\MonthlyTarget;

class ImportCsvDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = base_path('../DATABASE_SIGAP_ANGGARAN_DISKOMINFO_KALBAR_TA_undefined.csv');
        if (!file_exists($csvPath)) {
            $this->command->error("File CSV tidak ditemukan di: " . $csvPath);
            return;
        }

        $lines = file($csvPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->command->info("Memproses " . count($lines) . " baris dari CSV...");

        $tahun = Year::where('is_aktif', true)->first() ?? Year::firstOrCreate(
            ['tahun' => 2026],
            ['nama' => 'Tahun Anggaran 2026 (Murni)', 'is_aktif' => true, 'status_anggaran' => 'FINAL']
        );

        $dinas = Department::firstOrCreate(
            ['kode' => '2.16.0.00.0.00.01.0000'],
            [
                'tahun_anggaran_id' => $tahun->id,
                'nama'              => 'DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',
                'total_anggaran'    => 20000000000,
                'nama_kepala'       => 'SAMUEL, S.E., M.Si.',
                'nip_kepala'        => '19710815 199703 1 004',
                'nama_pejabat'      => 'Dr. Hendra Gunawan, S.T., M.T.',
                'nip_pejabat'       => '19760812 200212 1 005',
            ]
        );

        $currentSection = '';
        $headers = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, '===')) {
                $currentSection = trim(str_replace('=', '', $line));
                $headers = [];
                continue;
            }

            $cols = str_getcsv($line);
            if (empty($cols) || count($cols) < 2) continue;

            if (empty($headers)) {
                $headers = array_map('trim', $cols);
                continue;
            }

            // Map associative row
            $row = [];
            foreach ($headers as $idx => $h) {
                $row[$h] = $cols[$idx] ?? '';
            }

            // 1. PROGRAM KERJA
            if (str_contains($currentSection, 'PROGRAM KERJA')) {
                $kode = trim($row['KODE PROGRAM'] ?? '');
                $nama = trim($row['NAMA PROGRAM'] ?? '');
                $pagu = (float) preg_replace('/[^0-9.]/', '', $row['PAGU INDIKATIF'] ?? '0');
                if ($kode && $nama) {
                    Program::updateOrCreate(
                        ['kode' => $kode, 'tahun_anggaran_id' => $tahun->id],
                        [
                            'dinas_id'   => $dinas->id,
                            'nama'       => $nama,
                            'pagu'       => $pagu > 0 ? $pagu : 4800000000,
                            'status'     => 'Aktif',
                            'keterangan' => 'Bidang Aplikasi Informatika (Aptika)',
                        ]
                    );
                }
            }

            // 2. KEGIATAN
            elseif (str_contains($currentSection, 'KEGIATAN') && !str_contains($currentSection, 'SUB KEGIATAN')) {
                $kode = trim($row['KODE KEGIATAN'] ?? '');
                $nama = trim($row['NAMA KEGIATAN'] ?? '');
                $kodeProg = trim($row['KODE PROGRAM'] ?? '');
                $target = trim($row['TARGET'] ?? '');
                $pagu = (float) preg_replace('/[^0-9.]/', '', $row['PAGU'] ?? '0');

                $prog = Program::where('kode', $kodeProg)->where('tahun_anggaran_id', $tahun->id)->first()
                    ?? Program::where('tahun_anggaran_id', $tahun->id)->first();

                if ($kode && $nama && $prog) {
                    Activity::updateOrCreate(
                        ['kode' => $kode, 'tahun_anggaran_id' => $tahun->id],
                        [
                            'program_id' => $prog->id,
                            'nama'       => $nama,
                            'pagu'       => $pagu,
                            'target'     => $target,
                            'status'     => 'Dalam Proses',
                        ]
                    );
                }
            }

            // 3. SUB KEGIATAN
            elseif (str_contains($currentSection, 'SUB KEGIATAN')) {
                $kode = trim($row['KODE SUB KEGIATAN'] ?? '');
                $nama = trim($row['NAMA SUB KEGIATAN'] ?? '');
                $kodeKeg = trim($row['KODE KEGIATAN'] ?? '');
                $target = trim($row['TARGET OUTPUT'] ?? '');
                $status = trim($row['STATUS'] ?? 'Dalam Proses');
                $pagu = (float) preg_replace('/[^0-9.]/', '', $row['PAGU'] ?? '0');

                $keg = Activity::where('kode', $kodeKeg)->where('tahun_anggaran_id', $tahun->id)->first()
                    ?? Activity::where('tahun_anggaran_id', $tahun->id)->first();

                if ($kode && $nama && $keg) {
                    $sub = SubActivity::updateOrCreate(
                        ['kode' => $kode, 'tahun_anggaran_id' => $tahun->id],
                        [
                            'kegiatan_id' => $keg->id,
                            'nama'        => $nama,
                            'pagu'        => $pagu,
                            'target'      => $target,
                            'status'      => $status,
                        ]
                    );

                    // Buat/Update Anggaran Kas balance 100%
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
                        'catatan'           => 'Rencana Angkas DPA Murni TA 2026',
                    ];
                    $dist = 0;
                    $keys = array_keys($persenKas);
                    for ($k = 0; $k < count($keys); $k++) {
                        $bk = $keys[$k];
                        if ($k === count($keys) - 1) {
                            $kasData[$bk] = round($pagu - $dist, 2);
                        } else {
                            $val = round($pagu * $persenKas[$bk], 2);
                            $kasData[$bk] = $val;
                            $dist += $val;
                        }
                    }
                    $kasData['total'] = $pagu;

                    CashBudget::updateOrCreate(
                        ['tahun_anggaran_id' => $tahun->id, 'sub_kegiatan_id' => $sub->id],
                        $kasData
                    );
                }
            }

            // 4. REKENING BELANJA
            elseif (str_contains($currentSection, 'REKENING BELANJA')) {
                $kodeRek = trim($row['KODE REKENING'] ?? '');
                $namaRek = trim($row['URAIAN REKENING BELANJA'] ?? '');
                $kodeSub = trim($row['KODE SUB KEGIATAN'] ?? '');
                $jenis = trim($row['JENIS BELANJA'] ?? 'Belanja Barang dan Jasa');
                $paguRek = (float) preg_replace('/[^0-9.]/', '', $row['PAGU DPA (IDR)'] ?? '0');

                $sub = SubActivity::where('kode', $kodeSub)->where('tahun_anggaran_id', $tahun->id)->first()
                    ?? SubActivity::where('tahun_anggaran_id', $tahun->id)->first();

                if ($kodeRek && $namaRek && $sub) {
                    Account::updateOrCreate(
                        ['kode' => $kodeRek, 'sub_kegiatan_id' => $sub->id],
                        [
                            'tahun_anggaran_id' => $tahun->id,
                            'nama'              => $namaRek,
                            'pagu'              => $paguRek,
                            'jenis_belanja'     => $jenis,
                            'keterangan'        => 'DPA Murni Diskominfo Prov. Kalbar',
                        ]
                    );
                }
            }

            // 5. TRANSAKSI REALISASI SPJ
            elseif (str_contains($currentSection, 'TRANSAKSI REALISASI SPJ')) {
                $nomorSpj = trim($row['NOMOR SPJ'] ?? '');
                $tglRaw = trim($row['TANGGAL'] ?? '');
                $kodeRek = trim($row['KODE REKENING'] ?? '');
                $uraian = trim($row['URAIAN BELANJA SPJ'] ?? '');
                $jumlah = (float) preg_replace('/[^0-9.]/', '', $row['JUMLAH (IDR)'] ?? '0');

                if (!$nomorSpj || $jumlah <= 0) continue;

                // Parse tanggal
                $tanggal = '2026-03-01';
                if (!empty($tglRaw)) {
                    $timestamp = strtotime($tglRaw);
                    if ($timestamp) {
                        $tanggal = date('Y-m-d', $timestamp);
                    }
                } else {
                    // Ekstrak bulan dari nomor SPJ jika tanggal kosong
                    if (str_contains($nomorSpj, '/I/')) $tanggal = '2026-01-25';
                    elseif (str_contains($nomorSpj, '/II/')) $tanggal = '2026-02-25';
                    elseif (str_contains($nomorSpj, '/III/')) $tanggal = '2026-03-25';
                    elseif (str_contains($nomorSpj, '/IV/')) $tanggal = '2026-04-25';
                    elseif (str_contains($nomorSpj, '/V/')) $tanggal = '2026-05-25';
                    elseif (str_contains($nomorSpj, '/VI/')) $tanggal = '2026-06-25';
                    elseif (str_contains($nomorSpj, '/VII/')) $tanggal = '2026-07-25';
                    elseif (str_contains($nomorSpj, '/VIII/')) $tanggal = '2026-08-25';
                }

                $rek = Account::where('kode', $kodeRek)->where('tahun_anggaran_id', $tahun->id)->first();
                $sub = $rek?->subKegiatan ?? SubActivity::where('tahun_anggaran_id', $tahun->id)->first();
                $keg = $sub?->kegiatan;
                $prog = $keg?->program;

                RealizationTransaction::updateOrCreate(
                    ['nomor_spj' => $nomorSpj, 'tahun_anggaran_id' => $tahun->id],
                    [
                        'rekening_belanja_id'  => $rek?->id ?? 1,
                        'sub_kegiatan_id'      => $sub?->id ?? 1,
                        'kegiatan_id'          => $keg?->id ?? 1,
                        'program_id'           => $prog?->id ?? 1,
                        'tanggal'              => $tanggal,
                        'uraian'               => $uraian,
                        'jumlah'               => $jumlah,
                        'penerima_atau_vendor' => 'Pihak Ketiga / Rekanan Pelaksana Aptika',
                        'catatan'              => 'SPJ telah terverifikasi sah dan dibukukan dalam LRA',
                        'dibuat_oleh'          => 1,
                    ]
                );
            }
        }

        $this->command->info("✅ Sukses mengimpor seluruh data dari CSV ke MySQL!");
    }
}
