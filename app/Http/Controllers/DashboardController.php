<?php

namespace App\Http\Controllers;

use App\Models\Year;
use App\Models\SubActivity;
use App\Models\Program;
use App\Models\Account;
use App\Models\MonthlyTarget;
use App\Models\PhysicalRealization;
use App\Models\CashBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $semuaTahun = Year::orderByDesc('tahun')->get();
        
        $tahunId = $request->query('tahun_id');
        if ($tahunId) {
            $tahunAktif = Year::find($tahunId) ?? Year::where('is_aktif', true)->first();
        } else {
            $tahunAktif = Year::where('is_aktif', true)->first() ?? $semuaTahun->first();
        }
        $tahunId = $tahunAktif?->id;

        // === 1. TOTAL PAGU & REALISASI KEUANGAN ===
        $totalPagu = (float) DB::table('sub_kegiatan')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->sum('pagu');

        $totalRealisasi = (float) DB::table('transaksi_realisasi')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->sum('jumlah');

        $sisaAnggaran  = max(0, $totalPagu - $totalRealisasi);
        $persenSerapan = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        // === 2. SUB KEGIATAN & REALISASI FISIK ===
        $bulanSekarang = (int) date('n');
        $namaKolomBulan = [
            1 => 'januari', 2 => 'februari', 3 => 'maret', 4 => 'april',
            5 => 'mei', 6 => 'juni', 7 => 'juli', 8 => 'agustus',
            9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember'
        ];
        $kolomBulanIni = $namaKolomBulan[$bulanSekarang] ?? 'oktober';

        $subKegiatanList = SubActivity::with(['kegiatan.program', 'realisasiFisikNyata', 'rencanaFisik'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) use ($kolomBulanIni) {
                // Realisasi Keuangan Sub
                $realisasiSub = (float) DB::table('transaksi_realisasi')
                    ->where('sub_kegiatan_id', $sub->id)
                    ->sum('jumlah');
                $persenKeuangan = $sub->pagu > 0 ? round(($realisasiSub / $sub->pagu) * 100, 2) : 0;

                // Realisasi Fisik Berbobot (HANYA membaca jenis = REALISASI)
                $realisasiFisikList = $sub->realisasiFisikNyata;
                $adaRealisasiFisik = $realisasiFisikList->isNotEmpty();

                if ($adaRealisasiFisik) {
                    $totalBobot = $realisasiFisikList->sum('bobot_tahapan') ?: 100;
                    $capaianFisik = 0;
                    foreach ($realisasiFisikList as $pr) {
                        $nilaiBulan = (float) ($pr->$kolomBulanIni ?? 0);
                        $capaianFisik += ($nilaiBulan * ($pr->bobot_tahapan / $totalBobot));
                    }
                    $persenFisik = round($capaianFisik, 2);
                    $deviasi = round($persenFisik - $persenKeuangan, 2);
                } else {
                    $persenFisik = null;
                    $deviasi = null;
                }

                // Rencana Fisik (sebagai pembanding target)
                $rencanaFisikList = $sub->rencanaFisik;
                $rencanaBulanIni = 0;
                if ($rencanaFisikList->isNotEmpty()) {
                    $totalBobotRencana = $rencanaFisikList->sum('bobot_tahapan') ?: 100;
                    foreach ($rencanaFisikList as $rf) {
                        $nilaiRencana = (float) ($rf->$kolomBulanIni ?? 0);
                        $rencanaBulanIni += ($nilaiRencana * ($rf->bobot_tahapan / $totalBobotRencana));
                    }
                }

                $sub->realisasi_keuangan   = $realisasiSub;
                $sub->sisa_pagu            = max(0, $sub->pagu - $realisasiSub);
                $sub->persen_keuangan      = $persenKeuangan;
                $sub->persen_fisik         = $persenFisik;
                $sub->persen_rencana_fisik = round($rencanaBulanIni, 2);
                $sub->deviasi              = $deviasi;
                $sub->ada_realisasi_fisik  = $adaRealisasiFisik;
                return $sub;
            });

        // Hitung Rata-Rata Fisik Tertimbang Pagu (Weighted Average) dari data REALISASI nyata saja
        $subDenganRealisasi = $subKegiatanList->filter(fn($s) => $s->ada_realisasi_fisik && $s->persen_fisik !== null);
        $totalPaguDenganRealisasi = $subDenganRealisasi->sum('pagu');
        
        if ($totalPaguDenganRealisasi > 0) {
            $sumPaguXFisik = $subDenganRealisasi->sum(fn($s) => $s->pagu * ($s->persen_fisik / 100));
            $avgRealisasiFisik = round(($sumPaguXFisik / $totalPaguDenganRealisasi) * 100, 2);
            $deviasiTotal = round($avgRealisasiFisik - $persenSerapan, 2);
            $adaRealisasiFisikGlobal = true;
        } else {
            $avgRealisasiFisik = null;
            $deviasiTotal = null;
            $adaRealisasiFisikGlobal = false;
        }

        // === 3. DATA KURVA S LENGKAP ===
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Target Serapan Rencana Keuangan Kumulatif (%)
        $targetBulananMap = MonthlyTarget::where('tahun_anggaran_id', $tahunId)
            ->pluck('target_persentase', 'bulan')
            ->toArray();

        $dataRencana = [];
        $kumulatifRencana = 0;
        for ($i = 1; $i <= 12; $i++) {
            $kumulatifRencana += (float) ($targetBulananMap[$i] ?? 0);
            $dataRencana[] = round($kumulatifRencana, 2);
        }

        // Target Rencana Fisik Kumulatif (%) (Membaca data RENCANA dari realisasi_fisik)
        $dataTargetFisik = [];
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
                $dataTargetFisik[] = round(($sumRencanaXpagu / $totalPaguSub) * 100, 2);
            } else {
                // Fallback proporsional jika belum ada rencana
                $stepFisik = 100 / 12;
                $dataTargetFisik[] = min(100, round($i * $stepFisik, 1));
            }
        }

        // Realisasi Keuangan Kumulatif (%) & Nominal Rupiah
        $dataRealisasiKeuangan = [];
        $dataNominalKeuangan = [];
        $kumulatifKeuangan = 0;
        $kumulatifNominal = 0;
        for ($i = 1; $i <= 12; $i++) {
            if ($i <= $bulanSekarang) {
                $spkBulan = (float) DB::table('transaksi_realisasi')
                    ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
                    ->whereMonth('tanggal', $i)
                    ->sum('jumlah');

                $kumulatifNominal += $spkBulan;
                $kumulatifKeuangan += $totalPagu > 0 ? round(($spkBulan / $totalPagu) * 100, 2) : 0;
                $dataRealisasiKeuangan[] = round($kumulatifKeuangan, 2);
                $dataNominalKeuangan[] = $kumulatifNominal;
            } else {
                $dataRealisasiKeuangan[] = null;
                $dataNominalKeuangan[] = null;
            }
        }

        // Realisasi Fisik Nyata Kumulatif (%) (HANYA membaca jenis = REALISASI)
        $dataRealisasiFisik = [];
        for ($i = 1; $i <= 12; $i++) {
            if ($i <= $bulanSekarang) {
                $kolom = $namaKolomBulan[$i];
                $sumFisikNyataXPagu = 0;
                $paguFisikNyata = 0;

                foreach ($subKegiatanList as $sub) {
                    $realisasiList = $sub->realisasiFisikNyata;
                    if ($realisasiList->isNotEmpty()) {
                        $totalBobot = $realisasiList->sum('bobot_tahapan') ?: 100;
                        $capaian = 0;
                        foreach ($realisasiList as $pr) {
                            $val = (float) ($pr->$kolom ?? 0);
                            $capaian += ($val * ($pr->bobot_tahapan / $totalBobot));
                        }
                        $sumFisikNyataXPagu += ($sub->pagu * ($capaian / 100));
                        $paguFisikNyata += $sub->pagu;
                    }
                }

                if ($paguFisikNyata > 0) {
                    $dataRealisasiFisik[] = round(($sumFisikNyataXPagu / $paguFisikNyata) * 100, 2);
                } else {
                    $dataRealisasiFisik[] = null; // Menandakan belum ada inputan PPTK
                }
            } else {
                $dataRealisasiFisik[] = null;
            }
        }

        // === 4. STATISTIK ANGGARAN KAS PER TRIWULAN (T-01 FIX) ===
        $anggaranKas = CashBudget::where('tahun_anggaran_id', $tahunId)->get();
        $tw1 = $anggaranKas->sum(fn($k) => (float)$k->januari + (float)$k->februari + (float)$k->maret);
        $tw2 = $anggaranKas->sum(fn($k) => (float)$k->april + (float)$k->mei + (float)$k->juni);
        $tw3 = $anggaranKas->sum(fn($k) => (float)$k->juli + (float)$k->agustus + (float)$k->september);
        $tw4 = $anggaranKas->sum(fn($k) => (float)$k->oktober + (float)$k->november + (float)$k->desember);

        $dataTriwulan = [
            'tw1' => $tw1 ?: ($totalPagu * 0.20),
            'tw2' => $tw2 ?: ($totalPagu * 0.35),
            'tw3' => $tw3 ?: ($totalPagu * 0.30),
            'tw4' => $tw4 ?: ($totalPagu * 0.15),
        ];

        // === 5. REKAPITULASI JENIS BELANJA ===
        $rekapJenisBelanja = Account::where('tahun_anggaran_id', $tahunId)
            ->get()
            ->groupBy(fn($item) => $item->jenis_belanja ?: 'Belanja Barang dan Jasa')
            ->map(function ($group, $jenis) {
                $paguJenis = $group->sum('pagu');
                $realisasiJenis = DB::table('transaksi_realisasi')
                    ->whereIn('rekening_belanja_id', $group->pluck('id'))
                    ->sum('jumlah');
                $persen = $paguJenis > 0 ? round(($realisasiJenis / $paguJenis) * 100, 2) : 0;
                return [
                    'jenis'     => $jenis,
                    'pagu'      => $paguJenis,
                    'realisasi' => $realisasiJenis,
                    'persen'    => $persen,
                ];
            })
            ->values();

        if ($rekapJenisBelanja->isEmpty() && $totalPagu > 0) {
            $rekapJenisBelanja = collect([
                [
                    'jenis'     => 'Belanja Barang dan Jasa',
                    'pagu'      => $totalPagu * 0.85,
                    'realisasi' => $totalRealisasi * 0.90,
                    'persen'    => $totalPagu > 0 ? round((($totalRealisasi * 0.90) / ($totalPagu * 0.85)) * 100, 1) : 0,
                ],
                [
                    'jenis'     => 'Belanja Modal',
                    'pagu'      => $totalPagu * 0.15,
                    'realisasi' => $totalRealisasi * 0.10,
                    'persen'    => $totalPagu > 0 ? round((($totalRealisasi * 0.10) / ($totalPagu * 0.15)) * 100, 1) : 0,
                ],
            ]);
        }

        // === 6. PERINGATAN DINI / EARLY WARNING ===
        $peringatanDini = $subKegiatanList->filter(function ($sub) {
            $earlyWarningAmber = ($sub->ada_realisasi_fisik && $sub->persen_fisik > 50 && $sub->persen_keuangan < 10);
            $deviasiMinus = ($sub->deviasi !== null && $sub->deviasi < -5);
            $adaKendala = !empty($sub->keterangan);
            return $earlyWarningAmber || $deviasiMinus || $adaKendala;
        })->values();

        // === 7. TRANSAKSI SPJ TERBARU ===
        $transaksiTerakhir = DB::table('transaksi_realisasi')
            ->join('sub_kegiatan', 'transaksi_realisasi.sub_kegiatan_id', '=', 'sub_kegiatan.id')
            ->select('transaksi_realisasi.*', 'sub_kegiatan.kode as sub_kode', 'sub_kegiatan.nama as sub_nama')
            ->when($tahunId, fn($q) => $q->where('transaksi_realisasi.tahun_anggaran_id', $tahunId))
            ->orderByDesc('transaksi_realisasi.tanggal')
            ->orderByDesc('transaksi_realisasi.id')
            ->limit(6)
            ->get();

        $jumlahProgram = Program::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->count();
        $jumlahSubKegiatan = $subKegiatanList->count();

        return view('dasbor.index', compact(
            'semuaTahun',
            'tahunAktif',
            'totalPagu',
            'totalRealisasi',
            'sisaAnggaran',
            'persenSerapan',
            'avgRealisasiFisik',
            'adaRealisasiFisikGlobal',
            'deviasiTotal',
            'subKegiatanList',
            'rekapJenisBelanja',
            'peringatanDini',
            'transaksiTerakhir',
            'namaBulan',
            'dataRencana',
            'dataTargetFisik',
            'dataRealisasiKeuangan',
            'dataNominalKeuangan',
            'dataRealisasiFisik',
            'dataTriwulan',
            'jumlahProgram',
            'jumlahSubKegiatan'
        ))->with('labelBulan', $namaBulan);
    }
}
