@php
    $dinas = $profilDinas ?? $dinasAktif ?? \App\Models\Department::first();
    $program = $programUtama ?? \App\Models\Program::first();
@endphp

<div class="lembar-pengesahan-komponen" style="margin-top: 28px; page-break-inside: avoid; font-size: 9pt;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; text-align: center;">
        {{-- Kolom Kiri: Pengguna Anggaran / Kepala Dinas --}}
        <div style="width: 45%;">
            <p style="margin-bottom: 4px;">Mengetahui,</p>
            <p style="margin: 0; font-weight: bold; line-height: 1.3;">
                Kepala {{ $dinas?->nama ?? 'Dinas Komunikasi dan Informatika' }}<br>
                Provinsi Kalimantan Barat
            </p>
            <div style="height: 55px;"></div>
            @if(!empty($dinas?->nama_kepala))
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ $dinas->nama_kepala }}</p>
                @if(!empty($dinas?->pangkat_kepala))
                    <p style="margin: 0;">{{ $dinas->pangkat_kepala }}</p>
                @endif
                @if(!empty($dinas?->nip_kepala))
                    <p style="margin: 0;">NIP. {{ format_nip($dinas->nip_kepala) }}</p>
                @endif
            @else
                <div style="height: 20px;"></div>
                <p style="margin: 0; font-style: italic; color: #555;">(Kepala Dinas)</p>
            @endif
        </div>

        {{-- Kolom Kanan: Pejabat Pelaksana Teknis Kegiatan (PPTK) --}}
        <div style="width: 45%;">
            <p style="margin-bottom: 4px;">Pontianak, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p style="margin: 0; font-weight: bold; line-height: 1.3;">
                Pejabat Pelaksana Teknis Kegiatan (PPTK)<br>
                {{ $program?->nama ? ucwords(strtolower($program->nama)) : 'Bidang Aplikasi Informatika' }}
            </p>
            <div style="height: 55px;"></div>
            @if(!empty($dinas?->nama_pejabat))
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ $dinas->nama_pejabat }}</p>
                @if(!empty($dinas?->pangkat_pejabat))
                    <p style="margin: 0;">{{ $dinas->pangkat_pejabat }}</p>
                @endif
                @if(!empty($dinas?->nip_pejabat))
                    <p style="margin: 0;">NIP. {{ format_nip($dinas->nip_pejabat) }}</p>
                @endif
            @else
                {{-- Baris kosong untuk tanda tangan basah dengan label "PPTK" tanpa nama dan titik-titik --}}
                <div style="height: 20px;"></div>
                <p style="margin: 0; font-weight: 600;">( PPTK )</p>
            @endif
        </div>
    </div>
</div>
