@extends('layouts.app')

@section('judul', 'Manajemen Pengguna')

@section('konten')
@php
    $totalUsers = $pengguna->total();
    $totalAktif = \App\Models\User::where('is_aktif', true)->count();
    $totalSuperadmin = \App\Models\User::where('role', 'SUPERADMIN')->count();
    $totalOperator = \App\Models\User::where('role', 'OPERATOR')->count();
    $totalViewer = \App\Models\User::where('role', 'VIEWER')->count();
@endphp
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="users" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Otorisasi &amp; Hak Akses</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Manajemen Pengguna
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Kelola akun aparatur, pembagian hak akses (Superadmin, Operator, Viewer), dan status keamanan sistem SIPA
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Pengguna</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Total Pengguna -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Total Akun Terdaftar</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">
                                SIPA ACCESS
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            {{ $totalUsers }} Pengguna
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="shield-check" class="w-3 h-3 inline mr-1 text-blue-200"></i>Otorisasi Terdaftar</span>
                        <span class="font-bold text-white">{{ $totalSuperadmin }} SA • {{ $totalOperator }} OP</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Status Akun Aktif -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Akun Aktif</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 font-tabular border border-emerald-200/60">
                                {{ $totalUsers > 0 ? round(($totalAktif / $totalUsers) * 100) : 0 }}% AKTIF
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $totalAktif }} Akun Aktif
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: {{ $totalUsers > 0 ? round(($totalAktif / $totalUsers) * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">
                            @if($totalUsers - $totalAktif > 0)
                                {{ $totalUsers - $totalAktif }} Akun nonaktif / ditangguhkan
                            @else
                                Seluruh akun terverifikasi dan aktif
                            @endif
                        </span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Pembagian Role Otorisasi -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Distribusi Level Akses</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] border border-blue-200/60 font-tabular">
                                3 HAK AKSES
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $totalOperator }} Operator
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: {{ $totalUsers > 0 ? round(($totalOperator / $totalUsers) * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">{{ $totalSuperadmin }} Superadmin, {{ $totalViewer }} Viewer Pimpinan</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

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
    <!-- 2. TABEL PENGGUNA & HAK AKSES SIPA (SECTION CARD KEDUA)                   -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="shield-check" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Daftar Pengguna &amp; Hak Akses SIPA
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Hierarki otorisasi pengguna, status aktif akun, dan riwayat kredensial aparatur sipil
                    </p>
                </div>
            </div>

            <!-- Controls: Search & Total Badge -->
            <div class="flex items-center gap-2 flex-wrap">
                <!-- Search Input -->
                <div class="relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="cariPengguna" placeholder="Cari nama / username / NIP..." class="pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] w-48 sm:w-64 transition" />
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Total {{ $pengguna->total() }} Pengguna</span>
                </span>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-sipa" id="tabelPengguna" style="font-size:0.85rem;">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Aparatur / Pengguna</th>
                        <th>NIP &amp; Jabatan</th>
                        <th>Bidang / Unit Kerja</th>
                        <th class="text-center" style="width: 140px;">Role Otorisasi</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th style="width: 130px;" class="text-center kolom-aksi no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBodyPengguna">
                    @forelse($pengguna as $idx => $u)
                    <tr class="baris-pengguna">
                        <td class="text-muted text-center text-nowrap font-medium">{{ $pengguna->firstItem() + $idx }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl {{ strtoupper($u->role) === 'SUPERADMIN' ? 'bg-indigo-100 text-indigo-700' : (strtoupper($u->role) === 'OPERATOR' ? 'bg-blue-100 text-[#1d4ed8]' : 'bg-slate-100 text-slate-700') }} flex items-center justify-center font-black text-xs shrink-0 shadow-2xs">
                                    {{ strtoupper(substr($u->nama_lengkap, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-slate-800 kol-nama">{{ $u->nama_lengkap }}</div>
                                    <div class="text-xs text-slate-600 font-medium kol-user flex items-center gap-1.5 mt-0.5">
                                        <span class="text-slate-600 font-semibold font-mono">{{ $u->username }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span>{{ $u->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-slate-700 font-mono text-xs font-semibold kol-nip">{{ $u->nip ?: '-' }}</div>
                            <div class="text-slate-400 text-xs font-medium">{{ $u->jabatan ?: '-' }}</div>
                        </td>
                        <td>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                {{ $u->bidang ?: 'Bidang Aplikasi Informatika' }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            @if(strtoupper($u->role) === 'SUPERADMIN')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
                                    Superadmin
                                </span>
                            @elseif(strtoupper($u->role) === 'OPERATOR')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-50 text-[#1d4ed8] border border-blue-200/70">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5 text-[#1d4ed8]"></i>
                                    Operator
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200/70">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i>
                                    Viewer
                                </span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            @if($u->is_aktif)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                    <i data-lucide="x-circle" class="w-3 h-3 text-rose-600"></i>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap kolom-aksi no-print">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark p-1 px-2" title="Edit Akun Pengguna"
                                    data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $u->id }}" style="border-radius:8px;">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('pengguna.toggle-aktif', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $u->is_aktif ? 'secondary' : 'success' }} p-1 px-2"
                                        title="{{ $u->is_aktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}" style="border-radius:8px;">
                                        <i data-lucide="power" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                <form action="{{ route('pengguna.hapus', $u->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $u->nama_lengkap }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Pengguna" style="border-radius:8px;">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-slate-400">
                            <i data-lucide="users" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                            <div class="font-semibold">Belum ada pengguna terdaftar.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pengguna->hasPages())
        <div class="pt-3 mt-3 border-t border-slate-100 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Menampilkan {{ $pengguna->firstItem() }} - {{ $pengguna->lastItem() }} dari total {{ $pengguna->total() }} pengguna</small>
            {{ $pengguna->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</div>

{{-- ========================================================================= --}}
{{-- MODALS: EDIT PENGGUNA                                                     --}}
{{-- ========================================================================= --}}
@foreach($pengguna as $u)
<div class="modal fade" id="modalEditUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('pengguna.update', $u->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-200/80 shadow-2xs shrink-0">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Edit Pengguna: {{ $u->username }}</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Perbarui profil atau kata sandi aparatur</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm rounded-lg" value="{{ $u->nama_lengkap }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm rounded-lg" value="{{ $u->email }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">NIP</label>
                            <input type="text" name="nip" class="form-control form-control-sm rounded-lg" value="{{ $u->nip }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Role Otorisasi</label>
                            <select name="role" class="form-select form-select-sm rounded-lg" required>
                                <option value="SUPERADMIN" {{ strtoupper($u->role) === 'SUPERADMIN' ? 'selected' : '' }}>SUPERADMIN (Akses Penuh)</option>
                                <option value="OPERATOR" {{ strtoupper($u->role) === 'OPERATOR' ? 'selected' : '' }}>OPERATOR (Input Data)</option>
                                <option value="VIEWER" {{ strtoupper($u->role) === 'VIEWER' ? 'selected' : '' }}>VIEWER (Lihat &amp; Laporan)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control form-control-sm rounded-lg" value="{{ $u->jabatan }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Bidang / Unit Kerja</label>
                        <input type="text" name="bidang" class="form-control form-control-sm rounded-lg" value="{{ $u->bidang }}">
                    </div>
                    <div class="p-3 bg-amber-50/50 rounded-xl border border-amber-200/60 mb-1">
                        <label class="form-label text-xs font-bold text-amber-900 mb-1">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control form-control-sm rounded-lg bg-white" placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                        <span class="text-[11px] text-amber-700 mt-1 block">Minimal 6 karakter jika ingin mengganti sandi akun.</span>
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
{{-- MODALS: TAMBAH PENGGUNA                                                   --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('pengguna.simpan') }}" method="POST">
                @csrf
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Tambah Pengguna Baru</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Daftarkan akun aparatur baru ke dalam sistem SIPA</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Username <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" class="form-control form-control-sm rounded-lg" placeholder="e.g. operator_aptika" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Role Otorisasi <span class="text-rose-500">*</span></label>
                            <select name="role" class="form-select form-select-sm rounded-lg" required>
                                <option value="OPERATOR" selected>OPERATOR (Input Data)</option>
                                <option value="SUPERADMIN">SUPERADMIN (Akses Penuh)</option>
                                <option value="VIEWER">VIEWER (Lihat &amp; Laporan)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm rounded-lg" placeholder="Nama lengkap beserta gelar aparatur" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Email Kedinasan <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" class="form-control form-control-sm rounded-lg" placeholder="user@kalbarprov.go.id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Kata Sandi Awal <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" class="form-control form-control-sm rounded-lg" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">NIP (Opsional)</label>
                            <input type="text" name="nip" class="form-control form-control-sm rounded-lg" placeholder="18 digit NIP aparatur">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Jabatan (Opsional)</label>
                            <input type="text" name="jabatan" class="form-control form-control-sm rounded-lg" placeholder="e.g. Pengadministrasi Anggaran">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Bidang / Unit Kerja</label>
                        <input type="text" name="bidang" class="form-control form-control-sm rounded-lg" value="Bidang Aplikasi Informatika">
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan Pengguna</span>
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

        // Live instant table filter
        const inputCari = document.getElementById('cariPengguna');
        const rows = document.querySelectorAll('.baris-pengguna');

        if (inputCari && rows.length > 0) {
            inputCari.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(function(row) {
                    const nama = row.querySelector('.kol-nama')?.textContent.toLowerCase() || '';
                    const user = row.querySelector('.kol-user')?.textContent.toLowerCase() || '';
                    const nip = row.querySelector('.kol-nip')?.textContent.toLowerCase() || '';
                    
                    if (nama.includes(keyword) || user.includes(keyword) || nip.includes(keyword)) {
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


