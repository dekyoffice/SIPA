<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\MonthlyTarget;
use App\Models\Year;
use App\Models\CashBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Laporan Kurva S (Rencana vs Realisasi Keuangan vs Realisasi Fisik)
     */
    public function kurvaS()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $totalPagu = DB::table('sub_kegiatan')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->sum('pagu') ?? 0;

        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $namaBulanLengkap = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $namaKolomBulan = [1 => 'januari', 2 => 'februari', 3 => 'maret', 4 => 'april', 5 => 'mei', 6 => 'juni', 7 => 'juli', 8 => 'agustus', 9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember'];

        // 
        // . Target Rencana Keuangan Kumulatif (%) dari Anggaran Kas (RAK)
        $allCashBudget = DB::table('anggaran_kas')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        $dataRencanaKeuangan = [];
        $kumulatifKas = 0;
        for ($i = 1; $i <= 12; $i++) {
            $kolom = $namaKolomBulan[$i];
            $kasBulanIni = $allCashBudget->sum($kolom);
            $kumulatifKas += $kasBulanIni;
            $persenKas = $totalPagu > 0 ? round(($kumulatifKas / $totalPagu) * 100, 2) : 0;
            $dataRencanaKeuangan[] = $persenKas;
        }

        // 2. Target Rencana Fisik Kumulatif (%) dari data RENCANA realisasi_fisik (Tertimbang Pagu Sub Kegiatan)
        $subKegiatanList = SubActivity::with('rencanaFisik')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        $dataRencanaFisik = [];
        for ($i = 1; $i <= 12; $i++) {
            $kolom = $namaKolomBulan[$i];
            $sumRencanaXpagu = 0;
            $totalPaguSub = 0;
            foreach ($subKegiatanList as $sub) {
                $rencanaList = $sub->rencanaFisik;
                if ($rencanaList->isNotEmpty()) {
                    $totalBobot = $rencanaList->sum('bobot_tahapan') ?: 100;
                    $capaian = 0;
                    foreach ($rencanaList as $rf) {
                        $val = (float) ($rf->$kolom ?? 0);
                        $capaian += ($val * ($rf->bobot_tahapan / $totalBobot));
                    }
                    $sumRencanaXpagu += ($sub->pagu * ($capaian / 100));
                    $totalPaguSub += $sub->pagu;
                }
            }
            if ($totalPaguSub > 0) {
                $dataRencanaFisik[] = round(($sumRencanaXpagu / $totalPaguSub) * 100, 2);
            } else {
                $stepFisik = 100 / 12;
                $dataRencanaFisik[] = min(100, round($i * $stepFisik, 1));
            }
        }

        // 3. Data Realisasi Fisik Nyata Bulanan (HANYA jenis = REALISASI)
        $allPhysicalReal = DB::table('realisasi_fisik')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->where('jenis', 'REALISASI')
            ->get();

        $bulanSekarang = (int) date('n');
        $dataRealisasiKeuangan = [];
        $dataRealisasiFisik = [];
        $tabelKumulatif = [];
        $kumulatifRealisasi = 0;

        for ($i = 1; $i <= 12; $i++) {
            $realisasiBulan = DB::table('transaksi_realisasi')
                ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
                ->whereMonth('tanggal', $i)
                ->sum('jumlah');

            $persenBulan = $totalPagu > 0 ? round(($realisasiBulan / $totalPagu) * 100, 2) : 0;

            // Rata-rata fisik nyata pada bulan $i jika ada input
            $kolom = $namaKolomBulan[$i];
            $hasRealInput = $allPhysicalReal->isNotEmpty();
            $avgFisikBulan = $hasRealInput ? round($allPhysicalReal->avg($kolom), 2) : null;

            if ($i <= $bulanSekarang) {
                $kumulatifRealisasi += $persenBulan;
                $dataRealisasiKeuangan[] = round($kumulatifRealisasi, 2);
                $dataRealisasiFisik[] = $avgFisikBulan;
            } else {
                $dataRealisasiKeuangan[] = null;
                $dataRealisasiFisik[] = null;
            }

            $deviasiKeuangan = ($i <= $bulanSekarang) ? round($kumulatifRealisasi - $dataRencanaKeuangan[$i - 1], 2) : 0;
            $deviasiFisik = ($i <= $bulanSekarang && $avgFisikBulan !== null) ? round($avgFisikBulan - $dataRencanaFisik[$i - 1], 2) : null;

            $tabelKumulatif[] = [
                'bulan_angka' => $i,
                'nama_bulan' => $namaBulanLengkap[$i],
                'target_rencana_keuangan' => $dataRencanaKeuangan[$i - 1],
                'realisasi_nominal' => $realisasiBulan,
                'realisasi_kum_keuangan' => ($i <= $bulanSekarang) ? round($kumulatifRealisasi, 2) : '-',
                'deviasi_keuangan' => ($i <= $bulanSekarang) ? $deviasiKeuangan : '-',
                'target_rencana_fisik' => $dataRencanaFisik[$i - 1],
                'realisasi_fisik' => ($i <= $bulanSekarang) ? $avgFisikBulan : '-',
                'deviasi_fisik' => ($i <= $bulanSekarang) ? $deviasiFisik : '-',
            ];
        }

        $totalRealisasiNominal = DB::table('transaksi_realisasi')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->sum('jumlah');
        $persenKeuanganSaatIni = $totalPagu > 0 ? round(($totalRealisasiNominal / $totalPagu) * 100, 2) : 0;
        $persenFisikSaatIni = $allPhysicalReal->isNotEmpty() ? round($allPhysicalReal->avg($namaKolomBulan[$bulanSekarang] ?? 'oktober'), 2) : null;

        return view('laporan.kurva_s', compact(
            'namaBulan',
            'dataRencanaKeuangan',
            'dataRealisasiKeuangan',
            'dataRencanaFisik',
            'dataRealisasiFisik',
            'tabelKumulatif',
            'totalPagu',
            'totalRealisasiNominal',
            'persenKeuanganSaatIni',
            'persenFisikSaatIni',
            'tahunAktif'
        ));
    }

    /**
     * Laporan Rekapitulasi Realisasi Keuangan & Fisik
     */
    public function realisasi(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $programList = Program::with(['kegiatan.subKegiatan.rekeningBelanja'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        $totalPagu = 0;
        $totalRealisasi = 0;

        foreach ($programList as $p) {
            $p->realisasi = DB::table('transaksi_realisasi')->where('program_id', $p->id)->sum('jumlah');
            $p->sisa = $p->pagu - $p->realisasi;
            $p->persen = $p->pagu > 0 ? round(($p->realisasi / $p->pagu) * 100, 2) : 0;

            $totalPagu += $p->pagu;
            $totalRealisasi += $p->realisasi;

            foreach ($p->kegiatan as $k) {
                $k->realisasi = DB::table('transaksi_realisasi')->where('kegiatan_id', $k->id)->sum('jumlah');
                $k->sisa = $k->pagu - $k->realisasi;
                $k->persen = $k->pagu > 0 ? round(($k->realisasi / $k->pagu) * 100, 2) : 0;

                foreach ($k->subKegiatan as $s) {
                    $s->realisasi = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $s->id)->sum('jumlah');
                    $s->sisa = $s->pagu - $s->realisasi;
                    $s->persen = $s->pagu > 0 ? round(($s->realisasi / $s->pagu) * 100, 2) : 0;

                    foreach ($s->rekeningBelanja as $r) {
                        $r->realisasi = DB::table('transaksi_realisasi')->where('rekening_belanja_id', $r->id)->sum('jumlah');
                        $r->sisa = $r->pagu - $r->realisasi;
                        $r->persen = $r->pagu > 0 ? round(($r->realisasi / $r->pagu) * 100, 2) : 0;
                    }
                }
            }
        }

        $totalSisa = $totalPagu - $totalRealisasi;
        $totalPersen = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        return view('laporan.realisasi', compact(
            'programList',
            'totalPagu',
            'totalRealisasi',
            'totalSisa',
            'totalPersen',
            'tahunAktif'
        ));
    }

    /**
     * Laporan Anggaran Kas & Penarikan Dana Triwulan
     */
    public function anggaran()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $daftarKas = CashBudget::with('subKegiatan.kegiatan.program')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($k) {
                $tw1 = (float) ($k->januari + $k->februari + $k->maret);
                $tw2 = (float) ($k->april + $k->mei + $k->juni);
                $tw3 = (float) ($k->juli + $k->agustus + $k->september);
                $tw4 = (float) ($k->oktober + $k->november + $k->desember);

                $k->tw1 = $tw1;
                $k->tw2 = $tw2;
                $k->tw3 = $tw3;
                $k->tw4 = $tw4;
                $k->total_tahunan = $tw1 + $tw2 + $tw3 + $tw4;
                $k->pagu_sub = $k->subKegiatan?->pagu ?? 0;
                $k->is_balance = abs($k->pagu_sub - $k->total_tahunan) < 0.01;
                return $k;
            });

        $totalPaguSub = $daftarKas->sum('pagu_sub');
        $totalTw1 = $daftarKas->sum('tw1');
        $totalTw2 = $daftarKas->sum('tw2');
        $totalTw3 = $daftarKas->sum('tw3');
        $totalTw4 = $daftarKas->sum('tw4');
        $totalAll = $daftarKas->sum('total_tahunan');

        return view('laporan.anggaran', compact(
            'daftarKas',
            'totalPaguSub',
            'totalTw1',
            'totalTw2',
            'totalTw3',
            'totalTw4',
            'totalAll',
            'tahunAktif'
        ));
    }

    /**
     * Laporan Sub Kegiatan & Kinerja
     */
    public function subKegiatan()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;
        $bulanSekarang = (int) date('n');
        $namaKolomBulan = [1 => 'januari', 2 => 'februari', 3 => 'maret', 4 => 'april', 5 => 'mei', 6 => 'juni', 7 => 'juli', 8 => 'agustus', 9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember'];
        $kolom = $namaKolomBulan[$bulanSekarang] ?? 'juni';

        $subKegiatan = SubActivity::with(['kegiatan.program', 'rekeningBelanja', 'performanceIndicators', 'realisasiFisikNyata'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($s) use ($kolom) {
                $realisasi = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $s->id)->sum('jumlah');
                $s->total_realisasi = $realisasi;
                $s->sisa_pagu = $s->pagu - $realisasi;
                $s->persen_serapan = $s->pagu > 0 ? round(($realisasi / $s->pagu) * 100, 2) : 0;

                // Capaian fisik nyata (jenis = REALISASI)
                $realisasiList = $s->realisasiFisikNyata;
                if ($realisasiList->isNotEmpty()) {
                    $totalBobot = $realisasiList->sum('bobot_tahapan') ?: 100;
                    $weightedCapaian = 0;
                    foreach ($realisasiList as $pr) {
                        $capaianBulan = (float) ($pr->$kolom ?? 0);
                        $weightedCapaian += ($capaianBulan * ($pr->bobot_tahapan / $totalBobot));
                    }
                    $s->capaian_fisik = round($weightedCapaian, 2);
                    $s->deviasi = round($s->capaian_fisik - $s->persen_serapan, 2);
                } else {
                    $s->capaian_fisik = null;
                    $s->deviasi = null;
                }

                return $s;
            });

        $totalPagu = $subKegiatan->sum('pagu');
        $totalRealisasi = $subKegiatan->sum('total_realisasi');
        $totalSisa = $subKegiatan->sum('sisa_pagu');

        $subDenganFisik = $subKegiatan->filter(fn($s) => $s->capaian_fisik !== null);
        $totalPaguFisik = $subDenganFisik->sum('pagu');
        $avgFisik = $totalPaguFisik > 0
            ? round(($subDenganFisik->sum(fn($s) => $s->pagu * ($s->capaian_fisik / 100)) / $totalPaguFisik) * 100, 2)
            : null;

        return view('laporan.sub_kegiatan', compact('subKegiatan', 'totalPagu', 'totalRealisasi', 'totalSisa', 'avgFisik', 'tahunAktif'));
    }

    /**
     * Perbandingan Antar Tahun
     */
    public function perbandinganTahun()
    {
        $daftarTahun = Year::withCount(['program', 'kegiatan', 'subKegiatan'])
            ->orderBy('tahun')
            ->get()
            ->map(function ($th) {
                $th->total_pagu = DB::table('sub_kegiatan')->where('tahun_anggaran_id', $th->id)->sum('pagu');
                $th->total_realisasi = DB::table('transaksi_realisasi')->where('tahun_anggaran_id', $th->id)->sum('jumlah');
                $th->persen_serapan = $th->total_pagu > 0 ? round(($th->total_realisasi / $th->total_pagu) * 100, 2) : 0;
                return $th;
            });

        $tahunAktif = Year::where('is_aktif', true)->first();

        return view('laporan.perbandingan_tahun', compact('daftarTahun', 'tahunAktif'));
    }

    /**
     * Monitoring Rekening Belanja
     */
    public function monitoringRekening(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $daftarRekening = Account::with(['subKegiatan.kegiatan.program'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($r) {
                $realisasi = DB::table('transaksi_realisasi')->where('rekening_belanja_id', $r->id)->sum('jumlah');
                $r->total_realisasi = $realisasi;
                $r->sisa_pagu = $r->pagu - $realisasi;
                $r->persen = $r->pagu > 0 ? round(($realisasi / $r->pagu) * 100, 2) : 0;

                if ($r->persen > 100) {
                    $r->status_serapan = 'Kritis / Over';
                    $r->badge_class = 'danger';
                } elseif ($r->persen >= 75) {
                    $r->status_serapan = 'Tinggi';
                    $r->badge_class = 'success';
                } elseif ($r->persen >= 40) {
                    $r->status_serapan = 'Sedang';
                    $r->badge_class = 'primary';
                } else {
                    $r->status_serapan = 'Rendah';
                    $r->badge_class = 'warning';
                }
                $r->status_kinerja = $r->status_serapan;
                $r->status_kesehatan = ($r->status_serapan === 'Tinggi') ? 'Optimal' : $r->status_serapan;

                return $r;
            });

        $totalPaguRek = $daftarRekening->sum('pagu');
        $totalRealisasiRek = $daftarRekening->sum('total_realisasi');
        $totalSisaRek = $daftarRekening->sum('sisa_pagu');
        $countTinggi = $daftarRekening->where('status_serapan', 'Tinggi')->count();
        $countOptimal = $countTinggi;
        $countSedang = $daftarRekening->where('status_serapan', 'Sedang')->count();
        $countRendah = $daftarRekening->where('status_serapan', 'Rendah')->count();
        $daftarSubKegiatan = $daftarRekening->pluck('subKegiatan')->filter()->unique('id')->sortBy('kode');

        return view('laporan.monitoring_rekening', compact(
            'daftarRekening',
            'totalPaguRek',
            'totalRealisasiRek',
            'totalSisaRek',
            'countTinggi',
            'countOptimal',
            'countSedang',
            'countRendah',
            'tahunAktif',
            'daftarSubKegiatan'
        ));
    }

    /**
     * Export Laporan Realisasi DPA ke Excel / CSV
     */
    public function exportRealisasiExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Realisasi_DPA_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['tingkat', 'kode', 'uraian_program_kegiatan_rekening', 'pagu_dpa', 'realisasi_spj', 'sisa_anggaran', 'persen_serapan']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $tahunId = $tahunAktif?->id;

            $programs = Program::with(['activities.subActivities.accounts'])
                ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
                ->get();

            foreach ($programs as $p) {
                $pReal = DB::table('transaksi_realisasi')->where('program_id', $p->id)->sum('jumlah');
                $pSisa = $p->pagu - $pReal;
                $pPct = $p->pagu > 0 ? round(($pReal / $p->pagu) * 100, 2) : 0;
                fputcsv($handle, ['PROGRAM', $p->kode, $p->nama, $p->pagu, $pReal, $pSisa, $pPct . '%']);

                foreach ($p->activities as $k) {
                    $kReal = DB::table('transaksi_realisasi')->where('kegiatan_id', $k->id)->sum('jumlah');
                    $kSisa = $k->pagu - $kReal;
                    $kPct = $k->pagu > 0 ? round(($kReal / $k->pagu) * 100, 2) : 0;
                    fputcsv($handle, ['  KEGIATAN', $k->kode, $k->nama, $k->pagu, $kReal, $kSisa, $kPct . '%']);

                    foreach ($k->subActivities as $s) {
                        $sReal = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $s->id)->sum('jumlah');
                        $sSisa = $s->pagu - $sReal;
                        $sPct = $s->pagu > 0 ? round(($sReal / $s->pagu) * 100, 2) : 0;
                        fputcsv($handle, ['    SUB KEGIATAN', $s->kode, $s->nama, $s->pagu, $sReal, $sSisa, $sPct . '%']);

                        foreach ($s->accounts as $r) {
                            $rReal = DB::table('transaksi_realisasi')->where('rekening_belanja_id', $r->id)->sum('jumlah');
                            $rSisa = $r->pagu - $rReal;
                            $rPct = $r->pagu > 0 ? round(($rReal / $r->pagu) * 100, 2) : 0;
                            fputcsv($handle, ['      REKENING', $r->kode, $r->nama, $r->pagu, $rReal, $rSisa, $rPct . '%']);
                        }
                    }
                }
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Laporan Anggaran Kas Triwulan ke Excel / CSV
     */
    public function exportAnggaranExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Anggaran_Kas_Triwulan_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'nama_sub_kegiatan', 'pagu_dpa', 'triwulan_1', 'triwulan_2', 'triwulan_3', 'triwulan_4', 'total_alokasi_kas', 'status_balance']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $subKegiatan = SubActivity::with(['cashBudget', 'kegiatan'])
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->get();

            foreach ($subKegiatan as $s) {
                $kas = $s->cashBudget ?? $s->cashBudgets?->first();
                $tw1 = $kas ? (float) ($kas->januari + $kas->februari + $kas->maret) : 0.0;
                $tw2 = $kas ? (float) ($kas->april + $kas->mei + $kas->juni) : 0.0;
                $tw3 = $kas ? (float) ($kas->juli + $kas->agustus + $kas->september) : 0.0;
                $tw4 = $kas ? (float) ($kas->oktober + $kas->november + $kas->desember) : 0.0;
                $total = $tw1 + $tw2 + $tw3 + $tw4;

                fputcsv($handle, [
                    $s->kode,
                    $s->nama,
                    $s->pagu,
                    $tw1,
                    $tw2,
                    $tw3,
                    $tw4,
                    $total,
                    (abs((float) $s->pagu - $total) < 0.01) ? 'BALANCE' : 'SELISIH',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Laporan Sub Kegiatan & Kinerja ke Excel / CSV
     */
    public function exportSubKegiatanExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Kinerja_Sub_Kegiatan_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'nama_sub_kegiatan', 'target_output', 'pagu_anggaran', 'realisasi_keuangan', 'sisa_pagu', 'persen_keuangan', 'progres_fisik', 'deviasi']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $subKegiatan = SubActivity::with(['realisasiFisik', 'kegiatan'])
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->get();

            foreach ($subKegiatan as $s) {
                $realisasi = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $s->id)->sum('jumlah');
                $sisa = $s->pagu - $realisasi;
                $pctKeu = $s->pagu > 0 ? round(($realisasi / $s->pagu) * 100, 2) : 0;
                $fisik = $s->realisasiFisik->first();
                $pctFisik = $fisik ? (float) ($fisik->desember ?: ($fisik->november ?: ($fisik->oktober ?: ($fisik->september ?: ($fisik->agustus ?: ($fisik->juli ?: ($fisik->juni ?: ($fisik->mei ?: ($fisik->april ?: ($fisik->maret ?: ($fisik->februari ?: $fisik->januari))))))))))) : 0;
                $dev = round($pctFisik - $pctKeu, 2);

                fputcsv($handle, [
                    $s->kode,
                    $s->nama,
                    $s->target ?? '',
                    $s->pagu,
                    $realisasi,
                    $sisa,
                    $pctKeu . '%',
                    $pctFisik . '%',
                    ($dev >= 0 ? '+' : '') . $dev . '%',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Monitoring Rekening Belanja ke Excel / CSV
     */
    public function exportMonitoringRekeningExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Monitoring_Rekening_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'nama_sub_kegiatan', 'kode_rekening', 'nama_rekening', 'pagu_anggaran', 'realisasi_keuangan', 'sisa_pagu', 'persen_serapan', 'status_serapan']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $accounts = Account::with('subKegiatan')
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->orderBy('kode', 'asc')
                ->get();

            foreach ($accounts as $r) {
                $realisasi = DB::table('transaksi_realisasi')->where('rekening_belanja_id', $r->id)->sum('jumlah');
                $sisa = $r->pagu - $realisasi;
                $pct = $r->pagu > 0 ? round(($realisasi / $r->pagu) * 100, 2) : 0;
                $status = ($pct >= 75) ? 'Tinggi' : (($pct >= 40) ? 'Sedang' : 'Rendah');

                fputcsv($handle, [
                    $r->subKegiatan?->kode ?? '',
                    $r->subKegiatan?->nama ?? '',
                    $r->kode,
                    $r->nama,
                    $r->pagu,
                    $realisasi,
                    $sisa,
                    $pct . '%',
                    $status,
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Perbandingan Antar Tahun ke Excel / CSV
     */
    public function exportPerbandinganTahunExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Perbandingan_Antar_Tahun_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['tahun', 'keterangan', 'program_count', 'kegiatan_count', 'sub_kegiatan_count', 'total_pagu', 'total_realisasi', 'persen_serapan', 'status']);

            $daftarTahun = Year::withCount(['program', 'kegiatan', 'subKegiatan'])
                ->orderBy('tahun')
                ->get()
                ->map(function ($th) {
                    $th->total_pagu = DB::table('sub_kegiatan')->where('tahun_anggaran_id', $th->id)->sum('pagu');
                    $th->total_realisasi = DB::table('transaksi_realisasi')->where('tahun_anggaran_id', $th->id)->sum('jumlah');
                    $th->persen_serapan = $th->total_pagu > 0 ? round(($th->total_realisasi / $th->total_pagu) * 100, 2) : 0;
                    return $th;
                });

            foreach ($daftarTahun as $th) {
                fputcsv($handle, [
                    $th->tahun,
                    $th->nama,
                    $th->program_count,
                    $th->kegiatan_count,
                    $th->sub_kegiatan_count,
                    $th->total_pagu,
                    $th->total_realisasi,
                    $th->persen_serapan . '%',
                    $th->is_aktif ? 'Aktif' : 'Nonaktif',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}
