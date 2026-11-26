<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\Department;
use App\Models\Year;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DrillDownController extends Controller
{
    /**
     * Halaman utama Drill Down — penelusuran anggaran bertingkat
     */
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId    = $tahunAktif?->id;

        // Ambil semua transaksi sekaligus dalam 1 query untuk eliminasi N+1 query problem
        $allTransaksi = DB::table('transaksi_realisasi')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->orderByDesc('tanggal')
            ->get();

        $transaksiByProg = $allTransaksi->groupBy('program_id');
        $transaksiByKeg  = $allTransaksi->groupBy('kegiatan_id');
        $transaksiBySub  = $allTransaksi->groupBy('sub_kegiatan_id');
        $transaksiByRek  = $allTransaksi->groupBy('rekening_belanja_id');

        // Ambil semua Program beserta hierarki lengkapnya
        $daftarProgram = Program::with([
                'kegiatan.subKegiatan.rekeningBelanja',
            ])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($prog) use ($transaksiByProg, $transaksiByKeg, $transaksiBySub, $transaksiByRek) {
                $realisasiProg = (float) $transaksiByProg->get($prog->id, collect())->sum('jumlah');

                $prog->realisasi = $realisasiProg;
                $prog->sisa      = $prog->pagu - $realisasiProg;
                $prog->persen    = $prog->pagu > 0
                    ? round(($realisasiProg / $prog->pagu) * 100, 1) : 0;

                foreach ($prog->kegiatan as $keg) {
                    $realisasiKeg = (float) $transaksiByKeg->get($keg->id, collect())->sum('jumlah');
                    $keg->realisasi = $realisasiKeg;
                    $keg->sisa      = $keg->pagu - $realisasiKeg;
                    $keg->persen    = $keg->pagu > 0
                        ? round(($realisasiKeg / $keg->pagu) * 100, 1) : 0;

                    foreach ($keg->subKegiatan as $sub) {
                        $realisasiSub = (float) $transaksiBySub->get($sub->id, collect())->sum('jumlah');
                        $sub->realisasi     = $realisasiSub;
                        $sub->sisa          = $sub->pagu - $realisasiSub;
                        $sub->persen        = $sub->pagu > 0
                            ? round(($realisasiSub / $sub->pagu) * 100, 1) : 0;
                        $sub->jumlah_rekening = $sub->rekeningBelanja->count();

                        foreach ($sub->rekeningBelanja as $rek) {
                            $transaksiRek = $transaksiByRek->get($rek->id, collect());
                            $realisasiRek = (float) $transaksiRek->sum('jumlah');

                            $rek->realisasi     = $realisasiRek;
                            $rek->sisa          = $rek->pagu - $realisasiRek;
                            $rek->persen        = $rek->pagu > 0
                                ? round(($realisasiRek / $rek->pagu) * 100, 1) : 0;
                            $rek->jumlah_spj    = $transaksiRek->count();
                            $rek->transaksi     = $transaksiRek;
                        }
                    }
                }
                return $prog;
            });

        // Ringkasan keseluruhan
        $totalPagu      = $daftarProgram->sum('pagu');
        $totalRealisasi = $daftarProgram->sum('realisasi');
        $totalSisa      = $totalPagu - $totalRealisasi;
        $totalPersen    = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 1) : 0;

        $dinas = Department::first();

        return view('drill_down.index', compact(
            'daftarProgram', 'totalPagu', 'totalRealisasi',
            'totalSisa', 'totalPersen', 'tahunAktif', 'dinas'
        ));
    }

    /**
     * AJAX: Ambil detail transaksi SPJ per rekening belanja
     */
    public function detailRekening(Request $request, $rekeningId)
    {
        $rekening = Account::findOrFail($rekeningId);

        $transaksi = DB::table('transaksi_realisasi')
            ->where('rekening_belanja_id', $rekeningId)
            ->orderByDesc('tanggal')
            ->get();

        $totalRealisasi = $transaksi->sum('jumlah');

        return response()->json([
            'rekening'       => $rekening,
            'transaksi'      => $transaksi,
            'total_realisasi' => $totalRealisasi,
            'persen'         => $rekening->pagu > 0
                ? round(($totalRealisasi / $rekening->pagu) * 100, 1) : 0,
        ]);
    }
}
