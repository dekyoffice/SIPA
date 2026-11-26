<?php

namespace App\Http\Controllers;

use App\Models\RealizationTransaction;
use App\Models\Account;
use App\Models\SubActivity;
use App\Models\Program;
use App\Models\Year;
use App\Models\AuditTrail;
use App\Models\ExcelStudioDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RealisasiKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $daftarTahun = Year::orderByDesc('tahun')->get();
        $tahunId = $request->query('tahun_id') ?: (Year::where('is_aktif', true)->value('id') ?? $daftarTahun->first()?->id);
        $tahunAktif = Year::find($tahunId) ?? Year::where('is_aktif', true)->first();

        $filterSub = $request->query('sub_kegiatan_id');
        $filterRekening = $request->query('rekening_belanja_id');
        $filterBulan = $request->query('bulan'); // Bisa berupa array [1,2,3] atau single string
        if (!is_array($filterBulan) && !empty($filterBulan)) {
            $filterBulan = [$filterBulan];
        }
        $filterDokumen = $request->query('dokumen');
        $search = $request->query('q');

        // Query Utama Transaksi
        $query = RealizationTransaction::with(['rekeningBelanja', 'subKegiatan.kegiatan.program', 'dibuatOleh'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->when($filterSub, fn($q) => $q->where('sub_kegiatan_id', $filterSub))
            ->when($filterRekening, fn($q) => $q->where('rekening_belanja_id', $filterRekening))
            ->when($filterDokumen, fn($q) => $q->where('nama_dokumen', $filterDokumen))
            ->when(!empty($filterBulan), function ($q) use ($filterBulan) {
                $q->whereIn(DB::raw('MONTH(tanggal)'), $filterBulan);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($subQ) use ($search) {
                    $subQ->where('nomor_spj', 'like', "%{$search}%")
                         ->orWhere('uraian', 'like', "%{$search}%")
                         ->orWhere('penerima_atau_vendor', 'like', "%{$search}%")
                         ->orWhere('nama_dokumen', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        $totalRealized = (clone $query)->sum('jumlah');
        $totalTransaksi = (clone $query)->count();

        $daftarTransaksi = $query->paginate(15)->withQueryString();

        // Data Sub Kegiatan dan Rekening untuk Filter
        $daftarSubKegiatan = SubActivity::with(['rekeningBelanja' => fn($q) => $q->when($tahunId, fn($sq) => $sq->where('tahun_anggaran_id', $tahunId))])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        // Ringkasan Sub Kegiatan Terpilih (atau Keseluruhan)
        $subTerpilih = null;
        if ($filterSub) {
            $subTerpilih = SubActivity::with('rekeningBelanja')->find($filterSub);
            if ($subTerpilih) {
                $subTerpilih->realisasi_total = RealizationTransaction::where('sub_kegiatan_id', $filterSub)
                    ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
                    ->sum('jumlah');
                $subTerpilih->sisa_pagu = $subTerpilih->pagu - $subTerpilih->realisasi_total;
                $subTerpilih->persen_serapan = $subTerpilih->pagu > 0
                    ? round(($subTerpilih->realisasi_total / $subTerpilih->pagu) * 100, 2)
                    : 0;
            }
        }

        // Hitung Tren Bulanan Realisasi (Jan–Des) untuk Grafik
        $trenBulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $trenBulanan[$m] = (float) RealizationTransaction::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
                ->when($filterSub, fn($q) => $q->where('sub_kegiatan_id', $filterSub))
                ->whereMonth('tanggal', $m)
                ->sum('jumlah');
        }

        // Daftar Nomor SPJ yang sudah ada di database untuk deteksi duplikat instan
        $existingSpjNumbers = RealizationTransaction::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->pluck('nomor_spj')
            ->toArray();

        // Data Master Sub Kegiatan & Rekening untuk Dropdown Spreadsheet In-App
        $masterSubRekening = SubActivity::with(['rekeningBelanja'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) {
                return [
                    'id'       => $sub->id,
                    'kode'     => $sub->kode,
                    'nama'     => $sub->nama,
                    'rekening' => $sub->rekeningBelanja->map(function ($rek) {
                        return [
                            'id'   => $rek->id,
                            'kode' => $rek->kode,
                            'nama' => $rek->nama,
                            'pagu' => (float) $rek->pagu,
                        ];
                    }),
                ];
            });

        // Data Transaksi Berjalan yang ada di database saat ini (Siap Diedit Massal)
        $transaksiAktifList = RealizationTransaction::with(['rekeningBelanja', 'subKegiatan'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->orderBy('tanggal')
            ->get()
            ->map(function ($t) {
                return [
                    'nomor_spj' => $t->nomor_spj,
                    'tanggal'   => $t->tanggal,
                    'kode_sub'  => $t->subKegiatan?->kode ?? '',
                    'kode_rek'  => $t->rekeningBelanja?->kode ?? '',
                    'uraian'    => $t->uraian,
                    'jumlah'    => (float) $t->jumlah,
                    'vendor'    => $t->penerima_atau_vendor ?? '',
                    'catatan'   => $t->catatan ?? '',
                ];
            });

        // Rekapitulasi Multi-Kolom Lengkap (Hierarki Program, Kegiatan, Sub Kegiatan, 42 Rekening & 12 Bulan)
        $dpaMultiKolomRekap = [];
        $programs = Program::with(['activities.subActivities.accounts'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get();

        $rowNo = 1;
        foreach ($programs as $prog) {
            $progReal = DB::table('transaksi_realisasi')->where('program_id', $prog->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->sum('jumlah');
            $progSisa = $prog->pagu - $progReal;
            $progPct = $prog->pagu > 0 ? round(($progReal / $prog->pagu) * 100, 2) : 0;
            
            // Program Row
            $rowProg = [
                $rowNo++,
                $prog->kode,
                '[PROGRAM] ' . $prog->nama,
                (float) $prog->pagu,
            ];
            for ($m = 1; $m <= 12; $m++) {
                $mSum = (float) DB::table('transaksi_realisasi')->where('program_id', $prog->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->whereMonth('tanggal', $m)->sum('jumlah');
                $rowProg[] = $mSum;
            }
            $rowProg[] = (float) $progReal;
            $rowProg[] = (float) $progSisa;
            $rowProg[] = $progPct . '%';
            $dpaMultiKolomRekap[] = $rowProg;

            foreach ($prog->activities as $keg) {
                $kegReal = DB::table('transaksi_realisasi')->where('kegiatan_id', $keg->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->sum('jumlah');
                $kegSisa = $keg->pagu - $kegReal;
                $kegPct = $keg->pagu > 0 ? round(($kegReal / $keg->pagu) * 100, 2) : 0;
                
                $rowKeg = [
                    $rowNo++,
                    $keg->kode,
                    '  [KEGIATAN] ' . $keg->nama,
                    (float) $keg->pagu,
                ];
                for ($m = 1; $m <= 12; $m++) {
                    $mSum = (float) DB::table('transaksi_realisasi')->where('kegiatan_id', $keg->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->whereMonth('tanggal', $m)->sum('jumlah');
                    $rowKeg[] = $mSum;
                }
                $rowKeg[] = (float) $kegReal;
                $rowKeg[] = (float) $kegSisa;
                $rowKeg[] = $kegPct . '%';
                $dpaMultiKolomRekap[] = $rowKeg;

                foreach ($keg->subActivities as $sub) {
                    $subReal = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $sub->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->sum('jumlah');
                    $subSisa = $sub->pagu - $subReal;
                    $subPct = $sub->pagu > 0 ? round(($subReal / $sub->pagu) * 100, 2) : 0;
                    
                    $rowSub = [
                        $rowNo++,
                        $sub->kode,
                        '    [SUB KEGIATAN] ' . $sub->nama,
                        (float) $sub->pagu,
                    ];
                    for ($m = 1; $m <= 12; $m++) {
                        $mSum = (float) DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $sub->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->whereMonth('tanggal', $m)->sum('jumlah');
                        $rowSub[] = $mSum;
                    }
                    $rowSub[] = (float) $subReal;
                    $rowSub[] = (float) $subSisa;
                    $rowSub[] = $subPct . '%';
                    $dpaMultiKolomRekap[] = $rowSub;

                    foreach ($sub->accounts as $rek) {
                        $rekReal = DB::table('transaksi_realisasi')->where('rekening_belanja_id', $rek->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->sum('jumlah');
                        $rekSisa = $rek->pagu - $rekReal;
                        $rekPct = $rek->pagu > 0 ? round(($rekReal / $rek->pagu) * 100, 2) : 0;
                        
                        $rowRek = [
                            $rowNo++,
                            $rek->kode,
                            '      ' . $rek->nama,
                            (float) $rek->pagu,
                        ];
                        for ($m = 1; $m <= 12; $m++) {
                            $mSum = (float) DB::table('transaksi_realisasi')->where('rekening_belanja_id', $rek->id)->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->whereMonth('tanggal', $m)->sum('jumlah');
                            $rowRek[] = $mSum;
                        }
                        $rowRek[] = (float) $rekReal;
                        $rowRek[] = (float) $rekSisa;
                        $rowRek[] = $rekPct . '%';
                        $dpaMultiKolomRekap[] = $rowRek;
                    }
                }
            }
        }

        // Daftar Nama Dokumen yang Terdaftar untuk Filter Dropdown
        $daftarDokumen = RealizationTransaction::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->whereNotNull('nama_dokumen')
            ->where('nama_dokumen', '!=', '')
            ->distinct()
            ->pluck('nama_dokumen')
            ->toArray();

        // Daftar Dokumen Excel Studio Tersimpan
        $daftarExcelStudio = ExcelStudioDocument::where('tahun_anggaran_id', $tahunId)
            ->with('pembuat')
            ->orderByDesc('updated_at')
            ->get();

        return view('realisasi_keuangan.index', compact(
            'daftarTransaksi', 'daftarSubKegiatan', 'filterSub', 'filterRekening',
            'filterBulan', 'filterDokumen', 'daftarDokumen', 'daftarExcelStudio',
            'search', 'totalRealized', 'totalTransaksi',
            'tahunAktif', 'daftarTahun', 'tahunId', 'subTerpilih', 'trenBulanan',
            'existingSpjNumbers', 'masterSubRekening', 'transaksiAktifList',
            'dpaMultiKolomRekap'
        ));
    }

    /**
     * Simpan Massal dari Spreadsheet Grid Editor In-App
     */
    public function simpanMassal(Request $request)
    {
        $request->validate([
            'transaksi' => 'required|array|min:1',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;
        $adminId = auth()->id() ?? 1;

        $namaFile = trim($request->input('nama_file', ''));
        if (empty($namaFile)) {
            $namaFile = 'Spreadsheet_SIPA_' . date('Ymd_His') . '.xlsx';
        }
        $workbookJson = $request->input('workbook_json');
        $tipeFormat = $request->input('tipe_format', 'SPJ');

        $saved = 0;
        $skipped = 0;
        $totalNominalSaved = 0;
        $skipReasons = [];

        foreach ($request->transaksi as $idx => $row) {
            $kodeRek = trim($row['kode_rek'] ?? '');
            if (empty($kodeRek)) {
                $skipped++;
                continue;
            }

            $nomorSpj   = trim($row['nomor_spj'] ?? '');
            if (empty($nomorSpj)) {
                $nomorSpj = 'SPJ-' . date('Ymd') . '-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);
            }

            $tanggalRaw = trim($row['tanggal'] ?? '');
            $tanggal    = (!empty($tanggalRaw) && strtotime($tanggalRaw)) ? date('Y-m-d', strtotime($tanggalRaw)) : date('Y-m-d');
            $kodeSub    = trim($row['kode_sub'] ?? '');
            $uraian     = trim($row['uraian'] ?? 'Transaksi SPJ');
            
            // Bersihkan format nominal angka / rupiah
            $jumlahStr  = (string) ($row['jumlah'] ?? '0');
            $jumlahClean = preg_replace('/[^0-9,.]/', '', $jumlahStr);
            if (strpos($jumlahClean, ',') !== false && strpos($jumlahClean, '.') !== false) {
                $jumlahClean = str_replace('.', '', $jumlahClean);
                $jumlahClean = str_replace(',', '.', $jumlahClean);
            } elseif (strpos($jumlahClean, '.') !== false) {
                $parts = explode('.', $jumlahClean);
                if (count($parts) > 2 || (count($parts) === 2 && strlen($parts[1]) === 3)) {
                    $jumlahClean = str_replace('.', '', $jumlahClean);
                }
            } elseif (strpos($jumlahClean, ',') !== false) {
                $jumlahClean = str_replace(',', '.', $jumlahClean);
            }
            $jumlah = (float) $jumlahClean;

            if ($jumlah <= 0) {
                $skipped++;
                continue;
            }

            $vendor  = trim($row['vendor'] ?? '');
            $catatan = trim($row['catatan'] ?? '');

            // 1. Cari Sub Kegiatan jika kode_sub terisi
            $sub = null;
            if (!empty($kodeSub)) {
                $sub = SubActivity::where('kode', $kodeSub)
                    ->where('tahun_anggaran_id', $tahunId)
                    ->first();
                if (!$sub) {
                    $sub = SubActivity::where('kode', $kodeSub)->first();
                }
            }

            // 2. Cari Rekening
            $rek = null;
            if ($sub) {
                $rek = Account::where('kode', $kodeRek)->where('sub_kegiatan_id', $sub->id)->first();
            }
            if (!$rek) {
                $rek = Account::where('kode', $kodeRek)
                    ->whereHas('subKegiatan', function ($q) use ($tahunId) {
                        $q->where('tahun_anggaran_id', $tahunId);
                    })->first();
            }
            if (!$rek) {
                $rek = Account::where('kode', $kodeRek)->first();
            }

            if (!$sub && $rek) {
                $sub = $rek->subKegiatan;
            }

            if ($sub && $rek) {
                $paguRekening = (float) $rek->pagu;
                $realisasiLain = (float) RealizationTransaction::where('rekening_belanja_id', $rek->id)
                    ->where('nomor_spj', '!=', $nomorSpj)
                    ->sum('jumlah');
                $sisaPaguRekening = $paguRekening - $realisasiLain;

                if ($paguRekening <= 0 || $jumlah <= ($sisaPaguRekening + 100)) {
                    RealizationTransaction::updateOrCreate(
                        [
                            'tahun_anggaran_id' => $tahunId,
                            'nomor_spj'         => $nomorSpj,
                        ],
                        [
                            'program_id'          => $sub->kegiatan?->program_id,
                            'kegiatan_id'         => $sub->kegiatan_id,
                            'sub_kegiatan_id'     => $sub->id,
                            'rekening_belanja_id' => $rek->id,
                            'tanggal'             => $tanggal,
                            'uraian'              => $uraian,
                            'jumlah'              => $jumlah,
                            'penerima_atau_vendor'=> $vendor,
                            'catatan'             => $catatan,
                            'nama_dokumen'        => $namaFile,
                            'dibuat_oleh'         => $adminId,
                        ]
                    );
                    $saved++;
                    $totalNominalSaved += $jumlah;
                } else {
                    $skipped++;
                    $skipReasons[] = "Rekening {$kodeRek}: Nominal Rp " . number_format($jumlah, 0, ',', '.') . " melebihi sisa pagu Rp " . number_format(max(0, $sisaPaguRekening), 0, ',', '.');
                }
            } else {
                $skipped++;
                $skipReasons[] = "Kode rekening {$kodeRek} tidak terdaftar di sistem";
            }
        }

        if ($saved === 0) {
            return response()->json([
                'status'       => 'gagal',
                'pesan'        => 'Tidak ada transaksi realisasi keuangan yang valid untuk disimpan ke Buku Kas SPJ. Pastikan berkas memiliki Kode Rekening Belanja APBD resmi (5.x.xx...) dan Nilai Pengeluaran Kas nyata > 0.',
                'saved'        => 0,
                'skipped'      => $skipped,
                'skip_reasons' => array_slice($skipReasons, 0, 5),
            ]);
        }

        // Simpan / Perbarui Riwayat Dokumen Excel Studio
        $docId = null;
        if (!empty($workbookJson) || $saved > 0) {
            $wbStr = is_string($workbookJson) ? $workbookJson : json_encode($workbookJson);
            $doc = ExcelStudioDocument::updateOrCreate(
                [
                    'tahun_anggaran_id' => $tahunId,
                    'nama_file'         => $namaFile,
                ],
                [
                    'ukuran_bytes'     => (int) $request->input('ukuran_bytes', strlen($wbStr ?? '')),
                    'tipe_format'      => $tipeFormat,
                    'jumlah_baris'     => count($request->transaksi),
                    'jumlah_transaksi' => $saved,
                    'total_nominal'    => $totalNominalSaved,
                    'workbook_json'    => $wbStr,
                    'dibuat_oleh'      => $adminId,
                ]
            );
            $docId = $doc->id;
        }

        AuditTrail::log('SIMPAN_MASSAL', 'Realisasi Keuangan', "Simpan Massal {$saved} SPJ (Berkas: {$namaFile})", [
            'details' => "Menyimpan {$saved} transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: {$skipped}, Berkas: {$namaFile})",
        ]);

        return response()->json([
            'status'           => 'sukses',
            'pesan'            => "Berhasil menyimpan {$saved} transaksi SPJ ke database dari file '{$namaFile}'." . ($skipped > 0 ? " ({$skipped} baris dilewati)" : ""),
            'saved'            => $saved,
            'skipped'          => $skipped,
            'nama_file'        => $namaFile,
            'doc_id'           => $docId,
            'total_nominal'    => $totalNominalSaved,
            'total_formatted'  => 'Rp ' . number_format($totalNominalSaved, 0, ',', '.'),
            'skip_reasons'     => array_slice($skipReasons, 0, 5)
        ]);
    }

    /**
     * Daftar Semua Berkas Excel Studio Tersimpan
     */
    public function daftarBerkasExcel()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        $daftar = ExcelStudioDocument::where('tahun_anggaran_id', $tahunId)
            ->with('pembuat')
            ->orderByDesc('updated_at')
            ->get()
            ->map(function ($d) {
                return [
                    'id'               => $d->id,
                    'nama_file'        => $d->nama_file,
                    'ukuran_formatted' => $d->ukuran_bytes > 1048576 ? round($d->ukuran_bytes / 1048576, 1) . ' MB' : round($d->ukuran_bytes / 1024, 1) . ' KB',
                    'tipe_format'      => $d->tipe_format,
                    'jumlah_baris'     => $d->jumlah_baris,
                    'jumlah_transaksi' => $d->jumlah_transaksi,
                    'total_nominal'    => (float) $d->total_nominal,
                    'total_formatted'  => 'Rp ' . number_format($d->total_nominal, 0, ',', '.'),
                    'dibuat_pada'      => $d->updated_at ? $d->updated_at->format('d/m/Y H:i') : '-',
                    'pembuat'          => $d->pembuat?->nama ?? 'Admin',
                ];
            });

        return response()->json([
            'status' => 'sukses',
            'daftar' => $daftar
        ]);
    }

    /**
     * Ambil Isi Workbook Excel Studio untuk Diedit Kembali (Mendukung ID atau Nama File)
     */
    public function ambilBerkasExcel($id)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        $doc = null;
        if (is_numeric($id)) {
            $doc = ExcelStudioDocument::find($id);
        }
        if (!$doc) {
            $doc = ExcelStudioDocument::where('nama_file', $id)
                ->orWhere('nama_file', urldecode($id))
                ->first();
        }

        $namaFile = $doc?->nama_file ?? (is_string($id) ? urldecode($id) : 'Berkas_Excel.xlsx');

        // Ambil transaksi terkait dari database
        $transaksiTerkait = RealizationTransaction::where('tahun_anggaran_id', $tahunId)
            ->where(function($q) use ($namaFile) {
                $q->where('nama_dokumen', $namaFile)
                  ->orWhere('nomor_spj', 'like', "%" . pathinfo($namaFile, PATHINFO_FILENAME) . "%");
            })
            ->with(['rekeningBelanja', 'subKegiatan'])
            ->orderBy('id')
            ->get()
            ->map(fn($t) => [
                'nomor_spj' => $t->nomor_spj,
                'tanggal'   => $t->tanggal,
                'kode_sub'  => $t->subKegiatan?->kode ?? '',
                'kode_rek'  => $t->rekeningBelanja?->kode ?? '',
                'uraian'    => $t->uraian,
                'jumlah'    => (float) $t->jumlah,
                'vendor'    => $t->penerima_atau_vendor ?? '',
                'catatan'   => $t->catatan ?? '',
            ]);

        return response()->json([
            'status'           => 'sukses',
            'id'               => $doc?->id ?? 0,
            'nama_file'        => $namaFile,
            'tipe_format'      => $doc?->tipe_format ?? 'BERKAS_KUSTOM',
            'jumlah_transaksi' => $doc?->jumlah_transaksi ?? count($transaksiTerkait),
            'total_nominal'    => (float) ($doc?->total_nominal ?? $transaksiTerkait->sum('jumlah')),
            'workbook_json'    => $doc?->workbook_json ?? null,
            'transaksi'        => $transaksiTerkait,
        ]);
    }

    /**
     * Hapus Dokumen Excel Studio
     */
    public function hapusBerkasExcel($id)
    {
        $doc = ExcelStudioDocument::findOrFail($id);
        $namaFile = $doc->nama_file;
        $doc->delete();

        AuditTrail::log('HAPUS_BERKAS_EXCEL', 'Realisasi Keuangan', "Hapus Berkas Excel Studio: {$namaFile}", [
            'details' => "Menghapus berkas {$namaFile} dari daftar riwayat Excel Studio",
        ]);

        return response()->json([
            'status' => 'sukses',
            'pesan'  => "Berkas Excel '{$namaFile}' berhasil dihapus dari riwayat."
        ]);
    }

    public function tambah()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        // Ambil semua Sub Kegiatan beserta Rekening Belanja dan hitung sisa pagunya
        $daftarSubKegiatan = SubActivity::with(['rekeningBelanja'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) {
                foreach ($sub->rekeningBelanja as $rek) {
                    $terpakai = RealizationTransaction::where('rekening_belanja_id', $rek->id)->sum('jumlah');
                    $rek->terpakai = $terpakai;
                    $rek->sisa_pagu = max(0, $rek->pagu - $terpakai);
                }
                return $sub;
            });

        return view('realisasi_keuangan.tambah', compact('daftarSubKegiatan', 'tahunAktif'));
    }

    public function simpan(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        // Bersihkan pemisah ribuan dan desimal (,00 / .00) agar murni integer rupiah
        if ($request->has('jumlah')) {
            $rawJumlah = trim((string)$request->jumlah);
            $rawJumlah = preg_replace('/\.(00|0)$/', '', $rawJumlah);
            $rawJumlah = preg_replace('/,[0-9]{1,2}$/', '', $rawJumlah);
            $cleanJumlah = preg_replace('/[^0-9]/', '', $rawJumlah);
            $request->merge(['jumlah' => $cleanJumlah]);
        }

        $request->validate([
            'nomor_spj'            => [
                'required',
                'string',
                'max:100',
                Rule::unique('transaksi_realisasi', 'nomor_spj')->where('tahun_anggaran_id', $tahunId),
            ],
            'tanggal'              => 'required|date',
            'sub_kegiatan_id'      => 'required|exists:sub_kegiatan,id',
            'rekening_belanja_id'  => 'required|exists:rekening_belanja,id',
            'jumlah'               => 'required|numeric|min:1',
            'uraian'               => 'required|string|max:500',
            'penerima_atau_vendor' => 'nullable|string|max:200',
            'catatan'              => 'nullable|string',
            'berkas'               => 'nullable|array',
            'berkas.*'             => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_spj.unique' => 'Nomor SPJ :input sudah terdaftar pada tahun anggaran aktif. Gunakan nomor SPJ yang berbeda.',
        ]);

        $rekening = Account::with('subKegiatan.kegiatan.program')->findOrFail($request->rekening_belanja_id);

        // Validasi Anti-Jebol Pagu (Poin 15)
        $realisasiSaatIni = RealizationTransaction::where('rekening_belanja_id', $rekening->id)->sum('jumlah');
        $sisaPaguRekening = (float) $rekening->pagu - $realisasiSaatIni;

        if ((float) $request->jumlah > $sisaPaguRekening) {
            return back()->withInput()->withErrors([
                'jumlah' => "Nilai SPJ (Rp " . number_format($request->jumlah, 0, ',', '.') . ") melebihi sisa pagu rekening belanja! (Sisa Pagu Rekening: Rp " . number_format($sisaPaguRekening, 0, ',', '.') . "). Transaksi ditolak.",
            ]);
        }

        // Upload Multiple Berkas (Poin 14)
        $daftarBerkas = [];
        if ($request->hasFile('berkas')) {
            foreach ($request->file('berkas') as $file) {
                $nama = $file->getClientOriginalName();
                $path = $file->store('bukti_spj', 'public');
                $daftarBerkas[] = [
                    'nama' => $nama,
                    'path' => $path,
                ];
            }
        }

        $transaksi = RealizationTransaction::create([
            'tahun_anggaran_id'    => $tahunAktif?->id ?? 1,
            'rekening_belanja_id'  => $rekening->id,
            'sub_kegiatan_id'      => $rekening->sub_kegiatan_id,
            'kegiatan_id'          => $rekening->subKegiatan?->kegiatan_id,
            'program_id'           => $rekening->subKegiatan?->kegiatan?->program_id,
            'tanggal'              => $request->tanggal,
            'nomor_spj'            => $request->nomor_spj,
            'uraian'               => $request->uraian,
            'jumlah'               => $request->jumlah,
            'penerima_atau_vendor' => $request->penerima_atau_vendor,
            'catatan'              => $request->catatan,
            'nama_dokumen'         => !empty($daftarBerkas) ? $daftarBerkas[0]['nama'] : null,
            'path_dokumen'         => !empty($daftarBerkas) ? json_encode($daftarBerkas) : null,
            'dibuat_oleh'          => auth()->id(),
        ]);

        AuditTrail::log('TAMBAH', 'Realisasi SPJ', $transaksi->nomor_spj, [
            'details' => "Mencatat SPJ {$transaksi->nomor_spj} sebesar Rp " . number_format($transaksi->jumlah, 0, ',', '.'),
        ]);

        return redirect()->route('realisasi-keuangan.index')
            ->with('sukses', "Transaksi SPJ {$transaksi->nomor_spj} berhasil disimpan.");
    }

    public function edit(RealizationTransaction $transaksi)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $transaksi->tahun_anggaran_id ?: $tahunAktif?->id;

        $daftarSubKegiatan = SubActivity::with(['rekeningBelanja'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($sub) use ($transaksi) {
                foreach ($sub->rekeningBelanja as $rek) {
                    $terpakai = RealizationTransaction::where('rekening_belanja_id', $rek->id)
                        ->where('id', '!=', $transaksi->id)
                        ->sum('jumlah');
                    $rek->terpakai = $terpakai;
                    $rek->sisa_pagu = max(0, $rek->pagu - $terpakai);
                }
                return $sub;
            });

        return view('realisasi_keuangan.edit', compact('transaksi', 'daftarSubKegiatan', 'tahunAktif'));
    }

    public function update(Request $request, RealizationTransaction $transaksi)
    {
        // Bersihkan pemisah ribuan dan desimal (,00 / .00) agar murni integer rupiah
        if ($request->has('jumlah')) {
            $rawJumlah = trim((string)$request->jumlah);
            $rawJumlah = preg_replace('/\.(00|0)$/', '', $rawJumlah);
            $rawJumlah = preg_replace('/,[0-9]{1,2}$/', '', $rawJumlah);
            $cleanJumlah = preg_replace('/[^0-9]/', '', $rawJumlah);
            $request->merge(['jumlah' => $cleanJumlah]);
        }

        $request->validate([
            'nomor_spj'            => [
                'required',
                'string',
                'max:100',
                Rule::unique('transaksi_realisasi', 'nomor_spj')
                    ->where('tahun_anggaran_id', $transaksi->tahun_anggaran_id ?? 1)
                    ->ignore($transaksi->id),
            ],
            'tanggal'              => 'required|date',
            'sub_kegiatan_id'      => 'required|exists:sub_kegiatan,id',
            'rekening_belanja_id'  => 'required|exists:rekening_belanja,id',
            'jumlah'               => 'required|numeric|min:1',
            'uraian'               => 'required|string|max:500',
            'penerima_atau_vendor' => 'nullable|string|max:200',
            'catatan'              => 'nullable|string',
            'berkas'               => 'nullable|array',
            'berkas.*'             => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_spj.unique' => 'Nomor SPJ :input sudah terdaftar pada tahun anggaran ini. Gunakan nomor SPJ yang berbeda.',
        ]);

        $rekening = Account::findOrFail($request->rekening_belanja_id);

        // Validasi Anti-Jebol Pagu (kecualikan transaksi yang sedang diedit)
        $realisasiLain = RealizationTransaction::where('rekening_belanja_id', $rekening->id)
            ->where('id', '!=', $transaksi->id)
            ->sum('jumlah');
        $sisaPaguRekening = (float) $rekening->pagu - $realisasiLain;

        if ((float) $request->jumlah > $sisaPaguRekening) {
            return back()->withInput()->withErrors([
                'jumlah' => "Nilai SPJ (Rp " . number_format($request->jumlah, 0, ',', '.') . ") melebihi sisa pagu rekening belanja! (Sisa Pagu Rekening: Rp " . number_format($sisaPaguRekening, 0, ',', '.') . "). Transaksi ditolak.",
            ]);
        }

        $data = [
            'rekening_belanja_id'  => $rekening->id,
            'sub_kegiatan_id'      => $rekening->sub_kegiatan_id,
            'kegiatan_id'          => $rekening->subKegiatan?->kegiatan_id,
            'program_id'           => $rekening->subKegiatan?->kegiatan?->program_id,
            'tanggal'              => $request->tanggal,
            'nomor_spj'            => $request->nomor_spj,
            'uraian'               => $request->uraian,
            'jumlah'               => $request->jumlah,
            'penerima_atau_vendor' => $request->penerima_atau_vendor,
            'catatan'              => $request->catatan,
        ];

        if ($request->hasFile('berkas')) {
            $daftarBerkas = $transaksi->daftar_berkas ?: [];
            foreach ($request->file('berkas') as $file) {
                $nama = $file->getClientOriginalName();
                $path = $file->store('bukti_spj', 'public');
                $daftarBerkas[] = [
                    'nama' => $nama,
                    'path' => $path,
                ];
            }
            $data['nama_dokumen'] = $daftarBerkas[0]['nama'];
            $data['path_dokumen'] = json_encode($daftarBerkas);
        }

        $transaksi->update($data);

        AuditTrail::log('UBAH', 'Realisasi SPJ', $transaksi->nomor_spj, [
            'details' => "Memperbarui SPJ {$transaksi->nomor_spj}",
        ]);

        return redirect()->route('realisasi-keuangan.index')
            ->with('sukses', "Transaksi SPJ {$transaksi->nomor_spj} berhasil diperbarui.");
    }

    public function hapus(RealizationTransaction $transaksi)
    {
        $nomor = $transaksi->nomor_spj;
        $transaksi->delete();

        AuditTrail::log('HAPUS', 'Realisasi SPJ', $nomor, [
            'details' => "Menghapus SPJ {$nomor}",
        ]);

        return back()->with('sukses', "Transaksi SPJ {$nomor} berhasil dihapus.");
    }

    /**
     * Export Data SPJ Realisasi Keuangan ke Berkas Excel / CSV
     */
    public function exportExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Realisasi_Keuangan_SPJ_' . date('Ymd_His') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['nomor_spj', 'tanggal', 'kode_sub_kegiatan', 'nama_sub_kegiatan', 'kode_rekening', 'nama_rekening', 'uraian', 'jumlah', 'vendor', 'catatan']);

            $tahunAktif = Year::where('is_aktif', true)->first();
            $query = RealizationTransaction::with(['subKegiatan', 'rekeningBelanja'])
                ->when($tahunAktif, fn($q) => $q->where('tahun_anggaran_id', $tahunAktif->id))
                ->orderBy('tanggal', 'asc');

            foreach ($query->cursor() as $t) {
                fputcsv($handle, [
                    $t->nomor_spj,
                    $t->tanggal ? date('Y-m-d', strtotime($t->tanggal)) : '',
                    $t->subKegiatan?->kode ?? '',
                    $t->subKegiatan?->nama ?? '',
                    $t->rekeningBelanja?->kode ?? '',
                    $t->rekeningBelanja?->nama ?? '',
                    $t->uraian,
                    $t->jumlah,
                    $t->penerima_atau_vendor ?? '',
                    $t->catatan ?? '',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Download Template CSV untuk Import SPJ
     */
    public function templateExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_Import_SPJ.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['nomor_spj', 'tanggal', 'kode_sub_kegiatan', 'kode_rekening', 'uraian', 'jumlah', 'vendor', 'catatan']);
            fputcsv($handle, ['SPJ/APTIKA/001/2026', '2026-02-10', '2.16.03.1.01.0004', '5.1.02.02.015.00002', 'Pembayaran Sewa Lisensi Domain', '50000000', 'PT. Cloudflare Tech', 'Termin 1']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Import Transaksi SPJ dari Berkas Excel/CSV
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'berkas_excel' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        $file = $request->file('berkas_excel');
        $filePath = $file->getRealPath();
        
        // Deteksi Delimiter (Koma ',' atau Titik Koma ';')
        $firstLine = file_get_contents($filePath, false, null, 0, 1024);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $handle = fopen($filePath, 'r');
        // Lewati baris header
        $header = fgetcsv($handle, 2000, $delimiter);

        $imported = 0;
        $skipped = 0;
        $adminId = auth()->id() ?? 1;

        while (($row = fgetcsv($handle, 2000, $delimiter)) !== false) {
            if (empty($row[0]) || empty($row[2]) || empty($row[3])) continue;

            $nomorSpj   = trim($row[0]);
            $tanggalRaw = trim($row[1] ?? '');
            $tanggal    = (!empty($tanggalRaw) && strtotime($tanggalRaw)) ? date('Y-m-d', strtotime($tanggalRaw)) : date('Y-m-d');
            $kodeSub    = trim($row[2]);
            $kodeRek    = trim($row[3]);
            $uraian     = trim($row[4] ?? 'Transaksi SPJ');
            
            // Bersihkan format nominal rupiah (buang desimal ,00/.00 jika ada)
            $rawJumlah  = trim((string)($row[5] ?? '0'));
            $rawJumlah  = preg_replace('/\.(00|0)$/', '', $rawJumlah);
            $rawJumlah  = preg_replace('/,[0-9]{1,2}$/', '', $rawJumlah);
            $jumlahStr  = preg_replace('/[^0-9]/', '', $rawJumlah);
            $jumlah     = (float) $jumlahStr;
            $vendor     = trim($row[6] ?? '');
            $catatan    = trim($row[7] ?? '');

            $sub = SubActivity::where('kode', $kodeSub)->where('tahun_anggaran_id', $tahunId)->first();
            if (!$sub) {
                // Cari alternatif tanpa tahun jika belum match
                $sub = SubActivity::where('kode', $kodeSub)->first();
            }

            $rek = null;
            if ($sub) {
                $rek = Account::where('kode', $kodeRek)->where('sub_kegiatan_id', $sub->id)->first();
            }
            if (!$rek) {
                $rek = Account::where('kode', $kodeRek)->first();
            }

            if ($sub && $rek && $jumlah > 0) {
                // Validasi Anti-Jebol Pagu
                $realisasiLain = RealizationTransaction::where('rekening_belanja_id', $rek->id)
                    ->where('nomor_spj', '!=', $nomorSpj)
                    ->sum('jumlah');
                $sisaPaguRekening = (float) $rek->pagu - $realisasiLain;

                if ($jumlah <= $sisaPaguRekening) {
                    RealizationTransaction::updateOrCreate(
                        [
                            'tahun_anggaran_id' => $tahunId,
                            'nomor_spj'         => $nomorSpj,
                        ],
                        [
                            'program_id'          => $sub->kegiatan?->program_id,
                            'kegiatan_id'         => $sub->kegiatan_id,
                            'sub_kegiatan_id'     => $sub->id,
                            'rekening_belanja_id' => $rek->id,
                            'tanggal'             => $tanggal,
                            'uraian'              => $uraian,
                            'jumlah'              => $jumlah,
                            'penerima_atau_vendor'=> $vendor,
                            'catatan'             => $catatan,
                            'dibuat_oleh'         => $adminId,
                        ]
                    );
                    $imported++;
                } else {
                    $skipped++;
                }
            } else {
                $skipped++;
            }
        }
        fclose($handle);

        AuditTrail::log('IMPORT', 'Realisasi Keuangan', "Import {$imported} Transaksi SPJ", [
            'details' => "Meng-import {$imported} baris transaksi SPJ dari berkas CSV/Excel (Dilewati: {$skipped})",
        ]);

        if ($imported > 0) {
            $msg = "Berhasil meng-import {$imported} transaksi SPJ secara otomatis.";
            if ($skipped > 0) {
                $msg .= " ({$skipped} baris dilewati karena rekening tidak cocok atau pagu tidak mencukupi).";
            }
            return back()->with('sukses', $msg);
        }

        return back()->with('peringatan', "Tidak ada transaksi yang di-import. Pastikan kode sub kegiatan dan rekening belanja sudah sesuai dengan template.");
    }
}
