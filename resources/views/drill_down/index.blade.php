@extends('layouts.app')

@section('judul', 'Penelusuran Anggaran - Drill Down')
@section('judul-laporan-cetak', 'LAPORAN DRILL DOWN STRUKTUR & REALISASI ANGGARAN DPA')

@push('style-tambahan')
<style>
    /* ===== DRILL DOWN STYLES ===== */
    .dd-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        font-size: 0.8rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 0.65rem 1rem;
        margin-bottom: 1rem;
    }

    .dd-breadcrumb .crumb {
        cursor: pointer;
        color: #64748b;
        font-weight: 600;
        transition: color 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .dd-breadcrumb .crumb:hover { color: #1d4ed8; }
    .dd-breadcrumb .crumb.aktif { color: #1d4ed8; font-weight: 800; }
    .dd-breadcrumb .sep { color: #cbd5e1; font-size: 0.7rem; }

    /* Level Panels */
    .dd-panel { display: none; }
    .dd-panel.tampil { display: block; }

    /* List Item interaktif */
    .dd-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        gap: 1rem;
    }
    .dd-item:last-child { border-bottom: none; }
    .dd-item:hover { background: #f8fafc; transform: translateX(2px); }
    .dd-item:hover .dd-arrow { color: #1d4ed8; transform: translateX(2px); }
    .dd-item.tidak-ada-klik { cursor: default; }
    .dd-item.tidak-ada-klik:hover { background: #fff; transform: none; }

    .dd-item-kiri { display: flex; align-items: flex-start; gap: 0.85rem; flex: 1; min-width: 0; }
    .dd-item-ikon {
        width: 38px; height: 38px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .dd-item-kiri h6 { font-size: 0.875rem; font-weight: 700; color: #1e293b; margin: 0; line-height: 1.35; }
    .dd-item-kiri small { font-size: 0.75rem; color: #64748b; }

    .dd-item-kanan { text-align: right; flex-shrink: 0; }
    .dd-item-kanan .nominal { font-size: 0.875rem; font-weight: 800; color: #0f172a; font-feature-settings: "tnum"; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .dd-item-kanan .realisasi { font-size: 0.75rem; font-weight: 700; color: #1d4ed8; font-feature-settings: "tnum"; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .dd-item-kanan .sisa { font-size: 0.72rem; color: #64748b; font-feature-settings: "tnum"; font-variant-numeric: tabular-nums; white-space: nowrap; }

    .dd-arrow { color: #cbd5e1; font-size: 1rem; flex-shrink: 0; transition: all 0.15s; }

    /* Progress mini */
    .dd-progress {
        height: 5px; border-radius: 9999px; background: #f1f5f9;
        margin-top: 6px; width: 140px; overflow: hidden;
    }
    .dd-progress .bar { height: 5px; border-radius: 9999px; transition: width 0.3s ease; }

    /* SPJ Detail Table */
    .tabel-spj { font-size: 0.83rem; }
    .tabel-spj td { padding: 0.75rem 1rem; vertical-align: middle; }
    .tabel-spj th { padding: 0.75rem 1rem; font-size: 0.75rem; background: #f8fafc; font-weight: 700; color: #475569; }

    /* Banner konteks hierarki */
    .dd-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 50%, #172554 100%);
        color: #fff;
        border-radius: 18px;
        padding: 1.25rem 1.45rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        box-shadow: 0 4px 14px -2px rgba(29, 78, 216, 0.25);
    }
    .dd-banner .label { font-size: 0.75rem; font-weight: 600; color: rgba(255,255,255,0.75); }
    .dd-banner .nilai { font-size: 1rem; font-weight: 800; color: #fff; font-feature-settings: "tnum"; font-variant-numeric: tabular-nums; }
    .dd-banner .persen-badge {
        font-size: 0.85rem; font-weight: 800;
        padding: 0.4rem 0.85rem; border-radius: 12px;
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        font-feature-settings: "tnum"; font-variant-numeric: tabular-nums;
    }

    .kembali-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.9rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        transition: all 0.15s;
        cursor: pointer;
    }
    .kembali-btn:hover { background: #e2e8f0; color: #0f172a; }

    .badge-sehat { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; font-weight: 700; border-radius: 6px; }
    .badge-aman  { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-weight: 700; border-radius: 6px; }
    .badge-waspada { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-weight: 700; border-radius: 6px; }
    .badge-kritis  { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 700; border-radius: 6px; }

    @media print {
        @page {
            size: A4 portrait;
            margin: 1.2cm 1cm 1.5cm 1cm;
        }

        /* Sembunyikan elemen web navigasi, tombol, dan petunjuk klik */
        .no-print, 
        .kembali-btn, 
        .dd-arrow, 
        .web-hint,
        .btn,
        button,
        a[href] {
            display: none !important;
        }

        /* KUNCI UTAMA: Hanya cetak panel yang sedang aktif/tampil, sembunyikan panel lainnya agar tidak muncul kotak kosong */
        .dd-panel {
            display: none !important;
        }
        .dd-panel.tampil {
            display: block !important;
            margin-top: 0 !important;
        }

        /* Tampilkan Breadcrumb sebagai Jejak Jalur Penelusuran Resmi */
        .dd-breadcrumb {
            display: flex !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            padding: 6px 12px !important;
            margin-bottom: 12px !important;
            font-size: 8.5pt !important;
            box-shadow: none !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .dd-breadcrumb::before {
            content: "Jalur Penelusuran: ";
            font-weight: 800;
            color: #1e293b;
            margin-right: 6px;
        }
        .dd-breadcrumb .crumb {
            color: #0f172a !important;
            font-weight: 700 !important;
            cursor: default !important;
        }
        .dd-breadcrumb .crumb svg,
        .dd-breadcrumb .crumb i {
            display: none !important;
        }
        .dd-breadcrumb .sep {
            color: #64748b !important;
            margin: 0 4px !important;
            font-weight: 700 !important;
        }

        /* Format Metric Cards Ringkasan di Atas */
        .metric-cards-container {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 8px !important;
            padding-top: 4px !important;
            margin-bottom: 12px !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .metric-cards-container > div {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            padding: 6px 10px !important;
            box-shadow: none !important;
        }
        .metric-cards-container svg,
        .metric-cards-container .w-7 {
            display: none !important;
        }
        .metric-cards-container .text-lg,
        .metric-cards-container .text-xl {
            font-size: 10pt !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }
        .metric-cards-container .text-emerald-800 {
            color: #15803d !important;
        }
        .metric-cards-container .text-\[11px\] {
            font-size: 7.5pt !important;
            color: #64748b !important;
        }

        /* Format Banner Konteks Level: Ubah dari Gradien Biru Gelap menjadi Kartu Formal Berbingkai */
        .dd-banner {
            background: #f8fafc !important;
            color: #0f172a !important;
            border: 1.5px solid #94a3b8 !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
            margin-bottom: 12px !important;
            box-shadow: none !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .dd-banner div,
        .dd-banner span,
        .dd-banner small {
            color: #0f172a !important;
        }
        .dd-banner .label {
            color: #475569 !important;
            font-size: 7.5pt !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
        .dd-banner .nilai {
            color: #0f172a !important;
            font-size: 9.5pt !important;
            font-weight: 800 !important;
        }
        .dd-banner small {
            color: #64748b !important;
            font-size: 8pt !important;
        }
        .dd-banner .persen-badge {
            background: #e2e8f0 !important;
            color: #0f172a !important;
            border: 1px solid #94a3b8 !important;
            font-size: 8pt !important;
            font-weight: 800 !important;
            padding: 3px 8px !important;
        }

        /* Format Section Card & List Item Penelusuran */
        .section-card {
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
            border-radius: 8px !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin-bottom: 12px !important;
        }
        .section-card-icon {
            display: none !important;
        }
        .dd-item {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 8px 12px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: transparent !important;
            gap: 12px !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            transform: none !important;
        }
        .dd-item:last-child {
            border-bottom: none !important;
        }
        .dd-item-ikon,
        .dd-progress {
            display: none !important;
        }
        .dd-item-kiri h6 {
            font-size: 8.5pt !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            margin: 0 !important;
            line-height: 1.35 !important;
        }
        .dd-item-kiri small {
            font-size: 7.5pt !important;
            color: #475569 !important;
            margin-top: 2px !important;
            display: block !important;
        }
        .dd-item-kanan .nominal {
            font-size: 8.5pt !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }
        .dd-item-kanan .realisasi {
            font-size: 8pt !important;
            font-weight: 700 !important;
            color: #15803d !important;
        }
        .dd-item-kanan .sisa {
            font-size: 7.5pt !important;
            color: #64748b !important;
        }

        /* Format Tabel SPJ (Tingkat 5) */
        .tabel-spj {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 8pt !important;
            margin-top: 4px !important;
        }
        .tabel-spj th,
        .tabel-spj td {
            border: 1px solid #94a3b8 !important;
            padding: 5px 8px !important;
            color: #0f172a !important;
            vertical-align: top !important;
        }
        .tabel-spj th {
            background-color: #f1f5f9 !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            font-size: 7.5pt !important;
            color: #1e293b !important;
        }
        .tabel-spj tbody tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .tabel-spj tbody tr:nth-child(even) {
            background-color: #f8fafc !important;
        }
        .tabel-spj .text-\[\#1d4ed8\],
        .tabel-spj .text-emerald-700 {
            color: #0f172a !important;
        }
    }
</style>
@endpush

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS                              -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100 no-print">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="table-2" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Penelusuran Anggaran</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Penelusuran Anggaran (Drill Down)
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Eksplorasi interaktif hierarki belanja: Program &rarr; Kegiatan &rarr; Sub Kegiatan &rarr; Rekening Belanja &rarr; Bukti SPJ TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak Penelusuran</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-4 metric-cards-container">
            
            <!-- Card 1: Total Pagu DPA -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Pagu DPA</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>{{ $daftarProgram->count() }} Program Terdaftar</span>
                </div>
            </div>

            <!-- Card 2: Total Realisasi SPJ -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Realisasi Kas SPJ</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $totalPersen }}% Terserap
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                    <span>Tercatat sah melalui bukti SPJ</span>
                </div>
            </div>

            <!-- Card 3: Sisa Saldo Kas -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                            <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Sisa Pagu Anggaran</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Saldo
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalSisa ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>{{ round(100 - $totalPersen, 1) }}% Pagu belum terpakai</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. BREADCRUMB NAVIGASI TINGKATAN DRILL DOWN                               -->
    <!-- ========================================================================= -->
    <div class="dd-breadcrumb shadow-2xs" id="ddBreadcrumb">
        <span class="crumb aktif" id="crumb-program" onclick="tunjukLevel('program', null)">
            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
            <span>Program</span>
        </span>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. LEVEL 1: PROGRAM KERJA                                                 -->
    <!-- ========================================================================= -->
    <div class="dd-panel tampil" id="panel-program">
        <div class="section-card p-0 bg-white relative overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0 section-card-icon">
                        <i data-lucide="layers" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Tingkat 1 &mdash; Daftar Program Kerja ({{ $daftarProgram->count() }})
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5 web-hint">
                            Klik pada salah satu baris program untuk menelusuri kegiatan di dalamnya
                        </p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                    {{ $daftarProgram->count() }} Program Kerja
                </span>
            </div>
            <div>
                @foreach($daftarProgram as $prog)
                @php
                    $barColor = $prog->persen >= 75 ? 'bg-emerald-500' : ($prog->persen >= 40 ? 'bg-blue-600' : ($prog->persen >= 20 ? 'bg-amber-500' : 'bg-rose-500'));
                @endphp
                <div class="dd-item" onclick="bukaProgramDetail({{ $prog->id }})">
                    <div class="dd-item-kiri">
                        <div class="dd-item-ikon bg-blue-50 text-[#1d4ed8] border border-blue-100">
                            <i data-lucide="folder" class="w-4.5 h-4.5"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-mono font-bold text-[#1d4ed8] mb-0.5">{{ $prog->kode }}</div>
                            <h6>{{ $prog->nama }}</h6>
                            <small class="text-slate-500">{{ $prog->kegiatan->count() }} Kegiatan &bull; Pagu: Rp {{ number_format($prog->pagu ?? 0, 0, ',', '.') }}</small>
                            <div class="dd-progress mt-1.5">
                                <div class="bar {{ $barColor }}" style="width: {{ min($prog->persen, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="dd-item-kanan">
                        <div class="nominal text-emerald-700">Rp {{ number_format($prog->realisasi ?? 0, 0, ',', '.') }}</div>
                        <div class="realisasi">{{ $prog->persen }}% terserap</div>
                        <div class="sisa">Sisa: Rp {{ number_format($prog->sisa ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <i data-lucide="chevron-right" class="dd-arrow w-4.5 h-4.5"></i>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. LEVEL 2: KEGIATAN (diisi via JS)                                       -->
    <!-- ========================================================================= -->
    <div class="dd-panel space-y-3" id="panel-kegiatan">
        <button type="button" class="kembali-btn no-print" onclick="tunjukLevel('program', null)">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Daftar Program</span>
        </button>
        <div class="dd-banner" id="banner-kegiatan">
            {{-- diisi JS --}}
        </div>
        <div class="section-card p-0 bg-white relative overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center border border-indigo-100 shadow-2xs shrink-0 section-card-icon">
                        <i data-lucide="folder-git-2" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Tingkat 2 &mdash; Daftar Kegiatan
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5 web-hint">
                            Pilih kegiatan untuk menelusuri sub kegiatan
                        </p>
                    </div>
                </div>
            </div>
            <div id="list-kegiatan">
                {{-- diisi JS --}}
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. LEVEL 3: SUB KEGIATAN (diisi via JS)                                   -->
    <!-- ========================================================================= -->
    <div class="dd-panel space-y-3" id="panel-sub-kegiatan">
        <button type="button" class="kembali-btn no-print" onclick="kembaliKeKegiatan()">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Daftar Kegiatan</span>
        </button>
        <div class="dd-banner" id="banner-sub-kegiatan"></div>
        <div class="section-card p-0 bg-white relative overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0 section-card-icon">
                        <i data-lucide="folder-tree" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Tingkat 3 &mdash; Daftar Sub Kegiatan
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5 web-hint">
                            Pilih sub kegiatan untuk melihat rekening belanja
                        </p>
                    </div>
                </div>
            </div>
            <div id="list-sub-kegiatan"></div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 6. LEVEL 4: REKENING BELANJA (diisi via JS)                               -->
    <!-- ========================================================================= -->
    <div class="dd-panel space-y-3" id="panel-rekening">
        <button type="button" class="kembali-btn no-print" onclick="kembaliKeSubKegiatan()">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Sub Kegiatan</span>
        </button>
        <div class="dd-banner" id="banner-rekening"></div>
        <div class="section-card p-0 bg-white relative overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-100 shadow-2xs shrink-0 section-card-icon">
                        <i data-lucide="receipt" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Tingkat 4 &mdash; Rekening Belanja DPA
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5 web-hint">
                            Pilih rekening untuk melihat rincian bukti transaksi SPJ
                        </p>
                    </div>
                </div>
            </div>
            <div id="list-rekening"></div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 7. LEVEL 5: DETAIL SPJ / TRANSAKSI (diisi via JS)                         -->
    <!-- ========================================================================= -->
    <div class="dd-panel space-y-3" id="panel-spj">
        <button type="button" class="kembali-btn no-print" onclick="kembaliKeRekening()">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Rekening Belanja</span>
        </button>
        <div class="dd-banner" id="banner-spj"></div>
        <div class="section-card p-0 bg-white relative overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center border border-rose-100 shadow-2xs shrink-0 section-card-icon">
                        <i data-lucide="receipt-text" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Tingkat 5 &mdash; Rincian Transaksi Realisasi SPJ
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5 web-hint">
                            Detail bukti pertanggungjawaban belanja kas per rekening
                        </p>
                    </div>
                </div>
                @if(auth()->user()?->canEdit())
                <a href="{{ route('realisasi-keuangan.tambah') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition no-print">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Input SPJ Baru</span>
                </a>
                @endif
            </div>
            <div class="table-responsive" id="list-spj"></div>
        </div>
    </div>

</div>

{{-- Data JSON dari server (untuk navigasi JS) --}}
<script>
    const dataDrillDown = @json($daftarProgram);
    let stateProgId = null;
    let stateKegId  = null;
    let stateSubId  = null;
    let stateRekId  = null;

    // ==========================================
    // HELPERS
    // ==========================================
    function fmt(angka) {
        if (!angka) return 'Rp 0';
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function fmtPersen(p) {
        return Number(p).toFixed(1) + '%';
    }

    function warnaPersen(p) {
        if (p >= 75) return '#10b981';
        if (p >= 40) return '#2563eb';
        if (p >= 20) return '#f59e0b';
        return '#ef4444';
    }

    function statusBadge(persen) {
        if (persen >= 75) return '<span class="badge-sehat px-2 py-0.5 text-xs">Sehat</span>';
        if (persen >= 40) return '<span class="badge-aman px-2 py-0.5 text-xs">Aman</span>';
        if (persen >= 10) return '<span class="badge-waspada px-2 py-0.5 text-xs">Waspada</span>';
        return '<span class="badge-kritis px-2 py-0.5 text-xs">Kritis</span>';
    }

    function progressBar(persen, color) {
        return `<div class="dd-progress mt-1.5">
                    <div class="bar" style="width:${Math.min(persen,100)}%; background:${color}"></div>
                </div>`;
    }

    // ==========================================
    // NAVIGASI LEVEL
    // ==========================================
    function tunjukLevel(levelId, labelTambahan) {
        // Sembunyikan semua panel
        document.querySelectorAll('.dd-panel').forEach(p => p.classList.remove('tampil'));
        document.getElementById('panel-' + levelId).classList.add('tampil');

        // Update breadcrumb
        updateBreadcrumb(levelId, labelTambahan);

        // Update judul cetak dinamis di kop surat
        updateJudulCetak(levelId);

        // Re-init lucide icons inside dynamically created HTML
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function updateJudulCetak(levelId) {
        const printTitles = {
            'program': 'LAPORAN PENELUSURAN ANGGARAN &mdash; TINGKAT PROGRAM KERJA',
            'kegiatan': 'LAPORAN PENELUSURAN ANGGARAN &mdash; TINGKAT KEGIATAN',
            'sub-kegiatan': 'LAPORAN PENELUSURAN ANGGARAN &mdash; TINGKAT SUB KEGIATAN',
            'rekening': 'LAPORAN PENELUSURAN ANGGARAN &mdash; TINGKAT REKENING BELANJA',
            'spj': 'LAPORAN PENELUSURAN ANGGARAN &mdash; RINCIAN BUKTI TRANSAKSI SPJ'
        };
        const el = document.querySelector('#kop-surat-cetak h4');
        if (el && printTitles[levelId]) {
            el.innerHTML = printTitles[levelId];
        }
    }

    function updateBreadcrumb(levelAktif, extra) {
        const bc = document.getElementById('ddBreadcrumb');
        let html = `<span class="crumb ${levelAktif==='program'?'aktif':''}" onclick="tunjukLevel('program',null)" id="crumb-program">
                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        <span>Program</span>
                    </span>`;

        if (stateProgId !== null) {
            const prog = dataDrillDown.find(p => p.id == stateProgId);
            html += `<span class="sep">&rsaquo;</span>
                     <span class="crumb ${levelAktif==='kegiatan'?'aktif':''}" onclick="bukaProgramDetail(${stateProgId})">
                         <span>${prog?.kode ?? 'Program'}</span>
                     </span>`;
        }

        if (stateKegId !== null) {
            const prog = dataDrillDown.find(p => p.id == stateProgId);
            const keg  = prog?.kegiatan?.find(k => k.id == stateKegId);
            html += `<span class="sep">&rsaquo;</span>
                     <span class="crumb ${levelAktif==='sub-kegiatan'?'aktif':''}" onclick="bukaKegiatanDetail(${stateKegId})">
                         <span>${keg?.kode ?? 'Kegiatan'}</span>
                     </span>`;
        }

        if (stateSubId !== null) {
            const prog = dataDrillDown.find(p => p.id == stateProgId);
            const keg  = prog?.kegiatan?.find(k => k.id == stateKegId);
            const sub  = keg?.sub_kegiatan?.find(s => s.id == stateSubId);
            html += `<span class="sep">&rsaquo;</span>
                     <span class="crumb ${levelAktif==='rekening'?'aktif':''}" onclick="bukaSubDetail(${stateSubId})">
                         <span>${sub?.kode ?? 'Sub Kegiatan'}</span>
                     </span>`;
        }

        if (stateRekId !== null && levelAktif === 'spj') {
            const prog = dataDrillDown.find(p => p.id == stateProgId);
            const keg  = prog?.kegiatan?.find(k => k.id == stateKegId);
            const sub  = keg?.sub_kegiatan?.find(s => s.id == stateSubId);
            const rek  = sub?.rekening_belanja?.find(r => r.id == stateRekId);
            html += `<span class="sep">&rsaquo;</span>
                     <span class="crumb aktif"><span>${rek?.kode ?? 'Rekening'} (SPJ)</span></span>`;
        }

        bc.innerHTML = html;
        if (window.lucide) window.lucide.createIcons();
    }

    // ==========================================
    // LEVEL 1 → 2: Program → Kegiatan
    // ==========================================
    function bukaProgramDetail(progId) {
        stateProgId = progId;
        stateKegId  = null;
        stateSubId  = null;
        stateRekId  = null;

        const prog = dataDrillDown.find(p => p.id == progId);
        if (!prog) return;

        // Isi banner
        document.getElementById('banner-kegiatan').innerHTML = `
            <div>
                <div class="label">Program Kerja</div>
                <div class="nilai" style="font-size:0.95rem;">${prog.kode} — ${prog.nama}</div>
                <small style="color:rgba(255,255,255,0.7);">${prog.kegiatan?.length ?? 0} Kegiatan Terhubung</small>
            </div>
            <div class="d-flex gap-3 flex-wrap">
                <div class="text-center">
                    <div class="label">Pagu DPA</div>
                    <div class="nilai">${fmt(prog.pagu)}</div>
                </div>
                <div class="text-center">
                    <div class="label">Realisasi SPJ</div>
                    <div class="nilai" style="color:#4ade80;">${fmt(prog.realisasi)}</div>
                </div>
                <span class="persen-badge">${fmtPersen(prog.persen)} Terserap</span>
            </div>`;

        // Isi list kegiatan
        let html = '';
        (prog.kegiatan ?? []).forEach(keg => {
            const color = warnaPersen(keg.persen);
            html += `<div class="dd-item" onclick="bukaKegiatanDetail(${keg.id})">
                        <div class="dd-item-kiri">
                            <div class="dd-item-ikon bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <i data-lucide="folder-git-2" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-mono font-bold text-emerald-700 mb-0.5">${keg.kode}</div>
                                <h6>${keg.nama}</h6>
                                <small class="text-slate-500">${keg.sub_kegiatan?.length ?? 0} Sub Kegiatan &bull; Pagu: ${fmt(keg.pagu)}</small>
                                ${progressBar(keg.persen, color)}
                            </div>
                        </div>
                        <div class="dd-item-kanan">
                            <div class="nominal text-emerald-700">${fmt(keg.realisasi)}</div>
                            <div class="realisasi">${fmtPersen(keg.persen)} terserap</div>
                            <div class="sisa">Sisa: ${fmt(keg.sisa)}</div>
                        </div>
                        <i data-lucide="chevron-right" class="dd-arrow w-4.5 h-4.5"></i>
                    </div>`;
        });
        if (!html) html = '<div class="p-5 text-center text-slate-400 text-xs">Tidak ada kegiatan terdaftar dalam program ini.</div>';
        document.getElementById('list-kegiatan').innerHTML = html;
        tunjukLevel('kegiatan', prog.kode);
    }

    // ==========================================
    // LEVEL 2 → 3: Kegiatan → Sub Kegiatan
    // ==========================================
    function bukaKegiatanDetail(kegId) {
        stateKegId = kegId;
        stateSubId = null;
        stateRekId = null;

        const prog = dataDrillDown.find(p => p.id == stateProgId);
        const keg  = prog?.kegiatan?.find(k => k.id == kegId);
        if (!keg) return;

        document.getElementById('banner-sub-kegiatan').innerHTML = `
            <div>
                <div class="label">Kegiatan Kerja</div>
                <div class="nilai" style="font-size:0.95rem;">${keg.kode} — ${keg.nama}</div>
                <small style="color:rgba(255,255,255,0.7);">${keg.sub_kegiatan?.length ?? 0} Sub Kegiatan</small>
            </div>
            <div class="d-flex gap-3 flex-wrap">
                <div class="text-center"><div class="label">Pagu</div><div class="nilai">${fmt(keg.pagu)}</div></div>
                <div class="text-center"><div class="label">Realisasi</div><div class="nilai" style="color:#4ade80;">${fmt(keg.realisasi)}</div></div>
                <span class="persen-badge">${fmtPersen(keg.persen)}</span>
            </div>`;

        let html = '';
        (keg.sub_kegiatan ?? []).forEach(sub => {
            const color = warnaPersen(sub.persen);
            html += `<div class="dd-item" onclick="bukaSubDetail(${sub.id})">
                        <div class="dd-item-kiri">
                            <div class="dd-item-ikon bg-blue-50 text-[#1d4ed8] border border-blue-100">
                                <i data-lucide="folder-tree" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-mono font-bold text-[#1d4ed8] mb-0.5">${sub.kode}</div>
                                <h6>${sub.nama}</h6>
                                <small class="text-slate-500">${sub.jumlah_rekening ?? 0} Rekening Belanja &bull; Pagu: ${fmt(sub.pagu)}</small>
                                ${progressBar(sub.persen, color)}
                            </div>
                        </div>
                        <div class="dd-item-kanan">
                            <div class="nominal text-[#1d4ed8]">${fmt(sub.realisasi)}</div>
                            <div class="realisasi">${fmtPersen(sub.persen)} terserap</div>
                            <div class="sisa">Sisa: ${fmt(sub.sisa)}</div>
                        </div>
                        <i data-lucide="chevron-right" class="dd-arrow w-4.5 h-4.5"></i>
                    </div>`;
        });
        if (!html) html = '<div class="p-5 text-center text-slate-400 text-xs">Tidak ada sub kegiatan terdaftar.</div>';
        document.getElementById('list-sub-kegiatan').innerHTML = html;
        tunjukLevel('sub-kegiatan', keg.kode);
    }

    // ==========================================
    // LEVEL 3 → 4: Sub Kegiatan → Rekening
    // ==========================================
    function bukaSubDetail(subId) {
        stateSubId = subId;
        stateRekId = null;

        const prog = dataDrillDown.find(p => p.id == stateProgId);
        const keg  = prog?.kegiatan?.find(k => k.id == stateKegId);
        const sub  = keg?.sub_kegiatan?.find(s => s.id == subId);
        if (!sub) return;

        document.getElementById('banner-rekening').innerHTML = `
            <div>
                <div class="label">Sub Kegiatan</div>
                <div class="nilai" style="font-size:0.95rem;">${sub.kode} — ${sub.nama}</div>
                <small style="color:rgba(255,255,255,0.7);">${sub.rekening_belanja?.length ?? 0} Rekening Belanja</small>
            </div>
            <div class="d-flex gap-3 flex-wrap">
                <div class="text-center"><div class="label">Pagu</div><div class="nilai">${fmt(sub.pagu)}</div></div>
                <div class="text-center"><div class="label">Realisasi</div><div class="nilai" style="color:#4ade80;">${fmt(sub.realisasi)}</div></div>
                <span class="persen-badge">${fmtPersen(sub.persen)}</span>
            </div>`;

        let html = '';
        (sub.rekening_belanja ?? []).forEach(rek => {
            const color = warnaPersen(rek.persen);
            html += `<div class="dd-item" onclick="bukaRekeningDetail(${rek.id})">
                        <div class="dd-item-kiri">
                            <div class="dd-item-ikon bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <i data-lucide="receipt" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-mono font-bold text-slate-800">${rek.kode}</span>
                                    ${statusBadge(rek.persen)}
                                </div>
                                <h6>${rek.nama}</h6>
                                <small class="text-slate-500">${rek.jumlah_spj ?? 0} Transaksi SPJ &bull; ${rek.jenis_belanja ?? ''}</small>
                                ${progressBar(rek.persen, color)}
                            </div>
                        </div>
                        <div class="dd-item-kanan">
                            <div class="nominal">${fmt(rek.pagu)}</div>
                            <div class="realisasi">${fmt(rek.realisasi)} (${fmtPersen(rek.persen)})</div>
                            <div class="sisa">Sisa: ${fmt(rek.sisa)}</div>
                        </div>
                        <i data-lucide="chevron-right" class="dd-arrow w-4.5 h-4.5"></i>
                    </div>`;
        });
        if (!html) html = '<div class="p-5 text-center text-slate-400 text-xs">Tidak ada rekening belanja pada sub kegiatan ini.</div>';
        document.getElementById('list-rekening').innerHTML = html;
        tunjukLevel('rekening', sub.kode);
    }

    // ==========================================
    // LEVEL 4 → 5: Rekening → Detail SPJ
    // ==========================================
    function bukaRekeningDetail(rekId) {
        stateRekId = rekId;

        const prog = dataDrillDown.find(p => p.id == stateProgId);
        const keg  = prog?.kegiatan?.find(k => k.id == stateKegId);
        const sub  = keg?.sub_kegiatan?.find(s => s.id == stateSubId);
        const rek  = sub?.rekening_belanja?.find(r => r.id == rekId);
        if (!rek) return;

        document.getElementById('banner-spj').innerHTML = `
            <div>
                <div class="label">Rekening Belanja</div>
                <div class="nilai" style="font-size:0.95rem;">${rek.kode} — ${rek.nama}</div>
                <small style="color:rgba(255,255,255,0.7);">${rek.jenis_belanja ?? ''}</small>
            </div>
            <div class="d-flex gap-3 flex-wrap">
                <div class="text-center"><div class="label">Pagu</div><div class="nilai">${fmt(rek.pagu)}</div></div>
                <div class="text-center"><div class="label">Realisasi</div><div class="nilai" style="color:#4ade80;">${fmt(rek.realisasi)}</div></div>
                <div class="text-center"><div class="label">Sisa</div><div class="nilai" style="color:#fbbf24;">${fmt(rek.sisa)}</div></div>
                <span class="persen-badge">${fmtPersen(rek.persen)}</span>
            </div>`;

        const txList = rek.transaksi ?? [];
        let html = '';
        if (txList.length === 0) {
            html = '<div class="p-8 text-center text-slate-400"><i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 opacity-50"></i><small class="text-xs">Belum ada transaksi SPJ tercatat untuk rekening ini.</small></div>';
        } else {
            const totalSPJ = txList.reduce((acc, curr) => acc + Number(curr.jumlah || 0), 0);
            html = `<table class="table table-hover align-middle mb-0 tabel-spj">
                        <thead>
                            <tr>
                                <th>No. SPJ</th>
                                <th>Tanggal</th>
                                <th>Uraian Belanja</th>
                                <th>Penerima / Vendor</th>
                                <th class="text-end">Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>`;
            txList.forEach((tx, i) => {
                html += `<tr>
                            <td class="font-bold text-[#1d4ed8] font-mono text-xs whitespace-nowrap">${tx.nomor_spj ?? '-'}</td>
                            <td class="text-slate-500 text-xs whitespace-nowrap">${tx.tanggal ? tx.tanggal.substring(0,10).split('-').reverse().join('/') : '-'}</td>
                            <td>
                                <div class="font-bold text-slate-800 text-xs">${tx.uraian ?? '-'}</div>
                                ${tx.nama_dokumen ? '<div class="text-[11px] text-[#1d4ed8] mt-0.5"><i data-lucide="paperclip" class="w-3 h-3 inline mr-1"></i>'+tx.nama_dokumen+'</div>' : ''}
                            </td>
                            <td class="text-xs text-slate-600">${tx.penerima_atau_vendor ?? '-'}</td>
                            <td class="text-end font-bold text-emerald-700 font-tabular whitespace-nowrap">Rp ${Number(tx.jumlah).toLocaleString('id-ID')}</td>
                        </tr>`;
            });
            html += `</tbody>
                    <tfoot>
                        <tr style="background:#f1f5f9; font-weight:800;">
                            <td colspan="4" class="text-end py-2 text-xs text-slate-800">TOTAL REALISASI SPJ:</td>
                            <td class="text-end py-2 text-xs font-black text-emerald-800 whitespace-nowrap font-mono">Rp ${totalSPJ.toLocaleString('id-ID')}</td>
                        </tr>
                    </tfoot>
                    </table>`;
        }
        document.getElementById('list-spj').innerHTML = html;
        tunjukLevel('spj', rek.kode);
    }

    // ==========================================
    // KEMBALI
    // ==========================================
    function kembaliKeKegiatan() {
        stateKegId = null;
        stateSubId = null;
        stateRekId = null;
        bukaProgramDetail(stateProgId);
    }

    function kembaliKeSubKegiatan() {
        stateSubId = null;
        stateRekId = null;
        bukaKegiatanDetail(stateKegId);
    }

    function kembaliKeRekening() {
        stateRekId = null;
        bukaSubDetail(stateSubId);
    }
</script>
@endsection

