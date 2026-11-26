@extends('layouts.app')

@section('judul', 'Dokumen Pelaksanaan Anggaran (DPA)')
@section('judul-laporan-cetak', 'ARSIP DOKUMEN PELAKSANAAN ANGGARAN (DPA-SKPD)')

@push('style-tambahan')
<style>
    .dpa-reading-wrapper {
        width: 100%;
        margin: 0 auto;
    }
    .pdf-viewer-frame-neat {
        width: 100%;
        height: calc(100vh - 220px);
        min-height: 680px;
        border: none;
        background: #1e293b;
    }
    .select-dpa-dropdown {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
        border-color: #e2e8f0;
        background-color: #f8fafc;
        cursor: pointer;
        min-width: 260px;
        max-width: 480px;
        border-radius: 0.75rem;
    }
    .select-dpa-dropdown:focus {
        border-color: #1d4ed8;
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15);
    }
    .fullscreen-mode {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        max-width: 100vw !important;
        margin: 0 !important;
        z-index: 1060 !important;
        border-radius: 0 !important;
    }
    .fullscreen-mode .pdf-viewer-frame-neat {
        height: calc(100vh - 58px) !important;
    }
</style>
@endpush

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
                    <i data-lucide="file-text" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Dokumen Resmi SKPD</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Dokumen Pelaksanaan Anggaran (DPA-SKPD)
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Arsip digital &amp; pratinjau dokumen DPA resmi Dinas Komunikasi dan Informatika Prov. Kalbar TA {{ $tahunAktif?->tahun ?? date('Y') }}
                    </p>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap shrink-0 no-print">
                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8] cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalDaftarSemuaDpa" title="Lihat ringkasan 6 dokumen DPA">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Daftar Arsip ({{ $dokumen->count() }})</span>
                </button>
                @if(auth()->user()->isSuperadmin())
                <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalUnggahDpa">
                    <i data-lucide="cloud-upload" class="w-3.5 h-3.5"></i>
                    <span>Unggah DPA Baru</span>
                </button>
                @endif
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Dokumen Aktif Dipratinjau -->
                @php
                    $cleanJudulAktif = $dokumenAktif ? preg_replace('/^DPA\s+2\.16\.03\.\d+\.\d+\.\d+\s*[—\-–]\s*/i', '', $dokumenAktif->judul) : 'Pilih Dokumen';
                @endphp
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Dokumen Aktif Dipratinjau</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">
                                {{ $dokumenAktif?->kategori ?? 'MURNI' }}
                            </span>
                        </div>
                        <div class="text-base sm:text-lg font-black tracking-tight mb-1 text-white truncate" title="{{ $dokumenAktif?->judul ?? 'Tidak ada dokumen' }}">
                            {{ Str::limit($cleanJudulAktif, 32) }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="file-check" class="w-3 h-3 inline mr-1 text-blue-200"></i>{{ $dokumenAktif ? number_format($dokumenAktif->ukuran_berkas / 1024, 0, ',', '.') . ' KB' : '0 KB' }}</span>
                        <span class="font-bold text-white">PDF RESMI SKPD</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Total Dokumen DPA Terdaftar -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Dokumen DPA</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                DATABASE SIPA
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $dokumen->count() }} Dokumen PDF
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">
                            {{ $dokumen->where('kategori', 'MURNI')->count() }} DPA Murni, {{ $dokumen->where('kategori', 'PERUBAHAN')->count() }} DPA Perubahan
                        </span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Kapasitas Arsip Digital -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kapasitas Arsip Dokumen</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/60 font-tabular">
                                STORAGE SIPA
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ number_format($dokumen->sum('ukuran_berkas') / (1024 * 1024), 2, ',', '.') }} MB Total
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Tersimpan aman pada repositori server</span>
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

    <!-- ========================================================================= -->
    <!-- 2. DOCUMENT READING WORKSPACE (SECTION CARD INTERACTIVE PDF VIEWER)       -->
    <!-- ========================================================================= -->
    <div class="dpa-reading-wrapper" id="wrapperDpaReader">
        <div class="section-card p-0 bg-white relative overflow-hidden shadow-sm" id="cardDpaWorkspace">
            @if($dokumenAktif)
            @php
                $currentIndex = $dokumen->search(fn($d) => $d->id === $dokumenAktif->id);
                $prevDoc = ($currentIndex !== false && $currentIndex > 0) ? $dokumen[$currentIndex - 1] : null;
                $nextDoc = ($currentIndex !== false && $currentIndex < $dokumen->count() - 1) ? $dokumen[$currentIndex + 1] : null;
            @endphp

            {{-- Single Unified Executive Toolbar --}}
            <div class="py-3 px-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2.5 bg-slate-50/40">
                
                {{-- Left: Dropdown Selector & Navigation Arrows --}}
                <div class="flex items-center gap-2 flex-grow flex-wrap" style="max-width: 680px;">
                    <div class="inline-flex rounded-xl shadow-2xs border border-slate-200 bg-white p-0.5">
                        <a href="{{ $prevDoc ? route('dpa.index', ['pilih' => $prevDoc->id]) : '#' }}" 
                           class="p-1.5 px-2 rounded-lg text-slate-700 hover:bg-slate-100 transition {{ !$prevDoc ? 'opacity-40 pointer-events-none' : '' }}" 
                           title="{{ $prevDoc ? 'Sebelumnya: ' . $prevDoc->judul : 'Dokumen pertama' }}">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ $nextDoc ? route('dpa.index', ['pilih' => $nextDoc->id]) : '#' }}" 
                           class="p-1.5 px-2 rounded-lg text-slate-700 hover:bg-slate-100 transition {{ !$nextDoc ? 'opacity-40 pointer-events-none' : '' }}" 
                           title="{{ $nextDoc ? 'Selanjutnya: ' . $nextDoc->judul : 'Dokumen terakhir' }}">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                    {{-- Dropdown Switcher --}}
                    <select class="form-select form-select-sm select-dpa-dropdown shadow-2xs" onchange="window.location.href=this.value">
                        @foreach($dokumen as $idx => $d)
                        @php
                            $cTitle = preg_replace('/^DPA\s+2\.16\.03\.\d+\.\d+\.\d+\s*[—\-–]\s*/i', '', $d->judul);
                        @endphp
                        <option value="{{ route('dpa.index', ['pilih' => $d->id]) }}" {{ $d->id === $dokumenAktif->id ? 'selected' : '' }}>
                            [{{ $idx + 1 }}] {{ Str::limit($cTitle, 50) }} ({{ $d->kategori }})
                        </option>
                        @endforeach
                    </select>

                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 font-mono hidden md:inline-flex">
                        <i data-lucide="file-check" class="w-3 h-3"></i>
                        PDF RESMI
                    </span>
                </div>

                {{-- Right: View Controls & Download --}}
                <div class="flex items-center gap-2 ml-auto flex-wrap no-print">
                    <div class="inline-flex rounded-xl shadow-2xs border border-slate-200 bg-white p-0.5">
                        <button type="button" class="px-2.5 py-1 text-xs font-bold rounded-lg transition text-white bg-[#1d4ed8]" id="btnFitWidth" onclick="setPdfZoom('page-width')" title="Sesuaikan lebar otomatis">
                            <i data-lucide="maximize-2" class="w-3.5 h-3.5 inline mr-1"></i> Pas Lebar
                        </button>
                        <button type="button" class="px-2.5 py-1 text-xs font-bold text-slate-600 hover:text-slate-900 rounded-lg transition" onclick="setPdfZoom('100')" title="Ukuran 100%">
                            100%
                        </button>
                        <button type="button" class="px-2.5 py-1 text-xs font-bold text-slate-600 hover:text-slate-900 rounded-lg transition" onclick="setPdfZoom('125')" title="Ukuran 125%">
                            125%
                        </button>
                    </div>

                    <button type="button" class="inline-flex items-center justify-center p-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8] cursor-pointer" onclick="toggleCleanFullscreen()" title="Layar Penuh (Toggle Fullscreen)">
                        <i data-lucide="expand" class="w-4 h-4" id="iconCleanFullscreen"></i>
                    </button>

                    <a href="{{ route('dpa.unduh', $dokumenAktif->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-[#1d4ed8] bg-blue-50 hover:bg-blue-100 border border-blue-200/80 rounded-xl shadow-2xs transition" title="Unduh Berkas PDF">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Unduh</span>
                    </a>

                    @if(auth()->user()->isSuperadmin())
                    <form action="{{ route('dpa.hapus', $dokumenAktif->id) }}" method="POST" onsubmit="return confirm('Hapus arsip DPA {{ $dokumenAktif->judul }}?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center p-2 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl shadow-2xs transition cursor-pointer" title="Hapus Berkas">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            {{-- Viewer Frame (Centered & Elegantly Proportioned) --}}
            <div class="p-0 bg-slate-900 relative">
                <iframe 
                    id="iframePdfViewer"
                    src="{{ route('dpa.pratinjau', $dokumenAktif->id) }}#view=FitH&zoom=page-width&pagemode=none&toolbar=1" 
                    class="pdf-viewer-frame-neat" 
                    allowfullscreen
                    title="Pratinjau Berkas DPA">
                </iframe>
            </div>
            @else
            <div class="p-12 text-center text-slate-400">
                <i data-lucide="file-x" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                <h3 class="text-base font-extrabold text-slate-800 mb-1">Pilih Berkas DPA untuk Ditampilkan</h3>
                <p class="text-xs text-slate-400 mb-4">Silakan pilih salah satu dokumen dari daftar arsip atau unggah berkas DPA baru.</p>
                @if(auth()->user()->isSuperadmin())
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition" data-bs-toggle="modal" data-bs-target="#modalUnggahDpa">
                    <i data-lucide="cloud-upload" class="w-4 h-4"></i>
                    <span>Unggah Dokumen DPA Sekarang</span>
                </button>
                @endif
            </div>
            @endif
        </div>
    </div>

</div>

{{-- ========================================================================= --}}
{{-- MODALS: DAFTAR SELURUH ARSIP DPA                                          --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalDaftarSemuaDpa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                        <i data-lucide="folder-open" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Daftar Lengkap Dokumen DPA Resmi (TA {{ $tahunAktif?->tahun ?? date('Y') }})</h5>
                        <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Arsip seluruh DPA sub kegiatan Bidang Aplikasi Informatika</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($dokumen as $index => $doc)
                    @php $isAktif = $dokumenAktif && $dokumenAktif->id === $doc->id; @endphp
                    <div class="rounded-xl border p-3 flex flex-col justify-between transition-all duration-150 {{ $isAktif ? 'border-[#1d4ed8] bg-blue-50/40 ring-2 ring-blue-500/20' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-mono font-bold {{ $isAktif ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                    #{{ $index + 1 }} &bull; {{ $doc->kategori }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $doc->status }}
                                </span>
                            </div>
                            <h4 class="text-xs font-extrabold text-slate-800 mb-1 leading-snug">{{ $doc->judul }}</h4>
                            @if($doc->nomor_dpa)
                            <div class="text-[11px] font-mono text-slate-400 mb-1">{{ $doc->nomor_dpa }}</div>
                            @endif
                            @if($doc->catatan)
                            <div class="text-xs text-slate-500 italic mb-2">{{ $doc->catatan }}</div>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-2.5 border-t border-slate-100 mt-2">
                            <span class="text-xs text-slate-400 flex items-center gap-1 font-mono">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 text-rose-500"></i>
                                {{ number_format($doc->ukuran_berkas / 1024, 0, ',', '.') }} KB
                            </span>
                            <a href="{{ route('dpa.index', ['pilih' => $doc->id]) }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-bold transition {{ $isAktif ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-[#1d4ed8] hover:text-white' }}">
                                {{ $isAktif ? 'Sedang Dibuka' : 'Buka Dokumen' }}
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODALS: UNGGAH DPA BARU                                                   --}}
{{-- ========================================================================= --}}
@if(auth()->user()->isSuperadmin())
<div class="modal fade" id="modalUnggahDpa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('dpa.simpan-unggah') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                            <i data-lucide="cloud-upload" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Unggah Berkas Dokumen DPA Baru</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Tambahkan dokumen DPA resmi format PDF</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Kategori DPA <span class="text-rose-500">*</span></label>
                            <select name="kategori" class="form-select form-select-sm rounded-lg" required>
                                <option value="MURNI" selected>DPA Murni</option>
                                <option value="PERUBAHAN">DPA Perubahan</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Jumlah Halaman</label>
                            <input type="number" name="jumlah_halaman" class="form-control form-control-sm rounded-lg" placeholder="e.g. 14">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Judul Dokumen DPA <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul" class="form-control form-control-sm rounded-lg" placeholder="Contoh: DPA 2.16.03.1.02.0032 - Penyediaan Akses Internet" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Nomor Registrasi DPA</label>
                        <input type="text" name="nomor_dpa" class="form-control form-control-sm rounded-lg" placeholder="Contoh: DPA/A.1/2.16.03.1.02.0032/001/2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Pilih Berkas PDF <span class="text-rose-500">*</span></label>
                        <input type="file" name="berkas" class="form-control form-control-sm rounded-xl" accept=".pdf" required>
                        <span class="text-[11px] text-slate-400 mt-1 block">Hanya berkas berformat PDF resmi (Maksimal 30 MB).</span>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Catatan / Rincian Singkat (Opsional)</label>
                        <textarea name="catatan" class="form-control form-control-sm rounded-lg" rows="2" placeholder="Contoh: Pagu DPA Sub Kegiatan Rp 6.136.657.402 (13 Rekening Belanja)"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="cloud-upload" class="w-3.5 h-3.5"></i>
                        <span>Unggah &amp; Tampilkan Berkas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('skrip-tambahan')
<script>
let isCleanFullscreen = false;

function setPdfZoom(zoomVal) {
    const iframe = document.getElementById('iframePdfViewer');
    if (!iframe) return;

    // Update active button state
    document.querySelectorAll('.inline-flex button').forEach(b => {
        b.classList.remove('bg-[#1d4ed8]', 'text-white');
        b.classList.add('text-slate-600');
    });

    const baseUrl = iframe.src.split('#')[0];
    if (zoomVal === 'page-width') {
        iframe.src = baseUrl + '#view=FitH&zoom=page-width&pagemode=none&toolbar=1';
        const btn = document.getElementById('btnFitWidth');
        if (btn) {
            btn.classList.add('bg-[#1d4ed8]', 'text-white');
            btn.classList.remove('text-slate-600');
        }
    } else {
        iframe.src = baseUrl + `#zoom=${zoomVal}&pagemode=none&toolbar=1`;
    }
}

function toggleCleanFullscreen() {
    const wrapper = document.getElementById('wrapperDpaReader');
    const icon = document.getElementById('iconCleanFullscreen');
    if (!wrapper) return;

    isCleanFullscreen = !isCleanFullscreen;
    if (isCleanFullscreen) {
        wrapper.classList.add('fullscreen-mode');
        if (icon) icon.setAttribute('data-lucide', 'shrink');
    } else {
        wrapper.classList.remove('fullscreen-mode');
        if (icon) icon.setAttribute('data-lucide', 'expand');
    }
    if (window.lucide) {
        lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (window.lucide) {
        lucide.createIcons();
    }
});
</script>
@endpush
@endsection
