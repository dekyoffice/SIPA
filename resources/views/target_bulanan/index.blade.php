@extends('layouts.app')

@section('judul', 'Target Penyerapan Bulanan')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & 3 QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)  -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="sliders" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Baseline Kurva S</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Target Penyerapan Bulanan
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Rencana target kumulatif penyerapan anggaran per bulan (Januari s/d Desember TA {{ $tahunAktif?->tahun ?? date('Y') }}) sebagai acuan kurva S
                    </p>
                </div>
            </div>

            <!-- Right: Action Presets -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8] cursor-pointer" onclick="distribusiRataTarget()" title="Bagi rata target 8.33% tiap bulan">
                    <i data-lucide="split" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Bagi Rata (8.33%)</span>
                </button>
                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8] cursor-pointer" onclick="polaStandarTarget()" title="Gunakan pola standar kas bertahap">
                    <i data-lucide="pie-chart" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Pola Standar Kas</span>
                </button>
                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-xl shadow-2xs transition cursor-pointer" onclick="resetNolTarget()" title="Reset semua target bulanan ke 0%">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-rose-500"></i>
                    <span>Reset Nol</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Total Akumulasi Target -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Akumulasi Target</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ abs($totalTarget - 100) < 0.1 ? 'bg-emerald-400/30 text-white' : 'bg-rose-400/40 text-white' }} backdrop-blur-xs" id="badgeQuickStatus">
                                {{ abs($totalTarget - 100) < 0.1 ? 'IDEAL 100%' : 'BELUM 100%' }}
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white" id="quickTotalTarget">
                            {{ $totalTarget }}%
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="crosshair" class="w-3 h-3 inline mr-1 text-blue-200"></i>Baseline Target Tahunan</span>
                        <span class="font-bold text-white">Target 12 Bulan</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Rata-rata Target per Bulan -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Rata-rata Target Bulanan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                12 Periode
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1" id="quickRataTarget">
                            {{ number_format($totalTarget / 12, 2) }}% / bln
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" id="quickBarRata" style="width: {{ min(100, ($totalTarget / 12) * 10) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Laju penyerapan anggaran per bulan</span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Status Keseimbangan Target TA -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tahun Anggaran Aktif</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200/60 font-tabular">
                                TA {{ $tahunAktif?->tahun ?? date('Y') }}
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1" id="quickStatusTeks">
                            {{ abs($totalTarget - 100) < 0.1 ? 'SEIMBANG (100%)' : 'SELISIH ' . abs(100 - $totalTarget) . '%' }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full {{ abs($totalTarget - 100) < 0.1 ? 'bg-emerald-500' : 'bg-rose-500' }} transition-all duration-500" id="quickBarStatus" style="width: {{ min(100, $totalTarget) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium" id="quickStatusSubteks">{{ abs($totalTarget - 100) < 0.1 ? 'Sempurna untuk acuan Kurva S' : 'Perlu disesuaikan agar total pas 100%' }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Notifikasi Sukses / Gagal --}}
    @if(session('sukses'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs flex items-center justify-between no-print" role="alert">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span class="text-xs sm:text-sm font-bold">{{ session('sukses') }}</span>
        </div>
        <button type="button" class="text-emerald-700 hover:text-emerald-900 cursor-pointer" onclick="this.parentElement.remove()">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. FORM GRID 12 BULAN & LIVE PREVIEW PROYEKSI KURVA S                     -->
    <!-- ========================================================================= -->
    <form action="{{ route('target-bulanan.simpan') }}" method="POST" id="formTargetBulanan">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            
            {{-- Sisi Kiri: Form Input 12 Bulan (7 Kolom) --}}
            <div class="lg:col-span-7">
                <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden h-full flex flex-col justify-between">
                    <div>
                        <!-- Header Section Card -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                                    <i data-lucide="target" class="w-4.5 h-4.5"></i>
                                </div>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                                        Distribusi Target per Bulan (%)
                                    </h2>
                                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                                        Masukkan persentase target penyerapan tiap bulan (Total kumulatif harus 100%)
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ abs($totalTarget - 100) < 0.1 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}" id="badgeHeaderTotal">
                                    <i data-lucide="{{ abs($totalTarget - 100) < 0.1 ? 'check-circle' : 'alert-circle' }}" class="w-3.5 h-3.5" id="ikonHeaderTotal"></i>
                                    <span id="labelTotalTarget">{{ $totalTarget }}%</span>
                                </span>
                            </div>
                        </div>

                        <!-- Grid 12 Bulan -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-1">
                            @foreach($targetBulanan as $t)
                            <div class="p-2.5 rounded-xl border border-slate-200/80 bg-slate-50/60 hover:bg-white hover:border-slate-300 transition-all duration-150">
                                <div class="mb-1.5">
                                    <span class="text-xs font-extrabold text-slate-800">{{ $t->nama_bulan }}</span>
                                </div>
                                <div class="relative">
                                    <input type="number" step="0.01" name="target[{{ $t->bulan }}]"
                                        class="input-target-persen w-full px-2.5 py-1.5 text-right font-black font-tabular text-sm text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] pr-7 transition"
                                        value="{{ old('target.'.$t->bulan, $t->target_persentase) }}" min="0" max="100" data-bulan="{{ $t->bulan }}" required>
                                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none">%</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Footer Action Bar -->
                    <div class="pt-4 mt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-xs font-medium text-slate-500" id="keteranganTotalTarget">
                            @if(abs($totalTarget - 100) < 0.1)
                            <span class="text-emerald-600 font-bold flex items-center gap-1.5"><i data-lucide="check-circle" class="w-4 h-4"></i> Target terdistribusi 100% sempurna untuk 1 tahun anggaran.</span>
                            @else
                            <span class="text-rose-600 font-bold flex items-center gap-1.5"><i data-lucide="alert-triangle" class="w-4 h-4"></i> Total akumulasi target {{ $totalTarget }}% (Disarankan tepat 100%).</span>
                            @endif
                        </span>
                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer shrink-0">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Target Bulanan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Live Preview Kurva S Baseline Target (5 Kolom) --}}
            <div class="lg:col-span-5">
                <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden h-full flex flex-col justify-between">
                    <div>
                        <!-- Header Section Card -->
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                                    <i data-lucide="trending-up" class="w-4.5 h-4.5"></i>
                                </div>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                                        Live Preview Proyeksi Kurva S
                                    </h2>
                                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                                        Garis target kumulatif bergerak secara real-time
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/60 shrink-0">
                                <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                                Realtime
                            </span>
                        </div>

                        <!-- Chart Container -->
                        <div class="pt-1">
                            <div style="height: 280px; position: relative;">
                                <canvas id="grafikPreviewKurvaS"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Info Banner -->
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-200/60 flex items-start gap-2.5 text-xs text-blue-900">
                            <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                            <span class="font-medium leading-relaxed">
                                Kurva S pada halaman Dasbor dan Laporan Monitoring akan otomatis mengacu pada target kumulatif bulanan ini sebagai garis referensi rencana belanja.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@push('skrip-tambahan')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    let chartInstance = null;

    function getCumulativeData() {
        const data = [];
        let cum = 0;
        for (let b = 1; b <= 12; b++) {
            const input = document.querySelector(`input[name="target[${b}]"]`);
            const val = parseFloat(input?.value) || 0;
            cum += val;
            data.push(Math.round(cum * 100) / 100);
        }
        return data;
    }

    function initChart() {
        const canvas = document.getElementById('grafikPreviewKurvaS');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        
        // Gradient fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(29, 78, 216, 0.25)');
        gradient.addColorStop(1, 'rgba(29, 78, 216, 0.01)');

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Target Kumulatif (%)',
                    data: getCumulativeData(),
                    borderColor: '#1d4ed8',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#1d4ed8',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    fill: true,
                    tension: 0.35,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top', 
                        align: 'end', 
                        labels: { 
                            boxWidth: 8, 
                            font: { size: 11, weight: 'bold', family: 'system-ui' },
                            color: '#475569'
                        } 
                    },
                    tooltip: { 
                        backgroundColor: '#1e293b',
                        padding: 10,
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 12 },
                        cornerRadius: 8,
                        callbacks: { 
                            label: ctx => ` Target Kumulatif: ${ctx.parsed.y}%` 
                        } 
                    }
                },
                scales: {
                    y: { 
                        min: 0, 
                        max: 100, 
                        ticks: { 
                            callback: v => v + '%', 
                            font: { size: 10, weight: '600' },
                            color: '#94a3b8'
                        }, 
                        grid: { color: '#f1f5f9' },
                        border: { dash: [4, 4] }
                    },
                    x: { 
                        ticks: { 
                            font: { size: 10, weight: '600' },
                            color: '#64748b'
                        }, 
                        grid: { display: false } 
                    }
                }
            }
        });
    }

    function hitungTotalTarget() {
        let total = 0;
        document.querySelectorAll('.input-target-persen').forEach(input => {
            total += parseFloat(input.value) || 0;
        });

        total = Math.round(total * 100) / 100;
        const isIdeal = Math.abs(total - 100) < 0.1;

        // Header total badge
        const labelTotal = document.getElementById('labelTotalTarget');
        const badgeHeader = document.getElementById('badgeHeaderTotal');
        if (labelTotal) labelTotal.innerText = total + '%';
        if (badgeHeader) {
            badgeHeader.className = `inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold ${isIdeal ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'}`;
        }

        // Keterangan footer
        const ketTotal = document.getElementById('keteranganTotalTarget');
        if (ketTotal) {
            if (isIdeal) {
                ketTotal.innerHTML = '<span class="text-emerald-600 font-bold flex items-center gap-1.5"><i data-lucide="check-circle" class="w-4 h-4"></i> Target terdistribusi 100% sempurna untuk 1 tahun anggaran.</span>';
            } else {
                ketTotal.innerHTML = `<span class="text-rose-600 font-bold flex items-center gap-1.5"><i data-lucide="alert-triangle" class="w-4 h-4"></i> Total akumulasi target ${total}% (Disarankan tepat 100%).</span>`;
            }
        }

        // Quick cards updates
        const quickTotal = document.getElementById('quickTotalTarget');
        if (quickTotal) quickTotal.innerText = total + '%';

        const badgeQuick = document.getElementById('badgeQuickStatus');
        if (badgeQuick) {
            badgeQuick.className = `px-2 py-0.5 rounded-full text-[10px] font-black ${isIdeal ? 'bg-emerald-400/30 text-white' : 'bg-rose-400/40 text-white'} backdrop-blur-xs`;
            badgeQuick.innerText = isIdeal ? 'IDEAL 100%' : 'BELUM 100%';
        }

        const rata = Math.round((total / 12) * 100) / 100;
        const quickRata = document.getElementById('quickRataTarget');
        if (quickRata) quickRata.innerText = rata + '% / bln';

        const quickBarRata = document.getElementById('quickBarRata');
        if (quickBarRata) quickBarRata.style.width = Math.min(100, rata * 10) + '%';

        const quickStatusTeks = document.getElementById('quickStatusTeks');
        if (quickStatusTeks) {
            quickStatusTeks.innerText = isIdeal ? 'SEIMBANG (100%)' : `SELISIH ${Math.abs(Math.round((100 - total) * 100) / 100)}%`;
        }

        const quickBarStatus = document.getElementById('quickBarStatus');
        if (quickBarStatus) {
            quickBarStatus.className = `h-full rounded-full ${isIdeal ? 'bg-emerald-500' : 'bg-rose-500'} transition-all duration-500`;
            quickBarStatus.style.width = Math.min(100, total) + '%';
        }

        const quickStatusSubteks = document.getElementById('quickStatusSubteks');
        if (quickStatusSubteks) {
            quickStatusSubteks.innerText = isIdeal ? 'Sempurna untuk acuan Kurva S' : 'Perlu disesuaikan agar total pas 100%';
        }

        if (chartInstance) {
            chartInstance.data.datasets[0].data = getCumulativeData();
            chartInstance.update();
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Preset: Bagi Rata (8.33% per bulan, bulan ke-12 disesuaikan jadi 8.37% agar tepat 100%)
    function distribusiRataTarget() {
        for (let b = 1; b <= 12; b++) {
            const input = document.querySelector(`input[name="target[${b}]"]`);
            if (input) {
                input.value = b === 12 ? 8.37 : 8.33;
            }
        }
        hitungTotalTarget();
    }

    // Preset: Pola Standar Kas bertahap (15% - 25% - 35% - 25%)
    function polaStandarTarget() {
        const pola = {
            1: 5.0, 2: 5.0, 3: 5.0,    // TW 1 = 15%
            4: 7.0, 5: 8.0, 6: 10.0,   // TW 2 = 25%
            7: 10.0, 8: 12.0, 9: 13.0, // TW 3 = 35%
            10: 10.0, 11: 10.0, 12: 5.0 // TW 4 = 25%
        };
        for (let b = 1; b <= 12; b++) {
            const input = document.querySelector(`input[name="target[${b}]"]`);
            if (input && pola[b] !== undefined) {
                input.value = pola[b];
            }
        }
        hitungTotalTarget();
    }

    // Preset: Reset Nol
    function resetNolTarget() {
        if (!confirm('Yakin ingin mereset semua target penyerapan bulanan menjadi 0%?')) return;
        for (let b = 1; b <= 12; b++) {
            const input = document.querySelector(`input[name="target[${b}]"]`);
            if (input) {
                input.value = 0;
            }
        }
        hitungTotalTarget();
    }

    document.querySelectorAll('.input-target-persen').forEach(input => {
        input.addEventListener('input', hitungTotalTarget);
    });

    document.addEventListener('DOMContentLoaded', () => {
        initChart();
        hitungTotalTarget();
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush
