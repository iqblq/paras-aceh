@extends('pantau.layouts.app')

@section('title', 'Realisasi Anggaran Satker - SIPANTAS Kanwil DJPb Provinsi Aceh')

@section('content')
<div class="space-y-6">

  <!-- 1. PAGE HEADER -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <div class="flex items-center gap-2 text-[11px] font-semibold text-blue-700 uppercase tracking-wider mb-0.5">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
        <span>Monitoring Pelaksanaan Anggaran</span>
      </div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">
        Realisasi Anggaran Satker
      </h1>
      <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">
        T.A. 2026 · Kanwil DJPb Provinsi Aceh · {{ count($satkerList) }} Satuan Kerja K/L &amp; BA BUN
      </p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('satker.export') }}"
         class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        <span>Unduh CSV</span>
      </a>
    </div>
  </div>

  <!-- 2. TOP 3 EXECUTIVE KPI CARDS -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <!-- Card 1: Total Pagu -->
    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pagu DIPA</span>
        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
      </div>
      <div class="text-xl sm:text-2xl font-extrabold text-slate-900 font-mono tabular-nums tracking-tight">
        {{ $kpi['total_pagu_formatted'] }}
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Alokasi {{ $kpi['total_satker_count'] ?? count($satkerList) }} Satker</span>
        <span class="font-bold text-blue-700 font-mono">100%</span>
      </div>
    </div>

    <!-- Card 2: Total Realisasi -->
    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Realisasi SP2D</span>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
      </div>
      <div class="text-xl sm:text-2xl font-extrabold text-emerald-700 font-mono tabular-nums tracking-tight">
        {{ $kpi['total_realisasi_formatted'] }}
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Capaian Seluruh Pembayaran</span>
        <span class="font-semibold text-emerald-700">SP2D Online</span>
      </div>
    </div>

    <!-- Card 3: Persentase Capaian -->
    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between gap-4">
        <div>
          <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Persentase Serapan</div>
          <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 font-mono tabular-nums tracking-tight leading-none">
            {{ number_format($kpi['persen_realisasi'], 2, ',', '.') }}%
          </div>
        </div>
        <div class="relative w-14 h-14 shrink-0 flex items-center justify-center">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="26" fill="none" stroke="#fef3c7" stroke-width="6"></circle>
            <circle cx="32" cy="32" r="26" fill="none" stroke="#f59e0b" stroke-width="6"
                    stroke-linecap="round"
                    stroke-dasharray="163.36"
                    stroke-dashoffset="{{ round(163.36 * (1 - ($kpi['persen_realisasi'] / 100)), 2) }}"></circle>
          </svg>
          <span class="absolute text-[11px] font-mono font-bold text-amber-800 tabular-nums">{{ number_format($kpi['persen_realisasi'], 1) }}%</span>
        </div>
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Target Nasional TW IV: 90%</span>
        <span class="font-semibold text-amber-700">On Track</span>
      </div>
    </div>

  </div>

  <!-- 3. RINCIAN PER JENIS BELANJA (10 KARTU + GRAFIK KOMPARASI) -->
  <section class="fintech-card p-5 space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
      <div>
        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Rincian Pagu &amp; Realisasi per Jenis Belanja</h2>
        <p class="text-xs text-slate-500 mt-0.5">Klik kartu atau batang grafik jenis belanja untuk menyaring konteks akun</p>
      </div>

      <div class="inline-flex items-center p-1 bg-slate-100 rounded-xl border border-slate-200 self-start md:self-auto shrink-0">
        <button type="button" id="btnViewCards" onclick="switchJenisBelanjaView('cards')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-blue-700 shadow-sm transition-all">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
          </svg>
          <span>Kartu ({{ count($jenisBelanja) }})</span>
        </button>
        <button type="button" id="btnViewChart" onclick="switchJenisBelanjaView('chart')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          <span>Grafik Komparasi</span>
        </button>
      </div>
    </div>

    <!-- MODE 1: Grid Kartu Jenis Belanja -->
    <div id="jenisBelanjaCardView" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
      @foreach ($jenisBelanja as $b)
        @php
          $statusBadge = $b['persen'] >= 90
            ? ['label' => 'Optimal', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200']
            : ($b['persen'] >= 60
              ? ['label' => 'On Track', 'cls' => 'bg-blue-50 text-blue-700 border-blue-200']
              : ['label' => 'Akselerasi', 'cls' => 'bg-rose-50 text-rose-700 border-rose-200']);
        @endphp
        <div onclick="filterTableByAkun('{{ $b['kode'] }}', this)"
             class="jenis-belanja-card rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-white p-3.5 hover:shadow-sm transition-all cursor-pointer group flex flex-col justify-between"
             data-akun="{{ $b['kode'] }}">

          <div>
            <div class="flex items-start justify-between gap-1.5 mb-2.5">
              <span class="text-xs font-bold text-slate-900 leading-snug group-hover:text-blue-700 transition-colors">
                {{ $b['nama'] }}
              </span>
              <span class="shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $statusBadge['cls'] }} flex items-center gap-1">
                @if ($b['persen'] < 60)
                  <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                @endif
                {{ $statusBadge['label'] }}
              </span>
            </div>

            <div class="space-y-1 text-xs">
              <div class="flex items-baseline justify-between gap-2 font-mono tabular-nums">
                <span class="text-[11px] text-slate-500 font-sans">Pagu</span>
                <span class="font-semibold text-slate-800 text-[11px] truncate">{{ $b['pagu_formatted'] }}</span>
              </div>
              <div class="flex items-baseline justify-between gap-2 font-mono tabular-nums">
                <span class="text-[11px] text-slate-500 font-sans">Real</span>
                <span class="font-bold {{ $b['text_color'] }} text-[11px] truncate">{{ $b['realisasi_formatted'] }}</span>
              </div>
            </div>
          </div>

          <div class="mt-3 pt-2.5 border-t border-slate-200/70">
            <div class="flex items-center justify-between text-xs mb-1.5 font-mono tabular-nums">
              <span class="text-[11px] text-slate-500 font-sans">Serapan</span>
              <span class="font-extrabold {{ $b['text_color'] }}">{{ number_format($b['persen'], 2, ',', '.') }}%</span>
            </div>
            <div class="w-full bg-slate-200/70 rounded-full h-1.5 overflow-hidden">
              <div class="{{ $b['bar_color'] }} h-1.5 rounded-full transition-all duration-500" style="width: {{ min($b['persen'], 100) }}%"></div>
            </div>
          </div>

        </div>
      @endforeach
    </div>

    <!-- MODE 2: Grafik Komparasi -->
    <div id="jenisBelanjaChartView" class="hidden pt-2 space-y-4">
      @php
        $realizedJenis = collect($jenisBelanja)->where('realisasi', '>', 0);
        $topJenis = $realizedJenis->where('persen', '<=', 100)->sortByDesc('persen')->first() ?? $realizedJenis->sortByDesc('persen')->first();
        $lowJenis = $realizedJenis->sortBy('persen')->first();
      @endphp
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-3 border-b border-slate-100">
        <div class="flex flex-wrap items-center gap-2 text-xs">
          @if($topJenis)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
              Tertinggi: {{ $topJenis['nama'] }} ({{ number_format($topJenis['persen'], 2, ',', '.') }}%)
            </span>
          @endif
          @if($lowJenis)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-semibold">
              Perlu Akselerasi: {{ $lowJenis['nama'] }} ({{ number_format($lowJenis['persen'], 2, ',', '.') }}%)
            </span>
          @endif
        </div>
        <div class="flex items-center gap-3 text-xs font-semibold text-slate-600">
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-slate-300 border border-slate-400"></span> Pagu (T)</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span> Realisasi (T)</span>
        </div>
      </div>

      <div class="relative w-full h-72 sm:h-80 lg:h-96">
        <canvas id="jenisBelanjaCompareChart"></canvas>
      </div>
    </div>
  </section>

  <!-- 4. ENTERPRISE DATA TABLE: REALISASI SATKER -->
  <section class="fintech-card overflow-hidden">

    <!-- Toolbar -->
    <div class="p-4 border-b border-slate-200/80 bg-slate-50/70 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">

      <!-- Search Input -->
      <div class="w-full lg:w-96 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               id="tableSearchInput"
               value="{{ request('search', '') }}"
               onkeyup="filterSatkerTable()"
               placeholder="Cari Satker, Kode DIPA, K/L, atau Wilayah..."
               class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-12 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition-all font-medium">
        <span class="absolute right-2.5 top-2 text-[10px] font-mono text-slate-400 px-1.5 py-0.5 rounded border border-slate-200 bg-slate-50">/</span>
      </div>

      @php
        $totalSatkerCount = count($satkerList);
        $klSatkerCount = collect($satkerList)->where('kode_kl', '!=', '999')->count();
        $bunSatkerCount = collect($satkerList)->where('kode_kl', '999')->count();
      @endphp

      <div class="flex items-center gap-1.5 text-xs w-full lg:w-auto overflow-x-auto pb-1 lg:pb-0 no-scrollbar sm:flex-wrap">
        <button type="button" onclick="resetAllFilters()" id="btnFilterAll" class="shrink-0 filter-pill-btn px-3 py-1.5 bg-slate-900 text-white rounded-lg font-semibold shadow-sm transition-all border border-slate-900">
          Semua ({{ $totalSatkerCount }})
        </button>
        <button type="button" onclick="filterByCriteria('kl', this)" class="shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-slate-100 rounded-lg font-medium transition-all border border-slate-200">
          Satker K/L ({{ $klSatkerCount }})
        </button>
        <button type="button" onclick="filterByCriteria('bun', this)" class="shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-slate-100 rounded-lg font-medium transition-all border border-slate-200">
          Satker BUN ({{ $bunSatkerCount }})
        </button>
        <button type="button" onclick="filterByCriteria('blokir', this)" class="shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-rose-50 hover:text-rose-700 rounded-lg font-medium transition-all border border-slate-200">
          Ada Blokir
        </button>
        <button type="button" onclick="filterByCriteria('tinggi', this)" class="shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg font-medium transition-all border border-slate-200">
          Serapan &ge; 90%
        </button>
      </div>
    </div>

    <!-- Active Filter Info Banner -->
    <div id="filterInfoBanner" class="hidden px-4 py-2.5 bg-blue-50 border-b border-blue-100 flex items-center justify-between text-xs text-blue-900">
      <span id="filterInfoText" class="font-medium">Menampilkan data satker yang difilter...</span>
      <button type="button" onclick="resetAllFilters()" class="text-xs font-bold text-blue-700 hover:underline">Reset Filter</button>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto max-h-[680px]">
      <table class="w-full text-left text-xs border-collapse" id="satkerDataTable">
        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-sm text-slate-500 uppercase tracking-wider font-bold border-b border-slate-200 text-[11px]">
          <tr>
            <th class="py-3 px-4 w-14 text-center select-none">No</th>
            <th class="py-3 px-4 w-28 select-none">Kode</th>
            <th class="py-3 px-4 select-none">Satuan Kerja &amp; K/L</th>
            <th onclick="sortTable('pagu')" class="py-3 px-4 text-right w-44 cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Pagu DIPA</span>
              <span id="sortIndicator-pagu" class="text-[10px] ml-1 text-slate-400">↕</span>
            </th>
            <th onclick="sortTable('realisasi')" class="py-3 px-4 text-right w-44 cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Realisasi</span>
              <span id="sortIndicator-realisasi" class="text-[10px] ml-1 text-slate-400">↕</span>
            </th>
            <th onclick="sortTable('persen')" class="py-3 px-4 text-center w-36 cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Serapan</span>
              <span id="sortIndicator-persen" class="text-[10px] ml-1 text-slate-400">↕</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700 font-sans" id="satkerTableBody">
          @php $no = 1; @endphp
          @foreach ($satkerList as $s)
            @php
              $pagu = $s['total_pagu'] ?? 0;
              $realisasi = $s['total_realisasi'] ?? 0;
              $persen = $pagu > 0 ? round(($realisasi / $pagu) * 100, 2) : 0;
              $blokir = $s['pagu_blokir'] ?? 0;
              $isBun = ($s['kode_kl'] ?? '') === '999' || in_array($s['kode_satker'] ?? '', ['500133', '700254', '600061']);
            @endphp
            <tr onclick="openSatkerDetail(this)"
                class="hover:bg-blue-50/40 transition-colors satker-row cursor-pointer group"
                data-satker="{{ strtolower(($s['kode_satker'] ?? '') . ' ' . ($s['nama_satker'] ?? '') . ' ' . ($s['nama_kl'] ?? '') . ' ' . ($s['wilayah'] ?? '')) }}"
                data-kode="{{ $s['kode_satker'] ?? '-' }}"
                data-nama="{{ $s['nama_satker'] ?? '-' }}"
                data-kl="{{ $s['nama_kl'] ?? '-' }}"
                data-wilayah="{{ $s['wilayah'] ?? 'Provinsi Aceh' }}"
                data-pagu="{{ $pagu }}"
                data-realisasi="{{ $realisasi }}"
                data-persen="{{ $persen }}"
                data-blokir="{{ $blokir }}"
                data-pagu-fmt="Rp {{ number_format($pagu, 0, ',', '.') }}"
                data-real-fmt="Rp {{ number_format($realisasi, 0, ',', '.') }}"
                data-blokir-fmt="Rp {{ number_format($blokir, 0, ',', '.') }}"
                data-sisa-fmt="Rp {{ number_format(max(0, $pagu - $realisasi), 0, ',', '.') }}"
                data-is-bun="{{ $isBun ? 'true' : 'false' }}">

              <td class="px-4 text-center font-mono tabular-nums text-slate-400 font-semibold group-hover:text-blue-700">
                {{ $s['no'] ?? $no++ }}
              </td>

              <td class="px-4 font-mono tabular-nums">
                <span class="px-2 py-0.5 rounded-md font-bold text-xs bg-slate-100 group-hover:bg-blue-100 group-hover:text-blue-800 border border-slate-200/80 text-slate-800 transition-colors">
                  {{ $s['kode_satker'] ?? '-' }}
                </span>
              </td>

              <td class="px-4">
                <div class="space-y-0.5">
                  <div class="font-bold text-slate-900 group-hover:text-blue-700 text-[13px] leading-snug transition-colors">
                    {{ $s['nama_satker'] ?? '-' }}
                  </div>
                  <div class="text-[11px] text-slate-500 font-medium flex flex-wrap items-center gap-1.5">
                    <span>{{ $s['nama_kl'] ?? '-' }}</span>
                    @if(!empty($s['wilayah']))
                      <span class="text-slate-300">·</span>
                      <span class="font-semibold text-slate-600">{{ $s['wilayah'] }}</span>
                    @endif
                  </div>
                  @if($blokir > 0)
                    <div class="text-[11px] font-mono tabular-nums font-semibold text-rose-600 flex items-center gap-1.5 pt-0.5">
                      <span class="w-1.5 h-1.5 rounded-full bg-rose-500 inline-block"></span>
                      <span>Blokir: Rp {{ number_format($blokir, 0, ',', '.') }}</span>
                    </div>
                  @endif
                </div>
              </td>

              <td class="px-4 text-right font-mono tabular-nums font-semibold text-slate-900 text-xs whitespace-nowrap">
                Rp {{ number_format($pagu, 0, ',', '.') }}
              </td>

              <td class="px-4 text-right font-mono tabular-nums font-bold text-emerald-700 text-xs whitespace-nowrap">
                Rp {{ number_format($realisasi, 0, ',', '.') }}
              </td>

              <td class="px-4 text-center">
                <div class="flex flex-col items-center gap-1.5 w-full max-w-[110px] mx-auto">
                  <div class="flex items-center gap-1.5">
                    <span class="font-mono tabular-nums font-bold text-xs text-slate-900">
                      {{ number_format($persen, 2, ',', '.') }}%
                    </span>
                    @if($persen >= 90)
                      <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Baik</span>
                    @elseif($persen < 50 && $pagu > 1000)
                      <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">Rendah</span>
                    @endif
                  </div>
                  <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="{{ $persen >= 90 ? 'bg-emerald-500' : ($persen >= 60 ? 'bg-blue-600' : 'bg-amber-500') }} h-1.5 rounded-full" style="width: {{ min($persen, 100) }}%"></div>
                  </div>
                </div>
              </td>

            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500 font-mono">
      <span>Menampilkan: <strong id="visibleRowCount" class="text-slate-900 font-bold tabular-nums">{{ count($satkerList) }}</strong> Satuan Kerja</span>
      <span>Kanwil DJPb Provinsi Aceh · Indonesian Treasury</span>
    </div>

  </section>

  <!-- 5. MODAL DETAIL SATKER (ENTERPRISE INSPECTOR) -->
  <div id="satkerDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="relative w-full max-w-xl max-h-[92vh] flex flex-col bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto">

      <div class="p-5 bg-gradient-to-r from-[#091326] to-[#1e3a8a] text-white flex items-start justify-between shrink-0">
        <div>
          <div class="flex items-center gap-2 mb-1.5">
            <span id="modalSatkerKode" class="px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-500/20 text-blue-200 border border-blue-400/30">
              000000
            </span>
            <span id="modalSatkerBadge" class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
              Optimal
            </span>
          </div>
          <h2 id="modalSatkerNama" class="text-base font-extrabold text-white leading-snug">
            Nama Satuan Kerja
          </h2>
          <p id="modalSatkerKl" class="text-xs text-slate-300 mt-1 font-medium">
            Kementerian / Lembaga · Wilayah
          </p>
        </div>
        <button type="button" onclick="closeSatkerDetail()" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <div class="p-5 space-y-4 overflow-y-auto flex-1">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pagu DIPA</div>
            <div id="modalSatkerPagu" class="text-base font-extrabold text-slate-900 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
          <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80">
            <div class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Realisasi SP2D</div>
            <div id="modalSatkerReal" class="text-base font-extrabold text-emerald-700 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
          <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-200/80">
            <div class="text-[11px] font-bold text-amber-800 uppercase tracking-wider">Sisa DIPA Tersedia</div>
            <div id="modalSatkerSisa" class="text-base font-extrabold text-amber-700 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
          <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-200/80">
            <div class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Pagu Terblokir</div>
            <div id="modalSatkerBlokir" class="text-base font-extrabold text-rose-600 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
          <div class="flex items-center justify-between text-xs font-mono">
            <span class="text-slate-600 font-sans font-semibold">Tingkat Penyerapan Anggaran</span>
            <span id="modalSatkerPersen" class="font-extrabold text-slate-900 text-sm tabular-nums">0%</span>
          </div>
          <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden">
            <div id="modalSatkerBar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" style="width: 0%"></div>
          </div>
        </div>

        <div class="space-y-2">
          <div class="text-xs font-bold text-slate-800 uppercase tracking-wider">Referensi Klasifikasi Akun APBN</div>
          <div class="space-y-1.5 text-xs">
            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200/70">
              <span class="text-slate-600 font-medium">51 · Belanja Pegawai</span>
              <span class="font-semibold text-blue-700">Gaji &amp; Tunjangan Terpadu</span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200/70">
              <span class="text-slate-600 font-medium">52 · Belanja Barang</span>
              <span class="font-semibold text-amber-700">Operasional &amp; Perjalanan Dinas</span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200/70">
              <span class="text-slate-600 font-medium">53 · Belanja Modal</span>
              <span class="font-semibold text-emerald-700">Fasilitas, Gedung &amp; Peralatan</span>
            </div>
          </div>
        </div>
      </div>

      <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 shrink-0">
        <span class="text-[11px] text-slate-500 font-mono">Sinkronisasi SP2D Online · Kanwil DJPb Aceh</span>
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
          <button type="button" onclick="copySatkerInfo()" id="btnCopySatker" class="flex-1 sm:flex-none px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors">
            Salin Info Satker
          </button>
          <button type="button" onclick="closeSatkerDetail()" class="flex-1 sm:flex-none px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white transition-colors">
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
  let activeFilterType = 'all';

  function filterSatkerTable() {
    const input = document.getElementById('tableSearchInput');
    const keyword = input ? input.value.toLowerCase().trim() : '';
    const rows = document.querySelectorAll('.satker-row');
    let visible = 0;

    rows.forEach(r => {
      const text = r.getAttribute('data-satker') || '';
      const matchSearch = (keyword === '' || text.includes(keyword));
      const matchCriteria = checkRowCriteria(r, activeFilterType);

      if (matchSearch && matchCriteria) {
        r.style.display = '';
        visible++;
      } else {
        r.style.display = 'none';
      }
    });

    const countEl = document.getElementById('visibleRowCount');
    if (countEl) countEl.textContent = visible;
  }

  function checkRowCriteria(row, criteria) {
    if (criteria === 'all') return true;
    if (criteria === 'kl') return row.getAttribute('data-is-bun') === 'false';
    if (criteria === 'bun') return row.getAttribute('data-is-bun') === 'true';
    if (criteria === 'blokir') return parseFloat(row.getAttribute('data-blokir') || 0) > 0;
    if (criteria === 'tinggi') return parseFloat(row.getAttribute('data-persen') || 0) >= 90;
    return true;
  }

  function filterByCriteria(criteria, btnEl) {
    activeFilterType = criteria;

    document.querySelectorAll('.filter-pill-btn').forEach(btn => {
      btn.className = 'shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-slate-100 rounded-lg font-medium transition-all border border-slate-200';
    });
    const targetBtn = btnEl || (typeof event !== 'undefined' ? event.currentTarget : null);
    if (targetBtn) {
      targetBtn.className = 'shrink-0 filter-pill-btn px-3 py-1.5 bg-slate-900 text-white rounded-lg font-semibold shadow-sm transition-all border border-slate-900';
    }

    const banner = document.getElementById('filterInfoBanner');
    const text = document.getElementById('filterInfoText');
    if (banner && text) {
      if (criteria !== 'all') {
        banner.classList.remove('hidden');
        text.textContent = 'Filter aktif: ' + criteria.toUpperCase();
      } else {
        banner.classList.add('hidden');
      }
    }

    filterSatkerTable();
  }

  function filterTableByAkun(kodeAkun, cardEl) {
    document.querySelectorAll('.jenis-belanja-card').forEach(c => {
      c.classList.remove('ring-2', 'ring-blue-600', 'bg-blue-50/40');
    });
    const targetCard = cardEl || document.querySelector(`.jenis-belanja-card[data-akun="${kodeAkun}"]`);
    if (targetCard) {
      targetCard.classList.add('ring-2', 'ring-blue-600', 'bg-blue-50/40');
    }

    const banner = document.getElementById('filterInfoBanner');
    const text = document.getElementById('filterInfoText');
    if (banner && text) {
      banner.classList.remove('hidden');
      text.textContent = `Menampilkan informasi Satker dengan konteks Akun ${kodeAkun}`;
    }

    const table = document.getElementById('satkerDataTable');
    if (table) {
      table.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  function resetAllFilters() {
    activeFilterType = 'all';
    const input = document.getElementById('tableSearchInput');
    if (input) input.value = '';

    document.querySelectorAll('.jenis-belanja-card').forEach(c => {
      c.classList.remove('ring-2', 'ring-blue-600', 'bg-blue-50/40');
    });

    document.querySelectorAll('.filter-pill-btn').forEach(btn => {
      btn.className = 'shrink-0 filter-pill-btn px-3 py-1.5 bg-white text-slate-700 hover:bg-slate-100 rounded-lg font-medium transition-all border border-slate-200';
    });
    const btnAll = document.getElementById('btnFilterAll');
    if (btnAll) btnAll.className = 'shrink-0 filter-pill-btn px-3 py-1.5 bg-slate-900 text-white rounded-lg font-semibold shadow-sm transition-all border border-slate-900';

    const banner = document.getElementById('filterInfoBanner');
    if (banner) banner.classList.add('hidden');

    filterSatkerTable();
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === '/' && document.activeElement.tagName !== 'INPUT') {
      e.preventDefault();
      const input = document.getElementById('tableSearchInput');
      if (input) input.focus();
    }
    if (e.key === 'Escape') {
      closeSatkerDetail();
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tableSearchInput');
    if (input && input.value.trim() !== '') {
      filterSatkerTable();
    }
  });

  // Modal Satker Detail Inspector
  let currentSelectedSatker = null;

  function openSatkerDetail(row) {
    const kode = row.getAttribute('data-kode') || '';
    const nama = row.getAttribute('data-nama') || '';
    const kl = row.getAttribute('data-kl') || '';
    const wilayah = row.getAttribute('data-wilayah') || '';
    const paguFmt = row.getAttribute('data-pagu-fmt') || 'Rp 0';
    const realFmt = row.getAttribute('data-real-fmt') || 'Rp 0';
    const blokirFmt = row.getAttribute('data-blokir-fmt') || 'Rp 0';
    const sisaFmt = row.getAttribute('data-sisa-fmt') || 'Rp 0';
    const persen = parseFloat(row.getAttribute('data-persen') || 0);

    currentSelectedSatker = { kode, nama, kl, wilayah, paguFmt, realFmt, blokirFmt, sisaFmt, persen };

    document.getElementById('modalSatkerKode').textContent = kode;
    document.getElementById('modalSatkerNama').textContent = nama;
    document.getElementById('modalSatkerKl').textContent = `${kl} · ${wilayah}`;
    document.getElementById('modalSatkerPagu').textContent = paguFmt;
    document.getElementById('modalSatkerReal').textContent = realFmt;
    document.getElementById('modalSatkerSisa').textContent = sisaFmt;
    document.getElementById('modalSatkerBlokir').textContent = blokirFmt;
    document.getElementById('modalSatkerPersen').textContent = `${persen.toFixed(2)}%`;
    document.getElementById('modalSatkerBar').style.width = `${Math.min(persen, 100)}%`;

    const badge = document.getElementById('modalSatkerBadge');
    if (persen >= 90) {
      badge.textContent = 'Sangat Baik (≥90%)';
      badge.className = 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';
    } else if (persen >= 75) {
      badge.textContent = 'Optimal (75–90%)';
      badge.className = 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-500/20 text-blue-200 border border-blue-400/30';
    } else if (persen >= 50) {
      badge.textContent = 'Perhatian (50–75%)';
      badge.className = 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30';
    } else {
      badge.textContent = 'Perlu Percepatan (<50%)';
      badge.className = 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30';
    }

    const modal = document.getElementById('satkerDetailModal');
    if (modal) modal.classList.remove('hidden');
  }

  function closeSatkerDetail() {
    const modal = document.getElementById('satkerDetailModal');
    if (modal) modal.classList.add('hidden');
  }

  function copySatkerInfo() {
    if (!currentSelectedSatker) return;
    const txt = `[SIPANTAS KANWIL DJPB PROVINSI ACEH]\nSatker: ${currentSelectedSatker.kode} - ${currentSelectedSatker.nama}\nK/L: ${currentSelectedSatker.kl}\nPagu DIPA: ${currentSelectedSatker.paguFmt}\nRealisasi: ${currentSelectedSatker.realFmt} (${currentSelectedSatker.persen.toFixed(2)}%)\nSisa DIPA: ${currentSelectedSatker.sisaFmt}\nPagu Blokir: ${currentSelectedSatker.blokirFmt}`;
    navigator.clipboard.writeText(txt).then(() => {
      const btn = document.getElementById('btnCopySatker');
      if (btn) {
        btn.textContent = 'Tersalin!';
        setTimeout(() => btn.textContent = 'Salin Info Satker', 2000);
      }
    });
  }

  let currentSort = { column: '', direction: 'asc' };

  function sortTable(column) {
    const tbody = document.getElementById('satkerTableBody');
    if (!tbody) return;

    const rows = Array.from(tbody.querySelectorAll('.satker-row'));
    const direction = (currentSort.column === column && currentSort.direction === 'asc') ? 'desc' : 'asc';
    currentSort = { column, direction };

    ['pagu', 'realisasi', 'persen'].forEach(c => {
      const el = document.getElementById(`sortIndicator-${c}`);
      if (el) el.textContent = '↕';
    });
    const activeEl = document.getElementById(`sortIndicator-${column}`);
    if (activeEl) activeEl.textContent = direction === 'asc' ? '▲' : '▼';

    rows.sort((a, b) => {
      const valA = parseFloat(a.getAttribute(`data-${column}`) || 0);
      const valB = parseFloat(b.getAttribute(`data-${column}`) || 0);
      return direction === 'asc' ? valA - valB : valB - valA;
    });

    rows.forEach(r => tbody.appendChild(r));
  }

  document.getElementById('satkerDetailModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeSatkerDetail();
  });

  // TOGGLE VIEW: KARTU vs GRAFIK KOMPARASI
  const jenisBelanjaData = @json($jenisBelanja);
  let jenisBelanjaChartInstance = null;

  function switchJenisBelanjaView(mode) {
    const cardView = document.getElementById('jenisBelanjaCardView');
    const chartView = document.getElementById('jenisBelanjaChartView');
    const btnCards = document.getElementById('btnViewCards');
    const btnChart = document.getElementById('btnViewChart');

    if (mode === 'chart') {
      if (cardView) cardView.classList.add('hidden');
      if (chartView) chartView.classList.remove('hidden');

      if (btnChart) btnChart.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnCards) btnCards.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';

      if (!jenisBelanjaChartInstance) {
        renderJenisBelanjaChart();
      } else {
        jenisBelanjaChartInstance.resize();
      }
    } else {
      if (chartView) chartView.classList.add('hidden');
      if (cardView) cardView.classList.remove('hidden');

      if (btnCards) btnCards.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-blue-700 shadow-sm transition-all';
      if (btnChart) btnChart.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
    }
  }

  function renderJenisBelanjaChart() {
    const canvas = document.getElementById('jenisBelanjaCompareChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const C = window.SIPANTAS_COLORS || { pagu: '#1d4ed8', emerald: '#10b981', realisasi: '#f59e0b', rose: '#e11d48', grid: 'rgba(148,163,184,0.18)' };

    const shortLabels = {
      '51': '51 Pegawai',
      '52': '52 Barang',
      '53': '53 Modal',
      '57': '57 Bansos',
      '61': '61 DBH',
      '62': '62 DAU',
      '63': '63 DAK Fisik',
      '64': '64 Otsus/DID',
      '65': '65 DAK Non-F',
      '66': '66 Dana Desa'
    };

    const labels = jenisBelanjaData.map(item => shortLabels[item.kode] || item.nama);
    const paguT = jenisBelanjaData.map(item => +(item.pagu / 1e12).toFixed(3));
    const realT = jenisBelanjaData.map(item => +(item.realisasi / 1e12).toFixed(3));
    const barColors = jenisBelanjaData.map(item => {
      if (item.persen >= 90) return C.emerald;
      if (item.persen >= 60) return C.pagu;
      if (item.persen >= 50) return C.realisasi;
      return C.rose;
    });

    const pluginsList = typeof ChartDataLabels !== 'undefined' ? [ChartDataLabels] : [];

    jenisBelanjaChartInstance = new Chart(canvas.getContext('2d'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Pagu Anggaran',
            data: paguT,
            backgroundColor: 'rgba(203, 213, 225, 0.75)',
            borderColor: '#94a3b8',
            borderWidth: 1,
            borderRadius: 6,
            borderSkipped: false,
            barPercentage: 0.85,
            categoryPercentage: 0.72,
            datalabels: { display: false }
          },
          {
            label: 'Realisasi SP2D',
            data: realT,
            backgroundColor: barColors,
            borderRadius: 6,
            borderSkipped: false,
            barPercentage: 0.85,
            categoryPercentage: 0.72,
            datalabels: {
              display: true,
              anchor: 'end',
              align: 'top',
              offset: 2,
              color: '#0f172a',
              font: { family: '"Plus Jakarta Sans", sans-serif', size: 10.5, weight: '700' },
              formatter: (value, ctx) => {
                const item = jenisBelanjaData[ctx.dataIndex];
                return item ? item.persen.toFixed(1).replace('.', ',') + '%' : '';
              }
            }
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        onClick: (evt, elements) => {
          if (elements && elements.length > 0) {
            const idx = elements[0].index;
            const item = jenisBelanjaData[idx];
            if (item) {
              filterTableByAkun(item.kode, null);
            }
          }
        },
        onHover: (event, chartElement) => {
          if (event?.native?.target) {
            event.native.target.style.cursor = chartElement.length ? 'pointer' : 'default';
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              title: (items) => {
                const item = jenisBelanjaData[items[0].dataIndex];
                return item ? item.nama : '';
              },
              label: (ctx) => {
                const item = jenisBelanjaData[ctx.dataIndex];
                if (!item) return '';
                if (ctx.datasetIndex === 0) return ` Pagu: ${item.pagu_formatted}`;
                return ` Realisasi: ${item.realisasi_formatted} (${item.persen.toFixed(2).replace('.', ',')}%)`;
              },
              afterBody: () => '\n Klik batang untuk menyaring tabel Satker'
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#334155', font: { size: 11, weight: '600' } }
          },
          y: {
            beginAtZero: true,
            suggestedMax: 13.5,
            grid: { color: C.grid },
            ticks: {
              color: '#64748b',
              font: { family: 'monospace', size: 11 },
              callback: (val) => 'Rp ' + val + ' T'
            }
          }
        }
      },
      plugins: pluginsList
    });
  }
</script>
@endpush
