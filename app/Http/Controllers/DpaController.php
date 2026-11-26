<?php

namespace App\Http\Controllers;

use App\Models\DpaDocument;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DpaController extends Controller
{
    /**
     * Tampilkan Halaman Dokumen DPA dengan Interactive PDF Viewer
     */
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        // Pastikan 6 file PDF DPA asli di root folder tersinkronisasi ke storage
        $this->sinkronisasiBerkasDpaAsli($tahunId, $tahunAktif?->tahun ?? '2026');

        $kategori = $request->query('kategori');
        $selectedId = $request->query('pilih');

        // Ambil seluruh arsip berkas DPA
        $dokumen = DpaDocument::with(['tahunAnggaran', 'diunggahOleh'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->orderBy('id', 'asc')
            ->get();

        // Tentukan dokumen DPA yang sedang aktif dipilih untuk ditampilkan di viewer
        $dokumenAktif = null;
        if ($selectedId) {
            $dokumenAktif = $dokumen->firstWhere('id', $selectedId);
        }
        if (!$dokumenAktif && $dokumen->isNotEmpty()) {
            $dokumenAktif = $dokumen->first();
        }

        return view('dpa.index', compact(
            'dokumen',
            'dokumenAktif',
            'kategori',
            'tahunAktif'
        ));
    }

    /**
     * Stream pratinjau file PDF langsung di browser (Inline viewer)
     */
    public function pratinjau(DpaDocument $dpa)
    {
        $storagePath = storage_path('app/public/' . $dpa->path_berkas);

        if (file_exists($storagePath)) {
            return response()->file($storagePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $dpa->nama_berkas . '"'
            ]);
        }

        // Cek juga jika ada di root project
        $rootPath = base_path($dpa->nama_berkas);
        if (file_exists($rootPath)) {
            return response()->file($rootPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $dpa->nama_berkas . '"'
            ]);
        }

        abort(404, 'Berkas fisik PDF tidak ditemukan pada server.');
    }

    /**
     * Unggah Berkas DPA Baru
     */
    public function simpanUnggah(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'kategori'       => 'required|in:MURNI,PERUBAHAN',
            'nomor_dpa'      => 'nullable|string|max:100',
            'berkas'         => 'required|file|mimes:pdf|max:30720', // Maks 30 MB PDF
            'jumlah_halaman' => 'nullable|integer|min:1',
            'catatan'        => 'nullable|string',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();
        $file = $request->file('berkas');
        $namaAsli = $file->getClientOriginalName();
        $path = $file->store('dpa', 'public');
        $ukuran = $file->getSize();

        $dpa = DpaDocument::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'tahun'             => (string) ($tahunAktif?->tahun ?? date('Y')),
            'kategori'          => $request->kategori,
            'judul'             => $request->judul,
            'nomor_dpa'         => $request->nomor_dpa,
            'nama_berkas'       => $namaAsli,
            'path_berkas'       => $path,
            'ukuran_berkas'     => $ukuran,
            'jumlah_halaman'    => $request->jumlah_halaman,
            'catatan'           => $request->catatan,
            'status'            => 'RESMI',
            'diunggah_oleh'     => auth()->id(),
        ]);

        AuditTrail::log('UNGGAH', 'Dokumen DPA', $dpa->judul, [
            'details' => "Mengunggah Dokumen DPA {$dpa->kategori}: {$dpa->judul}",
        ]);

        return redirect()->route('dpa.index', ['pilih' => $dpa->id])->with('sukses', "Dokumen DPA '{$dpa->judul}' berhasil diunggah dan siap ditampilkan.");
    }

    /**
     * Unduh Berkas PDF Asli
     */
    public function unduh(DpaDocument $dpa)
    {
        AuditTrail::log('UNDUH', 'Dokumen DPA', $dpa->judul, [
            'details' => "Mengunduh berkas DPA: {$dpa->nama_berkas}",
        ]);

        $storagePath = storage_path('app/public/' . $dpa->path_berkas);
        if (file_exists($storagePath)) {
            return response()->download($storagePath, $dpa->nama_berkas);
        }

        $rootPath = base_path($dpa->nama_berkas);
        if (file_exists($rootPath)) {
            return response()->download($rootPath, $dpa->nama_berkas);
        }

        return back()->with('peringatan', 'Berkas fisik tersimpan sebagai arsip resmi sistem.');
    }

    /**
     * Hapus Berkas DPA
     */
    public function hapus(DpaDocument $dpa)
    {
        $judul = $dpa->judul;
        if ($dpa->path_berkas && Storage::disk('public')->exists($dpa->path_berkas)) {
            Storage::disk('public')->delete($dpa->path_berkas);
        }
        $dpa->delete();

        AuditTrail::log('HAPUS', 'Dokumen DPA', $judul, [
            'details' => "Menghapus arsip DPA {$judul}",
        ]);

        return redirect()->route('dpa.index')->with('sukses', "Dokumen DPA '{$judul}' berhasil dihapus.");
    }

    /**
     * Helper untuk memastikan 6 file PDF asli di root terdaftar di database dan storage
     */
    private function sinkronisasiBerkasDpaAsli(?int $tahunId, string $tahun)
    {
        if (!$tahunId) return;

        $daftarFileAsli = [
            [
                'file'      => '2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf',
                'judul'     => 'DPA 2.16.03.1.01.0004 — Pengelolaan Nama Domain dan Sub Domain',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.01.0004/001/2026',
                'catatan'   => 'Pagu DPA Rp 125.300.000 (1 Rekening Belanja)',
            ],
            [
                'file'      => '2.16.03.1.02.0032 Penyediaan Akses Internet.pdf',
                'judul'     => 'DPA 2.16.03.1.02.0032 — Penyediaan Akses Internet',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.02.0032/001/2026',
                'catatan'   => 'Pagu DPA Rp 6.136.657.402 (13 Rekening Belanja)',
            ],
            [
                'file'      => '2.16.03.1.02.0033 Koordinasi pembangunan dan_atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SP.pdf',
                'judul'     => 'DPA 2.16.03.1.02.0033 — Pembangunan & Pengembangan Aplikasi Khusus SPBE',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.02.0033/001/2026',
                'catatan'   => 'Pagu DPA Rp 257.653.200 (6 Rekening Belanja)',
            ],
            [
                'file'      => '2.16.03.1.02.0034 Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyu.pdf',
                'judul'     => 'DPA 2.16.03.1.02.0034 — Kebijakan & Tata Kelola SPBE Pemprov Kalbar',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.02.0034/001/2026',
                'catatan'   => 'Pagu DPA Rp 282.802.700 (9 Rekening Belanja)',
            ],
            [
                'file'      => '2.16.03.1.02.0035 Koordinasi dan Fasilitasi Promosi Literasi SPBEdan_atau kolaborasi penyelenggaraan SPBE.pdf',
                'judul'     => 'DPA 2.16.03.1.02.0035 — Promosi Literasi & Kolaborasi SPBE',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.02.0035/001/2026',
                'catatan'   => 'Pagu DPA Rp 265.481.400 (6 Rekening Belanja)',
            ],
            [
                'file'      => '2.16.03.1.02.0037 Penyelenggaraan pusat kendali Pemerintah Daerah.pdf',
                'judul'     => 'DPA 2.16.03.1.02.0037 — Penyelenggaraan Pusat Kendali (Command Center)',
                'nomor_dpa' => 'DPA/A.1/2.16.03.1.02.0037/001/2026',
                'catatan'   => 'Pagu DPA Rp 509.300.000 (7 Rekening Belanja)',
            ],
        ];

        // Buat folder storage/app/public/dpa jika belum ada
        $targetDir = storage_path('app/public/dpa');
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        foreach ($daftarFileAsli as $item) {
            $sourceFile = base_path($item['file']);
            if (File::exists($sourceFile)) {
                $storageRelative = 'dpa/' . $item['file'];
                $targetFile = storage_path('app/public/' . $storageRelative);
                
                if (!File::exists($targetFile)) {
                    File::copy($sourceFile, $targetFile);
                }

                $fileSize = File::size($sourceFile);

                DpaDocument::firstOrCreate(
                    [
                        'tahun_anggaran_id' => $tahunId,
                        'nama_berkas'       => $item['file']
                    ],
                    [
                        'tahun'          => $tahun,
                        'kategori'       => 'MURNI',
                        'judul'          => $item['judul'],
                        'nomor_dpa'      => $item['nomor_dpa'],
                        'path_berkas'    => $storageRelative,
                        'ukuran_berkas'  => $fileSize,
                        'jumlah_halaman' => null,
                        'catatan'        => $item['catatan'],
                        'status'         => 'RESMI',
                        'diunggah_oleh'  => 1
                    ]
                );
            }
        }
    }
}

