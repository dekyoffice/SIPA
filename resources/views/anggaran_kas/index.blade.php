@extends('layouts.app')

@section('judul', 'Anggaran Kas (Rencana Penarikan Dana)')
@section('judul-laporan-cetak', 'RENCANA ANGGARAN KAS (RAK) BULANAN & STATUS KESEIMBANGAN')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row: Web Identity, Subtitle, & Executive Controls -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            
            <!-- Left: Identitas Web / Nama WEB -->
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="calendar-range" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <!-- Eyebrow Badge & Hierarchy -->
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika (Aptika)</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Rencana Anggaran Kas
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Rencana distribusi penarikan kas triwulanan/bulanan dan validasi keseimbangan pagu DPA TA {{ $tahunAktif?->tahun ?? 2026 }}
                    </p>
                </div>
            </div>

            <!-- Right: Executive Controls & Year Selector -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200 shadow-2xs">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                    TA {{ $tahunAktif?->tahun ?? 2026 }}
                </span>
                <button onclick="window.print()" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]" title="Cetak Tabel">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Cetak</span>
                </button>
            </div>
        </div>

        <!-- 2. QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA) -->
        <div class="pt-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-600"></i>
                    Quick Access &amp; Ringkasan Rencana Kas
                </span>
                <span class="text-xs text-slate-400 font-semibold">{{ $totalSub }} Sub Kegiatan Terdaftar</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <!-- CARD 1 (FEATURED ROYAL BLUE CARD - PERSIS DI SCREENSHOT DASBOR) -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Pagu DPA</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">100% ALOKASI</span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            Rp {{ number_format($totalPaguSub, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-3 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="layers" class="w-3 h-3 inline mr-1 text-blue-200"></i>{{ $totalSub }} Sub Kegiatan</span>
                        <span class="font-bold text-white">Batas Plafon DPA</span>
                    </div>
                </div>

                <!-- CARD 2: TOTAL ANGGARAN KAS (WHITE CLEAN CARD DENGAN MINI PROGRESS BAR) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Anggaran Kas</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                {{ $totalPaguSub > 0 ? number_format(($totalAlokasiKas / $totalPaguSub) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            Rp {{ number_format($totalAlokasiKas, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ $totalPaguSub > 0 ? min(100, ($totalAlokasiKas / $totalPaguSub) * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Akumulasi Rencana Jan s/d Des</span>
                    </div>
                </div>

                <!-- CARD 3: STATUS KESEIMBANGAN -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Keseimbangan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ $jumlahBalance == $totalSub ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60' }} font-tabular">
                                {{ $jumlahBalance }}/{{ $totalSub }} Sub
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight {{ $jumlahBalance == $totalSub ? 'text-emerald-700' : 'text-rose-700' }} mb-1">
                            {{ $jumlahBalance == $totalSub ? '100% BALANCE' : 'SELISIH PAGU' }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full {{ $jumlahBalance == $totalSub ? 'bg-emerald-500' : 'bg-rose-500' }} transition-all duration-500" style="width: {{ $totalSub > 0 ? ($jumlahBalance / $totalSub) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">{{ $jumlahBalance == $totalSub ? 'Selisih Pagu Rp 0 (Sempurna)' : ($totalSub - $jumlahBalance) . ' Sub Kegiatan Belum Seimbang' }}</span>
                    </div>
                </div>

                <!-- CARD 4: TAHAP ANGGARAN DPA -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tahap Anggaran</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200/60">
                                TA {{ $tahunAktif?->tahun ?? 2026 }}
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            FINAL DPA
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">DPA SKPD Murni Terverifikasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. DISTRIBUSI ANGGARAN KAS PER TRIWULAN (SECTION CARD KEDUA)              -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="bar-chart-2" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Distribusi Rencana Anggaran Kas per Triwulan
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Alokasi pagu penarikan kas triwulanan TA {{ $tahunAktif?->tahun ?? 2026 }} Bidang Aptika
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/60 shrink-0">
                <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i>
                Pola Standar Kas
            </span>
        </div>

        @php
            $twStats = [
                ['nama' => 'Triwulan I (Jan - Mar)', 'nominal' => $totalTw1, 'barColor' => 'bg-blue-600', 'textColor' => 'text-blue-700', 'badgeBg' => 'bg-blue-50 text-blue-700 border-blue-200/70', 'persen' => $totalPaguSub > 0 ? round(($totalTw1 / $totalPaguSub) * 100, 1) : 0],
                ['nama' => 'Triwulan II (Apr - Jun)', 'nominal' => $totalTw2, 'barColor' => 'bg-emerald-600', 'textColor' => 'text-emerald-700', 'badgeBg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'persen' => $totalPaguSub > 0 ? round(($totalTw2 / $totalPaguSub) * 100, 1) : 0],
                ['nama' => 'Triwulan III (Jul - Sep)', 'nominal' => $totalTw3, 'barColor' => 'bg-sky-600', 'textColor' => 'text-sky-700', 'badgeBg' => 'bg-sky-50 text-sky-700 border-sky-200/70', 'persen' => $totalPaguSub > 0 ? round(($totalTw3 / $totalPaguSub) * 100, 1) : 0],
                ['nama' => 'Triwulan IV (Okt - Des)', 'nominal' => $totalTw4, 'barColor' => 'bg-amber-500', 'textColor' => 'text-amber-700', 'badgeBg' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'persen' => $totalPaguSub > 0 ? round(($totalTw4 / $totalPaguSub) * 100, 1) : 0],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-4">
            @foreach($twStats as $tw)
            <div class="bar-row-item hover:border-slate-300 transition-all duration-200">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold text-slate-700 truncate mr-1">{{ $tw['nama'] }}</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold border {{ $tw['badgeBg'] }}">
                        {{ $tw['persen'] }}%
                    </span>
                </div>
                <div class="text-base sm:text-lg font-black {{ $tw['textColor'] }} font-tabular tracking-tight text-nowrap">
                    Rp {{ number_format($tw['nominal'], 0, ',', '.') }}
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2.5 overflow-hidden">
                    <div class="{{ $tw['barColor'] }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $tw['persen'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. MATRIKS KEMENDAGRI TABLE (SECTION CARD KETIGA)                        -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="table-2" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Matriks Distribusi Anggaran Kas Triwulan (Kemendagri)
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Rencana penarikan dana per triwulan, total alokasi, dan status validasi keseimbangan pagu
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    Total {{ $daftarSubKegiatan->count() }} Sub Kegiatan
                </span>
            </div>
        </div>

        <div class="pt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 tabel-sipa">
                    <thead>
                        <tr>
                            <th style="width: 140px;">Kode Sub</th>
                            <th>Uraian Sub Kegiatan & Induk</th>
                            <th class="text-end" style="width: 140px;">Pagu DPA (Rp)</th>
                            <th class="text-end" style="width: 130px;">Triwulan I (Rp)</th>
                            <th class="text-end" style="width: 130px;">Triwulan II (Rp)</th>
                            <th class="text-end" style="width: 130px;">Triwulan III (Rp)</th>
                            <th class="text-end" style="width: 130px;">Triwulan IV (Rp)</th>
                            <th class="text-end" style="width: 140px;">Total Kas (Rp)</th>
                            <th class="text-center" style="width: 110px;">Status</th>
                            <th class="text-center kolom-aksi no-print" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarSubKegiatan as $sub)
                        <tr class="transition-colors hover:bg-blue-50/30">
                            <td class="font-bold text-[#1d4ed8] font-tabular text-nowrap text-xs">
                                <span class="px-2 py-1 rounded-md bg-blue-50 border border-blue-100">
                                    {{ $sub->kode }}
                                </span>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800 text-xs sm:text-[13px] leading-snug">{{ $sub->nama }}</div>
                                <div class="text-slate-500 text-[11px] font-medium mt-0.5 flex items-center gap-1.5">
                                    <i data-lucide="folder" class="w-3 h-3 text-slate-400 shrink-0"></i>
                                    <span class="truncate">{{ $sub->kegiatan?->nama }}</span>
                                </div>
                            </td>
                            <td class="text-end font-bold font-tabular text-slate-900 text-nowrap">
                                Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-end font-medium font-tabular text-slate-600 text-nowrap">
                                Rp {{ number_format($sub->tw1 ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-end font-medium font-tabular text-slate-600 text-nowrap">
                                Rp {{ number_format($sub->tw2 ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-end font-medium font-tabular text-slate-600 text-nowrap">
                                Rp {{ number_format($sub->tw3 ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-end font-medium font-tabular text-slate-600 text-nowrap">
                                Rp {{ number_format($sub->tw4 ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-[#1d4ed8] font-black font-tabular text-nowrap">
                                Rp {{ number_format($sub->total_kas ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-center text-nowrap">
                                @if($sub->is_balance)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80" title="Keseimbangan Pagu Sempurna">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                                        <span>Balance</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/80" title="Terdapat Selisih Pagu">
                                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-600"></i>
                                        <span>{{ $sub->selisih_pagu > 0 ? '+ ' : '' }}Rp {{ number_format($sub->selisih_pagu ?? 0, 0, ',', '.') }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap kolom-aksi no-print">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('anggaran-kas.edit', $sub->id) }}" class="w-7 h-7 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 flex items-center justify-center transition-all duration-150" title="Edit Anggaran Kas Bulanan">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <button type="button" class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 flex items-center justify-center transition-all duration-150 cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalBulan{{ $sub->id }}" title="Lihat Rincian 12 Bulan">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-8 text-slate-500 font-medium">Belum ada data sub kegiatan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t-2 border-slate-200 font-extrabold text-nowrap">
                        <tr>
                            <td colspan="2" class="text-end text-slate-700 uppercase tracking-wider text-xs font-black">TOTAL KESELURUHAN:</td>
                            <td class="text-end font-tabular text-slate-900 text-nowrap font-black">Rp {{ number_format($totalPaguSub, 0, ',', '.') }}</td>
                            <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($totalTw1, 0, ',', '.') }}</td>
                            <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($totalTw2, 0, ',', '.') }}</td>
                            <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($totalTw3, 0, ',', '.') }}</td>
                            <td class="text-end font-tabular text-slate-700 text-nowrap">Rp {{ number_format($totalTw4, 0, ',', '.') }}</td>
                            <td class="text-end font-tabular text-[#1d4ed8] text-nowrap font-black">Rp {{ number_format($totalAlokasiKas, 0, ',', '.') }}</td>
                            <td class="text-center text-nowrap">
                                @if(abs($totalPaguSub - $totalAlokasiKas) < 1)
                                <span class="inline-flex items-center gap-1 font-bold text-xs text-emerald-700">
                                    <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>100% Balance</span>
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 font-bold text-xs text-rose-700">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                                    <span>Selisih Rp {{ number_format(abs($totalPaguSub - $totalAlokasiKas), 0, ',', '.') }}</span>
                                </span>
                                @endif
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modals placed OUTSIDE table --}}
@foreach($daftarSubKegiatan as $sub)
<div class="modal fade" id="modalBulan{{ $sub->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border border-slate-200 rounded-2xl shadow-xl overflow-hidden">
            <div class="modal-header bg-white border-b border-slate-100 p-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#1d4ed8] flex items-center justify-center shrink-0 border border-blue-100">
                        <i data-lucide="calendar-range" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-extrabold text-sm sm:text-base text-slate-800 mb-0">
                            Rincian 12 Bulan Anggaran Kas
                        </h5>
                        <p class="text-xs text-slate-500 font-medium mb-0">{{ $sub->kode }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 sm:p-5">
                <h6 class="font-extrabold text-slate-800 mb-3 text-sm leading-snug">{{ $sub->nama }}</h6>
                
                {{-- 3 Summary Metric Tiles --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-slate-50 border border-slate-200/70 rounded-xl">
                            <small class="text-slate-500 font-semibold block text-[11px] uppercase tracking-wider">Pagu DPA Sub Kegiatan</small>
                            <span class="font-black text-slate-900 text-sm sm:text-base font-tabular text-nowrap mt-0.5 block">Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-blue-50/60 border border-blue-100 rounded-xl">
                            <small class="text-blue-700 font-semibold block text-[11px] uppercase tracking-wider">Total Rencana Kas</small>
                            <span class="font-black text-[#1d4ed8] text-sm sm:text-base font-tabular text-nowrap mt-0.5 block">Rp {{ number_format($sub->total_kas ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        @if($sub->is_balance)
                        <div class="p-3 bg-emerald-50/60 border border-emerald-100 rounded-xl">
                            <small class="text-emerald-700 font-semibold block text-[11px] uppercase tracking-wider">Status Keseimbangan</small>
                            <span class="inline-flex items-center gap-1 font-bold text-emerald-700 text-xs mt-1">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                                100% Seimbang (Balance)
                            </span>
                        </div>
                        @else
                        <div class="p-3 bg-rose-50/60 border border-rose-100 rounded-xl">
                            <small class="text-rose-700 font-semibold block text-[11px] uppercase tracking-wider">Status Keseimbangan</small>
                            <span class="inline-flex items-center gap-1 font-bold text-rose-700 text-xs mt-1">
                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-600"></i>
                                Selisih Rp {{ number_format($sub->selisih_pagu ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between mb-2">
                    <h6 class="font-bold text-slate-700 text-xs uppercase tracking-wider mb-0">Rincian Nominal 12 Bulan (Rp)</h6>
                    <span class="text-[11px] text-slate-500 font-medium">Satuan Rupiah</span>
                </div>
                
                <div class="table-responsive rounded-xl border border-slate-200">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 text-xs">
                        <thead class="bg-slate-50 text-slate-600 font-bold">
                            <tr>
                                <th>Jan</th>
                                <th>Feb</th>
                                <th>Mar</th>
                                <th>Apr</th>
                                <th>Mei</th>
                                <th>Jun</th>
                                <th>Jul</th>
                                <th>Agu</th>
                                <th>Sep</th>
                                <th>Okt</th>
                                <th>Nov</th>
                                <th>Des</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="font-bold text-slate-800 font-tabular text-nowrap">
                                <td>{{ number_format($sub->kas_model?->januari ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->februari ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->maret ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->april ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->mei ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->juni ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->juli ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->agustus ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->september ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->oktober ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->november ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($sub->kas_model?->desember ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-slate-50 border-t border-slate-100 p-3 sm:px-5 flex justify-between">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('anggaran-kas.edit', $sub->id) }}" class="btn btn-primary btn-sm">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                    <span>Edit Anggaran Kas Ini</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

