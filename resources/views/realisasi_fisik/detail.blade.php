@extends('layouts.app')

@section('judul', 'Input & Matriks Realisasi Fisik')

@push('style-tambahan')
<style>
    /* Hilangkan panah spinner bawaan browser pada input angka agar hemat ruang */
    .input-bulan,
    .input-bobot {
        -moz-appearance: textfield !important;
    }
    .input-bulan::-webkit-outer-spin-button,
    .input-bulan::-webkit-inner-spin-button,
    .input-bobot::-webkit-outer-spin-button,
    .input-bobot::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }
    
    .input-bulan {
        width: 100% !important;
        min-width: 48px !important;
        max-width: 62px !important;
        height: 34px !important;
        padding: 0.25rem 0.2rem !important;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        text-align: center !important;
        border-radius: 8px !important;
        border: 1.5px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        display: inline-block !important;
        margin: 0 auto !important;
        box-sizing: border-box !important;
        transition: all 0.15s ease !important;
    }
    .input-bulan:hover {
        border-color: #94a3b8 !important;
    }
    .input-bulan:focus {
        border-color: #1d4ed8 !important;
        outline: none !important;
        box-shadow: 0 0 0 2.5px rgba(29, 78, 216, 0.2) !important;
        background-color: #ffffff !important;
    }
    .input-bulan.bulan-aktif {
        border-color: #3b82f6 !important;
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    
    .input-bobot {
        width: 100% !important;
        min-width: 68px !important;
        height: 34px !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.84rem !important;
        font-weight: 800 !important;
        text-align: center !important;
        border-radius: 8px !important;
        border: 1.5px solid #bfdbfe !important;
        background-color: #ffffff !important;
        color: #1d4ed8 !important;
        display: inline-block !important;
        box-sizing: border-box !important;
        transition: all 0.15s ease !important;
    }
    .input-bobot:focus {
        border-color: #1d4ed8 !important;
        outline: none !important;
        box-shadow: 0 0 0 2.5px rgba(29, 78, 216, 0.2) !important;
    }

    .col-bulan {
        width: 58px !important;
        min-width: 58px !important;
        padding: 4px 3px !important;
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>
@endpush

@php
    $bulanSekarang = (int) date('n');
@endphp

@section('konten')
<div class="space-y-4">

    <!-- NOTIFIKASI & FEEDBACK -->
    @if(session('sukses'))
    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2 shadow-2xs">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
        <span>{{ session('sukses') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2 shadow-2xs">
        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1 shadow-2xs">
        <div class="font-bold flex items-center gap-2 text-rose-900">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600 shrink-0"></i>
            <span>Terdapat kesalahan validasi pengisian matriks:</span>
        </div>
        <ul class="list-disc ps-5 space-y-0.5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- HEADER UTAMA -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="activity" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">&bull;</span>
                        <span class="text-[11px] font-semibold text-slate-500">Matriks Fisik Tahapan</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        Matriks Realisasi Fisik Bulanan
                    </h1>
                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                        <span class="font-mono text-xs font-extrabold text-[#1d4ed8] bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-200/70">
                            {{ $subKegiatan->kode }}
                        </span>
                        <span class="text-xs font-bold text-slate-800">{{ $subKegiatan->nama }}</span>
                    </div>
                </div>
            </div>

            <!-- Right: Pagu & Back Button -->
            <div class="flex items-center gap-3 shrink-0 no-print">
                <div class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-end">
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Pagu Anggaran</span>
                    <span class="font-mono font-black text-[#1d4ed8] text-sm sm:text-base">Rp {{ number_format($subKegiatan->pagu ?? 0, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('realisasi-fisik.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MATRIKS TABEL CARD -->
    <div class="section-card p-0 bg-white relative overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="table" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Tabel Matriks Realisasi Fisik (Format DPA Aptika)
                    </h2>
                    <p class="text-xs text-slate-500 font-medium m-0 mt-0.5">
                        Masukkan tahapan, bobot (%), serta progres kumulatif bulanan (Januari s/d Desember)
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('realisasi-fisik.simpan', $subKegiatan->id) }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-center tabel-matriks-fisik" style="font-size:0.82rem; border-color: #e2e8f0;">
                    <thead class="align-middle" style="background: #f8fafc; color: #475569; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">
                        <tr>
                            <th rowspan="2" style="width: 45px; min-width: 45px;" class="text-center">No</th>
                            <th rowspan="2" style="min-width: 260px;" class="text-start">Tahapan Pelaksanaan Kegiatan</th>
                            <th rowspan="2" style="width: 95px; min-width: 95px;">Waktu</th>
                            <th rowspan="2" style="width: 90px; min-width: 90px;" class="bg-blue-50/70 text-[#1d4ed8]">Bobot (%)</th>
                            <th colspan="3" class="bg-blue-50 text-blue-800 border-b border-blue-200 font-extrabold">Triwulan I</th>
                            <th colspan="3" class="bg-sky-50 text-sky-800 border-b border-sky-200 font-extrabold">Triwulan II</th>
                            <th colspan="3" class="bg-amber-50 text-amber-800 border-b border-amber-200 font-extrabold">Triwulan III</th>
                            <th colspan="3" class="bg-emerald-50 text-emerald-800 border-b border-emerald-200 font-extrabold">Triwulan IV</th>
                        </tr>
                        <tr>
                            <th class="col-bulan bg-blue-50/50 {{ $bulanSekarang == 1 ? 'bg-blue-100 font-black text-blue-700' : '' }}">Jan</th>
                            <th class="col-bulan bg-blue-50/50 {{ $bulanSekarang == 2 ? 'bg-blue-100 font-black text-blue-700' : '' }}">Feb</th>
                            <th class="col-bulan bg-blue-50/50 {{ $bulanSekarang == 3 ? 'bg-blue-100 font-black text-blue-700' : '' }}">Mar</th>
                            <th class="col-bulan bg-sky-50/50 {{ $bulanSekarang == 4 ? 'bg-sky-100 font-black text-sky-700' : '' }}">Apr</th>
                            <th class="col-bulan bg-sky-50/50 {{ $bulanSekarang == 5 ? 'bg-sky-100 font-black text-sky-700' : '' }}">Mei</th>
                            <th class="col-bulan bg-sky-50/50 {{ $bulanSekarang == 6 ? 'bg-sky-100 font-black text-sky-700' : '' }}">Jun</th>
                            <th class="col-bulan bg-amber-50/50 {{ $bulanSekarang == 7 ? 'bg-amber-100 font-black text-amber-700' : '' }}">Jul</th>
                            <th class="col-bulan bg-amber-50/50 {{ $bulanSekarang == 8 ? 'bg-amber-100 font-black text-amber-700' : '' }}">Ags</th>
                            <th class="col-bulan bg-amber-50/50 {{ $bulanSekarang == 9 ? 'bg-amber-100 font-black text-amber-700' : '' }}">Sep</th>
                            <th class="col-bulan bg-emerald-50/50 {{ $bulanSekarang == 10 ? 'bg-emerald-100 font-black text-emerald-700' : '' }}">Okt</th>
                            <th class="col-bulan bg-emerald-50/50 {{ $bulanSekarang == 11 ? 'bg-emerald-100 font-black text-emerald-700' : '' }}">Nov</th>
                            <th class="col-bulan bg-emerald-50/50 {{ $bulanSekarang == 12 ? 'bg-emerald-100 font-black text-emerald-700' : '' }}">Des</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Baris Acuan: Rencana Fisik (Target DPA) --}}
                        @if($subKegiatan->rencanaFisik->isNotEmpty())
                        @php $rfTarget = $subKegiatan->rencanaFisik->first(); @endphp
                        <tr class="bg-amber-50/30 text-slate-700 font-medium">
                            <td class="text-center"><i data-lucide="target" class="w-4 h-4 text-amber-600 inline"></i></td>
                            <td class="text-start ps-3 font-bold text-slate-800">
                                <span class="badge bg-amber-100 text-amber-800 border border-amber-200 me-1.5 text-[10px]">Target DPA</span>
                                Rencana Fisik Berjalan
                            </td>
                            <td class="text-center font-semibold">{{ $rfTarget->waktu ?? 'TW I-IV' }}</td>
                            <td class="text-center font-mono font-extrabold text-amber-700">{{ number_format($rfTarget->bobot_tahapan ?? 0, 0) }}%</td>
                            @foreach(['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'] as $kolom)
                            <td class="col-bulan text-center font-mono text-xs text-slate-700 bg-amber-50/20 font-bold">
                                {{ $rfTarget->$kolom ? (float)$rfTarget->$kolom . '%' : '-' }}
                            </td>
                            @endforeach
                        </tr>
                        @endif

                        {{-- Baris Input: Realisasi Fisik Nyata --}}
                        @php $totalBobot = 0; @endphp
                        @forelse($subKegiatan->realisasiFisikNyata as $idx => $pr)
                        @php $totalBobot += $pr->bobot_tahapan; @endphp
                        <tr>
                            <td class="font-mono font-bold text-slate-700">{{ $idx + 1 }}</td>
                            <td class="text-start p-1.5">
                                <input type="text" name="tahapan[{{ $pr->id }}][tahapan_pelaksanaan]" class="form-control form-control-sm border-slate-200 font-semibold text-slate-800" value="{{ $pr->tahapan_pelaksanaan }}" required>
                            </td>
                            <td class="p-1.5">
                                <input type="text" name="tahapan[{{ $pr->id }}][waktu]" class="form-control form-control-sm border-slate-200 text-center font-medium" value="{{ $pr->waktu }}" placeholder="TW I-IV">
                            </td>
                            <td class="p-1.5 bg-blue-50/20">
                                <input type="number" step="0.01" min="0" max="100" name="tahapan[{{ $pr->id }}][bobot_tahapan]" class="input-bobot" value="{{ (float)$pr->bobot_tahapan }}" required>
                            </td>
                            @foreach(['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'] as $bIdx => $kolom)
                            @php
                                $bNumber = $bIdx + 1;
                                $isCurrent = ($bNumber == $bulanSekarang);
                                $valBulan = $pr->$kolom !== null ? (float)$pr->$kolom : '';
                            @endphp
                            <td class="col-bulan {{ $isCurrent ? 'bg-blue-50/40' : '' }}">
                                <input type="number" 
                                    step="0.01" 
                                    min="0" 
                                    max="100" 
                                    name="tahapan[{{ $pr->id }}][{{ $kolom }}]" 
                                    class="input-bulan {{ $isCurrent ? 'bulan-aktif' : '' }}" 
                                    value="{{ $valBulan }}" 
                                    placeholder="0"
                                    title="Progres kumulatif bulan {{ ucfirst($kolom) }}">
                            </td>
                            @endforeach
                        </tr>
                        @empty
                        <tr>
                            <td colspan="16" class="text-center py-6 text-slate-400 font-medium">Belum ada rincian tahapan realisasi fisik.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50 font-bold">
                            <td colspan="3" class="text-end">Total Bobot:</td>
                            <td class="text-[#1d4ed8] font-mono text-sm text-center" id="labelTotalBobot">{{ number_format($totalBobot, 2) }}%</td>
                            <td colspan="12" class="text-start text-slate-500 text-xs ps-3 font-normal">
                                * Nilai progres bulanan merupakan capaian fisik kumulatif tahapan pada bulan bersangkutan (maksimal 100%).
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3 bg-slate-50/50">
                <small class="text-slate-500 flex items-center gap-1.5 font-medium">
                    <i data-lucide="info" class="w-4 h-4 text-blue-600"></i> Perubahan data fisik akan dicatat otomatis dalam jejak audit sistem.
                </small>
                @if(auth()->user()?->canEdit())
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs hover:shadow-md transition cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Matriks Realisasi Fisik</span>
                </button>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputBobots = document.querySelectorAll('.input-bobot');
        const labelTotalBobot = document.getElementById('labelTotalBobot');

        function hitungTotalBobot() {
            let total = 0;
            inputBobots.forEach(inp => {
                total += parseFloat(inp.value) || 0;
            });
            if (labelTotalBobot) {
                labelTotalBobot.textContent = total.toFixed(2) + '%';
            }
        }

        inputBobots.forEach(inp => {
            inp.addEventListener('input', hitungTotalBobot);
        });

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
