@extends('layouts.app')

@section('title', 'Capaian Kinerja dan Realisasi Fisik')
@section('judul', 'Capaian Kinerja dan Realisasi Fisik')
@section('judul-laporan-cetak', 'LAPORAN REKAPITULASI CAPAIAN KINERJA & REALISASI FISIK BULANAN')

@section('konten')
    @php
        $tahunId = $tahunAktif?->id;
        $totalSub = $totalSub ?? $daftarSubKegiatan->count();
        $totalPaguSub = $totalPaguSub ?? $daftarSubKegiatan->sum('pagu');
        $totalRealisasiKeuangan = $totalRealisasiKeuangan ?? $daftarSubKegiatan->sum('realisasi_keuangan');
        $totalIndikator = $totalIndikator ?? $daftarSubKegiatan->sum(fn($s) => $s->indikatorKinerja?->count() ?? 0);
        $totalIndikatorTercapai = $totalIndikatorTercapai ?? $daftarSubKegiatan->sum(fn($s) => $s->indikatorKinerja?->where('status', 'TERCAPAI')->count() ?? 0);
        $totalRealisasiKeuangan = $totalRealisasiKeuangan ?? \Illuminate\Support\Facades\DB::table('transaksi_realisasi')->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->sum('jumlah');
        $totalIndikator = $totalIndikator ?? $daftarSubKegiatan->sum(fn($s) => ($s->performanceIndicators ?? $s->indikatorKinerja)?->count() ?? 0);
        $totalIndikatorTercapai = $totalIndikatorTercapai ?? $daftarSubKegiatan->sum(fn($s) => ($s->performanceIndicators ?? $s->indikatorKinerja)?->filter(fn($pi) => $pi->target_nilai > 0 && $pi->realisasi_nilai >= $pi->target_nilai)->count() ?? 0);
    @endphp

    <div class="space-y-4">

        <!-- ========================================================================= -->
        <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (ARSITEKTUR DASBOR UTAMA)     -->
        <!-- ========================================================================= -->
        <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (ARSITEKTUR DASBOR UTAMA)     -->
        <!-- ========================================================================= -->
        <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">

            <!-- Header Row -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div
                        class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                        <i data-lucide="activity" class="w-5.5 h-5.5"></i>
                    </div>
                    <div>
                        <!-- Eyebrow Badge & Hierarchy -->
                        <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                                <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                            </span>
                            <span class="text-slate-300 text-xs">•</span>
                            <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika
                                (Aptika)</span>
                        </div>

                        <!-- Main Title -->
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                            SIPA ANGGARAN &mdash; Capaian Kinerja &amp; Realisasi Fisik
                        </h1>

                        <!-- Clean Subtitle -->
                        <p class="text-xs text-slate-500 font-medium mt-1.5">
                            Monitoring indikator kinerja (Output/Outcome), progres tahapan fisik bulanan, dan evaluasi
                            deviasi serapan keuangan TA {{ $tahunAktif?->tahun ?? 2026 }}
                        </p>
                    </div>
                </div>

                <!-- Right: Action Buttons (Harmonized Executive Controls) -->
                <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                    <a href="{{ route('realisasi-fisik.template-excel') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]"
                        title="Unduh format template CSV">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>Template Excel</span>
                    </a>
                    @if(auth()->user()?->canEdit())
                        <button type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition hover:shadow-md cursor-pointer"
                            data-bs-toggle="modal" data-bs-target="#modalImporFisik"
                            title="Buka dialog import spreadsheet CSV/Excel">
                            <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                            <span>Import CSV/Excel</span>
                        </button>
                    @endif
                    <a href="{{ route('realisasi-fisik.export-excel') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 rounded-xl shadow-2xs transition"
                        title="Export Rekap Fisik">
                        <i data-lucide="sheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Export Excel</span>
                    </a>
                    <button onclick="window.print()" type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]">
                        <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>Cetak PDF</span>
                    </button>
                </div>
            </div>

            <!-- 2. QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA) -->
            <div class="pt-4 no-print">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-600"></i>
                        Quick Access &amp; Ringkasan Kinerja Fisik
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">{{ $totalSub }} Sub Kegiatan Terdaftar</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <!-- CARD 1 (FEATURED ROYAL BLUE CARD) -->
                    <div
                        class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Rata-rata
                                    Fisik</span>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">KUMULATIF</span>
                            </div>
                            <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                                {{ number_format($avgFisik ?? 0, 1) }}%
                            </div>
                        </div>
                        <div
                            class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                            <span><i data-lucide="layers" class="w-3 h-3 inline mr-1 text-blue-200"></i>{{ $totalSub }} Sub
                                Kegiatan</span>
                            <span class="font-bold text-white">Target 100%</span>
                        </div>
                    </div>

                    <!-- CARD 2 (WHITE CLEAN CARD DENGAN MINI BLUE BAR) -->
                    <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Serapan Kas
                                    SPJ</span>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                    {{ number_format($avgKeuangan ?? 0, 1) }}%
                                </span>
                            </div>
                            <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                                Rp {{ number_format($totalRealisasiKeuangan ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                                <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500"
                                    style="width: {{ min(100, $avgKeuangan) }}%"></div>
                            </div>
                            <span class="text-[11px] text-slate-600 font-medium truncate block">Total Pagu: Rp
                                {{ number_format($totalPaguSub ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- CARD 3 (WHITE CLEAN CARD DENGAN STATUS DEVIASI) -->
                    <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Deviasi
                                    Fisik</span>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $deviasiAvg >= 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60' }} font-tabular uppercase">
                                    {{ $deviasiAvg >= 0 ? '+ LEBIH CEPAT' : 'TERTINGGAL' }}
                                </span>
                            </div>
                            <div
                                class="text-xl sm:text-2xl font-black font-tabular tracking-tight {{ $deviasiAvg >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mb-1">
                                {{ $deviasiAvg >= 0 ? '+' : '' }}{{ number_format($deviasiAvg ?? 0, 1) }}%
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                                <div class="h-full rounded-full {{ $deviasiAvg >= 0 ? 'bg-emerald-500' : 'bg-rose-500' }} transition-all duration-500"
                                    style="width: 100%"></div>
                            </div>
                            <span
                                class="text-[11px] text-slate-600 font-medium truncate block">{{ $deviasiAvg >= 0 ? 'Fisik melampaui pencairan kas' : 'Pencairan kas melampaui fisik' }}</span>
                        </div>
                    </div>

                    <!-- CARD 4 (WHITE CLEAN CARD DENGAN INDIKATOR KINERJA) -->
                    <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Indikator
                                    Kinerja</span>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200/60 font-tabular">
                                    {{ $totalIndikatorTercapai }}/{{ $totalIndikator }} Capai
                                </span>
                            </div>
                            <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                                {{ $totalIndikator }} Indikator
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                                <div class="h-full rounded-full bg-amber-500 transition-all duration-500"
                                    style="width: {{ $totalIndikator > 0 ? min(100, ($totalIndikatorTercapai / $totalIndikator) * 100) : 0 }}%">
                                </div>
                            </div>
                            <span class="text-[11px] text-slate-600 font-medium truncate block">Tolok Ukur Output &amp;
                                Outcome DPA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 2. GRAFIK KOMPARASI KEMAJUAN FISIK VS SERAPAN KEUANGAN                    -->
        <!-- ========================================================================= -->
        <div class="section-card p-4 sm:p-5 bg-white relative overflow-visible z-30 no-print">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="bar-chart-2" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Grafik Perbandingan Kemajuan Fisik vs Serapan Keuangan SPJ
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                            Visualisasi persentase capaian pekerjaan fisik terhadap serapan anggaran kas per Sub Kegiatan
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-xs shrink-0">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-slate-600">
                        <span class="w-3 h-3 rounded-sm bg-emerald-500 inline-block"></span> Capaian Fisik (%)
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-slate-600">
                        <span class="w-3 h-3 rounded-sm bg-[#1d4ed8] inline-block"></span> Serapan Keuangan (%)
                    </span>
                </div>
            </div>
            <div class="pt-3 overflow-visible">
                <div id="grafikFisikVsKeuangan" class="overflow-visible" style="min-height: 310px;"></div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 3. MATRIKS CAPAIAN KINERJA & REALISASI FISIK SUB KEGIATAN                 -->
        <!-- ========================================================================= -->
        <div class="section-card bg-white relative z-10 shadow-2xs">

            <!-- Table Header Bar & Search / Filter Controls -->
            <div
                class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3 flex-wrap no-print">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="table-2" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Matriks Capaian Fisik &amp; Kinerja Sub Kegiatan
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                            Rekapitulasi lengkap status deviasi, bobot tahapan, dan indikator tolok ukur per Sub Kegiatan
                        </p>
                    </div>
                </div>

                <!-- Search and Filter Controls -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                        <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>{{ $totalSub }} Sub</span>
                    </span>

                    <!-- Search Input -->
                    <div class="relative">
                        <i data-lucide="search"
                            class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="cariSubKegiatan" placeholder="Cari nama / kode sub..."
                            class="pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] w-48 sm:w-60 transition" />
                    </div>

                    <!-- Filter Deviasi -->
                    <select id="filterDeviasi"
                        class="py-1.5 px-3 text-xs bg-slate-50 hover:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] font-semibold text-slate-700 transition">
                        <option value="all">Semua Status Deviasi</option>
                        <option value="cepat">Fisik Lebih Cepat (+)</option>
                        <option value="tertinggal">Fisik Tertinggal (-)</option>
                    </select>
                </div>
            </div>

            <!-- Table Responsive -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs" id="tabelRealisasiFisik">
                    <thead
                        class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/90">
                        <tr>
                            <th class="py-3 px-3.5 text-center w-12">No</th>
                            <th class="py-3 px-3.5 w-44">Kode Sub Kegiatan</th>
                            <th class="py-3 px-3.5 min-w-[280px]">Nama Sub Kegiatan &amp; Program</th>
                            <th class="py-3 px-3.5 text-right w-36">Pagu DPA</th>
                            <th class="py-3 px-3.5 text-center w-36">Progres Fisik</th>
                            <th class="py-3 px-3.5 text-center w-36">Serapan Keuangan</th>
                            <th class="py-3 px-3.5 text-center w-32">Deviasi</th>
                            <th class="py-3 px-3.5 text-center w-32">Indikator</th>
                            <th class="py-3 px-3.5 text-center w-28 no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700" id="tabelBodyFisik">
                        @forelse($daftarSubKegiatan as $idx => $sub)
                            @php
                                $isOfficial = str_starts_with($sub->kode, '2.16');
                            @endphp
                            <tr class="hover:bg-blue-50/40 transition-colors row-sub-kegiatan"
                                data-nama="{{ strtolower($sub->nama) }}" data-kode="{{ strtolower($sub->kode) }}"
                                data-deviasi="{{ $sub->deviasi >= 0 ? 'cepat' : 'tertinggal' }}">

                                <!-- No -->
                                <td class="py-3.5 px-3.5 text-center font-bold text-slate-400 font-tabular">
                                    {{ $idx + 1 }}
                                </td>

                                <!-- Kode Sub -->
                                <td class="py-3.5 px-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono {{ $isOfficial ? 'bg-blue-50 text-[#1d4ed8] border border-blue-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                        {{ $sub->kode }}
                                    </span>
                                </td>

                                <!-- Nama Sub & Program -->
                                <td class="py-3.5 px-3.5">
                                    <div class="font-bold text-slate-900 text-xs sm:text-[13px] leading-snug">
                                        {{ $sub->nama }}
                                    </div>
                                    <div class="text-[11px] text-slate-600 font-medium flex items-center gap-1.5 mt-1">
                                        <i data-lucide="folder-git-2" class="w-3 h-3 text-slate-400"></i>
                                        <span>{{ $sub->kegiatan?->program?->nama ?? 'Program Diskominfo Kalbar' }}</span>
                                    </div>
                                    @if($sub->keterangan)
                                        <div
                                            class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200 mt-1.5">
                                            <i data-lucide="alert-circle" class="w-2.5 h-2.5"></i>
                                            <span>{{ $sub->keterangan }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Pagu DPA -->
                                <td
                                    class="py-3.5 px-3.5 text-right font-bold text-slate-900 font-tabular text-xs sm:text-[13px] text-nowrap">
                                    Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}
                                </td>

                                <!-- Progres Fisik -->
                                <td class="py-3.5 px-3.5">
                                    <div class="flex flex-col items-center">
                                        <span class="font-extrabold text-emerald-700 font-tabular text-xs mb-1.5">
                                            {{ number_format($sub->capaian_fisik_terakhir ?? 0, 1) }}%
                                        </span>
                                        <div class="w-24 sm:w-28 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                                                style="width: {{ min(100, (float) $sub->capaian_fisik_terakhir) }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Serapan Keuangan -->
                                <td class="py-3.5 px-3.5">
                                    <div class="flex flex-col items-center">
                                        <span class="font-extrabold text-[#1d4ed8] font-tabular text-xs mb-1.5">
                                            {{ number_format($sub->persen_keuangan ?? 0, 1) }}%
                                        </span>
                                        <div class="w-24 sm:w-28 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-300"
                                                style="width: {{ min(100, (float) $sub->persen_keuangan) }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Deviasi -->
                                <td class="py-3.5 px-3.5 text-center">
                                    @if($sub->deviasi >= 0)
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-tabular">
                                            <i data-lucide="trending-up" class="w-3 h-3 text-emerald-600"></i>
                                            +{{ number_format($sub->deviasi ?? 0, 1) }}%
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200/70 font-tabular">
                                            <i data-lucide="trending-down" class="w-3 h-3 text-rose-600"></i>
                                            {{ number_format($sub->deviasi ?? 0, 1) }}%
                                        </span>
                                    @endif
                                </td>

                                <!-- Indikator Kinerja -->
                                <td class="py-3.5 px-3.5 text-center">
                                    @if($sub->jumlah_indikator > 0)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/80 font-tabular"
                                            title="{{ $sub->jumlah_indikator }} Indikator DPA">
                                            <i data-lucide="target" class="w-3 h-3 text-amber-600"></i>
                                            {{ $sub->indikator_tercapai ?? 0 }}/{{ $sub->jumlah_indikator }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[11px] italic">0 target</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-3.5 text-center no-print">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('realisasi-fisik.detail', $sub->id) }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-[#1d4ed8] hover:bg-[#1d4ed8] hover:text-white border border-blue-200 transition-colors shadow-2xs"
                                            title="Matriks Detail & Indikator Kinerja">
                                            <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <button type="button"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-200 border border-slate-200 transition-colors shadow-2xs cursor-pointer"
                                            data-bs-toggle="modal" data-bs-target="#modalFisik{{ $sub->id }}"
                                            title="Lihat Capaian Bulanan">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-slate-400">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p class="font-medium text-xs">Belum ada data sub kegiatan pada tahun anggaran ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer / Summary bar -->
            <div
                class="p-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-[#1d4ed8]"></i>
                    <span>Menampilkan <strong>{{ $totalSub }}</strong> Sub Kegiatan TA
                        {{ $tahunAktif?->tahun ?? 2026 }}</span>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-slate-600">
                    <span>Rata-rata Fisik: <strong
                            class="text-emerald-700 font-tabular">{{ number_format($avgFisik ?? 0, 1) }}%</strong></span>
                    <span>Serapan Keuangan: <strong
                            class="text-[#1d4ed8] font-tabular">{{ number_format($avgKeuangan ?? 0, 1) }}%</strong></span>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 4. MODALS RINCIAN FISIK BULANAN PER SUB KEGIATAN                          -->
    <!-- ========================================================================= -->
    @foreach($daftarSubKegiatan as $sub)
        <div class="modal fade" id="modalFisik{{ $sub->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden">

                    <!-- Modal Header -->
                    <div class="modal-header bg-slate-50 border-b border-slate-100 p-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center shrink-0 border border-blue-200/80">
                                <i data-lucide="bar-chart-3" class="w-4.5 h-4.5"></i>
                            </div>
                            <div>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono bg-blue-100 text-[#1d4ed8] mb-0.5">
                                    {{ $sub->kode }}
                                </span>
                                <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                    {{ $sub->nama }}
                                </h3>
                            </div>
                        </div>
                        <button type="button" class="btn-close text-xs" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-4 sm:p-5 space-y-4">

                        <!-- 3 Quick Tiles for Sub Kegiatan -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Progres
                                    Fisik</span>
                                <span
                                    class="text-lg font-black font-tabular text-emerald-700">{{ number_format($sub->capaian_fisik_terakhir ?? 0, 1) }}%</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Serapan Kas
                                    SPJ</span>
                                <span
                                    class="text-lg font-black font-tabular text-[#1d4ed8]">{{ number_format($sub->persen_keuangan ?? 0, 1) }}%</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Status
                                    Deviasi</span>
                                <span
                                    class="text-lg font-black font-tabular {{ $sub->deviasi >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $sub->deviasi >= 0 ? '+' : '' }}{{ number_format($sub->deviasi ?? 0, 1) }}%
                                </span>
                            </div>
                        </div>

                        <!-- Tahapan Realisasi Fisik Bulanan -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span
                                    class="text-xs font-bold text-slate-800 flex items-center gap-1.5 uppercase tracking-wider">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                                    Tahapan Fisik &amp; Capaian Bulanan (Jan - Des)
                                </span>
                                <span class="text-[11px] text-slate-600 font-medium">Satuan Persentase Kumulatif (%)</span>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                                <table class="w-full text-center text-xs">
                                    <thead
                                        class="bg-slate-50 font-bold text-slate-600 text-[10px] uppercase border-b border-slate-200">
                                        <tr>
                                            <th class="py-2 px-2 text-left min-w-[140px]">Tahapan</th>
                                            <th class="py-2 px-1.5 w-12 bg-blue-50/60 text-[#1d4ed8]">Bbt</th>
                                            <th class="py-2 px-1">Jan</th>
                                            <th class="py-2 px-1">Feb</th>
                                            <th class="py-2 px-1">Mar</th>
                                            <th class="py-2 px-1">Apr</th>
                                            <th class="py-2 px-1">Mei</th>
                                            <th class="py-2 px-1">Jun</th>
                                            <th class="py-2 px-1">Jul</th>
                                            <th class="py-2 px-1">Ags</th>
                                            <th class="py-2 px-1">Sep</th>
                                            <th class="py-2 px-1">Okt</th>
                                            <th class="py-2 px-1">Nov</th>
                                            <th class="py-2 px-1">Des</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-tabular text-[11px]">
                                        @forelse($sub->physicalRealizations as $pr)
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-2 px-2 text-left font-semibold text-slate-800">
                                                    {{ $pr->tahapan_pelaksanaan }}
                                                </td>
                                                <td class="py-2 px-1.5 font-bold bg-blue-50/40 text-[#1d4ed8]">
                                                    {{ (float) $pr->bobot_tahapan }}%
                                                </td>
                                                <td class="py-2 px-1">{{ (float) $pr->januari }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->februari }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->maret }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->april }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->mei }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->juni }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->juli }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->agustus }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->september }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->oktober }}%</td>
                                                <td class="py-2 px-1">{{ (float) $pr->november }}%</td>
                                                <td class="py-2 px-1 font-bold text-emerald-700">{{ (float) $pr->desember }}%</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="14" class="py-4 text-center text-slate-400 italic">Belum ada tahapan
                                                    fisik terinput.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Indikator Kinerja Output & Outcome -->
                        @if($sub->performanceIndicators->count() > 0)
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span
                                        class="text-xs font-bold text-slate-800 flex items-center gap-1.5 uppercase tracking-wider">
                                        <i data-lucide="target" class="w-3.5 h-3.5 text-amber-600"></i>
                                        Indikator Kinerja DPA (Output &amp; Outcome)
                                    </span>
                                    <span class="text-[11px] text-slate-600 font-medium">{{ $sub->performanceIndicators->count() }}
                                        Indikator</span>
                                </div>

                                <div class="space-y-2">
                                    @foreach($sub->performanceIndicators as $ind)
                                        @php
                                            $isAchieved = $ind->target_nilai > 0 && $ind->realisasi_nilai >= $ind->target_nilai;
                                            $pct = $ind->target_nilai > 0 ? round(($ind->realisasi_nilai / $ind->target_nilai) * 100, 1) : 0;
                                        @endphp
                                        <div
                                            class="p-2.5 rounded-xl border border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div>
                                                <div class="flex items-center gap-2 mb-0.5">
                                                    <span
                                                        class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $ind->jenis == 'OUTCOME' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                                        {{ $ind->jenis }}
                                                    </span>
                                                    <span class="text-xs font-bold text-slate-900">{{ $ind->tolok_ukur }}</span>
                                                </div>
                                                <div class="text-[11px] text-slate-500 font-medium">
                                                    Target: <strong class="text-slate-800">{{ $ind->target_teks }}</strong> &bull;
                                                    Realisasi: <strong class="text-slate-800">{{ $ind->realisasi_teks ?: '-' }}</strong>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold font-tabular {{ $isAchieved ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                    {{ $pct }}% Capaian
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-slate-50 border-t border-slate-100 p-3.5 flex items-center justify-between">
                        <button type="button"
                            class="px-3.5 py-2 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition"
                            data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <a href="{{ route('realisasi-fisik.detail', $sub->id) }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition">
                            <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                            <span>Kelola Matriks &amp; Indikator</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

    <!-- ========================================================================= -->
    <!-- 5. MODAL IMPORT REALISASI FISIK DARI EXCEL / CSV (PREMIUM REDESIGN)        -->
    <!-- ========================================================================= -->
    @if(auth()->user()?->canEdit())
        <div class="modal fade" id="modalImporFisik" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-2xl border border-slate-200/90 shadow-2xl overflow-hidden">
                    <!-- Modal Header -->
                    <div class="modal-header bg-slate-50/80 border-b border-slate-100 p-4 sm:p-5">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200/80 shadow-2xs shrink-0">
                                <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-tight m-0">
                                    Import Data Realisasi Fisik (CSV / Excel)
                                </h3>
                                <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                                    Sinkronisasi massal progres fisik bulanan seluruh sub kegiatan melalui berkas spreadsheet
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn-close text-xs" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('realisasi-fisik.import-excel') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4 sm:p-6 space-y-4">

                            <!-- Drag & Drop Upload Zone -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                                    <span>Pilih atau Unggah Berkas:</span>
                                    <span class="text-[11px] font-normal text-slate-400">Format .csv atau .txt (Maks. 5
                                        MB)</span>
                                </label>
                                <div id="dropzoneCsv"
                                    class="relative border-2 border-dashed border-slate-300 hover:border-emerald-600 bg-slate-50/70 hover:bg-emerald-50/20 rounded-2xl p-6 text-center transition-all cursor-pointer group"
                                    onclick="document.getElementById('inputBerkasCsv').click()">
                                    <input type="file" id="inputBerkasCsv" name="berkas_excel" class="hidden"
                                        accept=".csv, .txt" required onchange="tampilkanInfoBerkas(this)">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-white border border-slate-200 shadow-2xs text-emerald-600 flex items-center justify-center mx-auto mb-2.5 group-hover:scale-105 transition-transform">
                                        <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-xs sm:text-sm font-bold text-slate-800 mb-0.5" id="labelUploadPrompt">
                                        Klik untuk memilih berkas atau seret berkas CSV ke sini
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium m-0" id="labelUploadSub">
                                        Pastikan berkas menggunakan tanda koma (,) sebagai pemisah nilai kolom
                                    </p>
                                    <div id="fileSelectedBadge"
                                        class="hidden mt-3 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200 font-tabular shadow-2xs">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                                        <span id="fileNameText">berkas.csv</span>
                                        <span id="fileSizeText" class="text-emerald-700/75 text-[11px] font-normal">(0
                                            KB)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Format Guidance & Preview Table -->
                            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 space-y-2.5">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <span
                                        class="text-xs font-bold text-slate-700 flex items-center gap-1.5 uppercase tracking-wider text-[11px]">
                                        <i data-lucide="info" class="w-3.5 h-3.5 text-emerald-600"></i>
                                        Susunan Kolom Template Berkas CSV
                                    </span>
                                    <a href="{{ route('realisasi-fisik.template-excel') }}"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:underline">
                                        <i data-lucide="download" class="w-3 h-3"></i>
                                        <span>Unduh Template Resmi</span>
                                    </a>
                                </div>

                                <!-- Sample Data Preview -->
                                <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                                    <table class="w-full text-center text-[10px] font-tabular border-collapse">
                                        <thead class="bg-slate-100/90 text-slate-700 font-bold uppercase tracking-wider">
                                            <tr>
                                                <th class="py-2 px-2.5 text-left border-r border-slate-200 whitespace-nowrap">
                                                    kode_sub_kegiatan</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">jan</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">feb</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">mar</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">apr</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">mei</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">jun</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">jul</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">ags</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">sep</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">okt</th>
                                                <th class="py-2 px-1 w-10 border-r border-slate-200">nov</th>
                                                <th class="py-2 px-1 w-10">des</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-slate-600 divide-y divide-slate-100">
                                            <tr>
                                                <td
                                                    class="py-1.5 px-2.5 text-left font-mono font-bold text-[#1d4ed8] border-r border-slate-100 whitespace-nowrap">
                                                    2.16.03.1.01.0004</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">8</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">15</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">25</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">35</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">48</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">60</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">70</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">78</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">85</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">90</td>
                                                <td class="py-1.5 px-1 border-r border-slate-100">95</td>
                                                <td class="py-1.5 px-1 font-bold text-emerald-700">100</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-[10px] text-slate-600 font-medium m-0">
                                    * Nilai kolom Januari s/d Desember merupakan persentase capaian kumulatif (skala 0 - 100).
                                </p>
                            </div>

                        </div>

                        <div class="modal-footer bg-slate-50 border-t border-slate-100 p-3.5 flex items-center justify-between">
                            <a href="{{ route('realisasi-fisik.template-excel') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition shadow-2xs">
                                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                                <span>Unduh Template CSV</span>
                            </a>
                            <div class="flex items-center gap-2">
                                <button type="button"
                                    class="px-4 py-2 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition shadow-2xs"
                                    data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                                    <i data-lucide="upload-cloud" class="w-3.5 h-3.5"></i>
                                    <span>Mulai Importt Data</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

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
            function tampilkanInfoBerkas(input) {
                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    const badge = document.getElementById('fileSelectedBadge');
                    const nameEl = document.getElementById('fileNameText');
                    const sizeEl = document.getElementById('fileSizeText');
                    const promptEl = document.getElementById('labelUploadPrompt');

                    if (nameEl) nameEl.textContent = file.name;
                    if (sizeEl) sizeEl.textContent = '(' + (file.size / 1024).toFixed(1) + ' KB)';
                    if (badge) badge.classList.remove('hidden');
                    if (promptEl) promptEl.textContent = 'Berkas Terpilih Siap Di-import:';
                    if (window.lucide) window.lucide.createIcons();
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                // 1. ApexChart Render
                const subCategories = {!! json_encode($daftarSubKegiatan->take(12)->map(fn($s) => Str::limit($s->nama, 24))) !!};
                const seriesFisik = {!! json_encode($daftarSubKegiatan->take(12)->map(fn($s) => (float) $s->capaian_fisik_terakhir)) !!};
                const seriesKeuangan = {!! json_encode($daftarSubKegiatan->take(12)->map(fn($s) => (float) $s->persen_keuangan)) !!};
                const subDetailData = {!! json_encode($daftarSubKegiatan->take(12)->values()->map(function ($s) {
            return [
                'kode' => $s->kode,
                'nama' => $s->nama,
                'pagu' => number_format($s->pagu ?? 0, 0, ',', '.'),
                'realisasi' => number_format($s->realisasi_keuangan ?? 0, 0, ',', '.'),
                'fisik' => (float) $s->capaian_fisik_terakhir,
                'keuangan' => (float) $s->persen_keuangan,
                'deviasi' => (float) $s->deviasi,
            ];
        })) !!};

                const options = {
                    series: [
                        { name: 'Capaian Fisik (%)', data: seriesFisik },
                        { name: 'Serapan Keuangan (%)', data: seriesKeuangan }
                    ],
                    chart: {
                        type: 'bar',
                        height: 310,
                        toolbar: { show: false },
                        fontFamily: 'Plus Jakarta Sans, sans-serif'
                    },
                    colors: ['#10b981', '#1d4ed8'],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '42%',
                            borderRadius: 4
                        },
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: subCategories,
                        labels: {
                            style: { fontSize: '11px', colors: '#64748b' }
                        },
                        tooltip: {
                            enabled: false
                        }
                    },
                    yaxis: {
                        max: 100,
                        labels: {
                            formatter: function (val) {
                                return val.toFixed(0) + '%';
                            },
                            style: { fontSize: '11px', colors: '#64748b' }
                        }
                    },
                    fill: { opacity: 1 },
                    tooltip: {
                        shared: true,
                        intersect: false,
                        offsetY: -35,
                        x: {
                            formatter: function (val, opts) {
                                const idx = opts?.dataPointIndex;
                                return (idx !== undefined && subDetailData[idx]) ? subDetailData[idx].nama : val;
                            }
                        },
                        custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                            if (dataPointIndex < 0 || !subDetailData[dataPointIndex]) {
                                return '';
                            }
                            const d = subDetailData[dataPointIndex];
                            const isPositif = d.deviasi >= 0;
                            const deviasiBadge = isPositif
                                ? `<span style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 800; padding: 2px 7px; border-radius: 9999px; font-size: 10.5px; white-space: nowrap;">Deviasi +${d.deviasi.toFixed(1)}%</span>`
                                : `<span style="background: rgba(244, 63, 94, 0.15); color: #e11d48; font-weight: 800; padding: 2px 7px; border-radius: 9999px; font-size: 10.5px; white-space: nowrap;">Deviasi ${d.deviasi.toFixed(1)}%</span>`;

                            const statusKeterangan = isPositif
                                ? 'Kemajuan fisik melampaui / seimbang terhadap serapan kas SPJ.'
                                : 'Serapan kas SPJ mendahului kemajuan fisik (perlu percepatan fisik).';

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
                                                                                                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                                                                                                            Capaian Fisik Aktual
                                                                                                        </span>
                                                                                                        <span style="font-weight: 800; color: #059669; font-family: monospace; font-size: 12px;">${d.fisik.toFixed(1)}%</span>
                                                                                                    </div>
                                                                                                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px;">
                                                                                                        <span style="display: flex; align-items: center; gap: 6px; color: #334155; font-weight: 600;">
                                                                                                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #1d4ed8; display: inline-block;"></span>
                                                                                                            Serapan Keuangan SPJ
                                                                                                        </span>
                                                                                                        <span style="font-weight: 800; color: #1d4ed8; font-family: monospace; font-size: 12px;">${d.keuangan.toFixed(1)}%</span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 10.5px; color: #64748b; background: #f1f5f9; padding: 5px 8px; border-radius: 6px; margin-bottom: 6px;">
                                                                                                    <span>Realisasi SPJ: <b style="color: #0f172a;">Rp ${d.realisasi}</b></span>
                                                                                                    <span style="color: #cbd5e1;">|</span>
                                                                                                    <span>Pagu: <b style="color: #0f172a;">Rp ${d.pagu}</b></span>
                                                                                                </div>
                                                                                                <div style="font-size: 10.5px; color: #64748b; border-top: 1px dashed #e2e8f0; padding-top: 5px; display: flex; align-items: flex-start; gap: 4px; line-height: 1.3;">
                                                                                                    <span style="color: #f59e0b; font-size: 11px; line-height: 1;">ℹ️</span>
                                                                                                    <span>${statusKeterangan}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        `;
                        }
                    },
                    legend: {
                        show: false
                    },
                    grid: {
                        borderColor: '#f1f5f9',
                        strokeDashArray: 4
                    }
                };

                const chartEl = document.querySelector("#grafikFisikVsKeuangan");
                if (chartEl) {
                    const chart = new ApexCharts(chartEl, options);
                    chart.render();
                }

                // 2. Client-side Search & Filter
                const inputCari = document.getElementById('cariSubKegiatan');
                const selectFilter = document.getElementById('filterDeviasi');
                const rows = document.querySelectorAll('.row-sub-kegiatan');

                function applyFilters() {
                    const keyword = inputCari ? inputCari.value.toLowerCase().trim() : '';
                    const devFilter = selectFilter ? selectFilter.value : 'all';

                    rows.forEach(row => {
                        const nama = row.getAttribute('data-nama') || '';
                        const kode = row.getAttribute('data-kode') || '';
                        const deviasi = row.getAttribute('data-deviasi') || '';

                        const matchKeyword = !keyword || nama.includes(keyword) || kode.includes(keyword);
                        const matchDev = (devFilter === 'all') || (devFilter === deviasi);

                        if (matchKeyword && matchDev) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                }

                if (inputCari) inputCari.addEventListener('input', applyFilters);
                if (selectFilter) selectFilter.addEventListener('change', applyFilters);

                // Lucide Icons init inside dynamic elements
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        </script>
    @endpush
@endsection