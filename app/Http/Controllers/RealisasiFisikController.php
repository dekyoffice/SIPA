<?php

namespace App\Http\Controllers;

use App\Models\PhysicalRealization;
use App\Models\PerformanceIndicator;
use App\Models\SubActivity;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RealisasiFisikController extends Controller
{
    public function index()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;
        $bulanIni = (int) date('n');
        $namaKolomBulan = [1=>'januari', 2=>'februari', 3=>'maret', 4=>'april', 5=>'mei', 6=>'juni', 7=>'juli', 8=>'agustus', 9=>'september', 10=>'oktober', 11=>'november', 12=>'desember'];
        $kolom = $namaKolomBulan[$bulanIni] ?? 'oktober';

        $daftarSubKegiatan = SubActivity::with(['kegiatan.program', 'realisasiFisikNyata', 'rencanaFisik', 'performanceIndicators'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) use ($kolom) {
                // Realisasi keuangan untuk perbandingan
                $realisasiKeuangan = DB::table('transaksi_realisasi')
                    ->where('sub_kegiatan_id', $sub->id)
                    ->sum('jumlah');
                $sub->persen_keuangan = $sub->pagu > 0 ? round(($realisasiKeuangan / $sub->pagu) * 100, 2) : 0;

                // Realisasi Fisik Nyata (jenis = REALISASI)
                $realisasiList = $sub->realisasiFisikNyata;
                $sub->ada_realisasi = $realisasiList->isNotEmpty();

                if ($sub->ada_realisasi) {
                    $totalBobot = $realisasiList->sum('bobot_tahapan') ?: 100;
                    $weightedCapaian = 0;
                    foreach ($realisasiList as $pr) {
                        $capaianBulan = (float) ($pr->$kolom ?? 0);
                        $weightedCapaian += ($capaianBulan * ($pr->bobot_tahapan / $totalBobot));
                    }
                    $sub->capaian_fisik_terakhir = round($weightedCapaian, 2);
                    $sub->deviasi = round($sub->capaian_fisik_terakhir - $sub->persen_keuangan, 2);
                } else {
                    $sub->capaian_fisik_terakhir = null;
                    $sub->deviasi = null;
                }

                // Rencana Fisik (Target DPA)
                $rencanaList = $sub->rencanaFisik;
                $rencanaCapaian = 0;
                if ($rencanaList->isNotEmpty()) {
                    $totalBobotRencana = $rencanaList->sum('bobot_tahapan') ?: 100;
                    foreach ($rencanaList as $rf) {
                        $capaianBulan = (float) ($rf->$kolom ?? 0);
                        $rencanaCapaian += ($capaianBulan * ($rf->bobot_tahapan / $totalBobotRencana));
                    }
                }
                $sub->rencana_fisik_terakhir = round($rencanaCapaian, 2);
                $sub->jumlah_indikator = $sub->performanceIndicators->count();

                return $sub;
            });

        // Hitung Rata-rata Fisik Tertimbang Pagu dari Realisasi Nyata
        $subDenganRealisasi = $daftarSubKegiatan->filter(fn($s) => $s->ada_realisasi && $s->capaian_fisik_terakhir !== null);
        $totalPaguDenganRealisasi = $subDenganRealisasi->sum('pagu');

        if ($totalPaguDenganRealisasi > 0) {
            $sumPaguXFisik = $subDenganRealisasi->sum(fn($s) => $s->pagu * ($s->capaian_fisik_terakhir / 100));
            $avgFisik = round(($sumPaguXFisik / $totalPaguDenganRealisasi) * 100, 2);
            $avgKeuangan = $subDenganRealisasi->count() > 0 ? round($subDenganRealisasi->avg('persen_keuangan'), 2) : 0;
            $deviasiAvg = round($avgFisik - $avgKeuangan, 2);
            $adaRealisasiFisikGlobal = true;
        } else {
            $avgFisik = null;
            $avgKeuangan = $daftarSubKegiatan->count() > 0 ? round($daftarSubKegiatan->avg('persen_keuangan'), 2) : 0;
            $deviasiAvg = null;
            $adaRealisasiFisikGlobal = false;
        }

        return view('realisasi_fisik.index', compact('daftarSubKegiatan', 'tahunAktif', 'avgFisik', 'avgKeuangan', 'deviasiAvg', 'adaRealisasiFisikGlobal'));
    }

    public function detail(SubActivity $subKegiatan)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $subKegiatan->load(['kegiatan.program', 'realisasiFisikNyata', 'rencanaFisik', 'performanceIndicators']);

        // Inisialisasi baris input REALISASI jika belum ada
        if ($subKegiatan->realisasiFisikNyata->isEmpty()) {
            PhysicalRealization::create([
                'tahun_anggaran_id'   => $tahunAktif?->id ?? 1,
                'sub_kegiatan_id'     => $subKegiatan->id,
                'jenis'               => 'REALISASI',
                'tahapan_pelaksanaan' => 'Realisasi Fisik Bulanan (PPTK)',
                'waktu'               => 'Januari - Desember',
                'bobot_tahapan'       => 100,
            ]);
            $subKegiatan->load('realisasiFisikNyata');
        }

        $bulan = [
            'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
            'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni',
            'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
            'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember',
        ];

        return view('realisasi_fisik.detail', compact('subKegiatan', 'bulan', 'tahunAktif'));
    }

    public function simpan(Request $request, SubActivity $subKegiatan)
    {
        $request->validate([
            'tahapan' => 'required|array',
            'tahapan.*.bobot_tahapan' => 'required|numeric|min:0|max:100',
            'tahapan.*.januari'   => 'nullable|numeric|min:0|max:100',
            'tahapan.*.februari'  => 'nullable|numeric|min:0|max:100',
            'tahapan.*.maret'     => 'nullable|numeric|min:0|max:100',
            'tahapan.*.april'     => 'nullable|numeric|min:0|max:100',
            'tahapan.*.mei'       => 'nullable|numeric|min:0|max:100',
            'tahapan.*.juni'      => 'nullable|numeric|min:0|max:100',
            'tahapan.*.juli'      => 'nullable|numeric|min:0|max:100',
            'tahapan.*.agustus'   => 'nullable|numeric|min:0|max:100',
            'tahapan.*.september' => 'nullable|numeric|min:0|max:100',
            'tahapan.*.oktober'   => 'nullable|numeric|min:0|max:100',
            'tahapan.*.november'  => 'nullable|numeric|min:0|max:100',
            'tahapan.*.desember'  => 'nullable|numeric|min:0|max:100',
        ]);

        $bulanKeys = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];

        // Validasi aturan bisnis kumulatif: nilai bulan tidak boleh turun dari bulan sebelumnya
        foreach ($request->tahapan as $id => $data) {
            $prevVal = 0;
            foreach ($bulanKeys as $bKey) {
                if (isset($data[$bKey]) && $data[$bKey] !== '' && $data[$bKey] !== null) {
                    $val = (float) $data[$bKey];
                    if ($val < $prevVal) {
                        return back()->withInput()->withErrors([
                            'tahapan' => "Validasi Gagal: Nilai progres fisik kumulatif bulan {$bKey} ({$val}%) tidak boleh lebih kecil dari bulan sebelumnya ({$prevVal}%)."
                        ]);
                    }
                    $prevVal = $val;
                }
            }
        }

        $tahunAktif = Year::where('is_aktif', true)->first();

        foreach ($request->tahapan as $id => $data) {
            PhysicalRealization::updateOrCreate(
                ['id' => $id, 'sub_kegiatan_id' => $subKegiatan->id],
                [
                    'tahun_anggaran_id'   => $tahunAktif?->id ?? 1,
                    'jenis'               => 'REALISASI',
                    'tahapan_pelaksanaan' => $data['tahapan_pelaksanaan'] ?? 'Realisasi Fisik Bulanan (PPTK)',
                    'waktu'               => $data['waktu'] ?? 'Januari - Desember',
                    'bobot_tahapan'       => $data['bobot_tahapan'] ?? 100,
                    'januari'             => $data['januari'] ?? 0,
                    'februari'            => $data['februari'] ?? 0,
                    'maret'               => $data['maret'] ?? 0,
                    'april'               => $data['april'] ?? 0,
                    'mei'                 => $data['mei'] ?? 0,
                    'juni'                => $data['juni'] ?? 0,
                    'juli'                => $data['juli'] ?? 0,
                    'agustus'             => $data['agustus'] ?? 0,
                    'september'           => $data['september'] ?? 0,
                    'oktober'             => $data['oktober'] ?? 0,
                    'november'            => $data['november'] ?? 0,
                    'desember'            => $data['desember'] ?? 0,
                    'diperbarui_oleh'     => auth()->id(),
                ]
            );
        }

        AuditTrail::log('UBAH', 'Realisasi Fisik', $subKegiatan->nama, [
            'details' => "Memperbarui realisasi fisik nyata PPTK untuk {$subKegiatan->kode}",
        ]);

        return back()->with('sukses', 'Capaian realisasi fisik PPTK berhasil disimpan dengan validasi kumulatif.');
    }

    public function simpanKinerja(Request $request, SubActivity $subKegiatan)
    {
        $request->validate([
            'jenis'           => 'nullable|string|in:OUTPUT,OUTCOME',
            'tolok_ukur'      => 'required|string|max:255',
            'target_teks'     => 'required|string|max:100',
            'target_nilai'    => 'nullable|numeric',
            'satuan'          => 'nullable|string|max:50',
            'realisasi_teks'  => 'nullable|string|max:100',
            'realisasi_nilai' => 'nullable|numeric',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();

        PerformanceIndicator::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'sub_kegiatan_id'   => $subKegiatan->id,
            'jenis'             => $request->jenis ?? 'OUTPUT',
            'tolok_ukur'        => $request->tolok_ukur,
            'target_teks'       => $request->target_teks,
            'target_nilai'      => $request->target_nilai,
            'satuan'            => $request->satuan ?? '%',
            'realisasi_teks'    => $request->realisasi_teks,
            'realisasi_nilai'   => $request->realisasi_nilai,
            'diperbarui_oleh'   => auth()->id(),
        ]);

        AuditTrail::log('TAMBAH', 'Indikator Kinerja', $subKegiatan->nama, [
            'details' => "Menambahkan indikator {$request->jenis} baru untuk {$subKegiatan->kode}",
        ]);

        return back()->with('sukses', 'Indikator kinerja berhasil ditambahkan.');
    }

    /**
     * Export Data Realisasi Fisik Bulanan ke CSV / Excel
     */
    public function exportExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Realisasi_Fisik_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'nama_sub_kegiatan', 'pagu', 'progres_fisik_persen', 'januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $query = SubActivity::with('realisasiFisik')
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->orderBy('kode', 'asc');

            foreach ($query->cursor() as $sub) {
                $fisik = $sub->realisasiFisik->first();
                fputcsv($handle, [
                    $sub->kode,
                    $sub->nama,
                    $sub->pagu,
                    $fisik ? ($fisik->desember ?: ($fisik->november ?: ($fisik->oktober ?: ($fisik->september ?: ($fisik->agustus ?: ($fisik->juli ?: ($fisik->juni ?: ($fisik->mei ?: ($fisik->april ?: ($fisik->maret ?: ($fisik->februari ?: $fisik->januari))))))))))) : 0,
                    $fisik?->januari ?? 0,
                    $fisik?->februari ?? 0,
                    $fisik?->maret ?? 0,
                    $fisik?->april ?? 0,
                    $fisik?->mei ?? 0,
                    $fisik?->juni ?? 0,
                    $fisik?->juli ?? 0,
                    $fisik?->agustus ?? 0,
                    $fisik?->september ?? 0,
                    $fisik?->oktober ?? 0,
                    $fisik?->november ?? 0,
                    $fisik?->desember ?? 0,
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Download Template CSV untuk Import Realisasi Fisik
     */
    public function templateExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_Import_Realisasi_Fisik.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['kode_sub_kegiatan', 'januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember']);
            fputcsv($handle, ['2.16.03.1.01.0004', '8', '15', '25', '35', '48', '60', '70', '78', '85', '90', '95', '100']);
            fputcsv($handle, ['2.16.03.1.02.0032', '8', '15', '25', '35', '48', '60', '70', '78', '85', '90', '95', '100']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Import Realisasi Fisik dari Berkas CSV / Excel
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
        $adminId = auth()->id() ?? 1;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (empty($row[0])) continue;

            $kodeSub = trim($row[0]);
            $sub = SubActivity::where('kode', $kodeSub)->where('tahun_anggaran_id', $tahunId)->first();

            if ($sub) {
                PhysicalRealization::updateOrCreate(
                    [
                        'tahun_anggaran_id' => $tahunId,
                        'sub_kegiatan_id'   => $sub->id,
                    ],
                    [
                        'tahapan_pelaksanaan' => 'Tahapan Pelaksanaan ' . $sub->nama,
                        'waktu'               => 'TW I - IV',
                        'bobot_tahapan'       => 100,
                        'januari'             => (float) ($row[1] ?? 0),
                        'februari'            => (float) ($row[2] ?? 0),
                        'maret'               => (float) ($row[3] ?? 0),
                        'april'               => (float) ($row[4] ?? 0),
                        'mei'                 => (float) ($row[5] ?? 0),
                        'juni'                => (float) ($row[6] ?? 0),
                        'juli'                => (float) ($row[7] ?? 0),
                        'agustus'             => (float) ($row[8] ?? 0),
                        'september'           => (float) ($row[9] ?? 0),
                        'oktober'             => (float) ($row[10] ?? 0),
                        'november'            => (float) ($row[11] ?? 0),
                        'desember'            => (float) ($row[12] ?? 0),
                        'diperbarui_oleh'     => $adminId,
                    ]
                );
                $imported++;
            }
        }
        fclose($handle);

        AuditTrail::log('IMPORT', 'Realisasi Fisik', "Import {$imported} Progres Fisik Sub Kegiatan", [
            'details' => "Meng-import {$imported} baris capaian fisik dari berkas CSV/Excel",
        ]);

        return back()->with('sukses', "Berhasil meng-import progres fisik {$imported} Sub Kegiatan.");
    }
}
