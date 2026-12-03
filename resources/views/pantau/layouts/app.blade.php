<!DOCTYPE html>
<html lang="id" class="h-full bg-[#f8fafc]">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'SIPANTAS - Portal Pemantauan Anggaran Kanwil DJPb Provinsi Aceh')</title>

  <!-- Favicon SIPANTAS -->
  <link rel="icon" type="image/png" href="{{ asset('images/paras_icon.png') }}?v=4">
  <link rel="apple-touch-icon" href="{{ asset('images/paras_icon.png') }}?v=4">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Font: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Chart.js & DataLabels CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
          },
          colors: {
            treasury: {
              navy: '#091326',
              blue: '#1d4ed8',
              amber: '#f59e0b',
              slate: '#0f172a'
            }
          }
        }
      }
    }
  </script>
  <style>
    /* ========================================================
       FINTECH DESIGN TOKENS & ACCESSIBILITY SCALE
       ======================================================== */
    :root {
      --app-font-scale: 1;
      --surface-canvas: #f8fafc;
      --surface-card: #ffffff;
      --border-hairline: #e2e8f0;
    }

    html {
      font-size: calc(15px * var(--app-font-scale));
      scroll-behavior: smooth;
    }

    body {
      background-color: var(--surface-canvas);
      color: #0f172a;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* Font Scale Classes (Senior-friendly readability) */
    html.font-scale-large {
      --app-font-scale: 1.08;
    }
    html.font-scale-xlarge {
      --app-font-scale: 1.16;
    }

    /* Tabular numbers for aligned financial tables & KPIs */
    .font-mono,
    .tabular-nums {
      font-variant-numeric: tabular-nums;
      font-feature-settings: "tnum";
    }

    /* Enterprise Data Table spacing */
    tbody tr td {
      padding-top: 0.7rem;
      padding-bottom: 0.7rem;
    }

    /* Fintech elevated card utility */
    .fintech-card {
      background-color: var(--surface-card);
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 1rem;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    @media print {
      #sidebarMenu, header, footer, #globalSearchModal { display: none !important; }
      body { overflow: visible !important; background: #fff !important; }
      .overflow-y-auto { overflow: visible !important; height: auto !important; }
    }
  </style>
  @stack('styles')
</head>
<body class="h-full antialiased font-sans flex flex-col lg:flex-row overflow-hidden">

  <!-- Mobile Backdrop Overlay for Sidebar Drawer -->
  <div id="sidebarBackdrop" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm hidden transition-opacity lg:hidden" onclick="closeSidebarDrawer()"></div>

  <!-- 1. SIDEBAR NAVIGASI SIPANTAS -->
  @include('pantau.layouts.sidebar')

  <!-- 2. MAIN CONTAINER AREA -->
  <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto overflow-x-hidden">

    <!-- EXECUTIVE TOP NAVIGATION BAR -->
    <header class="h-14 bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 px-4 sm:px-6 flex items-center shrink-0">
      <div class="flex items-center justify-between gap-3 w-full max-w-[1600px] mx-auto">

        <!-- Left: Mobile Toggle & Live Status -->
        <div class="flex items-center gap-2.5 shrink-0">
          <button id="sidebarToggle" type="button" class="lg:hidden p-1.5 -ml-1 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 transition-colors" title="Buka Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>

          <a href="{{ route('pantau.dashboard') }}" class="lg:hidden w-8 h-8 rounded-lg bg-white p-0.5 border border-slate-200 flex items-center justify-center shrink-0 overflow-hidden">
            <img src="{{ asset('images/paras_icon.png') }}" alt="Logo SIPANTAS" class="w-full h-full object-contain">
          </a>

          <div class="hidden sm:flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80">
            <span class="relative flex h-2 w-2 shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
            </span>
            <span class="text-[11px] font-semibold text-emerald-800 tracking-tight">SINTESA · T.A. 2026</span>
          </div>

          <div class="sm:hidden flex flex-col leading-none">
            <span class="text-xs font-extrabold text-slate-900">SIPANTAS</span>
            <span class="text-[10px] font-semibold text-blue-700 mt-0.5">Kanwil DJPb Aceh</span>
          </div>
        </div>

        <!-- Center: Command Palette Trigger -->
        <div class="flex-1 min-w-0 max-w-lg mx-1 sm:mx-3">
          <button onclick="openGlobalSearch()" type="button"
                  class="w-full flex items-center justify-between gap-2 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/90 text-xs text-slate-500 hover:text-slate-700 transition-all group overflow-hidden">
            <div class="flex items-center gap-2 min-w-0">
              <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <span class="truncate">Cari satker, kode DIPA, atau lompat ke modul...</span>
            </div>
            <kbd class="hidden sm:inline-flex items-center px-1.5 py-0.5 text-[10px] font-mono font-semibold bg-white text-slate-500 border border-slate-200 rounded shrink-0">Ctrl K</kbd>
          </button>
        </div>

        <!-- Right: Accessibility, Display Tools & SKKI Access -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Font Scale Switcher -->
          <div class="hidden sm:flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80" title="Ukuran Teks">
            <button type="button" onclick="setFontScale('normal')" id="btnFontNormal" class="px-2 py-0.5 rounded-md text-xs font-bold bg-white text-blue-700 shadow-sm transition-all" title="Ukuran Standar">A</button>
            <button type="button" onclick="setFontScale('large')" id="btnFontLarge" class="px-2 py-0.5 rounded-md text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all" title="Ukuran Besar">A⁺</button>
            <button type="button" onclick="setFontScale('xlarge')" id="btnFontXLarge" class="px-2 py-0.5 rounded-md text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all" title="Ukuran Jumbo">A⁺⁺</button>
          </div>

          <!-- Mode TV -->
          <button type="button" onclick="toggleFullScreen()" title="Mode TV / Layar Penuh"
                  class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200/80 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
            </svg>
            <span>Mode TV</span>
          </button>

          <!-- Print -->
          <button type="button" onclick="window.print()" title="Cetak Ringkasan"
                  class="hidden sm:inline-flex p-1.5 rounded-lg border border-slate-200/80 bg-white hover:bg-slate-50 text-slate-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
          </button>

          <!-- User Profile / Masuk SKKI -->
          @auth
            <a href="{{ route('dashboard') }}" title="Masuk ke Ruang Kerja SKKI (MTL &amp; Disposisi)"
               class="flex items-center gap-2 pl-2.5 border-l border-slate-200 hover:opacity-85 transition">
              <div class="text-right hidden xl:block">
                <div class="text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->nama }}</div>
                <div class="text-[11px] text-slate-500 font-medium">{{ auth()->user()->kantor()?->nama ?? 'Kanwil DJPb Aceh' }}</div>
              </div>
              <div class="w-8 h-8 rounded-full bg-blue-700 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                {{ mb_substr(auth()->user()->nama, 0, 1) }}
              </div>
            </a>
          @else
            <a href="{{ route('login') }}" title="Login Pegawai (Ruang Kerja SKKI)" class="flex items-center pl-2.5 border-l border-slate-200">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#091326] hover:bg-blue-700 text-white text-xs font-semibold transition-colors shadow-sm">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Masuk SKKI</span>
              </span>
            </a>
          @endauth
        </div>

      </div>
    </header>

    <!-- Main Content Blade Section -->
    <main class="flex-1 p-4 sm:p-5 lg:p-6 max-w-[1600px] w-full mx-auto space-y-5">
      @yield('content')
    </main>

    <!-- Institutional Footer Bar -->
    <footer class="mt-auto px-6 py-3.5 border-t border-slate-200/80 bg-white flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
      <div class="flex items-center gap-2">
        <span class="font-bold text-slate-800">SIPANTAS</span>
        <span class="text-slate-300">·</span>
        <span>Kantor Wilayah Direktorat Jenderal Perbendaharaan Provinsi Aceh</span>
      </div>
      <div class="text-slate-500">
        <span>Kementerian Keuangan Republik Indonesia &copy; 2026 · SI-PANTAS SKKI</span>
      </div>
    </footer>

  </div>

  <!-- 3. SPOTLIGHT COMMAND PALETTE SEARCH (CTRL+K / '/') -->
  <div id="globalSearchModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-start justify-center p-4 sm:pt-20">
    <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

      <div class="p-3.5 border-b border-slate-200 flex items-center gap-3 bg-slate-50/70">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               id="globalSearchInput"
               placeholder="Ketik nama modul, satker, atau kata kunci (Enter untuk cari satker)..."
               class="w-full bg-transparent text-sm font-medium text-slate-900 placeholder-slate-400 focus:outline-none"
               autocomplete="off">
        <button type="button" onclick="closeGlobalSearch()" class="text-[11px] px-2 py-1 rounded-md bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 font-mono">
          ESC
        </button>
      </div>

      <div class="max-h-80 overflow-y-auto p-3 space-y-1 text-xs" id="globalSearchResults">
        <div class="px-2 py-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Navigasi Modul</div>

        <a href="{{ route('pantau.dashboard') }}" data-search="dashboard utama executive kpi apbn" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition-colors group">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </span>
            <div>
              <div class="font-bold text-slate-900 group-hover:text-blue-700">Dashboard Utama Eksekutif</div>
              <div class="text-[11px] text-slate-500">Konsolidasi 7 KPPN · Pagu, Realisasi, Top 10 K/L &amp; BA BUN</div>
            </div>
          </div>
          <span class="text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('satker.index') }}" data-search="realisasi anggaran satker dipa jenis belanja" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition-colors group">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-amber-50 border border-amber-100 text-amber-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </span>
            <div>
              <div class="font-bold text-slate-900 group-hover:text-blue-700">Realisasi Anggaran Satker</div>
              <div class="text-[11px] text-slate-500">Daftar lengkap Satker K/L &amp; BA BUN se-Aceh + Export CSV</div>
            </div>
          </div>
          <span class="text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('tkd.index') }}" data-search="tkd transfer ke daerah dana desa otsus dbh dak fisik" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition-colors group">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
            </span>
            <div>
              <div class="font-bold text-slate-900 group-hover:text-blue-700">Transfer Ke Daerah (TKD Aceh)</div>
              <div class="text-[11px] text-slate-500">Dana Desa, Otonomi Khusus, DBH &amp; DAK Fisik</div>
            </div>
          </div>
          <span class="text-slate-400">&rarr;</span>
        </a>

        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" data-search="ruang kerja skki scsi mtl disposisi login" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition-colors group">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </span>
            <div>
              <div class="font-bold text-slate-900 group-hover:text-blue-700">Ruang Kerja SKKI (SCSI)</div>
              <div class="text-[11px] text-slate-500">Matriks Tindak Lanjut (MTL), Disposisi Digital &amp; Admin</div>
            </div>
          </div>
          <span class="text-slate-400">&rarr;</span>
        </a>

        <div class="px-2 pt-2.5 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pencarian Cepat Satker</div>
        <a href="{{ route('satker.index') }}?search=SABANG" data-search="sabang bps 019700" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors">
          <div class="flex items-center gap-2.5">
            <span class="font-mono text-blue-700 font-bold">019700</span>
            <span class="font-semibold text-slate-800">BPS Kota Sabang</span>
          </div>
          <span class="text-[11px] font-semibold text-slate-500">Buka Realisasi &rarr;</span>
        </a>
        <a href="{{ route('satker.index') }}?search=PIDIE" data-search="pidie jaya pertanahan 061820" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors">
          <div class="flex items-center gap-2.5">
            <span class="font-mono text-blue-700 font-bold">061820</span>
            <span class="font-semibold text-slate-800">Kantor Pertanahan Kab. Pidie Jaya</span>
          </div>
          <span class="text-[11px] font-semibold text-slate-500">Buka Realisasi &rarr;</span>
        </a>
        <a href="{{ route('satker.index') }}?search=BKKBN" data-search="bkkbn aceh 018377" class="cmd-item flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors">
          <div class="flex items-center gap-2.5">
            <span class="font-mono text-blue-700 font-bold">018377</span>
            <span class="font-semibold text-slate-800">Perwakilan BKKBN Provinsi Aceh</span>
          </div>
          <span class="text-[11px] font-semibold text-slate-500">Buka Realisasi &rarr;</span>
        </a>
      </div>

      <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500 font-mono">
        <span>Tekan Enter untuk cari langsung di daftar Satker</span>
        <span>Kanwil DJPb Aceh</span>
      </div>

    </div>
  </div>

  <!-- Global Scripts & Unified Chart Theme -->
  <script>
    // Unified Fintech Palette for Chart.js across all SIPANTAS views
    window.SIPANTAS_COLORS = {
      navy: '#091326',
      pagu: '#1d4ed8',
      paguSoft: 'rgba(29, 78, 216, 0.14)',
      realisasi: '#f59e0b',
      emerald: '#10b981',
      rose: '#e11d48',
      slate: '#475569',
      grid: 'rgba(148, 163, 184, 0.18)'
    };

    // Realtime Clock Update
    setInterval(function() {
      const d = new Date();
      const h = String(d.getHours()).padStart(2, '0');
      const m = String(d.getMinutes()).padStart(2, '0');
      const el = document.getElementById('liveClock');
      if (el) el.textContent = `${h}:${m} WIB`;
    }, 1000);

    // Mobile Sidebar Drawer Toggle & Backdrop
    const toggle = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const sidebar = document.getElementById('sidebarMenu');
    const backdrop = document.getElementById('sidebarBackdrop');

    function openSidebarDrawer() {
      if (sidebar) sidebar.classList.remove('-translate-x-full');
      if (backdrop) backdrop.classList.remove('hidden');
    }

    function closeSidebarDrawer() {
      if (sidebar) sidebar.classList.add('-translate-x-full');
      if (backdrop) backdrop.classList.add('hidden');
    }

    if (toggle) {
      toggle.addEventListener('click', () => {
        if (sidebar && sidebar.classList.contains('-translate-x-full')) {
          openSidebarDrawer();
        } else {
          closeSidebarDrawer();
        }
      });
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', closeSidebarDrawer);
    }

    document.querySelectorAll('#sidebarMenu a').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 1024) closeSidebarDrawer();
      });
    });

    // Fullscreen Mode TV Toggle
    function toggleFullScreen() {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(() => {});
      } else if (document.exitFullscreen) {
        document.exitFullscreen();
      }
    }

    // Spotlight Command Palette
    function openGlobalSearch() {
      const modal = document.getElementById('globalSearchModal');
      const input = document.getElementById('globalSearchInput');
      if (modal) {
        modal.classList.remove('hidden');
        if (input) {
          input.value = '';
          filterGlobalSearch('');
          setTimeout(() => input.focus(), 50);
        }
      }
    }

    function closeGlobalSearch() {
      const modal = document.getElementById('globalSearchModal');
      if (modal) modal.classList.add('hidden');
    }

    function filterGlobalSearch(query) {
      const q = (query || '').trim().toLowerCase();
      document.querySelectorAll('#globalSearchResults .cmd-item').forEach(item => {
        const hay = (item.getAttribute('data-search') || '') + ' ' + item.textContent.toLowerCase();
        item.style.display = (!q || hay.includes(q)) ? 'flex' : 'none';
      });
    }

    document.getElementById('globalSearchInput')?.addEventListener('input', function(e) {
      filterGlobalSearch(e.target.value);
    });

    document.getElementById('globalSearchInput')?.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        const q = e.target.value.trim();
        if (q) {
          window.location.href = "{{ route('satker.index') }}?search=" + encodeURIComponent(q);
        }
      }
    });

    // Keyboard Shortcuts: '/' or 'Ctrl+K'
    document.addEventListener('keydown', function(e) {
      if ((e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') ||
          (e.key === 'k' && (e.ctrlKey || e.metaKey))) {
        e.preventDefault();
        openGlobalSearch();
      }
      if (e.key === 'Escape') {
        closeGlobalSearch();
      }
    });

    document.getElementById('globalSearchModal')?.addEventListener('click', function(e) {
      if (e.target === this) closeGlobalSearch();
    });

    // Unified Chart.js Defaults (Fintech Crisp Styling)
    if (typeof Chart !== 'undefined') {
      Chart.defaults.font.family = '"Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, sans-serif';
      Chart.defaults.font.size = 12;
      Chart.defaults.font.weight = '600';
      Chart.defaults.color = '#334155';

      if (Chart.defaults.plugins) {
        if (Chart.defaults.plugins.tooltip) {
          Chart.defaults.plugins.tooltip.backgroundColor = '#0f172a';
          Chart.defaults.plugins.tooltip.titleColor = '#f8fafc';
          Chart.defaults.plugins.tooltip.bodyColor = '#e2e8f0';
          Chart.defaults.plugins.tooltip.borderColor = 'rgba(148, 163, 184, 0.25)';
          Chart.defaults.plugins.tooltip.borderWidth = 1;
          Chart.defaults.plugins.tooltip.titleFont = { size: 12.5, weight: 'bold', family: '"Plus Jakarta Sans"' };
          Chart.defaults.plugins.tooltip.bodyFont = { size: 12, weight: '500', family: '"Plus Jakarta Sans"' };
          Chart.defaults.plugins.tooltip.padding = 10;
          Chart.defaults.plugins.tooltip.cornerRadius = 10;
        }
        if (Chart.defaults.plugins.legend && Chart.defaults.plugins.legend.labels) {
          Chart.defaults.plugins.legend.labels.font = { size: 12, weight: '600', family: '"Plus Jakarta Sans"' };
          Chart.defaults.plugins.legend.labels.color = '#334155';
          Chart.defaults.plugins.legend.labels.padding = 14;
          Chart.defaults.plugins.legend.labels.usePointStyle = true;
        }
      }
    }

    function setFontScale(scale) {
      const html = document.documentElement;
      html.classList.remove('font-scale-large', 'font-scale-xlarge');

      const btnNorm = document.getElementById('btnFontNormal');
      const btnLg = document.getElementById('btnFontLarge');
      const btnXl = document.getElementById('btnFontXLarge');

      [btnNorm, btnLg, btnXl].forEach(b => {
        if (b) {
          b.className = 'px-2 py-0.5 rounded-md text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all';
        }
      });

      if (scale === 'large') {
        html.classList.add('font-scale-large');
        if (btnLg) btnLg.className = 'px-2 py-0.5 rounded-md text-xs font-bold bg-white text-blue-700 shadow-sm transition-all';
      } else if (scale === 'xlarge') {
        html.classList.add('font-scale-xlarge');
        if (btnXl) btnXl.className = 'px-2 py-0.5 rounded-md text-xs font-bold bg-white text-blue-700 shadow-sm transition-all';
      } else {
        if (btnNorm) btnNorm.className = 'px-2 py-0.5 rounded-md text-xs font-bold bg-white text-blue-700 shadow-sm transition-all';
      }

      localStorage.setItem('paras_font_scale', scale);
    }

    (function() {
      const saved = localStorage.getItem('paras_font_scale') || 'normal';
      setFontScale(saved);
    })();
  </script>

  @stack('scripts')
</body>
</html>
