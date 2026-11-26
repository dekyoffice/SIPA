@extends('layouts.app')

@section('judul', 'Laporan Perbandingan Antar Tahun')
@section('judul-laporan-cetak', 'LAPORAN KOMPARASI PERBANDINGAN ANTAR TAHUN ANGGARAN DPA')

@section('konten')
@php
    $sumPaguAll = $daftarTahun->sum('total_pagu');
    $sumRealisasiAll = $daftarTahun->sum('total_realisasi');
    $avgSerapAll = $sumPaguAll > 0 ? round(($sumRealisasiAll / $sumPaguAll) * 100, 2) : 0;
    $activeYearData = $daftarTahun->firstWhere('id', $tahunAktif?->id);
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
                    <i data-lucide="scale" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Laporan Komparasi Historis</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Perbandingan Antar Tahun Anggaran DPA
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1">
                        Komparasi alokasi pagu, realisasi belanja SPJ, dan struktur hierarki kegiatan lintas periode tahun anggaran Bidang Aptika
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <a href="{{ route('laporan.perbandingan-tahun.export-excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer shadow-2xs">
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
            
            <!-- Card 1: Total Periode Terdaftar -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/40 border border-slate-100 hover:border-blue-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="history" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Periode Terdaftar</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        Basis Data
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ $daftarTahun->count() }} Periode TA
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Arsip data historis SIPA DPA Aptika</span>
                </div>
            </div>

            <!-- Card 2: Tahun Anggaran Berjalan (Aktif) -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/40 border border-slate-100 hover:border-emerald-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">TA Berjalan (Aktif)</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Aktif
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    TA {{ $tahunAktif?->tahun ?? date('Y') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>{{ $tahunAktif?->nama ?? 'Tahun Anggaran Murni' }}</span>
                </div>
            </div>

            <!-- Card 3: Total Pagu TA Berjalan -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-cyan-50/40 border border-slate-100 hover:border-cyan-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-cyan-100 text-cyan-700 flex items-center justify-center">
                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Pagu TA {{ $tahunAktif?->tahun ?? date('Y') }}</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-cyan-50 text-cyan-700 border border-cyan-200">
                        Pagu DPA
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-cyan-800 tracking-tight font-tabular">
                    Rp {{ number_format($activeYearData?->total_pagu ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Serapan: {{ $activeYearData?->persen_serapan ?? 0 }}% (Rp {{ number_format($activeYearData?->total_realisasi ?? 0, 0, ',', '.') }})</span>
                </div>
            </div>

            <!-- Card 4: Rata-rata Serapan Historis -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-amber-50/40 border border-slate-100 hover:border-amber-200 transition shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Rata-rata Serapan Historis</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                        Kumulatif
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-amber-800 tracking-tight font-tabular">
                    {{ $avgSerapAll }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Total Realisasi Rp {{ number_format($sumRealisasiAll, 0, ',', '.') }}</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. GRAFIK TREN KOMPARASI PAGU VS REALISASI ANTAR TAHUN                   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white border border-slate-200/90 rounded-2xl shadow-2xs no-print">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 flex-wrap gap-2">
            <div>
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#1d4ed8]"></i>
                    Tren Perbandingan Pagu vs Realisasi Antar Tahun
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Komparasi total alokasi pagu anggaran dan serapan belanja kas SPJ per tahun anggaran</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-sm bg-[#1d4ed8]"></span>
                    <span class="text-slate-600">Total Pagu</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-sm bg-[#10b981]"></span>
                    <span class="text-slate-600">Realisasi SPJ</span>
                </div>
            </div>
        </div>
        <div id="grafikPerbandinganTahun" class="w-full" style="min-height: 280px;"></div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. MATRIKS KOMPARASI ANTAR PERIODE TAHUN ANGGARAN                         -->
    <!-- ========================================================================= -->
    <div class="section-card bg-white border border-slate-200/90 rounded-2xl shadow-2xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="table" class="w-4 h-4 text-[#1d4ed8]"></i>
                    Matriks Komparasi Antar Periode Tahun Anggaran
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Dinas Komunikasi dan Informatika Provinsi Kalimantan Barat</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-50 text-slate-600 border border-slate-200 no-print">
                <i data-lucide="database" class="w-3.5 h-3.5 text-slate-400"></i>
                {{ $daftarTahun->count() }} Tahun Terdata
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50/80 text-slate-600 font-semibold border-b border-slate-200/80 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4 w-28">Tahun</th>
                        <th class="py-3 px-4 min-w-[220px]">Keterangan / Periode</th>
                        <th class="py-3 px-4 text-center w-24">Program</th>
                        <th class="py-3 px-4 text-center w-24">Kegiatan</th>
                        <th class="py-3 px-4 text-center w-28">Sub Kegiatan</th>
                        <th class="py-3 px-4 text-right min-w-[150px]">Total Pagu (Rp)</th>
                        <th class="py-3 px-4 text-right min-w-[150px]">Total Realisasi (Rp)</th>
                        <th class="py-3 px-4 text-center min-w-[130px]">% Serapan</th>
                        <th class="py-3 px-4 text-center w-28">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($daftarTahun as $th)
                    <tr class="hover:bg-slate-50/60 transition {{ $th->is_aktif ? 'bg-blue-50/40 border-l-4 border-l-[#1d4ed8]' : '' }}">
                        <td class="py-3.5 px-4 font-bold font-mono">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg font-bold text-xs {{ $th->is_aktif ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                {{ $th->tahun }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-800 text-xs">{{ $th->nama }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $th->catatan ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono">
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $th->program_count }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono">
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $th->kegiatan_count }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono">
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $th->sub_kegiatan_count }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900 font-mono text-xs">
                            Rp {{ number_format($th->total_pagu, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-emerald-700 font-mono text-xs">
                            Rp {{ number_format($th->total_realisasi, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-[11px] font-bold font-mono {{ $th->persen_serapan >= 75 ? 'text-emerald-700' : ($th->persen_serapan >= 40 ? 'text-blue-700' : 'text-amber-700') }}">
                                    {{ $th->persen_serapan }}%
                                </span>
                                <div class="w-full max-w-[80px] bg-slate-100 rounded-full h-1.5 overflow-hidden border border-slate-200/60">
                                    <div class="h-full rounded-full {{ $th->persen_serapan >= 75 ? 'bg-emerald-500' : ($th->persen_serapan >= 40 ? 'bg-blue-600' : 'bg-amber-500') }}" style="width: {{ min($th->persen_serapan, 100) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($th->is_aktif)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <i data-lucide="folder-x" class="w-8 h-8 text-slate-300 mb-2"></i>
                                <p class="font-semibold text-slate-600 text-sm">Belum Ada Data Tahun Anggaran</p>
                                <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan tahun anggaran baru pada menu Pengaturan & Sistem.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-900 text-white font-mono text-xs">
                    <tr class="font-bold">
                        <td colspan="2" class="py-3 px-4 text-center uppercase tracking-wider text-[11px] text-slate-300">
                            TOTAL HISTORIS ({{ $daftarTahun->count() }} TAHUN)
                        </td>
                        <td class="py-3 px-4 text-center text-slate-200">{{ $daftarTahun->sum('program_count') }}</td>
                        <td class="py-3 px-4 text-center text-slate-200">{{ $daftarTahun->sum('kegiatan_count') }}</td>
                        <td class="py-3 px-4 text-center text-slate-200">{{ $daftarTahun->sum('sub_kegiatan_count') }}</td>
                        <td class="py-3 px-4 text-right text-white">Rp {{ number_format($sumPaguAll, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-emerald-400">Rp {{ number_format($sumRealisasiAll, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center text-blue-300">{{ $avgSerapAll }}%</td>
                        <td class="py-3 px-4 text-center text-slate-400">-</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tahunCategories = {!! json_encode($daftarTahun->pluck('tahun')) !!};
    const seriesPagu = {!! json_encode($daftarTahun->pluck('total_pagu')) !!};
    const seriesRealisasi = {!! json_encode($daftarTahun->pluck('total_realisasi')) !!};

    const options = {
        series: [
            { name: 'Total Pagu (Rp)', data: seriesPagu },
            { name: 'Total Realisasi (Rp)', data: seriesRealisasi }
        ],
        chart: {
            type: 'bar',
            height: 280,
            toolbar: { show: false },
            fontFamily: 'Plus Jakarta Sans, sans-serif'
        },
        colors: ['#1d4ed8', '#10b981'],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '38%',
                borderRadius: 6,
                borderRadiusApplication: 'end'
            },
        },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        xaxis: {
            categories: tahunCategories,
            labels: { 
                style: { 
                    fontSize: '11px', 
                    fontWeight: 600,
                    colors: '#64748b' 
                } 
            },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                formatter: function(val) {
                    if (val >= 1000000000) {
                        let m = val / 1000000000;
                        return 'Rp ' + (m % 1 === 0 ? m.toFixed(0) : m.toFixed(1)) + ' M';
                    }
                    if (val >= 1000000) {
                        return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                    }
                    if (val === 0) return 'Rp 0';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                },
                style: { fontSize: '11px', colors: '#94a3b8' }
            }
        },
        fill: { opacity: 1 },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                }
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

    if (document.querySelector("#grafikPerbandinganTahun")) {
        const chart = new ApexCharts(document.querySelector("#grafikPerbandinganTahun"), options);
        chart.render();
    }

    if (typeof lucide !== 'undefined') { 
        lucide.createIcons(); 
    }
});
</script>
@endpush
