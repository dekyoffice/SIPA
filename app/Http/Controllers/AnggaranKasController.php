<?php

namespace App\Http\Controllers;

use App\Models\CashBudget;
use App\Models\SubActivity;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AnggaranKasController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $daftarSubKegiatan = SubActivity::with(['kegiatan.program', 'anggaranKas'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) use ($tahunId) {
                $kas = $sub->anggaranKas ?? CashBudget::firstOrCreate(
                    ['tahun_anggaran_id' => $tahunId, 'sub_kegiatan_id' => $sub->id],
                    ['status' => 'DRAFT', 'total' => 0]
                );

                $tw1 = (float)($kas->januari + $kas->februari + $kas->maret);
                $tw2 = (float)($kas->april + $kas->mei + $kas->juni);
                $tw3 = (float)($kas->juli + $kas->agustus + $kas->september);
                $tw4 = (float)($kas->oktober + $kas->november + $kas->desember);
                $totalKas = $tw1 + $tw2 + $tw3 + $tw4;

                $sub->tw1 = $tw1;
                $sub->tw2 = $tw2;
                $sub->tw3 = $tw3;
                $sub->tw4 = $tw4;
                $sub->total_kas = $totalKas;
                $sub->selisih_pagu = $sub->pagu - $totalKas;
                $sub->is_balance = abs($sub->selisih_pagu) < 0.01;
                $sub->kas_model = $kas;
                return $sub;
            });

        $totalPaguSub = $daftarSubKegiatan->sum('pagu');
        $totalAlokasiKas = $daftarSubKegiatan->sum('total_kas');
        $totalTw1 = $daftarSubKegiatan->sum('tw1');
        $totalTw2 = $daftarSubKegiatan->sum('tw2');
        $totalTw3 = $daftarSubKegiatan->sum('tw3');
        $totalTw4 = $daftarSubKegiatan->sum('tw4');
        $jumlahBalance = $daftarSubKegiatan->where('is_balance', true)->count();
        $totalSub = $daftarSubKegiatan->count();

        return view('anggaran_kas.index', compact(
            'daftarSubKegiatan', 'tahunAktif', 'totalPaguSub', 'totalAlokasiKas',
            'totalTw1', 'totalTw2', 'totalTw3', 'totalTw4', 'jumlahBalance', 'totalSub'
        ));
    }

    public function edit(SubActivity $subKegiatan)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $kas = CashBudget::firstOrCreate(
            ['tahun_anggaran_id' => $tahunAktif?->id ?? 1, 'sub_kegiatan_id' => $subKegiatan->id],
            ['status' => 'DRAFT', 'total' => 0]
        );

        $bulan = [
            'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
            'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni',
            'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
            'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember',
        ];

        return view('anggaran_kas.edit', compact('subKegiatan', 'kas', 'bulan', 'tahunAktif'));
    }

    public function simpan(Request $request, SubActivity $subKegiatan)
    {
        $bulanFields = ['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember'];
        
        $rules = [];
        foreach ($bulanFields as $b) {
            $rules[$b] = 'nullable|numeric|min:0';
        }
        $rules['status'] = 'required|in:DRAFT,VALIDASI,BALANCE,FINAL';
        $rules['catatan'] = 'nullable|string';

        $request->validate($rules);

        $data = [];
        $total = 0;
        foreach ($bulanFields as $b) {
            $val = (float) $request->input($b, 0);
            $data[$b] = $val;
            $total += $val;
        }

        $selisih = abs($total - (float)$subKegiatan->pagu);

        // Validasi T-15: Status BALANCE atau FINAL mewajibkan total 12 bulan sama persis dengan Pagu Sub Kegiatan
        if (in_array($request->status, ['BALANCE', 'FINAL']) && $selisih > 1.0) {
            return back()->withInput()->withErrors([
                'status' => "Validasi Gagal (T-15): Status '{$request->status}' hanya dapat disimpan jika total alokasi 12 bulan (Rp " . number_format($total, 0, ',', '.') . ") sama persis dengan Pagu Sub Kegiatan (Rp " . number_format($subKegiatan->pagu, 0, ',', '.') . "). Selisih alokasi: Rp " . number_format($total - (float)$subKegiatan->pagu, 0, ',', '.') . ". Harap periksa kembali atau pilih status DRAFT jika belum seimbang."
            ]);
        }

        $data['total'] = $total;
        $data['status'] = $request->status;
        $data['catatan'] = $request->catatan;

        $tahunAktif = Year::where('is_aktif', true)->first();

        $kas = CashBudget::updateOrCreate(
            ['tahun_anggaran_id' => $tahunAktif?->id ?? 1, 'sub_kegiatan_id' => $subKegiatan->id],
            $data
        );

        AuditTrail::log('UBAH', 'Anggaran Kas', $subKegiatan->nama, [
            'details' => "Memperbarui Anggaran Kas untuk {$subKegiatan->kode} (Total: Rp " . number_format($total, 0, ',', '.') . ", Status: {$request->status})",
        ]);

        return redirect()->route('anggaran-kas.index')
            ->with('sukses', "Anggaran Kas untuk sub kegiatan {$subKegiatan->nama} berhasil disimpan.");
    }
}
