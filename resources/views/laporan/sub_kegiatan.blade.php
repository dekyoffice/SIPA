@extends('layouts.app')

@section('judul', 'Progres & Capaian Kinerja Sub Kegiatan')
@section('judul-laporan-cetak', 'LAPORAN EVALUASI CAPAIAN KINERJA & SUB KEGIATAN DPA')

@section('konten')
@php
    $persenKeuTotal = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;
    $deviasiTotal = ($avgFisik !== null) ? round($avgFisik - $persenKeuTotal, 2) : null;
    $programList = $subKegiatan->pluck('kegiatan.program')->filter()->unique('id')->sortBy('nama');
@endphp

<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS                               -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden shadow-2xs border border-slate-200/90 rounded-2xl">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="list-checks" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Progres Sub Kegiatan</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Progres &amp; Kinerja Sub Kegiatan TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1">
                        Evaluasi terpadu target indikator, realisasi belanja kas SPJ, dan capaian fisik per sub kegiatan DPA Bidang Aptika
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('laporan.sub-kegiatan.export-excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer shadow-2xs">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Excel</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl transition cursor-pointer shadow-2xs">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards (4 Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-4 no-print">
            
            <!-- Card 1: Total Sub Kegiatan -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Sub Kegiatan</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ $subKegiatan->count() }} Sub Kegiatan
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Pagu Total: <strong>Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}</strong></span>
                </div>
            </div>

            <!-- Card 2: Realisasi Keuangan (SPJ) -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Realisasi Kas (SPJ)</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Belanja Sah
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    {{ $persenKeuTotal }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Terserap: Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Card 3: Rata-rata Progres Fisik -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-cyan-50/30 border border-slate-100 hover:border-cyan-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-cyan-100 text-cyan-700 flex items-center justify-center">
                            <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Rata-rata Progres Fisik</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-cyan-50 text-cyan-700 border border-cyan-200">
                        Output Fisik
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-cyan-800 tracking-tight font-tabular">
                    {{ $avgFisik !== null ? number_format($avgFisik, 1) . '%' : 'Menunggu Input' }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Bobot kemajuan fisik tertimbang DPA</span>
                </div>
            </div>

            <!-- Card 4: Deviasi Fisik vs SPJ -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'to-emerald-50/30 hover:border-emerald-200' : 'to-rose-50/30 hover:border-rose-200' }} border border-slate-100 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center">
                            <i data-lucide="{{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'sparkles' : 'alert-triangle' }}" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Deviasi Fisik vs SPJ</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'Positif' : 'Perlu Dorongan' }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'text-emerald-800' : 'text-rose-800' }} tracking-tight font-tabular">
                    {{ $deviasiTotal !== null ? ($deviasiTotal >= 0 ? "+$deviasiTotal%" : "$deviasiTotal%") : '-' }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>{{ $deviasiTotal !== null ? ($deviasiTotal >= 0 ? 'Fisik mendahului belanja' : 'Fisik perlu percepatan') : 'Menunggu realisasi fisik' }}</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TABEL KINERJA SUB KEGIATAN & PENCARIAN                                 -->
    <!-- ========================================================================= -->
    <div class="section-card bg-white relative overflow-hidden shadow-2xs border border-slate-200/90 rounded-2xl">
        
        <!-- Toolbar Filter & Search -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 no-print bg-slate-50/40">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto flex-wrap">
                <!-- Search Input -->
                <div class="relative min-w-[260px] max-w-sm">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" 
                        id="searchInput" 
                        placeholder="Cari kode, nama sub kegiatan, atau target indikator..." 
                        class="w-full pl-9 pr-8 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-[#1d4ed8] focus:ring-2 focus:ring-blue-500/15 focus:outline-hidden transition shadow-2xs"
                        onkeyup="applySubFilter()" />
                    <button type="button" id="btnClearSearch" onclick="clearSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Program Dropdown Filter -->
                <div class="relative">
                    <select id="programFilter" onchange="applySubFilter()" class="w-full sm:w-auto text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-3 py-2 pr-8 focus:border-[#1d4ed8] focus:ring-2 focus:ring-blue-500/15 focus:outline-hidden transition shadow-2xs cursor-pointer">
                        <option value="">Semua Program ({{ $programList->count() }})</option>
                        @foreach($programList as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->kode }} - {{ Str::limit($prog->nama, 35) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Right Info Badge -->
            <div class="flex items-center gap-2 self-start md:self-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200 shadow-2xs">
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-blue-600"></i>
                    <span>Total {{ $subKegiatan->count() }} Sub Kegiatan</span>
                </span>
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse table-modern-print" id="tabelSubKegiatan">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3" style="width: 140px;">Kode Sub</th>
                        <th class="px-4 py-3">Nama Sub Kegiatan &amp; Indikator Kinerja</th>
                        <th class="px-4 py-3" style="width: 220px;">Program / Kegiatan</th>
                        <th class="px-3 py-3 text-center" style="width: 70px;">Akun</th>
                        <th class="px-4 py-3 text-end" style="width: 135px;">Pagu (Rp)</th>
                        <th class="px-4 py-3 text-end" style="width: 135px;">Realisasi SPJ</th>
                        <th class="px-4 py-3 text-end" style="width: 125px;">Sisa Pagu</th>
                        <th class="px-3 py-3 text-center" style="width: 105px;">% SPJ</th>
                        <th class="px-3 py-3 text-center" style="width: 105px;">% Fisik</th>
                        <th class="px-3 py-3 text-center" style="width: 95px;">Deviasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($subKegiatan as $s)
                    @php
                        $rowProgramId = $s->kegiatan?->program_id ?? '';
                        $rowProgramNama = $s->kegiatan?->program?->nama ?? '-';
                        $rowKegiatanNama = $s->kegiatan?->nama ?? '-';
                    @endphp
                    <tr class="sub-kegiatan-row hover:bg-slate-50/80 transition-colors"
                        data-kode="{{ strtolower($s->kode) }}"
                        data-nama="{{ strtolower($s->nama) }}"
                        data-target="{{ strtolower($s->target ?? '') }}"
                        data-program="{{ strtolower($rowProgramNama) }}"
                        data-kegiatan="{{ strtolower($rowKegiatanNama) }}"
                        data-program-id="{{ $rowProgramId }}">
                        
                        <!-- Kode Sub -->
                        <td class="px-4 py-3.5 align-top font-mono text-xs font-bold text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/70">
                                {{ $s->kode }}
                            </span>
                        </td>

                        <!-- Nama Sub Kegiatan & Target -->
                        <td class="px-4 py-3.5 align-top">
                            <div class="font-bold text-slate-900 leading-snug">
                                {{ $s->nama }}
                            </div>
                            @if($s->target)
                            <div class="inline-flex items-center gap-1.5 text-[11px] text-slate-600 bg-slate-50 px-2 py-1 rounded-md border border-slate-200/60 mt-1.5 font-medium">
                                <i data-lucide="target" class="w-3.5 h-3.5 text-rose-500 shrink-0"></i>
                                <span>Target: <strong class="text-slate-800">{{ $s->target }}</strong></span>
                            </div>
                            @endif
                        </td>

                        <!-- Program / Kegiatan -->
                        <td class="px-4 py-3.5 align-top">
                            <div class="font-bold text-slate-800 leading-tight">
                                {{ $rowProgramNama }}
                            </div>
                            <div class="text-[11px] text-slate-500 flex items-center gap-1 mt-1 font-medium">
                                <i data-lucide="folder" class="w-3 h-3 text-slate-400 shrink-0"></i>
                                <span>{{ $rowKegiatanNama }}</span>
                            </div>
                        </td>

                        <!-- Akun -->
                        <td class="px-3 py-3.5 align-top text-center text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200" title="{{ $s->rekeningBelanja->count() }} Rekening Belanja">
                                {{ $s->rekeningBelanja->count() }}
                            </span>
                        </td>

                        <!-- Pagu DPA -->
                        <td class="px-4 py-3.5 align-top text-end font-mono text-xs font-bold text-slate-800 text-nowrap">
                            Rp {{ number_format($s->pagu ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Realisasi SPJ -->
                        <td class="px-4 py-3.5 align-top text-end font-mono text-xs font-bold text-emerald-700 text-nowrap">
                            Rp {{ number_format($s->total_realisasi ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Sisa Pagu -->
                        <td class="px-4 py-3.5 align-top text-end font-mono text-xs text-slate-500 text-nowrap">
                            Rp {{ number_format($s->sisa_pagu ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- % SPJ Serapan -->
                        <td class="px-3 py-3.5 align-top text-center">
                            @php
                                $spjColor = $s->persen_serapan >= 75 ? 'emerald' : ($s->persen_serapan >= 40 ? 'blue' : 'amber');
                            @endphp
                            <div class="flex flex-col items-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-extrabold font-mono border bg-{{ $spjColor }}-50 text-{{ $spjColor }}-700 border-{{ $spjColor }}-200">
                                    {{ number_format($s->persen_serapan, 1) }}%
                                </span>
                                <div class="w-16 h-1.5 rounded-full bg-slate-100 overflow-hidden mt-1.5 no-print">
                                    <div class="h-full rounded-full bg-{{ $spjColor }}-500" style="width: {{ min(100, $s->persen_serapan) }}%"></div>
                                </div>
                            </div>
                        </td>

                        <!-- % Capaian Fisik -->
                        <td class="px-3 py-3.5 align-top text-center">
                            @if($s->capaian_fisik !== null)
                            <div class="flex flex-col items-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-extrabold font-mono border bg-cyan-50 text-cyan-800 border-cyan-200">
                                    {{ number_format($s->capaian_fisik, 1) }}%
                                </span>
                                <div class="w-16 h-1.5 rounded-full bg-slate-100 overflow-hidden mt-1.5 no-print">
                                    <div class="h-full rounded-full bg-cyan-600" style="width: {{ min(100, $s->capaian_fisik) }}%"></div>
                                </div>
                            </div>
                            @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-400 border border-slate-200">
                                Menunggu Input
                            </span>
                            @endif
                        </td>

                        <!-- Deviasi -->
                        <td class="px-3 py-3.5 align-top text-center text-nowrap">
                            @if($s->deviasi !== null)
                                @if($s->deviasi >= 0)
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-md text-[11px] font-bold font-mono bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i data-lucide="arrow-up-right" class="w-3 h-3 text-emerald-600"></i>
                                    +{{ number_format($s->deviasi, 1) }}%
                                </span>
                                @else
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-md text-[11px] font-bold font-mono bg-rose-50 text-rose-700 border border-rose-200">
                                    <i data-lucide="arrow-down-right" class="w-3 h-3 text-rose-600"></i>
                                    {{ number_format($s->deviasi, 1) }}%
                                </span>
                                @endif
                            @else
                                <span class="text-slate-400 text-xs font-semibold">-</span>
                            @endif
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-12 text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                <i data-lucide="inbox" class="w-6 h-6"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-600">Belum ada data sub kegiatan terdaftar.</div>
                        </td>
                    </tr>
                    @endforelse

                    <!-- Empty State for Search Filter -->
                    <tr id="emptyStateRow" class="hidden">
                        <td colspan="10" class="text-center py-12 text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                <i data-lucide="search-x" class="w-6 h-6"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-600">Tidak ada sub kegiatan yang sesuai dengan filter pencarian.</div>
                            <button type="button" onclick="resetAllFilters()" class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-[#1d4ed8] bg-blue-50 hover:bg-blue-100 rounded-lg transition cursor-pointer">
                                <span>Reset Filter</span>
                            </button>
                        </td>
                    </tr>
                </tbody>

                <!-- Table Footer (Total Summary) -->
                <tfoot class="bg-slate-900 text-white font-mono text-nowrap font-bold">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-uppercase text-center text-xs tracking-wider text-slate-200">
                            TOTAL KESELURUHAN ({{ $subKegiatan->count() }} SUB KEGIATAN)
                        </td>
                        <td class="px-4 py-3 text-end text-white text-xs">
                            Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-end text-emerald-400 text-xs">
                            Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-end text-slate-300 text-xs">
                            Rp {{ number_format($totalSisa ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center text-white text-xs font-black">
                            {{ $persenKeuTotal }}%
                        </td>
                        <td class="px-3 py-3 text-center text-cyan-300 text-xs font-black">
                            {{ $avgFisik !== null ? number_format($avgFisik, 1) . '%' : '-' }}
                        </td>
                        <td class="px-3 py-3 text-center text-xs font-black {{ ($deviasiTotal !== null && $deviasiTotal >= 0) ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $deviasiTotal !== null ? ($deviasiTotal >= 0 ? "+$deviasiTotal%" : "$deviasiTotal%") : '-' }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Info Bar -->
        <div class="p-3.5 sm:px-5 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 no-print">
            <div class="flex items-center gap-2">
                <i data-lucide="info" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Menampilkan <strong id="visibleCount" class="text-slate-800">{{ $subKegiatan->count() }}</strong> dari <strong>{{ $subKegiatan->count() }}</strong> sub kegiatan</span>
            </div>
            <div class="text-[11px] text-slate-400 font-medium">
                DPA SKPD TA {{ $tahunAktif?->tahun ?? date('Y') }} &bull; Bidang Aplikasi Informatika
            </div>
        </div>

    </div>

</div>

<!-- Client-Side Filter Script -->
<script>
function applySubFilter() {
    const q = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
    const progId = document.getElementById('programFilter')?.value || '';
    const rows = document.querySelectorAll('.sub-kegiatan-row');
    const btnClear = document.getElementById('btnClearSearch');

    if (btnClear) {
        btnClear.classList.toggle('hidden', q === '');
    }

    let visible = 0;
    rows.forEach(row => {
        const kode = row.getAttribute('data-kode') || '';
        const nama = row.getAttribute('data-nama') || '';
        const target = row.getAttribute('data-target') || '';
        const program = row.getAttribute('data-program') || '';
        const kegiatan = row.getAttribute('data-kegiatan') || '';
        const rowProgId = row.getAttribute('data-program-id') || '';

        const matchQuery = !q || kode.includes(q) || nama.includes(q) || target.includes(q) || program.includes(q) || kegiatan.includes(q);
        const matchProgram = !progId || rowProgId === progId;

        if (matchQuery && matchProgram) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    const emptyEl = document.getElementById('emptyStateRow');
    if (emptyEl) {
        emptyEl.classList.toggle('hidden', visible > 0);
    }

    const countEl = document.getElementById('visibleCount');
    if (countEl) {
        countEl.textContent = visible;
    }
}

function clearSearch() {
    const input = document.getElementById('searchInput');
    if (input) {
        input.value = '';
        input.focus();
    }
    applySubFilter();
}

function resetAllFilters() {
    const input = document.getElementById('searchInput');
    if (input) input.value = '';
    const prog = document.getElementById('programFilter');
    if (prog) prog.value = '';
    applySubFilter();
}

document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<style>
@media print {
    .no-print, button, input, select {
        display: none !important;
    }
    .table-modern-print {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 8.5pt !important;
    }
    .table-modern-print th, .table-modern-print td {
        border: 1px solid #cbd5e1 !important;
        padding: 5px 6px !important;
    }
    .table-modern-print thead {
        display: table-header-group !important;
        background-color: #f1f5f9 !important;
    }
    .table-modern-print tr {
        page-break-inside: avoid !important;
    }
}
</style>
@endsection
