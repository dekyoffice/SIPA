@extends('layouts.app')

@section('judul', 'Data Master SKPD - Rekening Belanja')
@section('judul-laporan-cetak', 'DAFTAR REKENING BELANJA DAN RINCIAN PAGU DPA')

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
                        <i data-lucide="receipt" class="w-5.5 h-5.5"></i>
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
                            SIPA ANGGARAN &mdash; Data Master SKPD (Rekening Belanja)
                        </h1>

                        <!-- Clean Subtitle -->
                        <p class="text-xs text-slate-500 font-medium mt-1.5">
                            Kode akun belanja barang/jasa, modal, dan pegawai per sub kegiatan DPA TA
                            {{ $tahunAktif?->tahun ?? date('Y') }}
                        </p>
                    </div>
                </div>

                <!-- Right: Action Buttons (Excel, Print, Tambah) -->
                <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                    <a href="{{ route('rekening.template-excel') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer"
                        title="Unduh format template CSV">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span>Template</span>
                    </a>
                    <button type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer"
                        data-bs-toggle="modal" data-bs-target="#modalImporRekening">
                        <i data-lucide="upload" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Import</span>
                    </button>
                    <a href="{{ route('rekening.export-excel') }}"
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
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer"
                        data-bs-toggle="modal" data-bs-target="#modalTambahRekening">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                        <span>Tambah Rekening</span>
                    </button>
                </div>
            </div>

            <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
            @php
                $totPagu = $daftarRekening->sum('pagu');
                $totReal = $daftarRekening->sum('total_realisasi');
                $totSisa = $daftarRekening->sum('sisa_pagu');
                $persenTot = $totPagu > 0 ? round(($totReal / $totPagu) * 100, 1) : 0;
                $cntBarang = $daftarRekening->where('jenis_belanja', 'Belanja Barang dan Jasa')->count();
                $cntModal = $daftarRekening->where('jenis_belanja', 'Belanja Modal')->count();
                $cntPegawai = $daftarRekening->where('jenis_belanja', 'Belanja Pegawai')->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 pt-4">

                <!-- Card 1: Total Pagu Rekening Belanja -->
                <div
                    class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/30 border border-slate-100 hover:border-blue-200 transition">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center">
                                <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Total Pagu Rekening</span>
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
                        <span class="text-blue-700 font-bold">{{ $daftarRekening->count() }} Rekening Belanja</span>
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

                <!-- Card 3: Distribusi Akun Belanja -->
                <div
                    class="p-3.5 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/30 border border-slate-100 hover:border-indigo-200 transition sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                                <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Distribusi Jenis Belanja</span>
                        </div>
                        <span
                            class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                            Tingkat 4 (Akun Belanja)
                        </span>
                    </div>
                    <div class="text-xs font-bold text-slate-700 flex items-center gap-2 mt-1">
                        <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">Barang/Jasa:
                            {{ $cntBarang }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 border border-purple-200">Modal:
                            {{ $cntModal }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">Pegawai:
                            {{ $cntPegawai }}</span>
                    </div>
                    <div class="text-[11px] text-slate-500 mt-2 flex items-center gap-1.5 font-medium">
                        <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i>
                        <span>Tersambung ke {{ $daftarSubKegiatan->count() }} Sub Kegiatan</span>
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
        <!-- 2. TABEL REKENING BELANJA (SECTION CARD KEDUA)                            -->
        <!-- ========================================================================= -->
        <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">

            <!-- Header Section Card -->
            <div
                class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3.5">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                        <i data-lucide="receipt" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                            Daftar Rekening Belanja DPA
                        </h2>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                            Rincian kode akun, jenis belanja, alokasi pagu belanja, realisasi SPJ, dan sisa pagu
                        </p>
                    </div>
                </div>

                <!-- Controls: Filters, Search & Total Badge -->
                <div class="flex items-center gap-2 flex-wrap no-print">
                    <!-- Filter Dropdowns -->
                    <form method="GET" action="{{ route('rekening.index') }}" class="flex items-center gap-2 flex-wrap">
                        <select name="sub_kegiatan_id"
                            class="px-2.5 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition"
                            onchange="this.form.submit()">
                            <option value="">Semua Sub Kegiatan ({{ $daftarSubKegiatan->count() }})</option>
                            @foreach($daftarSubKegiatan as $s)
                                <option value="{{ $s->id }}" {{ $filterSub == $s->id ? 'selected' : '' }}>
                                    {{ $s->kode }} - {{ Str::limit($s->nama, 30) }}
                                </option>
                            @endforeach
                        </select>

                        <select name="jenis_belanja"
                            class="px-2.5 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] transition"
                            onchange="this.form.submit()">
                            <option value="">Semua Jenis</option>
                            <option value="Belanja Barang dan Jasa" {{ $filterJenis == 'Belanja Barang dan Jasa' ? 'selected' : '' }}>Barang & Jasa</option>
                            <option value="Belanja Pegawai" {{ $filterJenis == 'Belanja Pegawai' ? 'selected' : '' }}>Pegawai
                            </option>
                            <option value="Belanja Modal" {{ $filterJenis == 'Belanja Modal' ? 'selected' : '' }}>Modal
                            </option>
                        </select>

                        @if($filterSub || $filterJenis)
                            <a href="{{ route('rekening.index') }}"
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
                        <input type="text" id="cariRekening" placeholder="Cari rekening / kode..."
                            class="pl-8 pr-3 py-1.5 text-xs bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8] w-40 sm:w-52 transition" />
                    </div>

                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                        <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>Total {{ $daftarRekening->count() }} Rekening</span>
                    </span>
                </div>
            </div>

            <!-- Table Container -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 tabel-sipa" id="tabelRekening" style="font-size:0.85rem;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th style="width: 140px;">Kode Rekening</th>
                            <th>Uraian Rekening Belanja</th>
                            <th>Sub Kegiatan Induk</th>
                            <th>Jenis Belanja</th>
                            <th class="text-end" style="width: 140px;">Pagu (Rp)</th>
                            <th class="text-end" style="width: 140px;">Realisasi (Rp)</th>
                            <th class="text-end" style="width: 140px;">Sisa (Rp)</th>
                            <th style="width: 130px;">Serapan</th>
                            <th class="text-center kolom-aksi no-print" style="width: 95px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBodyRekening">
                        @forelse($daftarRekening as $r)
                            <tr class="baris-rekening">
                                <td class="text-nowrap">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/80 kol-kode">
                                        {{ $r->kode }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-slate-800 kol-nama">{{ $r->nama }}</div>
                                    @if($r->keterangan)
                                        <div class="text-xs text-slate-600 font-medium mt-0.5 italic">
                                            {{ Str::limit($r->keterangan, 50) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600"
                                        title="{{ $r->subKegiatan?->nama }}">
                                        <i data-lucide="folder-tree" class="w-3 h-3 text-slate-400"></i>
                                        <span>{{ $r->subKegiatan?->kode }}</span>
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $jenisBadge = match ($r->jenis_belanja) {
                                            'Belanja Modal' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'Belanja Pegawai' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-blue-50 text-blue-700 border-blue-200',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $jenisBadge }} text-nowrap">
                                        {{ $r->jenis_belanja }}
                                    </span>
                                </td>
                                <td class="text-end font-bold font-tabular text-slate-800 text-nowrap">
                                    Rp {{ number_format($r->pagu ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-end font-bold font-tabular text-emerald-700 text-nowrap">
                                    Rp {{ number_format($r->total_realisasi ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-end font-bold font-tabular text-slate-600 text-nowrap">
                                    Rp {{ number_format($r->sisa_pagu ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden flex-1">
                                            <div class="h-2 rounded-full transition-all duration-500 {{ $r->persen_serapan >= 80 ? 'bg-emerald-500' : ($r->persen_serapan >= 50 ? 'bg-blue-600' : ($r->persen_serapan >= 20 ? 'bg-amber-500' : 'bg-rose-500')) }}"
                                                style="width: {{ min($r->persen_serapan, 100) }}%"></div>
                                        </div>
                                        <span
                                            class="text-xs font-bold font-tabular {{ $r->persen_serapan >= 80 ? 'text-emerald-700' : ($r->persen_serapan >= 50 ? 'text-blue-700' : ($r->persen_serapan >= 20 ? 'text-amber-700' : 'text-slate-600')) }} text-nowrap">
                                            {{ $r->persen_serapan }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center text-nowrap kolom-aksi no-print">
                                    <div class="inline-flex items-center justify-center gap-1">
                                        <button type="button"
                                            class="w-7 h-7 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 flex items-center justify-center transition cursor-pointer"
                                            data-bs-toggle="modal" data-bs-target="#modalEditRek{{ $r->id }}"
                                            title="Edit Rekening">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form action="{{ route('rekening.destroy', $r->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus rekening {{ $r->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer"
                                                title="Hapus Rekening">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="barisKosong">
                                <td colspan="9" class="text-center py-10 text-slate-400">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                        <i data-lucide="receipt" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum Ada Data Rekening Belanja</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan atau import data rekening
                                        belanja baru melalui tombol di atas</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 3. MODAL IMPORT REKENING BELANJA EXCEL / CSV                              -->
    <!-- ========================================================================= -->
    <div class="modal fade" id="modalImporRekening" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                <form action="{{ route('rekening.import-excel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div
                        class="px-5 py-4 bg-gradient-to-r from-emerald-700 to-teal-700 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                                <i data-lucide="upload" class="w-4 h-4"></i>
                            </div>
                            <h5 class="text-sm font-black m-0 text-white">Import Rekening Belanja dari CSV / Excel</h5>
                        </div>
                        <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                        <p class="text-xs text-slate-500 m-0 leading-relaxed">
                            Unggah berkas CSV/Excel (.csv atau .txt) berisi daftar rekening belanja DPA sesuai struktur
                            kolom standar.
                        </p>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Berkas CSV (.csv, .txt) <span
                                    class="text-rose-500">*</span></label>
                            <input type="file" name="berkas_excel"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                accept=".csv,.txt" required>
                            <input type="file" name="berkas_excel" class="form-control form-control-sm rounded-xl"
                                accept=".csv,.txt" required>
                        </div>
                        <div class="p-3 bg-slate-100 rounded-xl border border-slate-200 text-xs text-slate-700">
                            <strong class="block mb-1 text-[11px] text-slate-800">Format Kolom:</strong>
                            <code
                                class="text-[11px] text-[#1d4ed8] font-mono break-all">kode_sub_kegiatan, kode_rekening, nama_rekening, pagu, jenis_belanja, keterangan</code>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('rekening.template-excel') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-[#1d4ed8] hover:bg-blue-50 rounded-xl transition">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh Template
                        </a>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit"
                                class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition cursor-pointer">Mulai Import</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. MODAL TAMBAH REKENING                                                 -->
    <!-- ========================================================================= -->
    <div class="modal fade" id="modalTambahRekening" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                <form action="{{ route('rekening.store') }}" method="POST">
                    @csrf
                    <div
                        class="px-5 py-4 bg-gradient-to-r from-blue-700 to-indigo-700 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            </div>
                            <h5 class="text-sm font-black m-0 text-white">Tambah Rekening Belanja Baru</h5>
                        </div>
                        <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Sub Kegiatan Induk <span
                                    class="text-rose-500">*</span></label>
                            <select name="sub_kegiatan_id"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                required>
                                <option value="">-- Pilih Sub Kegiatan --</option>
                                @foreach($daftarSubKegiatan as $s)
                                    <option value="{{ $s->id }}">{{ $s->kode }} - {{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Rekening <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="kode"
                                    class="w-full text-xs font-mono rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    placeholder="e.g. 5.1.02.01.01.0024" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Belanja <span
                                        class="text-rose-500">*</span></label>
                                <select name="jenis_belanja"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    required>
                                    <option value="Belanja Barang dan Jasa">Belanja Barang dan Jasa</option>
                                    <option value="Belanja Pegawai">Belanja Pegawai</option>
                                    <option value="Belanja Modal">Belanja Modal</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Rekening Belanja <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" name="nama"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                placeholder="e.g. Belanja Jasa Tenaga Ahli Programmer" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pagu Anggaran (Rp) <span
                                    class="text-rose-500">*</span></label>
                            <input type="number" name="pagu"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                placeholder="e.g. 800000000" min="0" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan (Opsional)</label>
                            <textarea name="keterangan"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                rows="2" placeholder="Spesifikasi atau catatan rekening"></textarea>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition cursor-pointer">Simpan
                            Rekening</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. MODALS EDIT REKENING                                                  -->
    <!-- ========================================================================= -->
    @foreach($daftarRekening as $r)
        <div class="modal fade" id="modalEditRek{{ $r->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-2xl border-0 shadow-xl overflow-hidden">
                    <form action="{{ route('rekening.update', $r->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h5 class="text-sm font-black m-0 text-white">Edit Rekening Belanja</h5>
                                    <span class="text-[11px] font-mono text-slate-400">{{ $r->kode }}</span>
                                </div>
                            </div>
                            <button type="button" class="text-white/80 hover:text-white cursor-pointer" data-bs-dismiss="modal">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <div class="p-5 space-y-3.5 text-start bg-slate-50/50">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Sub Kegiatan Induk <span
                                        class="text-rose-500">*</span></label>
                                <select name="sub_kegiatan_id"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    required>
                                    @foreach($daftarSubKegiatan as $s)
                                        <option value="{{ $s->id }}" {{ $r->sub_kegiatan_id == $s->id ? 'selected' : '' }}>
                                            {{ $s->kode }} - {{ $s->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Rekening <span
                                            class="text-rose-500">*</span></label>
                                    <input type="text" name="kode"
                                        class="w-full text-xs font-mono rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                        value="{{ $r->kode }}" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Belanja <span
                                            class="text-rose-500">*</span></label>
                                    <select name="jenis_belanja"
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                        required>
                                        <option value="Belanja Barang dan Jasa" {{ $r->jenis_belanja === 'Belanja Barang dan Jasa' ? 'selected' : '' }}>Belanja Barang dan Jasa</option>
                                        <option value="Belanja Pegawai" {{ $r->jenis_belanja === 'Belanja Pegawai' ? 'selected' : '' }}>Belanja Pegawai</option>
                                        <option value="Belanja Modal" {{ $r->jenis_belanja === 'Belanja Modal' ? 'selected' : '' }}>Belanja Modal</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Rekening Belanja <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="nama"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    value="{{ $r->nama }}" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pagu Anggaran (Rp) <span
                                        class="text-rose-500">*</span></label>
                                <input type="number" name="pagu"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    value="{{ $r->pagu }}" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                                <textarea name="keterangan"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-white focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-[#1d4ed8]"
                                    rows="2">{{ $r->keterangan }}</textarea>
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
                const inputCari = document.getElementById('cariRekening');
                const rows = document.querySelectorAll('.baris-rekening');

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