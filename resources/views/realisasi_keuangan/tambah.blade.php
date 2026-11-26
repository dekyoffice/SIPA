@extends('layouts.app')

@section('judul', 'Input Realisasi SPJ')

@section('konten')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- 1. HEADER UTAMA (GAYA DASBOR UTAMA)                                       -->
    <!-- ========================================================================= -->
    <div class="section-card p-4 sm:p-5 bg-white relative overflow-hidden">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1d4ed8] to-[#1e40af] text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-700/20">
                    <i data-lucide="plus-circle" class="w-5.5 h-5.5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#1d4ed8]"></i> DISKOMINFO PROV. KALBAR
                        </span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-semibold text-slate-500">Bidang Aplikasi Informatika (Aptika)</span>
                        <span class="text-slate-300 text-xs">•</span>
                        <span class="text-[11px] font-bold text-blue-700">SPJ Belanja Baru</span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                        Input Transaksi Realisasi SPJ Baru
                    </h1>

                    <p class="text-xs text-slate-500 font-medium mt-1.5">
                        Catat kuitansi pengeluaran kas berdasarkan sub kegiatan dan rekening belanja DPA Bidang Aptika
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0 no-print">
                <a href="{{ route('realisasi-keuangan.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl shadow-2xs transition hover:text-[#1d4ed8]">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 2. FORM INPUT SPJ                                                        -->
        <!-- ========================================================================= -->
        <div class="pt-5 max-w-4xl mx-auto">
            @if(isset($errors) && $errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs" role="alert">
                <div class="flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="text-xs font-bold block mb-1">Gagal Menyimpan Transaksi:</strong>
                        <ul class="text-xs space-y-0.5 ps-3 list-disc">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <form action="{{ route('realisasi-keuangan.simpan') }}" method="POST" enctype="multipart/form-data" id="formSPJ">
                @csrf

                <div class="space-y-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Nomor SPJ / Bukti Kas <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_spj" class="form-control form-control-sm rounded-xl font-bold font-tabular text-slate-800" value="{{ old('nomor_spj') }}" placeholder="e.g. SPJ/027/APTIKA/IX/2026" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Tanggal SPJ / Kuitansi <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal" class="form-control form-control-sm rounded-xl font-bold text-slate-800" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>

                        {{-- Dropdown Pilihan Sub Kegiatan --}}
                        <div class="col-12">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Pilih Sub Kegiatan Terkait <span class="text-rose-500">*</span></label>
                            <select name="sub_kegiatan_id" id="selectSubKegiatan" class="form-select form-select-sm rounded-xl font-bold text-slate-800" required onchange="filterRekeningBySubKegiatan()">
                                <option value="">-- Pilih Sub Kegiatan Terlebih Dahulu --</option>
                                @foreach($daftarSubKegiatan as $sub)
                                <option value="{{ $sub->id }}" {{ old('sub_kegiatan_id') == $sub->id ? 'selected' : '' }}>
                                    [{{ $sub->kode }}] {{ $sub->nama }} (Pagu: Rp {{ number_format($sub->pagu ?? 0, 0, ',', '.') }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Pilihan Rekening Belanja --}}
                        <div class="col-12">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Rekening Belanja DPA <span class="text-rose-500">*</span></label>
                            <select name="rekening_belanja_id" id="selectRekening" class="form-select form-select-sm rounded-xl font-bold text-slate-800" required onchange="updateInfoRekening()">
                                <option value="">-- Pilih Rekening Belanja --</option>
                            </select>
                        </div>

                        {{-- Info Sisa Pagu Rekening Terpilih (Gaya Quick Tiles Modern) --}}
                        <div class="col-12" id="boxInfoRekening" style="display: none;">
                            <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-200/80 grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                                    <small class="text-slate-500 font-semibold block text-[11px] uppercase tracking-wider">Pagu Rekening</small>
                                    <span class="font-black text-slate-900 text-sm font-tabular text-nowrap mt-0.5 block" id="labelPaguRekening">Rp 0</span>
                                </div>
                                <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                                    <small class="text-slate-500 font-semibold block text-[11px] uppercase tracking-wider">Sudah Terpakai</small>
                                    <span class="font-black text-rose-600 text-sm font-tabular text-nowrap mt-0.5 block" id="labelTerpakaiRekening">Rp 0</span>
                                </div>
                                <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-100 shadow-2xs">
                                    <small class="text-emerald-700 font-semibold block text-[11px] uppercase tracking-wider">Sisa Pagu Tersedia</small>
                                    <span class="font-black text-emerald-700 text-sm font-tabular text-nowrap mt-0.5 block" id="labelSisaRekening">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Jumlah Realisasi Belanja (Rp) <span class="text-rose-500">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-slate-500 font-bold border-r-0 rounded-l-xl">Rp</span>
                                <input type="number" name="jumlah" id="inputJumlah" class="form-control rounded-r-xl font-bold font-tabular text-slate-800" value="{{ old('jumlah') }}" placeholder="0" required min="1" step="1" oninput="cekBatasPagu()">
                            </div>
                            <div id="peringatanOverBudget" class="text-rose-600 text-xs mt-1.5 font-bold flex items-center gap-1.5" style="display: none;">
                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-600 shrink-0"></i>
                                <span>Nilai SPJ melebihi sisa pagu rekening!</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Pihak Penerima / Rekanan / Vendor</label>
                            <input type="text" name="penerima_atau_vendor" class="form-control form-control-sm rounded-xl" value="{{ old('penerima_atau_vendor') }}" placeholder="e.g. PT. Kalbar Solusindo Digital">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Uraian / Keterangan Belanja SPJ <span class="text-rose-500">*</span></label>
                            <textarea name="uraian" class="form-control form-control-sm rounded-xl" rows="3" placeholder="Jelaskan peruntukan pengeluaran dana secara lengkap" required>{{ old('uraian') }}</textarea>
                        </div>

                        {{-- Multiple File Upload SPJ --}}
                        <div class="col-12">
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label text-xs font-bold text-slate-700 mb-0">Unggah Berkas Bukti / Kuitansi (Bisa Banyak File)</label>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#1d4ed8] border border-blue-200/60">Multi-Upload</span>
                            </div>
                            <input type="file" name="berkas[]" class="form-control form-control-sm rounded-xl" accept=".pdf,.jpg,.jpeg,.png" multiple>
                            <div class="text-[11px] text-slate-400 mt-1 font-medium">Format didukung: PDF, JPG, PNG (Maks 5 MB per berkas). Tekan Ctrl / Shift saat memilih file untuk mengunggah lebih dari 1 file sekaligus.</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-xs font-bold text-slate-700 mb-1">Catatan Tambahan</label>
                            <input type="text" name="catatan" class="form-control form-control-sm rounded-xl" value="{{ old('catatan') }}" placeholder="Catatan verifikasi atau nomor kontrak (jika ada)">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                        <a href="{{ route('realisasi-keuangan.index') }}" class="btn btn-outline-secondary btn-sm rounded-xl font-bold px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm px-5 rounded-xl font-bold shadow-xs hover:shadow-md" id="btnSimpanSPJ">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i>
                            <span>Simpan Transaksi SPJ</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('skrip-tambahan')
<script>
const dataSubKegiatan = {!! json_encode($daftarSubKegiatan) !!};
let currentSisaPagu = 0;

function filterRekeningBySubKegiatan() {
    const subId = document.getElementById('selectSubKegiatan').value;
    const selectRekening = document.getElementById('selectRekening');
    selectRekening.innerHTML = '<option value="">-- Pilih Rekening Belanja --</option>';
    document.getElementById('boxInfoRekening').style.display = 'none';
    currentSisaPagu = 0;

    if (!subId) return;

    const sub = dataSubKegiatan.find(s => s.id == subId);
    if (sub && sub.rekening_belanja) {
        sub.rekening_belanja.forEach(rek => {
            const opt = document.createElement('option');
            opt.value = rek.id;
            opt.textContent = `[${rek.kode}] ${rek.nama} (Sisa Pagu: Rp ${formatRupiah(rek.sisa_pagu)})`;
            opt.dataset.pagu = rek.pagu;
            opt.dataset.terpakai = rek.terpakai;
            opt.dataset.sisa = rek.sisa_pagu;
            selectRekening.appendChild(opt);
        });
    }
}

function updateInfoRekening() {
    const selectRekening = document.getElementById('selectRekening');
    const selectedOpt = selectRekening.options[selectRekening.selectedIndex];
    const boxInfo = document.getElementById('boxInfoRekening');

    if (selectedOpt && selectedOpt.value) {
        const pagu = parseFloat(selectedOpt.dataset.pagu || 0);
        const terpakai = parseFloat(selectedOpt.dataset.terpakai || 0);
        currentSisaPagu = parseFloat(selectedOpt.dataset.sisa || 0);

        document.getElementById('labelPaguRekening').textContent = 'Rp ' + formatRupiah(pagu);
        document.getElementById('labelTerpakaiRekening').textContent = 'Rp ' + formatRupiah(terpakai);
        document.getElementById('labelSisaRekening').textContent = 'Rp ' + formatRupiah(currentSisaPagu);
        boxInfo.style.display = 'grid';
    } else {
        boxInfo.style.display = 'none';
        currentSisaPagu = 0;
    }
    cekBatasPagu();
}

function cekBatasPagu() {
    const inputJumlah = parseFloat(document.getElementById('inputJumlah').value || 0);
    const warning = document.getElementById('peringatanOverBudget');
    const btnSimpan = document.getElementById('btnSimpanSPJ');

    if (currentSisaPagu > 0 && inputJumlah > currentSisaPagu) {
        warning.style.display = 'flex';
        warning.innerHTML = `<i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-600 shrink-0"></i><span>Nilai SPJ (Rp ${formatRupiah(inputJumlah)}) melebihi sisa pagu rekening (Rp ${formatRupiah(currentSisaPagu)})!</span>`;
        btnSimpan.disabled = true;
    } else {
        warning.style.display = 'none';
        btnSimpan.disabled = false;
    }

    if (window.lucide) {
        lucide.createIcons();
    }
}

function formatRupiah(val) {
    return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(val || 0));
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('selectSubKegiatan').value) {
        filterRekeningBySubKegiatan();
    }
    if (window.lucide) {
        lucide.createIcons();
    }
});
</script>
@endpush
@endsection
