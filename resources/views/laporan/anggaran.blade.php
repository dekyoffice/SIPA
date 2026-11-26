@extends('layouts.app')

@section('judul', 'Laporan Rekap Alokasi Anggaran Kas')
@section('judul-laporan-cetak', 'LAPORAN RENCANA PENARIKAN DANA ANGGARAN KAS (RAK)')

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
                    <i data-lucide="pie-chart" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Rekap Anggaran Kas</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Rekap Alokasi Anggaran Kas (RAK) TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Rincian rencana penarikan dana per Triwulan (TW I, TW II, TW III, TW IV) seluruh Sub Kegiatan Bidang Aptika
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('laporan.anggaran.export-excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Excel</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards (5 Cards Grid) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-4">
            
            <!-- TW I -->
            <div class="p-3 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-600">TW I (Jan-Mar)</span>
                    <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $totalAll > 0 ? round(($totalTw1/$totalAll)*100, 1) : 0 }}%
                    </span>
                </div>
                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalTw1 ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">Alokasi Triwulan 1</div>
            </div>

            <!-- TW II -->
            <div class="p-3 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-600">TW II (Apr-Jun)</span>
                    <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $totalAll > 0 ? round(($totalTw2/$totalAll)*100, 1) : 0 }}%
                    </span>
                </div>
                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalTw2 ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">Alokasi Triwulan 2</div>
            </div>

            <!-- TW III -->
            <div class="p-3 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-600">TW III (Jul-Sep)</span>
                    <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $totalAll > 0 ? round(($totalTw3/$totalAll)*100, 1) : 0 }}%
                    </span>
                </div>
                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalTw3 ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">Alokasi Triwulan 3</div>
            </div>

            <!-- TW IV -->
            <div class="p-3 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-600">TW IV (Okt-Des)</span>
                    <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $totalAll > 0 ? round(($totalTw4/$totalAll)*100, 1) : 0 }}%
                    </span>
                </div>
                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalTw4 ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">Alokasi Triwulan 4</div>
            </div>

            <!-- Total Anggaran Kas 1 Tahun -->
            <div class="p-3 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/40 border border-slate-100 hover:border-emerald-200 transition col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-600">Total Kas 1 Tahun</span>
                    @if(abs($totalPaguSub - $totalAll) < 1)
                        <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Balance
                        </span>
                    @else
                        <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-rose-50 text-rose-700 border border-rose-200">
                            Selisih
                        </span>
                    @endif
                </div>
                <div class="text-base sm:text-lg font-black text-emerald-800 tracking-tight font-tabular">
                    Rp {{ number_format($totalAll ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-500 mt-0.5">
                    @if(abs($totalPaguSub - $totalAll) < 1)
                        <span class="text-emerald-700 font-bold">100% Sesuai Pagu DPA</span>
                    @else
                        <span class="text-rose-600 font-bold">Selisih Rp {{ number_format(abs($totalPaguSub - $totalAll), 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TABEL MATRIKS DISTRIBUSI PENARIKAN DANA TRIWULAN                      -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="calendar" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Matriks Distribusi Penarikan Dana Triwulan
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                        Alokasi per sub kegiatan dan validasi keseimbangan rencana kas dengan pagu DPA
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200 self-start sm:self-auto no-print">
                <i data-lucide="layers" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>{{ $daftarKas->count() }} Sub Kegiatan Terdaftar</span>
            </span>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" style="font-size: 0.83rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 140px;">Kode Sub Kegiatan</th>
                        <th>Uraian Sub Kegiatan &amp; Program Induk</th>
                        <th class="text-end" style="width: 135px;">Pagu DPA (Rp)</th>
                        <th class="text-end" style="width: 125px;">TW I (Rp)</th>
                        <th class="text-end" style="width: 125px;">TW II (Rp)</th>
                        <th class="text-end" style="width: 125px;">TW III (Rp)</th>
                        <th class="text-end" style="width: 125px;">TW IV (Rp)</th>
                        <th class="text-end" style="width: 140px;">Total Kas (Rp)</th>
                        <th class="text-center" style="width: 105px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarKas as $k)
                    <tr>
                        <td class="text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                                {{ $k->subKegiatan?->kode }}
                            </span>
                        </td>
                        <td>
                            <div class="font-bold text-slate-800 text-xs">{{ $k->subKegiatan?->nama }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1.5">
                                <i data-lucide="layers" class="w-3 h-3 text-slate-400 shrink-0"></i>
                                <span>{{ $k->subKegiatan?->kegiatan?->program?->nama }}</span>
                            </div>
                        </td>
                        <td class="text-end font-bold font-tabular text-slate-800 text-nowrap">Rp {{ number_format($k->pagu_sub ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($k->tw1 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($k->tw2 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($k->tw3 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($k->tw4 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end font-bold font-tabular text-emerald-700 text-nowrap">Rp {{ number_format($k->total_tahunan ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center text-nowrap">
                            @if($k->is_balance)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                                    <span>Balance</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i data-lucide="alert-triangle" class="w-3 h-3 text-rose-600"></i>
                                    <span>Selisih</span>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-10 text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                <i data-lucide="pie-chart" class="w-6 h-6"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-600">Belum Ada Data Rencana Anggaran Kas</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-900 text-white font-mono text-nowrap font-bold">
                    <tr>
                        <td colspan="2" class="text-uppercase text-center py-3 text-xs tracking-wider text-slate-200">
                            TOTAL KESELURUHAN ({{ $daftarKas->count() }} SUB KEGIATAN)
                        </td>
                        <td class="text-end py-3 text-white text-xs">Rp {{ number_format($totalPaguSub ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-slate-300 text-xs">Rp {{ number_format($totalTw1 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-slate-300 text-xs">Rp {{ number_format($totalTw2 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-slate-300 text-xs">Rp {{ number_format($totalTw3 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-slate-300 text-xs">Rp {{ number_format($totalTw4 ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end py-3 text-emerald-400 text-xs">Rp {{ number_format($totalAll ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center py-3 text-xs">
                            @if(abs($totalPaguSub - $totalAll) < 1)
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-600 text-white font-bold text-[11px]">BALANCED</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-bold text-[11px]">UNBALANCED</span>
                            @endif
                        </td>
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

