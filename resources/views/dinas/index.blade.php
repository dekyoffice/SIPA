@extends('layouts.app')

@section('judul', 'Profil SKPD & Instansi')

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
                    <i data-lucide="building-2" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <!-- Eyebrow Badges & Hierarchy -->
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Pemerintah Provinsi Kalimantan Barat</span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-bold text-blue-700">Data Master Organisasi</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Profil SKPD &amp; Instansi Induk
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Informasi resmi Satuan Kerja Perangkat Daerah (SKPD), pagu anggaran induk, dan pejabat pengelola anggaran TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>{{ $dinas->count() }} Entitas SKPD</span>
                </span>
                @if(auth()->user()->isSuperadmin())
                <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahDinas">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Tambah SKPD</span>
                </button>
                @endif
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        @php
            $skpdUtama = $dinas->first();
            $totalPaguSKPD = $dinas->sum('total_anggaran');
        @endphp
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Total Pagu Anggaran Induk SKPD -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Pagu Induk SKPD</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">
                                DPA MURNI
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            Rp {{ number_format($totalPaguSKPD ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="file-check" class="w-3 h-3 inline mr-1 text-blue-200"></i>Pagu Total DPA Induk</span>
                        <span class="font-bold text-white">TA {{ $tahunAktif?->tahun ?? date('Y') }}</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Identitas SKPD -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Identitas Nomenklatur</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                PEMPROV KALBAR
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $dinas->count() }} Satuan Kerja
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium truncate block">
                            Dinas Komunikasi dan Informatika Provinsi Kalimantan Barat
                        </span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Pengguna Anggaran (PA) -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pengguna Anggaran (PA)</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/60 font-tabular">
                                KEPALA DINAS
                            </span>
                        </div>
                        <div class="text-lg sm:text-xl font-black tracking-tight text-slate-800 mb-1 truncate" title="{{ $skpdUtama?->nama_kepala ?: 'Belum diisi' }}">
                            {{ $skpdUtama?->nama_kepala ? Str::limit($skpdUtama->nama_kepala, 22) : 'Belum Dikonfigurasi' }}
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium truncate block font-mono">
                            NIP: {{ $skpdUtama?->nip_kepala ?: '-' }}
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
    <!-- 2. DAFTAR PROFIL SKPD & INSTANSI (SECTION CARD KEDUA)                     -->
    <!-- ========================================================================= -->
    @foreach($dinas as $d)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        
        {{-- Sisi Kiri: Form Profil SKPD & Pejabat Pengelola (8 Kolom) --}}
        <div class="lg:col-span-8">
            <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden h-full flex flex-col justify-between">
                <div>
                    <!-- Header Form -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                                <i data-lucide="building" class="w-4.5 h-4.5"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                                    Informasi Satuan Kerja Perangkat Daerah (SKPD)
                                </h2>
                                <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                                    Kodefikasi Kemendagri, nomenklatur unit kerja, dan alokasi pagu DPA induk
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold bg-slate-50 text-slate-700 border border-slate-200 shrink-0">
                            {{ $d->kode }}
                        </span>
                    </div>

                    <!-- Form Update Profil SKPD -->
                    <form action="{{ route('dinas.update', $d->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <!-- Baris 1: Kode SKPD & Nama SKPD -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-4">
                                    <label class="form-label text-xs font-bold text-slate-700 mb-1">Kodefikasi SKPD</label>
                                    <input type="text" class="form-control form-control-sm rounded-lg bg-slate-50 font-mono text-xs font-bold text-slate-600" value="{{ $d->kode }}" readonly>
                                    <span class="text-[10px] text-slate-400 mt-0.5 block">Kode rekening urusan &amp; SKPD</span>
                                </div>
                                <div class="sm:col-span-8">
                                    <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Resmi SKPD <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nama" class="form-control form-control-sm rounded-lg font-semibold text-slate-800" value="{{ $d->nama }}" required>
                                </div>
                            </div>

                            <!-- Baris 2: Total Pagu Anggaran Induk -->
                            <div>
                                <label class="form-label text-xs font-bold text-slate-700 mb-1">Total Pagu Anggaran Induk SKPD (Rp) <span class="text-rose-500">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-slate-100 text-slate-700 font-bold text-xs px-3 border-slate-300" style="border-top-right-radius: 0 !important; border-bottom-right-radius: 0 !important;">Rp</span>
                                    <input type="number" name="total_anggaran" id="inputTotalPaguDinas" class="form-control font-black font-tabular text-sm text-slate-800 border-slate-300" style="border-top-left-radius: 0 !important; border-bottom-left-radius: 0 !important; padding-left: 0.75rem !important;" value="{{ (int) round($d->total_anggaran) }}" required step="1" oninput="updateNominalPaguLive(this.value)">
                                </div>
                                <div class="flex items-center justify-between text-xs text-slate-500 mt-1">
                                    <span>Nominal Terformat:</span>
                                    <span id="labelNominalTerformat" class="font-bold text-[#1d4ed8] font-tabular">Rp {{ number_format($d->total_anggaran, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Divider: Pejabat Pengelola -->
                            <div class="pt-2">
                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 mb-3 flex items-center gap-2">
                                    <i data-lucide="users" class="w-4 h-4 text-[#1d4ed8]"></i>
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Pejabat Penatausahaan Keuangan &amp; Pelaksana Teknis</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    
                                    <!-- Kotak Kepala Dinas (PA) -->
                                    <div class="p-3.5 rounded-xl border border-blue-100 bg-blue-50/30">
                                        <div class="flex items-center gap-2 mb-2.5">
                                            <div class="w-6 h-6 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center font-bold text-xs shrink-0">
                                                <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                                            </div>
                                            <h3 class="text-xs font-extrabold text-[#1d4ed8] m-0">Kepala Dinas (Pengguna Anggaran)</h3>
                                        </div>
                                        <div class="space-y-2">
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">Nama &amp; Gelar Kepala Dinas</label>
                                                <input type="text" name="nama_kepala" class="form-control form-control-sm rounded-lg bg-white" value="{{ $d->nama_kepala }}" placeholder="Nama beserta gelar PA">
                                            </div>
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">NIP Kepala Dinas</label>
                                                <input type="text" name="nip_kepala" class="form-control form-control-sm rounded-lg bg-white font-mono" value="{{ $d->nip_kepala }}" placeholder="18 digit NIP PA">
                                            </div>
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">Pangkat / Golongan</label>
                                                <input type="text" name="pangkat_kepala" class="form-control form-control-sm rounded-lg bg-white" value="{{ $d->pangkat_kepala }}" placeholder="Contoh: Pembina Utama Muda (IV/c)">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kotak Kepala Bidang Aptika (PPTK) -->
                                    <div class="p-3.5 rounded-xl border border-emerald-100 bg-emerald-50/30">
                                        <div class="flex items-center gap-2 mb-2.5">
                                            <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                <i data-lucide="user-cog" class="w-3.5 h-3.5"></i>
                                            </div>
                                            <h3 class="text-xs font-extrabold text-emerald-700 m-0">Kepala Bidang Aptika / PPTK</h3>
                                        </div>
                                        <div class="space-y-2">
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">Nama Pejabat / PPTK</label>
                                                <input type="text" name="nama_pejabat" class="form-control form-control-sm rounded-lg bg-white" value="{{ $d->nama_pejabat }}" placeholder="Nama beserta gelar PPTK">
                                            </div>
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">NIP Pejabat / PPTK</label>
                                                <input type="text" name="nip_pejabat" class="form-control form-control-sm rounded-lg bg-white font-mono" value="{{ $d->nip_pejabat }}" placeholder="18 digit NIP PPTK">
                                            </div>
                                            <div>
                                                <label class="form-label text-[11px] font-bold text-slate-600 mb-0.5">Pangkat / Golongan</label>
                                                <input type="text" name="pangkat_pejabat" class="form-control form-control-sm rounded-lg bg-white" value="{{ $d->pangkat_pejabat }}" placeholder="Contoh: Penata Tingkat I (III/d)">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Footer Form Actions -->
                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                @if(auth()->user()->isSuperadmin() && $dinas->count() > 1)
                                    @php
                                        $hasTurunan = $d->program()->count() > 0;
                                    @endphp
                                    @if($hasTurunan)
                                    <button type="button" onclick="alert('SKPD ini tidak dapat dihapus karena merupakan SKPD Induk yang menaungi {{ $d->program()->count() }} Program Kerja serta seluruh data Kegiatan, Sub Kegiatan, Rekening Belanja, dan Transaksi SPJ aktif.')" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 rounded-xl cursor-not-allowed" title="Terkunci: Menaungi Data Program & SPJ">
                                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span>SKPD Terkunci (Ada Data Anggaran)</span>
                                    </button>
                                    @else
                                    <button type="button" onclick="if(confirm('Hapus entitas SKPD {{ $d->nama }}?')) document.getElementById('formHapusDinas{{ $d->id }}').submit();" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Hapus SKPD</span>
                                    </button>
                                    @endif
                                @endif
                            </div>

                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Simpan Perubahan Profil</span>
                            </button>
                        </div>
                    </form>
                    @if(auth()->user()->isSuperadmin() && $dinas->count() > 1)
                    <form id="formHapusDinas{{ $d->id }}" action="{{ route('dinas.destroy', $d->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Kartu Profil Visual & Pengendalian Anggaran (4 Kolom) --}}
        <div class="lg:col-span-4 space-y-4">
            
            <!-- Card Profil Instansi -->
            <div class="section-card p-5 bg-white relative overflow-hidden text-center shadow-2xs">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center mx-auto mb-3 shadow-md shadow-blue-600/20">
                    <i data-lucide="landmark" class="w-8 h-8"></i>
                </div>
                <h3 class="text-sm font-black text-slate-800 mb-1 leading-snug">
                    {{ $d->nama }}
                </h3>
                <p class="text-xs text-slate-600 font-medium mb-3">
                    Pemerintah Provinsi Kalimantan Barat
                </p>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold font-mono bg-blue-50 text-[#1d4ed8] border border-blue-200">
                    <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                    <span>{{ $d->kode }}</span>
                </div>
                <div class="pt-3.5 mt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-600 font-medium">Pagu DPA SKPD:</span>
                    <span class="font-bold text-slate-800 font-tabular">Rp {{ number_format($d->total_anggaran, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Card Pengendalian Anggaran Terpusat (SIPA) -->
            <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden shadow-2xs">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200/80 shadow-2xs shrink-0 mt-0.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-extrabold text-slate-800 mb-1 leading-snug">
                            Pengendalian Anggaran Terpusat
                        </h4>
                        <p class="text-xs text-slate-500 leading-relaxed m-0">
                            Sistem SIPA terkonfigurasi khusus untuk pengendalian perencanaan, anggaran kas, realisasi fisik dan pertanggungjawaban SPJ <strong>Bidang Aplikasi Informatika (Aptika)</strong> Dinas Komunikasi dan Informatika Provinsi Kalimantan Barat.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
    @endforeach

</div>

{{-- ========================================================================= --}}
{{-- MODALS: TAMBAH ENTITAS SKPD (SUPERADMIN)                                  --}}
{{-- ========================================================================= --}}
@if(auth()->user()->isSuperadmin())
<div class="modal fade" id="modalTambahDinas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('dinas.store') }}" method="POST">
                @csrf
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Tambah Entitas SKPD Baru</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Daftarkan satuan kerja perangkat daerah baru ke sistem</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Kodefikasi SKPD <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode" class="form-control form-control-sm rounded-lg font-mono" placeholder="Contoh: 2.16.03.1.00.0.00.01.0000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Resmi SKPD <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-lg" placeholder="Contoh: DINAS KOMUNIKASI DAN INFORMATIKA" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Total Pagu Anggaran Induk (Rp) <span class="text-rose-500">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-slate-100 text-slate-700 font-bold text-xs px-3 border-slate-300" style="border-top-right-radius: 0 !important; border-bottom-right-radius: 0 !important;">Rp</span>
                            <input type="number" name="total_anggaran" class="form-control font-bold font-tabular text-sm text-slate-800 border-slate-300" style="border-top-left-radius: 0 !important; border-bottom-left-radius: 0 !important; padding-left: 0.75rem !important;" placeholder="Contoh: 7577194702" required min="0" step="any">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Kepala Dinas</label>
                            <input type="text" name="nama_kepala" class="form-control form-control-sm rounded-lg" placeholder="Nama beserta gelar">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">NIP Kepala Dinas</label>
                            <input type="text" name="nip_kepala" class="form-control form-control-sm rounded-lg font-mono" placeholder="NIP">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Pangkat / Golongan Kepala Dinas</label>
                        <input type="text" name="pangkat_kepala" class="form-control form-control-sm rounded-lg" placeholder="Contoh: Pembina Utama Muda (IV/c)">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Pejabat / PPTK</label>
                            <input type="text" name="nama_pejabat" class="form-control form-control-sm rounded-lg" placeholder="Nama beserta gelar">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">NIP Pejabat / PPTK</label>
                            <input type="text" name="nip_pejabat" class="form-control form-control-sm rounded-lg font-mono" placeholder="NIP">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Pangkat / Golongan Pejabat / PPTK</label>
                        <input type="text" name="pangkat_pejabat" class="form-control form-control-sm rounded-lg" placeholder="Contoh: Penata Tingkat I (III/d)">
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan SKPD Baru</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('skrip-tambahan')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });

    function updateNominalPaguLive(val) {
        const el = document.getElementById('labelNominalTerformat');
        if (!el) return;
        const num = parseFloat(val);
        if (isNaN(num) || num <= 0) {
            el.textContent = 'Rp 0';
        } else {
            el.textContent = 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }
    }
</script>
@endpush
@endsection

