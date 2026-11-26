<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Year;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\User;
use App\Models\PhysicalRealization;
use App\Models\CashBudget;
use App\Models\MonthlyTarget;

use App\Models\RealizationTransaction;

class OfficialDpaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. TAHUN ANGGARAN
        $tahun = Year::updateOrCreate(
            ['tahun' => 2026],
            [
                'nama'        => 'Tahun Anggaran 2026',
                'is_aktif'    => true,
                'is_terkunci' => false,
            ]
        );
        $tahunId = $tahun->id;

        // Nonaktifkan & bersihkan tahun lain jika ada
        Year::where('id', '!=', $tahunId)->update(['is_aktif' => false]);

        // HAPUS SEMUA DATA PROGRAM & SUB KEGIATAN LAMA/DUMMY AGAR HANYA TERSISA DATA ASLI RESMI
        RealizationTransaction::truncate();
        Program::where('kode', '!=', '2.16.03')->delete();
        Activity::whereNotIn('kode', ['2.16.03.1.01', '2.16.03.1.02'])->delete();
        SubActivity::whereNotIn('kode', [
            '2.16.03.1.01.0004',
            '2.16.03.1.02.0032',
            '2.16.03.1.02.0033',
            '2.16.03.1.02.0034',
            '2.16.03.1.02.0035',
            '2.16.03.1.02.0037',
        ])->delete();

        // 2. SKPD & KEPALA DINAS RESMI
        Department::where('kode', '!=', '2.16.2.20.2.21.01.0000')->delete();
        $dinas = Department::updateOrCreate(
            ['kode' => '2.16.2.20.2.21.01.0000'],
            [
                'tahun_anggaran_id' => $tahunId,
                'nama'              => 'DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',
                'nama_kepala'       => 'CHRISTIANUS LUMANO, SE, M.Si',
                'nip_kepala'        => '197112021997031003',
                'pangkat_kepala'    => 'Pembina Utama Muda (IV/c)',
                'total_anggaran'    => 7577194702,
            ]
        );

        // Update User Kadis jika ada
        User::where('username', 'kepala_dinas')->update([
            'nama_lengkap' => 'CHRISTIANUS LUMANO, SE, M.Si',
            'nip'          => '197112021997031003',
            'jabatan'      => 'Kepala Dinas Komunikasi dan Informatika',
        ]);

        // 3. MASTER PROGRAM (HANYA 1 PROGRAM UTAMA RESMI)
        $program = Program::updateOrCreate(
            ['tahun_anggaran_id' => $tahunId, 'kode' => '2.16.03'],
            [
                'dinas_id'    => $dinas->id,
                'nama'        => 'PROGRAM PENGELOLAAN APLIKASI INFORMATIKA',
                'pagu'        => 7577194702,
                'keterangan'  => 'Program Utama DPA Bidang Aptika TA 2026',
            ]
        );

        // 4. MASTER KEGIATAN (2 Kegiatan)
        $kegiatan1 = Activity::updateOrCreate(
            ['tahun_anggaran_id' => $tahunId, 'kode' => '2.16.03.1.01'],
            [
                'program_id'  => $program->id,
                'nama'        => 'Pengelolaan Nama Domain yang Telah ditetapkan oleh Pemerintah Pusat dan Sub Domain di Lingkup Pemerintah Daerah Provinsi',
                'pagu'        => 125300000,
                'target'      => '1 Dokumen Pengelolaan Domain dan Sub Domain',
                'keterangan'  => 'Kegiatan Domain Pemerintah Daerah',
            ]
        );

        $kegiatan2 = Activity::updateOrCreate(
            ['tahun_anggaran_id' => $tahunId, 'kode' => '2.16.03.1.02'],
            [
                'program_id'  => $program->id,
                'nama'        => 'Pengelolaan E-government di Lingkup Pemerintah Daerah Provinsi',
                'pagu'        => 7451894702,
                'target'      => 'Layanan E-Government, SPBE, Pusat Kendali, dan Akses Internet',
                'keterangan'  => 'Kegiatan E-Government dan Infrastruktur SPBE',
            ]
        );

        // 5. MASTER 6 SUB KEGIATAN & REKENING BELANJA
        $subKegiatanData = [
            // Sub 1
            [
                'kegiatan_id' => $kegiatan1->id,
                'kode'        => '2.16.03.1.01.0004',
                'nama'        => 'Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah',
                'pagu'        => 125300000,
                'target'      => '1 Dokumen Pengelolaan Nama Domain dan Sub Domain',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 839000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 936000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 375000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 650000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00052', 'nama' => 'Belanja Makanan dan Minuman Rapat', 'pagu' => 3400000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.015.00002', 'nama' => 'Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise', 'pagu' => 119100000, 'jenis' => 'Belanja Barang dan Jasa'],
                ],
            ],

            // Sub 2
            [
                'kegiatan_id' => $kegiatan2->id,
                'kode'        => '2.16.03.1.02.0032',
                'nama'        => 'Penyediaan Akses Internet',
                'pagu'        => 5159549500,
                'target'      => '35 Perangkat Daerah dan UPTD yang memanfaatkan akses internet',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 839000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 936000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 375000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 650000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00052', 'nama' => 'Belanja Makanan dan Minuman Rapat', 'pagu' => 4080000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.001.00063', 'nama' => 'Belanja Kawat/Faksimili/Internet/TV Berlangganan', 'pagu' => 4823000000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.009.00014', 'nama' => 'Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Khusus', 'pagu' => 191075500, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.04.001.00001', 'nama' => 'Belanja Perjalanan Dinas Biasa', 'pagu' => 138594000, 'jenis' => 'Belanja Barang dan Jasa'],
                ],
            ],

            // Sub 3
            [
                'kegiatan_id' => $kegiatan2->id,
                'kode'        => '2.16.03.1.02.0033',
                'nama'        => 'Koordinasi pembangunan dan/atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SPBE pemerintah daerah, serta pemanfaatan Aplikasi Umum SPBE',
                'pagu'        => 44532752,
                'target'      => '3 Aplikasi Khusus SPBE Terbangun / Terintegrasi',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 950000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 936000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 318000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 1170000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00052', 'nama' => 'Belanja Makanan dan Minuman Rapat', 'pagu' => 11900000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.015.00002', 'nama' => 'Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise', 'pagu' => 29258752, 'jenis' => 'Belanja Barang dan Jasa'],
                ],
            ],

            // Sub 4
            [
                'kegiatan_id' => $kegiatan2->id,
                'kode'        => '2.16.03.1.02.0034',
                'nama'        => 'Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyusunan rencana dan anggaran SPBE Pemerintah Daerah',
                'pagu'        => 225129000,
                'target'      => '1 Dokumen Kebijakan Tata Kelola SPBE Daerah',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 1046000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 1102000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 495000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 1560000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00052', 'nama' => 'Belanja Makanan dan Minuman Rapat', 'pagu' => 13600000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.001.00003', 'nama' => 'Honorarium Narasumber atau Pembahas, Moderator, Pembawa Acara, dan Panitia', 'pagu' => 10350000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.009.00014', 'nama' => 'Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Khusus', 'pagu' => 170000000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.04.001.00001', 'nama' => 'Belanja Perjalanan Dinas Biasa', 'pagu' => 26976000, 'jenis' => 'Belanja Barang dan Jasa'],
                ],
            ],

            // Sub 5
            [
                'kegiatan_id' => $kegiatan2->id,
                'kode'        => '2.16.03.1.02.0035',
                'nama'        => 'Koordinasi dan Fasilitasi Promosi Literasi SPBEdan/atau kolaborasi penyelenggaraan SPBE',
                'pagu'        => 507924500,
                'target'      => '1 Laporan Pelaksanaan Fasilitasi Promosi Literasi SPBE',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 836500, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 1473000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 525000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 1690000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00052', 'nama' => 'Belanja Makanan dan Minuman Rapat', 'pagu' => 3400000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.2.06.01.001.00005', 'nama' => 'Belanja Modal Aset Tidak Berwujud-Software (Pembangunan Aplikasi Govirtual)', 'pagu' => 500000000, 'jenis' => 'Belanja Modal'],
                ],
            ],

            // Sub 6
            [
                'kegiatan_id' => $kegiatan2->id,
                'kode'        => '2.16.03.1.02.0037',
                'nama'        => 'Penyelenggaraan pusat kendali Pemerintah Daerah',
                'pagu'        => 1514758950,
                'target'      => '1 Laporan Operasionalisasi Pusat Kendali & Data Center',
                'status'      => 'Dalam Proses',
                'keterangan'  => 'DPA Murni 2026',
                'rekening'    => [
                    ['kode' => '5.1.02.01.001.00024', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', 'pagu' => 554000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00025', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover', 'pagu' => 1019000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00026', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', 'pagu' => 368700, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00029', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer', 'pagu' => 24605000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.01.001.00031', 'nama' => 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Listrik', 'pagu' => 3740000, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.1.02.02.015.00002', 'nama' => 'Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise', 'pagu' => 201302250, 'jenis' => 'Belanja Barang dan Jasa'],
                    ['kode' => '5.2.02.03.002.00005', 'nama' => 'Belanja Modal Perkakas Standard (Standard Tools)', 'pagu' => 6900000, 'jenis' => 'Belanja Modal'],
                    ['kode' => '5.2.02.10.002.00004', 'nama' => 'Belanja Modal Peralatan Jaringan (Storage, Server, Switch)', 'pagu' => 1276270000, 'jenis' => 'Belanja Modal'],
                ],
            ],
        ];

        $accountMap = [];

        foreach ($subKegiatanData as $sData) {
            $subModel = SubActivity::updateOrCreate(
                [
                    'tahun_anggaran_id' => $tahunId,
                    'kode'              => $sData['kode'],
                ],
                [
                    'kegiatan_id' => $sData['kegiatan_id'],
                    'nama'        => $sData['nama'],
                    'pagu'        => $sData['pagu'],
                    'target'      => $sData['target'],
                    'status'      => $sData['status'],
                    'keterangan'  => $sData['keterangan'],
                ]
            );

            // Buat Rekening Belanja
            foreach ($sData['rekening'] as $rData) {
                $acc = Account::updateOrCreate(
                    [
                        'tahun_anggaran_id' => $tahunId,
                        'sub_kegiatan_id'   => $subModel->id,
                        'kode'              => $rData['kode'],
                    ],
                    [
                        'nama'          => $rData['nama'],
                        'pagu'          => $rData['pagu'],
                        'jenis_belanja' => $rData['jenis'],
                    ]
                );
                $accountMap[$subModel->kode][$rData['kode']] = $acc;
            }

            // Inisialisasi Anggaran Kas Seimbang jika belum ada
            CashBudget::firstOrCreate(
                ['tahun_anggaran_id' => $tahunId, 'sub_kegiatan_id' => $subModel->id],
                [
                    'status'    => 'BALANCE',
                    'total'     => $sData['pagu'],
                    'januari'   => round($sData['pagu'] * 0.05, 2),
                    'februari'  => round($sData['pagu'] * 0.05, 2),
                    'maret'     => round($sData['pagu'] * 0.10, 2),
                    'april'     => round($sData['pagu'] * 0.10, 2),
                    'mei'       => round($sData['pagu'] * 0.10, 2),
                    'juni'      => round($sData['pagu'] * 0.15, 2),
                    'juli'      => round($sData['pagu'] * 0.10, 2),
                    'agustus'   => round($sData['pagu'] * 0.10, 2),
                    'september' => round($sData['pagu'] * 0.10, 2),
                    'oktober'   => round($sData['pagu'] * 0.05, 2),
                    'november'  => round($sData['pagu'] * 0.05, 2),
                    'desember'  => round($sData['pagu'] * 0.05, 2),
                ]
            );

            // Inisialisasi Tahapan Fisik
            PhysicalRealization::firstOrCreate(
                ['tahun_anggaran_id' => $tahunId, 'sub_kegiatan_id' => $subModel->id],
                [
                    'tahapan_pelaksanaan' => 'Tahapan Pelaksanaan ' . $sData['nama'],
                    'waktu'               => 'TW I - IV',
                    'bobot_tahapan'       => 100,
                    'januari'             => 8,
                    'februari'            => 15,
                    'maret'               => 25,
                    'april'               => 35,
                    'mei'                 => 48,
                    'juni'                => 60,
                    'juli'                => 70,
                    'agustus'             => 78,
                    'september'           => 85,
                    'oktober'             => 90,
                    'november'            => 95,
                    'desember'            => 100,
                ]
            );
        }

        // 6. INISIALISASI SAMPLE TRANSAKSI REALISASI SPJ RESMI (TW 1 - TW 2)
        $adminUser = User::first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $sampleSpj = [
            [
                'sub_kode'     => '2.16.03.1.01.0004',
                'rek_kode'     => '5.1.02.02.015.00002',
                'kegiatan_id'  => $kegiatan1->id,
                'tanggal'      => '2026-02-10',
                'nomor_spj'    => 'SPJ/APTIKA/DOMAIN/001/2026',
                'uraian'       => 'Pembayaran Sewa Lisensi Domain & SSL Cloudflare Pemerintah Provinsi Kalimantan Barat',
                'jumlah'       => 50000000,
                'vendor'       => 'PT. Cloudflare Indonesia Tech',
            ],
            [
                'sub_kode'     => '2.16.03.1.02.0032',
                'rek_kode'     => '5.1.02.02.001.00063',
                'kegiatan_id'  => $kegiatan2->id,
                'tanggal'      => '2026-02-25',
                'nomor_spj'    => 'SPJ/APTIKA/INET/002/2026',
                'uraian'       => 'Pembayaran Langganan Bandwidth Internet OPD Pemprov Kalbar Bulan Januari-Februari 2026',
                'jumlah'       => 800000000,
                'vendor'       => 'PT. Telkom Indonesia (Persero) Tbk',
            ],
            [
                'sub_kode'     => '2.16.03.1.02.0034',
                'rek_kode'     => '5.1.02.02.009.00014',
                'kegiatan_id'  => $kegiatan2->id,
                'tanggal'      => '2026-03-15',
                'nomor_spj'    => 'SPJ/APTIKA/TATA-KELOLA/003/2026',
                'uraian'       => 'Pembayaran Termin 1 Jasa Konsultansi Penyusunan Arsitektur & Peta Rencana SPBE',
                'jumlah'       => 50000000,
                'vendor'       => 'PT. Konsultan Transformasi Digital Nusantara',
            ],
            [
                'sub_kode'     => '2.16.03.1.02.0035',
                'rek_kode'     => '5.2.06.01.001.00005',
                'kegiatan_id'  => $kegiatan2->id,
                'tanggal'      => '2026-04-10',
                'nomor_spj'    => 'SPJ/APTIKA/GOVIRTUAL/004/2026',
                'uraian'       => 'Pembayaran Termin 1 Belanja Modal Software Pembangunan Aplikasi Govirtual Kalbar',
                'jumlah'       => 150000000,
                'vendor'       => 'PT. Kreasi Digital Utama',
            ],
            [
                'sub_kode'     => '2.16.03.1.02.0037',
                'rek_kode'     => '5.1.02.02.015.00002',
                'kegiatan_id'  => $kegiatan2->id,
                'tanggal'      => '2026-05-18',
                'nomor_spj'    => 'SPJ/APTIKA/DATACENTER/005/2026',
                'uraian'       => 'Pembayaran Lisensi Virtualisasi Server & Sistem Keamanan Pusat Data Kalbar',
                'jumlah'       => 65000000,
                'vendor'       => 'PT. Solusi Jaringan Mandiri',
            ],
        ];

        foreach ($sampleSpj as $spj) {
            $subObj = SubActivity::where('kode', $spj['sub_kode'])->where('tahun_anggaran_id', $tahunId)->first();
            $rekObj = isset($accountMap[$spj['sub_kode']][$spj['rek_kode']]) ? $accountMap[$spj['sub_kode']][$spj['rek_kode']] : null;

            if ($subObj && $rekObj) {
                RealizationTransaction::create([
                    'tahun_anggaran_id'   => $tahunId,
                    'program_id'          => $program->id,
                    'kegiatan_id'         => $spj['kegiatan_id'],
                    'sub_kegiatan_id'     => $subObj->id,
                    'rekening_belanja_id' => $rekObj->id,
                    'tanggal'             => $spj['tanggal'],
                    'nomor_spj'           => $spj['nomor_spj'],
                    'uraian'              => $spj['uraian'],
                    'jumlah'              => $spj['jumlah'],
                    'penerima_atau_vendor'=> $spj['vendor'],
                    'dibuat_oleh'         => $adminId,
                ]);
            }
        }

        $this->command->info("Master Data Resmi DPA TA 2026 (7,57 Miliar) & SPJ Bersih Berhasil Diimpor!");
    }
}
