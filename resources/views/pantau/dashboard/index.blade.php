@extends('pantau.layouts.app')

@section('title', 'Dashboard Utama - SIPANTAS Kanwil DJPb Provinsi Aceh')

@section('content')
<div class="space-y-6">

  <!-- PAGE HEADER -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <div class="flex items-center gap-2 text-[11px] font-semibold text-blue-700 uppercase tracking-wider mb-0.5">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
        <span>Executive Financial Intelligence</span>
      </div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">
        Dashboard Perbendaharaan Aceh
      </h1>
      <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">
        Konsolidasi {{ count($regionalMatrix['kppns'] ?? []) ?: 7 }} KPPN lingkup Kanwil DJPb Provinsi Aceh · {{ $regionalMatrix['ALL']['all']['satker_count'] ?? 789 }} Satker K/L &amp; BA BUN
      </p>
    </div>

    <div class="hidden sm:flex items-center gap-3 bg-white border border-slate-200/90 rounded-xl px-3.5 py-2 shadow-sm shrink-0">
      <img src="{{ asset('images/paras.png') }}" alt="Logo SIPANTAS" class="h-7 w-auto object-contain">
    </div>
  </div>

  @php
    $heroInit = $regionalMatrix['ALL']['all'] ?? [
      'pagu_formatted' => $kpi['total_pagu_formatted'],
      'realisasi_formatted' => $kpi['total_realisasi_formatted'],
      'sisa_formatted' => $kpi['sisa_pagu_formatted'],
      'blokir_formatted' => $kpi['total_blokir_formatted'],
      'persen_realisasi' => $kpi['persen_realisasi'],
      'persen_realisasi_formatted' => number_format($kpi['persen_realisasi'], 2, ',', '.') . '%',
      'persen_sisa' => $kpi['persen_sisa'],
      'persen_sisa_formatted' => number_format($kpi['persen_sisa'], 2, ',', '.') . '%',
      'persen_blokir' => $kpi['persen_blokir'],
      'satker_count' => $kpi['total_satker_count'] ?? 789,
    ];
    $heroKlInit = $regionalMatrix['ALL']['kl'] ?? $heroInit;
    $heroBunInit = $regionalMatrix['ALL']['bun'] ?? $heroInit;
  @endphp

  <!-- SECTION 1: HERO EXECUTIVE APBN PANEL -->
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091326] via-[#0e1e3a] to-[#0a162b] border border-slate-800 text-white p-5 sm:p-6 shadow-lg">
    <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl"></div>

    <!-- Top Controls: Scope Switcher + Wilayah KPPN Filter -->
    <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 mb-5 border-b border-white/10">
      <div class="flex flex-wrap items-center gap-1 bg-white/[0.06] border border-white/10 rounded-xl p-1">
        <button type="button" id="btnHeroScopeAll" onclick="setHeroScope('all')"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-sm transition-all">
          Semua APBN (K/L + TKD) · {{ $heroInit['satker_count'] }} Satker
        </button>
        <button type="button" id="btnHeroScopeKl" onclick="setHeroScope('kl')"
                class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">
          Belanja K/L ({{ $heroKlInit['satker_count'] }})
        </button>
        <button type="button" id="btnHeroScopeBun" onclick="setHeroScope('bun')"
                class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">
          BA BUN / TKD ({{ $heroBunInit['satker_count'] }})
        </button>
      </div>

      <div class="flex items-center gap-2">
        <label for="heroKppnSelect" class="text-xs text-slate-400 font-medium hidden sm:inline">Wilayah:</label>
        <select id="heroKppnSelect" onchange="setHeroRegion(this.value)"
                class="bg-slate-900/90 border border-white/15 text-white text-xs font-semibold rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
          <option value="ALL">Semua 7 KPPN Se-Aceh (Konsolidasi)</option>
          @foreach(($regionalMatrix['kppns'] ?? []) as $kKey => $kItem)
            <option value="{{ $kKey }}">{{ $kItem['nama'] }} ({{ $kItem['all']['satker_count'] }} Satker)</option>
          @endforeach
        </select>
      </div>
    </div>

    <!-- Main KPI Row -->
    <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-5 items-center mb-5">
      <!-- Total Pagu -->
      <div class="lg:col-span-6">
        <div class="flex items-center gap-2 text-slate-300 text-xs font-semibold mb-1.5">
          <span id="heroScopeTitle" class="tracking-wide uppercase text-[11px] font-bold text-blue-200/90">
            KONSOLIDASI APBN ACEH (K/L + BA BUN · 7 KPPN) · Total Pagu DIPA
          </span>
          <span class="inline-flex items-center justify-center w-4 h-4 rounded-full border border-white/25 text-[10px] font-serif cursor-help text-slate-300" title="Total Pagu DIPA gabungan Satker K/L dan Satker Penyalur TKD (BA BUN) seluruh 7 KPPN se-Aceh">i</span>
        </div>
        <div id="heroTotalPagu" class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-white font-mono tracking-tight tabular-nums leading-tight">
          {{ $heroInit['pagu_formatted'] }}
        </div>
        <div id="heroSubSummary" class="text-xs text-slate-400 font-mono mt-1.5">
          Belanja K/L: {{ $heroKlInit['pagu_formatted'] }} + BA BUN/TKD: {{ $heroBunInit['pagu_formatted'] }}
        </div>
      </div>

      <!-- Realisasi & Sisa Cards -->
      <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="rounded-xl bg-white/[0.05] border border-blue-400/25 px-4 py-3.5 backdrop-blur-sm">
          <div class="flex items-center justify-between text-[11px] font-semibold text-blue-200 mb-1">
            <span>Realisasi Belanja</span>
            <span class="w-2 h-2 rounded-full bg-blue-400"></span>
          </div>
          <div id="heroRealVal" class="text-base sm:text-lg lg:text-xl font-extrabold text-white font-mono tracking-tight tabular-nums whitespace-nowrap">
            {{ $heroInit['realisasi_formatted'] }}
          </div>
        </div>

        <div class="rounded-xl bg-white/[0.05] border border-amber-400/25 px-4 py-3.5 backdrop-blur-sm">
          <div class="flex items-center justify-between text-[11px] font-semibold text-amber-300 mb-1">
            <span>Sisa Pagu DIPA</span>
            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
          </div>
          <div id="heroSisaVal" class="text-base sm:text-lg lg:text-xl font-extrabold text-amber-300 font-mono tracking-tight tabular-nums whitespace-nowrap">
            {{ $heroInit['sisa_formatted'] }}
          </div>
        </div>
      </div>
    </div>

    <!-- Split Absorption Progress -->
    <div class="relative mb-4">
      <div class="flex items-center justify-between text-xs font-medium mb-1.5">
        <div class="flex items-center gap-2">
          <span class="text-slate-300">Capaian Realisasi</span>
          <span id="heroRealPctText" class="text-sm font-extrabold text-blue-300 font-mono tabular-nums">{{ $heroInit['persen_realisasi_formatted'] }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="text-slate-400">Sisa Anggaran</span>
          <span id="heroSisaPctText" class="text-sm font-extrabold text-amber-300 font-mono tabular-nums">{{ $heroInit['persen_sisa_formatted'] }}</span>
        </div>
      </div>

      <div class="w-full bg-slate-950/70 border border-white/10 rounded-full h-3.5 p-0.5 flex overflow-hidden">
        <div id="heroBarReal"
             class="bg-gradient-to-r from-blue-600 to-blue-400 rounded-l-full h-full flex items-center justify-end pr-2 text-white text-[10px] font-bold transition-all duration-700"
             style="width: {{ $heroInit['persen_realisasi'] }}%;">
          <span id="heroBarRealLabel" class="sr-only">{{ $heroInit['persen_realisasi_formatted'] }}</span>
        </div>
        <div id="heroBarSisa"
             class="bg-amber-400/75 rounded-r-full h-full transition-all duration-700"
             style="width: {{ $heroInit['persen_sisa'] }}%;">
        </div>
      </div>
    </div>

    <!-- Bottom Strip: Pagu Blokir + Cutoff -->
    <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3 border-t border-white/10 text-xs text-slate-300">
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-rose-500/20 border border-rose-400/30 text-rose-300 shrink-0">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
          </svg>
        </span>
        <span class="text-slate-300">Pagu Blokir:</span>
        <span id="heroCutoffVal" class="font-bold text-rose-300 font-mono tabular-nums">{{ $heroInit['blokir_formatted'] }}</span>
        <span id="heroBlokirPct" class="text-[11px] font-mono text-rose-300/80 tabular-nums">({{ number_format($heroInit['persen_blokir'], 2, ',', '.') }}%)</span>
      </div>

      <div id="heroTimestamp" class="text-[11px] text-slate-400 font-mono">
        Data per {{ $kpi['cutoff_time'] }}
      </div>
    </div>
  </section>

  <!-- SECTION 2: RADAR KINERJA 7 KPPN SE-ACEH -->
  <section class="fintech-card p-5 space-y-4">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
      <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-blue-700 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">
            Radar Kinerja {{ count($kppnRanking['details'] ?? []) ?: 7 }} KPPN Lingkup Kanwil DJPb Aceh
          </h2>
          <p class="text-xs text-slate-500 mt-0.5">
            Klik salah satu batang KPPN untuk melihat rincian jenis belanja &amp; satker terbesar · <span id="labelKppnSub" class="font-medium text-slate-600">Realisasi / Pagu APBN (K/L + TKD)</span>
          </p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100/80 p-1 text-xs">
          <button type="button" id="btnKppnScopeAll" onclick="switchKppnScope('all')" class="px-2.5 py-1 rounded-lg font-semibold bg-blue-600 text-white shadow-sm transition-all">
            Gabungan (K/L + TKD)
          </button>
          <button type="button" id="btnKppnScopeKl" onclick="switchKppnScope('kl')" class="px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all">
            K/L Saja
          </button>
          <button type="button" id="btnKppnScopeBun" onclick="switchKppnScope('bun')" class="px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all">
            TKD / BA BUN
          </button>
        </div>

        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100/80 p-1 text-xs">
          <button type="button" id="btnKppnNominal" onclick="switchKppnView('nominal')" class="px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all">
            Nominal (T)
          </button>
          <button type="button" id="btnKppnPct" onclick="switchKppnView('percent')" class="px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all">
            Persentase (%)
          </button>
        </div>
      </div>
    </div>

    <!-- Horizontal Ranking Chart -->
    <div class="relative h-64 sm:h-72 w-full">
      <canvas id="chartRadarKppn"></canvas>
    </div>

    <!-- Highlight Capaian Regional -->
    @php
      $allKppnCards = collect($regionalMatrix['kppns'] ?? [])->map(function ($item) {
          $b = $item['all'];
          return array_merge($b, ['nama' => $item['nama']]);
      });
      $topKppn = $allKppnCards->sortByDesc('persen_realisasi')->first() ?? ['nama' => 'KPPN Kutacane', 'persen_realisasi_formatted' => '92,43%', 'realisasi' => 0, 'pagu' => 0];
      $porsiKppn = $allKppnCards->sortByDesc('pagu')->first() ?? ['nama' => 'KPPN Banda Aceh', 'pagu' => 0, 'realisasi' => 0, 'persen_realisasi_formatted' => '72,84%'];
      $avgAll = $regionalMatrix['ALL']['all'] ?? $heroInit;
    @endphp

    <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-3">
      <div class="rounded-xl bg-emerald-50/60 border border-emerald-200/80 p-3.5">
        <div class="flex items-center justify-between gap-2 mb-1">
          <span id="hlTopName" class="text-xs font-bold text-emerald-950">{{ $topKppn['nama'] }}</span>
          <span id="hlTopPct" class="text-xs font-extrabold text-emerald-700 font-mono tabular-nums px-2 py-0.5 rounded-full bg-emerald-100">{{ $topKppn['persen_realisasi_formatted'] }}</span>
        </div>
        <p id="hlTopDesc" class="text-xs text-emerald-800/90 leading-relaxed">
          Peringkat 1 serapan tertinggi (Real: Rp {{ number_format(($topKppn['realisasi'] ?? 0) / 1e12, 2, ',', '.') }} T / Pagu: Rp {{ number_format(($topKppn['pagu'] ?? 0) / 1e12, 2, ',', '.') }} T).
        </p>
      </div>

      <div class="rounded-xl bg-blue-50/60 border border-blue-200/80 p-3.5">
        <div class="flex items-center justify-between gap-2 mb-1">
          <span id="hlAvgTitle" class="text-xs font-bold text-blue-950">Rata-rata Regional Aceh (K/L + TKD)</span>
          <span id="hlAvgPct" class="text-xs font-extrabold text-blue-700 font-mono tabular-nums px-2 py-0.5 rounded-full bg-blue-100">{{ $avgAll['persen_realisasi_formatted'] }}</span>
        </div>
        <p id="hlAvgDesc" class="text-xs text-blue-800/90 leading-relaxed">
          Total Realisasi Se-Aceh: {{ $avgAll['realisasi_formatted'] }} dari {{ $avgAll['pagu_formatted'] }}.
        </p>
      </div>

      <div class="rounded-xl bg-slate-50 border border-slate-200/90 p-3.5">
        <div class="flex items-center justify-between gap-2 mb-1">
          <span id="hlMaxName" class="text-xs font-bold text-slate-900">{{ $porsiKppn['nama'] }}</span>
          <span id="hlMaxPct" class="text-xs font-extrabold text-slate-800 font-mono tabular-nums px-2 py-0.5 rounded-full bg-slate-200/80">{{ $porsiKppn['persen_realisasi_formatted'] }}</span>
        </div>
        <p id="hlMaxDesc" class="text-xs text-slate-600 leading-relaxed">
          Pagu DIPA terbesar: Rp {{ number_format(($porsiKppn['pagu'] ?? 0) / 1e12, 2, ',', '.') }} T (Real: Rp {{ number_format(($porsiKppn['realisasi'] ?? 0) / 1e12, 2, ',', '.') }} T).
        </p>
      </div>
    </div>
  </section>

  <!-- SECTION 3: PAGU & REALISASI 10 K/L TERBESAR -->
  <section class="fintech-card p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13h2v8H3v-8zm6-5h2v13H9V8zm6-5h2v18h-2V3zm6 9h2v9h-2v-9z"/>
          </svg>
        </div>
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Pagu &amp; Realisasi 10 K/L Terbesar</h2>
          <p id="labelTopKlSub" class="text-xs text-slate-500 mt-0.5">Diurutkan berdasarkan alokasi pagu DIPA terbesar</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100/80 p-1 text-xs">
          <button type="button" id="btnTopKlNominal" onclick="switchTopKlView('nominal')" class="px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all">
            Nominal (Triliun)
          </button>
          <button type="button" id="btnTopKlPercent" onclick="switchTopKlView('percent')" class="px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all">
            Persentase (%)
          </button>
        </div>

        <div class="flex items-center gap-3 text-xs font-semibold text-slate-600">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#1d4ed8]"></span> Pagu DIPA
          </span>
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#f59e0b]"></span> Realisasi
          </span>
        </div>
      </div>
    </div>

    <div class="relative h-80 sm:h-96 lg:h-[420px] w-full">
      <canvas id="chartTopKL"></canvas>
    </div>

    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between text-[11px] text-slate-500 font-mono gap-1">
      <span>Menampilkan logo &amp; capaian 10 Kementerian/Lembaga terbesar di Provinsi Aceh</span>
      <span id="labelTopKlScale">Skala dalam Triliun Rupiah</span>
    </div>
  </section>

  <!-- SECTION 4: SATKER BA BUN / TKD ACEH (UNIFIED CHART + KPI STRIP) -->
  <section class="fintech-card p-5 space-y-5">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
      <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-700 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
          </svg>
        </div>
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Pagu &amp; Realisasi Satker BA BUN (TKD Aceh)</h2>
          <p id="labelSatkerBUNFoot" class="text-xs text-slate-500 mt-0.5">{{ $bunData['ALL']['footer'] ?? 'Satker Penyalur Transfer Ke Daerah (TKD) · Kanwil DJPb Provinsi Aceh' }}</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-3 text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200/80 text-slate-600">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#1e3a8a]"></span> Pagu
          </span>
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#f59e0b]"></span> Realisasi
          </span>
        </div>

        <div class="relative flex items-center w-full sm:w-auto">
          <select id="filterSatkerBUN"
                  onchange="filterChartSatkerBUN(this.value)"
                  class="w-full sm:w-auto appearance-none pl-3 pr-8 py-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-colors">
            @foreach($bunData as $bKey => $bItem)
              <option value="{{ $bKey }}">{{ $bItem['label'] ?? $bKey }}</option>
            @endforeach
          </select>
          <span class="absolute right-2.5 text-slate-400 pointer-events-none text-[10px]">▼</span>
        </div>
      </div>
    </div>

    <!-- Filter Quick Pills -->
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0 no-scrollbar sm:flex-wrap text-xs">
      <span class="text-[11px] font-semibold text-slate-400 mr-1 shrink-0">Wilayah KPPN:</span>
      @foreach($bunData as $bKey => $bItem)
        <button type="button"
                onclick="filterChartSatkerBUN('{{ $bKey }}')"
                data-code="{{ $bKey }}"
                class="shrink-0 bun-filter-pill px-3 py-1.5 rounded-lg font-semibold text-xs transition-all {{ $bKey === 'ALL' ? 'bg-slate-900 text-white shadow-sm border border-slate-900' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
          {{ $bItem['label'] ?? $bKey }}
        </button>
      @endforeach
    </div>

    <!-- 3 KPI Cards BA BUN (Unified Inset Tiles) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <div class="rounded-xl bg-slate-50/70 border border-slate-200/80 p-4 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-1.5">
          <span class="text-xs font-semibold text-slate-600">Total Pagu DIPA (BA BUN)</span>
          <span class="w-2 h-2 rounded-full bg-blue-700"></span>
        </div>
        <div id="bunCardPagu" class="text-lg sm:text-xl font-extrabold text-slate-900 font-mono tracking-tight tabular-nums">
          {{ $bunData['ALL']['cardPagu'] ?? 'Rp 0' }}
        </div>
        <div id="bunCardSubPagu" class="text-[11px] text-slate-500 mt-1.5">{{ $bunData['ALL']['subPagu'] ?? 'Alokasi Satker Penyalur BUN' }}</div>
      </div>

      <div class="rounded-xl bg-emerald-50/50 border border-emerald-200/80 p-4 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-1.5">
          <span class="text-xs font-semibold text-emerald-900">Total Realisasi Salur</span>
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <div id="bunCardRealisasi" class="text-lg sm:text-xl font-extrabold text-emerald-700 font-mono tracking-tight tabular-nums">
          {{ $bunData['ALL']['cardRealisasi'] ?? 'Rp 0' }}
        </div>
        <div id="bunCardSubRealisasi" class="text-[11px] text-emerald-700 font-semibold mt-1.5">{{ $bunData['ALL']['subRealisasi'] ?? 'Realisasi Penyaluran BUN' }}</div>
      </div>

      <div class="rounded-xl bg-rose-50/50 border border-rose-200/80 p-4 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-1.5">
          <span class="text-xs font-semibold text-rose-900">Total Pagu Blokir</span>
          <span class="w-2 h-2 rounded-full bg-rose-500"></span>
        </div>
        <div id="bunCardBlokir" class="text-lg sm:text-xl font-extrabold text-rose-600 font-mono tracking-tight tabular-nums">
          {{ $bunData['ALL']['cardBlokir'] ?? 'Rp 0' }}
        </div>
        <div id="bunCardSubBlokir" class="text-[11px] text-slate-600 font-medium mt-1.5">{{ $bunData['ALL']['subBlokir'] ?? 'Nihil / Tidak Ada Blokir' }}</div>
      </div>
    </div>

    <!-- Chart Container -->
    <div class="relative h-72 sm:h-80 lg:h-96 w-full pt-1">
      <canvas id="chartSatkerBUN"></canvas>
    </div>

    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 font-mono gap-1">
      <span>Penyaluran Dana Transfer Ke Daerah per Satker Penyalur</span>
      <span>Skala dalam Miliar Rupiah</span>
    </div>
  </section>

  <!-- SECTION 5: PAGU & REALISASI PER JENIS BELANJA -->
  <section class="fintech-card p-5 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-blue-700 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
          </svg>
        </div>
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Pagu &amp; Realisasi per Jenis Belanja</h2>
          <p class="text-xs text-slate-500 mt-0.5">Monitoring per kode akun belanja APBN (Pegawai 51, Barang 52, Modal 53, Bansos 57)</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100/80 p-1 text-xs">
          <button type="button" id="btnJbNominal" onclick="switchJbView('nominal')" class="px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all">
            Nominal (Triliun)
          </button>
          <button type="button" id="btnJbPercent" onclick="switchJbView('percent')" class="px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all">
            Persentase (%)
          </button>
        </div>

        <div id="jbLegendNominal" class="flex items-center gap-3 text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200/80 text-slate-600">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#1d4ed8]"></span> Pagu
          </span>
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-[#f59e0b]"></span> Realisasi
          </span>
        </div>

        <a href="{{ route('satker.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-blue-700 text-white text-xs font-semibold transition-colors">
          <span>Rincian Satker</span>
          <span>&rarr;</span>
        </a>
      </div>
    </div>

    <div class="relative h-72 sm:h-80 w-full">
      <canvas id="chartJenisBelanjaBar"></canvas>
    </div>

    <!-- Strip Ringkasan 4 Jenis Belanja -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      @foreach(($jenisBelanjaChart['details'] ?? []) as $jbIdx => $jbDet)
        @php
          $pctVal = $jbDet['persen_num'] ?? (float) str_replace(',', '.', str_replace('%', '', $jbDet['persen'] ?? '0'));
          $badgeTone = $pctVal >= 80
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : ($pctVal >= 60 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200');
          $barTone = $pctVal >= 80 ? 'bg-emerald-500' : ($pctVal >= 60 ? 'bg-amber-500' : 'bg-rose-500');
        @endphp
        <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-3.5 flex flex-col justify-between gap-2.5">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-900 truncate">{{ $jbDet['akun'] ?? '' }} {{ $jbDet['nama'] ?? '' }}</span>
            <span class="shrink-0 text-[11px] font-bold font-mono tabular-nums px-2 py-0.5 rounded-full border {{ $badgeTone }}">{{ $jbDet['persen'] ?? '0%' }}</span>
          </div>
          <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden">
            <div class="h-full rounded-full {{ $barTone }}" style="width: {{ min(100, max(2, $pctVal)) }}%"></div>
          </div>
          <div class="flex items-center justify-between text-[11px] text-slate-500 font-medium font-mono tabular-nums">
            <span>Pagu: <strong class="text-slate-700">{{ $jenisBelanjaChart['pagu_badges'][$jbIdx] ?? '-' }}</strong></span>
            <span>Real: <strong class="text-slate-900">{{ $jenisBelanjaChart['realisasi_badges'][$jbIdx] ?? '-' }}</strong></span>
          </div>
        </div>
      @endforeach
    </div>

    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 font-mono gap-1">
      <span>Sumber Data: Inquiry SINTESA Kanwil DJPb Provinsi Aceh</span>
      <span id="labelJbScale">Skala dalam Triliun Rupiah</span>
    </div>
  </section>

  <!-- MODAL DETAIL KPPN (SAAT BATANG RADAR KPPN DIKLIK) -->
  <div id="modalDetailKppn" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4" onclick="if(event.target === this) closeKppnDetailModal()">
    <div class="bg-white w-full max-w-4xl max-h-[90vh] rounded-2xl border border-slate-200 shadow-2xl flex flex-col overflow-hidden">
      <div class="bg-gradient-to-r from-[#091326] to-[#1e3a8a] text-white px-5 py-4 flex items-start justify-between gap-3 shrink-0">
        <div>
          <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-wider text-blue-200">
            <span id="mkppnKodeBadge" class="px-2 py-0.5 rounded bg-blue-500/30 border border-blue-400/40 font-bold text-white">KPPN 001</span>
            <span>Rincian Kinerja Pelaksanaan APBN &amp; TKD</span>
          </div>
          <h3 id="mkppnTitle" class="text-base sm:text-xl font-extrabold mt-1 tracking-tight">KPPN ...</h3>
          <p id="mkppnSubtitle" class="text-xs text-blue-100/90 font-mono mt-0.5">-</p>
        </div>
        <button type="button" onclick="closeKppnDetailModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold transition-colors shrink-0" aria-label="Tutup">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <div class="p-4 sm:p-5 overflow-y-auto space-y-5">
        <!-- 3 Kartu Ringkasan KPPN -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="p-3.5 rounded-xl bg-slate-900 text-white border border-slate-800">
            <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-blue-300">
              <span>Gabungan (K/L + TKD)</span>
              <span id="mkppnAllSatker" class="font-mono text-slate-300">-</span>
            </div>
            <div id="mkppnAllReal" class="text-sm sm:text-base font-extrabold font-mono tabular-nums mt-1">-</div>
            <div id="mkppnAllPagu" class="text-[11px] font-mono text-slate-300 mt-0.5 tabular-nums">Pagu: -</div>
            <div class="flex items-center justify-between text-[11px] font-mono mt-2 pt-2 border-t border-slate-700">
              <span class="text-slate-400">Serapan</span>
              <span id="mkppnAllPct" class="font-extrabold text-emerald-400 tabular-nums">-</span>
            </div>
          </div>

          <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200/80">
            <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-blue-800">
              <span>Belanja Satker K/L</span>
              <span id="mkppnKlSatker" class="font-mono text-blue-600">-</span>
            </div>
            <div id="mkppnKlReal" class="text-sm sm:text-base font-extrabold font-mono text-slate-900 tabular-nums mt-1">-</div>
            <div id="mkppnKlPagu" class="text-[11px] font-mono text-slate-600 mt-0.5 tabular-nums">Pagu: -</div>
            <div class="flex items-center justify-between text-[11px] font-mono mt-2 pt-2 border-t border-blue-200/70">
              <span class="text-slate-500">Serapan</span>
              <span id="mkppnKlPct" class="font-extrabold text-blue-700 tabular-nums">-</span>
            </div>
          </div>

          <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/80">
            <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-amber-800">
              <span>TKD / BA BUN</span>
              <span id="mkppnBunSatker" class="font-mono text-amber-700">-</span>
            </div>
            <div id="mkppnBunReal" class="text-sm sm:text-base font-extrabold font-mono text-slate-900 tabular-nums mt-1">-</div>
            <div id="mkppnBunPagu" class="text-[11px] font-mono text-slate-600 mt-0.5 tabular-nums">Pagu: -</div>
            <div class="flex items-center justify-between text-[11px] font-mono mt-2 pt-2 border-t border-amber-200/70">
              <span class="text-slate-500">Serapan</span>
              <span id="mkppnBunPct" class="font-extrabold text-amber-700 tabular-nums">-</span>
            </div>
          </div>
        </div>

        <!-- Jenis Belanja per KPPN -->
        <div>
          <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Rincian Pagu &amp; Realisasi per Jenis Belanja</h4>
          <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs border-collapse">
              <thead class="bg-slate-50 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200">
                <tr>
                  <th class="py-2.5 px-3.5">Jenis Belanja</th>
                  <th class="py-2.5 px-3.5 text-right">Pagu</th>
                  <th class="py-2.5 px-3.5 text-right">Realisasi</th>
                  <th class="py-2.5 px-3.5 text-right w-20">%</th>
                </tr>
              </thead>
              <tbody id="mkppnJbBody" class="divide-y divide-slate-100 text-slate-700"></tbody>
            </table>
          </div>
        </div>

        <!-- Top 8 Satker di Wilayah KPPN -->
        <div>
          <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Satker / Penyalur Pagu Terbesar di Wilayah Ini</h4>
          <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs border-collapse">
              <thead class="bg-slate-50 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200">
                <tr>
                  <th class="py-2.5 px-3.5">Satker</th>
                  <th class="py-2.5 px-3.5">Tipe</th>
                  <th class="py-2.5 px-3.5 text-right">Pagu</th>
                  <th class="py-2.5 px-3.5 text-right">Realisasi</th>
                  <th class="py-2.5 px-3.5 text-right w-20">%</th>
                </tr>
              </thead>
              <tbody id="mkppnSatkerBody" class="divide-y divide-slate-100 text-slate-700"></tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 shrink-0">
        <span class="text-[11px] font-mono text-slate-500">Data SINTESA Kanwil DJPb Provinsi Aceh</span>
        <div class="flex items-center gap-2">
          <button type="button" id="mkppnApplyBtn" onclick="applySelectedKppnFilter()" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors shadow-sm">
            Filter Dashboard ke KPPN Ini
          </button>
          <button type="button" onclick="closeKppnDetailModal()" class="px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  const C = window.SIPANTAS_COLORS || {
    pagu: '#1d4ed8',
    realisasi: '#f59e0b',
    emerald: '#10b981',
    navy: '#091326',
    grid: 'rgba(148, 163, 184, 0.18)'
  };

  // 0. DATA KONSOLIDASI 7 KPPN & HERO EXECUTIVE SWITCHER
  const regionalMatrix = @json($regionalMatrix);
  let activeHeroScope = 'all';
  let activeHeroRegion = 'ALL';

  function updateHeroBar() {
    const regionObj = activeHeroRegion === 'ALL'
      ? regionalMatrix.ALL
      : ((regionalMatrix.kppns || {})[activeHeroRegion] || regionalMatrix.ALL);
    const data = regionObj[activeHeroScope] || regionObj.all;
    const klInfo = regionObj.kl || data;
    const bunInfo = regionObj.bun || data;

    const scopeLabels = {
      all: `KONSOLIDASI APBN (${regionObj.nama.toUpperCase()} · K/L + BA BUN · ${data.satker_count} SATKER) · Total Pagu DIPA`,
      kl: `BELANJA SATKER K/L (${regionObj.nama.toUpperCase()} · ${data.satker_count} SATKER) · Total Pagu DIPA`,
      bun: `TRANSFER KE DAERAH / BA BUN (${regionObj.nama.toUpperCase()} · ${data.satker_count} SATKER) · Total Pagu DIPA`
    };

    document.getElementById('heroScopeTitle').textContent = scopeLabels[activeHeroScope];
    document.getElementById('heroTotalPagu').textContent = data.pagu_formatted;
    document.getElementById('heroRealVal').textContent = data.realisasi_formatted;
    document.getElementById('heroSisaVal').textContent = data.sisa_formatted;
    document.getElementById('heroRealPctText').textContent = data.persen_realisasi_formatted;
    document.getElementById('heroSisaPctText').textContent = data.persen_sisa_formatted;
    document.getElementById('heroBarReal').style.width = Math.min(data.persen_realisasi, 100) + '%';
    document.getElementById('heroBarRealLabel').textContent = data.persen_realisasi_formatted;
    document.getElementById('heroBarSisa').style.width = Math.max(data.persen_sisa, 0) + '%';
    document.getElementById('heroCutoffVal').textContent = data.blokir_formatted;
    document.getElementById('heroBlokirPct').textContent = `(${Number(data.persen_blokir || 0).toFixed(2).replace('.', ',')}%)`;

    const subEl = document.getElementById('heroSubSummary');
    if (subEl) {
      subEl.textContent = activeHeroScope === 'all'
        ? `Belanja K/L (${klInfo.satker_count} Satker): ${klInfo.pagu_formatted} + BA BUN/TKD (${bunInfo.satker_count} Satker): ${bunInfo.pagu_formatted}`
        : `${regionObj.nama} · Realisasi ${data.persen_realisasi_formatted}`;
    }

    const activeCls = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-sm transition-all';
    const idleCls = 'px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all';
    document.getElementById('btnHeroScopeAll').className = activeHeroScope === 'all' ? activeCls : idleCls;
    document.getElementById('btnHeroScopeKl').className = activeHeroScope === 'kl' ? activeCls : idleCls;
    document.getElementById('btnHeroScopeBun').className = activeHeroScope === 'bun' ? activeCls : idleCls;
  }

  function setHeroScope(scope) {
    activeHeroScope = scope;
    updateHeroBar();
  }

  function setHeroRegion(regionKey) {
    activeHeroRegion = regionKey;
    updateHeroBar();
    const bunKey = regionKey === 'ALL' ? 'ALL' : regionKey.replace(/^kppn_/, '');
    if (typeof bunMasterData !== 'undefined' && bunMasterData[bunKey]) {
      filterChartSatkerBUN(bunKey);
    }
  }

  // 1. CHART RADAR KINERJA 7 KPPN SE-PROVINSI ACEH
  let chartRadarKppnInstance = null;
  let currentKppnMode = 'nominal';
  let currentKppnScope = 'all';
  let activeRadarDetails = [];

  function formatShortNom(valRp) {
    if (valRp >= 1e12) return 'Rp ' + (valRp / 1e12).toFixed(2).replace('.', ',') + ' T';
    if (valRp >= 1e9) return 'Rp ' + (valRp / 1e9).toFixed(1).replace('.', ',') + ' M';
    return 'Rp ' + Math.round(valRp / 1e6).toLocaleString('id-ID') + ' Jt';
  }

  function buildKppnSeries(scope) {
    const list = Object.entries(regionalMatrix.kppns || {}).map(([key, k]) => {
      const b = k[scope] || k.all;
      return {
        key: key,
        nama: k.nama,
        pagu: b.pagu,
        pagu_formatted: b.pagu_formatted,
        realisasi: b.realisasi,
        realisasi_formatted: b.realisasi_formatted,
        persen: b.persen_realisasi,
        persentase_formatted: b.persen_realisasi_formatted,
      };
    });
    list.sort((a, b) => b.persen - a.persen);
    return list;
  }

  function updateHighlightCards(scope) {
    const details = buildKppnSeries(scope);
    if (!details.length) return;
    const topItem = details[0];
    const maxPaguItem = [...details].sort((a, b) => b.pagu - a.pagu)[0];
    const avgBucket = (regionalMatrix.ALL && regionalMatrix.ALL[scope]) ? regionalMatrix.ALL[scope] : regionalMatrix.ALL.all;
    const scopeTitleMap = { all: 'K/L + TKD', kl: 'Satker K/L', bun: 'BA BUN / TKD' };

    document.getElementById('hlTopName').textContent = topItem.nama;
    document.getElementById('hlTopPct').textContent = topItem.persentase_formatted;
    document.getElementById('hlTopDesc').textContent = `Peringkat 1 serapan tertinggi (Real: ${formatShortNom(topItem.realisasi)} / Pagu: ${formatShortNom(topItem.pagu)}).`;

    document.getElementById('hlAvgTitle').textContent = `Rata-rata Regional Aceh (${scopeTitleMap[scope]})`;
    document.getElementById('hlAvgPct').textContent = avgBucket.persen_realisasi_formatted;
    document.getElementById('hlAvgDesc').textContent = `Total Realisasi ${scopeTitleMap[scope]}: ${avgBucket.realisasi_formatted} dari ${avgBucket.pagu_formatted}.`;

    document.getElementById('hlMaxName').textContent = maxPaguItem.nama;
    document.getElementById('hlMaxPct').textContent = maxPaguItem.persentase_formatted;
    document.getElementById('hlMaxDesc').textContent = `Pagu DIPA terbesar: ${formatShortNom(maxPaguItem.pagu)} (Real: ${formatShortNom(maxPaguItem.realisasi)}).`;
  }

  function initChartRadarKppn() {
    const ctx = document.getElementById('chartRadarKppn');
    if (!ctx) return;

    activeRadarDetails = buildKppnSeries(currentKppnScope);

    chartRadarKppnInstance = new Chart(ctx.getContext('2d'), {
      type: 'bar',
      data: {
        labels: activeRadarDetails.map(d => d.nama),
        datasets: [{
          label: '% Realisasi',
          data: activeRadarDetails.map(d => d.persen),
          backgroundColor: activeRadarDetails.map(d => d.persen >= 85 ? C.emerald : (d.persen >= 75 ? C.pagu : C.realisasi)),
          borderRadius: 6,
          barPercentage: 0.62,
          categoryPercentage: 0.78
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        onClick: (evt, _elements, chart) => {
          const hits = chart.getElementsAtEventForMode(evt, 'y', { intersect: false }, true);
          if (hits.length > 0) {
            const d = activeRadarDetails[hits[0].index];
            if (d && d.key) {
              openKppnDetailModal(d.key);
            }
          }
        },
        onHover: (evt, _elements, chart) => {
          const hits = chart.getElementsAtEventForMode(evt, 'y', { intersect: false }, true);
          if (evt?.native?.target) {
            evt.native.target.style.cursor = hits.length ? 'pointer' : 'default';
          }
        },
        layout: {
          padding: {
            right: window.innerWidth >= 640 ? 210 : 125
          }
        },
        plugins: {
          legend: { display: false },
          datalabels: {
            display: true,
            anchor: 'end',
            align: 'right',
            offset: 6,
            color: '#0f172a',
            font: { weight: '700', size: window.innerWidth >= 640 ? 11.5 : 10 },
            formatter: (v, context) => {
              const d = activeRadarDetails[context.dataIndex];
              if (currentKppnMode === 'nominal') {
                if (!d) return v.toFixed(2) + ' T';
                const valRp = context.datasetIndex === 0 ? d.pagu : d.realisasi;
                return context.datasetIndex === 1
                  ? `${formatShortNom(valRp)} (${d.persentase_formatted})`
                  : formatShortNom(valRp);
              }
              if (!d) return v.toFixed(2).replace('.', ',') + '%';
              const realShort = formatShortNom(d.realisasi);
              const paguShort = formatShortNom(d.pagu);
              return window.innerWidth >= 640
                ? `${v.toFixed(2).replace('.', ',')}%  ·  ${realShort} / ${paguShort}`
                : `${v.toFixed(1).replace('.', ',')}% (${realShort})`;
            }
          },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                const d = activeRadarDetails[ctx.dataIndex];
                if (!d) return ` Serapan: ${ctx.parsed.x.toFixed(2)}%`;
                return [
                  ` Serapan: ${d.persentase_formatted}`,
                  ` Realisasi: ${d.realisasi_formatted}`,
                  ` Pagu DIPA: ${d.pagu_formatted}`
                ];
              }
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            max: 100,
            ticks: {
              stepSize: 20,
              callback: (v) => v + '%',
              font: { size: 11.5, weight: '600' }
            },
            grid: { color: C.grid }
          },
          y: {
            grid: { display: false },
            ticks: { font: { size: 12, weight: '700' }, color: '#0f172a' }
          }
        }
      }
    });

    if (currentKppnMode === 'nominal') {
      switchKppnView('nominal');
    }
  }

  function switchKppnScope(scope) {
    currentKppnScope = scope;
    const activeCls = 'px-2.5 py-1 rounded-lg font-semibold bg-blue-600 text-white shadow-sm transition-all';
    const idleCls = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
    document.getElementById('btnKppnScopeAll').className = scope === 'all' ? activeCls : idleCls;
    document.getElementById('btnKppnScopeKl').className = scope === 'kl' ? activeCls : idleCls;
    document.getElementById('btnKppnScopeBun').className = scope === 'bun' ? activeCls : idleCls;

    const subText = {
      all: 'Realisasi / Pagu APBN (K/L + TKD)',
      kl: 'Realisasi / Pagu DIPA K/L',
      bun: 'Realisasi / Pagu TKD (BA BUN)'
    };
    const subEl = document.getElementById('labelKppnSub');
    if (subEl) subEl.textContent = subText[scope];

    updateHighlightCards(scope);
    switchKppnView(currentKppnMode);
  }

  function switchKppnView(mode) {
    if (!chartRadarKppnInstance) return;
    currentKppnMode = mode;

    const btnPct = document.getElementById('btnKppnPct');
    const btnNom = document.getElementById('btnKppnNominal');
    activeRadarDetails = buildKppnSeries(currentKppnScope);
    chartRadarKppnInstance.data.labels = activeRadarDetails.map(d => d.nama);

    if (mode === 'nominal') {
      const paguT = activeRadarDetails.map(d => +(d.pagu / 1e12).toFixed(3));
      const realT = activeRadarDetails.map(d => +(d.realisasi / 1e12).toFixed(3));
      const maxT = Math.ceil(Math.max(...paguT, 1) * 1.1);

      chartRadarKppnInstance.data.datasets = [
        {
          label: 'Pagu DIPA',
          data: paguT,
          backgroundColor: C.pagu,
          borderRadius: 5,
          barPercentage: 0.72,
          categoryPercentage: 0.75
        },
        {
          label: 'Realisasi',
          data: realT,
          backgroundColor: C.realisasi,
          borderRadius: 5,
          barPercentage: 0.72,
          categoryPercentage: 0.75
        }
      ];
      chartRadarKppnInstance.options.plugins.legend.display = true;
      chartRadarKppnInstance.options.layout.padding.right = window.innerWidth >= 640 ? 150 : 90;
      chartRadarKppnInstance.options.scales.x.max = maxT;
      chartRadarKppnInstance.options.scales.x.ticks.stepSize = Math.max(Math.ceil(maxT / 5), 1);
      chartRadarKppnInstance.options.scales.x.ticks.callback = (v) => v + ' T';

      if (btnNom) btnNom.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnPct) btnPct.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
    } else {
      const persenArr = activeRadarDetails.map(d => d.persen);
      chartRadarKppnInstance.data.datasets = [{
        label: '% Realisasi',
        data: persenArr,
        backgroundColor: persenArr.map(p => p >= 85 ? C.emerald : (p >= 75 ? C.pagu : C.realisasi)),
        borderRadius: 6,
        barPercentage: 0.62,
        categoryPercentage: 0.78
      }];
      chartRadarKppnInstance.options.plugins.legend.display = false;
      chartRadarKppnInstance.options.layout.padding.right = window.innerWidth >= 640 ? 210 : 125;
      chartRadarKppnInstance.options.scales.x.max = 100;
      chartRadarKppnInstance.options.scales.x.ticks.stepSize = 20;
      chartRadarKppnInstance.options.scales.x.ticks.callback = (v) => v + '%';

      if (btnPct) btnPct.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnNom) btnNom.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
    }

    chartRadarKppnInstance.update();
  }

  // 1B. MODAL DETAIL KPPN
  let activeModalKppnKey = null;

  function escHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function openKppnDetailModal(kppnKey) {
    const k = (regionalMatrix.kppns || {})[kppnKey];
    if (!k) return;
    activeModalKppnKey = kppnKey;

    document.getElementById('mkppnKodeBadge').textContent = `KPPN ${k.kode}`;
    document.getElementById('mkppnTitle').textContent = k.nama;
    document.getElementById('mkppnSubtitle').textContent =
      `Total ${k.all.satker_count} Satker (${k.kl.satker_count} Satker K/L + ${k.bun.satker_count} BA BUN) · Blokir: ${k.all.blokir_formatted}`;

    document.getElementById('mkppnAllSatker').textContent = `${k.all.satker_count} Satker`;
    document.getElementById('mkppnAllReal').textContent = k.all.realisasi_formatted;
    document.getElementById('mkppnAllPagu').textContent = `Pagu: ${k.all.pagu_formatted}`;
    document.getElementById('mkppnAllPct').textContent = k.all.persen_realisasi_formatted;

    document.getElementById('mkppnKlSatker').textContent = `${k.kl.satker_count} Satker`;
    document.getElementById('mkppnKlReal').textContent = k.kl.realisasi_formatted;
    document.getElementById('mkppnKlPagu').textContent = `Pagu: ${k.kl.pagu_formatted}`;
    document.getElementById('mkppnKlPct').textContent = k.kl.persen_realisasi_formatted;

    document.getElementById('mkppnBunSatker').textContent = `${k.bun.satker_count} Satker`;
    document.getElementById('mkppnBunReal').textContent = k.bun.realisasi_formatted;
    document.getElementById('mkppnBunPagu').textContent = `Pagu: ${k.bun.pagu_formatted}`;
    document.getElementById('mkppnBunPct').textContent = k.bun.persen_realisasi_formatted;

    const jbBody = document.getElementById('mkppnJbBody');
    const jbRows = k.jenis_belanja || [];
    jbBody.innerHTML = jbRows.length
      ? jbRows.map(r => `
          <tr class="hover:bg-slate-50">
            <td class="py-2.5 px-3.5 font-semibold text-slate-800">${escHtml(r.label)}</td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums text-slate-700">${escHtml(r.pagu_formatted)}</td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums font-bold text-emerald-700">${escHtml(r.realisasi_formatted)}</td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums font-extrabold text-blue-700">${escHtml(r.persen_formatted)}</td>
          </tr>
        `).join('')
      : '<tr><td colspan="4" class="py-4 px-3.5 text-center text-slate-400">Tidak ada data jenis belanja</td></tr>';

    const sBody = document.getElementById('mkppnSatkerBody');
    const sRows = k.top_satkers || [];
    sBody.innerHTML = sRows.length
      ? sRows.map(s => `
          <tr class="hover:bg-slate-50">
            <td class="py-2.5 px-3.5">
              <div class="font-bold text-slate-900 leading-snug">${escHtml(s.nama)}</div>
              <div class="text-[11px] text-slate-500 font-mono">${escHtml(s.kode)} · ${escHtml(s.kl)}</div>
            </td>
            <td class="py-2.5 px-3.5">
              <span class="px-2 py-0.5 rounded-md text-[11px] font-bold ${s.jenis === 'K/L' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-amber-50 text-amber-800 border border-amber-100'}">${escHtml(s.jenis)}</span>
            </td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums text-slate-700 whitespace-nowrap">${escHtml(s.pagu_formatted)}</td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums font-bold text-emerald-700 whitespace-nowrap">${escHtml(s.realisasi_formatted)}</td>
            <td class="py-2.5 px-3.5 text-right font-mono tabular-nums font-extrabold text-slate-800">${escHtml(s.persen_formatted)}</td>
          </tr>
        `).join('')
      : '<tr><td colspan="5" class="py-4 px-3.5 text-center text-slate-400">Tidak ada data satker</td></tr>';

    document.getElementById('modalDetailKppn').classList.remove('hidden');
  }

  function closeKppnDetailModal() {
    document.getElementById('modalDetailKppn').classList.add('hidden');
  }

  function applySelectedKppnFilter() {
    if (!activeModalKppnKey) return;
    const sel = document.getElementById('heroKppnSelect');
    if (sel) sel.value = activeModalKppnKey;
    setHeroRegion(activeModalKppnKey);
    closeKppnDetailModal();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeKppnDetailModal();
  });

  // 2. CHART 10 K/L TERBESAR DENGAN LOGO
  let chartTopKLInstance = null;
  let currentTopKlMode = 'nominal';
  const klDataMaster = @json($topKl);
  const klLogoBaseUrl = "{{ asset('images/kl') }}";
  const klLogoCache = {};

  function preloadKlLogos(codes) {
    (codes || []).forEach((code) => {
      if (!code || klLogoCache[code]) return;
      const img = new Image();
      img._failed = false;
      img.onload = () => { if (chartTopKLInstance) chartTopKLInstance.draw(); };
      img.onerror = () => { img._failed = true; if (chartTopKLInstance) chartTopKLInstance.draw(); };
      img.src = `${klLogoBaseUrl}/${code}.png`;
      klLogoCache[code] = img;
    });
  }

  const klLogoPlugin = {
    id: 'klLogoPlugin',
    afterDraw(chart) {
      const codes = klDataMaster.codes || [];
      const labels = klDataMaster.labels || [];
      const yScale = chart.scales?.y;
      const area = chart.chartArea;
      if (!yScale || !area || !codes.length) return;

      const ctx = chart.ctx;
      const iconSize = window.innerWidth < 640 ? 18 : 22;
      const xPos = Math.max(4, area.left - iconSize - 7);

      ctx.save();
      codes.forEach((code, i) => {
        const yCenter = yScale.getPixelForValue(i);
        if (yCenter < area.top - 10 || yCenter > area.bottom + 10) return;
        const yPos = yCenter - iconSize / 2;
        const img = klLogoCache[code];

        if (img && img.complete && !img._failed && img.naturalWidth > 0) {
          ctx.drawImage(img, xPos, yPos, iconSize, iconSize);
        } else {
          const rawLabel = (labels[i] || code || 'KL').replace(/Kementerian\s+/i, '').trim();
          const initials = rawLabel.split(/\s+/).slice(0, 2).map(w => w[0] || '').join('').toUpperCase() || 'KL';
          const cx = xPos + iconSize / 2;
          const cy = yCenter;
          ctx.beginPath();
          ctx.arc(cx, cy, iconSize / 2 - 1, 0, Math.PI * 2);
          ctx.fillStyle = '#e2e8f0';
          ctx.fill();
          ctx.fillStyle = '#334155';
          ctx.font = `bold ${Math.round(iconSize * 0.42)}px "Plus Jakarta Sans", sans-serif`;
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(initials, cx, cy + 0.5);
        }
      });
      ctx.restore();
    }
  };

  function initChartTopKL() {
    const ctx = document.getElementById('chartTopKL');
    if (!ctx) return;

    preloadKlLogos(klDataMaster.codes || []);
    const isMobile = window.innerWidth < 640;

    chartTopKLInstance = new Chart(ctx.getContext('2d'), {
      type: 'bar',
      data: {
        labels: klDataMaster.labels,
        datasets: [
          {
            label: 'Pagu DIPA',
            data: klDataMaster.pagu,
            backgroundColor: C.pagu,
            borderRadius: 5,
            barPercentage: 0.65,
            categoryPercentage: 0.75
          },
          {
            label: 'Realisasi',
            data: klDataMaster.realisasi,
            backgroundColor: C.realisasi,
            borderRadius: 5,
            barPercentage: 0.65,
            categoryPercentage: 0.75
          }
        ]
      },
      plugins: [klLogoPlugin],
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          datalabels: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                if (currentTopKlMode === 'percent') {
                  return ` Capaian Realisasi: ${ctx.parsed.x.toFixed(2)}%`;
                }
                const v = ctx.parsed.x;
                return ` ${ctx.dataset.label}: Rp ${v >= 1 ? v.toFixed(2) + ' Triliun' : (v * 1000).toFixed(0) + ' Miliar'}`;
              }
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            max: Math.ceil(Math.max(...klDataMaster.pagu, 1) * 1.15),
            ticks: {
              stepSize: Math.max(Math.ceil(Math.max(...klDataMaster.pagu, 1) / 5), 1),
              callback: (v) => v + ' T',
              font: { size: 11.5, weight: '600' }
            },
            grid: { color: C.grid }
          },
          y: {
            grid: { display: false },
            ticks: {
              padding: isMobile ? 28 : 34,
              font: { size: isMobile ? 11 : 12, weight: '700' },
              color: '#0f172a'
            }
          }
        }
      }
    });
  }

  function switchTopKlView(mode) {
    if (!chartTopKLInstance) return;
    currentTopKlMode = mode;

    const btnNominal = document.getElementById('btnTopKlNominal');
    const btnPercent = document.getElementById('btnTopKlPercent');
    const labelScale = document.getElementById('labelTopKlScale');

    if (mode === 'percent') {
      const pctData = klDataMaster.labels.map((_, i) => {
        const p = klDataMaster.pagu[i];
        const r = klDataMaster.realisasi[i];
        return p > 0 ? parseFloat(((r / p) * 100).toFixed(2)) : 0;
      });

      chartTopKLInstance.data.datasets = [{
        label: 'Persentase Serapan',
        data: pctData,
        backgroundColor: C.emerald,
        borderRadius: 5,
        barPercentage: 0.6,
        categoryPercentage: 0.7
      }];

      chartTopKLInstance.options.scales.x.max = 100;
      chartTopKLInstance.options.scales.x.ticks.stepSize = 20;
      chartTopKLInstance.options.scales.x.ticks.callback = (v) => v + '%';

      if (btnPercent) btnPercent.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-emerald-700 shadow-sm transition-all';
      if (btnNominal) btnNominal.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
      if (labelScale) labelScale.textContent = 'Skala dalam Persentase Capaian (%)';
    } else {
      chartTopKLInstance.data.datasets = [
        {
          label: 'Pagu DIPA',
          data: klDataMaster.pagu,
          backgroundColor: C.pagu,
          borderRadius: 5,
          barPercentage: 0.65,
          categoryPercentage: 0.75
        },
        {
          label: 'Realisasi',
          data: klDataMaster.realisasi,
          backgroundColor: C.realisasi,
          borderRadius: 5,
          barPercentage: 0.65,
          categoryPercentage: 0.75
        }
      ];

      const maxNom = Math.ceil(Math.max(...klDataMaster.pagu, 1) * 1.15);
      chartTopKLInstance.options.scales.x.max = maxNom;
      chartTopKLInstance.options.scales.x.ticks.stepSize = Math.max(Math.ceil(maxNom / 5), 1);
      chartTopKLInstance.options.scales.x.ticks.callback = (v) => v + ' T';

      if (btnNominal) btnNominal.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnPercent) btnPercent.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
      if (labelScale) labelScale.textContent = 'Skala dalam Triliun Rupiah';
    }

    chartTopKLInstance.update();
  }

  // 3. CHART SATKER BA BUN DENGAN FILTER REGIONAL DINAMIS
  let chartSatkerBUNInstance = null;
  let currentBunFilter = 'ALL';
  const bunMasterData = @json($bunData);

  function initChartSatkerBUN() {
    const ctx = document.getElementById('chartSatkerBUN');
    if (!ctx) return;

    const initData = bunMasterData['ALL'];

    chartSatkerBUNInstance = new Chart(ctx.getContext('2d'), {
      type: 'bar',
      data: {
        labels: initData.labels,
        datasets: [
          {
            label: 'Pagu',
            data: initData.pagu,
            backgroundColor: '#1e3a8a',
            borderRadius: 5,
            barPercentage: 0.65,
            categoryPercentage: 0.65
          },
          {
            label: 'Realisasi',
            data: initData.realisasi,
            backgroundColor: C.realisasi,
            borderRadius: 5,
            barPercentage: 0.65,
            categoryPercentage: 0.65
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          datalabels: { display: false },
          tooltip: {
            callbacks: {
              title: function(items) {
                const idx = items[0].dataIndex;
                const item = bunMasterData[currentBunFilter] || bunMasterData['ALL'];
                return item.fullLabels[idx] || '';
              },
              label: function(ctx) {
                const val = ctx.parsed.y;
                return ` ${ctx.dataset.label}: Rp ${val.toLocaleString('id-ID', {minimumFractionDigits: 1, maximumFractionDigits: 1})} M`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            max: Math.max(Math.ceil((Math.max(...initData.pagu, ...initData.realisasi, 100) * 1.15) / 1000) * 1000, 1000),
            ticks: {
              stepSize: Math.max(Math.round((Math.ceil((Math.max(...initData.pagu, ...initData.realisasi, 100) * 1.15) / 1000) * 1000) / 5 / 500) * 500, 500),
              callback: (val) => val === 0 ? '0' : 'Rp ' + val.toLocaleString('id-ID') + ' M',
              font: { size: 11.5, weight: '600' },
              color: '#334155'
            },
            grid: { color: C.grid }
          },
          x: {
            grid: { display: false },
            ticks: { font: { size: 12, weight: '700' }, color: '#0f172a' }
          }
        }
      }
    });
  }

  function filterChartSatkerBUN(code) {
    currentBunFilter = code;
    const item = bunMasterData[code] || bunMasterData['ALL'];

    if (chartSatkerBUNInstance) {
      chartSatkerBUNInstance.data.labels = item.labels;
      chartSatkerBUNInstance.data.datasets[0].data = item.pagu;
      chartSatkerBUNInstance.data.datasets[1].data = item.realisasi;

      const maxVal = Math.max(...item.pagu, ...item.realisasi, 100);
      const ceiling = Math.max(Math.ceil((maxVal * 1.15) / 500) * 500, 500);
      chartSatkerBUNInstance.options.scales.y.max = ceiling;
      chartSatkerBUNInstance.options.scales.y.ticks.stepSize = Math.max(Math.round(ceiling / 5 / 100) * 100, 100);

      chartSatkerBUNInstance.update();
    }

    const elPagu = document.getElementById('bunCardPagu');
    const elSubPagu = document.getElementById('bunCardSubPagu');
    const elReal = document.getElementById('bunCardRealisasi');
    const elSubReal = document.getElementById('bunCardSubRealisasi');
    const elBlokir = document.getElementById('bunCardBlokir');
    const elSubBlokir = document.getElementById('bunCardSubBlokir');
    const elFoot = document.getElementById('labelSatkerBUNFoot');

    if (elPagu) elPagu.textContent = item.cardPagu;
    if (elSubPagu) elSubPagu.textContent = item.subPagu;
    if (elReal) elReal.textContent = item.cardRealisasi;
    if (elSubReal) elSubReal.textContent = item.subRealisasi;
    if (elBlokir) elBlokir.textContent = item.cardBlokir;
    if (elSubBlokir) elSubBlokir.textContent = item.subBlokir;
    if (elFoot) elFoot.textContent = item.footer;

    document.querySelectorAll('.bun-filter-pill').forEach(btn => {
      if (btn.getAttribute('data-code') === code) {
        btn.classList.add('bg-slate-900', 'text-white', 'shadow-sm', 'border-slate-900');
        btn.classList.remove('bg-white', 'text-slate-600', 'hover:bg-slate-100', 'border-slate-200');
      } else {
        btn.classList.remove('bg-slate-900', 'text-white', 'shadow-sm', 'border-slate-900');
        btn.classList.add('bg-white', 'text-slate-600', 'hover:bg-slate-100', 'border-slate-200');
      }
    });

    const select = document.getElementById('filterSatkerBUN');
    if (select && select.value !== code) {
      select.value = code;
    }
  }

  // 4. CHART PAGU & REALISASI PER JENIS BELANJA
  let chartJenisBelanjaBarInstance = null;
  let currentJbMode = 'nominal';
  const jbDataMaster = @json($jenisBelanjaChart);

  function getJbPctData() {
    return (jbDataMaster.details || []).map((d, i) => {
      if (typeof d.persen_num === 'number') return d.persen_num;
      const p = jbDataMaster.pagu[i] || 0;
      const r = jbDataMaster.realisasi[i] || 0;
      return p > 0 ? parseFloat(((r / p) * 100).toFixed(2)) : 0;
    });
  }

  function initChartJenisBelanjaBar() {
    const ctx = document.getElementById('chartJenisBelanjaBar');
    if (!ctx) return;

    const jbData = jbDataMaster;
    const maxY = Math.ceil(Math.max(...jbData.pagu, ...jbData.realisasi, 1) * 1.2);

    chartJenisBelanjaBarInstance = new Chart(ctx.getContext('2d'), {
      type: 'bar',
      data: {
        labels: jbData.labels,
        datasets: [
          {
            label: 'Pagu',
            data: jbData.pagu,
            backgroundColor: C.pagu,
            borderRadius: 6,
            barPercentage: 0.78,
            categoryPercentage: 0.68,
            maxBarThickness: 64,
            minBarLength: 6
          },
          {
            label: 'Realisasi',
            data: jbData.realisasi,
            backgroundColor: C.realisasi,
            borderRadius: 6,
            barPercentage: 0.78,
            categoryPercentage: 0.68,
            maxBarThickness: 64,
            minBarLength: 6
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: { top: 14 } },
        plugins: {
          legend: { display: false },
          datalabels: {
            display: true,
            anchor: 'end',
            align: 'top',
            offset: 4,
            textAlign: 'center',
            color: '#0f172a',
            font: { weight: '700', size: 11.5 },
            formatter: function(value, context) {
              const idx = context.dataIndex;
              const d = jbData.details[idx];
              if (currentJbMode === 'percent') {
                return `${value.toFixed(2).replace('.', ',')}%`;
              }
              if (context.datasetIndex === 0) {
                return jbData.pagu_badges[idx];
              }
              const pctTxt = d && d.persen ? `(${d.persen})` : '';
              return pctTxt ? [jbData.realisasi_badges[idx], pctTxt] : jbData.realisasi_badges[idx];
            }
          },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                const idx = ctx.dataIndex;
                const d = jbData.details[idx];
                if (currentJbMode === 'percent') {
                  return d
                    ? ` Serapan: ${d.persen} (${d.realisasi} / ${d.pagu})`
                    : ` Serapan: ${ctx.parsed.y}%`;
                }
                if (!d) return ` ${ctx.dataset.label}: ${ctx.parsed.y} T`;
                return ctx.datasetIndex === 0
                  ? ` Pagu: ${d.pagu}`
                  : ` Realisasi: ${d.realisasi} (${d.persen})`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            max: maxY,
            ticks: {
              stepSize: 2,
              callback: (v) => v + ' T',
              font: { size: 11.5, weight: '600' },
              color: '#334155'
            },
            grid: { color: C.grid }
          },
          x: {
            grid: { display: false },
            ticks: { font: { size: 12, weight: '700' }, color: '#0f172a' }
          }
        }
      }
    });
  }

  function switchJbView(mode) {
    if (!chartJenisBelanjaBarInstance) return;
    currentJbMode = mode;

    const btnNom = document.getElementById('btnJbNominal');
    const btnPct = document.getElementById('btnJbPercent');
    const legNom = document.getElementById('jbLegendNominal');
    const lblScale = document.getElementById('labelJbScale');

    if (mode === 'percent') {
      const pcts = getJbPctData();
      chartJenisBelanjaBarInstance.data.datasets = [{
        label: 'Persentase Serapan',
        data: pcts,
        backgroundColor: pcts.map(v => v >= 80 ? C.emerald : (v >= 60 ? C.realisasi : '#ef4444')),
        borderRadius: 6,
        barPercentage: 0.55,
        categoryPercentage: 0.65,
        maxBarThickness: 72
      }];
      chartJenisBelanjaBarInstance.options.scales.y.max = 115;
      chartJenisBelanjaBarInstance.options.scales.y.ticks.stepSize = 20;
      chartJenisBelanjaBarInstance.options.scales.y.ticks.callback = (v) => v <= 100 ? v + '%' : '';

      if (btnPct) btnPct.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-emerald-700 shadow-sm transition-all';
      if (btnNom) btnNom.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
      if (legNom) legNom.classList.add('hidden');
      if (lblScale) lblScale.textContent = 'Skala dalam Persentase Serapan (%)';
    } else {
      const maxY = Math.ceil(Math.max(...jbDataMaster.pagu, ...jbDataMaster.realisasi, 1) * 1.2);
      chartJenisBelanjaBarInstance.data.datasets = [
        {
          label: 'Pagu',
          data: jbDataMaster.pagu,
          backgroundColor: C.pagu,
          borderRadius: 6,
          barPercentage: 0.78,
          categoryPercentage: 0.68,
          maxBarThickness: 64,
          minBarLength: 6
        },
        {
          label: 'Realisasi',
          data: jbDataMaster.realisasi,
          backgroundColor: C.realisasi,
          borderRadius: 6,
          barPercentage: 0.78,
          categoryPercentage: 0.68,
          maxBarThickness: 64,
          minBarLength: 6
        }
      ];
      chartJenisBelanjaBarInstance.options.scales.y.max = maxY;
      chartJenisBelanjaBarInstance.options.scales.y.ticks.stepSize = 2;
      chartJenisBelanjaBarInstance.options.scales.y.ticks.callback = (v) => v + ' T';

      if (btnNom) btnNom.className = 'px-2.5 py-1 rounded-lg font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnPct) btnPct.className = 'px-2.5 py-1 rounded-lg font-medium text-slate-600 hover:text-slate-900 transition-all';
      if (legNom) legNom.classList.remove('hidden');
      if (lblScale) lblScale.textContent = 'Skala dalam Triliun Rupiah';
    }

    chartJenisBelanjaBarInstance.update();
  }

  document.addEventListener('DOMContentLoaded', function() {
    Chart.register(ChartDataLabels);
    initChartRadarKppn();
    initChartTopKL();
    initChartSatkerBUN();
    initChartJenisBelanjaBar();
  });
</script>
@endpush
