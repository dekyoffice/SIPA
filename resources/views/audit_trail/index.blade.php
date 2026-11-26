@extends('layouts.app')

@section('judul', 'Jejak Audit & Log Keamanan')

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
                    <i data-lucide="shield-alert" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Audit Trail</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Jejak Audit &amp; Log Keamanan
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Pencatatan real-time seluruh aktivitas pengguna, perubahan data anggaran, dan log otentikasi sistem
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <a href="{{ route('audit-trail.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition shadow-2xs">
                    <i data-lucide="sheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Export Log CSV</span>
                </a>
            </div>
        </div>

        <!-- Quick Access Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-4">
            
            <!-- Card 1: Total Log Aktivitas -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                            <i data-lucide="history" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Total Log Terkumpul</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                        Sistem SIPA
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ number_format($logs->total() ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Entri</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="activity" class="w-3 h-3 text-emerald-600"></i>
                    <span>Menampilkan {{ $logs->count() }} log pada halaman ini</span>
                </div>
            </div>

            <!-- Card 2: Modul Terpantau -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Modul Terpantau</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Cakupan
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ $daftarModul->count() }} <span class="text-xs font-semibold text-slate-500">Modul Entitas</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="shield-check" class="w-3 h-3 text-indigo-600"></i>
                    <span>Termasuk DPA, SPJ, Master Data &amp; Auth</span>
                </div>
            </div>

            <!-- Card 3: Variasi Aksi Terpantau -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="fingerprint" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-600">Jenis Operasi</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Integritas
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                    {{ $daftarAksi->count() }} <span class="text-xs font-semibold text-slate-500">Jenis Aksi</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                    <i data-lucide="lock" class="w-3 h-3 text-emerald-600"></i>
                    <span>Otomatis tercatat dengan timestamp &amp; IP</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TABEL LOG AUDIT (SECTION CARD KEDUA)                                   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card with Search & Filters -->
        <div class="pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="list-filter" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Riwayat Aktivitas &amp; Log Perubahan
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">
                            Filter berdasarkan pengguna, entitas modul, atau jenis operasi
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200 self-start sm:self-auto">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Total {{ $logs->total() }} Log</span>
                </span>
            </div>

            <!-- Filter Toolbar Form -->
            <form method="GET" action="{{ route('audit-trail.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5">
                <div class="lg:col-span-5 relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="q" class="w-full pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition" placeholder="Cari nama pengguna / entitas / detail..." value="{{ $q }}">
                </div>
                <div class="lg:col-span-3">
                    <select name="aksi" class="w-full px-2.5 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition" onchange="this.form.submit()">
                        <option value="">Semua Aksi</option>
                        @foreach($daftarAksi as $a)
                        @php
                        $labelAksi = match($a) {
                            'EKSPOR' => 'EXPORT',
                            'IMPOR'  => 'IMPORT',
                            default  => $a,
                        };
                        @endphp
                        <option value="{{ $a }}" {{ $aksi == $a ? 'selected' : '' }}>{{ $labelAksi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <select name="modul" class="w-full px-2.5 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition" onchange="this.form.submit()">
                        <option value="">Semua Modul</option>
                        @foreach($daftarModul as $m)
                        <option value="{{ $m }}" {{ $modul == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-1 flex items-center gap-1.5">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </button>
                    @if($q || $aksi || $modul)
                    <a href="{{ route('audit-trail.index') }}" class="inline-flex items-center justify-center px-2 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition" title="Reset Filter">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" style="font-size:0.83rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 140px;">Waktu Kejadian</th>
                        <th>Pengguna &amp; Role</th>
                        <th style="width: 110px;">Aksi</th>
                        <th style="width: 140px;">Modul</th>
                        <th>Entitas Terkait</th>
                        <th>Detail Aktivitas</th>
                        <th style="width: 110px;">Alamat IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $l)
                    <tr>
                        <td class="text-nowrap text-slate-500 text-xs font-medium font-tabular">
                            {{ date('d/m/Y H:i:s', strtotime($l->terjadi_pada)) }}
                        </td>
                        <td>
                            <div class="font-bold text-slate-800 text-xs">{{ $l->nama_pengguna }}</div>
                            <span class="inline-flex items-center px-1.5 py-0.2 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 mt-0.5">
                                {{ $l->role_guna ?? $l->role_pengguna }}
                            </span>
                        </td>
                        <td>
                            @php
                                $badgeAksi = match($l->aksi) {
                                    'LOGIN', 'LOGOUT'   => 'bg-blue-50 text-[#1d4ed8] border-blue-200',
                                    'TAMBAH', 'UNGGAH'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'UBAH', 'UBAH_STATUS'=> 'bg-amber-50 text-amber-700 border-amber-200',
                                    'HAPUS'             => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'SIMPAN_MASSAL', 'EXPORT', 'EKSPOR', 'IMPORT', 'IMPOR' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    default             => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $badgeAksi }} text-nowrap">
                                {{ $l->aksi }}
                            </span>
                        </td>
                        <td>
                            <span class="font-semibold text-slate-700 text-xs">{{ $l->jenis_entitas }}</span>
                        </td>
                        <td>
                            <span class="text-slate-800 text-xs font-medium">{{ $l->nama_entitas ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-slate-500 text-xs leading-relaxed">{{ $l->detail ?? '-' }}</span>
                        </td>
                        <td class="font-mono text-xs text-slate-500 text-nowrap">
                            {{ $l->alamat_ip ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                <i data-lucide="shield-alert" class="w-6 h-6"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-600">Belum Ada Riwayat Log Audit</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Aktivitas sistem akan otomatis tercatat pada daftar ini</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2">
            {{ $logs->links() }}
        </div>
        @endif

    </div>

</div>
@endsection

