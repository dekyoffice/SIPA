<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\SubActivity;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RekeningController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $filterSub = $request->query('sub_kegiatan_id');
        $filterJenis = $request->query('jenis_belanja');

        $daftarRekening = Account::with(['subKegiatan.kegiatan.program'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->when($filterSub, fn($q) => $q->where('sub_kegiatan_id', $filterSub))
            ->when($filterJenis, fn($q) => $q->where('jenis_belanja', $filterJenis))
            ->get()
            ->map(function ($acc) {
                $realisasi = DB::table('transaksi_realisasi')
                    ->where('rekening_belanja_id', $acc->id)
                    ->sum('jumlah');

                $acc->total_realisasi = $realisasi;
                $acc->sisa_pagu = $acc->pagu - $realisasi;
                $acc->persen_serapan = $acc->pagu > 0 ? round(($realisasi / $acc->pagu) * 100, 2) : 0;
                return $acc;
            });

        $daftarSubKegiatan = SubActivity::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->get();

        return view('rekening.index', compact('daftarRekening', 'daftarSubKegiatan', 'filterSub', 'filterJenis', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sub_kegiatan_id' => 'required|exists:sub_kegiatan,id',
            'kode'            => [
                'required',
                'string',
                'max:50',
                Rule::unique('rekening_belanja', 'kode')->where('sub_kegiatan_id', $request->sub_kegiatan_id),
            ],
            'nama'            => 'required|string|max:255',
            'pagu'            => 'required|numeric|min:0',
            'jenis_belanja'   => 'required|string|max:100',
            'keterangan'      => 'nullable|string',
        ], [
            'sub_kegiatan_id.required' => 'Sub Kegiatan induk wajib dipilih.',
            'sub_kegiatan_id.exists'   => 'Sub Kegiatan yang dipilih tidak valid.',
            'kode.required'            => 'Kode Rekening Belanja wajib diisi.',
            'kode.unique'              => 'Kode Rekening Belanja sudah terdaftar pada Sub Kegiatan ini. Gunakan kode yang berbeda.',
            'nama.required'            => 'Nama Rekening Belanja wajib diisi.',
            'pagu.required'            => 'Pagu Rekening Belanja wajib diisi.',
            'pagu.min'                 => 'Pagu Rekening Belanja tidak boleh bernilai negatif.',
            'jenis_belanja.required'   => 'Jenis Belanja wajib dipilih.',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();

        $rekening = Account::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'sub_kegiatan_id'   => $request->sub_kegiatan_id,
            'kode'              => $request->kode,
            'nama'              => $request->nama,
            'pagu'              => $request->pagu,
            'jenis_belanja'     => $request->jenis_belanja,
            'keterangan'        => $request->keterangan,
        ]);

        AuditTrail::log('TAMBAH', 'Rekening Belanja', $rekening->nama, [
            'details' => "Menambahkan Rekening Belanja {$rekening->kode} - {$rekening->nama}",
        ]);

        return back()->with('sukses', "Rekening {$rekening->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Account $rekening)
    {
        $request->validate([
            'sub_kegiatan_id' => 'required|exists:sub_kegiatan,id',
            'kode'            => [
                'required',
                'string',
                'max:50',
                Rule::unique('rekening_belanja', 'kode')
                    ->where('sub_kegiatan_id', $request->sub_kegiatan_id)
                    ->ignore($rekening->id),
            ],
            'nama'            => 'required|string|max:255',
            'pagu'            => 'required|numeric|min:0',
            'jenis_belanja'   => 'required|string|max:100',
            'keterangan'      => 'nullable|string',
        ], [
            'sub_kegiatan_id.required' => 'Sub Kegiatan induk wajib dipilih.',
            'sub_kegiatan_id.exists'   => 'Sub Kegiatan yang dipilih tidak valid.',
            'kode.required'            => 'Kode Rekening Belanja wajib diisi.',
            'kode.unique'              => 'Kode Rekening Belanja sudah terdaftar pada Sub Kegiatan ini. Gunakan kode yang berbeda.',
            'nama.required'            => 'Nama Rekening Belanja wajib diisi.',
            'pagu.required'            => 'Pagu Rekening Belanja wajib diisi.',
            'pagu.min'                 => 'Pagu Rekening Belanja tidak boleh bernilai negatif.',
            'jenis_belanja.required'   => 'Jenis Belanja wajib dipilih.',
        ]);

        $rekening->update([
            'sub_kegiatan_id' => $request->sub_kegiatan_id,
            'kode'            => $request->kode,
            'nama'            => $request->nama,
            'pagu'            => $request->pagu,
            'jenis_belanja'   => $request->jenis_belanja,
            'keterangan'      => $request->keterangan,
        ]);

        AuditTrail::log('UBAH', 'Rekening Belanja', $rekening->nama, [
            'details' => "Memperbarui Rekening {$rekening->kode} - {$rekening->nama}",
        ]);

        return back()->with('sukses', "Rekening {$rekening->nama} berhasil diperbarui.");
    }

    public function destroy(Account $rekening)
    {
        $countSpj = $rekening->transaksiRealisasi()->count();
        if ($countSpj > 0) {
            return back()->with('error', "Gagal menghapus: Rekening Belanja '{$rekening->nama}' memiliki {$countSpj} transaksi SPJ aktif. Hapus transaksi SPJ terkait terlebih dahulu untuk menjaga integritas data.");
        }

        $nama = $rekening->nama;
        $kode = $rekening->kode;
        $pagu = $rekening->pagu;

        AuditTrail::log('HAPUS', 'Rekening Belanja', $nama, [
            'details' => "Menghapus Rekening Belanja {$kode} - {$nama} (Pagu: Rp " . number_format($pagu, 0, ',', '.') . ")",
        ]);

        $rekening->delete();

        return back()->with('sukses', "Rekening {$nama} berhasil dihapus.");
    }

    /**
     * Export Rekening Belanja ke CSV / Excel
     */
    public function exportExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Rekening_Belanja_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'nama_sub_kegiatan', 'kode_rekening', 'nama_rekening', 'pagu', 'jenis_belanja', 'keterangan']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $query = Account::with('subKegiatan')
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->orderBy('kode', 'asc');

            foreach ($query->cursor() as $rek) {
                fputcsv($handle, [
                    $rek->subKegiatan?->kode ?? '',
                    $rek->subKegiatan?->nama ?? '',
                    $rek->kode,
                    $rek->nama,
                    $rek->pagu,
                    $rek->jenis_belanja,
                    $rek->keterangan ?? '',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Download Template CSV untuk Import Rekening Belanja
     */
    public function templateExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_Import_Rekening_Belanja.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'kode_rekening', 'nama_rekening', 'pagu', 'jenis_belanja', 'keterangan']);
            fputcsv($handle, ['2.16.03.1.01.0004', '5.1.02.01.001.00024', 'Belanja Alat Tulis Kantor', '839000', 'Belanja Barang dan Jasa', 'DPA 2026']);
            fputcsv($handle, ['2.16.03.1.02.0032', '5.1.02.02.001.00063', 'Belanja Bandwidth Internet', '4823000000', 'Belanja Barang dan Jasa', 'DPA 2026']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Import Rekening Belanja dari Berkas CSV / Excel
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
            if (empty($row[0]) || empty($row[1])) continue;

            $kodeSub      = trim($row[0]);
            $kodeRek      = trim($row[1]);
            $namaRek      = trim($row[2]);
            $pagu         = (float) str_replace(['Rp', '.', ',', ' '], '', $row[3] ?? 0);
            $jenisBelanja = trim($row[4] ?? 'Belanja Barang dan Jasa') ?: 'Belanja Barang dan Jasa';
            $keterangan   = trim($row[5] ?? '');

            $sub = SubActivity::where('kode', $kodeSub)->where('tahun_anggaran_id', $tahunId)->first();

            if ($sub && !empty($namaRek)) {
                Account::updateOrCreate(
                    [
                        'tahun_anggaran_id' => $tahunId,
                        'sub_kegiatan_id'   => $sub->id,
                        'kode'              => $kodeRek,
                    ],
                    [
                        'nama'          => $namaRek,
                        'pagu'          => $pagu,
                        'jenis_belanja' => $jenisBelanja,
                        'keterangan'    => $keterangan,
                    ]
                );
                $imported++;
            }
        }
        fclose($handle);

        AuditTrail::log('IMPORT', 'Rekening Belanja', "Import {$imported} Rekening Belanja", [
            'details' => "Meng-import {$imported} baris Rekening Belanja dari berkas CSV/Excel",
        ]);

        return back()->with('sukses', "Berhasil meng-import {$imported} Rekening Belanja.");
    }
}
