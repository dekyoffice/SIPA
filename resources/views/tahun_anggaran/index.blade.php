@extends('layouts.app')

@section('judul', 'Tahun Anggaran')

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
                    <i data-lucide="calendar-range" class="w-5.5 h-5.5"></i>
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
                        <span class="text-[11px] font-bold text-blue-700">Siklus Anggaran &amp; DPA</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        SIPA ANGGARAN &mdash; Pengaturan Tahun Anggaran
                    </h1>

                    <!-- Clean Subtitle -->
                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Kelola siklus periode tahun anggaran, penguncian data DPA murni, dan validasi aktivasi tahun berjalan
                    </p>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahTahun">
                    <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Tahun Anggaran</span>
                </button>
            </div>
        </div>

        <!-- Quick Access Metric Cards: PERSIS GAYA DASBOR UTAMA -->
        <div class="pt-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                
                <!-- CARD 1 (Featured Royal Blue Card): Tahun Anggaran Aktif -->
                <div class="quick-card bg-gradient-to-br from-[#1d4ed8] via-[#2563eb] to-[#1e40af] text-white shadow-lg shadow-blue-600/25 border border-blue-400/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-100 uppercase tracking-wider">Tahun Anggaran Aktif</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white backdrop-blur-xs">
                                PERIODE BERJALAN
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight mb-1 text-white">
                            TA {{ $tahunAktif?->tahun ?? '-' }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                        <span><i data-lucide="check-circle-2" class="w-3 h-3 inline mr-1 text-blue-200"></i>Status DPA: {{ $tahunAktif?->status_anggaran ?? 'FINAL' }}</span>
                        <span class="font-bold text-white">{{ $tahunAktif?->is_terkunci ? 'TERKUNCI' : 'TERBUKA' }}</span>
                    </div>
                </div>

                <!-- CARD 2 (White Clean Card): Total Arsip Periode -->
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Arsip Periode</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] font-tabular border border-blue-200/60">
                                DATABASE SIPA
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $daftarTahun->count() }} Tahun Periode
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-[#1d4ed8] transition-all duration-500" style="width: 100%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Rekam jejak siklus APBD Diskominfo Prov. Kalbar</span>
                    </div>
                </div>

                <!-- CARD 3 (White Clean Card): Integritas & Penguncian Data -->
                @php
                    $terkunciCount = $daftarTahun->where('is_terkunci', true)->count();
                    $terbukaCount = $daftarTahun->where('is_terkunci', false)->count();
                @endphp
                <div class="quick-card bg-white border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Integritas &amp; Keamanan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200/60 font-tabular">
                                {{ $terkunciCount }} TERKUNCI
                            </span>
                        </div>
                        <div class="text-xl sm:text-2xl font-black font-tabular tracking-tight text-slate-800 mb-1">
                            {{ $terbukaCount }} Terbuka • {{ $terkunciCount }} Kunci
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-1.5">
                            <div class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: {{ $daftarTahun->count() > 0 ? ($terkunciCount / $daftarTahun->count()) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-[11px] text-slate-600 font-medium">Proteksi integritas angka belanja dan kas</span>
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
    <!-- 2. DAFTAR KARTU SIKLUS TAHUN ANGGARAN (SECTION CARD KEDUA)                 -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        
        <!-- Header Section Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-100 shadow-2xs shrink-0">
                    <i data-lucide="calendar" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800 leading-snug m-0">
                        Daftar Siklus Tahun Anggaran
                    </h2>
                    <p class="text-xs text-slate-600 font-medium m-0 mt-1">
                        Status operasional periode, ringkasan struktur program-kegiatan, dan kontrol aktivasi tahun berjalan
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">
                <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                <span>Total {{ $daftarTahun->count() }} Siklus TA</span>
            </span>
        </div>

        <!-- Grid Cards Tahun Anggaran -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 pt-1">
            @forelse($daftarTahun as $th)
            <div class="rounded-2xl border transition-all duration-200 flex flex-col justify-between overflow-hidden {{ $th->is_aktif ? 'border-[#1d4ed8] shadow-md shadow-blue-500/10 bg-white ring-2 ring-blue-500/20' : 'border-slate-200 bg-white hover:border-slate-300 shadow-2xs' }}">
                
                @if($th->is_aktif)
                <div class="bg-gradient-to-r from-[#1d4ed8] to-[#2563eb] text-white text-[10px] font-black tracking-wider uppercase px-4 py-1 flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="check-circle" class="w-3 h-3"></i> TAHUN AKTIF SISTEM
                    </span>
                    <span class="opacity-90 font-mono">DEFAULT TA</span>
                </div>
                @endif

                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Top Row: Tahun & Status Badges -->
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <h3 class="text-2xl font-black font-tabular text-slate-900 tracking-tight leading-none mb-1">
                                    {{ $th->tahun }}
                                </h3>
                                <div class="text-xs font-semibold text-slate-500">
                                    {{ $th->nama }}
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                @if($th->is_aktif)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                                        <i data-lucide="check-circle-2" class="w-3 h-3"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                        Tidak Aktif
                                    </span>
                                @endif

                                @if($th->is_terkunci)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="lock" class="w-2.5 h-2.5"></i>
                                        Terkunci
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="unlock" class="w-2.5 h-2.5"></i>
                                        Terbuka
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Micro Stage Badge -->
                        <div class="mb-3.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase font-mono">
                                <i data-lucide="git-branch" class="w-3 h-3 text-slate-500"></i>
                                Tahap: {{ $th->status_anggaran }}
                            </span>
                        </div>

                        <!-- Structure Stats: Program, Kegiatan, Sub Kegiatan -->
                        <div class="p-3 bg-slate-50/80 rounded-xl border border-slate-200/80 mb-3.5">
                            <div class="grid grid-cols-3 text-center divide-x divide-slate-200">
                                <div class="px-1">
                                    <div class="text-base font-black font-tabular text-[#1d4ed8]">{{ $th->program_count }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Program</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-base font-black font-tabular text-[#1d4ed8]">{{ $th->kegiatan_count }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Kegiatan</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-base font-black font-tabular text-[#1d4ed8]">{{ $th->sub_kegiatan_count }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Sub Kegiatan</div>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan (jika ada) -->
                        @if($th->catatan)
                        <div class="p-2.5 bg-blue-50/50 rounded-xl border border-blue-100 text-xs text-slate-600 mb-3.5 flex items-start gap-2">
                            <i data-lucide="info" class="w-3.5 h-3.5 text-[#1d4ed8] shrink-0 mt-0.5"></i>
                            <span class="italic leading-relaxed">{{ $th->catatan }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Footer Controls -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap">
                        <div>
                            @if(!$th->is_aktif)
                            <form action="{{ route('tahun-anggaran.aktifkan', $th->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                                    <i data-lucide="star" class="w-3.5 h-3.5"></i>
                                    <span>Set Aktif</span>
                                </button>
                            </form>
                            @else
                            <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                                <i data-lucide="check" class="w-4 h-4"></i> Sedang Aktif
                            </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5">
                            <form action="{{ route('tahun-anggaran.kunci', $th->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8] cursor-pointer" title="{{ $th->is_terkunci ? 'Buka Kunci Tahun Anggaran' : 'Kunci Tahun Anggaran' }}">
                                    <i data-lucide="{{ $th->is_terkunci ? 'unlock' : 'lock' }}" class="w-3.5 h-3.5"></i>
                                    <span>{{ $th->is_terkunci ? 'Buka' : 'Kunci' }}</span>
                                </button>
                            </form>

                            @if(!$th->is_aktif)
                            <form action="{{ route('tahun-anggaran.hapus', $th->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus TA {{ $th->tahun }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center p-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-xl transition cursor-pointer" title="Hapus Tahun Anggaran">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400">
                <i data-lucide="calendar" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                <div class="font-semibold">Belum ada tahun anggaran terdaftar.</div>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- ========================================================================= --}}
{{-- MODALS: TAMBAH TAHUN ANGGARAN                                             --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalTambahTahun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2xl overflow-hidden">
            <form action="{{ route('tahun-anggaran.simpan') }}" method="POST">
                @csrf
                <div class="modal-header border-b border-slate-100 bg-slate-50/50 py-3.5 px-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1d4ed8] flex items-center justify-center border border-blue-200/80 shadow-2xs shrink-0">
                            <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-extrabold text-sm text-slate-800 leading-snug m-0">Tambah Tahun Anggaran</h5>
                            <p class="text-xs text-slate-600 font-medium m-0 mt-0.5">Daftarkan siklus periode APBD baru ke dalam sistem</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Tahun Anggaran <span class="text-rose-500">*</span></label>
                        <input type="number" name="tahun" class="form-control form-control-sm rounded-lg font-mono font-bold" placeholder="e.g. 2027" required min="2020" max="2050" value="{{ date('Y') + 1 }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Keterangan / Nama Periode <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-lg" placeholder="e.g. Tahun Anggaran {{ date('Y') + 1 }} (Rancangan/Murni)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Tahap Anggaran DPA <span class="text-rose-500">*</span></label>
                        <select name="status_anggaran" class="form-select form-select-sm rounded-lg" required>
                            <option value="DRAFT">DRAFT (Penyusunan RKA Awal)</option>
                            <option value="VALIDASI">VALIDASI (Asistensi TAPD)</option>
                            <option value="BALANCE">BALANCE (Keseimbangan Anggaran Kas)</option>
                            <option value="FINAL" selected>FINAL (DPA Murni Sah APBD)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" class="form-control form-control-sm rounded-lg" rows="2" placeholder="Catatan atau nomor peraturan daerah APBD..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 bg-slate-50/50 py-3 px-4 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-xs transition hover:shadow-md cursor-pointer">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span>Simpan Tahun Anggaran</span>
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
    });
</script>
@endpush

