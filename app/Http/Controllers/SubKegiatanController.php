<?php

namespace App\Http\Controllers;

use App\Models\SubActivity;
use App\Models\Activity;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $filterKegiatan = $request->query('kegiatan_id');

        $daftarSubKegiatan = SubActivity::with(['kegiatan.program', 'rekeningBelanja'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->when($filterKegiatan, fn($q) => $q->where('kegiatan_id', $filterKegiatan))
            ->get()
            ->map(function ($sub) {
                $realisasi = DB::table('transaksi_realisasi')
                    ->where('sub_kegiatan_id', $sub->id)
                    ->sum('jumlah');

                $sub->total_realisasi = $realisasi;
                $sub->sisa_pagu = $sub->pagu - $realisasi;
                $sub->persen_serapan = $sub->pagu > 0 ? round(($realisasi / $sub->pagu) * 100, 2) : 0;
                return $sub;
            });

        $daftarKegiatan = Activity::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->get();

        return view('sub_kegiatan.index', compact('daftarSubKegiatan', 'daftarKegiatan', 'filterKegiatan', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'kode'        => [
                'required',
                'string',
                'max:50',
                Rule::unique('sub_kegiatan', 'kode')->where('kegiatan_id', $request->kegiatan_id),
            ],
            'nama'        => 'required|string|max:255',
            'pagu'        => 'required|numeric|min:0',
            'target'      => 'nullable|string|max:255',
            'keterangan'  => 'nullable|string',
            'status'      => 'required|in:Belum Dimulai,Dalam Proses,Selesai,Ditunda',
        ], [
            'kegiatan_id.required' => 'Kegiatan induk wajib dipilih.',
            'kegiatan_id.exists'   => 'Kegiatan yang dipilih tidak valid.',
            'kode.required'        => 'Kode Sub Kegiatan wajib diisi.',
            'kode.unique'          => 'Kode Sub Kegiatan sudah terdaftar pada Kegiatan ini. Gunakan kode yang berbeda.',
            'nama.required'        => 'Nama Sub Kegiatan wajib diisi.',
            'pagu.required'        => 'Pagu Sub Kegiatan wajib diisi.',
            'pagu.min'             => 'Pagu Sub Kegiatan tidak boleh bernilai negatif.',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();

        $subKegiatan = SubActivity::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'kegiatan_id'       => $request->kegiatan_id,
            'kode'              => $request->kode,
            'nama'              => $request->nama,
            'pagu'              => $request->pagu,
            'target'            => $request->target,
            'keterangan'        => $request->keterangan,
            'status'            => $request->status,
        ]);

        AuditTrail::log('TAMBAH', 'Sub Kegiatan', $subKegiatan->nama, [
            'details' => "Menambahkan Sub Kegiatan baru {$subKegiatan->kode} - {$subKegiatan->nama}",
        ]);

        return back()->with('sukses', "Sub Kegiatan {$subKegiatan->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, SubActivity $subKegiatan)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'kode'        => [
                'required',
                'string',
                'max:50',
                Rule::unique('sub_kegiatan', 'kode')
                    ->where('kegiatan_id', $request->kegiatan_id)
                    ->ignore($subKegiatan->id),
            ],
            'nama'        => 'required|string|max:255',
            'pagu'        => 'required|numeric|min:0',
            'target'      => 'nullable|string|max:255',
            'keterangan'  => 'nullable|string',
            'status'      => 'required|in:Belum Dimulai,Dalam Proses,Selesai,Ditunda',
        ], [
            'kegiatan_id.required' => 'Kegiatan induk wajib dipilih.',
            'kegiatan_id.exists'   => 'Kegiatan yang dipilih tidak valid.',
            'kode.required'        => 'Kode Sub Kegiatan wajib diisi.',
            'kode.unique'          => 'Kode Sub Kegiatan sudah terdaftar pada Kegiatan ini. Gunakan kode yang berbeda.',
            'nama.required'        => 'Nama Sub Kegiatan wajib diisi.',
            'pagu.required'        => 'Pagu Sub Kegiatan wajib diisi.',
            'pagu.min'             => 'Pagu Sub Kegiatan tidak boleh bernilai negatif.',
        ]);

        $subKegiatan->update([
            'kegiatan_id' => $request->kegiatan_id,
            'kode'        => $request->kode,
            'nama'        => $request->nama,
            'pagu'        => $request->pagu,
            'target'      => $request->target,
            'keterangan'  => $request->keterangan,
            'status'      => $request->status,
        ]);

        AuditTrail::log('UBAH', 'Sub Kegiatan', $subKegiatan->nama, [
            'details' => "Memperbarui Sub Kegiatan {$subKegiatan->kode} - {$subKegiatan->nama}",
        ]);

        return back()->with('sukses', "Sub Kegiatan {$subKegiatan->nama} berhasil diperbarui.");
    }

    public function destroy(SubActivity $subKegiatan)
    {
        $countSpj = $subKegiatan->transaksiRealisasi()->count();
        if ($countSpj > 0) {
            return back()->with('error', "Gagal menghapus: Sub Kegiatan '{$subKegiatan->nama}' memiliki {$countSpj} transaksi SPJ aktif. Hapus transaksi SPJ terlebih dahulu untuk menjaga integritas data.");
        }

        $nama = $subKegiatan->nama;
        $kode = $subKegiatan->kode;
        $pagu = $subKegiatan->pagu;

        DB::transaction(function () use ($subKegiatan, $nama, $kode, $pagu) {
            // 1. Catat Log & Hapus Data Rekening Belanja Turunan
            $rekeningList = $subKegiatan->rekeningBelanja()->get();
            $countRekening = $rekeningList->count();
            foreach ($rekeningList as $rek) {
                AuditTrail::log('HAPUS_TURUNAN', 'Rekening Belanja', $rek->nama, [
                    'details' => "Menghapus Rekening Belanja {$rek->kode} - {$rek->nama} (Pagu: Rp " . number_format($rek->pagu, 0, ',', '.') . ") dampak penghapusan Sub Kegiatan {$kode} - {$nama}",
                ]);
            }
            $subKegiatan->rekeningBelanja()->delete();

            // 2. Catat Log & Hapus Data Anggaran Kas Turunan
            $anggaranKas = $subKegiatan->anggaranKas()->first();
            if ($anggaranKas) {
                AuditTrail::log('HAPUS_TURUNAN', 'Anggaran Kas', "Anggaran Kas {$kode}", [
                    'details' => "Menghapus Rencana Anggaran Kas {$kode} - {$nama} (Total: Rp " . number_format($anggaranKas->total, 0, ',', '.') . ", Status: {$anggaranKas->status}) dampak penghapusan Sub Kegiatan",
                ]);
                $subKegiatan->anggaranKas()->delete();
            }

            // 3. Catat Log & Hapus Data Realisasi/Rencana Fisik Turunan
            $realisasiFisikList = $subKegiatan->realisasiFisik()->get();
            $countFisik = $realisasiFisikList->count();
            foreach ($realisasiFisikList as $rf) {
                AuditTrail::log('HAPUS_TURUNAN', 'Realisasi Fisik', "Fisik [{$rf->jenis}] {$kode}", [
                    'details' => "Menghapus Data Fisik ({$rf->jenis}: {$rf->tahapan_pelaksanaan}, Bobot: {$rf->bobot_tahapan}%) dampak penghapusan Sub Kegiatan {$kode} - {$nama}",
                ]);
            }
            $subKegiatan->realisasiFisik()->delete();

            // 4. Hapus Indikator Kinerja Turunan jika ada
            $subKegiatan->indikatorKinerja()->delete();

            // 5. Catat Log Utama Penghapusan Sub Kegiatan
            AuditTrail::log('HAPUS', 'Sub Kegiatan', $nama, [
                'details' => "Menghapus Sub Kegiatan {$kode} - {$nama} (Pagu: Rp " . number_format($pagu, 0, ',', '.') . ") beserta seluruh data turunannya ({$countRekening} Rekening Belanja, " . ($anggaranKas ? "1 Anggaran Kas, " : "") . "{$countFisik} Baris Fisik)",
            ]);

            // 6. Hapus Sub Kegiatan
            $subKegiatan->delete();
        });

        return back()->with('sukses', "Sub Kegiatan {$nama} beserta seluruh data turunannya berhasil dihapus.");
    }

    /**
     * Export Data Sub Kegiatan ke CSV/Excel
     */
    public function exportExcel(): StreamedResponse
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $daftarSub = SubActivity::with('kegiatan.program')
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Data_Sub_Kegiatan_TA_' . ($tahunAktif?->tahun ?? date('Y')) . '.csv"',
        ];

        return response()->stream(function () use ($daftarSub) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Kode Kegiatan', 'Nama Kegiatan', 'Kode Sub Kegiatan', 'Nama Sub Kegiatan', 'Pagu Anggaran', 'Status', 'Keterangan']);

            foreach ($daftarSub as $idx => $s) {
                fputcsv($handle, [
                    $idx + 1,
                    $s->kegiatan?->kode ?? '',
                    $s->kegiatan?->nama ?? '',
                    $s->kode,
                    $s->nama,
                    $s->pagu,
                    $s->status,
                    $s->keterangan ?? '',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Download Template CSV untuk Import Sub Kegiatan
     */
    public function templateExcel(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Template_Import_Sub_Kegiatan.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['kode_kegiatan', 'kode_sub_kegiatan', 'nama_sub_kegiatan', 'pagu_anggaran', 'status', 'keterangan']);
            fputcsv($handle, ['2.16.03.1.01', '2.16.03.1.01.0001', 'Pengelolaan Nama Domain dan Sub Domain', '150000000', 'Dalam Proses', 'DPA Murni 2026']);
            fputcsv($handle, ['2.16.03.1.01', '2.16.03.1.01.0002', 'Pengembangan Aplikasi SPBE Daerah', '350000000', 'Dalam Proses', 'DPA Murni 2026']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Import Sub Kegiatan dari Berkas CSV/Excel
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'berkas_excel' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        $file = $request->file('berkas_excel');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 1000, ',');

        $imported = 0;
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (empty($row[1]) || empty($row[2])) continue;

            $kodeKegiatan = trim($row[0]);
            $kodeSub      = trim($row[1]);
            $namaSub      = trim($row[2]);
            $pagu         = (float) str_replace(['Rp', '.', ',', ' '], '', $row[3] ?? 0);
            $status       = trim($row[4] ?? 'Dalam Proses') ?: 'Dalam Proses';
            $keterangan   = trim($row[5] ?? '');

            // Cari kegiatan berdasarkan kode atau default first
            $kegiatan = Activity::where('kode', $kodeKegiatan)->first() ?? Activity::first();
            if (!$kegiatan) continue;

            SubActivity::updateOrCreate(
                [
                    'tahun_anggaran_id' => $tahunId,
                    'kode'              => $kodeSub,
                ],
                [
                    'kegiatan_id' => $kegiatan->id,
                    'nama'        => $namaSub,
                    'pagu'        => $pagu,
                    'status'      => $status,
                    'keterangan'  => $keterangan,
                ]
            );
            $imported++;
        }
        fclose($handle);

        AuditTrail::log('IMPORT', 'Sub Kegiatan', "Import {$imported} Data", [
            'details' => "Meng-import {$imported} baris Sub Kegiatan dari berkas CSV/Excel",
        ]);

        return back()->with('sukses', "Berhasil meng-import {$imported} Sub Kegiatan secara otomatis.");
    }
}
