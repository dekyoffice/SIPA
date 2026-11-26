<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Year;
use App\Models\Department;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\CashBudget;
use App\Models\MonthlyTarget;
use App\Models\RealizationTransaction;
use App\Models\PerformanceIndicator;
use App\Models\PhysicalRealization;
use App\Models\DpaDocument;
use App\Models\AuditTrail;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('../database_state.json');
        if (!file_exists($jsonPath)) {
            $this->command->error("File database_state.json tidak ditemukan di: " . $jsonPath);
            return;
        }

        $data = json_decode(file_get_contents($jsonPath), true);
        if (!$data) {
            $this->command->error("Gagal membaca atau parse JSON!");
            return;
        }

        $this->command->info("Mengimpor data dari database_state.json ke MySQL sipa_anggaran...");

        // 1. PENGGUNA (Superadmin, Operator Aptika, Kepala Dinas / Viewer)
        $superadmin = User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'nama_lengkap' => 'Super Administrator',
                'email'        => 'superadmin@sipa.go.id',
                'password'     => Hash::make('Sipa@2026'),
                'role'         => 'SUPERADMIN',
                'nip'          => '19850101 201001 1 001',
                'jabatan'      => 'Pranata Komputer Ahli Muda / Admin Sistem',
                'bidang'       => 'Bidang Aplikasi Informatika',
                'is_aktif'     => true,
            ]
        );

        $operator = User::updateOrCreate(
            ['username' => 'operator_aptika'],
            [
                'nama_lengkap' => 'Staff Pengelola Anggaran Aptika',
                'email'        => 'operator.aptika@sipa.go.id',
                'password'     => Hash::make('Operator@2026'),
                'role'         => 'OPERATOR',
                'nip'          => '19920315 201502 1 003',
                'jabatan'      => 'Pengadministrasi Keuangan Aptika',
                'bidang'       => 'Bidang Aplikasi Informatika',
                'is_aktif'     => true,
            ]
        );

        $viewer = User::updateOrCreate(
            ['username' => 'kepala_dinas'],
            [
                'nama_lengkap' => 'Samuel, S.E., M.Si.',
                'email'        => 'kadis@diskominfo.kalbarprov.go.id',
                'password'     => Hash::make('Kadis@2026'),
                'role'         => 'VIEWER',
                'nip'          => '19700412 199603 1 002',
                'jabatan'      => 'Kepala Dinas Komunikasi dan Informatika',
                'bidang'       => 'Sekretariat / Pimpinan',
                'is_aktif'     => true,
            ]
        );

        // 2. TAHUN ANGGARAN
        $yearMap = []; // id json -> id mysql
        foreach ($data['years'] ?? [] as $yr) {
            $yearModel = Year::updateOrCreate(
                ['tahun' => $yr['year']],
                [
                    'nama'            => $yr['name'] ?? ('TA ' . $yr['year']),
                    'is_aktif'        => (bool)($yr['isActive'] ?? false),
                    'is_terkunci'     => false,
                    'status_anggaran' => 'FINAL',
                    'catatan'         => $yr['notes'] ?? null,
                ]
            );
            $yearMap[$yr['id']] = $yearModel->id;
        }

        // Pastikan ada tahun 2026 aktif jika belum
        $tahun2026 = Year::firstOrCreate(
            ['tahun' => 2026],
            ['nama' => 'Tahun Anggaran 2026 (Murni)', 'is_aktif' => true, 'status_anggaran' => 'FINAL']
        );
        $activeYearId = $tahun2026->id;

        // 3. DINAS / SKPD
        $deptMap = [];
        $existingDept = Department::where('tahun_anggaran_id', $activeYearId)->first();
        if ($existingDept) {
            foreach ($data['departments'] ?? [] as $d) {
                $deptMap[$d['id']] = $existingDept->id;
            }
        } else {
            foreach ($data['departments'] ?? [] as $d) {
                $yrId = $yearMap[$d['yearId']] ?? $activeYearId;
                $dept = Department::updateOrCreate(
                    ['kode' => '2.16.2.20.2.21.01.0000', 'tahun_anggaran_id' => $yrId],
                    [
                        'nama'           => $d['name'],
                        'total_anggaran' => $d['totalBudget'] ?? 7577194702,
                        'nama_kepala'    => $d['headName'] ?? 'CHRISTIANUS LUMANO, SE, M.Si',
                        'nip_kepala'     => $d['headNip'] ?? '197112021997031003',
                        'pangkat_kepala' => 'Pembina Utama Muda (IV/c)',
                        'nama_pejabat'   => null,
                        'nip_pejabat'    => null,
                    ]
                );
                $deptMap[$d['id']] = $dept->id;
            }
        }

        $defaultDept = Department::first();

        // 4. PROGRAM
        $progMap = [];
        foreach ($data['programs'] ?? [] as $p) {
            $yrId = $yearMap[$p['yearId'] ?? ''] ?? $activeYearId;
            $deptId = $deptMap[$p['departmentId'] ?? ''] ?? $defaultDept?->id ?? 1;
            $prog = Program::updateOrCreate(
                ['kode' => $p['code'], 'tahun_anggaran_id' => $yrId],
                [
                    'dinas_id'   => $deptId,
                    'nama'       => $p['name'],
                    'pagu'       => $p['pagu'] ?? 0,
                    'keterangan' => $p['description'] ?? null,
                    'status'     => 'Aktif',
                ]
            );
            $progMap[$p['id']] = $prog->id;
        }

        // 5. KEGIATAN
        $actMap = [];
        foreach ($data['activities'] ?? [] as $a) {
            $yrId = $yearMap[$a['yearId']] ?? $activeYearId;
            $progId = $progMap[$a['programId']] ?? null;
            if (!$progId) continue;

            $act = Activity::updateOrCreate(
                ['kode' => $a['code'], 'tahun_anggaran_id' => $yrId],
                [
                    'program_id' => $progId,
                    'nama'       => $a['name'],
                    'pagu'       => $a['pagu'] ?? 0,
                    'target'     => $a['target'] ?? null,
                    'keterangan' => $a['description'] ?? null,
                    'status'     => 'Belum Dimulai',
                ]
            );
            $actMap[$a['id']] = $act->id;
        }

        // 6. SUB KEGIATAN
        $subMap = [];
        foreach ($data['subActivities'] ?? [] as $sa) {
            $yrId = $yearMap[$sa['yearId']] ?? $activeYearId;
            $actId = $actMap[$sa['activityId']] ?? null;
            if (!$actId) continue;

            $sub = SubActivity::updateOrCreate(
                ['kode' => $sa['code'], 'tahun_anggaran_id' => $yrId],
                [
                    'kegiatan_id' => $actId,
                    'nama'        => $sa['name'],
                    'pagu'        => $sa['pagu'] ?? 0,
                    'target'      => $sa['target'] ?? null,
                    'keterangan'  => $sa['description'] ?? null,
                    'status'      => 'Belum Dimulai',
                ]
            );
            $subMap[$sa['id']] = $sub->id;
        }

        // 7. REKENING BELANJA
        $accMap = [];
        foreach ($data['accounts'] ?? [] as $acc) {
            $yrId = $yearMap[$acc['yearId']] ?? $activeYearId;
            $subId = $subMap[$acc['subActivityId']] ?? null;
            if (!$subId) continue;

            $account = Account::updateOrCreate(
                ['kode' => $acc['code'], 'sub_kegiatan_id' => $subId],
                [
                    'tahun_anggaran_id' => $yrId,
                    'nama'              => $acc['name'],
                    'pagu'              => $acc['pagu'] ?? 0,
                    'jenis_belanja'     => $acc['expenseType'] ?? 'Belanja Barang dan Jasa',
                    'keterangan'        => $acc['description'] ?? null,
                    'januari'           => $acc['january'] ?? 0,
                    'februari'          => $acc['february'] ?? 0,
                    'maret'             => $acc['march'] ?? 0,
                    'april'             => $acc['april'] ?? 0,
                    'mei'               => $acc['may'] ?? 0,
                    'juni'              => $acc['june'] ?? 0,
                    'juli'              => $acc['july'] ?? 0,
                    'agustus'           => $acc['august'] ?? 0,
                    'september'         => $acc['september'] ?? 0,
                    'oktober'           => $acc['october'] ?? 0,
                    'november'          => $acc['november'] ?? 0,
                    'desember'          => $acc['december'] ?? 0,
                ]
            );
            $accMap[$acc['id']] = $account->id;
        }

        // 8. TARGET BULANAN
        foreach ($data['monthlyTargets'] ?? [] as $mt) {
            $yrId = $yearMap[$mt['yearId']] ?? $activeYearId;
            MonthlyTarget::updateOrCreate(
                ['tahun_anggaran_id' => $yrId, 'bulan' => $mt['month']],
                [
                    'nama_bulan'        => $mt['monthName'] ?? '',
                    'target_persentase' => $mt['targetPercentage'] ?? 0,
                    'catatan'           => $mt['notes'] ?? null,
                ]
            );
        }

        // Default target bulanan
        $namaBln = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $targetPersen = [1=>5, 2=>5, 3=>10, 4=>10, 5=>10, 6=>15, 7=>10, 8=>10, 9=>10, 10=>5, 11=>5, 12=>5];
        foreach ($namaBln as $bln => $nm) {
            MonthlyTarget::updateOrCreate(
                ['tahun_anggaran_id' => $activeYearId, 'bulan' => $bln],
                ['nama_bulan' => $nm, 'target_persentase' => $targetPersen[$bln]]
            );
        }

        // 9. ANGGARAN KAS
        foreach ($data['cashBudgets'] ?? [] as $cb) {
            $yrId = $yearMap[$cb['yearId']] ?? $activeYearId;
            $subId = $subMap[$cb['subActivityId']] ?? null;
            if (!$subId) continue;

            CashBudget::updateOrCreate(
                ['tahun_anggaran_id' => $yrId, 'sub_kegiatan_id' => $subId],
                [
                    'januari'        => $cb['january'] ?? 0,
                    'februari'       => $cb['february'] ?? 0,
                    'maret'          => $cb['march'] ?? 0,
                    'april'          => $cb['april'] ?? 0,
                    'mei'            => $cb['may'] ?? 0,
                    'juni'           => $cb['june'] ?? 0,
                    'juli'           => $cb['july'] ?? 0,
                    'agustus'        => $cb['august'] ?? 0,
                    'september'      => $cb['september'] ?? 0,
                    'oktober'        => $cb['october'] ?? 0,
                    'november'       => $cb['november'] ?? 0,
                    'desember'       => $cb['december'] ?? 0,
                    'total'          => $cb['total'] ?? 0,
                    'status'         => 'FINAL',
                    'is_terkunci'    => false,
                    'bulan_terkunci' => [],
                    'catatan'        => $cb['notes'] ?? null,
                ]
            );
        }

        // 10. TRANSAKSI REALISASI (SPJ)
        foreach ($data['realizationTransactions'] ?? [] as $rt) {
            $yrId = $yearMap[$rt['yearId']] ?? $activeYearId;
            $accId = $accMap[$rt['accountId']] ?? null;
            $subId = $subMap[$rt['subActivityId']] ?? null;
            $actId = $actMap[$rt['activityId']] ?? null;
            $progId = $progMap[$rt['programId']] ?? null;

            if (!$accId || !$subId) {
                $acc = Account::first();
                $accId = $acc?->id;
                $subId = $acc?->sub_kegiatan_id;
                $actId = $acc?->subKegiatan?->kegiatan_id;
                $progId = $acc?->subKegiatan?->kegiatan?->program_id;
            }

            $tgl = !empty($rt['date']) ? date('Y-m-d', strtotime($rt['date'])) : '2026-03-01';

            RealizationTransaction::updateOrCreate(
                ['nomor_spj' => $rt['spjNumber'], 'tahun_anggaran_id' => $yrId],
                [
                    'rekening_belanja_id'  => $accId,
                    'sub_kegiatan_id'      => $subId,
                    'kegiatan_id'          => $actId,
                    'program_id'           => $progId,
                    'tanggal'              => $tgl,
                    'uraian'               => $rt['description'] ?? 'Realisasi Anggaran',
                    'jumlah'               => $rt['amount'] ?? 0,
                    'penerima_atau_vendor' => $rt['recipientOrVendor'] ?? 'Penyedia Jasa / Pelaksana',
                    'catatan'              => $rt['notes'] ?? null,
                    'dibuat_oleh'          => $superadmin->id,
                ]
            );
        }

        // 11. INDIKATOR KINERJA
        foreach ($data['performanceIndicators'] ?? [] as $pi) {
            $yrId = $yearMap[$pi['yearId']] ?? $activeYearId;
            $subId = $subMap[$pi['subActivityId']] ?? null;
            if (!$subId) continue;

            PerformanceIndicator::updateOrCreate(
                ['tahun_anggaran_id' => $yrId, 'sub_kegiatan_id' => $subId, 'tolok_ukur' => $pi['indicatorText']],
                [
                    'jenis'           => 'OUTPUT',
                    'target_teks'     => $pi['targetText'] ?? '',
                    'target_nilai'    => $pi['targetValue'] ?? 100,
                    'satuan'          => $pi['unit'] ?? '%',
                    'realisasi_teks'  => $pi['realizationText'] ?? '',
                    'realisasi_nilai' => $pi['realizationValue'] ?? 0,
                    'diperbarui_oleh' => $superadmin->id,
                ]
            );
        }

        // 12. REALISASI FISIK
        foreach ($data['physicalRealizations'] ?? [] as $pr) {
            $yrId = $yearMap[$pr['yearId']] ?? $activeYearId;
            $subId = $subMap[$pr['subActivityId']] ?? null;
            if (!$subId) continue;

            PhysicalRealization::updateOrCreate(
                ['tahun_anggaran_id' => $yrId, 'sub_kegiatan_id' => $subId, 'tahapan_pelaksanaan' => $pr['tahapan_pelaksanaan'] ?? 'Pelaksanaan Kegiatan'],
                [
                    'waktu'           => $pr['waktu'] ?? 'Januari - Desember',
                    'bobot_tahapan'   => $pr['bobot_tahapan'] ?? 100,
                    'januari'         => $pr['january'] ?? 0,
                    'februari'        => $pr['february'] ?? 0,
                    'maret'           => $pr['march'] ?? 0,
                    'april'           => $pr['april'] ?? 0,
                    'mei'             => $pr['may'] ?? 0,
                    'juni'            => $pr['june'] ?? 0,
                    'juli'            => $pr['july'] ?? 0,
                    'agustus'         => $pr['august'] ?? 0,
                    'september'       => $pr['september'] ?? 0,
                    'oktober'         => $pr['october'] ?? 0,
                    'november'        => $pr['november'] ?? 0,
                    'desember'        => $pr['december'] ?? 0,
                    'diperbarui_oleh' => $superadmin->id,
                ]
            );
        }

        // 13. DOKUMEN DPA (Dikelola otomatis melalui berkas resmi 6 Sub Kegiatan Aptika)

        // 14. LOG SEED KE AUDIT TRAIL
        AuditTrail::log('SINKRONISASI', 'Database', 'Import Data Master Awal', [
            'year_id' => $activeYearId,
            'details' => 'Berhasil meng-import seluruh data Program, Kegiatan, Sub Kegiatan, dan SPJ ke MySQL sipa_anggaran.',
        ]);

        $this->command->info("✅ Seluruh data master, realisasi, dan akun berhasil diimpor ke MySQL sipa_anggaran!");
    }
}
