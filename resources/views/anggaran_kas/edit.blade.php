@extends('layouts.app')

@section('judul', 'Edit Anggaran Kas')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & 3 QUICK METRIC CARDS (PERSIS GAYA DASBOR UTAMA)         -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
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
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-bold text-amber-600">Form Input Angkas</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Matriks Anggaran Kas Bulanan
                    </h1>

                    <!-- Subtitle with Sub Kegiatan Code & Name -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5 flex-wrap">
                        <span class="font-bold text-[#1d4ed8] bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100 font-tabular">{{ $subKegiatan->kode }}</span>
                        <span>{{ $subKegiatan->nama }}</span>
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <a href="{{ route('anggaran-kas.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        </div>

        <!-- 3 Quick Cards: Pagu, Total Input, Selisih -->
        <div class="pt-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                <!-- Card 1: Pagu DPA (Featured Royal Blue Card) -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Pagu DPA Sub Kegiatan</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">PAGU MURNI</span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white" id="labelPaguDpa" data-pagu="{{ $subKegiatan->pagu }}">
                            Rp {{ number_format($subKegiatan->pagu, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="layers" class="w-3 h-3 inline mr-1 text-blue-200"></i>Batas Maksimum Plafon</span>
                        <span class="font-bold text-white">100% Target</span>
                    </div>
                </div>

                <!-- Card 2: Total Input Kas (Clean White Card dengan Blue Mini Bar) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Rencana Kas Input</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60" id="badgePersenInput">
                                {{ $subKegiatan->pagu > 0 ? number_format(($kas->total / $subKegiatan->pagu) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1" id="labelTotalInput">
                            Rp {{ number_format($kas->total, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div id="barInputKas" class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ $subKegiatan->pagu > 0 ? min(100, ($kas->total / $subKegiatan->pagu) * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Akumulasi Rencana Jan s/d Des</span>
                    </div>
                </div>

                <!-- Card 3: Selisih Keseimbangan (Dinamis Emerald / Rose) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Selisih Keseimbangan</span>
                            <span id="badgeStatusBalance" class="px-2 py-0.5 rounded-full text-[11px] font-extrabold font-tabular border">
                                Validasi
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1" id="labelSelisih">
                            Rp {{ number_format($subKegiatan->pagu - $kas->total, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div id="barBalance" class="h-full rounded-full transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span id="teksBalanceDetail" class="text-[11px] font-medium flex items-center gap-1.5">
                            <i data-lucide="scale" class="w-3.5 h-3.5"></i>
                            <span>Harus Seimbang (Rp 0)</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. FORM GRID 12 BULAN (SECTION CARD KEDUA)                               -->
    <!-- ========================================================================= -->
    <form action="{{ route('anggaran-kas.simpan', $subKegiatan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="calendar-range" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Alokasi Rencana Belanja Bulanan (Rp)
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                            Masukkan nominal rencana kas per bulan atau gunakan tombol distribusi otomatis
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-xl font-bold" onclick="distribusiRata()">
                        <i data-lucide="split" class="w-3.5 h-3.5"></i>
                        <span>Bagi Rata (12 Bulan)</span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-xl font-bold" onclick="distribusiTriwulan()">
                        <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i>
                        <span>Pola Standar (15%-25%-35%-25%)</span>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-xl font-bold" onclick="resetNol()">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset Nol</span>
                    </button>
                </div>
            </div>

            <div class="pt-4">
                @php
                    $triwulan = [
                        ['nama' => 'Triwulan I (Januari - Maret)', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200/70', 'stripe' => 'from-blue-600 to-blue-400', 'bulan' => ['januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret']],
                        ['nama' => 'Triwulan II (April - Juni)', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'stripe' => 'from-emerald-600 to-emerald-400', 'bulan' => ['april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni']],
                        ['nama' => 'Triwulan III (Juli - September)', 'badge' => 'bg-sky-50 text-sky-700 border-sky-200/70', 'stripe' => 'from-sky-600 to-sky-400', 'bulan' => ['juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September']],
                        ['nama' => 'Triwulan IV (Oktober - Desember)', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'stripe' => 'from-amber-500 to-amber-300', 'bulan' => ['oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember']],
                    ];
                @endphp

                @foreach($triwulan as $tw)
                <div class="mb-4 bar-row-item">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold border {{ $tw['badge'] }}">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            {{ $tw['nama'] }}
                        </span>
                        <span class="text-xs text-slate-700 font-extrabold font-tabular subtotal-tw" id="subtotal-tw-{{ $loop->index }}">
                            Subtotal: Rp 0
                        </span>
                    </div>
                    
                    <div class="row g-3">
                        @foreach($tw['bulan'] as $blnKey => $blnLabel)
                        <div class="col-md-4">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                                <span>{{ $blnLabel }}</span>
                                <span class="text-[11px] text-slate-600 font-medium">Bulan</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-slate-500 font-bold border-r-0">Rp</span>
                                <input type="number" step="any" name="{{ $blnKey }}" data-tw="{{ $loop->parent->index }}" class="form-control input-bulan font-bold font-tabular text-slate-800"
                                    value="{{ old($blnKey, $kas->$blnKey ?? 0) }}" placeholder="0">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="row g-3 border-t border-slate-100 pt-4 mt-2">
                    <div class="col-md-4">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Status Validasi Kas</label>
                        <select name="status" class="form-select form-select-sm font-bold rounded-xl" required>
                            <option value="DRAFT" {{ $kas->status === 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                            <option value="VALIDASI" {{ $kas->status === 'VALIDASI' ? 'selected' : '' }}>VALIDASI</option>
                            <option value="BALANCE" {{ $kas->status === 'BALANCE' ? 'selected' : '' }}>BALANCE</option>
                            <option value="FINAL" {{ $kas->status === 'FINAL' ? 'selected' : '' }}>FINAL</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Catatan / Keterangan Kas</label>
                        <input type="text" name="catatan" class="form-control form-control-sm rounded-xl" value="{{ old('catatan', $kas->catatan) }}" placeholder="Catatan perencanaan penarikan dana bulanan">
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-50 border-t border-slate-100 p-4 -mx-4 -mb-4 sm:-mx-5 sm:-mb-5 mt-5 flex flex-wrap justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium" id="teksBalance"></span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('anggaran-kas.index') }}" class="btn btn-outline-secondary btn-sm rounded-xl font-bold">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-sm px-4 rounded-xl font-bold">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan Anggaran Kas</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('skrip-tambahan')
<script>
    function hitungTotal() {
        const paguDpa = parseFloat(document.getElementById('labelPaguDpa').dataset.pagu) || 0;
        let total = 0;
        const twTotals = [0, 0, 0, 0];

        document.querySelectorAll('.input-bulan').forEach(input => {
            const val = parseFloat(input.value) || 0;
            total += val;
            const twIdx = parseInt(input.dataset.tw);
            if (!isNaN(twIdx) && twTotals[twIdx] !== undefined) {
                twTotals[twIdx] += val;
            }
        });

        twTotals.forEach((twVal, idx) => {
            const elem = document.getElementById('subtotal-tw-' + idx);
            if (elem) {
                const persen = paguDpa > 0 ? ((twVal / paguDpa) * 100).toFixed(1) : 0;
                elem.innerText = 'Subtotal: Rp ' + twVal.toLocaleString('id-ID') + ' (' + persen + '%)';
            }
        });

        const selisih = paguDpa - total;

        document.getElementById('labelTotalInput').innerText = 'Rp ' + total.toLocaleString('id-ID');
        
        const badgePersen = document.getElementById('badgePersenInput');
        if (badgePersen) {
            const persenTotal = paguDpa > 0 ? ((total / paguDpa) * 100).toFixed(1) : 0;
            badgePersen.innerText = persenTotal + '%';
        }

        const barInput = document.getElementById('barInputKas');
        if (barInput) {
            const pct = paguDpa > 0 ? Math.min(100, (total / paguDpa) * 100) : 0;
            barInput.style.width = pct + '%';
        }

        const selisihElem = document.getElementById('labelSelisih');
        const teksBalance = document.getElementById('teksBalance');
        const badgeStatus = document.getElementById('badgeStatusBalance');
        const teksDetail = document.getElementById('teksBalanceDetail');
        const barBalance = document.getElementById('barBalance');

        if (Math.abs(selisih) < 0.01) {
            selisihElem.className = 'text-xl sm:text-2xl font-black tracking-tight font-tabular mb-1 text-emerald-600';
            selisihElem.innerText = 'Rp 0 (SEIMBANG)';
            
            badgeStatus.className = 'px-2 py-0.5 rounded-full text-[11px] font-extrabold font-tabular bg-emerald-50 text-emerald-700 border border-emerald-200/70';
            badgeStatus.innerText = '100% Balance';
            
            teksDetail.className = 'text-[11px] font-semibold text-emerald-600 flex items-center gap-1.5';
            teksDetail.innerHTML = '<i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i><span>Alokasi Sempurna & Seimbang</span>';
            
            if (barBalance) {
                barBalance.className = 'h-full rounded-full bg-emerald-500 transition-all duration-500';
            }

            teksBalance.className = 'text-xs font-bold text-emerald-600 flex items-center gap-1.5';
            teksBalance.innerHTML = '<i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i><span>Anggaran kas seimbang 100% dengan pagu DPA.</span>';
        } else {
            selisihElem.className = 'text-xl sm:text-2xl font-black tracking-tight font-tabular mb-1 text-rose-600';
            selisihElem.innerText = (selisih > 0 ? '+ ' : '') + 'Rp ' + selisih.toLocaleString('id-ID');
            
            badgeStatus.className = 'px-2 py-0.5 rounded-full text-[11px] font-extrabold font-tabular bg-rose-50 text-rose-700 border border-rose-200/70';
            badgeStatus.innerText = 'Selisih Pagu';

            teksDetail.className = 'text-[11px] font-semibold text-rose-600 flex items-center gap-1.5';
            teksDetail.innerHTML = '<i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-600"></i><span>Terdapat Selisih Rp ' + Math.abs(selisih).toLocaleString('id-ID') + '</span>';

            if (barBalance) {
                barBalance.className = 'h-full rounded-full bg-rose-500 transition-all duration-500';
            }

            teksBalance.className = 'text-xs font-bold text-rose-600 flex items-center gap-1.5';
            teksBalance.innerHTML = '<i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i><span>Terdapat selisih Rp ' + Math.abs(selisih).toLocaleString('id-ID') + ' dari pagu DPA.</span>';
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function distribusiRata() {
        const paguDpa = parseFloat(document.getElementById('labelPaguDpa').dataset.pagu) || 0;
        const perBulan = Math.floor(paguDpa / 12);
        const inputs = Array.from(document.querySelectorAll('.input-bulan'));
        let alokasiBerjalan = 0;

        inputs.forEach((input, index) => {
            if (index === inputs.length - 1) {
                input.value = paguDpa - alokasiBerjalan;
            } else {
                input.value = perBulan;
                alokasiBerjalan += perBulan;
            }
        });
        hitungTotal();
    }

    function distribusiTriwulan() {
        const paguDpa = parseFloat(document.getElementById('labelPaguDpa').dataset.pagu) || 0;
        // Pola: TW1 = 15% (5%, 5%, 5%), TW2 = 25% (8%, 8%, 9%), TW3 = 35% (11%, 12%, 12%), TW4 = 25% (8%, 8%, 9%)
        const proporsi = [0.05, 0.05, 0.05, 0.08, 0.08, 0.09, 0.11, 0.12, 0.12, 0.08, 0.08, 0.09];
        const inputs = Array.from(document.querySelectorAll('.input-bulan'));
        let alokasiBerjalan = 0;

        inputs.forEach((input, index) => {
            if (index === inputs.length - 1) {
                input.value = paguDpa - alokasiBerjalan;
            } else {
                const val = Math.round(paguDpa * proporsi[index]);
                input.value = val;
                alokasiBerjalan += val;
            }
        });
        hitungTotal();
    }

    function resetNol() {
        document.querySelectorAll('.input-bulan').forEach(input => {
            input.value = 0;
        });
        hitungTotal();
    }

    document.querySelectorAll('.input-bulan').forEach(input => {
        input.addEventListener('input', hitungTotal);
    });

    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endpush
