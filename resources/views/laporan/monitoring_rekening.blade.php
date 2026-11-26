@extends('layouts.app')

@section('judul', 'Monitoring Rekening Belanja')
@section('judul-laporan-cetak', 'LAPORAN MONITORING REKENING BELANJA DPA')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS                               -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="activity" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Monitoring Rekening Belanja</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Monitoring Rekening Belanja TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Evaluasi batas ambang serapan anggaran, efektivitas penyerapan, dan status risiko per akun belanja DPA Bidang Aptika
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('laporan.monitoring-rekening.export-excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer shadow-2xs">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Excel</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl transition cursor-pointer shadow-2xs">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards (4 Filterable Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-4 no-print">
            
            <!-- Card 1: Total Rekening Belanja -->
            <div onclick="filterByStatus('semua')" class="cursor-pointer p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition" title="Klik untuk menampilkan semua rekening">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Rekening Belanja</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ $daftarRekening->count() }} Akun
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Pagu Total Rp {{ number_format($totalPaguRek ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Card 2: Kondisi Tinggi (>= 75%) -->
            <div onclick="filterByStatus('Tinggi')" class="cursor-pointer p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition" title="Klik untuk menyaring rekening serapan tinggi (&ge; 75%)">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Tinggi (&ge; 75%)</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Optimal
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    {{ $countTinggi ?? $countOptimal }} Rekening
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Serapan anggaran sangat baik</span>
                </div>
            </div>

            <!-- Card 3: Kondisi Sedang (40% - 74%) -->
            <div onclick="filterByStatus('Sedang')" class="cursor-pointer p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-cyan-50/30 border border-slate-100 hover:border-cyan-200 transition" title="Klik untuk menyaring rekening serapan sedang (40% - 74%)">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-cyan-100 text-cyan-700 flex items-center justify-center">
                            <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Sedang (40% &ndash; 74%)</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-cyan-50 text-cyan-700 border border-cyan-200">
                        Proporsional
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-cyan-800 tracking-tight font-tabular">
                    {{ $countSedang }} Rekening
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Serapan anggaran proporsional</span>
                </div>
            </div>

            <!-- Card 4: Kondisi Rendah (< 40%) -->
            <div onclick="filterByStatus('Rendah')" class="cursor-pointer p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-amber-50/30 border border-slate-100 hover:border-amber-200 transition" title="Klik untuk menyaring rekening serapan rendah (< 40%)">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Rendah (&lt; 40%)</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                        Perlu Percepatan
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-amber-800 tracking-tight font-tabular">
                    {{ $countRendah }} Rekening
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Perlu percepatan SPJ & kegiatan</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TABEL MONITORING REKENING & PENCARIAN                                  -->
    <!-- ========================================================================= -->
    <div class="section-card bg-white relative overflow-hidden shadow-2xs border border-slate-200/90 rounded-2xl">
        
        <!-- Toolbar Filter & Search -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 no-print bg-slate-50/40">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
                <!-- Search Input -->
                <div class="relative min-w-[260px] max-w-sm">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" 
                        id="searchInput" 
                        placeholder="Cari kode, nama rekening, atau sub kegiatan..." 
                        class="w-full pl-9 pr-8 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-[#1d4ed8] focus:ring-2 focus:ring-blue-500/15 focus:outline-hidden transition shadow-2xs"
                        onkeyup="applyFilter()" />
                    <button type="button" id="btnClearSearch" onclick="clearSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Sub Kegiatan Dropdown Filter -->
                @php
                    $subList = isset($daftarSubKegiatan) ? $daftarSubKegiatan : $daftarRekening->pluck('subKegiatan')->filter()->unique('id')->sortBy('kode');
                @endphp
                <div class="relative">
                    <select id="subKegiatanFilter" onchange="applyFilter()" class="w-full sm:w-auto text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-3 py-2 pr-8 focus:border-[#1d4ed8] focus:ring-2 focus:ring-blue-500/15 focus:outline-hidden transition shadow-2xs cursor-pointer">
                        <option value="">Semua Sub Kegiatan ({{ $subList->count() }})</option>
                        @foreach($subList as $sub)
                            <option value="{{ $sub->kode }}">{{ $sub->kode }} - {{ Str::limit($sub->nama, 35) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Status Filter Buttons (Tabs) -->
            <div class="flex items-center gap-1.5 flex-wrap self-start md:self-center">
                <button type="button" onclick="filterByStatus('semua')" id="btnFilter-semua" class="status-filter-btn active inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-[#1d4ed8] text-white shadow-xs">
                    <span>Semua</span>
                    <span class="px-1.5 py-0.2 rounded-md text-[10px] bg-white/20 text-white font-tabular">{{ $daftarRekening->count() }}</span>
                </button>
                <button type="button" onclick="filterByStatus('Tinggi')" id="btnFilter-Tinggi" class="status-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Tinggi</span>
                    <span class="px-1.5 py-0.2 rounded-md text-[10px] bg-slate-100 text-slate-700 font-tabular">{{ $countTinggi ?? $countOptimal }}</span>
                </button>
                <button type="button" onclick="filterByStatus('Sedang')" id="btnFilter-Sedang" class="status-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>Sedang</span>
                    <span class="px-1.5 py-0.2 rounded-md text-[10px] bg-slate-100 text-slate-700 font-tabular">{{ $countSedang }}</span>
                </button>
                <button type="button" onclick="filterByStatus('Rendah')" id="btnFilter-Rendah" class="status-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-slate-600 hover:bg-amber-50 hover:text-amber-700 border border-slate-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Rendah</span>
                    <span class="px-1.5 py-0.2 rounded-md text-[10px] bg-slate-100 text-slate-700 font-tabular">{{ $countRendah }}</span>
                </button>
            </div>
        </div>

        <!-- Filter Active Status Bar -->
        <div id="filterStatusInfo" class="px-4 sm:px-5 py-2.5 bg-blue-50/60 border-b border-blue-100 flex items-center justify-between text-xs text-blue-900 font-medium no-print">
            <div class="flex items-center gap-2">
                <i data-lucide="info" class="w-3.5 h-3.5 text-[#1d4ed8]"></i>
                <span>Menampilkan <strong id="visibleCount" class="font-tabular font-bold">{{ $daftarRekening->count() }}</strong> dari <strong class="font-tabular">{{ $daftarRekening->count() }}</strong> rekening belanja DPA.</span>
            </div>
            <button type="button" onclick="resetAllFilters()" class="text-xs font-bold text-[#1d4ed8] hover:underline cursor-pointer inline-flex items-center gap-1">
                <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                <span>Reset Filter</span>
            </button>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse" id="tabelMonitoringRekening">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-3 text-center w-12 border-r border-slate-100">No</th>
                        <th class="py-3 px-3 w-44 border-r border-slate-100">Kode Rekening</th>
                        <th class="py-3 px-3 min-w-[260px] border-r border-slate-100">Uraian Rekening Belanja</th>
                        <th class="py-3 px-3 min-w-[220px] border-r border-slate-100">Sub Kegiatan Pengampu</th>
                        <th class="py-3 px-3 text-end w-36 border-r border-slate-100">Pagu DPA (Rp)</th>
                        <th class="py-3 px-3 text-end w-36 border-r border-slate-100">Realisasi (Rp)</th>
                        <th class="py-3 px-3 text-end w-36 border-r border-slate-100">Sisa Pagu (Rp)</th>
                        <th class="py-3 px-3 text-center w-36 border-r border-slate-100">Serapan (%)</th>
                        <th class="py-3 px-3 text-center w-36">Status Serapan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-tabular text-xs">
                    @forelse($daftarRekening as $idx => $r)
                    <tr class="hover:bg-blue-50/30 transition-colors rekening-row" 
                        data-status="{{ $r->status_serapan ?? $r->status_kesehatan }}"
                        data-sub="{{ $r->subKegiatan?->kode }}"
                        data-search="{{ strtolower($r->kode . ' ' . $r->nama . ' ' . ($r->jenis_belanja ?? '') . ' ' . ($r->subKegiatan?->kode ?? '') . ' ' . ($r->subKegiatan?->nama ?? '')) }}">
                        
                        <!-- Col 1: No -->
                        <td class="py-3 px-3 text-center text-slate-400 font-medium row-index border-r border-slate-100">
                            {{ $idx + 1 }}
                        </td>

                        <!-- Col 2: Kode Rekening -->
                        <td class="py-3 px-3 font-mono font-bold text-[#1d4ed8] whitespace-nowrap border-r border-slate-100">
                            {{ $r->kode }}
                        </td>

                        <!-- Col 3: Uraian Rekening Belanja -->
                        <td class="py-3 px-3 border-r border-slate-100">
                            <div class="font-semibold text-slate-800 leading-snug">{{ $r->nama }}</div>
                            @if(!empty($r->jenis_belanja))
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $r->jenis_belanja }}
                                </span>
                            </div>
                            @endif
                        </td>

                        <!-- Col 4: Sub Kegiatan Pengampu -->
                        <td class="py-3 px-3 border-r border-slate-100">
                            <div class="font-mono text-[11px] font-bold text-slate-600">{{ $r->subKegiatan?->kode ?? '-' }}</div>
                            <div class="text-[11px] text-slate-600 leading-snug mt-0.5">{{ $r->subKegiatan?->nama ?? '-' }}</div>
                        </td>

                        <!-- Col 5: Pagu DPA -->
                        <td class="py-3 px-3 text-end font-bold text-slate-800 whitespace-nowrap border-r border-slate-100">
                            Rp {{ number_format($r->pagu ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Col 6: Realisasi -->
                        <td class="py-3 px-3 text-end whitespace-nowrap border-r border-slate-100">
                            @if(($r->total_realisasi ?? 0) > 0)
                                <span class="font-bold text-emerald-700">Rp {{ number_format($r->total_realisasi, 0, ',', '.') }}</span>
                            @else
                                <span class="font-medium text-slate-400">Rp 0</span>
                            @endif
                        </td>

                        <!-- Col 7: Sisa Pagu -->
                        <td class="py-3 px-3 text-end font-semibold text-slate-600 whitespace-nowrap border-r border-slate-100">
                            Rp {{ number_format($r->sisa_pagu ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Col 8: Serapan (%) & Progress Bar -->
                        <td class="py-3 px-3 whitespace-nowrap border-r border-slate-100">
                            <div class="flex items-center gap-2">
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden flex-grow">
                                    @php
                                        $barColor = $r->persen >= 75 ? 'bg-emerald-500' : ($r->persen >= 40 ? 'bg-blue-600' : ($r->persen > 0 ? 'bg-amber-500' : 'bg-slate-200'));
                                    @endphp
                                    <div class="{{ $barColor }} h-2 rounded-full transition-all duration-300" style="width: {{ min($r->persen, 100) }}%"></div>
                                </div>
                                <span class="w-11 text-end font-mono font-bold text-[11px] {{ $r->persen >= 75 ? 'text-emerald-700' : ($r->persen >= 40 ? 'text-blue-700' : ($r->persen > 0 ? 'text-amber-700' : 'text-slate-400')) }}">
                                    {{ $r->persen }}%
                                </span>
                            </div>
                        </td>

                        <!-- Col 9: Status Serapan Badge -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            @php
                                $statusItem = $r->status_serapan ?? $r->status_kesehatan;
                            @endphp
                            @if($statusItem === 'Tinggi' || $statusItem === 'Optimal')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Tinggi</span>
                                </span>
                            @elseif($statusItem === 'Sedang')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    <span>Sedang</span>
                                </span>
                            @elseif($statusItem === 'Kritis / Over')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                    <span>Kritis / Over</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Rendah</span>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-8 text-slate-400">Belum ada data rekening belanja.</td>
                    </tr>
                    @endforelse

                    <!-- Empty state if filter yields zero matches -->
                    <tr id="emptySearchRow" class="hidden">
                        <td colspan="9" class="text-center py-10 bg-slate-50/50">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i data-lucide="search-x" class="w-5 h-5"></i>
                                </div>
                                <div class="font-bold text-slate-700 text-sm">Tidak ada rekening belanja yang sesuai</div>
                                <p class="text-xs text-slate-500 max-w-sm">Silakan ubah kata kunci pencarian atau sesuaikan filter status / sub kegiatan.</p>
                                <button type="button" onclick="resetAllFilters()" class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-[#1d4ed8] bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl transition cursor-pointer">
                                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                    <span>Reset Semua Filter</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>

                @php
                    $persenTotalRek = $totalPaguRek > 0 ? round(($totalRealisasiRek / $totalPaguRek) * 100, 2) : 0;
                @endphp
                <tfoot class="bg-slate-900 text-white font-mono text-xs font-bold text-nowrap">
                    <tr>
                        <td colspan="4" class="py-3 px-3 text-center text-slate-200 tracking-wider">
                            TOTAL KESELURUHAN ({{ $daftarRekening->count() }} REKENING)
                        </td>
                        <td class="py-3 px-3 text-end text-white">
                            Rp {{ number_format($totalPaguRek ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end text-emerald-400">
                            Rp {{ number_format($totalRealisasiRek ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end text-slate-300">
                            Rp {{ number_format($totalSisaRek ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center text-white font-black">
                            {{ $persenTotalRek }}%
                        </td>
                        <td class="py-3 px-3 text-center text-slate-400 text-[11px]">
                            @if($persenTotalRek >= 75)
                                <span class="text-emerald-400">Optimal</span>
                            @elseif($persenTotalRek >= 40)
                                <span class="text-blue-400">Sedang</span>
                            @else
                                <span class="text-amber-400">Perlu Perhatian</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
    let currentStatusFilter = 'semua';

    function filterByStatus(status) {
        if (status === 'Optimal') status = 'Tinggi';
        currentStatusFilter = status;

        // Update button visual styles
        document.querySelectorAll('.status-filter-btn').forEach(btn => {
            btn.classList.remove('bg-[#1d4ed8]', 'text-white', 'shadow-xs');
            btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200', 'shadow-2xs');
        });

        const activeBtn = document.getElementById('btnFilter-' + status);
        if (activeBtn) {
            activeBtn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200', 'shadow-2xs');
            activeBtn.classList.add('bg-[#1d4ed8]', 'text-white', 'shadow-xs');
        }

        applyFilter();
    }

    function applyFilter() {
        const searchInput = document.getElementById('searchInput');
        const searchTerm = searchInput.value.toLowerCase().trim();
        const subFilter = document.getElementById('subKegiatanFilter').value;
        const btnClear = document.getElementById('btnClearSearch');

        if (searchTerm.length > 0) {
            btnClear.classList.remove('hidden');
        } else {
            btnClear.classList.add('hidden');
        }

        const rows = document.querySelectorAll('.rekening-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowSub = row.getAttribute('data-sub');
            const rowSearch = row.getAttribute('data-search') || '';

            let matchStatus = true;
            if (currentStatusFilter !== 'semua') {
                matchStatus = (rowStatus === currentStatusFilter) || 
                              (currentStatusFilter === 'Tinggi' && rowStatus === 'Optimal');
            }

            let matchSub = true;
            if (subFilter !== '') {
                matchSub = (rowSub === subFilter);
            }

            let matchSearch = true;
            if (searchTerm !== '') {
                matchSearch = rowSearch.includes(searchTerm);
            }

            if (matchStatus && matchSub && matchSearch) {
                row.style.display = '';
                visibleCount++;
                const idxCell = row.querySelector('.row-index');
                if (idxCell) idxCell.textContent = visibleCount;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('visibleCount').textContent = visibleCount;

        const emptyRow = document.getElementById('emptySearchRow');
        if (visibleCount === 0) {
            emptyRow.classList.remove('hidden');
        } else {
            emptyRow.classList.add('hidden');
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function clearSearch() {
        const searchInput = document.getElementById('searchInput');
        searchInput.value = '';
        applyFilter();
        searchInput.focus();
    }

    function resetAllFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('subKegiatanFilter').value = '';
        filterByStatus('semua');
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endsection
