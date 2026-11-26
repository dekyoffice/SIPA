@props([
    'title' => '',
    'subtitle' => '',
    'icon' => 'layers',
    'badge' => 'Bidang Aplikasi Informatika (Aptika)',
    'institution' => 'DISKOMINFO PROV. KALBAR'
])

<div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-3 pb-1 no-print">
    <div>
        <!-- Eyebrow: Instansi & Bidang -->
        <div class="inline-flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-blue-600"></i>
                {{ $institution }}
            </span>
            <span class="text-slate-300 hidden sm:inline">&bull;</span>
            <span class="text-xs font-semibold text-slate-500">{{ $badge }}</span>
        </div>

        <!-- Judul Utama & Ikon -->
        <div class="flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#1d4ed8] to-blue-500 flex items-center justify-center text-white shadow-xs shrink-0">
                <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-tight mb-0">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="text-xs text-slate-500 font-medium mt-0.5 mb-0">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tombol Aksi Kanan -->
    @if(isset($slot) && !$slot->isEmpty())
        <div class="flex items-center gap-2 flex-wrap shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
