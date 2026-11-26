@extends('layouts.app')

@section('judul', 'Data Master SKPD - Sub Kegiatan')
@section('judul-laporan-cetak', 'DAFTAR SUB KEGIATAN DAN RINCIAN PAGU BELANJA DPA')

@section('konten')
    <div class="space-y-4">

        <!-- ========================================================================= -->
        <!-- 1. HEADER UTAMA & QUICK ACCESS METRIC CARDS (PERSIS GAYA DASBOR UTAMA)   -->
        <!-- ========================================================================= -->
        <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">

            <!-- Header Row -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div
                        class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                        <i data-lucide="folder-tree" class="w-5.5 h-5.5"></i>
                    </div>
                    <div>
                        <!-- Eyebrow Badges & Hierarchy -->
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                                <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                            </span>
                            <span class="text-slate-300 text-xs">•</span>
                            <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika
                                (Aptika)</span>
                            <span class="text-slate-300 text-xs">•</span>
                            <span class="text-[11px] font-bold text-blue-700">Data Master SKPD</span>
                        </div>

                        <!-- Main Title -->
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                            SIPA ANGGARAN &mdash; Data Master SKPD (Sub Kegiatan)
                        </h1>

                        <!-- Clean Subtitle -->
                        <p class="text-xs text-slate-500 font-medium mt-1.5">
                            Rincian sub kegiatan DPA, alokasi pagu belanja operasional, dan monitoring serapan realisasi TA
                            {{ $tahunAktif?->tahun ?? date('Y') }}
                        </p>
                    </div>
                </div>

                <!-- Right: Action Buttons (Excel, Print, Tambah) -->
                <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                    <a href="{{ route('sub-kegiatan.template-excel') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer"
                        title="Unduh format template CSV">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span>Template</span>
                    </a>
                    <button type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer"
                        data-bs-toggle="modal" data-bs-target="#modalImporSubKeg">
                        <i data-lucide="upload" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Import</span>
                    </button>
                    <a href="{{ route('sub-kegiatan.export-excel') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl transition cursor-pointer">
                        <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Export</span>
                    </a>
                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                        <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span>Cetak</span>
                    </button>
                    <button type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer"
                        data-bs-toggle="modal" data-bs-target="#modalTambahSubKeg">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                        <span>Tambah Sub Kegiatan</span>
                    </button>
                </div>
            </div>

            <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
            @php
                $totPagu = $daftarSubKegiatan->sum('pagu');
                $totReal = $daftarSubKegiatan->sum('total_realisasi');
                $totSisa = $daftarSubKegiatan->sum('sisa_pagu');
                $persenTot = $totPagu > 0 ? round(($totReal / $totPagu) * 100, 1) : 0;
                $totRek = $daftarSubKegiatan->sum(fn($s) => $s->rekeningBelanja->count());
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 pt-4">

                <!-- Card 1: Total Pagu Sub Kegiatan -->
                <div
                    class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                                <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Total Pagu Sub Kegiatan</span>
                        </div>
                        <span
                            class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                            DPA {{ $tahunAktif?->tahun ?? date('Y') }}
                        </span>
                    </div>
                    <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight font-tabular">
                        Rp {{ number_format($totPagu ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                        <span class="text-blue-700 font-bold">{{ $daftarSubKegiatan->count() }} Sub Kegiatan</span>
                        <span>terdaftar dalam DPA</span>
                    </div>
                </div>

                <!-- Card 2: Realisasi Kas SPJ & Serapan -->
                <div
                    class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50/30 border border-slate-100 hover:border-emerald-200 transition">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Realisasi Kas SPJ</span>
                        </div>
                        <span
                            class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $persenTot }}% Serapan
                        </span>
                    </div>
                    <div class="text-lg sm:text-xl font-black text-emerald-800 tracking-tight font-tabular">
                        Rp {{ number_format($totReal ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                        <span>Sisa Pagu:</span>
                        <span class="font-bold font-tabular text-slate-700">Rp
                            {{ number_format($totSisa ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Card 3: Hierarki & Rincian Rekening -->
                <div
                    class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Rekening Terkoneksi</span>
                        </div>
                        <span
                            class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                            Tingkat 3 (Sub Kegiatan)
                        </span>
                    </div>
                    <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                        {{ $daftarSubKegiatan->count() }} <span class="text-xs font-semibold text-slate-500">Sub
                            Kegiatan</span> / {{ $totRek }} <span
                            class="text-xs font-semibold text-slate-500">Rekening</span>
                    </div>
                    <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 font-medium">
                        <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                        <span>Tersambung ke {{ $daftarKegiatan->count() }} Kegiatan Induk</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Tab Bar Navigasi Terpadu 5 Tingkatan Data Master SKPD --}}
        <x-master-tabs />

        {{-- Notifikasi Sukses / Error --}}
        @if(session('sukses'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs flex items-center justify-between no-print"
                role="alert">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span class="text-xs sm:text-sm font-bold">{{ session('sukses') }}</span>
                </div>
                <button type="button" class="text-emerald-700 hover:text-emerald-900 cursor-pointer"
                    onclick="this.parentElement.remove()">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs flex items-center justify-between no-print"
                role="alert">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
                </div>
                <button type="button" class="text-rose-700 hover:text-rose-900 cursor-pointer"
                    onclick="this.parentElement.remove()">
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
        <!-- 2. TABEL SUB KEGIATAN (SECTION CARD KEDUA)                               -->
        <!-- ========================================================================= -->
        <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">

            <!-- Header Section Card -->
            <div
                class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="folder-tree" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Daftar Sub Kegiatan DPA
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                            Rincian kode sub kegiatan, target output sasaran, alokasi pagu belanja, dan serapan realisasi
                        </p>
                    </div>
                </div>

                <!-- Controls: Filter Kegiatan, Search & Total Badge -->
                <div class="flex items-center gap-2 flex-wrap no-print">
                    <!-- Filter Kegiatan Dropdown -->
                    <form method="GET" action="{{ route('sub-kegiatan.index') }}" class="flex items-center gap-2">
                        <select name="kegiatan_id"
                            class="px-2.5 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition"
                            onchange="this.form.submit()">
                            <option value="">Semua Kegiatan ({{ $daftarKegiatan->count() }})</option>
                            @foreach($daftarKegiatan as $k)
                                <option value="{{ $k->id }}" {{ $filterKegiatan == $k->id ? 'selected' : '' }}>
                                    {{ $k->kode }} - {{ Str::limit($k->nama, 35) }}
                                </option>
                            @endforeach
                        </select>
                        @if($filterKegiatan)
                            <a href="{{ route('sub-kegiatan.index') }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition"
                                title="Reset Filter">
                                <i data-lucide="x" class="w-3 h-3"></i> Reset
                            </a>
                        @endif
                    </form>

                    <!-- Search Input -->
                    <div class="relative">
                        <i data-lucide="search"
                            class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="cariSubKegiatan" placeholder="Cari sub kegiatan / kode..."
                            class="pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] w-44 sm:w-56 transition" />
                    </div>

                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                        <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>Total {{ $daftarSubKegiatan->count() }} Sub Kegiatan</span>
                    </span>
                </div>
            </div>

            <!-- Table Container -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 tabel-sipa" id="tabelSubKegiatan"
                    style="font-size:0.85rem;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th style="width: 140px;">Kode Sub Kegiatan</th>
                            <th>Nama Sub Kegiatan &amp; Induk Kegiatan</th>
                            <th>Target Output</th>
                            <th class="text-end" style="width: 140px;">Pagu (Rp)</th>
                            <th class="text-end" style="width: 140px;">Realisasi (Rp)</th>
                            <th style="width: 140px;">Serapan</th>
                            <th class="text-center" style="width: 110px;">Status</th>
                            <th class="text-center kolom-aksi no-print" style="width: 115px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBodySubKegiatan">
                        @forelse($daftarSubKegiatan as $sub)
                            <tr class="baris-subkeg">
                                <td class="text-nowrap">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/80 kol-kode">
                                        {{ $sub->kode }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-slate-800 kol-nama">{{ $sub->nama }}</div>
                                    <div class="text-xs text-slate-600 font-medium flex items-center gap-1.5 mt-0.5">
                                        <i data-lucide="folder-git-2" class="w-3 h-3 text-slate-400 shrink-0"></i>
                                        <span>{{ $sub->kegiatan?->program?->nama }} &bull; {{ $sub->kegiatan?->nama }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-xs text-slate-600 font-medium">{{ $sub->target ?? '-' }}</span>
                                </td>
                                <td class="text-end font-bold font-tabular text-slate-800 text-nowrap">
                                    Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-end font-bold font-tabular text-emerald-700 text-nowrap">
                                    Rp {{ number_format($sub->total_realisasi ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden flex-1">
                                            <div class="h-2 rounded-full transition-all duration-500 {{ $sub->persen_serapan >= 80 ? 'bg-emerald-500' : ($sub->persen_serapan >= 50 ? 'bg-blue-600' : ($sub->persen_serapan >= 20 ? 'bg-amber-500' : 'bg-rose-500')) }}"
                                                style="width: {{ min($sub->persen_serapan, 100) }}%"></div>
                                        </div>
                                        <span
                                            class="text-xs font-bold font-tabular {{ $sub->persen_serapan >= 80 ? 'text-emerald-700' : ($sub->persen_serapan >= 50 ? 'text-blue-700' : ($sub->persen_serapan >= 20 ? 'text-amber-700' : 'text-slate-600')) }} text-nowrap">
                                            {{ $sub->persen_serapan }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center text-nowrap">
                                    @php
                                        $badgeStyle = match ($sub->status) {
                                            'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'Dalam Proses' => 'bg-blue-50 text-[#1d4ed8] border-blue-200',
                                            'Ditunda' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $badgeStyle }}">
                                        {{ $sub->status }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap kolom-aksi no-print">
                                    <div class="inline-flex items-center justify-center gap-1">
                                        <a href="{{ route('realisasi-fisik.detail', $sub->id) }}"
                                            class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#1d4ed8] flex items-center justify-center transition"
                                            title="Lihat Capaian Fisik">
                                            <i data-lucide="bar-chart-2" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <button type="button"
                                            class="w-7 h-7 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 flex items-center justify-center transition cursor-pointer"
                                            data-bs-toggle="modal" data-bs-target="#modalEditSubKeg{{ $sub->id }}"
                                            title="Edit Sub Kegiatan">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form action="{{ route('sub-kegiatan.destroy', $sub->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus Sub Kegiatan {{ $sub->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer"
                                                title="Hapus Sub Kegiatan">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="barisKosong">
                                <td colspan="8" class="text-center py-10 text-slate-400">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                        <i data-lucide="folder-tree" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum Ada Data Sub Kegiatan</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan atau import data sub
                                        kegiatan baru melalui tombol di atas</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 3. MODAL IMPORT EXCEL / CSV                                               -->
    <!-- ========================================================================= -->
    <div class="modal fade" id="modalImporSubKeg" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                <form action="{{ route('sub-kegiatan.import-excel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div
                        class="px-5 py-4 bg-gradient-to-r from-emerald-700 to-teal-700 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                                <i data-lucide="upload" class="w-4 h-4"></i>
                            </div>
                            <h5 class="text-sm font-black m-0 text-white">Import Sub Kegiatan dari CSV / Excel</h5>
                        </div>
                        <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                        <p class="text-xs text-slate-500 m-0 leading-relaxed">
                            Gunakan fitur ini untuk memasukkan data Sub Kegiatan secara massal sekaligus. Pastikan format
                            kolom sesuai dengan template standar sistem.
                        </p>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Berkas CSV (.csv) <span
                                    class="text-rose-500">*</span></label>
                            <input type="file" name="berkas_excel"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                accept=".csv,.txt" required>
                            <input type="file" name="berkas_excel" class="form-control form-control-sm rounded-xl"
                                accept=".csv,.txt" required>
                            <div class="text-[11px] text-slate-400 mt-1">Format: CSV (Comma-separated values). Ukuran
                                maksimal 5 MB.</div>
                        </div>
                        <div
                            class="p-3 bg-blue-50 rounded-xl border border-blue-200 text-xs text-blue-900 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <i data-lucide="info" class="w-4 h-4 text-[#1d4ed8] shrink-0"></i>
                                <span>Belum punya formatnya?</span>
                            </div>
                            <a href="{{ route('sub-kegiatan.template-excel') }}"
                                class="font-bold text-[#1d4ed8] hover:underline shrink-0">Unduh Template CSV</a>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition cursor-pointer">Import Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. MODAL TAMBAH SUB KEGIATAN                                             -->
    <!-- ========================================================================= -->
    <div class="modal fade" id="modalTambahSubKeg" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                <form action="{{ route('sub-kegiatan.store') }}" method="POST">
                    @csrf
                    <div
                        class="px-5 py-4 bg-gradient-to-r from-blue-700 to-indigo-700 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            </div>
                            <h5 class="text-sm font-black m-0 text-white">Tambah Sub Kegiatan Baru</h5>
                        </div>
                        <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Induk Kegiatan <span
                                    class="text-rose-500">*</span></label>
                            <select name="kegiatan_id"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                required>
                                <option value="">-- Pilih Kegiatan Induk --</option>
                                @foreach($daftarKegiatan as $k)
                                    <option value="{{ $k->id }}">{{ $k->kode }} - {{ $k->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Sub Kegiatan <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="kode"
                                    class="w-full text-xs font-mono rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    placeholder="e.g. 2.16.03.1.01.0001" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Status Pelaksanaan</label>
                                <select name="status"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]">
                                    <option value="Dalam Proses" selected>Dalam Proses</option>
                                    <option value="Belum Dimulai">Belum Dimulai</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Ditunda">Ditunda</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Nomenklatur Sub Kegiatan <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" name="nama"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                placeholder="Nama sub kegiatan resmi sesuai DPA" required>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pagu Anggaran DPA (Rp) <span
                                        class="text-rose-500">*</span></label>
                                <input type="number" name="pagu"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    placeholder="0" min="0" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Target Output / Sasaran</label>
                                <input type="text" name="target"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    placeholder="e.g. 12 Dokumen / 1 Sistem">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Catatan
                                (Opsional)</label>
                            <textarea name="keterangan"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                rows="2" placeholder="Catatan khusus atau kendala pelaksanaan"></textarea>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition cursor-pointer">Simpan
                            Sub Kegiatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. MODALS EDIT SUB KEGIATAN                                              -->
    <!-- ========================================================================= -->
    @foreach($daftarSubKegiatan as $sub)
        <div class="modal fade" id="modalEditSubKeg{{ $sub->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                    <form action="{{ route('sub-kegiatan.update', $sub->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h5 class="text-sm font-black m-0 text-white">Edit Sub Kegiatan</h5>
                                    <span class="text-[11px] font-mono text-slate-400">{{ $sub->kode }}</span>
                                </div>
                            </div>
                            <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Induk Kegiatan <span
                                        class="text-rose-500">*</span></label>
                                <select name="kegiatan_id"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    required>
                                    @foreach($daftarKegiatan as $k)
                                        <option value="{{ $k->id }}" {{ $sub->kegiatan_id == $k->id ? 'selected' : '' }}>
                                            {{ $k->kode }} - {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Sub Kegiatan <span
                                            class="text-rose-500">*</span></label>
                                    <input type="text" name="kode"
                                        class="w-full text-xs font-mono rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                        value="{{ $sub->kode }}" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Pelaksanaan</label>
                                    <select name="status"
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]">
                                        <option value="Dalam Proses" {{ $sub->status == 'Dalam Proses' ? 'selected' : '' }}>Dalam
                                            Proses</option>
                                        <option value="Belum Dimulai" {{ $sub->status == 'Belum Dimulai' ? 'selected' : '' }}>
                                            Belum Dimulai</option>
                                        <option value="Selesai" {{ $sub->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Ditunda" {{ $sub->status == 'Ditunda' ? 'selected' : '' }}>Ditunda</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Nomenklatur Sub Kegiatan <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="nama"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    value="{{ $sub->nama }}" required>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Pagu Anggaran DPA (Rp) <span
                                            class="text-rose-500">*</span></label>
                                    <input type="number" name="pagu"
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                        value="{{ $sub->pagu }}" required min="0">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Target Output / Sasaran</label>
                                    <input type="text" name="target"
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                        value="{{ $sub->target }}">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Catatan</label>
                                <textarea name="keterangan"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    rows="2">{{ $sub->keterangan }}</textarea>
                            </div>
                        </div>
                        <div class="px-5 py-3 bg-white border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit"
                                class="px-4 py-2 text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-xs transition cursor-pointer">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const inputCari = document.getElementById('cariSubKegiatan');
                const rows = document.querySelectorAll('.baris-subkeg');

                if (inputCari) {
                    inputCari.addEventListener('input', function () {
                        const query = this.value.toLowerCase().trim();
                        rows.forEach(function (row) {
                            const kode = row.querySelector('.kol-kode')?.textContent.toLowerCase() || '';
                            const nama = row.querySelector('.kol-nama')?.textContent.toLowerCase() || '';
                            if (kode.includes(query) || nama.includes(query)) {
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
@endsection