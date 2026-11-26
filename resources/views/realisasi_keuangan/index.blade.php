@extends('layouts.app')

@section('judul', 'Realisasi Keuangan (Buku Kas & SPJ)')
@section('judul-laporan-cetak', 'BUKU KAS UMUM & LAPORAN REALISASI KEUANGAN (SPJ)')

@section('konten')
    {{-- SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden mb-4">

        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div
                    class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="receipt" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span
                            class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika (Aptika)</span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Realisasi Keuangan &amp; Buku Kas SPJ
                    </h1>

                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Pencatatan bukti pertanggungjawaban belanja anggaran dan kuitansi SPJ Bidang Aptika TA
                        {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('realisasi-keuangan.template-excel') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]"
                    title="Unduh format template CSV">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Template Excel</span>
                </a>
                @if(auth()->user()?->canEdit())
                    <button
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition cursor-pointer"
                        data-bs-toggle="modal" data-bs-target="#modalImporSPJ" title="Buka Excel Studio & Editor Grid">
                        <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                        <span>Excel Studio / Import</span>
                    </button>
                @endif
                <a href="{{ route('realisasi-keuangan.export-excel') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 rounded-xl shadow-2xs transition">
                    <i data-lucide="sheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Excel</span>
                </a>
                <button onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Cetak PDF</span>
                </button>
                @if(auth()->user()?->canEdit())
                    <a href="{{ route('realisasi-keuangan.tambah') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                        <span>Input Transaksi SPJ</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <!-- CARD 1 (FEATURED ROYAL BLUE CARD) -->
                <div
                    class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Realisasi SPJ
                                Keuangan</span>
                            <span
                                class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">TERSERAP</span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            Rp {{ number_format($totalRealized ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="receipt" class="w-3 h-3 inline mr-1 text-blue-200"></i>Akumulasi Transaksi
                            Terfilter</span>
                        <span class="font-bold text-white">SP2D Sah</span>
                    </div>
                </div>

                <!-- CARD 2 (WHITE CLEAN CARD DENGAN MINI BLUE BAR) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Kuitansi /
                                Voucher SPJ</span>
                            <span
                                class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                {{ $totalTransaksi }} Kuitansi
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $totalTransaksi }} Berkas
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500"
                                style="width: {{ min(100, $totalTransaksi > 0 ? 100 : 0) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Tercatat dalam Jejak Audit SIPA</span>
                    </div>
                </div>

                <!-- CARD 3 (WHITE CLEAN CARD DENGAN MINI AMBER BAR) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tahun Anggaran
                                Aktif</span>
                            <span
                                class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200/60 font-tabular">
                                TA {{ $tahunAktif?->tahun ?? date('Y') }}
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $tahunAktif?->is_locked ? 'FINAL / TERKUNCI' : 'PERIODE AKTIF' }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: 100%">
                            </div>
                        </div>
                        <span
                            class="text-[11px] text-slate-600 font-medium">{{ $tahunAktif?->is_locked ? 'Anggaran Terkunci (Final)' : 'Periode Berjalan DPA Murni' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Data Sub Kegiatan Terpilih (Poin 4 & 5) --}}
    @if($subTerpilih)
        <div class="section-card p-4 bg-white mb-4 border-l-4 border-l-[#1d4ed8]">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span
                        class="px-2 py-0.5 rounded-md text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200 font-tabular">{{ $subTerpilih->kode }}</span>
                    <strong class="text-slate-800 text-sm sm:text-base font-extrabold">{{ $subTerpilih->nama }}</strong>
                </div>
                <span
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/60">
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-blue-600"></i>
                    Ringkasan Sub Kegiatan
                </span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 pt-3 border-t border-slate-100">
                <div class="p-2.5 bg-slate-50/80 rounded-xl border border-slate-200/70">
                    <small class="text-slate-500 font-semibold block text-[11px] uppercase tracking-wider">TOTAL PAGU
                        DPA</small>
                    <span class="font-black font-tabular text-slate-900 text-sm mt-0.5 block">Rp
                        {{ number_format($subTerpilih->pagu ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="p-2.5 bg-emerald-50/60 rounded-xl border border-emerald-100">
                    <small class="text-emerald-700 font-semibold block text-[11px] uppercase tracking-wider">ANGGARAN
                        TERPAKAI</small>
                    <span class="font-black font-tabular text-emerald-700 text-sm mt-0.5 block">Rp
                        {{ number_format($subTerpilih->realisasi_total ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="p-2.5 bg-blue-50/60 rounded-xl border border-blue-100">
                    <small class="text-blue-700 font-semibold block text-[11px] uppercase tracking-wider">SISA PAGU</small>
                    <span
                        class="font-black font-tabular {{ $subTerpilih->sisa_pagu >= 0 ? 'text-[#1d4ed8]' : 'text-rose-600' }} text-sm mt-0.5 block">Rp
                        {{ number_format($subTerpilih->sisa_pagu ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="p-2.5 bg-sky-50/60 rounded-xl border border-sky-100">
                    <small class="text-sky-700 font-semibold block text-[11px] uppercase tracking-wider">PERSENTASE
                        SERAPAN</small>
                    <span
                        class="font-black font-tabular text-sky-700 text-sm mt-0.5 block">{{ $subTerpilih->persen_serapan }}%</span>
                </div>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. GRAFIK TREN BELANJA BULANAN (SECTION CARD KEDUA)                       -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden mb-4 no-print">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="trending-up" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Grafik Tren Realisasi Belanja Bulanan (Januari s/d Desember)
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Visualisasi nominal pengeluaran kas SPJ per bulan TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/60 shrink-0">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                Tren Bulanan SPJ
            </span>
        </div>
        <div class="pt-3">
            <div id="grafikTrenBulanan" style="min-height: 240px;"></div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. FILTER KATEGORI & PENCARIAN SPJ (SECTION CARD KETIGA)                  -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative mb-4 no-print border border-slate-200/90 rounded-2xl shadow-2xs"
        style="overflow: visible !important; position: relative; z-index: 40;">
        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="filter" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Filter Kategori &amp; Pencarian SPJ
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Saring transaksi berdasarkan sub kegiatan, bulan pengeluaran kas, sumber dokumen atau kata kunci
                    </p>
                </div>
            </div>
            <button
                class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition cursor-pointer"
                type="button" onclick="toggleFilterSPJ()">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-slate-500"></i>
                <span>Opsi Filter</span>
                <i data-lucide="chevron-down" id="iconFilterChevron"
                    class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200"></i>
            </button>
        </div>

        <div id="collapseFilter" class="pt-3" style="overflow: visible !important;">
            <form method="GET" action="{{ route('realisasi-keuangan.index') }}#daftarTransaksiSPJ" id="formFilterSPJ"
                style="overflow: visible !important;">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end"
                    style="overflow: visible !important;">

                    {{-- 1. Tahun Anggaran --}}
                    <div class="sm:col-span-1 lg:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Anggaran</label>
                        <select name="tahun_id"
                            class="w-full text-xs rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-800 font-semibold focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-2xs">
                            @foreach($daftarTahun as $th)
                                <option value="{{ $th->id }}" {{ $tahunId == $th->id ? 'selected' : '' }}>TA {{ $th->tahun }}
                                    {{ $th->is_aktif ? '(Aktif)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Sub Kegiatan --}}
                    <div class="sm:col-span-1 lg:col-span-4">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Sub Kegiatan</label>
                        <select name="sub_kegiatan_id"
                            class="w-full text-xs rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-2xs"
                            id="filterSubKegiatan">
                            <option value="">-- Semua Sub Kegiatan --</option>
                            @foreach($daftarSubKegiatan as $s)
                                <option value="{{ $s->id }}" {{ $filterSub == $s->id ? 'selected' : '' }}>
                                    [{{ $s->kode }}] {{ Str::limit($s->nama, 38) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Dropdown Centang Multi-Bulan (Kembali ke Mode Checklist dengan Layer Tinggi Bebas Potong) --}}
                    @php
                        $namaBlnLengkap = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember'
                        ];
                        $filterBulanArr = is_array($filterBulan) ? $filterBulan : ($filterBulan ? [$filterBulan] : []);
                    @endphp
                    <div class="sm:col-span-1 lg:col-span-3 relative" style="overflow: visible !important; z-index: 60;">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">
                            <i class="bi bi-calendar-check text-[#1d4ed8] me-1"></i>Pilih Bulan (Centang)
                        </label>
                        <div class="dropdown relative" style="overflow: visible !important; z-index: 60;">
                            <button
                                class="btn btn-outline-secondary btn-sm dropdown-toggle w-100 text-start d-flex justify-content-between align-items-center bg-white shadow-2xs"
                                type="button" id="dropdownCentangBulan" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" aria-expanded="false"
                                style="font-size:0.84rem; border-color: #e2e8f0; color: #1e293b; border-radius: 0.75rem; padding: 0.5rem 0.75rem;">
                                <span id="labelDropdownBulan" class="text-truncate font-medium">
                                    @if(empty($filterBulanArr))
                                        Semua Bulan (12 Bulan)
                                    @else
                                        {{ count($filterBulanArr) }} Bulan Terpilih
                                    @endif
                                </span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-2xl rounded-2xl border border-slate-200 bg-white"
                                aria-labelledby="dropdownCentangBulan"
                                style="min-width: 320px; z-index: 99999 !important; position: absolute; margin-top: 6px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(0, 0, 0, 0.05); border-radius: 16px;">
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                    <span class="fw-bold small text-dark"><i
                                            class="bi bi-calendar-check me-1 text-primary"></i>Pilih Bulan:</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary py-0 px-2"
                                            style="font-size:0.7rem;" onclick="pilihBulanSemua(true)">Semua</button>
                                        <button type="button" class="btn btn-outline-secondary py-0 px-2"
                                            style="font-size:0.7rem;" onclick="pilihBulanSemua(false)">Reset</button>
                                    </div>
                                </div>

                                {{-- Quick Filter Triwulan --}}
                                <div class="d-flex gap-1 mb-2 pb-2 border-bottom">
                                    <button type="button" class="btn btn-light btn-sm flex-fill py-0 text-muted"
                                        style="font-size:0.7rem;" onclick="pilihTriwulan(1)">TW 1</button>
                                    <button type="button" class="btn btn-light btn-sm flex-fill py-0 text-muted"
                                        style="font-size:0.7rem;" onclick="pilihTriwulan(2)">TW 2</button>
                                    <button type="button" class="btn btn-light btn-sm flex-fill py-0 text-muted"
                                        style="font-size:0.7rem;" onclick="pilihTriwulan(3)">TW 3</button>
                                    <button type="button" class="btn btn-light btn-sm flex-fill py-0 text-muted"
                                        style="font-size:0.7rem;" onclick="pilihTriwulan(4)">TW 4</button>
                                </div>

                                {{-- Checkbox 12 Bulan (Grid 2 Kolom) --}}
                                <div class="row g-2">
                                    @foreach($namaBlnLengkap as $num => $namaLengkap)
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input chk-bulan" type="checkbox" name="bulan[]"
                                                    value="{{ $num }}" id="bln_{{ $num }}" {{ in_array($num, $filterBulanArr) ? 'checked' : '' }} onchange="updateLabelDropdownBulan()">
                                                <label class="form-check-label small text-dark" for="bln_{{ $num }}"
                                                    style="cursor:pointer; font-size:0.8rem;">
                                                    {{ $namaLengkap }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3 pt-2 border-top">
                                    <button type="button" onclick="tutupDropdownBulan()"
                                        class="btn btn-primary btn-sm w-100 py-1.5 font-bold shadow-sm"
                                        style="font-size: 0.8rem; border-radius: 8px;">
                                        <i class="bi bi-check2 me-1"></i>Terapkan Pilihan Bulan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Sumber Berkas / Dokumen Excel --}}
                    <div class="sm:col-span-1 lg:col-span-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">
                            <i class="bi bi-file-earmark-excel text-emerald-600 me-1"></i>Sumber Dokumen
                        </label>
                        <select name="dokumen"
                            class="w-full text-xs rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-2xs">
                            <option value="">-- Semua Dokumen ({{ count($daftarDokumen ?? []) }} File) --</option>
                            @foreach($daftarDokumen ?? [] as $dok)
                                <option value="{{ $dok }}" {{ ($filterDokumen ?? '') == $dok ? 'selected' : '' }}>
                                    📄 {{ Str::limit($dok, 28) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 5. Baris Pencarian SPJ & Tombol Aksi --}}
                    <div
                        class="col-span-1 sm:col-span-2 lg:col-span-12 pt-2 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2">
                        <div class="flex-1 relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="q"
                                class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-2xs"
                                placeholder="Cari No. SPJ, uraian belanja, nama penerima/vendor, atau nominal..."
                                value="{{ $search }}">
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-blue-700 rounded-xl transition cursor-pointer shadow-sm shadow-blue-700/20">
                                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                <span>Cari SPJ</span>
                            </button>
                            @if($search || $filterSub || $filterRekening || $filterDokumen || !empty($rawBulan) || !empty($filterBulanArr))
                                <a href="{{ route('realisasi-keuangan.index') }}#daftarTransaksiSPJ"
                                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition cursor-pointer"
                                    title="Reset Semua Filter">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    <span>Reset Filter</span>
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. TABEL TRANSAKSI SPJ (SECTION CARD KEEMPAT)                             -->
    <!-- ========================================================================= -->
    <div id="daftarTransaksiSPJ" class="section-card p-4 sm:p-5 bg-white relative overflow-hidden scroll-mt-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3">
            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="receipt" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Daftar Transaksi &amp; Kuitansi SPJ
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Buku kas umum pengeluaran, nomor bukti kuitansi, rincian rekening belanja dan lampiran
                        berkas
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    Total {{ $daftarTransaksi->total() ?? $daftarTransaksi->count() }} Data SPJ
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" id="tabelRealisasiSPJ" style="font-size:0.85rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 140px;">No. SPJ & Jejak Upload</th>
                        <th style="width: 100px;">Tanggal</th>
                        <th>Uraian Belanja & Sub Kegiatan</th>
                        <th>Rekening Belanja</th>
                        <th class="text-end" style="width: 140px;">Jumlah (Rp)</th>
                        <th>Penerima / Vendor</th>
                        <th style="width: 100px;" class="text-center kolom-aksi no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarTransaksi as $t)
                        <tr>
                            <td class="text-nowrap">
                                <div class="fw-bold text-primary font-monospace" style="font-size:0.82rem;">
                                    {{ $t->nomor_spj }}
                                </div>
                                @if($t->nama_dokumen)
                                    <div class="mt-1 d-flex align-items-center gap-1 flex-wrap">
                                        <button type="button"
                                            class="badge bg-success-subtle text-success border border-success-subtle font-monospace d-inline-flex align-items-center gap-1 cursor-pointer py-1 px-1.5"
                                            onclick="bukaBerkasExcelTersimpan('{{ addslashes($t->nama_dokumen) }}')"
                                            title="Klik untuk membuka & mengedit berkas {{ $t->nama_dokumen }} di Excel Studio"
                                            style="font-size:0.68rem; border-radius:4px;">
                                            <i class="bi bi-pencil-square text-success"></i>
                                            <span>{{ Str::limit($t->nama_dokumen, 20) }}</span>
                                        </button>
                                        <a href="{{ route('realisasi-keuangan.index', ['dokumen' => $t->nama_dokumen]) }}"
                                            class="text-muted small px-1" title="Filter hanya transaksi dari file ini"
                                            style="font-size:0.7rem;">
                                            <i class="bi bi-funnel"></i>
                                        </a>
                                    </div>
                                @endif
                                <div class="text-muted d-flex align-items-center gap-1 mt-1" style="font-size:0.72rem;"
                                    title="Waktu dibuat/diunggah ke sistem">
                                    <i class="bi bi-clock-history text-primary"></i>
                                    <span>{{ $t->created_at ? $t->created_at->format('d/m/Y H:i') : '-' }}</span>
                                    <span class="text-secondary">&bull;
                                        {{ $t->dibuatOleh?->nama_lengkap ?? 'Superadmin' }}</span>
                                </div>
                            </td>
                            <td class="small text-muted text-nowrap">{{ date('d/m/Y', strtotime($t->tanggal)) }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $t->uraian }}</div>
                                <small class="text-muted"><i class="bi bi-diagram-3 me-1"></i>[{{ $t->subKegiatan?->kode }}]
                                    {{ Str::limit($t->subKegiatan?->nama, 35) }}</small>

                                {{-- Multi-File Badges (Poin 14) --}}
                                @if(!empty($t->daftar_berkas))
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach($t->daftar_berkas as $b)
                                            <a href="{{ asset('storage/' . $b['path']) }}" target="_blank"
                                                class="badge bg-light text-primary border text-decoration-none"
                                                style="font-size:0.7rem;">
                                                <i class="bi bi-paperclip me-1"></i>{{ Str::limit($b['nama'], 25) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark fw-semibold font-monospace text-nowrap">
                                    {{ $t->rekeningBelanja?->kode }}
                                </div>
                                <div class="small text-muted">{{ Str::limit($t->rekeningBelanja?->nama, 30) }}</div>
                            </td>
                            <td class="text-end text-success fw-bold font-monospace text-nowrap">Rp
                                {{ number_format($t->jumlah ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="small text-dark">{{ $t->penerima_atau_vendor ?: '-' }}</div>
                                @if($t->catatan)
                                    <small class="text-muted fst-italic">{{ $t->catatan }}</small>
                                @endif
                            </td>
                            <td class="text-center text-nowrap kolom-aksi no-print">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-info p-1 px-2" data-bs-toggle="modal"
                                        data-bs-target="#modalSPJ{{ $t->id }}" title="Lihat Rincian Bukti SPJ"
                                        style="border-radius:6px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if(auth()->user()?->canEdit())
                                        <a href="{{ route('realisasi-keuangan.edit', $t->id) }}"
                                            class="btn btn-sm btn-outline-warning text-dark p-1 px-2" title="Edit Transaksi"
                                            style="border-radius:6px;">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('realisasi-keuangan.hapus', $t->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus transaksi SPJ {{ $t->nomor_spj }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus"
                                                style="border-radius:6px;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi realisasi SPJ yang
                                sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($daftarTransaksi->hasPages())
            <div class="pt-3 mt-3 border-t border-slate-100 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Menampilkan {{ $daftarTransaksi->firstItem() }} -
                    {{ $daftarTransaksi->lastItem() }} dari total {{ $daftarTransaksi->total() }} kuitansi</small>
                {{ $daftarTransaksi->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Modals Detail SPJ (dengan riwayat jejak buat & multi-file) --}}
    @foreach($daftarTransaksi as $t)
        <div class="modal fade" id="modalSPJ{{ $t->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold fs-6"><i class="bi bi-receipt me-2 text-primary"></i>Rincian SPJ:
                            {{ $t->nomor_spj }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="row g-2 small text-muted">
                                <div class="col-sm-6">
                                    <i class="bi bi-clock-history me-1 text-primary"></i> <strong>Waktu
                                        Input/Upload:</strong>
                                    {{ $t->created_at ? $t->created_at->format('d F Y - H:i:s') . ' WIB' : '-' }}
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-person-check me-1 text-success"></i>
                                    <strong>Petugas/Operator:</strong>
                                    {{ $t->dibuatOleh?->nama_lengkap ?? 'Superadmin' }}
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Nomor SPJ / Bukti Kas:</small>
                                <span class="fw-bold font-monospace text-primary fs-6">{{ $t->nomor_spj }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Tanggal Transaksi:</small>
                                <span class="fw-semibold">{{ date('d F Y', strtotime($t->tanggal)) }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Sub Kegiatan:</small>
                                <span class="fw-semibold">[{{ $t->subKegiatan?->kode }}]
                                    {{ $t->subKegiatan?->nama }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Rekening Belanja:</small>
                                <span class="fw-semibold font-monospace">[{{ $t->rekeningBelanja?->kode }}]
                                    {{ $t->rekeningBelanja?->nama }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Jumlah Pengeluaran (Rp):</small>
                                <span class="fw-bold font-monospace text-success fs-5">Rp
                                    {{ number_format($t->jumlah ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Pihak Penerima / Vendor:</small>
                                <span class="fw-semibold">{{ $t->penerima_atau_vendor ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Uraian Keperluan:</small>
                            <p class="text-dark mb-0">{{ $t->uraian }}</p>
                        </div>
                        @if($t->catatan)
                            <div class="mb-3">
                                <small class="text-muted d-block">Catatan Tambahan:</small>
                                <p class="text-muted fst-italic mb-0">{{ $t->catatan }}</p>
                            </div>
                        @endif

                        {{-- Daftar Berkas Bukti (Poin 14) --}}
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1 fw-semibold">Berkas Bukti / Dokumen Kuitansi
                                Terlampir:</small>
                            @if(!empty($t->daftar_berkas))
                                <div class="list-group">
                                    @foreach($t->daftar_berkas as $idx => $b)
                                        <a href="{{ asset('storage/' . $b['path']) }}" target="_blank"
                                            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2">
                                            <div>
                                                <i class="bi bi-file-earmark-check text-primary me-2"></i>
                                                <span>{{ $b['nama'] }}</span>
                                            </div>
                                            <span class="badge bg-primary rounded-pill"><i
                                                    class="bi bi-box-arrow-up-right me-1"></i>Buka File</span>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small fst-italic">Tidak ada berkas bukti fisik terunggah.</span>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                        @if(auth()->user()?->canEdit())
                            <a href="{{ route('realisasi-keuangan.edit', $t->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square me-1"></i> Edit SPJ
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Modal Interactive Excel Studio & Spreadsheet Grid Editor (Semi-App Desktop Look & Feel) --}}
    <div class="modal fade" id="modalImporSPJ" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-fullscreen-xl-down modal-xl modal-dialog-scrollable" id="dialogExcelStudio"
            style="transition: all 0.2s ease;">
            <div class="modal-content shadow-2xl border-0 rounded-4 overflow-hidden"
                style="background-color: #F3F4F6; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">

                {{-- Excel Desktop Title Bar (Green Office 365) --}}
                <div class="excel-title-bar text-white d-flex align-items-center justify-content-between px-3 py-1.5"
                    style="background: #107C41; border-bottom: 1px solid #0E6B37; user-select: none;">
                    {{-- Left: App Icon & Quick Access --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex align-items-center justify-content-center bg-white rounded-1 text-success fw-bold shadow-sm"
                            style="width: 24px; height: 24px; font-size: 0.8rem; background: #FFFFFF; color: #107C41;">
                            <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                        </div>
                        <div class="vr bg-white opacity-25 mx-1" style="height: 16px;"></div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button"
                                class="btn btn-sm btn-link text-white p-0 px-1 opacity-75 hover-opacity-100"
                                onclick="simpanMassalSpreadsheet()" title="Simpan ke SIPA (Ctrl+S)">
                                <i class="bi bi-floppy2"></i>
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-link text-white p-0 px-1 opacity-75 hover-opacity-100"
                                onclick="unduhTemplateKosongXlsx()" title="Unduh Template Format Kosong (.xlsx)">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-link text-white p-0 px-1 opacity-75 hover-opacity-100"
                                onclick="document.getElementById('fileSpreadsheetInput').click()" title="Buka File Excel">
                                <i class="bi bi-folder2-open"></i>
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-link text-white p-0 px-1 opacity-75 hover-opacity-100"
                                onclick="exportGridKeXlsx()" title="Export ke Excel (.xlsx)">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Center: Active File Name & Document Status Indicator --}}
                    <div class="text-center d-flex align-items-center justify-content-center gap-2 flex-wrap">
                        <div class="d-flex align-items-center gap-1 text-white">
                            <i class="bi bi-file-earmark-excel-fill text-warning"></i>
                            <span class="fw-bold" id="labelNamaBerkasExcel"
                                style="font-size: 0.84rem; letter-spacing: 0.2px;">Format_Multi_Kolom_DPA_2026.xlsx</span>
                        </div>
                        <span class="badge bg-white text-success font-monospace px-1.5 py-0.5" id="badgeStatusBerkas"
                            style="font-size: 0.65rem;">DRAFT</span>
                        <span class="text-white-50 small d-none d-md-inline font-monospace" id="infoUkuranDanBarisBerkas"
                            style="font-size: 0.72rem;">(Format Multi-Kolom DPA
                            {{ $tahunAktif?->tahun ?? date('Y') }})</span>
                    </div>

                    {{-- Right: Window Controls --}}
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="btn btn-sm text-white p-1 px-2 border-0 hover-bg-darker"
                            onclick="toggleExcelFullscreen()" title="Layar Penuh (Toggle Fullscreen)">
                            <i class="bi bi-arrows-fullscreen" id="ikonFullscreen" style="font-size: 0.85rem;"></i>
                        </button>
                        <button type="button" class="btn-close btn-close-white p-1" data-bs-dismiss="modal"
                            title="Tutup Studio Excel"></button>
                    </div>
                </div>

                {{-- Excel Ribbon Tabs & Action Toolbar --}}
                <div class="excel-ribbon-container bg-white border-bottom shadow-sm">
                    {{-- Ribbon Navigation Tabs --}}
                    <ul class="nav nav-tabs border-0 px-2 pt-1 bg-light" id="excelRibbonNav" role="tablist"
                        style="font-size: 0.78rem; background: #F9FAFB; border-bottom: 1px solid #E5E7EB !important;">
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link active py-1.5 px-3 fw-semibold text-success border-0 border-bottom border-2 border-success"
                                id="tab-format-btn" data-bs-toggle="tab" data-bs-target="#tab-format" type="button"
                                role="tab">
                                <i class="bi bi-type me-1"></i> Beranda
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-3 fw-semibold text-secondary border-0" id="tab-edit-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-edit" type="button" role="tab">
                                <i class="bi bi-grid-3x3 me-1"></i> Baris & Kolom
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-3 fw-semibold text-secondary border-0" id="tab-rumus-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-rumus" type="button" role="tab">
                                <i class="bi bi-calculator me-1"></i> Kalkulasi & Rumus
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-3 fw-semibold text-secondary border-0" id="tab-berkas-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-berkas" type="button" role="tab">
                                <i class="bi bi-folder2-open me-1"></i> Berkas & Data
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-3 fw-semibold text-secondary border-0" id="tab-dpa-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-dpa" type="button" role="tab">
                                <i class="bi bi-layout-text-window me-1"></i> Format DPA
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-3 fw-semibold text-secondary border-0" id="tab-riwayat-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-riwayat" type="button" role="tab"
                                onclick="muatDaftarBerkasRiwayat()">
                                <i class="bi bi-clock-history me-1"></i> Riwayat Berkas (<span
                                    id="counterBerkasSaved">{{ count($daftarExcelStudio ?? []) }}</span>)
                            </button>
                        </li>
                    </ul>

                    {{-- Ribbon Tab Panels --}}
                    <div class="tab-content p-2 bg-white" id="excelRibbonPanels">
                        {{-- TAB 1: Beranda & Format Sel (Font, Styling, Alignment, Number Formats, Borders,
                        Clipboard) --}}
                        <div class="tab-pane fade show active" id="tab-format" role="tabpanel">
                            <div class="d-flex align-items-center flex-wrap gap-2">

                                {{-- Group 1: Clipboard & History --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="undoExcelGrid()" title="Batalkan / Undo (Ctrl+Z)"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="redoExcelGrid()" title="Ulangi / Redo (Ctrl+Y)"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </div>
                                    <div class="btn-group btn-group-sm ms-1" role="group">
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="salinSelAktif()" title="Salin / Copy (Ctrl+C)"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="potongSelAktif()" title="Potong / Cut (Ctrl+X)"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-scissors"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            id="btnFormatPainter" onclick="toggleFormatPainter()"
                                            title="Salin Format Sel (Format Painter)" style="height: 28px; width: 28px;">
                                            <i class="bi bi-brush"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Group 2: Font Family & Size --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <select class="form-select form-select-sm py-0 px-2 fw-semibold" id="fontFamilySelector"
                                        onchange="terapkanFontFamily(this.value)"
                                        style="width: 130px; height: 28px; font-size: 0.76rem;"
                                        title="Pilih Jenis Huruf (Font)">
                                        <option value="'Segoe UI', sans-serif" selected>Segoe UI</option>
                                        <option value="'Plus Jakarta Sans', sans-serif">Jakarta Sans</option>
                                        <option value="'Calibri', sans-serif">Calibri</option>
                                        <option value="'Arial', sans-serif">Arial</option>
                                        <option value="'Times New Roman', serif">Times New Roman</option>
                                        <option value="'Roboto', sans-serif">Roboto</option>
                                        <option value="'Tahoma', sans-serif">Tahoma</option>
                                        <option value="'Verdana', sans-serif">Verdana</option>
                                        <option value="'Courier New', monospace">Monospace (Code)</option>
                                    </select>

                                    <select class="form-select form-select-sm py-0 px-1 fw-semibold text-center"
                                        id="fontSizeSelector" onchange="terapkanFontSize(this.value)"
                                        style="width: 60px; height: 28px; font-size: 0.76rem;" title="Ukuran Huruf">
                                        <option value="0.70rem">8 pt</option>
                                        <option value="0.74rem">9 pt</option>
                                        <option value="0.78rem">10 pt</option>
                                        <option value="0.82rem" selected>11 pt</option>
                                        <option value="0.88rem">12 pt</option>
                                        <option value="0.95rem">14 pt</option>
                                        <option value="1.05rem">16 pt</option>
                                        <option value="1.20rem">18 pt</option>
                                        <option value="1.35rem">20 pt</option>
                                    </select>

                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1 fw-bold"
                                            onclick="ubahUkuranFontStep(1)" title="Perbesar Huruf (A^)"
                                            style="height: 28px; width: 26px; font-size: 0.75rem;">
                                            A<sup>▲</sup>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1 fw-bold"
                                            onclick="ubahUkuranFontStep(-1)" title="Perkecil Huruf (Av)"
                                            style="height: 28px; width: 26px; font-size: 0.75rem;">
                                            A<sub>▼</sub>
                                        </button>
                                    </div>
                                </div>

                                {{-- Group 3: Bold, Italic, Underline, Strikethrough & Borders --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 fw-bold"
                                            onclick="toggleStyleActiveCell('bold')" title="Tebal / Bold (Ctrl+B)"
                                            style="height: 28px; width: 28px;">
                                            B
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 fst-italic"
                                            onclick="toggleStyleActiveCell('italic')" title="Miring / Italic (Ctrl+I)"
                                            style="height: 28px; width: 28px; font-family: serif;">
                                            I
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 text-decoration-underline"
                                            onclick="toggleStyleActiveCell('underline')"
                                            title="Garis Bawah / Underline (Ctrl+U)" style="height: 28px; width: 28px;">
                                            U
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 text-decoration-line-through"
                                            onclick="toggleStyleActiveCell('strike')" title="Coret / Strikethrough"
                                            style="height: 28px; width: 28px;">
                                            S
                                        </button>
                                    </div>

                                    {{-- Dropdown Border Garis Sel --}}
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-outline-secondary btn-sm py-1 px-1.5 d-flex align-items-center gap-1"
                                            type="button" data-bs-toggle="dropdown" title="Garis Batas Sel (Borders)"
                                            style="height: 28px;">
                                            <i class="bi bi-border-all"></i>
                                            <i class="bi bi-caret-down-fill" style="font-size: 0.55rem;"></i>
                                        </button>
                                        <ul class="dropdown-menu shadow-sm" style="font-size: 0.78rem; min-width: 170px;">
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="terapkanBorder('all')"><i
                                                        class="bi bi-border-all me-2"></i>Semua Garis (All
                                                    Borders)</a></li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="terapkanBorder('outer')"><i
                                                        class="bi bi-border-outer me-2"></i>Kotak Luar Tebal</a>
                                            </li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="terapkanBorder('bottom')"><i
                                                        class="bi bi-border-bottom me-2"></i>Garis Bawah Sel</a>
                                            </li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="terapkanBorder('top-bottom')"><i
                                                        class="bi bi-border-style me-2"></i>Garis Atas & Bawah</a>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider my-1">
                                            </li>
                                            <li><a class="dropdown-item py-1 text-danger" href="javascript:void(0)"
                                                    onclick="terapkanBorder('none')"><i
                                                        class="bi bi-border-none me-2"></i>Tanpa Garis (No
                                                    Border)</a></li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- Group 4: Text Color & Background Fill Color --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="d-flex align-items-center position-relative"
                                        title="Warna Teks (Font Color)">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1 py-1 px-1.5"
                                            style="height: 28px;"
                                            onclick="document.getElementById('inputTextColor').click()">
                                            <i class="bi bi-type" style="font-size: 1rem;" id="iconTextColor"></i>
                                            <i class="bi bi-caret-down-fill" style="font-size: 0.55rem;"></i>
                                        </button>
                                        <input type="color" id="inputTextColor" value="#1F2937"
                                            class="position-absolute opacity-0" style="width:0; height:0;"
                                            onchange="terapkanTextColor(this.value)">
                                    </div>

                                    <div class="d-flex align-items-center position-relative"
                                        title="Warna Isian Sel / Background (Fill Color)">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1 py-1 px-1.5"
                                            style="height: 28px;"
                                            onclick="document.getElementById('inputFillColor').click()">
                                            <i class="bi bi-paint-bucket" style="font-size: 0.9rem;" id="iconFillColor"></i>
                                            <i class="bi bi-caret-down-fill" style="font-size: 0.55rem;"></i>
                                        </button>
                                        <input type="color" id="inputFillColor" value="#FFFFFF"
                                            class="position-absolute opacity-0" style="width:0; height:0;"
                                            onchange="terapkanFillColor(this.value)">
                                    </div>
                                </div>

                                {{-- Group 5: Alignment & Text Wrap & Case --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="terapkanAlignment('left')" title="Rata Kiri"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-text-left"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="terapkanAlignment('center')" title="Rata Tengah"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-text-center"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="terapkanAlignment('right')" title="Rata Kanan"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-text-right"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5"
                                            onclick="toggleTextWrap()" title="Bungkus / Lipat Teks (Wrap Text)"
                                            style="height: 28px; width: 28px;">
                                            <i class="bi bi-text-wrap"></i>
                                        </button>
                                    </div>

                                    {{-- Dropdown Huruf Besar / Kecil --}}
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-outline-secondary btn-sm py-1 px-1.5 d-flex align-items-center gap-1"
                                            type="button" data-bs-toggle="dropdown" title="Ubah Bentuk Huruf (Case)"
                                            style="height: 28px;">
                                            <span style="font-size:0.75rem; font-weight:700;">aA</span>
                                            <i class="bi bi-caret-down-fill" style="font-size: 0.55rem;"></i>
                                        </button>
                                        <ul class="dropdown-menu shadow-sm" style="font-size: 0.78rem; min-width: 160px;">
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="transformCase('upper')">HURUF BESAR (UPPER)</a></li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="transformCase('lower')">huruf kecil (lower)</a></li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="transformCase('capitalize')">Kapital Tiap Kata
                                                    (Title)</a></li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- Group 6: Merge & Center / Gabung Sel --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 fw-semibold d-flex align-items-center gap-1 text-dark"
                                            onclick="gabungSelHorizontal()"
                                            title="Gabung Sel dengan Kolom Kanan (Merge & Center)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            <i class="bi bi-union"></i> Gabung Sel
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-1.5 text-secondary"
                                            onclick="pisahkanSelAktif()" title="Pisahkan Sel (Unmerge)"
                                            style="height: 28px;">
                                            <i class="bi bi-layout-split"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Group 7: Number Formatting (Rp, %, Ribuan, Desimal) --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button"
                                            class="btn btn-light border py-1 px-2 fw-bold text-dark font-monospace"
                                            onclick="formatRupiahSelAktif()" title="Format Rupiah (Rp ...)"
                                            style="height: 28px; font-size: 0.72rem;">
                                            Rp
                                        </button>
                                        <button type="button"
                                            class="btn btn-light border py-1 px-2 fw-bold text-dark font-monospace"
                                            onclick="formatPersenSelAktif()" title="Format Persentase (%)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            %
                                        </button>
                                        <button type="button"
                                            class="btn btn-light border py-1 px-2 text-muted font-monospace"
                                            onclick="formatRibuanSelAktif()" title="Format Pemisah Ribuan (Titik)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            1.000
                                        </button>
                                        <button type="button"
                                            class="btn btn-light border py-1 px-1.5 font-monospace text-secondary"
                                            onclick="ubahDesimalSelAktif(1)" title="Tambah Desimal (.0 -> .00)"
                                            style="height: 28px; font-size: 0.70rem;">
                                            .00<sup>+</sup>
                                        </button>
                                        <button type="button"
                                            class="btn btn-light border py-1 px-1.5 font-monospace text-secondary"
                                            onclick="ubahDesimalSelAktif(-1)" title="Kurangi Desimal (.00 -> .0)"
                                            style="height: 28px; font-size: 0.70rem;">
                                            .0<sup>-</sup>
                                        </button>
                                        <button type="button" class="btn btn-light border py-1 px-2 text-danger"
                                            onclick="bersihkanFormatSelAktif()" title="Bersihkan Format Sel (Clear Format)"
                                            style="height: 28px;">
                                            <i class="bi bi-eraser"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Group 8: Format Bersyarat & Cari --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-outline-secondary btn-sm py-1 px-2 d-flex align-items-center gap-1"
                                            type="button" data-bs-toggle="dropdown"
                                            title="Format Bersyarat (Conditional Formatting)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            <i class="bi bi-palette"></i>
                                            <span>Format Bersyarat</span>
                                            <i class="bi bi-caret-down-fill" style="font-size: 0.55rem;"></i>
                                        </button>
                                        <ul class="dropdown-menu shadow-sm" style="font-size: 0.78rem; min-width: 210px;">
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="formatBersyarat('terisi_penuh')">Sorot Serapan &ge;
                                                    100% (Hijau)</a></li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="formatBersyarat('defisit')">Sorot Defisit / Minus
                                                    (Merah)</a></li>
                                            <li><a class="dropdown-item py-1" href="javascript:void(0)"
                                                    onclick="formatBersyarat('kosong')">Sorot Sel Kosong
                                                    (Kuning)</a></li>
                                            <li>
                                                <hr class="dropdown-divider my-1">
                                            </li>
                                            <li><a class="dropdown-item py-1 text-danger" href="javascript:void(0)"
                                                    onclick="bersihkanFormatBersyarat()">Hapus Format Bersyarat</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="btn-group btn-group-sm">
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                            onclick="bukaCariGanti(false)" title="Cari Sel (Ctrl+F)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                            onclick="bukaCariGanti(true)" title="Ganti Teks Sel (Ctrl+H)"
                                            style="height: 28px; font-size: 0.75rem;">
                                            <i class="bi bi-arrow-left-right"></i> Ganti
                                        </button>
                                    </div>
                                </div>

                                {{-- Group 9: Zoom View --}}
                                <div class="d-flex align-items-center gap-1 ms-auto">
                                    <span class="text-muted small d-none d-xl-inline"
                                        style="font-size: 0.72rem;">Zoom:</span>
                                    <select class="form-select form-select-sm py-0 px-2 text-center"
                                        onchange="ubahZoomGrid(this.value)"
                                        style="width: 80px; height: 28px; font-size: 0.74rem;">
                                        <option value="0.75">75%</option>
                                        <option value="0.85">85%</option>
                                        <option value="0.92">90%</option>
                                        <option value="1" selected>100%</option>
                                        <option value="1.1">110%</option>
                                        <option value="1.25">125%</option>
                                        <option value="1.5">150%</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 2: Baris, Kolom & Tata Letak --}}
                        <div class="tab-pane fade" id="tab-edit" role="tabpanel">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                {{-- Kelola Baris --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <span class="text-muted small fw-semibold me-1" style="font-size:0.72rem;">BARIS:</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 fw-semibold d-flex align-items-center gap-1"
                                            onclick="tambahBarisSpreadsheet(1)" style="font-size: 0.76rem;">
                                            <i class="bi bi-plus-lg text-success"></i> +1 Baris
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-secondary py-1 px-2 fw-semibold d-flex align-items-center gap-1"
                                            onclick="tambahBarisSpreadsheet(5)" style="font-size: 0.76rem;">
                                            <i class="bi bi-plus-square text-primary"></i> +5 Baris
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 text-dark"
                                            onclick="sisipkanBarisPosisi('above')" title="Sisipkan Baris di Atas Sel Aktif"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-box-arrow-in-up me-1 text-primary"></i> Sisip Atas
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 text-dark"
                                            onclick="sisipkanBarisPosisi('below')" title="Sisipkan Baris di Bawah Sel Aktif"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-box-arrow-in-down me-1 text-primary"></i> Sisip Bawah
                                        </button>
                                        <button type="button" class="btn btn-outline-danger py-1 px-2"
                                            onclick="hapusBarisAktif()" title="Hapus Baris Terpilih"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-trash3-fill"></i> Hapus Baris
                                        </button>
                                    </div>
                                </div>

                                {{-- Kelola Kolom & Nomor Urut --}}
                                <div class="d-flex align-items-center gap-1 border-end pe-2">
                                    <span class="text-muted small fw-semibold me-1" style="font-size:0.72rem;">KOLOM:</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button"
                                            class="btn btn-outline-primary py-1 px-2 fw-semibold d-flex align-items-center gap-1"
                                            onclick="tambahKolomSpreadsheet()" style="font-size: 0.76rem;">
                                            <i class="bi bi-layout-three-columns"></i> +1 Kolom Baru
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 text-dark"
                                            onclick="sisipkanKolomPosisi('left')" title="Sisipkan Kolom di Kiri Sel Aktif"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-box-arrow-in-left me-1 text-primary"></i> Sisip Kiri
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary py-1 px-2 text-dark"
                                            onclick="sisipkanKolomPosisi('right')" title="Sisipkan Kolom di Kanan Sel Aktif"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-box-arrow-in-right me-1 text-primary"></i> Sisip Kanan
                                        </button>
                                        <button type="button" class="btn btn-outline-danger py-1 px-2"
                                            onclick="hapusKolomAktif()" title="Hapus Kolom Terpilih"
                                            style="font-size: 0.76rem;">
                                            <i class="bi bi-x-circle-fill"></i> Hapus Kolom
                                        </button>
                                    </div>

                                    <button type="button"
                                        class="btn btn-light border btn-sm py-1 px-2.5 text-dark fw-semibold d-flex align-items-center gap-1 shadow-sm ms-1"
                                        onclick="isiNomorUrutOtomatis()" style="font-size: 0.75rem;"
                                        title="Isi otomatis kolom No dengan 1, 2, 3... hingga baris terakhir">
                                        <i class="bi bi-123 text-success"></i> Nomor Urut 1..N
                                    </button>
                                </div>

                                {{-- Freeze Panes (Bekukan Header) & Tampilan Grid --}}
                                <div class="d-flex align-items-center gap-1 ms-auto">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm py-1 px-2.5 d-flex align-items-center gap-1"
                                        id="btnFreezePanes" onclick="toggleFreezePanes()" style="font-size: 0.75rem;"
                                        title="Kunci Baris Header & Kolom A agar tetap terlihat saat lembar kerja digulir">
                                        <i class="bi bi-pin-angle-fill text-primary"></i> <span
                                            id="labelFreezePanes">Bekukan Header</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-light border py-1 px-2.5 text-secondary d-flex align-items-center gap-1"
                                        onclick="toggleExcelFullscreen()" style="font-size: 0.76rem;">
                                        <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 3: ∑ Rumus & Kalkulasi --}}
                        <div class="tab-pane fade" id="tab-rumus" role="tabpanel">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="text-muted small fw-semibold me-1" style="font-size:0.72rem;">KALKULASI
                                    OTOMATIS:</span>
                                <div class="btn-group btn-group-sm">
                                    <button type="button"
                                        class="btn btn-outline-success py-1 px-2.5 fw-bold d-flex align-items-center gap-1"
                                        onclick="hitungAutoSum('SUM')" style="font-size: 0.76rem;"
                                        title="Jumlahkan seluruh angka pada kolom aktif">
                                        <span class="font-monospace">∑</span> AutoSum
                                    </button>
                                    <button type="button"
                                        class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                        onclick="hitungAutoSum('AVERAGE')" style="font-size: 0.76rem;"
                                        title="Hitung rata-rata kolom aktif">
                                        <span>AVERAGE</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                        onclick="hitungAutoSum('COUNT')" style="font-size: 0.76rem;"
                                        title="Hitung jumlah data terisi">
                                        <span>COUNT</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                        onclick="hitungAutoSum('MAX')" style="font-size: 0.76rem;"
                                        title="Nilai tertinggi pada kolom">
                                        <span>MAX</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-outline-secondary py-1 px-2 d-flex align-items-center gap-1"
                                        onclick="hitungAutoSum('MIN')" style="font-size: 0.76rem;"
                                        title="Nilai terendah pada kolom">
                                        <span>MIN</span>
                                    </button>
                                </div>

                                <div class="vr d-none d-sm-block my-1" style="height: 28px;"></div>

                                <div class="btn-group btn-group-sm">
                                    <button type="button"
                                        class="btn btn-light border py-1 px-2.5 text-primary fw-semibold d-flex align-items-center gap-1"
                                        onclick="hitungUlangSisaPaguDPA()" style="font-size: 0.76rem;"
                                        title="Hitung Ulang: Sisa Pagu = Pagu DPA - Total Realisasi">
                                        <i class="bi bi-arrow-repeat text-success"></i> Hitung Sisa Pagu (Pagu -
                                        Realisasi)
                                    </button>
                                    <button type="button"
                                        class="btn btn-light border py-1 px-2.5 text-info fw-semibold d-flex align-items-center gap-1"
                                        onclick="hitungUlangPersenDPA()" style="font-size: 0.76rem;"
                                        title="Hitung Ulang: Persen Serapan = (Total / Pagu) * 100%">
                                        <i class="bi bi-percent text-info"></i> Hitung Persen Serapan
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 4: Berkas & Data --}}
                        <div class="tab-pane fade" id="tab-berkas" role="tabpanel">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <button type="button"
                                    class="btn btn-success btn-sm fw-semibold shadow-sm d-flex align-items-center gap-1.5 py-1 px-2.5"
                                    onclick="unduhTemplateKosongXlsx()"
                                    style="background-color: #107C41; border-color: #0E6A37; font-size: 0.78rem;">
                                    <i class="bi bi-file-earmark-arrow-down"></i>
                                    <span>Unduh Template (.xlsx)</span>
                                </button>

                                <div class="vr d-none d-sm-block my-1" style="height: 28px;"></div>

                                <label
                                    class="btn btn-outline-primary btn-sm shadow-sm py-1 px-2.5 d-flex align-items-center gap-1.5 mb-0 fw-semibold cursor-pointer"
                                    style="font-size: 0.78rem;">
                                    <i class="bi bi-folder2-open"></i>
                                    <span>Buka File Excel (.xlsx/.csv)</span>
                                    <input type="file" id="fileSpreadsheetInput" accept=".xlsx, .xls, .csv, .txt"
                                        class="d-none" onchange="bacaBerkasSpreadsheet(event)">
                                </label>

                                <button type="button"
                                    class="btn btn-outline-success btn-sm py-1 px-2.5 d-flex align-items-center gap-1 fw-semibold"
                                    onclick="exportGridKeXlsx()" style="font-size: 0.78rem;">
                                    <i class="bi bi-download"></i>
                                    <span>Export (.xlsx)</span>
                                </button>

                                <button type="button"
                                    class="btn btn-outline-secondary btn-sm py-1 px-2.5 d-flex align-items-center gap-1 fw-semibold text-dark shadow-sm"
                                    onclick="cetakLembarKerjaExcel()" style="font-size: 0.78rem;"
                                    title="Cetak lembar kerja rapi dengan tabel bergaris / simpan sebagai PDF">
                                    <i class="bi bi-printer"></i>
                                    <span>Cetak / PDF</span>
                                </button>

                                <button type="button"
                                    class="btn btn-light border py-1 px-2.5 text-dark d-flex align-items-center gap-1 shadow-sm"
                                    onclick="tempelDariClipboard()" style="font-size: 0.76rem;"
                                    title="Tempel baris data dari Excel (Ctrl+V)">
                                    <i class="bi bi-clipboard-check"></i>
                                    <span>Tempel Clipboard</span>
                                </button>

                                {{-- Urutkan Data Sort --}}
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary py-1 px-2"
                                        onclick="sortGridByActiveColumn('asc')"
                                        title="Urutkan A ke Z / Terkecil ke Terbesar">
                                        <i class="bi bi-sort-alpha-down"></i> A-Z
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary py-1 px-2"
                                        onclick="sortGridByActiveColumn('desc')"
                                        title="Urutkan Z ke A / Terbesar ke Terkecil">
                                        <i class="bi bi-sort-alpha-up-alt"></i> Z-A
                                    </button>
                                </div>

                                {{-- Filter / Search Input --}}
                                <div class="input-group input-group-sm" style="width: 170px;">
                                    <span class="input-group-text bg-light text-muted py-0"><i
                                            class="bi bi-search"></i></span>
                                    <input type="text" id="filterGridInput" class="form-control py-1"
                                        placeholder="Filter teks..." oninput="filterGridData(this.value)"
                                        style="font-size: 0.76rem;">
                                </div>

                                <div class="vr d-none d-sm-block my-1" style="height: 28px;"></div>

                                {{-- Muat Transaksi SPJ yang Sudah Ada untuk Diedit --}}
                                <button type="button"
                                    class="btn btn-warning btn-sm py-1 px-2.5 d-flex align-items-center gap-1 fw-semibold shadow-sm"
                                    onclick="muatTransaksiSPJUntukEdit()" style="font-size: 0.78rem;"
                                    title="Muat seluruh transaksi SPJ yang sudah tersimpan ke grid untuk diedit">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit SPJ Tersimpan</span>
                                </button>

                                <button type="button"
                                    class="btn btn-outline-danger btn-sm py-1 px-2 d-flex align-items-center gap-1 ms-auto"
                                    onclick="bersihkanTabelSpreadsheet()" style="font-size: 0.75rem;"
                                    title="Kosongkan semua baris tabel">
                                    <i class="bi bi-trash3"></i>
                                    <span>Kosongkan Grid</span>
                                </button>
                            </div>
                        </div>

                        {{-- TAB 5: Master DPA 2026 --}}
                        <div class="tab-pane fade" id="tab-dpa" role="tabpanel">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <button type="button"
                                    class="btn btn-success btn-sm py-1 px-3 fw-semibold d-flex align-items-center gap-1.5 shadow-sm"
                                    onclick="muatDpaMultiKolomOtomatis()"
                                    style="background-color: #107C41; border-color: #0E6A37; font-size: 0.76rem;"
                                    title="Muat format 19 kolom DPA resmi">
                                    <i class="bi bi-layout-text-window"></i>
                                    <span>Muat Format Multi-Kolom DPA {{ $tahunAktif?->tahun ?? date('Y') }} (19
                                        Kolom)</span>
                                </button>
                            </div>
                        </div>

                        {{-- TAB 6: Riwayat Berkas Excel Tersimpan --}}
                        <div class="tab-pane fade" id="tab-riwayat" role="tabpanel">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="small text-muted" style="font-size:0.76rem;">
                                    <i class="bi bi-info-circle-fill me-1 text-primary"></i>
                                    Seluruh file Excel yang pernah diunggah dan disimpan ke database tersimpan di
                                    sini. Klik <strong>"Buka & Edit"</strong> untuk memuat kembali file tersebut ke
                                    lembar kerja Studio.
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                    onclick="muatDaftarBerkasRiwayat()" style="font-size:0.75rem;">
                                    <i class="bi bi-arrow-repeat me-1"></i> Segarkan Daftar
                                </button>
                            </div>
                            <div class="table-responsive rounded-2 border bg-white"
                                style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.75rem;">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th style="width: 250px;">Nama Berkas</th>
                                            <th>Format</th>
                                            <th>Ukuran</th>
                                            <th class="text-center">Baris / SPJ</th>
                                            <th class="text-end">Total Nominal</th>
                                            <th>Terakhir Disimpan</th>
                                            <th class="text-center" style="width: 170px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyRiwayatBerkasExcel">
                                        @forelse($daftarExcelStudio ?? [] as $doc)
                                            <tr class="cursor-pointer hover-bg-light"
                                                onclick="if(!event.target.closest('button')) bukaBerkasExcelTersimpan({{ $doc->id }})"
                                                title="Klik untuk membuka file {{ $doc->nama_file }} di Excel Studio">
                                                <td class="fw-bold text-dark text-nowrap">
                                                    <i class="bi bi-file-earmark-excel-fill text-success me-1"></i>
                                                    {{ $doc->nama_file }}
                                                </td>
                                                <td><span class="badge bg-light text-dark border">{{ $doc->tipe_format }}</span>
                                                </td>
                                                <td class="text-muted font-monospace">
                                                    {{ $doc->ukuran_bytes > 1048576 ? round($doc->ukuran_bytes / 1048576, 1) . ' MB' : round($doc->ukuran_bytes / 1024, 1) . ' KB' }}
                                                </td>
                                                <td class="text-center font-monospace text-primary fw-semibold">
                                                    {{ $doc->jumlah_transaksi }} SPJ
                                                </td>
                                                <td class="text-end font-monospace text-success fw-bold">Rp
                                                    {{ number_format($doc->total_nominal ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="text-muted text-nowrap">
                                                    {{ $doc->updated_at ? $doc->updated_at->format('d/m/Y H:i') : '-' }}
                                                </td>
                                                <td class="text-center text-nowrap" onclick="event.stopPropagation()">
                                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 fw-semibold"
                                                        onclick="bukaBerkasExcelTersimpan({{ $doc->id }})"
                                                        title="Buka dan lanjutkan edit di Excel Studio"
                                                        style="font-size:0.72rem;">
                                                        <i class="bi bi-pencil-square me-1"></i> Buka & Edit
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1.5 ms-1"
                                                        onclick="hapusBerkasExcelTersimpan({{ $doc->id }}, '{{ addslashes($doc->nama_file) }}')"
                                                        title="Hapus Berkas" style="font-size:0.72rem;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-3 text-muted">Belum ada dokumen
                                                    Excel yang tersimpan di sistem. Unggah file baru melalui tab "Berkas
                                                    & Data" atau simpan lembar kerja aktif.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Excel Formula Bar (fx) & Cell Inspector --}}
                <div class="excel-formula-bar bg-light border-bottom px-3 py-1 d-flex align-items-center gap-2"
                    style="background-color: #F8F9FA; font-family: 'Segoe UI', sans-serif;">
                    {{-- Cell Coordinate Indicator (A1, B3, F5) --}}
                    <div class="bg-white border rounded px-2 py-0 text-center font-monospace fw-bold text-muted d-flex align-items-center justify-content-center shadow-xs"
                        id="boxCellCoordinate"
                        style="min-width: 65px; height: 26px; font-size: 0.75rem; border-color: #D1D5DB !important;">
                        A1
                    </div>

                    {{-- fx Function Icon --}}
                    <div class="d-flex align-items-center justify-content-center text-muted fw-bold fst-italic px-1"
                        style="font-size: 0.85rem; font-family: 'Georgia', serif; width: 22px;">
                        fx
                    </div>

                    {{-- Formula Input Line --}}
                    <div class="flex-grow-1">
                        <input type="text" id="inputFormulaPreview"
                            class="form-control form-control-sm bg-white border font-monospace text-dark py-0"
                            placeholder="Klik pada salah satu sel grid di bawah untuk mengedit / masukkan rumus =SUM(D2:D10)..."
                            oninput="syncFormulaLineToActiveCell(this.value)"
                            style="height: 26px; font-size: 0.78rem; border-color: #D1D5DB !important;">
                    </div>
                </div>

                {{-- Sleek Floating Find & Replace Quick Bar (Ctrl+F / Ctrl+H) --}}
                <div id="excelFindReplacePanel"
                    class="bg-white border-bottom shadow-sm px-3 py-1.5 d-none align-items-center flex-wrap gap-2 animate__animated animate__fadeInDown"
                    style="background-color: #F0FDF4 !important; border-bottom: 2px solid #86EFAC !important; font-size: 0.78rem;">
                    <div class="d-flex align-items-center gap-1.5">
                        <i class="bi bi-search text-success fw-bold"></i>
                        <strong class="text-dark me-1" id="findReplaceModeLabel">Cari:</strong>
                        <input type="text" id="findQueryInput" class="form-control form-control-sm font-monospace"
                            placeholder="Ketik kata / angka dicari..."
                            style="width: 190px; height: 26px; font-size: 0.76rem;" oninput="jalankanPencarianOtomatis()"
                            onkeydown="if(event.key==='Enter') cariBerikutnya(); if(event.key==='Escape') tutupCariGanti();">
                        <span class="badge bg-white text-secondary border font-monospace" id="findMatchCounter">0 /
                            0</span>
                    </div>

                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary py-0 px-2" onclick="cariSebelumnya()"
                            title="Temukan Sebelumnya (Shift+F3)" style="height: 26px;">
                            <i class="bi bi-chevron-up"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary py-0 px-2" onclick="cariBerikutnya()"
                            title="Temukan Berikutnya (F3 / Enter)" style="height: 26px;">
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>

                    {{-- Replace Inputs (if in replace mode) --}}
                    <div class="d-flex align-items-center gap-1 border-start ps-2" id="replaceInputGroup">
                        <span class="text-muted small">Ganti:</span>
                        <input type="text" id="replaceQueryInput" class="form-control form-control-sm font-monospace"
                            placeholder="Teks pengganti..." style="width: 160px; height: 26px; font-size: 0.76rem;"
                            onkeydown="if(event.key==='Enter') gantiSelAktif();">
                        <button type="button" class="btn btn-light border btn-sm py-0 px-2 fw-semibold text-dark"
                            onclick="gantiSelAktif()" style="height: 26px; font-size: 0.75rem;">
                            Ganti
                        </button>
                        <button type="button" class="btn btn-warning btn-sm py-0 px-2 fw-bold text-dark"
                            onclick="gantiSemuaSel()" style="height: 26px; font-size: 0.75rem;">
                            Ganti Semua
                        </button>
                    </div>

                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <button type="button" class="btn-close btn-sm" onclick="tutupCariGanti()"
                            title="Tutup Pencarian"></button>
                    </div>
                </div>

                {{-- Excel Spreadsheet Grid Workspace with Drag & Drop Zone --}}
                <div class="modal-body p-0 bg-white position-relative" id="dropzoneSpreadsheet"
                    style="max-height: calc(88vh - 210px); min-height: 480px; overflow: auto;">

                    {{-- Drag & Drop Overlay Helper --}}
                    <div id="dragDropOverlay"
                        class="position-absolute top-0 start-0 w-100 h-100 bg-success-subtle bg-opacity-90 d-none flex-column align-items-center justify-content-center"
                        style="z-index: 99; backdrop-filter: blur(2px);">
                        <div
                            class="p-4 bg-white rounded-4 shadow-lg text-center border border-success border-2 animate__animated animate__zoomIn">
                            <i class="bi bi-cloud-arrow-up-fill text-success" style="font-size: 3.5rem;"></i>
                            <h5 class="fw-bold text-dark mt-2 mb-1">Lepaskan File Excel di Sini!</h5>
                            <p class="text-muted small mb-0">Sistem akan membaca seluruh kolom dan baris lembar
                                kerja secara otomatis.</p>
                        </div>
                    </div>

                    <div class="table-responsive m-0" style="min-width: 100%;">
                        <table class="table table-bordered table-sm align-middle mb-0 excel-grid-table"
                            id="tabelSpreadsheetEditor">
                            {{-- Excel Column Letters & Titles dynamically generated --}}
                            <thead class="sticky-top" style="z-index: 10;" id="theadSpreadsheet">
                                {{-- Generated via JavaScript --}}
                            </thead>
                            <tbody id="tbodySpreadsheet" class="excel-grid-body">
                                {{-- Rows dynamically rendered via JavaScript --}}
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Context Menu (Right Click) --}}
                <div id="excelContextMenu" class="position-fixed bg-white border rounded-3 shadow-lg d-none"
                    style="z-index: 9999; min-width: 180px; font-size: 0.78rem; overflow: hidden;">
                    <div class="px-3 py-1 bg-light border-bottom"
                        style="font-size: 0.7rem; font-weight: 700; color: #6B7280; letter-spacing: 0.5px;">MENU SEL
                    </div>
                    <button class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2"
                        onclick="ctxSalin()" style="font-size: 0.78rem;"><i class="bi bi-copy text-primary"></i>
                        Salin Sel (Ctrl+C)</button>
                    <button class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2"
                        onclick="ctxPotong()" style="font-size: 0.78rem;"><i class="bi bi-scissors text-warning"></i> Potong
                        Sel (Ctrl+X)</button>
                    <div class="border-top my-0"></div>
                    <button class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2"
                        onclick="sisipkanBarisPosisi('above')" style="font-size: 0.78rem;"><i
                            class="bi bi-box-arrow-in-up text-success"></i> Sisipkan Baris di Atas</button>
                    <button class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2"
                        onclick="sisipkanBarisPosisi('below')" style="font-size: 0.78rem;"><i
                            class="bi bi-box-arrow-in-down text-info"></i> Sisipkan Baris di Bawah</button>
                    <button class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2"
                        onclick="ctxDuplikasiRow()" style="font-size: 0.78rem;"><i class="bi bi-files text-secondary"></i>
                        Duplikasi Baris</button>
                    <div class="border-top my-0"></div>
                    <button
                        class="btn btn-sm w-100 text-start px-3 py-1 rounded-0 d-flex align-items-center gap-2 text-danger"
                        onclick="hapusBarisAktif()" style="font-size: 0.78rem;"><i class="bi bi-trash3-fill"></i>
                        Hapus Baris Ini</button>
                </div>

                {{-- Pagu Alert Banner (shown when saving) --}}
                <div id="paguAlertBanner" class="d-none mx-3 mt-2 mb-0 rounded-3 border"
                    style="background: #FFFBEB; border-color: #FCD34D !important; font-size: 0.78rem;">
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                            <strong class="text-dark">Peringatan Pagu Anggaran</strong>
                        </div>
                        <button type="button" class="btn-close btn-sm"
                            onclick="document.getElementById('paguAlertBanner').classList.add('d-none')"></button>
                    </div>
                    <div class="px-3 pb-2" id="paguAlertContent"></div>
                </div>

                {{-- Excel Bottom Sheet Tab Bar & Status Footer --}}
                <div class="modal-footer py-2 px-3 bg-light border-top d-flex align-items-center justify-content-between flex-wrap gap-2"
                    style="background-color: #F8F9FA; border-top: 1px solid #E5E7EB;">
                    {{-- Sheet Tabs (Left) --}}
                    <div class="d-flex align-items-center gap-1">
                        <div id="excelSheetTabsContainer" class="d-flex align-items-center gap-1">
                            <div class="excel-sheet-tab active-tab d-flex align-items-center bg-white border border-bottom-0 rounded-top px-3 py-1 shadow-xs cursor-pointer"
                                id="badgeActiveSheetName"
                                style="border-top: 3px solid #107C41 !important; margin-bottom: -9px; position: relative; z-index: 2;">
                                <i class="bi bi-file-earmark-spreadsheet-fill text-success me-1.5"
                                    style="font-size: 0.85rem;"></i>
                                <span class="fw-bold text-dark small" style="font-size: 0.78rem;"
                                    id="labelSheetTabName">Sheet1 - Realisasi DPA</span>
                            </div>
                        </div>
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm py-0 px-2 d-flex align-items-center gap-1 ms-2 text-muted"
                            onclick="tambahSheetBaru()" title="Tambah Lembar Kerja / Sheet Baru"
                            style="font-size: 0.72rem; border-radius: 4px; height: 26px;">
                            <i class="bi bi-plus-lg"></i> Sheet
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm py-0 px-2 d-flex align-items-center gap-1 text-muted"
                            onclick="tambahBarisSpreadsheet(1)" title="Tambah 1 Baris Baru"
                            style="font-size: 0.72rem; border-radius: 4px; height: 26px;">
                            <i class="bi bi-plus-lg"></i> Baris
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm py-0 px-2 d-flex align-items-center gap-1 text-muted"
                            onclick="tambahKolomSpreadsheet()" title="Tambah 1 Kolom Baru"
                            style="font-size: 0.72rem; border-radius: 4px; height: 26px;">
                            <i class="bi bi-plus-lg"></i> Kolom
                        </button>
                    </div>

                    {{-- Dynamic Excel Status Bar Stats (Center) --}}
                    <div class="d-flex align-items-center gap-3 bg-white border rounded-2 px-3 py-1 text-muted"
                        style="font-size: 0.73rem;">
                        <div>
                            <span class="text-uppercase fw-semibold text-secondary">Dimensi:</span>
                            <strong class="text-dark font-monospace" id="badgeTotalDimensi">0 Baris × 0
                                Kolom</strong>
                        </div>
                        <div class="vr" style="height: 14px;"></div>
                        <div>
                            <span class="text-uppercase fw-semibold text-secondary">Total Angka:</span>
                            <strong class="text-success font-monospace" id="badgeTotalNominal">Rp 0</strong>
                        </div>
                        <div class="vr" style="height: 14px;"></div>
                        <div id="statusBarSelection" class="d-none">
                            <span class="text-uppercase fw-semibold text-secondary">Pilihan:</span>
                            <strong class="text-primary font-monospace" id="badgeSelectionSum">Jumlah: 0</strong>
                            <span class="text-muted mx-1">|</span>
                            <strong class="text-info font-monospace" id="badgeSelectionCount">Count: 0</strong>
                        </div>
                        <div class="vr" style="height: 14px;"></div>
                        <div>
                            <span class="text-muted" id="statusBarMode" style="font-size: 0.7rem;">📊 Mode: Tampil
                                DPA</span>
                        </div>
                    </div>

                    {{-- Action Buttons (Right) --}}
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal"
                            style="font-size: 0.8rem;">
                            Tutup
                        </button>
                        <button type="button"
                            class="btn btn-outline-success btn-sm px-3 fw-semibold shadow-sm d-flex align-items-center gap-1"
                            onclick="exportGridKeXlsx()">
                            <i class="bi bi-download"></i> Export .XLSX
                        </button>
                        <button type="button"
                            class="btn btn-success btn-sm px-4 fw-bold shadow-sm d-flex align-items-center gap-1.5"
                            id="btnSimpanMassal" onclick="simpanMassalSpreadsheet()"
                            style="background-color: #107C41; border-color: #0E6A37; font-size: 0.82rem;">
                            <i class="bi bi-cloud-arrow-up-fill fs-6"></i>
                            <span>Simpan Perubahan ke Sistem</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* ===================================================
               EXCEL STUDIO STYLING (Desktop Office 365 Look & Feel)
               =================================================== */
        .excel-title-bar {
            letter-spacing: 0.2px;
        }

        .hover-opacity-100:hover {
            opacity: 1 !important;
        }

        .hover-bg-darker:hover {
            background-color: rgba(0, 0, 0, 0.15) !important;
        }

        .excel-ribbon-container {
            background: #FFFFFF;
        }

        .excel-ribbon-container .nav-tabs .nav-link {
            border-radius: 0;
            transition: all 0.15s ease;
        }

        .excel-ribbon-container .nav-tabs .nav-link.active {
            background-color: #FFFFFF !important;
            border-color: #107C41 !important;
            color: #107C41 !important;
        }

        .excel-grid-table {
            border-collapse: separate !important;
            border-spacing: 0;
            font-family: 'Segoe UI', 'Calibri', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            font-size: 0.82rem;
            table-layout: fixed;
            width: max-content;
            background-color: #FFFFFF;
        }

        .excel-grid-table th {
            font-weight: 600;
            padding: 4px 6px;
            border: 1px solid #CBD5E1;
            user-select: none;
            position: relative;
            font-size: 0.76rem;
        }

        .excel-grid-table td {
            padding: 0 !important;
            border: 1px solid #E2E8F0;
            background-color: #FFFFFF;
            transition: background-color 0.1s ease;
            vertical-align: middle;
            height: 25px;
            box-sizing: border-box;
        }

        .excel-cell-data-border {
            border: 1px solid #94A3B8 !important;
        }

        .excel-header-row td {
            background-color: #F1F5F9 !important;
            font-weight: 700 !important;
            color: #0F172A !important;
            text-align: center !important;
            border: 1px solid #64748B !important;
        }

        .excel-merged-title {
            background-color: #FFFFFF !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
            color: #0F172A !important;
            text-align: center !important;
            letter-spacing: 0.2px;
            border: 1px solid #CBD5E1 !important;
        }

        .excel-col-letter {
            font-family: 'Segoe UI', sans-serif;
            font-weight: 700 !important;
            color: #374151;
            text-align: center;
            background: #F3F4F6 !important;
        }

        .excel-col-resizer {
            position: absolute;
            top: 0;
            right: 0;
            width: 5px;
            cursor: col-resize;
            user-select: none;
            height: 100%;
            z-index: 15;
        }

        .excel-col-resizer:hover,
        .excel-col-resizer.resizing {
            background-color: #107C41;
        }

        .excel-row-header {
            background-color: #F3F4F6 !important;
            font-weight: 600;
            color: #64748B;
            text-align: center;
            user-select: none;
            font-size: 0.72rem;
            width: 44px;
            min-width: 44px;
            max-width: 44px;
            border-right: 1.5px solid #CBD5E1 !important;
        }

        .excel-cell-input {
            width: 100%;
            height: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            padding: 3px 6px;
            font-size: 0.82rem;
            border-radius: 0;
            color: #1E293B;
            line-height: 1.35;
            box-sizing: border-box;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .excel-cell-input:focus {
            background-color: #FFFFFF !important;
            box-shadow: inset 0 0 0 2px #107C41, 0 0 4px rgba(16, 124, 65, 0.4) !important;
            z-index: 10;
            position: relative;
        }

        .excel-row-item:hover td:not(.excel-row-header) {
            background-color: #F8FAFC;
        }

        .excel-sheet-tab {
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .excel-sheet-tab:hover {
            background-color: #F1F5F9 !important;
        }

        .excel-sheet-tab.active-tab {
            background-color: #FFFFFF !important;
            border-top: 3px solid #107C41 !important;
            color: #107C41 !important;
        }

        /* Search Matching Highlights */
        .excel-search-matched input {
            background-color: #FEF08A !important;
            color: #854D0E !important;
            font-weight: 700 !important;
        }

        .excel-search-active-matched input {
            background-color: #FDE047 !important;
            color: #713F12 !important;
            box-shadow: inset 0 0 0 2px #EAB308, 0 0 8px rgba(234, 179, 8, 0.7) !important;
            font-weight: 700 !important;
        }

        /* Frozen Panes */
        .excel-frozen-header {
            position: sticky !important;
            top: 25px !important;
            z-index: 9 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        }

        .excel-frozen-column {
            position: sticky !important;
            left: 44px !important;
            z-index: 6 !important;
            background-color: #F8FAFC !important;
            border-right: 2px solid #94A3B8 !important;
        }

        /* Conditional Formatting Tints */
        .cond-serapan-full {
            background-color: #DCFCE7 !important;
            color: #166534 !important;
        }

        .cond-defisit {
            background-color: #FEE2E2 !important;
            color: #991B1B !important;
        }

        .cond-kosong {
            background-color: #FEF9C3 !important;
            color: #854D0E !important;
        }

        /* Selected Row Highlight */
        .excel-row-selected td:not(.excel-row-header) {
            background-color: #DBEAFE !important;
            outline: 1px solid #3B82F6 !important;
        }

        .excel-row-selected td.excel-row-header {
            background-color: #3B82F6 !important;
            color: white !important;
            font-weight: 700 !important;
        }

        /* Mode Edit SPJ */
        .excel-spj-mode .excel-row-item:not(.excel-header-row) td:not(.excel-row-header):first-of-type input {
            background-color: #F0FDF4 !important;
            border-left: 3px solid #22C55E !important;
        }

        /* SPJ Duplicate Warning */
        .excel-spj-duplicate input {
            background-color: #FEF2F2 !important;
            color: #DC2626 !important;
            border-left: 3px solid #EF4444 !important;
        }
    </style>

    @push('skrip-tambahan')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        {{-- SheetJS Library untuk baca & tulis berkas XLSX asli --}}
        <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
        <script>
            // ==========================================
            // KONTROL FILTER & PENCARIAN SPJ
            // ==========================================
            function toggleFilterSPJ() {
                const el = document.getElementById('collapseFilter');
                const chevron = document.getElementById('iconFilterChevron');
                if (!el) return;
                el.classList.toggle('hidden');
                if (chevron) {
                    chevron.classList.toggle('rotate-180');
                }
            }

            function pilihBulanSemua(semua) {
                document.querySelectorAll('.chk-bulan').forEach(cb => {
                    cb.checked = semua;
                });
                updateLabelDropdownBulan();
            }

            function pilihTriwulan(tw) {
                const twMap = {
                    1: [1, 2, 3],
                    2: [4, 5, 6],
                    3: [7, 8, 9],
                    4: [10, 11, 12]
                };
                const targetBln = twMap[tw] || [];
                document.querySelectorAll('.chk-bulan').forEach(cb => {
                    cb.checked = targetBln.includes(parseInt(cb.value));
                });
                updateLabelDropdownBulan();
            }

            function updateLabelDropdownBulan() {
                const checked = document.querySelectorAll('.chk-bulan:checked');
                const label = document.getElementById('labelDropdownBulan');
                if (!label) return;
                if (checked.length === 0 || checked.length === 12) {
                    label.textContent = 'Semua Bulan (12 Bulan)';
                } else {
                    label.textContent = checked.length + ' Bulan Terpilih';
                }
            }

            function tutupDropdownBulan() {
                updateLabelDropdownBulan();
                const btn = document.getElementById('dropdownCentangBulan');
                if (btn) {
                    try {
                        if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                            const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(btn);
                            bsDropdown.hide();
                        } else {
                            btn.click();
                        }
                    } catch (e) {
                        btn.click();
                    }
                }
            }

            // Master Data untuk Excel Studio
            const MASTER_SUB_REKENING = @json($masterSubRekening);
            const EXISTING_SPJ = @json($existingSpjNumbers);
            const DPA_MULTI_KOLOM_REKAP = @json($dpaMultiKolomRekap);
            const TRANSAKSI_AKTIF_LIST = @json($transaksiAktifList);

            // Dynamic Excel Grid State (Pure 2D Matrix matching Excel coordinates 1:1)
            let workbookSheets = {};
            let activeSheetName = 'Sheet1';
            let gridColsCount = 26;
            let gridRows = [];
            let gridColWidths = [];
            let gridMerges = [];
            let isExcelFullscreen = false;
            let activeFilterText = '';

            // Active File Document Metadata
            let currentUploadedFileName = 'Format_Multi_Kolom_DPA_{{ $tahunAktif?->tahun ?? date("Y") }}.xlsx';
            let currentUploadedFileSize = 0;
            let currentDocId = null;
            let isOriginalUploadedFile = false;

            // New Productivity Features State
            let isPanesFrozen = false;
            let cellFormulas = {}; // Stores raw formula expressions like '=SUM(D2:D10)' keyed by 'r_c'
            let currentFindMatches = []; // [{ r, c }]
            let currentMatchIdx = -1;
            let isReplaceMode = false;

            // Multi-Row Selection State
            let selectedRows = new Set(); // Set of rIdx
            let lastClickedRow = -1;
            let isSpjEditMode = false; // Mode khusus edit transaksi SPJ

            // SPJ Header Columns (for edit mode)
            const SPJ_HEADERS = ['No. SPJ', 'Tanggal', 'Kode Sub Kegiatan', 'Kode Rekening', 'Uraian / Keperluan', 'Jumlah (Rp)', 'Penerima / Vendor', 'Catatan'];

            // Undo & Redo History Management
            let undoStack = [];
            let redoStack = [];
            const MAX_HISTORY = 30;

            function saveHistoryState() {
                undoStack.push({
                    sheetName: activeSheetName,
                    cols: gridColsCount,
                    colWidths: [...gridColWidths],
                    merges: JSON.parse(JSON.stringify(gridMerges)),
                    rows: JSON.parse(JSON.stringify(gridRows)),
                    formulas: JSON.parse(JSON.stringify(cellFormulas))
                });
                if (undoStack.length > MAX_HISTORY) undoStack.shift();
                redoStack = []; // Reset redo bila ada aksi baru
            }

            function undoExcelGrid() {
                if (undoStack.length === 0) return;
                redoStack.push({
                    sheetName: activeSheetName,
                    cols: gridColsCount,
                    colWidths: [...gridColWidths],
                    merges: JSON.parse(JSON.stringify(gridMerges)),
                    rows: JSON.parse(JSON.stringify(gridRows)),
                    formulas: JSON.parse(JSON.stringify(cellFormulas))
                });
                const state = undoStack.pop();
                activeSheetName = state.sheetName;
                gridColsCount = state.cols;
                gridColWidths = state.colWidths || [];
                gridMerges = state.merges || [];
                gridRows = state.rows;
                cellFormulas = state.formulas || {};
                renderSheetTabs();
                renderDynamicTable();
            }

            function redoExcelGrid() {
                if (redoStack.length === 0) return;
                undoStack.push({
                    sheetName: activeSheetName,
                    cols: gridColsCount,
                    colWidths: [...gridColWidths],
                    merges: JSON.parse(JSON.stringify(gridMerges)),
                    rows: JSON.parse(JSON.stringify(gridRows)),
                    formulas: JSON.parse(JSON.stringify(cellFormulas))
                });
                const state = redoStack.pop();
                activeSheetName = state.sheetName;
                gridColsCount = state.cols;
                gridColWidths = state.colWidths || [];
                gridMerges = state.merges || [];
                gridRows = state.rows;
                cellFormulas = state.formulas || {};
                renderSheetTabs();
                renderDynamicTable();
            }

            // Format Painter & Clipboard State
            let formatPainterActive = false;
            let copiedFormatStyle = null;
            let clipboardCellData = null;

            document.addEventListener('DOMContentLoaded', function () {
                // Auto-scroll ke Daftar Transaksi jika ada filter atau pencarian aktif
                function scrollToDaftarSPJ() {
                    const mainEl = document.querySelector('main');
                    const target = document.getElementById('daftarTransaksiSPJ');
                    if (!target) return;
                    if (mainEl) {
                        const targetRect = target.getBoundingClientRect();
                        const mainRect = mainEl.getBoundingClientRect();
                        const topPos = targetRect.top - mainRect.top + mainEl.scrollTop;
                        mainEl.scrollTo({ top: Math.max(0, topPos - 12), behavior: 'smooth' });
                    } else {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }

                const urlParams = new URLSearchParams(window.location.search);
                const hasFilterActive = urlParams.has('q') || urlParams.has('sub_kegiatan_id') || urlParams.has('bulan') || urlParams.has('dokumen') || window.location.hash.includes('daftarTransaksiSPJ');
                if (hasFilterActive) {
                    setTimeout(scrollToDaftarSPJ, 100);
                    setTimeout(scrollToDaftarSPJ, 350);
                    setTimeout(scrollToDaftarSPJ, 700);
                }

                const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
                const dataNominal = {!! json_encode(array_values($trenBulanan)) !!};

                const options = {
                    series: [{
                        name: 'Realisasi Belanja SPJ (Rp)',
                        data: dataNominal
                    }],
                    chart: {
                        type: 'area',
                        height: 240,
                        toolbar: { show: false },
                        fontFamily: 'Plus Jakarta Sans, sans-serif',
                        events: {
                            mounted: function () {
                                if (hasFilterActive) {
                                    setTimeout(scrollToDaftarSPJ, 100);
                                }
                            }
                        }
                    },
                    colors: ['#3B7DDE'],
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2.5 },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.45,
                            opacityTo: 0.05,
                            stops: [0, 90, 100]
                        }
                    },
                    xaxis: {
                        categories: bulanLabels,
                        labels: { style: { fontSize: '11px', colors: '#6B6F85' } }
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                if (val >= 1000000000) return 'Rp ' + (val / 1000000000).toFixed(1) + ' M';
                                if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                                return 'Rp ' + val.toLocaleString('id-ID');
                            },
                            style: { fontSize: '11px', colors: '#6B6F85' }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return 'Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    },
                    grid: {
                        borderColor: '#EEEFF3',
                        strokeDashArray: 4
                    }
                };

                const chart = new ApexCharts(document.querySelector("#grafikTrenBulanan"), options);
                chart.render();

                // Setup Drag & Drop File Handling pada Dropzone
                const dropzone = document.getElementById('dropzoneSpreadsheet');
                const overlay = document.getElementById('dragDropOverlay');

                if (dropzone && overlay) {
                    ['dragenter', 'dragover'].forEach(eventName => {
                        dropzone.addEventListener(eventName, (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            overlay.classList.remove('d-none');
                            overlay.classList.add('d-flex');
                        }, false);
                    });

                    ['dragleave', 'drop'].forEach(eventName => {
                        dropzone.addEventListener(eventName, (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            overlay.classList.remove('d-flex');
                            overlay.classList.add('d-none');
                        }, false);
                    });

                    dropzone.addEventListener('drop', (e) => {
                        const dt = e.dataTransfer;
                        const files = dt.files;
                        if (files && files.length > 0) {
                            bacaBerkasSpreadsheetDirect(files[0]);
                        }
                    }, false);
                }

                // Inisialisasi awal saat modal dibuka: Pulihkan berkas aktif sebelumnya jika ada, atau muat DPA resmi
                const modalEl = document.getElementById('modalImporSPJ');
                if (modalEl) {
                    modalEl.addEventListener('show.bs.modal', function () {
                        if (gridRows.length === 0) {
                            const savedWb = localStorage.getItem('sipa_active_excel_studio');
                            if (savedWb) {
                                try {
                                    const parsed = JSON.parse(savedWb);
                                    if (parsed && parsed.sheets && Object.keys(parsed.sheets).length > 0) {
                                        workbookSheets = parsed.sheets;
                                        activeSheetName = parsed.activeSheet || Object.keys(parsed.sheets)[0];
                                        const sheetObj = workbookSheets[activeSheetName] || Object.values(workbookSheets)[0];
                                        gridRows = sheetObj.rows || [];
                                        gridColsCount = sheetObj.cols || 26;
                                        gridColWidths = sheetObj.widths || [];
                                        gridMerges = sheetObj.merges || [];
                                        currentUploadedFileName = parsed.fileName || 'Spreadsheet_Tersimpan.xlsx';
                                        currentUploadedFileSize = parsed.fileSize || 0;
                                        isOriginalUploadedFile = parsed.isOriginal || false;

                                        const labelName = document.getElementById('labelNamaBerkasExcel');
                                        if (labelName) labelName.textContent = currentUploadedFileName;
                                        const badgeStatus = document.getElementById('badgeStatusBerkas');
                                        if (badgeStatus) {
                                            badgeStatus.textContent = isOriginalUploadedFile ? 'FILE ASLI TERMUAT' : 'DRAF AKTIF';
                                            badgeStatus.className = 'badge bg-white text-primary font-monospace px-1.5 py-0.5';
                                        }
                                        const infoUkuran = document.getElementById('infoUkuranDanBarisBerkas');
                                        if (infoUkuran) {
                                            infoUkuran.textContent = `${gridRows.length} Baris • ${Object.keys(workbookSheets).length} Sheet`;
                                        }

                                        renderSheetTabs();
                                        renderDynamicTable();
                                        return;
                                    }
                                } catch (e) {
                                    console.warn('Gagal memuat local cache workbook:', e);
                                }
                            }
                            muatDpaMultiKolomOtomatis();
                        }
                    });
                }

                // Shortcut Keyboard Listener (Ctrl+B, Ctrl+I, Ctrl+U, Ctrl+Z, Ctrl+Y, Ctrl+S, Ctrl+F, Ctrl+H, Ctrl+P)
                window.addEventListener('keydown', function (e) {
                    const isExcelModalOpen = document.getElementById('modalImporSPJ')?.classList.contains('show');
                    if (!isExcelModalOpen) return;

                    if (e.ctrlKey || e.metaKey) {
                        if (e.key === 'b' || e.key === 'B') {
                            e.preventDefault();
                            toggleStyleActiveCell('bold');
                        } else if (e.key === 'i' || e.key === 'I') {
                            e.preventDefault();
                            toggleStyleActiveCell('italic');
                        } else if (e.key === 'u' || e.key === 'U') {
                            e.preventDefault();
                            toggleStyleActiveCell('underline');
                        } else if (e.key === 'z' || e.key === 'Z') {
                            e.preventDefault();
                            undoExcelGrid();
                        } else if (e.key === 'y' || e.key === 'Y') {
                            e.preventDefault();
                            redoExcelGrid();
                        } else if (e.key === 's' || e.key === 'S') {
                            e.preventDefault();
                            simpanMassalSpreadsheet();
                        } else if (e.key === 'f' || e.key === 'F') {
                            e.preventDefault();
                            bukaCariGanti(false);
                        } else if (e.key === 'h' || e.key === 'H') {
                            e.preventDefault();
                            bukaCariGanti(true);
                        } else if (e.key === 'p' || e.key === 'P') {
                            e.preventDefault();
                            cetakLembarKerjaExcel();
                        } else if (e.key === 'a' || e.key === 'A') {
                            // Ctrl+A: Select all rows
                            e.preventDefault();
                            selectAllRows();
                        } else if (e.key === 'd' || e.key === 'D') {
                            // Ctrl+D: Duplikasi baris aktif
                            e.preventDefault();
                            if (lastActiveCell.rIdx >= 0) duplikasiBarisSpreadsheet(lastActiveCell.rIdx);
                        }
                    } else if (e.key === 'Escape') {
                        tutupCariGanti();
                        tutupContextMenu();
                        selectedRows.clear();
                        document.querySelectorAll('.excel-row-selected').forEach(el => el.classList.remove('excel-row-selected'));
                    } else if (e.key === 'Delete') {
                        // Delete key: clear selected cells
                        if (selectedRows.size > 0) {
                            saveHistoryState();
                            selectedRows.forEach(rIdx => {
                                if (gridRows[rIdx]) {
                                    for (let c = 0; c < gridColsCount; c++) {
                                        gridRows[rIdx][c] = '';
                                    }
                                }
                            });
                            renderDynamicTable();
                        }
                    }
                });

                // Close context menu on outside click
                document.addEventListener('click', function (e) {
                    const cm = document.getElementById('excelContextMenu');
                    if (cm && !cm.contains(e.target)) {
                        tutupContextMenu();
                    }
                });
            });

            /**
             * Konversi Index Angka ke Huruf Kolom Excel (0 -> A, 1 -> B, 25 -> Z, 26 -> AA, dst.)
             */
            function getExcelColumnName(colIndex) {
                let colName = '';
                let num = colIndex + 1;
                while (num > 0) {
                    let modulo = (num - 1) % 26;
                    colName = String.fromCharCode(65 + modulo) + colName;
                    num = Math.floor((num - modulo) / 26);
                }
                return colName;
            }

            /**
             * Muat Rekapitulasi Multi-Kolom DPA Resmi 2026 (19 Kolom: No, Kode, Uraian, Pagu, Jan s/d Des, Total, Sisa, %)
             */
            function muatDpaMultiKolomOtomatis() {
                saveHistoryState();
                const dpaHeaders = [
                    'No', 'Kode Rekening', 'Uraian Hierarki Anggaran', 'Pagu DPA (Rp)',
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
                    'Total Realisasi (Rp)', 'Sisa Pagu (Rp)', 'Persen (%)'
                ];
                const totalCols = Math.max(dpaHeaders.length, 26);
                gridColsCount = totalCols;

                // Auto-calculate column widths
                gridColWidths = [
                    '55px',  // No
                    '160px', // Kode Rekening
                    '360px', // Uraian Hierarki
                    '150px', // Pagu DPA
                    '125px', '125px', '125px', '125px', '125px', '125px', // Jan-Jun
                    '125px', '125px', '125px', '125px', '125px', '125px', // Jul-Des
                    '150px', // Total Realisasi
                    '150px', // Sisa Pagu
                    '95px'   // Persen
                ];
                while (gridColWidths.length < totalCols) {
                    gridColWidths.push('85px');
                }

                const dpaData = (DPA_MULTI_KOLOM_REKAP && DPA_MULTI_KOLOM_REKAP.length > 0)
                    ? JSON.parse(JSON.stringify(DPA_MULTI_KOLOM_REKAP))
                    : [];

                // Buat minimal 50 baris
                gridRows = [
                    dpaHeaders,
                    ...dpaData
                ];

                while (gridRows.length < 50) {
                    gridRows.push(new Array(gridColsCount).fill(''));
                }

                gridMerges = [];
                activeSheetName = 'Sheet1 - Realisasi DPA 2026';
                workbookSheets = {
                    [activeSheetName]: {
                        rows: gridRows,
                        cols: gridColsCount,
                        widths: gridColWidths,
                        merges: gridMerges,
                        fileRows: dpaData.length + 1,
                        fileCols: dpaHeaders.length
                    }
                };

                renderSheetTabs();
                renderDynamicTable();
            }

            /**
             * Helper: Download file Excel dengan nama yang benar di semua browser
             */
            function downloadWorkbookAs(wb, fileName) {
                // Gunakan Blob + anchor tag agar nama file terjamin benar di semua browser
                const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
                const blob = new Blob([wbout], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = fileName;
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                setTimeout(() => {
                    URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                }, 300);
            }

            /**
             * Unduh Template Multi-Kolom Resmi Excel (.xlsx) dengan 19 Kolom Lengkap
             */
            function unduhTemplateKosongXlsx() {
                if (gridRows.length === 0) {
                    muatDpaMultiKolomOtomatis();
                }

                const ws = XLSX.utils.aoa_to_sheet(gridRows);
                const wb = XLSX.utils.book_new();

                // Set lebar kolom yang proporsional
                ws['!cols'] = [
                    { wch: 6 },  // No
                    { wch: 22 }, // Kode Rekening
                    { wch: 45 }, // Uraian Hierarki
                    { wch: 18 }, // Pagu DPA
                    { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, // Jan-Jun
                    { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, { wch: 14 }, // Jul-Des
                    { wch: 18 }, // Total
                    { wch: 18 }, // Sisa
                    { wch: 12 }  // %
                ];

                // Style header baris pertama
                const headerStyle = {
                    font: { bold: true, color: { rgb: 'FFFFFF' } },
                    fill: { fgColor: { rgb: '107C41' } },
                    alignment: { horizontal: 'center', vertical: 'center', wrapText: true }
                };

                // Freeze row 1 (header)
                ws['!freeze'] = { xSplit: 0, ySplit: 1 };

                XLSX.utils.book_append_sheet(wb, ws, 'Realisasi_DPA_2026');
                downloadWorkbookAs(wb, 'Format_Realisasi_Anggaran_DPA_2026.xlsx');
            }

            /**
             * Dropdown Target Sub Kegiatan & Rekening Belanja untuk Berkas Kustom (seperti Data Mitra PKL)
             */
            function updateRekeningDropdownBySub(subKode) {
                const selRek = document.getElementById('selectTargetRekening');
                if (!selRek) return;
                selRek.innerHTML = '<option value="">-- Pilih Rekening Belanja --</option>';
                if (!subKode || typeof MASTER_SUB_REKENING === 'undefined' || !Array.isArray(MASTER_SUB_REKENING)) return;

                const subObj = MASTER_SUB_REKENING.find(s => s.kode === subKode);
                if (subObj && subObj.rekening && Array.isArray(subObj.rekening)) {
                    subObj.rekening.forEach(rek => {
                        const opt = document.createElement('option');
                        opt.value = rek.kode;
                        opt.textContent = `${rek.kode} - ${rek.nama}`;
                        selRek.appendChild(opt);
                    });
                    if (subObj.rekening.length > 0) {
                        selRek.value = subObj.rekening[0].kode;
                    }
                }
            }

            function inisialisasiDefaultTargetDropdowns() {
                const selSub = document.getElementById('selectTargetSubKegiatan');
                if (selSub && typeof MASTER_SUB_REKENING !== 'undefined' && Array.isArray(MASTER_SUB_REKENING) && MASTER_SUB_REKENING.length > 0) {
                    if (!selSub.value) {
                        selSub.value = MASTER_SUB_REKENING[0].kode;
                    }
                    updateRekeningDropdownBySub(selSub.value);
                }
            }

            /**
             * Pembaca Berkas Excel Murni 1:1 Presisi Tinggi (Membaca 100% Seluruh Baris, Kolom, Format, Merge & Sheet Asli)
             */
            function bacaBerkasSpreadsheet(event) {
                const file = event.target.files[0];
                if (!file) return;
                bacaBerkasSpreadsheetDirect(file);
                event.target.value = '';
            }

            function bacaBerkasSpreadsheetDirect(file) {
                saveHistoryState();
                const fileExt = file.name.split('.').pop().toLowerCase();

                if (fileExt === 'xlsx' || fileExt === 'xls') {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        try {
                            const data = new Uint8Array(e.target.result);
                            // Baca dengan format teks sel asli (w: formatted string)
                            const workbook = XLSX.read(data, {
                                type: 'array',
                                cellDates: true,
                                cellNF: true,
                                cellText: true
                            });

                            if (!workbook.SheetNames || workbook.SheetNames.length === 0) {
                                alert('File Excel tidak memiliki lembar kerja (sheet)!');
                                return;
                            }

                            workbookSheets = {};

                            // Parse setiap sheet dalam file Excel
                            workbook.SheetNames.forEach((sheetName, sIdx) => {
                                const ws = workbook.Sheets[sheetName];
                                if (!ws) return;

                                const merges = ws['!merges'] || [];
                                const ref = ws['!ref'];
                                const range = ref ? XLSX.utils.decode_range(ref) : { s: { r: 0, c: 0 }, e: { r: 0, c: 0 } };
                                const fileRowsCount = range.e.r + 1;
                                const fileColsCount = Math.max(range.e.c + 1, 1);

                                // Buat grid standar Excel: minimal 26 kolom (A s/d Z) dan minimal 50 baris
                                const totalCols = Math.max(fileColsCount, 26);
                                const totalRows = Math.max(fileRowsCount, 50);

                                const rows = [];
                                const maxColChars = new Array(totalCols).fill(0);

                                // Helper untuk mendeteksi apakah sel merupakan bagian dari merge antar-kolom
                                function isPartOfHorizontalMerge(r, c) {
                                    return merges.some(m => r >= m.s.r && r <= m.e.r && c >= m.s.c && c <= m.e.c && m.e.c > m.s.c);
                                }

                                for (let r = 0; r < totalRows; r++) {
                                    const rowData = [];
                                    for (let c = 0; c < totalCols; c++) {
                                        const cellAddress = XLSX.utils.encode_cell({ r: r, c: c });
                                        const cell = ws[cellAddress];
                                        let cellVal = '';

                                        if (cell) {
                                            if (cell.w !== undefined && cell.w !== null) {
                                                cellVal = cell.w;
                                            } else if (cell.v !== undefined && cell.v !== null) {
                                                if (cell.t === 'd' && cell.v instanceof Date) {
                                                    const yyyy = cell.v.getFullYear();
                                                    const mm = String(cell.v.getMonth() + 1).padStart(2, '0');
                                                    const dd = String(cell.v.getDate()).padStart(2, '0');
                                                    cellVal = `${dd}/${mm}/${yyyy}`;
                                                } else {
                                                    cellVal = cell.v;
                                                }
                                            }
                                        }

                                        rowData.push(cellVal);

                                        // Hanya hitung lebar kolom jika BUKAN bagian merge horizontal (agar judul dokumen tidak merusak lebar kolom No)
                                        if (!isPartOfHorizontalMerge(r, c) && r > 1) {
                                            const charLen = String(cellVal || '').length;
                                            if (charLen > maxColChars[c]) maxColChars[c] = charLen;
                                        }
                                    }
                                    rows.push(rowData);
                                }

                                // Tentukan lebar kolom proporsional persis seperti Excel
                                const widths = [];
                                const wsCols = ws['!cols'] || [];

                                for (let c = 0; c < totalCols; c++) {
                                    if (wsCols[c] && wsCols[c].wpx) {
                                        widths.push(`${Math.max(wsCols[c].wpx, 45)}px`);
                                    } else if (wsCols[c] && wsCols[c].wch) {
                                        widths.push(`${Math.max(wsCols[c].wch * 8.5 + 16, 45)}px`);
                                    } else {
                                        if (c === 0 && maxColChars[0] <= 5) {
                                            widths.push('50px'); // Kolom No yang rapi
                                        } else if (c < fileColsCount) {
                                            const idealW = Math.min(Math.max(maxColChars[c] * 8.2 + 28, 85), 650);
                                            widths.push(`${idealW}px`);
                                        } else {
                                            widths.push('85px'); // Kolom kosong Excel standar
                                        }
                                    }
                                }

                                workbookSheets[sheetName] = {
                                    rows: rows,
                                    cols: totalCols,
                                    widths: widths,
                                    merges: merges,
                                    fileRows: fileRowsCount,
                                    fileCols: fileColsCount
                                };
                            });

                            // Set Sheet aktif pertama
                            activeSheetName = workbook.SheetNames[0];
                            gridRows = workbookSheets[activeSheetName].rows;
                            gridColsCount = workbookSheets[activeSheetName].cols;
                            gridColWidths = workbookSheets[activeSheetName].widths;
                            gridMerges = workbookSheets[activeSheetName].merges || [];

                            // Simpan metadata berkas aktif
                            currentUploadedFileName = file.name;
                            currentUploadedFileSize = file.size;
                            isOriginalUploadedFile = true;
                            currentDocId = null;

                            // Simpan ke localStorage agar tidak hilang jika modal ditutup
                            try {
                                localStorage.setItem('sipa_active_excel_studio', JSON.stringify({
                                    fileName: file.name,
                                    fileSize: file.size,
                                    isOriginal: true,
                                    sheets: workbookSheets,
                                    activeSheet: activeSheetName,
                                    merges: gridMerges,
                                    widths: gridColWidths
                                }));
                            } catch (e) {
                                console.warn('LocalStorage save failed:', e);
                            }

                            // Perbarui Tampilan Judul Dokumen di Title Bar
                            const labelName = document.getElementById('labelNamaBerkasExcel');
                            if (labelName) labelName.textContent = file.name;
                            const badgeStatus = document.getElementById('badgeStatusBerkas');
                            if (badgeStatus) {
                                badgeStatus.textContent = 'FILE ASLI TERMUAT';
                                badgeStatus.className = 'badge bg-white text-primary font-monospace px-1.5 py-0.5';
                            }
                            const infoUkuran = document.getElementById('infoUkuranDanBarisBerkas');
                            if (infoUkuran) {
                                const sizeStr = file.size > 1048576 ? (file.size / 1048576).toFixed(1) + ' MB' : (file.size / 1024).toFixed(1) + ' KB';
                                infoUkuran.textContent = `${sizeStr} • ${gridRows.length} Baris • ${workbook.SheetNames.length} Sheet`;
                            }

                            // Cek apakah file SPJ, DPA resmi, atau Berkas Spreadsheet Umum
                            const headerStr = (gridRows[0] || []).join(' ').toLowerCase();
                            const hasDpaStructure = gridRows.some(r => r.some(c => String(c).includes('[SUB KEGIATAN]') || String(c).includes('[PROGRAM]')));

                            if (headerStr.includes('spj') || headerStr.includes('bukti') || headerStr.includes('kuitansi')) {
                                isSpjEditMode = true;
                                const statusBar = document.getElementById('statusBarMode');
                                if (statusBar) statusBar.textContent = `✏️ Format: Transaksi SPJ (${file.name})`;
                            } else if (hasDpaStructure) {
                                isSpjEditMode = false;
                                const statusBar = document.getElementById('statusBarMode');
                                if (statusBar) statusBar.textContent = `📊 Format: Rekap DPA Multi-Kolom (${file.name})`;
                            } else {
                                isSpjEditMode = false;
                                const statusBar = document.getElementById('statusBarMode');
                                if (statusBar) statusBar.textContent = `📄 Dokumen Excel: ${file.name}`;
                            }

                            renderSheetTabs();
                            renderDynamicTable();

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berkas Excel Berhasil Dimuat!',
                                    html: `<strong>${escapeHtml(file.name)}</strong><br><small class="text-muted">Membaca <b>${gridRows.length} baris</b> data asli. Anda dapat langsung mengedit angka, teks mitra, dan menyimpannya ke sistem SIPA.</small>`,
                                    timer: 2500,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        } catch (err) {
                            console.error(err);
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Membaca File',
                                    text: err.message
                                });
                            } else {
                                alert('Gagal membaca file Excel: ' + err.message);
                            }
                        }
                    };
                    reader.readAsArrayBuffer(file);
                } else {
                    // Parse CSV / TXT murni
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const text = e.target.result;
                        const lines = text.split(/\r\n|\n/).filter(l => l.length > 0);
                        if (lines.length === 0) return;

                        const sampleLine = lines[0];
                        const delimiter = (sampleLine.indexOf('\t') !== -1) ? '\t' : (sampleLine.split(';').length > sampleLine.split(',').length ? ';' : ',');

                        const parsed = lines.map(line => line.split(delimiter).map(c => c.replace(/^"|"$/g, '').trim()));
                        if (parsed.length > 0) {
                            let maxCols = Math.max(...parsed.map(r => r.length), 26);
                            gridColsCount = maxCols;
                            gridRows = parsed.map(row => {
                                const rowData = [];
                                for (let c = 0; c < gridColsCount; c++) {
                                    rowData.push(row[c] !== undefined ? row[c] : '');
                                }
                                return rowData;
                            });

                            while (gridRows.length < 50) {
                                gridRows.push(new Array(gridColsCount).fill(''));
                            }

                            gridColWidths = new Array(gridColsCount).fill('140px');
                            gridMerges = [];
                            activeSheetName = file.name;
                            workbookSheets = {
                                [activeSheetName]: {
                                    rows: gridRows,
                                    cols: gridColsCount,
                                    widths: gridColWidths,
                                    merges: [],
                                    fileRows: parsed.length,
                                    fileCols: Math.max(...parsed.map(r => r.length))
                                }
                            };

                            renderSheetTabs();
                            renderDynamicTable();
                        }
                    };
                    reader.readAsText(file);
                }
            }

            /**
             * Render Sheet Tab Bar di Bagian Bawah
             */
            function renderSheetTabs() {
                const container = document.getElementById('excelSheetTabsContainer');
                if (!container) return;

                container.innerHTML = '';
                const sheetNames = Object.keys(workbookSheets);

                sheetNames.forEach(sName => {
                    const isActive = (sName === activeSheetName);
                    const tabEl = document.createElement('div');
                    tabEl.className = `excel-sheet-tab d-flex align-items-center bg-white border border-bottom-0 rounded-top px-3 py-1 shadow-xs cursor-pointer ${isActive ? 'active-tab' : 'text-muted'}`;
                    tabEl.style.borderTop = isActive ? '3px solid #107C41 !important' : '3px solid transparent';
                    tabEl.style.marginBottom = '-9px';
                    tabEl.style.position = 'relative';
                    tabEl.style.zIndex = isActive ? '2' : '1';
                    tabEl.title = `Lembar Kerja: ${sName}`;

                    tabEl.innerHTML = `
                                        <i class="bi bi-file-earmark-spreadsheet-fill ${isActive ? 'text-success' : 'text-secondary'} me-1.5" style="font-size: 0.82rem;"></i>
                                        <span class="fw-bold small" style="font-size: 0.76rem;">${escapeHtml(sName)}</span>
                                    `;

                    tabEl.onclick = () => gantiSheetAktif(sName);
                    container.appendChild(tabEl);
                });
            }

            function gantiSheetAktif(sName) {
                if (!workbookSheets[sName] || sName === activeSheetName) return;

                // Simpan sheet saat ini
                if (workbookSheets[activeSheetName]) {
                    workbookSheets[activeSheetName].rows = gridRows;
                    workbookSheets[activeSheetName].cols = gridColsCount;
                    workbookSheets[activeSheetName].widths = gridColWidths;
                    workbookSheets[activeSheetName].merges = gridMerges;
                }

                activeSheetName = sName;
                gridRows = workbookSheets[sName].rows;
                gridColsCount = workbookSheets[sName].cols;
                gridColWidths = workbookSheets[sName].widths;
                gridMerges = workbookSheets[sName].merges || [];

                renderSheetTabs();
                renderDynamicTable();
            }

            function tambahSheetBaru() {
                const sheetNum = Object.keys(workbookSheets).length + 1;
                const newName = `Sheet${sheetNum}`;

                const newRows = [];
                for (let i = 0; i < 50; i++) {
                    newRows.push(new Array(26).fill(''));
                }

                workbookSheets[newName] = {
                    rows: newRows,
                    cols: 26,
                    widths: new Array(26).fill('85px'),
                    merges: [],
                    fileRows: 0,
                    fileCols: 0
                };

                gantiSheetAktif(newName);
            }

            /**
             * Active Cell Tracking & Formatting Handlers
             */
            let lastActiveCell = { rIdx: -1, cIdx: -1, inputEl: null };

            function handleCellFocus(rIdx, cIdx, inputEl, cellCoord) {
                lastActiveCell = { rIdx, cIdx, inputEl };
                const rawFormula = cellFormulas[`${rIdx}_${cIdx}`];
                setFormulaPreview(cellCoord, rawFormula !== undefined ? rawFormula : inputEl.value);

                // Highlight aktif pada baris & kolom header
                document.querySelectorAll('.excel-row-header').forEach(el => el.classList.remove('bg-success', 'text-white'));
                document.querySelectorAll('.excel-col-letter').forEach(el => el.classList.remove('bg-success', 'text-white'));

                // Jika Format Painter aktif, terapkan format tersimpan ke sel yang baru difokuskan
                if (formatPainterActive && copiedFormatStyle) {
                    applyCopiedFormat(inputEl);
                    formatPainterActive = false;
                    const btnPainter = document.getElementById('btnFormatPainter');
                    if (btnPainter) btnPainter.classList.remove('active', 'btn-warning');
                }
            }

            function handleCellBlur(rIdx, cIdx, inputEl) {
                const rawVal = inputEl.value.trim();
                if (rawVal.startsWith('=')) {
                    cellFormulas[`${rIdx}_${cIdx}`] = rawVal;
                    const evaluated = evaluateFormula(rawVal, rIdx, cIdx);
                    gridRows[rIdx][cIdx] = evaluated;
                    inputEl.value = evaluated;
                }
            }

            function handleCellKeyDown(e, rIdx, cIdx) {
                // Navigasi Keyboard Excel: Enter (Turun ke bawah), Shift+Enter (Naik ke atas), Tab (Kanan), Shift+Tab (Kiri)
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    focusCellAt(rIdx + 1, cIdx);
                } else if (e.key === 'Enter' && e.shiftKey) {
                    e.preventDefault();
                    focusCellAt(rIdx - 1, cIdx);
                } else if (e.key === 'Tab' && !e.shiftKey) {
                    e.preventDefault();
                    focusCellAt(rIdx, cIdx + 1);
                } else if (e.key === 'Tab' && e.shiftKey) {
                    e.preventDefault();
                    focusCellAt(rIdx, cIdx - 1);
                }
            }

            function focusCellAt(rIdx, cIdx) {
                if (rIdx < 0 || rIdx >= gridRows.length || cIdx < 0 || cIdx >= gridColsCount) return;
                const targetInput = document.getElementById(`cell_${rIdx}_${cIdx}`);
                if (targetInput) {
                    targetInput.focus();
                    targetInput.select();
                }
            }

            function syncFormulaLineToActiveCell(val) {
                if (lastActiveCell.inputEl && lastActiveCell.rIdx >= 0 && lastActiveCell.cIdx >= 0) {
                    lastActiveCell.inputEl.value = val;
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, val);
                }
            }

            /**
             * Handler terpusat untuk oninput sel grid
             * Menggantikan inline expression yang bisa menyebabkan HTML entity error
             */
            function handleCellInput(rIdx, cIdx, inputEl) {
                // Update nilai grid
                updateGridCellValue(rIdx, cIdx, inputEl.value);

                // Jika mode edit SPJ dan kolom 0 (No. SPJ), cek duplikat
                if (isSpjEditMode && cIdx === 0) {
                    cekDuplicateSPJ(rIdx, inputEl);
                }
            }

            // Font Family & Size
            function terapkanFontFamily(font) {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.style.fontFamily = font;
                } else {
                    const table = document.getElementById('tabelSpreadsheetEditor');
                    if (table) table.style.fontFamily = font;
                }
            }

            function terapkanFontSize(size) {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.style.fontSize = size;
                } else {
                    document.querySelectorAll('.excel-cell-input').forEach(el => el.style.fontSize = size);
                }
            }

            function ubahUkuranFontStep(delta) {
                const selector = document.getElementById('fontSizeSelector');
                if (!selector) return;
                let nextIdx = selector.selectedIndex + delta;
                if (nextIdx >= 0 && nextIdx < selector.options.length) {
                    selector.selectedIndex = nextIdx;
                    terapkanFontSize(selector.value);
                }
            }

            // Text Formatting (B, I, U, S)
            function toggleStyleActiveCell(styleType) {
                if (!lastActiveCell.inputEl) {
                    alert('Klik pada salah satu sel tabel terlebih dahulu.');
                    return;
                }
                const el = lastActiveCell.inputEl;
                if (styleType === 'bold') {
                    el.style.fontWeight = (el.style.fontWeight === 'bold' || el.classList.contains('fw-bold')) ? 'normal' : 'bold';
                    el.classList.toggle('fw-bold');
                } else if (styleType === 'italic') {
                    el.style.fontStyle = (el.style.fontStyle === 'italic' || el.classList.contains('fst-italic')) ? 'normal' : 'italic';
                    el.classList.toggle('fst-italic');
                } else if (styleType === 'underline') {
                    el.style.textDecoration = (el.style.textDecoration === 'underline' || el.classList.contains('text-decoration-underline')) ? 'none' : 'underline';
                    el.classList.toggle('text-decoration-underline');
                } else if (styleType === 'strike') {
                    el.style.textDecoration = (el.style.textDecoration === 'line-through') ? 'none' : 'line-through';
                }
            }

            // Colors
            function terapkanTextColor(color) {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.style.color = color;
                }
                const icon = document.getElementById('iconTextColor');
                if (icon) icon.style.color = color;
            }

            function terapkanFillColor(color) {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.style.backgroundColor = color;
                    if (lastActiveCell.inputEl.parentElement) {
                        lastActiveCell.inputEl.parentElement.style.backgroundColor = color;
                    }
                }
                const icon = document.getElementById('iconFillColor');
                if (icon) icon.style.color = color;
            }

            // Borders
            function terapkanBorder(borderType) {
                if (!lastActiveCell.inputEl) {
                    alert('Pilih sel atau baris terlebih dahulu.');
                    return;
                }
                const td = lastActiveCell.inputEl.parentElement;
                if (!td) return;

                if (borderType === 'all') {
                    td.style.border = '2px solid #1E293B';
                } else if (borderType === 'outer') {
                    td.style.border = '2.5px solid #0F172A';
                } else if (borderType === 'bottom') {
                    td.style.borderBottom = '2.5px solid #1E293B';
                } else if (borderType === 'top-bottom') {
                    td.style.borderTop = '1px solid #1E293B';
                    td.style.borderBottom = '2.5px double #1E293B';
                } else if (borderType === 'none') {
                    td.style.border = '1px solid #E5E7EB';
                }
            }

            // Alignment & Wrap Text
            function terapkanAlignment(align) {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.style.textAlign = align;
                } else {
                    document.querySelectorAll('.excel-cell-input').forEach(el => el.style.textAlign = align);
                }
            }

            function toggleTextWrap() {
                if (!lastActiveCell.inputEl) return;
                const el = lastActiveCell.inputEl;
                if (el.style.whiteSpace === 'normal') {
                    el.style.whiteSpace = 'nowrap';
                    el.style.overflow = 'hidden';
                } else {
                    el.style.whiteSpace = 'normal';
                    el.style.overflow = 'visible';
                }
            }

            // Case Transform
            function transformCase(type) {
                if (!lastActiveCell.inputEl) return;
                let val = lastActiveCell.inputEl.value;
                if (type === 'upper') {
                    val = val.toUpperCase();
                } else if (type === 'lower') {
                    val = val.toLowerCase();
                } else if (type === 'capitalize') {
                    val = val.replace(/\b\w/g, l => l.toUpperCase());
                }
                lastActiveCell.inputEl.value = val;
                updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, val);
            }

            // Number Formats
            function formatRupiahSelAktif() {
                if (!lastActiveCell.inputEl) return;
                const rawVal = lastActiveCell.inputEl.value;
                const num = parseFloat(String(rawVal).replace(/[^0-9.-]/g, ''));
                if (!isNaN(num)) {
                    const formatted = 'Rp ' + num.toLocaleString('id-ID');
                    lastActiveCell.inputEl.value = formatted;
                    lastActiveCell.inputEl.style.textAlign = 'right';
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, formatted);
                    setFormulaPreview(`${getExcelColumnName(lastActiveCell.cIdx)}${lastActiveCell.rIdx + 1}`, formatted);
                }
            }

            function formatPersenSelAktif() {
                if (!lastActiveCell.inputEl) return;
                const rawVal = lastActiveCell.inputEl.value;
                const num = parseFloat(String(rawVal).replace(/[^0-9.-]/g, ''));
                if (!isNaN(num)) {
                    const formatted = num.toFixed(2) + '%';
                    lastActiveCell.inputEl.value = formatted;
                    lastActiveCell.inputEl.style.textAlign = 'center';
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, formatted);
                    setFormulaPreview(`${getExcelColumnName(lastActiveCell.cIdx)}${lastActiveCell.rIdx + 1}`, formatted);
                }
            }

            function formatRibuanSelAktif() {
                if (!lastActiveCell.inputEl) return;
                const rawVal = lastActiveCell.inputEl.value;
                const num = parseFloat(String(rawVal).replace(/[^0-9.-]/g, ''));
                if (!isNaN(num)) {
                    const formatted = Math.round(num).toLocaleString('id-ID');
                    lastActiveCell.inputEl.value = formatted;
                    lastActiveCell.inputEl.style.textAlign = 'right';
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, formatted);
                    setFormulaPreview(`${getExcelColumnName(lastActiveCell.cIdx)}${lastActiveCell.rIdx + 1}`, formatted);
                }
            }

            function ubahDesimalSelAktif(delta) {
                if (!lastActiveCell.inputEl) return;
                const rawVal = lastActiveCell.inputEl.value;
                const num = parseFloat(String(rawVal).replace(/[^0-9.-]/g, ''));
                if (!isNaN(num)) {
                    let decCount = delta > 0 ? 2 : 0;
                    const formatted = num.toFixed(decCount);
                    lastActiveCell.inputEl.value = formatted;
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, formatted);
                }
            }

            function bersihkanFormatSelAktif() {
                if (lastActiveCell.inputEl) {
                    lastActiveCell.inputEl.removeAttribute('style');
                    lastActiveCell.inputEl.className = 'excel-cell-input';
                    if (lastActiveCell.inputEl.parentElement) {
                        lastActiveCell.inputEl.parentElement.removeAttribute('style');
                    }
                }
            }

            // Clipboard & Format Painter
            function salinSelAktif() {
                if (lastActiveCell.inputEl) {
                    clipboardCellData = lastActiveCell.inputEl.value;
                    navigator.clipboard?.writeText(clipboardCellData).catch(() => { });
                }
            }

            function potongSelAktif() {
                if (lastActiveCell.inputEl) {
                    salinSelAktif();
                    lastActiveCell.inputEl.value = '';
                    updateGridCellValue(lastActiveCell.rIdx, lastActiveCell.cIdx, '');
                }
            }

            function toggleFormatPainter() {
                if (!lastActiveCell.inputEl) {
                    alert('Pilih sel yang ingin disalin formatnya terlebih dahulu.');
                    return;
                }
                const el = lastActiveCell.inputEl;
                copiedFormatStyle = {
                    fontFamily: el.style.fontFamily,
                    fontSize: el.style.fontSize,
                    fontWeight: el.style.fontWeight,
                    fontStyle: el.style.fontStyle,
                    textDecoration: el.style.textDecoration,
                    color: el.style.color,
                    backgroundColor: el.style.backgroundColor,
                    textAlign: el.style.textAlign
                };
                formatPainterActive = true;
                const btnPainter = document.getElementById('btnFormatPainter');
                if (btnPainter) btnPainter.classList.add('active', 'btn-warning');
            }

            function applyCopiedFormat(targetEl) {
                if (!copiedFormatStyle || !targetEl) return;
                if (copiedFormatStyle.fontFamily) targetEl.style.fontFamily = copiedFormatStyle.fontFamily;
                if (copiedFormatStyle.fontSize) targetEl.style.fontSize = copiedFormatStyle.fontSize;
                if (copiedFormatStyle.fontWeight) targetEl.style.fontWeight = copiedFormatStyle.fontWeight;
                if (copiedFormatStyle.fontStyle) targetEl.style.fontStyle = copiedFormatStyle.fontStyle;
                if (copiedFormatStyle.textDecoration) targetEl.style.textDecoration = copiedFormatStyle.textDecoration;
                if (copiedFormatStyle.color) targetEl.style.color = copiedFormatStyle.color;
                if (copiedFormatStyle.backgroundColor) {
                    targetEl.style.backgroundColor = copiedFormatStyle.backgroundColor;
                    if (targetEl.parentElement) targetEl.parentElement.style.backgroundColor = copiedFormatStyle.backgroundColor;
                }
                if (copiedFormatStyle.textAlign) targetEl.style.textAlign = copiedFormatStyle.textAlign;
            }

            // Formulas & Calculation Tools
            function hitungAutoSum(funcType) {
                if (lastActiveCell.cIdx < 0) {
                    alert('Klik salah satu sel kolom angka terlebih dahulu.');
                    return;
                }
                const cIdx = lastActiveCell.cIdx;
                let numbers = [];
                gridRows.forEach(row => {
                    const val = row[cIdx];
                    const num = parseFloat(String(val).replace(/[^0-9.-]/g, ''));
                    if (!isNaN(num) && typeof val === 'number') {
                        numbers.push(num);
                    } else if (!isNaN(num) && String(val).trim() !== '') {
                        numbers.push(num);
                    }
                });

                if (numbers.length === 0) {
                    alert('Tidak ditemukan angka pada kolom ini.');
                    return;
                }

                let result = 0;
                if (funcType === 'SUM') {
                    result = numbers.reduce((a, b) => a + b, 0);
                } else if (funcType === 'AVERAGE') {
                    result = numbers.reduce((a, b) => a + b, 0) / numbers.length;
                } else if (funcType === 'COUNT') {
                    result = numbers.length;
                } else if (funcType === 'MAX') {
                    result = Math.max(...numbers);
                } else if (funcType === 'MIN') {
                    result = Math.min(...numbers);
                }

                alert(`Hasil ${funcType} Kolom [${getExcelColumnName(cIdx)}]:\n${funcType === 'COUNT' ? result : 'Rp ' + Number(result).toLocaleString('id-ID')}`);
            }

            function hitungUlangSisaPaguDPA() {
                saveHistoryState();
                let hitungCount = 0;
                gridRows.forEach((row, idx) => {
                    if (idx === 0) return; // Lewati header row jika ada di baris 1
                    // Kolom 3 (D): Pagu DPA, Kolom 16 (Q): Total Realisasi, Kolom 17 (R): Sisa Pagu
                    const pagu = parseFloat(String(row[3] || 0).replace(/[^0-9.-]/g, '')) || 0;
                    let totalReal = parseFloat(String(row[16] || 0).replace(/[^0-9.-]/g, '')) || 0;

                    // Jika kolom Jan-Des (4 s/d 15) ada nilainya, jumlahkan
                    let sumBulan = 0;
                    for (let b = 4; b <= 15; b++) {
                        const bVal = parseFloat(String(row[b] || 0).replace(/[^0-9.-]/g, '')) || 0;
                        sumBulan += bVal;
                    }
                    if (sumBulan > 0) {
                        totalReal = sumBulan;
                        row[16] = totalReal;
                    }

                    const sisa = pagu - totalReal;
                    row[17] = sisa;
                    hitungCount++;
                });
                renderDynamicTable();
                alert(`Berhasil menghitung ulang Sisa Pagu untuk ${hitungCount} baris data!`);
            }

            function hitungUlangPersenDPA() {
                saveHistoryState();
                let hitungCount = 0;
                gridRows.forEach((row, idx) => {
                    if (idx === 0) return;
                    const pagu = parseFloat(String(row[3] || 0).replace(/[^0-9.-]/g, '')) || 0;
                    const totalReal = parseFloat(String(row[16] || 0).replace(/[^0-9.-]/g, '')) || 0;
                    const persen = pagu > 0 ? ((totalReal / pagu) * 100).toFixed(2) : 0;
                    row[18] = persen;
                    hitungCount++;
                });
                renderDynamicTable();
                alert(`Berhasil menghitung ulang Persentase Serapan untuk ${hitungCount} baris data!`);
            }

            /**
             * Muat Transaksi SPJ yang Sudah Tersimpan ke Grid untuk Diedit
             */
            function muatTransaksiSPJUntukEdit() {
                const transaksiList = TRANSAKSI_AKTIF_LIST;
                if (!transaksiList || transaksiList.length === 0) {
                    alert('Tidak ada transaksi SPJ yang tersimpan untuk diedit. Silakan input transaksi terlebih dahulu.');
                    return;
                }

                if (!confirm(`Muat ${transaksiList.length} transaksi SPJ untuk diedit? Grid DPA saat ini akan digantikan oleh data transaksi SPJ.`)) return;

                saveHistoryState();
                isSpjEditMode = true;
                gridColsCount = SPJ_HEADERS.length;
                gridColWidths = ['130px', '110px', '180px', '200px', '300px', '150px', '180px', '150px'];

                gridRows = [SPJ_HEADERS];
                let no = 1;
                transaksiList.forEach(t => {
                    gridRows.push([
                        t.nomor_spj || '',
                        t.tanggal || '',
                        t.kode_sub || '',
                        t.kode_rek || '',
                        t.uraian || '',
                        t.jumlah || 0,
                        t.vendor || '',
                        t.catatan || ''
                    ]);
                });

                while (gridRows.length < Math.max(transaksiList.length + 5, 20)) {
                    gridRows.push(new Array(gridColsCount).fill(''));
                }

                gridMerges = [];
                cellFormulas = {};
                activeSheetName = 'Edit Transaksi SPJ';
                workbookSheets = {
                    [activeSheetName]: {
                        rows: gridRows,
                        cols: gridColsCount,
                        widths: gridColWidths,
                        merges: [],
                        fileRows: gridRows.length,
                        fileCols: gridColsCount
                    }
                };

                const statusBar = document.getElementById('statusBarMode');
                if (statusBar) statusBar.textContent = `✏️ Mode: Edit ${transaksiList.length} SPJ Tersimpan`;

                renderSheetTabs();
                renderDynamicTable();
                alert(`✅ Berhasil memuat ${transaksiList.length} transaksi SPJ.\n\nEdit data pada kolom yang tersedia, lalu klik "Simpan Perubahan ke Sistem".`);
            }

            // Row & Column Operations
            function sisipkanBarisPosisi(posisi) {
                saveHistoryState();
                let targetIdx = lastActiveCell.rIdx >= 0 ? lastActiveCell.rIdx : gridRows.length;
                if (posisi === 'below') targetIdx++;

                const newRow = new Array(gridColsCount).fill('');
                gridRows.splice(targetIdx, 0, newRow);
                renderDynamicTable();
            }

            function sisipkanKolomPosisi(posisi) {
                saveHistoryState();
                let targetIdx = lastActiveCell.cIdx >= 0 ? lastActiveCell.cIdx : gridColsCount;
                if (posisi === 'right') targetIdx++;

                gridColsCount++;
                gridColWidths.splice(targetIdx, 0, '85px');
                gridRows.forEach(r => r.splice(targetIdx, 0, ''));
                renderDynamicTable();
            }

            function hapusBarisAktif() {
                if (lastActiveCell.rIdx < 0) {
                    alert('Pilih baris yang ingin dihapus terlebih dahulu.');
                    return;
                }
                if (confirm(`Hapus baris nomor ${lastActiveCell.rIdx + 1}?`)) {
                    saveHistoryState();
                    gridRows.splice(lastActiveCell.rIdx, 1);
                    lastActiveCell = { rIdx: -1, cIdx: -1, inputEl: null };
                    renderDynamicTable();
                }
            }

            function hapusKolomAktif() {
                if (lastActiveCell.cIdx < 0) {
                    alert('Pilih kolom yang ingin dihapus terlebih dahulu.');
                    return;
                }
                const colLetter = getExcelColumnName(lastActiveCell.cIdx);
                if (confirm(`Hapus Kolom ${colLetter}?`)) {
                    saveHistoryState();
                    gridColsCount = Math.max(gridColsCount - 1, 1);
                    gridColWidths.splice(lastActiveCell.cIdx, 1);
                    gridRows.forEach(r => r.splice(lastActiveCell.cIdx, 1));
                    lastActiveCell = { rIdx: -1, cIdx: -1, inputEl: null };
                    renderDynamicTable();
                }
            }

            function sortGridByActiveColumn(order) {
                if (lastActiveCell.cIdx < 0) {
                    alert('Pilih kolom untuk diurutkan terlebih dahulu.');
                    return;
                }
                saveHistoryState();
                const cIdx = lastActiveCell.cIdx;

                // Simpan header baris pertama jika ada
                const firstRowIsHeader = gridRows.length > 0 && typeof gridRows[0][cIdx] === 'string' && isNaN(parseFloat(gridRows[0][cIdx]));
                const headerRow = firstRowIsHeader ? gridRows[0] : null;
                const dataToSort = firstRowIsHeader ? gridRows.slice(1) : [...gridRows];

                dataToSort.sort((a, b) => {
                    let valA = a[cIdx] !== undefined ? a[cIdx] : '';
                    let valB = b[cIdx] !== undefined ? b[cIdx] : '';

                    let numA = parseFloat(String(valA).replace(/[^0-9.-]/g, ''));
                    let numB = parseFloat(String(valB).replace(/[^0-9.-]/g, ''));

                    if (!isNaN(numA) && !isNaN(numB)) {
                        return order === 'asc' ? numA - numB : numB - numA;
                    }
                    return order === 'asc' ? String(valA).localeCompare(String(valB)) : String(valB).localeCompare(String(valA));
                });

                gridRows = headerRow ? [headerRow, ...dataToSort] : dataToSort;
                renderDynamicTable();
            }

            function ubahZoomGrid(scale) {
                const table = document.getElementById('tabelSpreadsheetEditor');
                if (table) {
                    table.style.zoom = scale;
                }
            }

            /**
             * Render Tabel Spreadsheet Murni 1:1 (Single Excel Column Letters Header, Merged Cells & Exact Rows)
             */
            function renderDynamicTable() {
                const thead = document.getElementById('theadSpreadsheet');
                const tbody = document.getElementById('tbodySpreadsheet');
                if (!thead || !tbody) return;

                thead.innerHTML = '';
                tbody.innerHTML = '';

                const totalCols = gridColsCount;
                const totalRows = gridRows.length;

                // Pastikan array lebar kolom terisi lengkap
                while (gridColWidths.length < totalCols) {
                    gridColWidths.push('85px');
                }

                // 1. Render Top Header: Excel Column Letters [ ◢ ] | A | B | C | D | E ...
                let trLetters = document.createElement('tr');
                trLetters.className = 'excel-header-letters text-center text-muted sticky-top';
                trLetters.style.background = '#EAECEF';
                trLetters.style.fontSize = '0.74rem';
                trLetters.style.borderBottom = '1.5px solid #CBD5E1';

                // Top-Left Corner Box (Select All Corner in Excel)
                let thCorner = document.createElement('th');
                thCorner.className = 'excel-row-header text-center align-middle';
                thCorner.style.background = '#DFE2E6';
                thCorner.style.userSelect = 'none';
                thCorner.textContent = '◢';
                thCorner.title = 'Pilih Seluruh Lembar Kerja';
                trLetters.appendChild(thCorner);

                for (let c = 0; c < totalCols; c++) {
                    let th = document.createElement('th');
                    th.className = 'excel-col-letter px-1 py-1 text-center text-nowrap';
                    const colW = gridColWidths[c] || '85px';
                    th.style.width = colW;
                    th.style.minWidth = colW;
                    th.style.userSelect = 'none';
                    th.innerHTML = `
                                        <span>${getExcelColumnName(c)}</span>
                                        <div class="excel-col-resizer" onmousedown="initColResize(event, ${c})"></div>
                                    `;
                    trLetters.appendChild(th);
                }

                thead.appendChild(trLetters);

                // 2. Render Body Rows (1, 2, 3...)
                if (totalRows === 0) {
                    tbody.innerHTML = `
                                        <tr>
                                            <td colspan="${totalCols + 1}" class="text-center py-5">
                                                <div class="py-4">
                                                    <i class="bi bi-file-earmark-spreadsheet text-muted" style="font-size: 3.5rem; opacity: 0.4;"></i>
                                                    <h6 class="fw-bold text-dark mt-3 mb-1">Lembar Kerja Excel Masih Kosong</h6>
                                                    <p class="text-muted small mb-3">Muat format DPA resmi, buka file Excel kantor Anda, atau buat baris baru:</p>
                                                    <div class="d-inline-flex flex-wrap justify-content-center gap-2">
                                                        <button type="button" class="btn btn-sm btn-success px-3 shadow-sm fw-bold" onclick="muatDpaMultiKolomOtomatis()" style="background-color:#107C41;">
                                                            <i class="bi bi-lightning-charge me-1"></i> Muat Format Multi-Kolom DPA 2026
                                                        </button>
                                                        <label class="btn btn-sm btn-outline-primary px-3 shadow-sm fw-semibold mb-0 cursor-pointer">
                                                            <i class="bi bi-file-earmark-arrow-up me-1"></i> Buka File Excel Kantor (.xlsx)
                                                            <input type="file" accept=".xlsx, .xls, .csv, .txt" class="d-none" onchange="bacaBerkasSpreadsheet(event)">
                                                        </label>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary px-3 shadow-sm" onclick="tambahBarisSpreadsheet(5)">
                                                            <i class="bi bi-plus-circle me-1"></i> +5 Baris Baru
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    `;
                    updateDimensiStats(0, totalCols, 0);
                    return;
                }

                // Bangun pemetaan Merge Ranges
                const merges = gridMerges || [];
                const mergeStartMap = {}; // 'r_c' -> { colspan, rowspan }
                const mergeSkipSet = new Set(); // 'r_c'

                merges.forEach(m => {
                    const startKey = `${m.s.r}_${m.s.c}`;
                    const colspan = m.e.c - m.s.c + 1;
                    const rowspan = m.e.r - m.s.r + 1;
                    mergeStartMap[startKey] = { colspan, rowspan };

                    for (let r = m.s.r; r <= m.e.r; r++) {
                        for (let c = m.s.c; c <= m.e.c; c++) {
                            if (r !== m.s.r || c !== m.s.c) {
                                mergeSkipSet.add(`${r}_${c}`);
                            }
                        }
                    }
                });

                // Deteksi Header Baris Tabel (misal baris berisi "No", "Nama", "Kode", "Alamat")
                let detectedHeaderRowIdx = -1;
                gridRows.forEach((rData, idx) => {
                    if (detectedHeaderRowIdx >= 0) return;
                    const rowStr = rData.join(' ').toLowerCase();
                    if ((rowStr.includes('no') || rowStr.includes('nomor')) &&
                        (rowStr.includes('nama') || rowStr.includes('kode') || rowStr.includes('uraian') || rowStr.includes('alamat'))) {
                        detectedHeaderRowIdx = idx;
                    }
                });

                let sumTotalAngka = 0;

                gridRows.forEach((row, rIdx) => {
                    // Cek Filter Pencarian
                    if (activeFilterText) {
                        const rowText = row.join(' ').toLowerCase();
                        if (!rowText.includes(activeFilterText)) return;
                    }

                    const isTableHead = (rIdx === detectedHeaderRowIdx);
                    const isHierarchyHeader = String(row[2] || row[1] || row[0] || '').includes('[PROGRAM]') ||
                        String(row[2] || row[1] || row[0] || '').includes('[KEGIATAN]') ||
                        String(row[2] || row[1] || row[0] || '').includes('[SUB KEGIATAN]');

                    const tr = document.createElement('tr');
                    const isSelected = selectedRows.has(rIdx);
                    tr.className = `excel-row-item ${isTableHead ? 'excel-header-row' : (isHierarchyHeader ? 'table-light fw-semibold' : '')} ${isPanesFrozen && isTableHead ? 'excel-frozen-header' : ''} ${isSelected ? 'excel-row-selected' : ''}`;
                    tr.id = `row_excel_${rIdx}`;

                    // Add right-click context menu
                    tr.addEventListener('contextmenu', (e) => {
                        e.preventDefault();
                        lastActiveCell.rIdx = rIdx;
                        tampilkanContextMenu(e.pageX, e.pageY);
                    });

                    // Row Index Cell (1, 2, 3...) - click to select row
                    let tdIndex = document.createElement('td');
                    tdIndex.className = 'excel-row-header align-middle';
                    tdIndex.textContent = rIdx + 1;
                    tdIndex.title = `Klik: Pilih Baris ${rIdx + 1} | Shift+Klik: Pilih Rentang | Ctrl+Klik: Multi-Pilih`;
                    tdIndex.style.cursor = 'pointer';
                    tdIndex.addEventListener('click', (e) => handleRowHeaderClick(e, rIdx));
                    tr.appendChild(tdIndex);

                    // Cells for each column (A, B, C...)
                    for (let c = 0; c < totalCols; c++) {
                        const cellKey = `${rIdx}_${c}`;

                        // Jika sel ini dicakup oleh merge dari sel lain di atas/kirinya, skip!
                        if (mergeSkipSet.has(cellKey)) {
                            continue;
                        }

                        let td = document.createElement('td');
                        let cellVal = row[c] !== undefined ? row[c] : '';
                        let strVal = String(cellVal).trim();
                        const rawFormula = cellFormulas[cellKey];

                        // Tangani Merged Cell Start
                        let isMerged = false;
                        if (mergeStartMap[cellKey]) {
                            isMerged = true;
                            const mInfo = mergeStartMap[cellKey];
                            td.colSpan = mInfo.colspan;
                            td.rowSpan = mInfo.rowspan;
                            if (rIdx < 2) {
                                td.className = 'excel-merged-title align-middle';
                            }
                        }

                        // Cek apakah angka / nominal
                        let isNumeric = false;
                        let numVal = parseFloat(strVal.replace(/[^0-9.-]/g, ''));
                        if (!isNaN(numVal) && (typeof cellVal === 'number' || /^-?Rp\s*[\d.,]+|^-?[\d.,]+%?$/.test(strVal))) {
                            isNumeric = true;
                            if (typeof cellVal === 'number') {
                                sumTotalAngka += cellVal;
                            }
                        }

                        // Tentukan alignment yang rapi persis Excel
                        let alignClass = '';
                        if (isTableHead) {
                            alignClass = 'text-center fw-bold';
                        } else if (rIdx < 2 && isMerged) {
                            alignClass = 'text-center fw-bold fs-6';
                        } else if (c === 0 && (strVal.toLowerCase() === 'no' || !isNaN(parseInt(strVal)))) {
                            alignClass = 'text-center font-monospace'; // Kolom No/Index di tengah
                        } else if (isNumeric) {
                            alignClass = 'text-end font-monospace';
                        } else {
                            alignClass = 'text-start';
                        }

                        // Beri border yang jelas jika sel berisi data
                        if (strVal !== '' || (rIdx >= (detectedHeaderRowIdx >= 0 ? detectedHeaderRowIdx : 0) && c < 10 && gridRows.length > 0)) {
                            td.classList.add('excel-cell-data-border');
                        }

                        // Freeze Panes untuk Kolom No (Kolom 0)
                        if (isPanesFrozen && c === 0) {
                            td.classList.add('excel-frozen-column');
                        }

                        const cellCoord = `${getExcelColumnName(c)}${rIdx + 1}`;
                        td.title = rawFormula ? `${cellCoord}: ${rawFormula} (Nilai: ${strVal})` : `${cellCoord}: ${strVal}`;

                        // Check SPJ duplicate in edit mode (column 0 = nomor_spj)
                        let isDuplicate = false;
                        if (isSpjEditMode && c === 0 && rIdx > 0 && strVal !== '') {
                            // Check if this SPJ number exists in another row
                            const countInGrid = gridRows.filter((r, ri) => ri > 0 && ri !== rIdx && String(r[0] || '').trim() === strVal).length;
                            if (countInGrid > 0) {
                                isDuplicate = true;
                            }
                        }

                        td.innerHTML = `
                                            <input type="text" id="cell_${rIdx}_${c}" 
                                                class="excel-cell-input ${alignClass} ${isHierarchyHeader ? 'fw-bold text-dark' : ''} ${isDuplicate ? 'cond-defisit' : ''}" 
                                                value="${escapeHtml(cellVal)}"
                                                title="${isDuplicate ? '\u26a0\ufe0f No. SPJ Duplikat! ' : ''}${rawFormula ? cellCoord + ': ' + rawFormula + ' (Nilai: ' + strVal + ')' : cellCoord + ': ' + strVal}"
                                                data-r="${rIdx}" data-c="${c}"
                                                onfocus="handleCellFocus(${rIdx}, ${c}, this, '${cellCoord}')"
                                                onblur="handleCellBlur(${rIdx}, ${c}, this)"
                                                onkeydown="handleCellKeyDown(event, ${rIdx}, ${c})"
                                                oninput="handleCellInput(${rIdx}, ${c}, this)">
                                        `;
                        tr.appendChild(td);
                    }

                    tbody.appendChild(tr);
                });

                updateDimensiStats(totalRows, totalCols, sumTotalAngka);
                updateSelectionStats();
            }

            /**
             * Row Header Click Handler (untuk multi-select)
             */
            function handleRowHeaderClick(e, rIdx) {
                if (e.shiftKey && lastClickedRow >= 0) {
                    // Shift+Click: range select
                    const minR = Math.min(lastClickedRow, rIdx);
                    const maxR = Math.max(lastClickedRow, rIdx);
                    selectedRows.clear();
                    for (let r = minR; r <= maxR; r++) selectedRows.add(r);
                } else if (e.ctrlKey || e.metaKey) {
                    // Ctrl+Click: toggle select
                    if (selectedRows.has(rIdx)) {
                        selectedRows.delete(rIdx);
                    } else {
                        selectedRows.add(rIdx);
                    }
                } else {
                    // Normal click: select only this row
                    selectedRows.clear();
                    selectedRows.add(rIdx);
                }
                lastClickedRow = rIdx;
                renderDynamicTable();
                updateSelectionStats();
            }

            function selectAllRows() {
                selectedRows.clear();
                gridRows.forEach((_, idx) => selectedRows.add(idx));
                renderDynamicTable();
                updateSelectionStats();
            }

            function updateSelectionStats() {
                if (selectedRows.size === 0) {
                    const statusBar = document.getElementById('statusBarSelection');
                    if (statusBar) statusBar.classList.add('d-none');
                    return;
                }

                const statusBar = document.getElementById('statusBarSelection');
                if (statusBar) statusBar.classList.remove('d-none');

                let totalSum = 0;
                let countNum = 0;
                selectedRows.forEach(rIdx => {
                    if (!gridRows[rIdx]) return;
                    gridRows[rIdx].forEach(cell => {
                        const num = parseFloat(String(cell).replace(/[^0-9.-]/g, ''));
                        if (!isNaN(num) && typeof cell === 'number') {
                            totalSum += num;
                            countNum++;
                        }
                    });
                });

                const badgeSum = document.getElementById('badgeSelectionSum');
                const badgeCount = document.getElementById('badgeSelectionCount');
                if (badgeSum) badgeSum.textContent = `Jumlah: Rp ${Number(totalSum).toLocaleString('id-ID')}`;
                if (badgeCount) badgeCount.textContent = `Baris: ${selectedRows.size} | Angka: ${countNum}`;
            }

            /**
             * Context Menu Functions
             */
            function tampilkanContextMenu(x, y) {
                const cm = document.getElementById('excelContextMenu');
                if (!cm) return;
                cm.style.left = `${Math.min(x, window.innerWidth - 200)}px`;
                cm.style.top = `${Math.min(y, window.innerHeight - 250)}px`;
                cm.classList.remove('d-none');
            }

            function tutupContextMenu() {
                const cm = document.getElementById('excelContextMenu');
                if (cm) cm.classList.add('d-none');
            }

            function ctxSalin() {
                tutupContextMenu();
                salinSelAktif();
            }

            function ctxPotong() {
                tutupContextMenu();
                potongSelAktif();
            }

            function ctxDuplikasiRow() {
                tutupContextMenu();
                if (lastActiveCell.rIdx >= 0) duplikasiBarisSpreadsheet(lastActiveCell.rIdx);
            }

            /**
             * SPJ Duplicate Check (Real-time)
             */
            function cekDuplicateSPJ(rIdx, inputEl) {
                const val = (inputEl.value || '').trim();
                if (!val || !isSpjEditMode) return;

                // Check against other rows in grid
                const dupInGrid = gridRows.some((r, ri) => ri > 0 && ri !== rIdx && String(r[0] || '').trim() === val);
                if (dupInGrid) {
                    inputEl.classList.add('cond-defisit');
                    inputEl.title = '⚠️ No. SPJ ini sudah ada di baris lain!';
                } else {
                    inputEl.classList.remove('cond-defisit');
                    inputEl.title = '';
                }
            }

            /**
             * Resize Kolom Interaktif (Drag Column Boundary Handle)
             */
            let resizingColIdx = -1;
            let resizeStartX = 0;
            let resizeStartWidth = 0;

            function initColResize(e, colIdx) {
                e.preventDefault();
                e.stopPropagation();
                resizingColIdx = colIdx;
                resizeStartX = e.pageX;

                const ths = document.querySelectorAll('#theadSpreadsheet th.excel-col-letter');
                if (ths[colIdx]) {
                    resizeStartWidth = ths[colIdx].offsetWidth;
                }

                document.addEventListener('mousemove', handleColResizeMove);
                document.addEventListener('mouseup', stopColResize);
            }

            function handleColResizeMove(e) {
                if (resizingColIdx < 0) return;
                const diff = e.pageX - resizeStartX;
                const newWidth = Math.max(resizeStartWidth + diff, 40);
                gridColWidths[resizingColIdx] = `${newWidth}px`;

                const ths = document.querySelectorAll('#theadSpreadsheet th.excel-col-letter');
                if (ths[resizingColIdx]) {
                    ths[resizingColIdx].style.width = `${newWidth}px`;
                    ths[resizingColIdx].style.minWidth = `${newWidth}px`;
                }
            }

            function stopColResize() {
                resizingColIdx = -1;
                document.removeEventListener('mousemove', handleColResizeMove);
                document.removeEventListener('mouseup', stopColResize);
                renderDynamicTable();
            }

            /**
             * Formula Engine & Evaluator (=SUM, =AVERAGE, =COUNT, =MAX, =MIN, + - * /)
             */
            function evaluateFormula(expr, currentRIdx, currentCIdx) {
                if (!expr || !String(expr).startsWith('=')) return expr;
                const rawFormula = String(expr).trim();
                const formulaBody = rawFormula.substring(1).trim().toUpperCase();

                try {
                    // 1. Function Handlers (SUM, AVERAGE, COUNT, MAX, MIN)
                    const funcMatch = formulaBody.match(/^(SUM|AVERAGE|COUNT|MAX|MIN)\s*\((.*)\)$/);
                    if (funcMatch) {
                        const funcName = funcMatch[1];
                        const argsStr = funcMatch[2];
                        const numbers = parseRangeToNumbers(argsStr);
                        if (numbers.length === 0) return 0;

                        if (funcName === 'SUM') {
                            return numbers.reduce((a, b) => a + b, 0);
                        } else if (funcName === 'AVERAGE') {
                            return Number((numbers.reduce((a, b) => a + b, 0) / numbers.length).toFixed(2));
                        } else if (funcName === 'COUNT') {
                            return numbers.length;
                        } else if (funcName === 'MAX') {
                            return Math.max(...numbers);
                        } else if (funcName === 'MIN') {
                            return Math.min(...numbers);
                        }
                    }

                    // 2. Arithmetic Expressions with Cell References (e.g. A1+B1, D2-Q2, E3*1.11, etc.)
                    let evaluatableStr = formulaBody.replace(/([A-Z]+[0-9]+)/g, (match) => {
                        const coord = parseCellCoordinate(match);
                        if (coord && gridRows[coord.r] && gridRows[coord.r][coord.c] !== undefined) {
                            const val = gridRows[coord.r][coord.c];
                            const num = parseFloat(String(val).replace(/[^0-9.-]/g, ''));
                            return !isNaN(num) ? num : 0;
                        }
                        return 0;
                    });

                    // Ensure safe characters only: digits, decimals, +, -, *, /, (, )
                    if (/^[\d.\s+\-*/()]+$/.test(evaluatableStr)) {
                        const calcResult = Function(`"use strict"; return (${evaluatableStr})`)();
                        if (!isNaN(calcResult) && isFinite(calcResult)) {
                            return Number.isInteger(calcResult) ? calcResult : Number(calcResult.toFixed(2));
                        }
                    }
                } catch (e) {
                    console.warn('Formula eval error:', e);
                    return '#VALUE!';
                }

                return rawFormula;
            }

            function parseCellCoordinate(coordStr) {
                const match = String(coordStr).trim().toUpperCase().match(/^([A-Z]+)([0-9]+)$/);
                if (!match) return null;
                const colLetters = match[1];
                const rowNum = parseInt(match[2], 10) - 1; // 0-indexed

                let colIdx = 0;
                for (let i = 0; i < colLetters.length; i++) {
                    colIdx = colIdx * 26 + (colLetters.charCodeAt(i) - 64);
                }
                colIdx -= 1; // 0-indexed

                return { r: rowNum, c: colIdx };
            }

            function parseRangeToNumbers(argsStr) {
                const nums = [];
                const parts = argsStr.split(',').map(s => s.trim());

                parts.forEach(part => {
                    if (part.includes(':')) {
                        const [startStr, endStr] = part.split(':').map(s => s.trim());
                        const start = parseCellCoordinate(startStr);
                        const end = parseCellCoordinate(endStr);
                        if (start && end) {
                            const rMin = Math.min(start.r, end.r);
                            const rMax = Math.max(start.r, end.r);
                            const cMin = Math.min(start.c, end.c);
                            const cMax = Math.max(start.c, end.c);

                            for (let r = rMin; r <= rMax; r++) {
                                for (let c = cMin; c <= cMax; c++) {
                                    if (gridRows[r] && gridRows[r][c] !== undefined) {
                                        const val = gridRows[r][c];
                                        const num = parseFloat(String(val).replace(/[^0-9.-]/g, ''));
                                        if (!isNaN(num)) nums.push(num);
                                    }
                                }
                            }
                        }
                    } else {
                        const coord = parseCellCoordinate(part);
                        if (coord && gridRows[coord.r] && gridRows[coord.r][coord.c] !== undefined) {
                            const val = gridRows[coord.r][coord.c];
                            const num = parseFloat(String(val).replace(/[^0-9.-]/g, ''));
                            if (!isNaN(num)) nums.push(num);
                        } else {
                            const directNum = parseFloat(part);
                            if (!isNaN(directNum)) nums.push(directNum);
                        }
                    }
                });

                return nums;
            }

            function updateGridCellValue(rIdx, cIdx, val) {
                if (gridRows[rIdx]) {
                    const strVal = String(val).trim();
                    if (strVal.startsWith('=')) {
                        cellFormulas[`${rIdx}_${cIdx}`] = strVal;
                        const evalResult = evaluateFormula(strVal, rIdx, cIdx);
                        gridRows[rIdx][cIdx] = evalResult;
                    } else {
                        delete cellFormulas[`${rIdx}_${cIdx}`];
                        const cleanNum = parseFloat(String(val).replace(/[^0-9.-]/g, ''));
                        if (!isNaN(cleanNum) && String(val).trim() === String(cleanNum)) {
                            gridRows[rIdx][cIdx] = cleanNum;
                        } else {
                            gridRows[rIdx][cIdx] = val;
                        }
                    }
                }
            }

            /**
             * Merge & Center / Gabung & Pisahkan Sel
             */
            function gabungSelHorizontal() {
                if (lastActiveCell.rIdx < 0 || lastActiveCell.cIdx < 0) {
                    alert('Pilih sel awal yang ingin digabungkan terlebih dahulu.');
                    return;
                }

                const r = lastActiveCell.rIdx;
                const c = lastActiveCell.cIdx;
                const countStr = prompt('Berapa kolom yang ingin digabungkan ke kanan dari sel ini? (Contoh: 2 atau 3):', '2');
                const colsToMerge = parseInt(countStr, 10);

                if (isNaN(colsToMerge) || colsToMerge < 2) return;

                saveHistoryState();
                // Hapus merge sebelumnya pada range ini jika ada
                gridMerges = (gridMerges || []).filter(m => !(m.s.r === r && m.s.c === c));

                gridMerges.push({
                    s: { r: r, c: c },
                    e: { r: r, c: Math.min(c + colsToMerge - 1, gridColsCount - 1) }
                });

                renderDynamicTable();
            }

            function pisahkanSelAktif() {
                if (lastActiveCell.rIdx < 0 || lastActiveCell.cIdx < 0) {
                    alert('Pilih sel yang ingin dipisahkan terlebih dahulu.');
                    return;
                }

                const r = lastActiveCell.rIdx;
                const c = lastActiveCell.cIdx;

                const prevCount = (gridMerges || []).length;
                gridMerges = (gridMerges || []).filter(m => !(r >= m.s.r && r <= m.e.r && c >= m.s.c && c <= m.e.c));

                if (gridMerges.length !== prevCount) {
                    saveHistoryState();
                    renderDynamicTable();
                } else {
                    alert('Sel ini bukan merupakan sel gabungan (merged cell).');
                }
            }

            /**
             * Freeze Panes (Bekukan Header & Kolom No)
             */
            function toggleFreezePanes() {
                isPanesFrozen = !isPanesFrozen;
                const btn = document.getElementById('btnFreezePanes');
                const label = document.getElementById('labelFreezePanes');
                if (btn) {
                    if (isPanesFrozen) {
                        btn.classList.remove('btn-outline-secondary');
                        btn.classList.add('btn-success', 'text-white');
                        if (label) label.textContent = 'Header Dibekukan';
                    } else {
                        btn.classList.remove('btn-success', 'text-white');
                        btn.classList.add('btn-outline-secondary');
                        if (label) label.textContent = 'Bekukan Header';
                    }
                }
                renderDynamicTable();
            }

            /**
             * Auto-Fill / Sequence Numbering (1..N)
             */
            function isiNomorUrutOtomatis() {
                if (gridRows.length <= 1) {
                    alert('Lembar kerja belum memiliki cukup baris untuk penomoran otomatis.');
                    return;
                }

                saveHistoryState();
                let detectedHeaderRowIdx = -1;
                gridRows.forEach((rData, idx) => {
                    if (detectedHeaderRowIdx >= 0) return;
                    const rowStr = rData.join(' ').toLowerCase();
                    if ((rowStr.includes('no') || rowStr.includes('nomor')) &&
                        (rowStr.includes('nama') || rowStr.includes('kode') || rowStr.includes('uraian') || rowStr.includes('alamat'))) {
                        detectedHeaderRowIdx = idx;
                    }
                });

                const startRow = (detectedHeaderRowIdx >= 0) ? detectedHeaderRowIdx + 1 : 1;
                let counter = 1;

                for (let r = startRow; r < gridRows.length; r++) {
                    // Cek jika baris memiliki isi di kolom lain
                    const hasContent = gridRows[r].some((cVal, cIdx) => cIdx > 0 && String(cVal).trim() !== '');
                    if (hasContent) {
                        gridRows[r][0] = counter++;
                    }
                }

                renderDynamicTable();
                alert(`Berhasil memberikan nomor urut otomatis untuk ${counter - 1} baris data!`);
            }

            /**
             * Format Bersyarat (Conditional Formatting)
             */
            function formatBersyarat(tipe) {
                bersihkanFormatBersyarat();

                let matchedCount = 0;
                gridRows.forEach((row, rIdx) => {
                    if (rIdx === 0) return; // Skip header

                    row.forEach((cellVal, cIdx) => {
                        const inputEl = document.getElementById(`cell_${rIdx}_${cIdx}`);
                        if (!inputEl) return;

                        const str = String(cellVal).trim();
                        const num = parseFloat(str.replace(/[^0-9.-]/g, ''));

                        if (tipe === 'terisi_penuh') {
                            if (cIdx === 18 && !isNaN(num) && num >= 100) {
                                inputEl.classList.add('cond-serapan-full');
                                matchedCount++;
                            }
                        } else if (tipe === 'defisit') {
                            if (!isNaN(num) && num < 0) {
                                inputEl.classList.add('cond-defisit');
                                matchedCount++;
                            }
                        } else if (tipe === 'kosong') {
                            if (cIdx < 18 && str === '' && row.some(v => String(v).trim() !== '')) {
                                inputEl.classList.add('cond-kosong');
                                matchedCount++;
                            }
                        }
                    });
                });

                alert(`Format bersyarat diterapkan pada ${matchedCount} sel!`);
            }

            function bersihkanFormatBersyarat() {
                document.querySelectorAll('.excel-cell-input').forEach(el => {
                    el.classList.remove('cond-serapan-full', 'cond-defisit', 'cond-kosong');
                });
            }

            /**
             * Find & Replace Functions (Cari & Ganti)
             */
            function bukaCariGanti(isReplace = false) {
                isReplaceMode = isReplace;
                const panel = document.getElementById('excelFindReplacePanel');
                const label = document.getElementById('findReplaceModeLabel');
                const replaceGroup = document.getElementById('replaceInputGroup');
                const findInput = document.getElementById('findQueryInput');

                if (!panel) return;

                panel.classList.remove('d-none');
                panel.classList.add('d-flex');

                if (isReplace) {
                    if (label) label.textContent = 'Cari & Ganti:';
                    if (replaceGroup) replaceGroup.classList.remove('d-none');
                } else {
                    if (label) label.textContent = 'Cari:';
                    if (replaceGroup) replaceGroup.classList.add('d-none');
                }

                if (findInput) {
                    findInput.focus();
                    findInput.select();
                    jalankanPencarianOtomatis();
                }
            }

            function tutupCariGanti() {
                const panel = document.getElementById('excelFindReplacePanel');
                if (panel) {
                    panel.classList.remove('d-flex');
                    panel.classList.add('d-none');
                }
                // Hapus highlight matched
                document.querySelectorAll('.excel-search-matched, .excel-search-active-matched').forEach(el => {
                    el.classList.remove('excel-search-matched', 'excel-search-active-matched');
                });
                currentFindMatches = [];
                currentMatchIdx = -1;
            }

            function jalankanPencarianOtomatis() {
                const query = (document.getElementById('findQueryInput')?.value || '').toLowerCase().trim();
                const counterBadge = document.getElementById('findMatchCounter');

                document.querySelectorAll('.excel-search-matched, .excel-search-active-matched').forEach(el => {
                    el.classList.remove('excel-search-matched', 'excel-search-active-matched');
                });

                if (!query) {
                    currentFindMatches = [];
                    currentMatchIdx = -1;
                    if (counterBadge) counterBadge.textContent = '0 / 0';
                    return;
                }

                currentFindMatches = [];
                gridRows.forEach((row, rIdx) => {
                    row.forEach((cellVal, cIdx) => {
                        if (String(cellVal).toLowerCase().includes(query)) {
                            currentFindMatches.push({ r: rIdx, c: cIdx });
                            const td = document.getElementById(`cell_${rIdx}_${cIdx}`)?.parentElement;
                            if (td) td.classList.add('excel-search-matched');
                        }
                    });
                });

                if (currentFindMatches.length > 0) {
                    currentMatchIdx = 0;
                    sorotMatchAktif();
                } else {
                    currentMatchIdx = -1;
                }

                if (counterBadge) {
                    counterBadge.textContent = currentFindMatches.length > 0 ? `${currentMatchIdx + 1} / ${currentFindMatches.length}` : '0 / 0';
                }
            }

            function sorotMatchAktif() {
                if (currentMatchIdx < 0 || currentMatchIdx >= currentFindMatches.length) return;
                const match = currentFindMatches[currentMatchIdx];

                document.querySelectorAll('.excel-search-active-matched').forEach(el => el.classList.remove('excel-search-active-matched'));

                const activeInput = document.getElementById(`cell_${match.r}_${match.c}`);
                if (activeInput) {
                    activeInput.parentElement?.classList.add('excel-search-active-matched');
                    activeInput.focus();
                    activeInput.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
                }

                const counterBadge = document.getElementById('findMatchCounter');
                if (counterBadge) {
                    counterBadge.textContent = `${currentMatchIdx + 1} / ${currentFindMatches.length}`;
                }
            }

            function cariBerikutnya() {
                if (currentFindMatches.length === 0) {
                    jalankanPencarianOtomatis();
                    return;
                }
                currentMatchIdx = (currentMatchIdx + 1) % currentFindMatches.length;
                sorotMatchAktif();
            }

            function cariSebelumnya() {
                if (currentFindMatches.length === 0) {
                    jalankanPencarianOtomatis();
                    return;
                }
                currentMatchIdx = (currentMatchIdx - 1 + currentFindMatches.length) % currentFindMatches.length;
                sorotMatchAktif();
            }

            function gantiSelAktif() {
                if (currentMatchIdx < 0 || currentMatchIdx >= currentFindMatches.length) return;
                const match = currentFindMatches[currentMatchIdx];
                const findQuery = document.getElementById('findQueryInput')?.value || '';
                const replaceQuery = document.getElementById('replaceQueryInput')?.value || '';

                saveHistoryState();
                const currentVal = String(gridRows[match.r][match.c] || '');
                const regex = new RegExp(findQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'i');
                const newVal = currentVal.replace(regex, replaceQuery);

                gridRows[match.r][match.c] = newVal;
                const inputEl = document.getElementById(`cell_${match.r}_${match.c}`);
                if (inputEl) inputEl.value = newVal;

                cariBerikutnya();
            }

            function gantiSemuaSel() {
                const findQuery = (document.getElementById('findQueryInput')?.value || '').trim();
                const replaceQuery = document.getElementById('replaceQueryInput')?.value || '';

                if (!findQuery) {
                    alert('Masukkan kata yang ingin diganti.');
                    return;
                }

                if (currentFindMatches.length === 0) {
                    jalankanPencarianOtomatis();
                }

                if (currentFindMatches.length === 0) {
                    alert('Tidak ditemukan data yang cocok.');
                    return;
                }

                saveHistoryState();
                let replacedCount = 0;
                const regex = new RegExp(findQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi');

                gridRows.forEach((row, rIdx) => {
                    row.forEach((cellVal, cIdx) => {
                        const str = String(cellVal || '');
                        if (regex.test(str)) {
                            gridRows[rIdx][cIdx] = str.replace(regex, replaceQuery);
                            replacedCount++;
                        }
                    });
                });

                renderDynamicTable();
                tutupCariGanti();
                alert(`Berhasil mengganti ${replacedCount} data yang cocok!`);
            }

            /**
             * Cetak Lembar Kerja Rapi / Export PDF Langsung (Clean Print View)
             */
            function cetakLembarKerjaExcel() {
                if (gridRows.length === 0) {
                    alert('Lembar kerja masih kosong!');
                    return;
                }

                const printWin = window.open('', '_blank', 'width=1100,height=750');
                if (!printWin) {
                    alert('Popup diblokir browser. Izinkan popup untuk mencetak.');
                    return;
                }

                let rowsHtml = '';
                gridRows.forEach((row, rIdx) => {
                    if (row.every(c => String(c).trim() === '')) return; // Lewati baris kosong total

                    const isHead = (rIdx === 0);
                    let cellsHtml = `<td style="border:1px solid #333; padding:4px 6px; text-align:center; font-weight:bold; background:#eee; font-size:11px;">${rIdx + 1}</td>`;

                    for (let c = 0; c < gridColsCount; c++) {
                        const val = row[c] !== undefined ? row[c] : '';
                        const isNum = !isNaN(parseFloat(String(val).replace(/[^0-9.-]/g, ''))) && /^-?Rp\s*[\d.,]+|^-?[\d.,]+%?$/.test(String(val));
                        const align = isHead ? 'center' : (isNum ? 'right' : 'left');
                        const bg = isHead ? '#f0f0f0' : '#ffffff';
                        const weight = isHead ? 'bold' : 'normal';

                        cellsHtml += `<td style="border:1px solid #444; padding:4px 6px; text-align:${align}; background:${bg}; font-weight:${weight}; font-size:11px;">${escapeHtml(val)}</td>`;
                    }

                    rowsHtml += `<tr>${cellsHtml}</tr>`;
                });

                const printContent = `
                                    <!DOCTYPE html>
                                    <html>
                                    <head>
                                        <title>Cetak Lembar Kerja — ${escapeHtml(activeSheetName)}</title>
                                        <style>
                                            @page { size: landscape; margin: 12mm; }
                                            body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; color: #111; }
                                            .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #107C41; padding-bottom: 8px; }
                                            .header h3 { margin: 0 0 4px 0; font-size: 16px; text-transform: uppercase; color: #107C41; }
                                            .header p { margin: 0; font-size: 11px; color: #555; }
                                            table { width: 100%; border-collapse: collapse; margin-top: 8px; }
                                            @media print {
                                                .no-print { display: none !important; }
                                            }
                                        </style>
                                    </head>
                                    <body>
                                        <div class="header">
                                            <h3>Sistem Pengendalian Anggaran (SIPA) — Lembar Kerja Realisasi</h3>
                                            <p>Dokumen Lembar Kerja: <strong>${escapeHtml(activeSheetName)}</strong> | Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
                                        </div>
                                        <table>
                                            <tbody>
                                                ${rowsHtml}
                                            </tbody>
                                        </table>
                                        <script>
                                            window.onload = function() {
                                                window.print();
                                            };
                                        <\/script>
                                    </body>
                                    </html>
                                `;

                printWin.document.open();
                printWin.document.write(printContent);
                printWin.document.close();
            }

            function tambahBarisSpreadsheet(count = 1) {
                saveHistoryState();
                for (let k = 0; k < count; k++) {
                    const newRow = new Array(gridColsCount).fill('');
                    gridRows.push(newRow);
                }
                renderDynamicTable();
                setTimeout(() => {
                    const container = document.getElementById('dropzoneSpreadsheet');
                    if (container) container.scrollTop = container.scrollHeight;
                }, 50);
            }

            function tambahKolomSpreadsheet() {
                saveHistoryState();
                gridColsCount++;
                gridColWidths.push('85px');
                gridRows.forEach(r => r.push(''));
                renderDynamicTable();
            }

            function duplikasiBarisSpreadsheet(index) {
                if (!gridRows[index]) return;
                saveHistoryState();
                const clone = [...gridRows[index]];
                gridRows.splice(index + 1, 0, clone);
                renderDynamicTable();
            }

            function hapusBarisSpreadsheet(index) {
                saveHistoryState();
                gridRows.splice(index, 1);
                renderDynamicTable();
            }

            function bersihkanTabelSpreadsheet() {
                if (gridRows.length === 0) return;
                if (confirm('Kosongkan seluruh lembar kerja Excel Studio?')) {
                    saveHistoryState();
                    gridRows = [];
                    gridMerges = [];
                    cellFormulas = {};
                    renderDynamicTable();
                    setFormulaPreview('', '');
                }
            }

            function filterGridData(query) {
                activeFilterText = (query || '').toLowerCase().trim();
                renderDynamicTable();
            }

            function setFormulaPreview(cellCoord, valText) {
                const boxCoord = document.getElementById('boxCellCoordinate');
                const inputPreview = document.getElementById('inputFormulaPreview');
                if (boxCoord) boxCoord.textContent = cellCoord || '--';
                if (inputPreview) inputPreview.value = valText !== undefined ? valText : '';
            }

            function updateDimensiStats(rows, cols, totalSum) {
                const badgeDimensi = document.getElementById('badgeTotalDimensi');
                const badgeNominal = document.getElementById('badgeTotalNominal');

                if (badgeDimensi) badgeDimensi.textContent = `${rows} Baris × ${cols} Kolom`;
                if (badgeNominal) badgeNominal.textContent = 'Rp ' + Number(totalSum || 0).toLocaleString('id-ID');
            }

            function exportGridKeXlsx() {
                if (gridRows.length === 0) {
                    alert('Tabel lembar kerja masih kosong!');
                    return;
                }

                const wb = XLSX.utils.book_new();

                // Export semua sheet jika ada multi-sheet
                const sheetNames = Object.keys(workbookSheets);
                if (sheetNames.length > 0) {
                    sheetNames.forEach(sName => {
                        const sData = (sName === activeSheetName) ? gridRows : workbookSheets[sName].rows;
                        const ws = XLSX.utils.aoa_to_sheet(sData);

                        // Set lebar kolom dari state
                        const colWidths = (sName === activeSheetName) ? gridColWidths : workbookSheets[sName].widths;
                        if (colWidths && colWidths.length > 0) {
                            ws['!cols'] = colWidths.map(w => {
                                const px = parseInt(String(w).replace('px', '')) || 85;
                                return { wch: Math.round(px / 8) }; // konversi px ke karakter
                            });
                        }

                        if (workbookSheets[sName].merges && workbookSheets[sName].merges.length > 0) {
                            ws['!merges'] = workbookSheets[sName].merges;
                        }

                        // Nama sheet max 31 karakter, tanpa karakter ilegal
                        const safeSheetName = sName.substring(0, 31).replace(/[\\\/\?\*\[\]:]/g, '_');
                        XLSX.utils.book_append_sheet(wb, ws, safeSheetName);
                    });
                } else {
                    const ws = XLSX.utils.aoa_to_sheet(gridRows);
                    if (gridMerges && gridMerges.length > 0) {
                        ws['!merges'] = gridMerges;
                    }
                    XLSX.utils.book_append_sheet(wb, ws, 'Lembar_Kerja');
                }

                // Nama file dinamis berdasarkan sheet aktif
                const safeFileName = activeSheetName.replace(/[^a-zA-Z0-9_\-]/g, '_').substring(0, 50);
                const fileName = `Export_${safeFileName}_${new Date().toISOString().slice(0, 10)}.xlsx`;
                downloadWorkbookAs(wb, fileName);
            }

            function toggleExcelFullscreen() {
                const dialog = document.getElementById('dialogExcelStudio');
                const icon = document.getElementById('ikonFullscreen');
                if (!dialog) return;

                isExcelFullscreen = !isExcelFullscreen;
                if (isExcelFullscreen) {
                    dialog.classList.remove('modal-xl');
                    dialog.classList.add('modal-fullscreen');
                    if (icon) icon.className = 'bi bi-fullscreen-exit';
                } else {
                    dialog.classList.remove('modal-fullscreen');
                    dialog.classList.add('modal-xl');
                    if (icon) icon.className = 'bi bi-arrows-fullscreen';
                }
            }

            function tempelDariClipboard() {
                navigator.clipboard?.readText().then(text => {
                    if (!text) {
                        alert('Clipboard kosong! Salin (Ctrl+C) data tabel dari Excel terlebih dahulu.');
                        return;
                    }

                    saveHistoryState();
                    const lines = text.trim().split(/\r\n|\n/);
                    const parsedRows = lines.map(line => line.split('\t'));

                    if (parsedRows.length > 0) {
                        const maxColsInClip = Math.max(...parsedRows.map(r => r.length));
                        if (maxColsInClip > gridColsCount) {
                            gridColsCount = maxColsInClip;
                        }

                        parsedRows.forEach(pRow => {
                            const rowData = new Array(gridColsCount).fill('');
                            pRow.forEach((cell, idx) => {
                                if (idx < gridColsCount) rowData[idx] = cell;
                            });
                            gridRows.push(rowData);
                        });

                        renderDynamicTable();
                        alert(`Berhasil menempelkan ${parsedRows.length} baris data dari clipboard!`);
                    }
                }).catch(err => {
                    alert('Izin akses clipboard diperlukan. Silakan gunakan Ctrl+V langsung pada kolom.');
                });
            }

            function simpanMassalSpreadsheet() {
                if (gridRows.length === 0) {
                    alert('Lembar kerja masih kosong!');
                    return;
                }

                // Sembunyikan alert pagu sebelumnya
                const paguBanner = document.getElementById('paguAlertBanner');
                if (paguBanner) paguBanner.classList.add('d-none');

                // Buat peta Kode Rekening -> Kode Sub Kegiatan dari Master Data
                const rekToSubMap = {};
                if (typeof MASTER_SUB_REKENING !== 'undefined' && Array.isArray(MASTER_SUB_REKENING)) {
                    MASTER_SUB_REKENING.forEach(sub => {
                        if (sub.rekening && Array.isArray(sub.rekening)) {
                            sub.rekening.forEach(rek => {
                                rekToSubMap[rek.kode] = sub.kode;
                            });
                        }
                    });
                }

                let transaksiPayload = [];
                const headerRow = gridRows[0] || [];
                const headerStr = headerRow.map(c => String(c).toLowerCase()).join(' ');

                const hasDpaStructure = gridRows.some(r => r.some(c => String(c).includes('[SUB KEGIATAN]') || String(c).includes('[PROGRAM]')));
                const isExplicitSpj = isSpjEditMode || headerStr.includes('spj') || (headerStr.includes('nomor') && headerStr.includes('uraian') && headerStr.includes('jumlah'));

                if (isExplicitSpj) {
                    // ===== 1. MODE SPJ (Format Tabel SPJ Transaksi) =====
                    let idxSpj = -1, idxTgl = -1, idxSub = -1, idxRek = -1, idxUraian = -1, idxJumlah = -1, idxVendor = -1, idxCatatan = -1;

                    headerRow.forEach((col, cIdx) => {
                        const h = String(col).toLowerCase().trim();
                        if (h.includes('spj') || h.includes('bukti') || h.includes('kuitansi')) idxSpj = cIdx;
                        else if (h.includes('tgl') || h.includes('tanggal') || h.includes('date')) idxTgl = cIdx;
                        else if (h.includes('sub') || (h.includes('kegiatan') && !h.includes('rekening'))) idxSub = cIdx;
                        else if (h.includes('rek') || h.includes('akun') || h.includes('kode')) idxRek = cIdx;
                        else if (h.includes('uraian') || h.includes('keperluan') || h.includes('rincian')) idxUraian = cIdx;
                        else if (h.includes('jumlah') || h.includes('nominal') || h.includes('total') || h.includes('rp') || h.includes('pengeluaran')) idxJumlah = cIdx;
                        else if (h.includes('vendor') || h.includes('penerima') || h.includes('rekanan') || h.includes('pihak ketiga')) idxVendor = cIdx;
                        else if (h.includes('catatan') || h.includes('ket')) idxCatatan = cIdx;
                    });

                    // Jika kolom tidak terdeteksi dari header, gunakan posisi default SPJ standar
                    if (idxRek === -1 && gridColsCount >= 8) idxRek = 3;
                    if (idxJumlah === -1 && gridColsCount >= 8) idxJumlah = 5;
                    if (idxUraian === -1 && gridColsCount >= 8) idxUraian = 4;
                    if (idxSpj === -1 && gridColsCount >= 8) idxSpj = 0;
                    if (idxTgl === -1 && gridColsCount >= 8) idxTgl = 1;
                    if (idxSub === -1 && gridColsCount >= 8) idxSub = 2;
                    if (idxVendor === -1 && gridColsCount >= 8) idxVendor = 6;
                    if (idxCatatan === -1 && gridColsCount >= 8) idxCatatan = 7;

                    for (let r = 1; r < gridRows.length; r++) {
                        const row = gridRows[r];
                        if (!row || row.every(c => String(c).trim() === '')) continue;

                        const nomorSpj = idxSpj >= 0 ? String(row[idxSpj] || '').trim() : '';
                        const tanggal = idxTgl >= 0 ? String(row[idxTgl] || '').trim() : '';
                        let kodeSub = idxSub >= 0 ? String(row[idxSub] || '').trim() : '';
                        let kodeRek = idxRek >= 0 ? String(row[idxRek] || '').trim() : '';
                        const uraian = idxUraian >= 0 ? String(row[idxUraian] || '').trim() : '';
                        let rawJ = idxJumlah >= 0 ? String(row[idxJumlah] || '0').trim() : '0';
                        rawJ = rawJ.replace(/\.(00|0)$/, '').replace(/,[0-9]{1,2}$/, '');
                        const jumlah = parseFloat(rawJ.replace(/[^0-9]/g, '')) || 0;
                        const vendor = idxVendor >= 0 ? String(row[idxVendor] || '').trim() : '';
                        const catatan = idxCatatan >= 0 ? String(row[idxCatatan] || '').trim() : '';

                        // VALIDASI KETAT: Baris harus memiliki Kode Rekening Belanja APBD asli (5.x) dan Nominal > 0
                        if (!kodeRek || (!kodeRek.startsWith('5.') && !rekToSubMap[kodeRek])) continue;
                        if (jumlah <= 0) continue;
                        if (!nomorSpj && !uraian) continue;

                        if (!kodeSub) kodeSub = rekToSubMap[kodeRek] || '';

                        transaksiPayload.push({
                            nomor_spj: nomorSpj || `SPJ-${kodeRek.replace(/[^a-zA-Z0-9]/g, '')}-${String(r).padStart(3, '0')}`,
                            tanggal: tanggal || new Date().toISOString().split('T')[0],
                            kode_sub: kodeSub,
                            kode_rek: kodeRek,
                            uraian: uraian || 'Realisasi Belanja SPJ',
                            jumlah: jumlah,
                            vendor: vendor,
                            catatan: catatan || `Di-import dari ${currentUploadedFileName}`
                        });
                    }
                } else if (hasDpaStructure) {
                    // ===== 2. MODE DPA MULTI-KOLOM (19 Kolom Hierarki DPA) =====
                    let currentSubKode = '';

                    for (let r = 1; r < gridRows.length; r++) {
                        const row = gridRows[r];
                        if (!row || row.every(c => String(c).trim() === '')) continue;

                        const colKode = String(row[1] || '').trim();
                        const colUraian = String(row[2] || '').trim();

                        if (colUraian.includes('[SUB KEGIATAN]') || (colKode.split('.').length >= 5 && !colKode.startsWith('5.'))) {
                            currentSubKode = colKode;
                            continue;
                        }

                        if (colUraian.includes('[PROGRAM]') || colUraian.includes('[KEGIATAN]')) continue;
                        if (!colKode || (!colKode.startsWith('5.') && !rekToSubMap[colKode])) continue;

                        const kodeRek = colKode;
                        const kodeSub = currentSubKode || rekToSubMap[kodeRek] || '';
                        const uraianClean = colUraian.replace(/^[\s\uFEFF\xA0]+/, '') || 'Realisasi Belanja DPA';

                        let hasMonthlyValues = false;
                        const namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

                        for (let m = 1; m <= 12; m++) {
                            const rawVal = String(row[3 + m] || '0').replace(/[^0-9.]/g, '');
                            const mVal = parseFloat(rawVal) || 0;

                            if (mVal > 0) {
                                hasMonthlyValues = true;
                                const blnPad = String(m).padStart(2, '0');
                                const thnStr = '{{ $tahunAktif?->tahun ?? date("Y") }}';
                                transaksiPayload.push({
                                    nomor_spj: `DPA-${kodeRek.replace(/[^a-zA-Z0-9]/g, '')}-B${blnPad}`,
                                    tanggal: `${thnStr}-${blnPad}-28`,
                                    kode_sub: kodeSub,
                                    kode_rek: kodeRek,
                                    uraian: `${uraianClean} (${namaBulan[m - 1]} ${thnStr})`,
                                    jumlah: mVal,
                                    vendor: '',
                                    catatan: `Realisasi ${namaBulan[m - 1]} via Excel Studio`
                                });
                            }
                        }

                        if (!hasMonthlyValues) {
                            const totalRaw = String(row[16] || row[3] || '0').replace(/[^0-9.]/g, '');
                            const totalVal = parseFloat(totalRaw) || 0;

                            if (totalVal > 0) {
                                transaksiPayload.push({
                                    nomor_spj: `DPA-${kodeRek.replace(/[^a-zA-Z0-9]/g, '')}-R${r}`,
                                    tanggal: new Date().toISOString().split('T')[0],
                                    kode_sub: kodeSub,
                                    kode_rek: kodeRek,
                                    uraian: uraianClean,
                                    jumlah: totalVal,
                                    vendor: '',
                                    catatan: 'Realisasi Total via Excel Studio'
                                });
                            }
                        }
                    }
                }

                if (transaksiPayload.length === 0) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Bukan Berkas Transaksi Keuangan (SPJ / DPA)',
                            html: `
                                                <div class="text-start p-3 bg-light rounded-3 border small">
                                                    <p class="mb-2 text-danger fw-bold"><i class="bi bi-shield-exclamation me-1"></i>Penyimpanan ke Pembukuan Kas SPJ Dibatalkan</p>
                                                    <p class="mb-2">Berkas <strong>"${escapeHtml(currentUploadedFileName)}"</strong> tidak terdeteksi memiliki kolom <strong>Kode Rekening Belanja APBD (5.x.xx...)</strong> dan <strong>Nominal Pengeluaran Kas</strong> yang valid.</p>
                                                    <p class="mb-0 text-muted">Sistem SIPA menjaga ketat akurasi kas daerah dan <strong>tidak akan mengarang/membuat otomatis</strong> transaksi atau nomor SPJ fiktif untuk berkas non-keuangan (seperti data siswa/mitra magang, presensi, atau daftar nama).</p>
                                                </div>
                                                <p class="mt-3 mb-0 small text-muted">Anda tetap dapat menggunakan lembar kerja Studio ini untuk mengedit, menyusun rumus, dan mengunduh (*Export*) file tanpa mengubah data keuangan sistem.</p>
                                            `,
                            confirmButtonColor: '#107C41',
                            confirmButtonText: 'Mengerti & Tutup'
                        });
                    } else {
                        alert('Berkas ini tidak berisi transaksi keuangan APBD (Kode Rekening 5.x & Nominal). Sistem tidak dapat menyimpannya ke Buku Kas SPJ.');
                    }
                    return;
                }

                // Validasi duplikat No. SPJ di frontend
                const spjNums = transaksiPayload.map(t => t.nomor_spj);
                const duplicates = spjNums.filter((item, idx) => spjNums.indexOf(item) !== idx);
                if (duplicates.length > 0) {
                    // Otomatis buat unik jika duplikat
                    const seen = {};
                    transaksiPayload.forEach((t, idx) => {
                        if (seen[t.nomor_spj]) {
                            t.nomor_spj = `${t.nomor_spj}-${idx + 1}`;
                        }
                        seen[t.nomor_spj] = true;
                    });
                }

                const btn = document.getElementById('btnSimpanMassal');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan ' + transaksiPayload.length + ' transaksi...';

                // Sertakan seluruh struktur lembar kerja asli (workbook JSON) agar dapat dibuka & diedit kembali kapan saja
                const workbookPayload = {
                    sheets: workbookSheets,
                    activeSheet: activeSheetName,
                    merges: gridMerges,
                    formulas: cellFormulas,
                    widths: gridColWidths
                };

                fetch("{{ route('realisasi-keuangan.simpan-massal') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        transaksi: transaksiPayload,
                        nama_file: currentUploadedFileName,
                        ukuran_bytes: currentUploadedFileSize,
                        tipe_format: hasDpaStructure ? 'DPA_MULTI_KOLOM' : (isExplicitSpj ? 'SPJ' : 'BERKAS_KUSTOM'),
                        workbook_json: JSON.stringify(workbookPayload)
                    })
                })
                    .then(res => res.json())
                    .then(data => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-cloud-arrow-up-fill fs-6"></i> <span>Simpan Perubahan ke Sistem</span>';

                        if (data.status === 'sukses') {
                            // Perbarui status badge di Title Bar
                            const badgeStatus = document.getElementById('badgeStatusBerkas');
                            if (badgeStatus) {
                                badgeStatus.textContent = 'TERSIMPAN KE DATABASE';
                                badgeStatus.className = 'badge bg-white text-success font-monospace px-1.5 py-0.5';
                            }
                            const infoUkuran = document.getElementById('infoUkuranDanBarisBerkas');
                            if (infoUkuran) {
                                infoUkuran.textContent = `Tersimpan: ${data.saved} SPJ • ${data.total_formatted || ''}`;
                            }

                            // Segarkan riwayat berkas
                            muatDaftarBerkasRiwayat();

                            // Tampilkan dialog konfirmasi interaktif & informatif dengan SweetAlert2
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil Disimpan ke Sistem SIPA!',
                                    html: `
                                                    <div class="text-start p-3 bg-light rounded-3 border small">
                                                        <div class="mb-1.5"><i class="bi bi-file-earmark-excel-fill text-success me-1"></i><strong>Nama Berkas:</strong> <span class="font-monospace text-dark">${escapeHtml(data.nama_file)}</span></div>
                                                        <div class="mb-1.5"><i class="bi bi-check-circle-fill text-primary me-1"></i><strong>Transaksi Tersimpan:</strong> <span class="text-success fw-bold">${data.saved} Transaksi SPJ</span></div>
                                                        <div class="mb-1.5"><i class="bi bi-cash-stack text-success me-1"></i><strong>Total Realisasi:</strong> <span class="text-success fw-bold font-monospace">${data.total_formatted || 'Rp 0'}</span></div>
                                                        ${data.skipped > 0 ? `<div class="mt-2 text-warning"><i class="bi bi-exclamation-triangle-fill me-1"></i><strong>${data.skipped} baris dilewati</strong> (pagu rekening tidak mencukupi / kode tidak valid).</div>` : ''}
                                                    </div>
                                                    <p class="mt-3 mb-0 small text-muted">Data otomatis tercatat di Buku Kas Umum dan siap difilter berdasarkan nama berkas. Seluruh berkas juga tersimpan di tab <strong>Riwayat Berkas Excel</strong> untuk diedit kembali kapan saja.</p>
                                                `,
                                    showCancelButton: true,
                                    confirmButtonColor: '#107C41',
                                    cancelButtonColor: '#4B5563',
                                    confirmButtonText: '🔄 Muat Ulang Halaman & Lihat Data',
                                    cancelButtonText: 'Tetap di Excel Studio'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload();
                                    }
                                });
                            } else {
                                alert(`✅ Berhasil menyimpan ${data.saved} transaksi SPJ dari berkas ${data.nama_file}!`);
                            }
                        } else {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Menyimpan',
                                    text: data.pesan || 'Terjadi kesalahan saat menyimpan data.'
                                });
                            } else {
                                alert('Gagal menyimpan: ' + (data.pesan || 'Terjadi kesalahan server.'));
                            }
                        }
                    })
                    .catch(err => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-cloud-arrow-up-fill fs-6"></i> <span>Simpan Perubahan ke Sistem</span>';
                        console.error('Save error:', err);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan Jaringan',
                                text: 'Terjadi kesalahan jaringan saat menyimpan. Coba lagi atau periksa koneksi internet.'
                            });
                        } else {
                            alert('Terjadi kesalahan jaringan saat menyimpan. Coba lagi atau periksa koneksi internet.');
                        }
                    });
            }

            /**
             * Muat Ulang Daftar Berkas Riwayat Excel dari Database
             */
            function muatDaftarBerkasRiwayat() {
                fetch("{{ route('realisasi-keuangan.daftar-berkas-excel') }}")
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'sukses') {
                            const tbody = document.getElementById('tbodyRiwayatBerkasExcel');
                            const counter = document.getElementById('counterBerkasSaved');
                            if (counter) counter.textContent = data.daftar.length;

                            if (!tbody) return;

                            if (data.daftar.length === 0) {
                                tbody.innerHTML = `
                                                    <tr>
                                                        <td colspan="7" class="text-center py-3 text-muted">Belum ada dokumen Excel yang tersimpan di sistem. Unggah file baru melalui tab "Berkas & Data" atau simpan lembar kerja aktif.</td>
                                                    </tr>
                                                `;
                                return;
                            }

                            tbody.innerHTML = data.daftar.map(doc => `
                                                <tr class="cursor-pointer hover-bg-light" onclick="if(!event.target.closest('button')) bukaBerkasExcelTersimpan(${doc.id})" title="Klik untuk membuka file ${escapeHtml(doc.nama_file)} di Excel Studio">
                                                    <td class="fw-bold text-dark text-nowrap">
                                                        <i class="bi bi-file-earmark-excel-fill text-success me-1"></i>
                                                        ${escapeHtml(doc.nama_file)}
                                                    </td>
                                                    <td><span class="badge bg-light text-dark border">${escapeHtml(doc.tipe_format)}</span></td>
                                                    <td class="text-muted font-monospace">${doc.ukuran_formatted}</td>
                                                    <td class="text-center font-monospace text-primary fw-semibold">${doc.jumlah_transaksi} SPJ</td>
                                                    <td class="text-end font-monospace text-success fw-bold">${doc.total_formatted}</td>
                                                    <td class="text-muted text-nowrap">${doc.dibuat_pada}</td>
                                                    <td class="text-center text-nowrap" onclick="event.stopPropagation()">
                                                        <button type="button" class="btn btn-success btn-sm py-0 px-2 fw-semibold" onclick="bukaBerkasExcelTersimpan(${doc.id})" title="Buka dan lanjutkan edit di Excel Studio" style="font-size:0.72rem;">
                                                            <i class="bi bi-pencil-square me-1"></i> Buka & Edit
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1.5 ms-1" onclick="hapusBerkasExcelTersimpan(${doc.id}, '${escapeHtml(doc.nama_file)}')" title="Hapus Berkas" style="font-size:0.72rem;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            `).join('');
                        }
                    })
                    .catch(err => console.error('Gagal memuat riwayat berkas:', err));
            }

            /**
             * Buka Kembali Berkas Excel Tersimpan ke Dalam Grid Excel Studio untuk Diedit
             */
            function bukaBerkasExcelTersimpan(docId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Memuat Berkas Excel...',
                        text: 'Mengambil seluruh lembar kerja dari database.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                }

                fetch("{{ url('realisasi-keuangan/ambil-berkas-excel') }}/" + docId)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'sukses') {
                            saveHistoryState();

                            // Parsing workbook JSON secara aman (mendukung string, double-string, atau object)
                            let wbData = {};
                            try {
                                if (typeof data.workbook_json === 'string' && data.workbook_json.trim() !== '') {
                                    wbData = JSON.parse(data.workbook_json);
                                    if (typeof wbData === 'string') {
                                        wbData = JSON.parse(wbData);
                                    }
                                } else if (typeof data.workbook_json === 'object' && data.workbook_json !== null) {
                                    wbData = data.workbook_json;
                                }
                            } catch (e) {
                                console.warn('Gagal parse workbook_json, beralih ke rekonstruksi data transaksi:', e);
                                wbData = {};
                            }

                            if (wbData && wbData.sheets && Object.keys(wbData.sheets).length > 0) {
                                workbookSheets = wbData.sheets;
                                activeSheetName = wbData.activeSheet || Object.keys(wbData.sheets)[0];
                                const activeSheetObj = workbookSheets[activeSheetName] || Object.values(workbookSheets)[0];
                                gridRows = activeSheetObj.rows || [];
                                gridColsCount = activeSheetObj.cols || (gridRows[0] ? gridRows[0].length : 26);
                                gridColWidths = activeSheetObj.widths || wbData.widths || [];
                                gridMerges = activeSheetObj.merges || wbData.merges || [];
                                cellFormulas = wbData.formulas || {};
                            } else if (data.transaksi && data.transaksi.length > 0) {
                                // Fallback Pintar: Rekonstruksi grid dari daftar transaksi SPJ yang tersimpan
                                isSpjEditMode = true;
                                const headers = ['No. SPJ', 'Tanggal', 'Kode Sub Kegiatan', 'Kode Rekening', 'Uraian / Keperluan', 'Jumlah (Rp)', 'Penerima / Vendor', 'Catatan'];
                                gridRows = [
                                    headers,
                                    ...data.transaksi.map(t => [
                                        t.nomor_spj,
                                        t.tanggal,
                                        t.kode_sub,
                                        t.kode_rek,
                                        t.uraian,
                                        t.jumlah,
                                        t.vendor,
                                        t.catatan
                                    ])
                                ];
                                while (gridRows.length < 50) {
                                    gridRows.push(new Array(8).fill(''));
                                }
                                gridColsCount = 26;
                                gridColWidths = ['180px', '110px', '160px', '160px', '280px', '150px', '180px', '200px'];
                                while (gridColWidths.length < gridColsCount) gridColWidths.push('85px');
                                gridMerges = [];
                                cellFormulas = {};
                                activeSheetName = data.nama_file || 'Data_Transaksi';
                                workbookSheets = {
                                    [activeSheetName]: {
                                        rows: gridRows,
                                        cols: gridColsCount,
                                        widths: gridColWidths,
                                        merges: [],
                                        fileRows: data.transaksi.length + 1,
                                        fileCols: 8
                                    }
                                };
                            }

                            currentUploadedFileName = data.nama_file;
                            currentUploadedFileSize = 0;
                            currentDocId = data.id;
                            isOriginalUploadedFile = true;

                            // Perbarui Title Bar
                            const labelName = document.getElementById('labelNamaBerkasExcel');
                            if (labelName) labelName.textContent = data.nama_file;
                            const badgeStatus = document.getElementById('badgeStatusBerkas');
                            if (badgeStatus) {
                                badgeStatus.textContent = 'DIBUKA DARI DATABASE';
                                badgeStatus.className = 'badge bg-white text-info font-monospace px-1.5 py-0.5';
                            }
                            const infoUkuran = document.getElementById('infoUkuranDanBarisBerkas');
                            if (infoUkuran) {
                                infoUkuran.textContent = `Tersimpan • ${data.jumlah_transaksi} Transaksi • Rp ${(data.total_nominal || 0).toLocaleString('id-ID')}`;
                            }

                            renderSheetTabs();
                            renderDynamicTable();

                            // Buka modal Excel Studio jika belum terbuka
                            const modalEl = document.getElementById('modalImporSPJ');
                            if (modalEl && !modalEl.classList.contains('show')) {
                                bootstrap.Modal.getOrCreateInstance(modalEl).show();
                            }

                            // Otomatis pindah ke tab 'Beranda & Format Sel'
                            const tabFormatBtn = document.getElementById('tab-format-btn');
                            if (tabFormatBtn) {
                                bootstrap.Tab.getOrCreateInstance(tabFormatBtn).show();
                            }

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berkas Berhasil Dibuka!',
                                    html: `<strong>${escapeHtml(data.nama_file)}</strong><br><small class="text-muted">Seluruh baris dan data telah dimuat ke lembar kerja Studio. Anda dapat langsung mengedit dan menyimpannya kembali.</small>`,
                                    timer: 1800,
                                    showConfirmButton: false
                                });
                            }
                        } else {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({ icon: 'error', title: 'Gagal Memuat Berkas', text: data.pesan || 'Berkas tidak ditemukan.' });
                            } else {
                                alert('Gagal memuat berkas.');
                            }
                        }
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Kesalahan Sistem', text: 'Tidak dapat mengambil data berkas. Periksa koneksi jaringan.' });
                        } else {
                            alert('Kesalahan jaringan saat memuat berkas.');
                        }
                    });
            }

            /**
             * Hapus Berkas Excel Tersimpan
             */
            function hapusBerkasExcelTersimpan(docId, namaFile) {
                const doDelete = () => {
                    fetch("{{ url('realisasi-keuangan/hapus-berkas-excel') }}/" + docId, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'sukses') {
                                muatDaftarBerkasRiwayat();
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({ icon: 'success', title: 'Terhapus!', text: data.pesan, timer: 2000, showConfirmButton: false });
                                }
                            } else {
                                alert('Gagal menghapus berkas: ' + (data.pesan || ''));
                            }
                        })
                        .catch(err => console.error('Delete error:', err));
                };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hapus Berkas Ini?',
                        html: `Apakah Anda yakin ingin menghapus berkas <strong>${escapeHtml(namaFile)}</strong> dari riwayat?`,
                        showCancelButton: true,
                        confirmButtonColor: '#DC2626',
                        cancelButtonColor: '#4B5563',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then(result => {
                        if (result.isConfirmed) doDelete();
                    });
                } else {
                    if (confirm(`Hapus berkas ${namaFile}?`)) doDelete();
                }
            }

            function escapeHtml(string) {
                return String(string || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }
        </script>
    @endpush
@endsection