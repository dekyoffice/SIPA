<div class="flex items-center gap-1.5 p-1 bg-slate-100/90 rounded-2xl border border-slate-200/80 overflow-x-auto no-print mb-4 shadow-2xs">
    <a href="{{ route('program.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('program.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="layers" class="w-4 h-4 {{ request()->routeIs('program.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>1. Program Kerja</span>
    </a>
    <a href="{{ route('kegiatan.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('kegiatan.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="folder-git-2" class="w-4 h-4 {{ request()->routeIs('kegiatan.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>2. Kegiatan</span>
    </a>
    <a href="{{ route('sub-kegiatan.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('sub-kegiatan.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="folder-tree" class="w-4 h-4 {{ request()->routeIs('sub-kegiatan.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>3. Sub Kegiatan</span>
    </a>
    <a href="{{ route('rekening.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('rekening.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="receipt" class="w-4 h-4 {{ request()->routeIs('rekening.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>4. Rekening Belanja</span>
    </a>
    <a href="{{ route('dinas.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('dinas.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('dinas.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>5. Profil SKPD</span>
    </a>
    <a href="{{ route('tahun-anggaran.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ request()->routeIs('tahun-anggaran.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
        <i data-lucide="calendar" class="w-4 h-4 {{ request()->routeIs('tahun-anggaran.*') ? 'text-[#1d4ed8]' : 'text-slate-400' }}"></i>
        <span>6. Tahun Anggaran</span>
    </a>
</div>
