@extends('layouts.app')

@section('judul', 'Data Master SKPD - Program Kerja')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="database" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Data Master SKPD</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Data Master SKPD (Program Kerja)
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Master program kerja anggaran, alokasi pagu belanja induk, dan monitoring serapan realisasi TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahProgram">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Tambah Program</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        @php
            $totPagu = $daftarProgram->sum('pagu');
            $totReal = $daftarProgram->sum('total_realisasi');
            $totSisa = $daftarProgram->sum('sisa_pagu');
            $persenTot = $totPagu > 0 ? round(($totReal / $totPagu) * 100, 1) : 0;
            $totKeg = $daftarProgram->sum(fn($p) => $p->kegiatan->count());
            $totSub = $daftarProgram->sum(fn($p) => $p->kegiatan->sum(fn($k) => $k->subKegiatan->count()));
        @endphp
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Total Pagu Program -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Pagu Program</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">
                                DPA MURNI
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            Rp {{ number_format($totPagu ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="layers" class="w-3 h-3 inline mr-1 text-blue-200"></i>{{ $daftarProgram->count() }} Program Kerja</span>
                        <span class="font-bold text-white">TA {{ $tahunAktif?->tahun ?? date('Y') }}</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Realisasi Keuangan -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Realisasi Keuangan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                {{ $persenTot }}% SERAPAN
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            Rp {{ number_format($totReal ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ min(100, $persenTot) }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">
                            Sisa Pagu: Rp {{ number_format($totSisa ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Struktur Turunan -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Hierarki Turunan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/60 font-tabular">
                                TERSTRUKTUR
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $totKeg }} Kegiatan &bull; {{ $totSub }} Sub
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">
                            Daftar rincian kerja Bidang Aplikasi Informatika
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Tab Bar Navigasi Terpadu 5 Tingkatan Data Master SKPD --}}
    <x-master-tabs />

    {{-- Notifikasi Sukses / Error --}}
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

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs flex items-center justify-between no-print" role="alert">
        <div class="flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
            <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
        </div>
        <button type="button" class="text-rose-700 hover:text-rose-900 cursor-pointer" onclick="this.parentElement.remove()">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs no-print" role="alert">
        <div class="flex items-start gap-2.5">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
            <div>
                <strong class="text-xs font-bold block mb-1">Terjadi kesalahan validasi:</strong>
                <ul class="text-xs space-y-0.5 ps-3 list-disc">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. TABEL PROGRAM KERJA (SECTION CARD KEDUA)                               -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="layers" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Daftar Program Kerja Anggaran
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Rincian kode program, pagu anggaran, realisasi kas SPJ, dan sisa pagu anggaran
                    </p>
                </div>
            </div>

            <!-- Controls: Search & Total Badge -->
            <div class="flex items-center gap-2 flex-wrap">
                <!-- Search Input -->
                <div class="relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="cariProgram" placeholder="Cari nama / kode program..." class="pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] w-48 sm:w-60 transition" />
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Total {{ $daftarProgram->count() }} Program</span>
                </span>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" id="tabelProgram" style="font-size:0.85rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 120px;">Kode Program</th>
                        <th>Uraian Program Kerja</th>
                        <th class="text-end" style="width: 150px;">Pagu DPA (Rp)</th>
                        <th class="text-end" style="width: 150px;">Realisasi SPJ (Rp)</th>
                        <th class="text-end" style="width: 140px;">Sisa Pagu (Rp)</th>
                        <th style="width: 150px;">Serapan</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th class="text-center kolom-aksi no-print" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBodyProgram">
                    @forelse($daftarProgram as $p)
                    <tr class="baris-program">
                        <td class="text-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/80 kol-kode">
                                {{ $p->kode }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-slate-800 kol-nama">{{ $p->nama }}</div>
                            <div class="text-xs text-slate-600 font-medium flex items-center gap-2 mt-0.5 flex-wrap">
                                <span><i data-lucide="folder-git-2" class="w-3 h-3 inline mr-0.5 text-slate-400"></i>{{ $p->kegiatan->count() }} Kegiatan</span>
                                <span>&bull;</span>
                                <span><i data-lucide="folder-tree" class="w-3 h-3 inline mr-0.5 text-slate-400"></i>{{ $p->kegiatan->sum(fn($k) => $k->subKegiatan->count()) }} Sub Kegiatan</span>
                                @if($p->keterangan)
                                <span>&bull;</span>
                                <span class="italic text-slate-500">{{ Str::limit($p->keterangan, 40) }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-end font-bold font-tabular text-slate-800 text-nowrap">
                            Rp {{ number_format($p->pagu ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-end font-bold font-tabular text-emerald-700 text-nowrap">
                            Rp {{ number_format($p->total_realisasi ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-end font-bold font-tabular {{ $p->sisa_pagu >= 0 ? 'text-[#1d4ed8]' : 'text-rose-600' }} text-nowrap">
                            Rp {{ number_format($p->sisa_pagu ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ min(100, $p->persen_serapan) }}%"></div>
                                </div>
                                <span class="text-xs font-black font-tabular text-slate-700 shrink-0">{{ $p->persen_serapan }}%</span>
                            </div>
                        </td>
                        <td class="text-center text-nowrap">
                            @if($p->status === 'Aktif')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap kolom-aksi no-print">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark p-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditProg{{ $p->id }}" title="Edit Program" style="border-radius:8px;">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                <form action="{{ route('program.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program {{ $p->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Program" style="border-radius:8px;">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-slate-400">
                            <i data-lucide="layers" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                            <div class="font-semibold">Belum ada data program kerja.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ========================================================================= --}}
{{-- MODALS: EDIT PROGRAM                                                      --}}
{{-- ========================================================================= --}}
@foreach($daftarProgram as $p)
<div class="modal fade" id="modalEditProg{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('program.update', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-200/80 shadow-2xs shrink-0">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Edit Program Kerja</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Kode: {{ $p->kode }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Kode Program <span class="text-rose-500">*</span></label>
                            <input type="text" name="kode" class="form-control form-control-sm rounded-lg font-mono font-bold" value="{{ $p->kode }}" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Status Program <span class="text-rose-500">*</span></label>
                            <select name="status" class="form-select form-select-sm rounded-lg" required>
                                <option value="Aktif" {{ $p->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" {{ $p->status === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Program Kerja <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-lg" value="{{ $p->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Pagu Anggaran Induk (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" name="pagu" class="form-control form-control-sm rounded-lg font-tabular" value="{{ $p->pagu }}" required min="0">
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Keterangan / Sasaran Program</label>
                        <textarea name="keterangan" class="form-control form-control-sm rounded-lg" rows="2">{{ $p->keterangan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- ========================================================================= --}}
{{-- MODALS: TAMBAH PROGRAM                                                    --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalTambahProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('program.store') }}" method="POST">
                @csrf
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Tambah Program Kerja Baru</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Daftarkan entitas program kerja anggaran baru</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Kode Program <span class="text-rose-500">*</span></label>
                            <input type="text" name="kode" class="form-control form-control-sm rounded-lg font-mono font-bold" placeholder="e.g. 2.16.05" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Status Program <span class="text-rose-500">*</span></label>
                            <select name="status" class="form-select form-select-sm rounded-lg" required>
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Program Kerja <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-lg" placeholder="Contoh: PROGRAM APLIKASI INFORMATIKA" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Pagu Anggaran Induk (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" name="pagu" class="form-control form-control-sm rounded-lg font-tabular" placeholder="Contoh: 7577194702" required min="0">
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Keterangan / Sasaran Program</label>
                        <textarea name="keterangan" class="form-control form-control-sm rounded-lg" rows="2" placeholder="Uraian ringkas atau sasaran kerja program..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan Program</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('skrip-tambahan')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.lucide) {
            lucide.createIcons();
        }

        // Live table search
        const inputCari = document.getElementById('cariProgram');
        const rows = document.querySelectorAll('.baris-program');

        if (inputCari && rows.length > 0) {
            inputCari.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(function(row) {
                    const nama = row.querySelector('.kol-nama')?.textContent.toLowerCase() || '';
                    const kode = row.querySelector('.kol-kode')?.textContent.toLowerCase() || '';
                    if (nama.includes(keyword) || kode.includes(keyword)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endpush

