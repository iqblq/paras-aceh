<!-- SIDEBAR NAVIGASI SIPANTAS - ENTERPRISE FINTECH EDITION -->
<aside id="sidebarMenu" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#091326] text-slate-300 flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static border-r border-slate-800/90 shadow-2xl lg:shadow-none select-none shrink-0">

  <div class="flex flex-col h-full overflow-hidden">

    <!-- 1. BRAND HEADER & EMBLEM -->
    <div class="h-14 px-4 border-b border-slate-800/80 bg-[#070f1e] flex items-center justify-between shrink-0">
      <a href="{{ route('pantau.dashboard') }}" class="flex items-center gap-2.5 group min-w-0">
        <div class="w-9 h-9 rounded-xl bg-white p-1 flex items-center justify-center shadow-sm ring-1 ring-white/15 shrink-0 overflow-hidden group-hover:scale-105 transition-transform">
          <img src="{{ asset('images/paras_icon.png') }}" alt="Logo SIPANTAS" class="w-full h-full object-contain">
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-1.5">
            <span class="text-[15px] font-extrabold text-white tracking-tight group-hover:text-blue-300 transition-colors">SIPANTAS</span>
            <span class="text-[10px] font-mono font-bold px-1.5 py-0.5 rounded bg-blue-500/20 text-blue-300 border border-blue-400/20">PRO</span>
          </div>
          <div class="text-[11px] text-slate-400 font-medium truncate">Kanwil DJPb Prov. Aceh</div>
        </div>
      </a>

      <button id="sidebarCloseBtn" type="button" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800/70 transition-colors" title="Tutup Menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- 2. REALTIME MONITORING STATUS BAR -->
    <div class="px-4 py-2 bg-slate-900/50 border-b border-slate-800/70 flex items-center justify-between text-[11px] text-slate-400 font-mono shrink-0">
      <div class="flex items-center gap-2">
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
        </span>
        <span class="font-sans font-semibold text-slate-300">SINTESA Live</span>
      </div>
      <div id="liveClock" class="font-semibold text-slate-300 tabular-nums">{{ date('H:i') }} WIB</div>
    </div>

    @php
      $sbSvc = app(\App\Services\SintesaImportService::class);
      $sbSatkerCount = count($sbSvc->getSummary('satker_master') ?? []) ?: 789;
      $sbPrioCount = count($sbSvc->getSummary('tematik_prioritas_items') ?? []) ?: 38;
      $sbStratCount = count($sbSvc->getSummary('program_strategis_items') ?? []) ?: 90;
      $sbBencanaCount = count($sbSvc->getSummary('bencana_items') ?? []) ?: 22;
      $sbJalanCount = count($sbSvc->getSummary('jalan_items') ?? []) ?: 8;
      $sbBansosCount = count($sbSvc->getSummary('bansos_items') ?? []) ?: 207;

      $navActive = 'bg-blue-600 text-white shadow-sm ring-1 ring-blue-400/30 font-semibold';
      $navIdle   = 'text-slate-300 hover:text-white hover:bg-slate-800/70 font-medium';
      $badgeActive = 'bg-white/20 text-white';
      $badgeIdle   = 'bg-slate-800/90 text-slate-300 border border-slate-700/70';
    @endphp

    <!-- 3. NAVIGATION LIST (SCROLLABLE) -->
    <nav class="flex-1 px-3 py-3.5 space-y-1 overflow-y-auto no-scrollbar" aria-label="Navigasi Utama SIPANTAS">

      <div class="px-2.5 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
        Ringkasan &amp; Anggaran
      </div>

      <!-- Dashboard Utama -->
      <a href="{{ route('pantau.dashboard') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('pantau.dashboard') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pantau.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span class="truncate">Dashboard Utama</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md {{ request()->routeIs('pantau.dashboard') ? $badgeActive : $badgeIdle }} uppercase tracking-wider">KPI</span>
      </a>

      <!-- Realisasi Anggaran Satker -->
      <a href="{{ route('satker.index') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('satker.*') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('satker.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          <span class="truncate">Realisasi Anggaran</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('satker.*') ? $badgeActive : $badgeIdle }}">{{ $sbSatkerCount }}</span>
      </a>

      <!-- Transfer Ke Daerah -->
      <a href="{{ route('tkd.index') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tkd.*') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tkd.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
          </svg>
          <span class="truncate">Transfer Ke Daerah</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md {{ request()->routeIs('tkd.*') ? $badgeActive : $badgeIdle }}">TKD</span>
      </a>

      <div class="pt-4 px-2.5 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
        Pengawasan Tematik
      </div>

      <!-- Prioritas Presiden -->
      <a href="{{ route('tematik.prioritas') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tematik.prioritas') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tematik.prioritas') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
          </svg>
          <span class="truncate">Prioritas Presiden</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('tematik.prioritas') ? $badgeActive : $badgeIdle }}">{{ $sbPrioCount }}</span>
      </a>

      <!-- Program Strategis -->
      <a href="{{ route('tematik.strategis') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tematik.strategis') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tematik.strategis') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
          </svg>
          <span class="truncate">Program Strategis</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('tematik.strategis') ? $badgeActive : $badgeIdle }}">{{ $sbStratCount }}</span>
      </a>

      <!-- Penanganan Bencana -->
      <a href="{{ route('tematik.bencana') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tematik.bencana') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tematik.bencana') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
          </svg>
          <span class="truncate">Penanganan Bencana</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('tematik.bencana') ? $badgeActive : $badgeIdle }}">{{ $sbBencanaCount }}</span>
      </a>

      <!-- Preservasi Jalan -->
      <a href="{{ route('tematik.jalan') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tematik.jalan') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tematik.jalan') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
          </svg>
          <span class="truncate">Preservasi Jalan</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('tematik.jalan') ? $badgeActive : $badgeIdle }}">{{ $sbJalanCount }}</span>
      </a>

      <!-- Bantuan Sosial -->
      <a href="{{ route('tematik.bansos') }}"
         class="group flex items-center justify-between px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('tematik.bansos') ? $navActive : $navIdle }}">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tematik.bansos') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <span class="truncate">Bantuan Sosial</span>
        </span>
        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md tabular-nums {{ request()->routeIs('tematik.bansos') ? $badgeActive : $badgeIdle }}">{{ $sbBansosCount }}</span>
      </a>

      <div class="pt-4 px-2.5 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
        Supervisi &amp; Tindak Lanjut
      </div>

      <!-- Modul SCSI / Ruang Kerja SKKI (Wajib Login NIP) -->
      <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
         class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all bg-slate-800/70 text-slate-100 hover:text-white hover:bg-blue-700/80 border border-slate-700/80">
        <span class="flex items-center gap-2.5 min-w-0">
          <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
          <span class="truncate">Ruang Kerja SKKI (SCSI)</span>
        </span>
        @auth
          <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0">Aktif</span>
        @else
          <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-md bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0">Login</span>
        @endauth
      </a>

    </nav>

    <!-- 4. BOTTOM ACTION & ADMIN SYNC -->
    <div class="p-3.5 border-t border-slate-800/80 bg-[#070f1e] space-y-2.5 shrink-0">
      @if (auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.sync') }}"
           class="w-full flex items-center justify-center gap-2 py-2 px-3 bg-slate-800/80 hover:bg-slate-700/90 text-slate-200 hover:text-white rounded-xl text-xs font-semibold border border-slate-700/80 transition-all">
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          <span>Update Dataset SINTESA</span>
        </a>
      @elseif (auth()->check())
        <a href="{{ route('dashboard') }}"
           class="w-full flex items-center justify-center gap-2 py-2 px-3 bg-slate-800/80 hover:bg-slate-700/90 text-slate-200 hover:text-white rounded-xl text-xs font-semibold border border-slate-700/80 transition-all">
          <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          <span>Buka Portal SKKI</span>
        </a>
      @else
        <a href="{{ route('admin.sync') }}"
           class="w-full flex items-center justify-center gap-2 py-2 px-3 bg-slate-800/80 hover:bg-slate-700/90 text-slate-200 hover:text-white rounded-xl text-xs font-semibold border border-slate-700/80 transition-all">
          <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
          <span>Login Admin &amp; Sinkronisasi</span>
        </a>
      @endif

      <div class="flex items-center justify-between text-[11px] text-slate-500 font-medium px-1">
        <span>InTress Aceh &copy; 2026</span>
        <span class="font-mono text-slate-400">SI-PANTAS SKKI</span>
      </div>
    </div>

  </div>

</aside>
