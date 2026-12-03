<!-- SHARED ENTERPRISE FINTECH HEADER FOR TEMATIK MODULES -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
  <div>
    <div class="flex items-center gap-2 text-[11px] font-semibold text-blue-700 uppercase tracking-wider mb-0.5">
      <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
      <span>{{ $eyebrow ?? 'Pengawasan Tematik APBN' }}</span>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">
        {{ $title }}
      </h1>
      @if(!empty($badge))
        <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 tabular-nums">
          {{ $badge }}
        </span>
      @endif
    </div>
    @if(!empty($subtitle))
      <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">{{ $subtitle }}</p>
    @endif
  </div>

  @if(!empty($exportRoute))
    <div class="flex items-center gap-2 shrink-0">
      <a href="{{ $exportRoute }}"
         class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        <span>Unduh CSV</span>
      </a>
    </div>
  @endif
</div>
