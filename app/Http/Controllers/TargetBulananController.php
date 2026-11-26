<?php

namespace App\Http\Controllers;

use App\Models\MonthlyTarget;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class TargetBulananController extends Controller
{
    public function index()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $targetBulanan = MonthlyTarget::where('tahun_anggaran_id', $tahunId)
            ->orderBy('bulan')
            ->get();

        // Pastikan 12 bulan tersedia
        if ($targetBulanan->count() < 12) {
            $namaBln = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
            $defaultPersen = [1=>5, 2=>5, 3=>10, 4=>10, 5=>10, 6=>15, 7=>10, 8=>10, 9=>10, 10=>5, 11=>5, 12=>5];
            foreach ($namaBln as $bln => $nm) {
                MonthlyTarget::firstOrCreate(
                    ['tahun_anggaran_id' => $tahunId ?? 1, 'bulan' => $bln],
                    ['nama_bulan' => $nm, 'target_persentase' => $defaultPersen[$bln]]
                );
            }
            $targetBulanan = MonthlyTarget::where('tahun_anggaran_id', $tahunId)->orderBy('bulan')->get();
        }

        $totalTarget = $targetBulanan->sum('target_persentase');

        return view('target_bulanan.index', compact('targetBulanan', 'totalTarget', 'tahunAktif'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'target'   => 'required|array|size:12',
            'target.*' => 'required|numeric|min:0|max:100',
        ]);

        $sumTotal = 0;
        foreach ($request->target as $persen) {
            $sumTotal += (float) $persen;
        }

        // Validasi T-07: Total 12 bulan harus tepat 100% (toleransi floating point 0.01%)
        if (abs($sumTotal - 100.0) > 0.01) {
            return back()->withInput()->withErrors([
                'target' => "Validasi Gagal (T-07): Total target penyerapan 12 bulan harus tepat 100.00% (saat ini total alokasi: " . number_format($sumTotal, 2) . "%). Selisih: " . number_format(100.0 - $sumTotal, 2) . "%."
            ]);
        }

        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        foreach ($request->target as $bulan => $persen) {
            $val = (float) $persen;
            MonthlyTarget::updateOrCreate(
                ['tahun_anggaran_id' => $tahunId, 'bulan' => (int)$bulan],
                ['target_persentase' => $val]
            );
        }

        AuditTrail::log('UBAH', 'Target Bulanan', "Target Serapan TA {$tahunAktif?->tahun}", [
            'details' => "Menyesuaikan target penyerapan bulanan (Total kumulatif: " . number_format($sumTotal, 2) . "%)",
        ]);

        return back()->with('sukses', 'Target penyerapan bulanan berhasil diperbarui dan seimbang (100.00%).');
    }
}
