@extends('layouts.app')

@section('judul', 'Dasbor Pengendalian Anggaran')
@section('judul-laporan-cetak', 'LAPORAN PENGENDALIAN DAN REALISASI ANGGARAN (SIPA)')

@push('style-tambahan')
<style>
    /* ========================================================================= */
    /* GAYA TAMPILAN DASBOR DI LAYAR (MODERN ROYAL BLUE - SIPA ANGGARAN)        */
    /* ========================================================================= */
    .section-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 4px 14px -2px rgba(0, 0, 0, 0.04);
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .section-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 18px -2px rgba(0, 0, 0, 0.07);
    }
    .quick-card {
        border-radius: 18px;
        padding: 1.15rem 1.25rem;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .quick-card:hover {
        transform: translateY(-2px);
    }
    .bar-row-item {
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        background: #ffffff;
        padding: 1rem 1.25rem;
        transition: all 0.2s ease;
    }
    .bar-row-item:hover {
        background: #f8fafc;
        border-color: #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .category-tab-btn.active {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(29, 78, 216, 0.3) !important;
        border-color: #1d4ed8 !important;
    }
    .diagram-tab-btn.active {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(29, 78, 216, 0.3) !important;
        border-color: #1d4ed8 !important;
    }

    /* ========================================================================= */
    /* FORMAT KHUSUS CETAK RESMI PEMERINTAHAN (A4 PORTRAIT — LAPORAN SIPA)       */
    /* ========================================================================= */
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm 12mm;
        }

        /* Sembunyikan elemen layar */
        .screen-dasbor-container,
        .no-print,
        .btn,
        button,
        select,
        form,
        input,
        #sidebarNav,
        #sidebarOverlay,
        header {
            display: none !important;
        }

        /* Tampilkan kontainer laporan cetak resmi */
        .cetak-dasbor-container {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            color: #000000 !important;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .print-page-break {
            page-break-before: always !important;
            break-before: page !important;
            display: block !important;
            height: 1px !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .avoid-break {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        /* 1. Baris Ringkasan KPI: 4 Kolom Bersih Tanpa Kotak & Badge */
        .kpi-ringkasan-cetak {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            width: 100% !important;
            border-top: 1.5px solid #000000 !important;
            border-bottom: 1.5px solid #000000 !important;
            padding: 7px 0 !important;
            margin-bottom: 12px !important;
            background: transparent !important;
        }

        .kpi-col {
            padding: 0 10px !important;
            border-right: 1px solid #cbd5e1 !important;
        }

        .kpi-col-last {
            border-right: none !important;
        }

        .kpi-label {
            font-size: 7.5pt !important;
            font-weight: 700 !important;
            color: #475569 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            margin-bottom: 2px !important;
        }

        .kpi-value {
            font-size: 11.5pt !important;
            font-weight: 800 !important;
            color: #000000 !important;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif !important;
            line-height: 1.2 !important;
            margin-bottom: 2px !important;
        }

        .kpi-sub {
            font-size: 7pt !important;
            color: #475569 !important;
            line-height: 1.25 !important;
        }

        .kpi-sub strong {
            color: #000000 !important;
        }

        /* 2. Grafik Kurva S: Tanpa Border / Shadow / Kotak */
        .kurva-s-cetak-wrapper {
            width: 100% !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin-bottom: 12px !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        #imgKurvaSPrint {
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            max-height: 220px !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* 3. Gaya Tabel Laporan Minimalis Kedinasan */
        .tabel-laporan-cetak {
            width: 100% !important;
            max-width: 100% !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            font-size: 8pt !important;
            color: #000000 !important;
            background: transparent !important;
            margin-bottom: 12px !important;
        }

        .tabel-laporan-cetak thead {
            display: table-header-group !important;
        }

        .tabel-laporan-cetak tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .tabel-laporan-cetak th {
            border-top: 1.5px solid #000000 !important;
            border-bottom: 1.5px solid #000000 !important;
            border-left: none !important;
            border-right: none !important;
            padding: 5px 6px !important;
            font-weight: 700 !important;
            font-size: 7.5pt !important;
            text-transform: uppercase !important;
            color: #000000 !important;
            background: transparent !important;
            letter-spacing: 0.02em !important;
            vertical-align: middle !important;
        }

        .tabel-laporan-cetak td {
            border-top: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-left: none !important;
            border-right: none !important;
            padding: 4.5px 6px !important;
            color: #000000 !important;
            vertical-align: middle !important;
            background: transparent !important;
            word-wrap: break-word !important;
        }

        .tabel-laporan-cetak tfoot td {
            border-top: 1.5px solid #000000 !important;
            border-bottom: 2px solid #000000 !important;
            border-left: none !important;
            border-right: none !important;
            font-weight: 800 !important;
            color: #000000 !important;
            background: transparent !important;
            padding: 5px 6px !important;
        }

        #kop-surat-cetak {
            display: block !important;
            margin-bottom: 8px !important;
        }

        #lembar-pengesahan-cetak {
            display: block !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin-top: 14px !important;
        }

        #lembar-pengesahan-cetak .lembar-pengesahan-komponen {
            margin-top: 12px !important;
        }
    }
</style>
@endpush

@section('konten')

{{-- ========================================================================= --}}
{{-- 1. TAMPILAN DASBOR DI LAYAR (MODERN ROYAL BLUE UI — SIPA ANGGARAN)        --}}
{{-- ========================================================================= --}}
<div class="screen-dasbor-container d-print-none space-y-4">

    <!-- ========================================================================= -->
    <!-- 1.1 HEADER UTAMA: NAMA WEB & KONTROL EKSEKUTIF                            -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            
            <!-- Left: Identitas Web / Nama WEB -->
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="folder-kanban" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <!-- Eyebrow Badge & Hierarchy -->
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika (Aptika)</span>
                        @if($tahunAktif?->is_locked)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <i data-lucide="lock" class="w-3 h-3"></i> Terkunci (Final)
                            </span>
                        @endif
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Dasbor Pengendalian
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-0.5">
                        Sistem Informasi Pengendalian &amp; Evaluasi Anggaran Realisasi Belanja DPA TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Executive Controls & Year Selector -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <!-- Dropdown Tahun Anggaran -->
                <form method="GET" action="{{ route('dasbor') }}" class="inline-flex items-center">
                    <div class="relative inline-flex items-center">
                        <select name="tahun_id" onchange="this.form.submit()" class="appearance-none text-xs font-bold bg-white hover:bg-slate-50 border border-slate-200 rounded-xl pl-3.5 pr-8 py-2 text-slate-700 shadow-2xs focus:ring-2 focus:ring-blue-500/20 focus:outline-hidden cursor-pointer transition">
                            @foreach($semuaTahun as $th)
                                <option value="{{ $th->id }}" {{ $th->id == $tahunAktif?->id ? 'selected' : '' }}>
                                    Tahun {{ $th->tahun }} {{ $th->is_aktif ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </form>

                <button onclick="cetakDasbor()" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]" title="Cetak Ringkasan">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Cetak</span>
                </button>

                @if(auth()->user()?->canEdit())
                <a href="{{ route('realisasi-keuangan.tambah') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>+ SPJ Baru</span>
                </a>
                @endif
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 1.2 QUICK ACCESS METRIC CARDS                                             -->
        <!-- ========================================================================= -->
        <div class="pt-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-600"></i>
                    Quick Access &amp; Ringkasan Utama
                </span>
                <span class="text-xs text-slate-400 font-semibold">{{ $jumlahSubKegiatan }} Sub Kegiatan Terdaftar</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                
                <!-- CARD 1 (FEATURED ROYAL BLUE CARD) -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Pagu DPA</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">100% ALOKASI</span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-mono tracking-tight mb-1 text-white">
                            Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-3 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="layers" class="w-3 h-3 inline mr-1 text-blue-200"></i>{{ $jumlahSubKegiatan }} Sub Kegiatan</span>
                        <span class="font-bold text-white">{{ $jumlahProgram }} Program</span>
                    </div>
                </div>

                <!-- CARD 2: REALISASI KEUANGAN (WHITE CLEAN CARD) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Realisasi Keuangan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-mono border border-blue-200/60">
                                {{ number_format($persenSerapan ?? 0, 1) }}%
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-mono tracking-tight text-slate-800 mb-1">
                            Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ min(100, $persenSerapan ?? 0) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Serapan Kas SPJ Terverifikasi</span>
                    </div>
                </div>

                <!-- CARD 3: REALISASI FISIK AKTUAL -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Capaian Fisik</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60' }} font-mono">
                                {{ $deviasiTotal !== null ? ($deviasiTotal >= 0 ? "+$deviasiTotal%" : "$deviasiTotal%") : '-' }}
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-mono tracking-tight text-slate-800 mb-1">
                            {{ number_format($avgRealisasiFisik ?? 0, 1) }}%
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: {{ min(100, $avgRealisasiFisik ?? 0) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">{{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'Progres Fisik Lebih Cepat' : 'Progres Fisik Tertinggal' }}</span>
                    </div>
                </div>

                <!-- CARD 4: SISA PAGU ANGGARAN -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Sisa Pagu Anggaran</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 font-mono border border-emerald-200/60">
                                {{ ($totalPagu ?? 0) > 0 ? number_format((($sisaAnggaran ?? 0) / $totalPagu) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-mono tracking-tight text-emerald-700 mb-1">
                            Rp {{ number_format($sisaAnggaran ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: {{ ($totalPagu ?? 0) > 0 ? min(100, (($sisaAnggaran ?? 0) / $totalPagu) * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Sisa Dana Siap Digunakan</span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 1.3 BAR LIST NOMINAL ANGGARAN PER KATEGORI                                -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white">
        
        <!-- Header Section: Judul & Tab Switcher Kategori -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-3 mb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-[#1d4ed8]"></i>
                    Bar List Nominal Anggaran per Kategori
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Rincian alokasi pagu, realisasi serapan SPJ, dan sisa anggaran per kategori DPA TA {{ $tahunAktif?->tahun ?? date('Y') }}
                </p>
            </div>

            <!-- Tab Switcher Kategori -->
            <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200/80 shrink-0 text-xs font-bold gap-1">
                <button type="button" onclick="switchCategoryTab('akun')" id="tabBtnAkun" class="category-tab-btn active px-3.5 py-1.5 rounded-lg transition-all text-xs font-bold cursor-pointer">
                    <i data-lucide="tags" class="w-3.5 h-3.5 inline mr-1"></i> Kategori Belanja
                </button>
                <button type="button" onclick="switchCategoryTab('subkeg')" id="tabBtnSubkeg" class="category-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all text-xs font-bold cursor-pointer">
                    <i data-lucide="diagram-3" class="w-3.5 h-3.5 inline mr-1"></i> Sub Kegiatan Aptika
                </button>
                <button type="button" onclick="switchCategoryTab('triwulan')" id="tabBtnTriwulan" class="category-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all text-xs font-bold cursor-pointer">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 inline mr-1"></i> Anggaran Kas Triwulan
                </button>
            </div>
        </div>

        <!-- TAB 1: DAFTAR BAR NOMINAL PER KATEGORI BELANJA (DEFAULT) -->
        <div id="contentTabAkun" class="space-y-3">
            @forelse($rekapJenisBelanja as $index => $jb)
                @php
                    $persenBar = min(100, (float)($jb['persen'] ?? 0));
                    $colorBar = $persenBar >= 80 ? 'bg-emerald-600' : ($persenBar >= 40 ? 'bg-[#1d4ed8]' : 'bg-blue-500');
                    $sisaKategori = $jb['sisa'] ?? max(0, ($jb['pagu'] ?? 0) - ($jb['realisasi'] ?? 0));
                @endphp
                <div class="bar-row-item">
                    <!-- Top Row: Nama Kategori & Badge -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center font-bold text-xs shrink-0 border border-blue-100">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <span class="font-extrabold text-sm text-slate-800">{{ $jb['jenis'] }}</span>
                                <span class="text-[11px] text-slate-400 block">Akun Rekening DPA Bidang Aptika</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-[#1d4ed8] border border-blue-200 font-mono">
                                Serapan {{ number_format($jb['persen'] ?? 0, 1) }}%
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar Batang Nominal -->
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden mb-2.5">
                        <div class="h-full rounded-full {{ $colorBar }} transition-all duration-500" style="width: {{ $persenBar }}%"></div>
                    </div>

                    <!-- Nominal 3 Kolom: Pagu, Realisasi, Sisa -->
                    <div class="grid grid-cols-3 gap-2 text-xs pt-1.5 border-t border-slate-100">
                        <div>
                            <span class="text-slate-400 font-semibold block text-[10px] uppercase">Pagu Anggaran</span>
                            <span class="font-bold text-slate-800 font-mono text-xs sm:text-sm">Rp {{ number_format($jb['pagu'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold block text-[10px] uppercase">Realisasi SPJ</span>
                            <span class="font-extrabold text-[#1d4ed8] font-mono text-xs sm:text-sm">Rp {{ number_format($jb['realisasi'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-400 font-semibold block text-[10px] uppercase">Sisa Anggaran</span>
                            <span class="font-bold text-emerald-700 font-mono text-xs sm:text-sm">Rp {{ number_format($sisaKategori, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-slate-400 text-xs">
                    Belum ada data kategori belanja terdaftar.
                </div>
            @endforelse
        </div>

        <!-- TAB 2: DAFTAR BAR NOMINAL PER SUB KEGIATAN APTIKA -->
        <div id="contentTabSubkeg" class="hidden space-y-3">
            @forelse($subKegiatanList as $sub)
                <div class="bar-row-item">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-extrabold text-[#1d4ed8] bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-200/70">
                                    {{ $sub->kode }}
                                </span>
                                <span class="font-extrabold text-sm text-slate-800">{{ $sub->nama }}</span>
                            </div>
                            <span class="text-[11px] text-slate-400 block mt-0.5">{{ $sub->kegiatan?->program?->nama ?? 'Program Pengelolaan Aplikasi Informatika' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-blue-50 text-[#1d4ed8] border border-blue-200 font-mono">
                                Keu: {{ number_format($sub->persen_keuangan ?? 0, 1) }}%
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-50 text-amber-700 border border-amber-200 font-mono">
                                Fisik: {{ number_format($sub->persen_fisik ?? 0, 1) }}%
                            </span>
                            @if($sub->deviasi !== null)
                                @if($sub->deviasi >= 0)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 font-mono">
                                        +{{ $sub->deviasi }}%
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 font-mono">
                                        {{ $sub->deviasi }}%
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Dual Bar Progress: Keuangan & Fisik -->
                    <div class="space-y-1.5 mb-2.5">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden" title="Realisasi Keuangan: {{ $sub->persen_keuangan ?? 0 }}%">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ min(100, $sub->persen_keuangan ?? 0) }}%"></div>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden" title="Capaian Fisik: {{ $sub->persen_fisik ?? 0 }}%">
                            <div class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: {{ min(100, $sub->persen_fisik ?? 0) }}%"></div>
                        </div>
                    </div>

                    <!-- Nominal Info -->
                    <div class="flex flex-wrap justify-between items-center text-xs pt-1.5 border-t border-slate-100 gap-2">
                        <div class="flex items-center gap-4">
                            <span><strong class="text-slate-400">Pagu:</strong> <span class="font-mono font-bold text-slate-800">Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}</span></span>
                            <span><strong class="text-slate-400">Realisasi:</strong> <span class="font-mono font-bold text-[#1d4ed8]">Rp {{ number_format($sub->realisasi_keuangan ?? 0, 0, ',', '.') }}</span></span>
                            <span><strong class="text-slate-400">Sisa:</strong> <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($sub->sisa_pagu ?? 0, 0, ',', '.') }}</span></span>
                        </div>
                        @if(auth()->user()?->canEdit())
                        <div class="flex items-center gap-1.5 no-print">
                            <a href="{{ route('realisasi-keuangan.index') }}?sub_kegiatan_id={{ $sub->id }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-[#1d4ed8] hover:bg-blue-100 transition">
                                <i data-lucide="receipt" class="w-3 h-3 inline mr-1"></i> SPJ
                            </a>
                            <a href="{{ route('realisasi-fisik.detail', $sub->id) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 hover:bg-amber-100 transition">
                                <i data-lucide="pencil" class="w-3 h-3 inline mr-1"></i> Fisik
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-slate-400 text-xs">
                    Belum ada data sub kegiatan terdaftar.
                </div>
            @endforelse
        </div>

        <!-- TAB 3: ALOKASI KAS TRIWULAN (TW I - IV) -->
        <div id="contentTabTriwulan" class="hidden space-y-3">
            @php
                $twList = [
                    ['tw' => 'Triwulan I (Januari - Maret)', 'nominal' => $dataTriwulan['tw1'] ?? 0, 'color' => 'bg-blue-600', 'badge' => 'text-blue-700 bg-blue-50 border-blue-200'],
                    ['tw' => 'Triwulan II (April - Juni)', 'nominal' => $dataTriwulan['tw2'] ?? 0, 'color' => 'bg-indigo-600', 'badge' => 'text-indigo-700 bg-indigo-50 border-indigo-200'],
                    ['tw' => 'Triwulan III (Juli - September)', 'nominal' => $dataTriwulan['tw3'] ?? 0, 'color' => 'bg-amber-500', 'badge' => 'text-amber-700 bg-amber-50 border-amber-200'],
                    ['tw' => 'Triwulan IV (Oktober - Desember)', 'nominal' => $dataTriwulan['tw4'] ?? 0, 'color' => 'bg-emerald-600', 'badge' => 'text-emerald-700 bg-emerald-50 border-emerald-200'],
                ];
            @endphp
            @foreach($twList as $twi)
                @php
                    $pctTw = ($totalPagu ?? 0) > 0 ? round(($twi['nominal'] / $totalPagu) * 100, 1) : 0;
                @endphp
                <div class="bar-row-item">
                    <div class="flex justify-between items-center mb-1.5">
                        <span class="font-extrabold text-sm text-slate-800">{{ $twi['tw'] }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold border font-mono {{ $twi['badge'] }}">
                            Alokasi: {{ $pctTw }}%
                        </span>
                    </div>
                    <div class="text-base font-extrabold text-slate-900 font-mono mb-2">
                        Rp {{ number_format($twi['nominal'], 0, ',', '.') }}
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $twi['color'] }}" style="width: {{ min(100, $pctTw) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 1.4 DIAGRAM ANGGARAN (KURVA S & PERBANDINGAN SUB KEGIATAN)                 -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white">
        
        <!-- Header Section Diagram -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-3 mb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <i data-lucide="line-chart" class="w-5 h-5 text-[#1d4ed8]"></i>
                    Diagram Anggaran &amp; Kurva S
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Grafik akumulasi target rencana vs realisasi fisik &amp; keuangan kumulatif per bulan TA {{ $tahunAktif?->tahun ?? date('Y') }}
                </p>
            </div>

            <!-- View Switcher Diagram -->
            <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200/80 shrink-0 text-xs font-bold gap-1">
                <button type="button" onclick="switchDiagramView('kurvas')" id="tabBtnKurvaS" class="diagram-tab-btn active px-3.5 py-1.5 rounded-lg transition-all text-xs font-bold cursor-pointer">
                    <i data-lucide="activity" class="w-3.5 h-3.5 inline mr-1"></i> Kurva S Kumulatif
                </button>
                <button type="button" onclick="switchDiagramView('subkeg-chart')" id="tabBtnSubkegChart" class="diagram-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all text-xs font-bold cursor-pointer">
                    <i data-lucide="bar-chart-2" class="w-3.5 h-3.5 inline mr-1"></i> Perbandingan Sub Kegiatan
                </button>
            </div>
        </div>

        <!-- DIAGRAM VIEW 1: KURVA S KUMULATIF (CHART.JS) -->
        <div id="viewDiagramKurvaS" class="space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-2 text-xs">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-700">
                        <span class="w-3 h-1 bg-slate-800 rounded"></span> Target Rencana Keuangan
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-bold text-amber-600">
                        <span class="w-3 h-1 bg-amber-500 rounded"></span> Target Rencana Fisik
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-bold text-[#1d4ed8]">
                        <span class="w-3 h-1 bg-[#1d4ed8] rounded"></span> Realisasi Keuangan (%)
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-bold text-emerald-600">
                        <span class="w-3 h-1 bg-emerald-500 rounded"></span> Realisasi Fisik Aktual (%)
                    </span>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-blue-50 text-[#1d4ed8] font-mono font-bold text-xs border border-blue-200">
                    Total Pagu: Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                </span>
            </div>

            <!-- Canvas Grafik Kurva S -->
            <div style="position: relative; height: 340px;" class="w-full">
                <canvas id="grafikKurvaS"></canvas>
            </div>
        </div>

        <!-- DIAGRAM VIEW 2: PERBANDINGAN SUB KEGIATAN (APEXCHARTS) -->
        <div id="viewDiagramSubkeg" class="hidden space-y-4">
            <div class="flex items-center justify-between text-xs pb-1">
                <span class="text-slate-500 font-medium">Perbandingan Pagu (Rp), Realisasi Keuangan (Rp), dan Capaian Fisik (%) per Sub Kegiatan</span>
                <a href="{{ route('drill-down.index') }}" class="btn btn-outline-primary btn-sm rounded-xl text-xs font-bold px-3 py-1">
                    <i data-lucide="table-2" class="w-3.5 h-3.5"></i> Buka Drill Down 5 Level
                </a>
            </div>
            <div id="grafikSubKegiatanDashboard" style="min-height: 340px;"></div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 1.5 ALL FILES STYLE TABLE: BUKU KAS & TRANSAKSI SPJ TERBARU              -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white">
        <div class="flex items-center justify-between mb-3.5 pb-2.5 border-b border-slate-100">
            <div>
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5">
                    <i data-lucide="receipt" class="w-4 h-4 text-[#1d4ed8]"></i>
                    Buku Kas &amp; Transaksi SPJ Terbaru
                </span>
                <p class="text-xs text-slate-500 mt-0.5">Daftar SPJ realisasi belanja terverifikasi terkini di sistem SIPA</p>
            </div>
            @if(auth()->user()?->canEdit())
            <a href="{{ route('realisasi-keuangan.index') }}" class="text-xs font-bold text-[#1d4ed8] hover:text-[#1e40af] flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-200">
                Lihat Semua SPJ <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
            @else
            <a href="{{ route('laporan.realisasi') }}" class="text-xs font-bold text-[#1d4ed8] hover:text-[#1e40af] flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-200">
                Lihat Laporan Realisasi <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="tabel-sipa">
                <thead>
                    <tr>
                        <th style="width: 150px;">Tanggal &amp; SPJ</th>
                        <th>Uraian Belanja</th>
                        <th>Sub Kegiatan</th>
                        <th style="width: 180px;" class="text-end">Jumlah Realisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerakhir as $trx)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#1d4ed8] flex items-center justify-center shrink-0 border border-blue-100">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</div>
                                    <code class="text-[10px] text-slate-500 bg-slate-100 px-1 py-0.5 rounded font-mono">{{ $trx->nomor_spj }}</code>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="font-semibold text-slate-800 text-xs text-truncate" style="max-width: 380px;" title="{{ $trx->uraian }}">{{ $trx->uraian }}</div>
                        </td>
                        <td>
                            <span class="font-mono text-xs text-[#1d4ed8] font-bold bg-blue-50 px-2 py-0.5 rounded border border-blue-100">{{ $trx->sub_kode }}</span>
                        </td>
                        <td class="text-end font-extrabold font-mono text-[#1d4ed8] text-xs sm:text-sm">
                            Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-slate-400 text-xs">Belum ada transaksi realisasi SPJ yang dicatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ========================================================================= --}}
{{-- 2. FORMAT KHUSUS CETAK RESMI (HANYA MUNCUL SAAT PRINT / EXPORT PDF)       --}}
{{-- ========================================================================= --}}
<div class="cetak-dasbor-container d-none d-print-block">

    {{-- ===================================================================== --}}
    {{-- HALAMAN 1 CETAK: RINGKASAN KPI, KURVA S, & ALOKASI KAS TRIWULAN       --}}
    {{-- ===================================================================== --}}
    <div class="print-page-1 avoid-break">

        {{-- 1. RINGKASAN KPI (4 KOLOM BERSIH TANPA KOTAK & TANPA BADGE) --}}
        <div class="kpi-ringkasan-cetak">
            <div class="kpi-col">
                <div class="kpi-label">Total Pagu DPA</div>
                <div class="kpi-value">Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ $jumlahSubKegiatan }} Sub Kegiatan &bull; {{ $jumlahProgram }} Program</div>
            </div>
            <div class="kpi-col">
                <div class="kpi-label">Realisasi Keuangan</div>
                <div class="kpi-value">Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">Serapan: <strong>{{ number_format($persenSerapan ?? 0, 1) }}%</strong></div>
            </div>
            <div class="kpi-col">
                <div class="kpi-label">Realisasi Fisik</div>
                <div class="kpi-value">{{ number_format($avgRealisasiFisik ?? 0, 1) }}%</div>
                <div class="kpi-sub">Tertimbang Pagu: <strong>{{ number_format($avgRealisasiFisik ?? 0, 1) }}%</strong></div>
            </div>
            <div class="kpi-col kpi-col-last">
                <div class="kpi-label">Sisa Anggaran Kas</div>
                <div class="kpi-value">Rp {{ number_format($sisaAnggaran ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">Deviasi: <strong>{{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? "+$deviasiTotal%" : "$deviasiTotal%" }}</strong></div>
            </div>
        </div>

        {{-- 2. GRAFIK KURVA S (TANPA BORDER / SHADOW / KOTAK PEMBUNGKUS) --}}
        <div class="kurva-s-cetak-wrapper">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 5px;">
                <div>
                    <div style="font-size: 8.5pt; font-weight: 800; color: #000000; text-transform: uppercase; letter-spacing: 0.02em;">
                        Kurva S &mdash; Rencana vs Realisasi Anggaran (Kumulatif)
                    </div>
                    <div style="font-size: 7pt; color: #475569;">
                        Pemantauan deviasi fisik (Rencana DPA vs Realisasi PPTK) dan keuangan (Target Bulanan vs SPJ) TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 6.8pt; font-weight: 600; color: #334155; white-space: nowrap;">
                    <span style="display: inline-flex; align-items: center; gap: 3px;">
                        <span style="display: inline-block; width: 12px; height: 1.5px; border-top: 2px dashed #1e293b;"></span> Target Keu
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 3px;">
                        <span style="display: inline-block; width: 12px; height: 1.5px; border-top: 2px dashed #d97706;"></span> Target Fisik
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 3px;">
                        <span style="display: inline-block; width: 12px; height: 2px; background: #1d4ed8;"></span> Realisasi Keu
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 3px;">
                        <span style="display: inline-block; width: 12px; height: 2px; background: #059669;"></span> Fisik Aktual
                    </span>
                </div>
            </div>
            <div style="text-align: center; width: 100%;">
                <img id="imgKurvaSPrint" src="" alt="Grafik Kurva S" style="width: 100%; max-height: 220px; object-fit: contain; display: block; margin: 0 auto;">
            </div>
        </div>

        {{-- 3. ALOKASI KAS PER TRIWULAN (TABEL MINIMALIS TANPA KOTAK) --}}
        @php
            $totalPaguVal = ($totalPagu ?? 0) > 0 ? $totalPagu : 1;
            $p1 = round((($dataTriwulan['tw1'] ?? 0) / $totalPaguVal) * 100, 1);
            $p2 = round((($dataTriwulan['tw2'] ?? 0) / $totalPaguVal) * 100, 1);
            $p3 = round((($dataTriwulan['tw3'] ?? 0) / $totalPaguVal) * 100, 1);
            $p4 = round((($dataTriwulan['tw4'] ?? 0) / $totalPaguVal) * 100, 1);
        @endphp
        <div style="margin-top: 4px;" class="avoid-break">
            <div style="font-size: 8pt; font-weight: 800; color: #000000; text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 3px;">
                Alokasi Anggaran Kas per Triwulan
            </div>
            <table class="tabel-laporan-cetak" style="margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="width: 25%; text-align: left;">Triwulan I (Jan - Mar)</th>
                        <th style="width: 25%; text-align: left;">Triwulan II (Apr - Jun)</th>
                        <th style="width: 25%; text-align: left;">Triwulan III (Jul - Sep)</th>
                        <th style="width: 25%; text-align: left;">Triwulan IV (Okt - Des)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="font-family: monospace; font-size: 8pt; font-weight: 700; color: #000000;">
                                Rp {{ number_format($dataTriwulan['tw1'] ?? 0, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 6.8pt; color: #475569;">Alokasi {{ $p1 }}% dari Pagu</div>
                        </td>
                        <td>
                            <div style="font-family: monospace; font-size: 8pt; font-weight: 700; color: #000000;">
                                Rp {{ number_format($dataTriwulan['tw2'] ?? 0, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 6.8pt; color: #475569;">Alokasi {{ $p2 }}% dari Pagu</div>
                        </td>
                        <td>
                            <div style="font-family: monospace; font-size: 8pt; font-weight: 700; color: #000000;">
                                Rp {{ number_format($dataTriwulan['tw3'] ?? 0, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 6.8pt; color: #475569;">Alokasi {{ $p3 }}% dari Pagu</div>
                        </td>
                        <td>
                            <div style="font-family: monospace; font-size: 8pt; font-weight: 700; color: #000000;">
                                Rp {{ number_format($dataTriwulan['tw4'] ?? 0, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 6.8pt; color: #475569;">Alokasi {{ $p4 }}% dari Pagu</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    {{-- PAGE BREAK BERSIH ANTARA HALAMAN 1 DAN HALAMAN 2 --}}
    <div class="print-page-break"></div>

    {{-- ===================================================================== --}}
    {{-- HALAMAN 2 CETAK: MATRIKS SUB KEGIATAN, REKAP BELANJA, & BUKU KAS SPJ   --}}
    {{-- ===================================================================== --}}
    <div class="print-page-2">

        {{-- 4. MATRIKS REALISASI SUB KEGIATAN --}}
        <div style="margin-bottom: 10px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4px;">
                <div>
                    <div style="font-size: 8.5pt; font-weight: 800; color: #000000; text-transform: uppercase; letter-spacing: 0.02em;">
                        Matriks Realisasi Sub Kegiatan Bidang Aplikasi Informatika
                    </div>
                    <div style="font-size: 7pt; color: #475569;">
                        Detail serapan anggaran kas dan progres kemajuan fisik TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </div>
                </div>
                <div style="font-size: 7pt; color: #475569; font-weight: 600;">
                    Total: {{ $jumlahSubKegiatan }} Sub Kegiatan
                </div>
            </div>

            <table class="tabel-laporan-cetak">
                <thead>
                    <tr>
                        <th style="width: 13%; text-align: left;">Kode Sub</th>
                        <th style="width: 35%; text-align: left;">Nama Sub Kegiatan</th>
                        <th style="width: 16%; text-align: right;">Pagu Anggaran</th>
                        <th style="width: 16%; text-align: right;">Realisasi Keu</th>
                        <th style="width: 7%; text-align: center;">Serapan</th>
                        <th style="width: 7%; text-align: center;">Fisik</th>
                        <th style="width: 6%; text-align: center;">Deviasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subKegiatanList as $sub)
                    <tr>
                        <td style="font-family: monospace; font-size: 7.5pt; font-weight: 700; color: #000000;">
                            {{ $sub->kode }}
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 8pt; line-height: 1.25; color: #000000;">
                                {{ $sub->nama }}
                            </div>
                        </td>
                        <td style="text-align: right; font-family: monospace; font-weight: 700; color: #000000; font-size: 7.5pt;">
                            Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}
                        </td>
                        <td style="text-align: right; font-family: monospace; font-weight: 700; color: #000000; font-size: 7.5pt;">
                            Rp {{ number_format($sub->realisasi_keuangan ?? 0, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center; font-family: monospace; font-weight: 700; font-size: 7.5pt; color: #000000;">
                            {{ number_format($sub->persen_keuangan ?? 0, 1) }}%
                        </td>
                        <td style="text-align: center; font-size: 7.5pt; color: #000000;">
                            @if($sub->ada_realisasi_fisik)
                                <span style="font-family: monospace; font-weight: 700;">{{ number_format($sub->persen_fisik ?? 0, 1) }}%</span>
                            @else
                                <span style="color: #64748b; font-size: 6.8pt; font-style: italic;">0.0%</span>
                            @endif
                        </td>
                        <td style="text-align: center; font-size: 7.5pt; color: #000000;">
                            @if($sub->deviasi !== null)
                                <span style="font-family: monospace; font-weight: 700;">
                                    {{ $sub->deviasi >= 0 ? '+' : '' }}{{ $sub->deviasi }}%
                                </span>
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 10px; color: #64748b;">Tidak ada data sub kegiatan terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: right; text-transform: uppercase; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            TOTAL / RATA-RATA:
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center; font-family: monospace; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            {{ number_format($persenSerapan ?? 0, 1) }}%
                        </td>
                        <td style="text-align: center; font-family: monospace; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            {{ number_format($avgRealisasiFisik ?? 0, 1) }}%
                        </td>
                        <td style="text-align: center; font-family: monospace; font-size: 7.5pt; font-weight: 800; padding: 6px;">
                            {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? "+$deviasiTotal%" : "$deviasiTotal%" }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- 5. REKAPITULASI KATEGORI BELANJA & TRANSAKSI SPJ TERAKHIR (2 KOLOM BERDAMPINGAN) --}}
        <div class="avoid-break" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 8px;">

            {{-- Kolom Kiri: Rekapitulasi Kategori Belanja DPA --}}
            <div>
                <div style="font-size: 8pt; font-weight: 800; color: #000000; text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 3px;">
                    Rekapitulasi Kategori Belanja DPA
                </div>
                <table class="tabel-laporan-cetak" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Kategori Belanja</th>
                            <th style="text-align: right; width: 32%;">Pagu (Rp)</th>
                            <th style="text-align: right; width: 32%;">Realisasi (Rp)</th>
                            <th style="text-align: center; width: 50px;">Serapan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapJenisBelanja as $jb)
                        <tr>
                            <td style="font-weight: 600; font-size: 7.5pt; color: #000000;">{{ $jb['jenis'] }}</td>
                            <td style="text-align: right; font-family: monospace; font-size: 7.5pt; color: #000000;">Rp {{ number_format($jb['pagu'] ?? 0, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-family: monospace; font-size: 7.5pt; font-weight: 700; color: #000000;">Rp {{ number_format($jb['realisasi'] ?? 0, 0, ',', '.') }}</td>
                            <td style="text-align: center; font-family: monospace; font-size: 7.5pt; font-weight: 700; color: #000000;">{{ number_format($jb['persen'] ?? 0, 1) }}%</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; font-size: 7pt;">Belum ada rekapitulasi kategori belanja.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kolom Kanan: Transaksi SPJ Terakhir --}}
            <div>
                <div style="font-size: 8pt; font-weight: 800; color: #000000; text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 3px;">
                    Buku Kas &mdash; Transaksi SPJ Terbaru
                </div>
                <table class="tabel-laporan-cetak" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="width: 80px; text-align: left;">Tanggal / SPJ</th>
                            <th style="text-align: left;">Uraian Belanja</th>
                            <th style="width: 85px; text-align: right;">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerakhir->take(3) as $trx)
                        <tr>
                            <td>
                                <div style="font-size: 7pt; font-weight: 700; color: #000000;">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</div>
                                <div style="font-size: 6.5pt; font-family: monospace; color: #475569;">{{ $trx->nomor_spj }}</div>
                            </td>
                            <td style="font-size: 7pt; color: #000000; line-height: 1.25;">
                                {{ Str::limit($trx->uraian, 36) }}
                            </td>
                            <td style="text-align: right; font-family: monospace; font-size: 7.5pt; font-weight: 700; color: #000000;">
                                Rp {{ number_format($trx->jumlah ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #64748b; font-size: 7pt; padding: 6px;">Belum ada transaksi realisasi SPJ.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

@endsection

@push('skrip-tambahan')
<style>
    .apexcharts-tooltip {
        box-shadow: 0 20px 35px -5px rgba(15, 23, 42, 0.18), 0 10px 15px -5px rgba(15, 23, 42, 0.1) !important;
        border: none !important;
        background: transparent !important;
        border-radius: 14px !important;
        overflow: visible !important;
        white-space: normal !important;
        z-index: 999999 !important;
        pointer-events: none !important;
    }
    .apexcharts-canvas,
    .apexcharts-svg,
    .apexcharts-inner,
    .apexcharts-graphical {
        overflow: visible !important;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Tab Switcher untuk Blok: Bar list nominal anggaran per kategori
    function switchCategoryTab(tabName) {
        document.getElementById('contentTabAkun').classList.add('hidden');
        document.getElementById('contentTabSubkeg').classList.add('hidden');
        document.getElementById('contentTabTriwulan').classList.add('hidden');

        document.getElementById('tabBtnAkun').classList.remove('active', 'text-white');
        document.getElementById('tabBtnSubkeg').classList.remove('active', 'text-white');
        document.getElementById('tabBtnTriwulan').classList.remove('active', 'text-white');

        document.getElementById('tabBtnAkun').classList.add('text-slate-600');
        document.getElementById('tabBtnSubkeg').classList.add('text-slate-600');
        document.getElementById('tabBtnTriwulan').classList.add('text-slate-600');

        if (tabName === 'akun') {
            document.getElementById('contentTabAkun').classList.remove('hidden');
            const btn = document.getElementById('tabBtnAkun');
            btn.classList.add('active');
            btn.classList.remove('text-slate-600');
        } else if (tabName === 'subkeg') {
            document.getElementById('contentTabSubkeg').classList.remove('hidden');
            const btn = document.getElementById('tabBtnSubkeg');
            btn.classList.add('active');
            btn.classList.remove('text-slate-600');
        } else if (tabName === 'triwulan') {
            document.getElementById('contentTabTriwulan').classList.remove('hidden');
            const btn = document.getElementById('tabBtnTriwulan');
            btn.classList.add('active');
            btn.classList.remove('text-slate-600');
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // View Switcher untuk Diagram anggaran
    function switchDiagramView(viewName) {
        document.getElementById('viewDiagramKurvaS').classList.add('hidden');
        document.getElementById('viewDiagramSubkeg').classList.add('hidden');

        document.getElementById('tabBtnKurvaS').classList.remove('active', 'text-white');
        document.getElementById('tabBtnSubkegChart').classList.remove('active', 'text-white');

        document.getElementById('tabBtnKurvaS').classList.add('text-slate-600');
        document.getElementById('tabBtnSubkegChart').classList.add('text-slate-600');

        if (viewName === 'kurvas') {
            document.getElementById('viewDiagramKurvaS').classList.remove('hidden');
            const btn = document.getElementById('tabBtnKurvaS');
            btn.classList.add('active');
            btn.classList.remove('text-slate-600');
        } else if (viewName === 'subkeg-chart') {
            document.getElementById('viewDiagramSubkeg').classList.remove('hidden');
            const btn = document.getElementById('tabBtnSubkegChart');
            btn.classList.add('active');
            btn.classList.remove('text-slate-600');
            window.dispatchEvent(new Event('resize'));
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // Fungsi Sinkronisasi Grafik ke Gambar Cetak dan Buka Dialog Cetak
    function cetakDasbor() {
        try {
            const canvas = document.getElementById('grafikKurvaS');
            const img = document.getElementById('imgKurvaSPrint');
            if (canvas && img) {
                img.src = canvas.toDataURL('image/png');
            }
        } catch (e) {
            console.error('Sinkronisasi cetak error:', e);
        }
        setTimeout(function() {
            window.print();
        }, 120);
    }

    window.addEventListener('beforeprint', function() {
        try {
            const canvas = document.getElementById('grafikKurvaS');
            const img = document.getElementById('imgKurvaSPrint');
            if (canvas && img) {
                img.src = canvas.toDataURL('image/png');
            }
        } catch (e) {}
    });

    // Data Kurva S dari Controller
    const labelBulan = @json($labelBulan);
    const dataRencana = @json($dataRencana);
    const dataTargetFisik = @json($dataTargetFisik);
    const dataRealisasiKeuangan = @json($dataRealisasiKeuangan);
    const dataNominalKeuangan = @json($dataNominalKeuangan);
    const dataRealisasiFisik = @json($dataRealisasiFisik);
    const totalPagu = {{ $totalPagu ?? 0 }};

    // Render Chart.js Kurva S dengan tema warna Royal Blue / Login
    const ctx = document.getElementById('grafikKurvaS').getContext('2d');
    const chartKurvaS = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labelBulan,
            datasets: [
                {
                    label: 'Target Rencana Keuangan (%)',
                    data: dataRencana,
                    borderColor: '#1e293b',
                    backgroundColor: 'rgba(30, 41, 59, 0.04)',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    pointRadius: 3,
                    pointBackgroundColor: '#1e293b',
                    fill: false,
                    tension: 0.35,
                },
                {
                    label: 'Target Rencana Fisik (%)',
                    data: dataTargetFisik,
                    borderColor: '#f59e0b',
                    backgroundColor: 'transparent',
                    borderWidth: 1.8,
                    borderDash: [3, 3],
                    pointRadius: 2.5,
                    pointBackgroundColor: '#f59e0b',
                    fill: false,
                    tension: 0.35,
                },
                {
                    label: 'Realisasi Keuangan (%)',
                    data: dataRealisasiKeuangan,
                    borderColor: '#1d4ed8',
                    backgroundColor: 'rgba(29, 78, 216, 0.08)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#1d4ed8',
                    fill: true,
                    tension: 0.35,
                },
                {
                    label: 'Realisasi Fisik Aktual (%)',
                    data: dataRealisasiFisik,
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981',
                    fill: false,
                    tension: 0.35,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    padding: 12,
                    cornerRadius: 10,
                    titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                    bodyFont: { family: 'Plus Jakarta Sans' },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            let val = context.parsed.y;
                            if (val === null || val === undefined) return ` ${label}: -`;

                            if (context.datasetIndex === 2) {
                                let nominal = dataNominalKeuangan[context.dataIndex] || (totalPagu * (val / 100));
                                return ` ${label}: ${val.toFixed(2)}% (Rp ${Math.round(nominal).toLocaleString('id-ID')})`;
                            } else if (context.datasetIndex === 0) {
                                let nominalTarget = totalPagu * (val / 100);
                                return ` ${label}: ${val.toFixed(2)}% (Rp ${Math.round(nominalTarget).toLocaleString('id-ID')})`;
                            }
                            return ` ${label}: ${val.toFixed(2)}%`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    min: 0,
                    max: 100,
                    ticks: {
                        callback: v => v + '%',
                        font: { size: 11, family: 'Plus Jakarta Sans' }
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: { font: { size: 11, family: 'Plus Jakarta Sans' } },
                    grid: { display: false }
                }
            }
        }
    });

    // Inisialisasi awal gambar cetak segera setelah grafik selesai di-render
    setTimeout(function() {
        try {
            const canvas = document.getElementById('grafikKurvaS');
            const img = document.getElementById('imgKurvaSPrint');
            if (canvas && img) {
                img.src = canvas.toDataURL('image/png');
            }
        } catch(e) {}
    }, 400);

    // Render ApexCharts: Perbandingan Sub Kegiatan
    const subCategories = {!! json_encode($subKegiatanList->map(fn($s) => Str::limit($s->nama, 24))) !!};
    const seriesPaguSub = {!! json_encode($subKegiatanList->map(fn($s) => (float)($s->pagu ?? 0))) !!};
    const seriesRealSub = {!! json_encode($subKegiatanList->map(fn($s) => (float)($s->realisasi_keuangan ?? 0))) !!};
    const seriesFisikSub = {!! json_encode($subKegiatanList->map(fn($s) => (float)($s->persen_fisik ?? 0))) !!};
    const subDetailDashboard = {!! json_encode($subKegiatanList->values()->map(function($s) {
        return [
            'kode' => $s->kode,
            'nama' => $s->nama,
            'pagu' => number_format($s->pagu ?? 0, 0, ',', '.'),
            'realisasi' => number_format($s->realisasi_keuangan ?? 0, 0, ',', '.'),
            'persen_keuangan' => (float)($s->persen_keuangan ?? 0),
            'fisik' => (float)($s->persen_fisik ?? 0),
            'deviasi' => (float)($s->deviasi ?? 0),
        ];
    })) !!};

    const subChartOptions = {
        series: [
            { name: 'Pagu Anggaran (Rp)', type: 'column', data: seriesPaguSub },
            { name: 'Realisasi Keuangan (Rp)', type: 'column', data: seriesRealSub },
            { name: 'Capaian Fisik (%)', type: 'line', data: seriesFisikSub }
        ],
        chart: {
            height: 330,
            type: 'line',
            toolbar: { show: false },
            fontFamily: 'Plus Jakarta Sans, sans-serif'
        },
        stroke: {
            width: [0, 0, 3],
            curve: 'smooth'
        },
        markers: {
            size: [0, 0, 4],
            strokeColors: '#ffffff',
            strokeWidth: 2,
            hover: { size: 6 }
        },
        plotOptions: {
            bar: { columnWidth: '45%', borderRadius: 4 }
        },
        colors: ['#1d4ed8', '#10b981', '#f59e0b'],
        xaxis: {
            categories: subCategories,
            labels: { style: { fontSize: '11px', colors: '#64748b' } },
            tooltip: { enabled: false }
        },
        yaxis: [
            {
                seriesName: 'Pagu Anggaran (Rp)',
                title: { text: 'Nominal Rupiah (Rp)', style: { color: '#64748b', fontSize: '11px', fontWeight: 600 } },
                min: 0,
                labels: {
                    formatter: function (val) {
                        if (val >= 1000000000) return 'Rp ' + (val / 1000000000).toFixed(1) + ' M';
                        if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                        if (val === 0) return 'Rp 0';
                        return 'Rp ' + (val ? val.toLocaleString('id-ID') : 0);
                    },
                    style: { fontSize: '11px', colors: '#64748b' }
                }
            },
            {
                seriesName: 'Pagu Anggaran (Rp)',
                show: false,
                min: 0
            },
            {
                opposite: true,
                seriesName: 'Capaian Fisik (%)',
                title: { text: 'Capaian Fisik (%)', style: { color: '#d97706', fontSize: '11px', fontWeight: 600 } },
                min: 0,
                max: 100,
                labels: {
                    formatter: function (val) {
                        return (val !== undefined && val !== null ? Math.round(val) : 0) + '%';
                    },
                    style: { fontSize: '11px', colors: '#d97706' }
                }
            }
        ],
        tooltip: {
            shared: true,
            intersect: false,
            offsetY: -35,
            x: {
                formatter: function (val, opts) {
                    const idx = opts?.dataPointIndex;
                    return (idx !== undefined && subDetailDashboard[idx]) ? subDetailDashboard[idx].nama : val;
                }
            },
            custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                if (dataPointIndex < 0 || !subDetailDashboard[dataPointIndex]) {
                    return '';
                }
                const d = subDetailDashboard[dataPointIndex];
                const isPositif = d.deviasi >= 0;
                const deviasiBadge = isPositif
                    ? `<span style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 800; padding: 2px 7px; border-radius: 9999px; font-size: 10.5px; white-space: nowrap;">Deviasi +${d.deviasi.toFixed(1)}%</span>`
                    : `<span style="background: rgba(244, 63, 94, 0.15); color: #e11d48; font-weight: 800; padding: 2px 7px; border-radius: 9999px; font-size: 10.5px; white-space: nowrap;">Deviasi ${d.deviasi.toFixed(1)}%</span>`;

                return `
                    <div style="padding: 12px 14px; font-family: 'Plus Jakarta Sans', sans-serif; width: 330px; max-width: 360px; box-sizing: border-box; background: #ffffff; border-radius: 12px; box-shadow: 0 16px 36px -4px rgba(15, 23, 42, 0.2), 0 6px 12px -2px rgba(15, 23, 42, 0.08); border: 1px solid #cbd5e1; line-height: 1.35;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px;">
                            <span style="font-family: monospace; font-size: 10.5px; font-weight: 800; color: #1d4ed8; background: #eff6ff; padding: 2px 7px; border-radius: 5px; border: 1px solid #bfdbfe;">
                                ${d.kode}
                            </span>
                            ${deviasiBadge}
                        </div>
                        <div style="font-size: 12px; font-weight: 800; color: #0f172a; margin-bottom: 8px; word-break: break-word; white-space: normal; line-height: 1.4;">
                            ${d.nama}
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 10px; margin-bottom: 7px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; font-size: 11.5px;">
                                <span style="display: flex; align-items: center; gap: 6px; color: #334155; font-weight: 600;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #1d4ed8; display: inline-block;"></span>
                                    Pagu Anggaran DPA
                                </span>
                                <span style="font-weight: 800; color: #1d4ed8; font-family: monospace; font-size: 11.5px;">Rp ${d.pagu}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; font-size: 11.5px;">
                                <span style="display: flex; align-items: center; gap: 6px; color: #334155; font-weight: 600;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                                    Realisasi Keuangan
                                </span>
                                <span style="font-weight: 800; color: #059669; font-family: monospace; font-size: 11.5px;">Rp ${d.realisasi} (${d.persen_keuangan.toFixed(1)}%)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px;">
                                <span style="display: flex; align-items: center; gap: 6px; color: #334155; font-weight: 600;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #f59e0b; display: inline-block;"></span>
                                    Capaian Fisik Aktual
                                </span>
                                <span style="font-weight: 800; color: #d97706; font-family: monospace; font-size: 12px;">${d.fisik.toFixed(1)}%</span>
                            </div>
                        </div>
                    </div>
                `;
            }
        },
        legend: { position: 'top', horizontalAlign: 'right' },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 }
    };

    const subChart = new ApexCharts(document.querySelector("#grafikSubKegiatanDashboard"), subChartOptions);
    subChart.render();
</script>
@endpush
