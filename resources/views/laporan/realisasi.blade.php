@extends('layouts.app')

@section('judul', 'Laporan Realisasi Anggaran DPA')
@section('judul-laporan-cetak', 'LAPORAN REKAPITULASI REALISASI ANGGARAN DPA')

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
                    <i data-lucide="file-check-2" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Laporan Realisasi</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Laporan Realisasi DPA TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Rekapitulasi komprehensif penyerapan belanja berbasis hierarki Program, Kegiatan, Sub Kegiatan, dan Rekening Belanja
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('laporan.realisasi.export-excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Excel</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards (4 Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-4">
            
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
                        Murni {{ $tahunAktif?->tahun ?? date('Y') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Pagu Anggaran DPA Bidang Aptika</span>
                </div>
            </div>

            <!-- Card 2: Total Realisasi (SPJ) -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Realisasi Kas SPJ</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Belanja Sah
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                    <span>Bukti SPJ terverifikasi bendahara</span>
                </div>
            </div>

            <!-- Card 3: Sisa Anggaran -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-amber-50/30 border border-slate-100 hover:border-amber-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i data-lucide="piggy-bank" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Sisa Pagu Belanja</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                        Saldo
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalSisa ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Saldo kas anggaran yang belum terserap</span>
                </div>
            </div>

            <!-- Card 4: Persentase Serapan -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                            <i data-lucide="percent" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Persentase Serapan</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $totalPersen >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($totalPersen >= 40 ? 'bg-blue-50 text-[#1d4ed8] border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                        {{ $totalPersen >= 75 ? 'Optimal' : ($totalPersen >= 40 ? 'Moderat' : 'Perlu Dorongan') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black {{ $totalPersen >= 75 ? 'text-emerald-700' : ($totalPersen >= 40 ? 'text-[#1d4ed8]' : 'text-amber-700') }} tracking-tight font-tabular">
                    {{ $totalPersen }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Rasio penyerapan total thd DPA</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TABEL MATRIKS HIERARKI REALISASI BERJENJANG                           -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="diagram-3" class="w-4.5 h-4.5" style="display:none;"></i>
                    <i data-lucide="layers" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Matriks Realisasi Anggaran Berjenjang
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                        Rincian terintegrasi dari tingkat Program, Kegiatan, Sub Kegiatan hingga Rekening Belanja
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200 self-start sm:self-auto no-print">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Bidang Aplikasi Informatika (Aptika)</span>
            </span>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" style="font-size:0.83rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 150px;">Kode Akun / Rekening</th>
                        <th>Uraian Hierarki Anggaran</th>
                        <th class="text-end" style="width: 150px;">Pagu (Rp)</th>
                        <th class="text-end" style="width: 150px;">Realisasi SPJ (Rp)</th>
                        <th class="text-end" style="width: 150px;">Sisa Pagu (Rp)</th>
                        <th class="text-center" style="width: 100px;">% Serap</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programList as $p)
                    {{-- Level 1: Program --}}
                    <tr class="font-bold bg-blue-50/70 border-b border-blue-100">
                        <td class="font-mono text-xs font-black text-[#1d4ed8] text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-100/70 text-[#1d4ed8] border border-blue-200">
                                {{ $p->kode }}
                            </span>
                        </td>
                        <td class="text-[#1d4ed8]">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="layers" class="w-4 h-4 shrink-0 text-[#1d4ed8]"></i>
                                <span class="text-xs tracking-tight uppercase">PROGRAM: {{ $p->nama }}</span>
                            </div>
                        </td>
                        <td class="text-end font-mono font-bold text-slate-900 text-nowrap">Rp {{ number_format($p->pagu ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono font-bold text-emerald-700 text-nowrap">Rp {{ number_format($p->realisasi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono font-bold text-slate-700 text-nowrap">Rp {{ number_format($p->sisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center font-mono text-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-black bg-[#1d4ed8] text-white">
                                {{ $p->persen }}%
                            </span>
                        </td>
                    </tr>

                    @foreach($p->kegiatan as $k)
                    {{-- Level 2: Kegiatan --}}
                    <tr class="font-semibold bg-slate-50/80 border-b border-slate-100">
                        <td class="ps-3 font-mono text-xs text-slate-700 text-nowrap">{{ $k->kode }}</td>
                        <td class="ps-3 text-slate-800">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="folder-git-2" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                                <span class="text-xs">KEGIATAN: {{ $k->nama }}</span>
                            </div>
                        </td>
                        <td class="text-end font-mono font-bold text-slate-800 text-nowrap">Rp {{ number_format($k->pagu ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono font-bold text-emerald-700 text-nowrap">Rp {{ number_format($k->realisasi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono text-slate-600 text-nowrap">Rp {{ number_format($k->sisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center font-mono text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-200 text-slate-800">
                                {{ $k->persen }}%
                            </span>
                        </td>
                    </tr>

                    @foreach($k->subKegiatan as $s)
                    {{-- Level 3: Sub Kegiatan --}}
                    <tr class="font-medium bg-white hover:bg-slate-50/50">
                        <td class="ps-5 font-mono text-xs text-slate-600 text-nowrap">{{ $s->kode }}</td>
                        <td class="ps-5 text-slate-900">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="folder-tree" class="w-3.5 h-3.5 text-[#1d4ed8] shrink-0"></i>
                                <span class="text-xs font-semibold">{{ $s->nama }}</span>
                            </div>
                        </td>
                        <td class="text-end font-mono font-semibold text-slate-800 text-nowrap">Rp {{ number_format($s->pagu ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono font-bold text-emerald-700 text-nowrap">Rp {{ number_format($s->realisasi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono text-slate-600 text-nowrap">Rp {{ number_format($s->sisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center font-mono text-nowrap">
                            @php
                                $badgeSub = match(true) {
                                    $s->persen >= 75 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    $s->persen >= 40 => 'bg-blue-50 text-[#1d4ed8] border-blue-200',
                                    default          => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $badgeSub }}">
                                {{ $s->persen }}%
                            </span>
                        </td>
                    </tr>

                    @foreach($s->rekeningBelanja as $r)
                    {{-- Level 4: Rekening Belanja --}}
                    <tr class="text-slate-600 hover:bg-slate-50/70" style="font-size: 0.80rem;">
                        <td class="ps-7 font-mono text-[11px] text-slate-400 text-nowrap">{{ $r->kode }}</td>
                        <td class="ps-7">
                            <div class="flex items-center gap-1.5">
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-700 text-xs">{{ $r->nama }}</span>
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                    {{ $r->jenis_belanja }}
                                </span>
                            </div>
                        </td>
                        <td class="text-end font-mono text-slate-600 text-nowrap">Rp {{ number_format($r->pagu ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono text-emerald-700 font-semibold text-nowrap">Rp {{ number_format($r->realisasi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-mono text-slate-500 text-nowrap">Rp {{ number_format($r->sisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center font-mono text-slate-500 text-nowrap text-[11px]">{{ $r->persen }}%</td>
                    </tr>
                    @endforeach

                    @endforeach
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                <i data-lucide="layers" class="w-6 h-6"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-600">Belum Ada Data Hierarki Anggaran</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-900 text-white font-mono text-nowrap font-bold">
                    <tr>
                        <td colspan="2" class="text-uppercase text-center py-3 text-xs tracking-wider text-slate-200">
                            TOTAL KESELURUHAN ANGGARAN DPA
                        </td>
                        <td class="text-end py-3 text-white text-xs">Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-emerald-400 text-xs">Rp {{ number_format($totalRealisasi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-slate-300 text-xs">Rp {{ number_format($totalSisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center py-3 text-white text-xs font-black">{{ $totalPersen }}%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Blok Tanda Tangan Cetak --}}
    <div class="d-none d-print-block mt-8">
        <div class="row text-center">
            <div class="col-6">
                <p class="mb-1 text-xs text-slate-600">Mengetahui,</p>
                <p class="font-bold text-xs mb-16 text-slate-900">Pengguna Anggaran / Kepala Dinas</p>
                <p class="font-bold text-xs underline mb-0 text-slate-900">SAMUEL, S.E., M.Si.</p>
                <p class="text-[11px] text-slate-500 mb-0">NIP. 19710815 199703 1 004</p>
            </div>
            <div class="col-6">
                <p class="mb-1 text-xs text-slate-600">Pontianak, {{ date('d F Y') }}</p>
                <p class="font-bold text-xs mb-16 text-slate-900">Pejabat Pelaksana Teknis Kegiatan (PPTK)</p>
                <p class="font-bold text-xs underline mb-0 text-slate-900">HERU ARI WIDODO, S.Kom., M.Eng.</p>
                <p class="text-[11px] text-slate-500 mb-0">NIP. 19840512 201001 1 015</p>
            </div>
        </div>
    </div>

</div>
@endsection

