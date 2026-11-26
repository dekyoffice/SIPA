@extends('layouts.app')

@section('judul', 'Laporan Kurva S & Tren Penyerapan')
@section('judul-laporan-cetak', 'LAPORAN EVALUASI KURVA S (4 GARIS RENCANA VS REALISASI KEUANGAN & FISIK)')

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
                    <i data-lucide="line-chart" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Kurva S</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Laporan Kurva S &amp; Tren Penyerapan TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Komparasi 4-Garis Kurva S: Rencana vs Realisasi Keuangan (SPJ) dan Target Rencana vs Realisasi Fisik
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span>Cetak Kurva S</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards (4 Cards) -->
        @php
            $deviasiTotal = round(($persenFisikSaatIni ?? 0) - ($persenKeuanganSaatIni ?? 0), 2);
        @endphp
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
                        TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    Rp {{ number_format($totalPagu ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Pagu Total Anggaran Murni</span>
                </div>
            </div>

            <!-- Card 2: Realisasi Keuangan SPJ -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Realisasi Keuangan</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        SPJ Sah
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                    {{ $persenKeuanganSaatIni ?? 0 }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Rp {{ number_format($totalRealisasiNominal ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Card 3: Realisasi Fisik (Output) -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-cyan-50/30 border border-slate-100 hover:border-cyan-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-cyan-100 text-cyan-700 flex items-center justify-center">
                            <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Realisasi Fisik</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-cyan-50 text-cyan-700 border border-cyan-200">
                        Output
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-cyan-800 tracking-tight font-tabular">
                    {{ $persenFisikSaatIni ?? 0 }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>Rata-rata progres fisik 6 Sub Kegiatan</span>
                </div>
            </div>

            <!-- Card 4: Deviasi Fisik vs Keuangan -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg {{ $deviasiTotal >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center">
                            <i data-lucide="{{ $deviasiTotal >= 0 ? 'check' : 'alert-triangle' }}" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Deviasi Fisik vs SPJ</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $deviasiTotal >= 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $deviasiTotal >= 0 ? 'Positif' : 'Tertinggal' }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black {{ $deviasiTotal >= 0 ? 'text-emerald-700' : 'text-rose-700' }} tracking-tight font-tabular">
                    {{ $deviasiTotal >= 0 ? '+' : '' }}{{ $deviasiTotal }}%
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <span>{{ $deviasiTotal >= 0 ? 'Progres fisik mendahului belanja' : 'Fisik perlu dipacu mengejar SPJ' }}</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. GRAFIK 4-GARIS KURVA S                                                 -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card with Legend Pills -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="trending-up" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Grafik 4-Garis Kurva S
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                        Perbandingan kumulatif bulanan: Target Rencana vs Realisasi Nyata
                    </p>
                </div>
            </div>

            <!-- Custom Visual Legend -->
            <div class="flex items-center gap-2.5 flex-wrap text-xs font-semibold text-slate-600 no-print">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-[#1d4ed8] border border-blue-200">
                    <span class="w-3 h-0.5 border-t-2 border-dashed border-[#1d4ed8]"></span>
                    <span>1. Rencana Keuangan</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-3 h-1 rounded-full bg-emerald-600"></span>
                    <span>2. Realisasi Keuangan</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-3 h-0.5 border-t-2 border-dashed border-amber-600"></span>
                    <span>3. Target Fisik</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 text-cyan-700 border border-cyan-200">
                    <span class="w-3 h-1 rounded-full bg-cyan-600"></span>
                    <span>4. Realisasi Fisik</span>
                </span>
            </div>
        </div>

        <!-- Canvas Container -->
        <div class="p-2" style="height: 380px;">
            <canvas id="grafikKurvaS"></canvas>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. TABEL EVALUASI MATRIKS 4 VARIABEL KURVA S BULANAN                     -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                <i data-lucide="table" class="w-4.5 h-4.5"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                    Matriks Evaluasi Komparasi 4 Variabel Kurva S Bulanan
                </h2>
                <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                    Rincian persentase target rencana dan capaian realisasi beserta deviasi evaluasi
                </p>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa text-center" style="font-size:0.83rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th rowspan="2" style="width: 45px;">No</th>
                        <th rowspan="2" class="text-start">Bulan</th>
                        <th colspan="3" class="bg-blue-50 text-[#1d4ed8] border-b border-blue-200 font-bold">Kinerja Keuangan (DPA &amp; SPJ)</th>
                        <th colspan="3" class="bg-cyan-50 text-cyan-800 border-b border-cyan-200 font-bold">Kinerja Fisik (Output Kegiatan)</th>
                        <th rowspan="2" style="width: 140px;">Status Evaluasi</th>
                    </tr>
                    <tr>
                        <th class="text-end" style="width: 110px;">Rencana (%)</th>
                        <th class="text-end" style="width: 110px;">Realisasi (%)</th>
                        <th class="text-center" style="width: 95px;">Deviasi</th>
                        <th class="text-end" style="width: 110px;">Target (%)</th>
                        <th class="text-end" style="width: 110px;">Realisasi (%)</th>
                        <th class="text-center" style="width: 95px;">Deviasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tabelKumulatif as $row)
                    <tr>
                        <td class="text-slate-400 font-mono text-xs">{{ $row['bulan_angka'] }}</td>
                        <td class="text-start font-bold text-slate-800 text-xs">{{ $row['nama_bulan'] }}</td>
                        
                        {{-- Keuangan --}}
                        <td class="text-end text-[#1d4ed8] font-bold font-mono text-xs">{{ $row['target_rencana_keuangan'] }}%</td>
                        <td class="text-end text-emerald-700 font-bold font-mono text-xs">
                            {{ $row['realisasi_kum_keuangan'] !== '-' ? $row['realisasi_kum_keuangan'] . '%' : '-' }}
                        </td>
                        <td class="text-center text-nowrap font-mono text-xs">
                            @if($row['deviasi_keuangan'] !== '-')
                                @if($row['deviasi_keuangan'] >= 0)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">+{{ $row['deviasi_keuangan'] }}%</span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">{{ $row['deviasi_keuangan'] }}%</span>
                                @endif
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>

                        {{-- Fisik --}}
                        <td class="text-end text-amber-700 font-bold font-mono text-xs">{{ $row['target_rencana_fisik'] }}%</td>
                        <td class="text-end text-cyan-700 font-bold font-mono text-xs">
                            {{ $row['realisasi_fisik'] !== '-' ? $row['realisasi_fisik'] . '%' : '-' }}
                        </td>
                        <td class="text-center text-nowrap font-mono text-xs">
                            @if($row['deviasi_fisik'] !== '-')
                                @if($row['deviasi_fisik'] >= 0)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">+{{ $row['deviasi_fisik'] }}%</span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">{{ $row['deviasi_fisik'] }}%</span>
                                @endif
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>

                        {{-- Status Evaluasi --}}
                        <td class="text-center text-nowrap">
                            @if($row['realisasi_kum_keuangan'] !== '-')
                                @if($row['deviasi_keuangan'] >= 0 && $row['deviasi_fisik'] >= 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                                        <span>Optimal</span>
                                    </span>
                                @elseif($row['deviasi_keuangan'] < 0 || $row['deviasi_fisik'] < 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i data-lucide="alert-triangle" class="w-3 h-3 text-amber-600"></i>
                                        <span>Perlu Percepatan</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                                        <i data-lucide="check" class="w-3 h-3 text-[#1d4ed8]"></i>
                                        <span>Sesuai Target</span>
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                    Belum Berjalan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('skrip-tambahan')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('grafikKurvaS').getContext('2d');
    const namaBulan = @json($namaBulan);
    const dataRencanaKeuangan = @json($dataRencanaKeuangan);
    const dataRealisasiKeuangan = @json($dataRealisasiKeuangan);
    const dataRencanaFisik = @json($dataRencanaFisik);
    const dataRealisasiFisik = @json($dataRealisasiFisik);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: namaBulan,
            datasets: [
                {
                    label: '1. Rencana Keuangan Kumulatif (%)',
                    data: dataRencanaKeuangan,
                    borderColor: '#1d4ed8',
                    backgroundColor: 'rgba(29, 78, 216, 0.04)',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    tension: 0.35,
                    fill: false,
                    pointRadius: 3,
                    pointBackgroundColor: '#1d4ed8'
                },
                {
                    label: '2. Realisasi Keuangan Kumulatif (%)',
                    data: dataRealisasiKeuangan,
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22, 163, 74, 0.08)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#16a34a',
                    spanGaps: false
                },
                {
                    label: '3. Target Rencana Fisik Kumulatif (%)',
                    data: dataRencanaFisik,
                    borderColor: '#d97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.04)',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    tension: 0.35,
                    fill: false,
                    pointRadius: 3,
                    pointBackgroundColor: '#d97706'
                },
                {
                    label: '4. Realisasi Fisik Kumulatif (%)',
                    data: dataRealisasiFisik,
                    borderColor: '#0891b2',
                    backgroundColor: 'rgba(8, 145, 178, 0.08)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: '#0891b2',
                    spanGaps: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    padding: 10,
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.dataset.label + ': ' + (context.parsed.y !== null ? context.parsed.y.toFixed(2) + '%' : '-');
                        }
                    }
                }
            },
            scales: {
                y: {
                    min: 0,
                    max: 100,
                    ticks: {
                        callback: function(value) { return value + '%'; },
                        font: { size: 10 }
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush

