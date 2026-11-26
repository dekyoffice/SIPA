@extends('layouts.app')

@section('judul', 'Backup & Pemulihan Basis Data')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS                              -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="hard-drive-download" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <!-- Eyebrow Badges & Hierarchy -->
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika (Aptika)</span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-bold text-blue-700">Backup &amp; Restore</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Cadangan &amp; Pemulihan Data
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Manajemen pencadangan basis data berkala (JSON/CSV) dan fasilitas pemulihan data sistem TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Status Badge -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Database Status: Sinkron</span>
                </span>
            </div>
        </div>

        <!-- Quick Access Metric Cards -->
        @php
            $totMaster = ($stats['program'] ?? 0) + ($stats['kegiatan'] ?? 0) + ($stats['sub'] ?? 0) + ($stats['rekening'] ?? 0);
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-4">
            
            <!-- Card 1: Total Entitas Master -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Entitas Master DPA</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        Hierarki
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ number_format($totMaster ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Record</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Program, Kegiatan, Sub Keg &amp; Rekening</span>
                </div>
            </div>

            <!-- Card 2: Transaksi SPJ -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Transaksi SPJ Realisasi</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Keuangan
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ number_format($stats['spj'] ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Transaksi</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                    <span>Tercatat lengkap dengan rincian rekening</span>
                </div>
            </div>

            <!-- Card 3: Jejak Audit -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Jejak Audit</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Keamanan
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ number_format($stats['audit'] ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Aktivitas</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="lock" class="w-3 h-3 text-indigo-600"></i>
                    <span>Siap disertakan dalam arsip cadangan</span>
                </div>
            </div>

        </div>
    </div>

    {{-- Notifikasi Sukses / Error --}}
    @if(session('sukses'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs flex items-center justify-between no-print" role="alert">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span class="text-xs sm:text-sm font-bold">{{ session('sukses') }}</span>
        </div>
        <button type="button" class="text-emerald-700 hover:text-emerald-900 cursor-pointer" onclick="this.parentElement.remove()">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs flex items-center justify-between no-print" role="alert">
        <div class="flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
            <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
        </div>
        <button type="button" class="text-rose-700 hover:text-rose-900 cursor-pointer" onclick="this.parentElement.remove()">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. DUA KARTU UTAMA: EXPORT & PEMULIHAN BASIS DATA                         -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Kartu 1: Export & Cadangan Data -->
        <div class="section-card p-5 bg-white relative overflow-hidden flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="download-cloud" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Export &amp; Cadangan Basis Data
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                            Unduh seluruh salinan data untuk arsip keamanan atau audit eksternal
                        </p>
                    </div>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed mb-4">
                    Pencadangan ini mencakup struktur tahun anggaran, program, kegiatan, sub kegiatan, rekening belanja, target fisik bulanan, serta riwayat transaksi realisasi kas SPJ secara utuh.
                </p>

                <!-- Ringkasan Data Box -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 mb-5">
                    <h3 class="text-xs font-bold text-slate-700 mb-2 flex items-center gap-1.5">
                        <i data-lucide="database" class="w-3.5 h-3.5 text-[#1d4ed8]"></i>
                        <span>Ringkasan Data Siap Cadang:</span>
                    </h3>
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Program:</span>
                            <span class="font-bold font-tabular text-slate-800">{{ $stats['program'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Kegiatan:</span>
                            <span class="font-bold font-tabular text-slate-800">{{ $stats['kegiatan'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Sub Kegiatan:</span>
                            <span class="font-bold font-tabular text-slate-800">{{ $stats['sub'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Rekening:</span>
                            <span class="font-bold font-tabular text-slate-800">{{ $stats['rekening'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Transaksi SPJ:</span>
                            <span class="font-bold font-tabular text-emerald-700">{{ $stats['spj'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-100">
                            <span>Log Audit:</span>
                            <span class="font-bold font-tabular text-indigo-700">{{ $stats['audit'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Export -->
            <div class="space-y-2.5 pt-2">
                <a href="{{ route('backup.export-json') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition cursor-pointer">
                    <i data-lucide="file-code-2" class="w-4 h-4"></i>
                    <span>Unduh Full Backup Database (.JSON)</span>
                </a>
                <a href="{{ route('backup.export-csv') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                    <span>Export Rekapitulasi Anggaran (.CSV)</span>
                </a>
            </div>
        </div>

        <!-- Kartu 2: Pemulihan Basis Data (Restore) -->
        <div class="section-card p-5 bg-white relative overflow-hidden flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-200 shadow-2xs shrink-0">
                        <i data-lucide="upload-cloud" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Pemulihan Basis Data (Restore)
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                            Pulihkan data transaksi dan master SIPA dari berkas cadangan JSON
                        </p>
                    </div>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed mb-4">
                    Unggah berkas cadangan JSON yang sebelumnya diunduh dari sistem ini untuk mengembalikan kondisi data secara akurat.
                </p>

                <!-- Alert Keamanan -->
                <div class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200 text-amber-900 text-xs flex items-start gap-2.5 mb-5">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-700 shrink-0 mt-0.5"></i>
                    <div class="leading-relaxed">
                        <strong class="font-bold block mb-0.5">Peringatan Integritas Data:</strong>
                        <span>Proses pemulihan akan memperbarui rekaman basis data yang cocok. Pastikan berkas cadangan berasal dari sumber yang terverifikasi dan resmi.</span>
                    </div>
                </div>
            </div>

            <!-- Form Restore -->
            <form action="{{ route('backup.import-json') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Pilih Berkas Cadangan JSON (.json) <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="berkas_json" class="form-control form-control-sm rounded-xl" accept=".json,.txt" required>
                    <div class="text-[11px] text-slate-400 mt-1">Format resmi hasil cadangan SIPA Anggaran</div>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-xs transition cursor-pointer"
                    onclick="return confirm('Apakah Anda yakin ingin memulihkan basis data dari berkas cadangan ini? Tindakan ini akan menyinkronkan data yang ada.')">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    <span>Mulai Pulihkan Basis Data</span>
                </button>
            </form>
        </div>

    </div>

</div>
@endsection

