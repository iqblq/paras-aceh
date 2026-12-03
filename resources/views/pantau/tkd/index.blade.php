@extends('pantau.layouts.app')

@section('title', 'Transfer Ke Daerah (TKD) - SIPANTAS Kanwil DJPb Provinsi Aceh')

@section('content')
<div class="space-y-6">

  <!-- 1. PAGE HEADER -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <div class="flex items-center gap-2 text-[11px] font-semibold text-blue-700 uppercase tracking-wider mb-0.5">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
        <span>Penyaluran Transfer Ke Daerah · BA BUN</span>
      </div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">
        Transfer Ke Daerah (TKD Aceh)
      </h1>
      <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">
        T.A. 2026 · {{ $summary['total_satker'] }} Satker BA BUN · {{ $summary['total_jenis_dbh'] }} Jenis DBH · Otonomi Khusus &amp; Dana Desa
      </p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('tkd.export') }}"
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
    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Alokasi TKD (BA BUN)</span>
        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
      </div>
      <div class="flex items-baseline gap-1 text-slate-900 font-mono tabular-nums font-extrabold tracking-tight whitespace-nowrap">
        <span class="text-sm font-bold text-slate-500">Rp</span>
        <span class="text-xl sm:text-2xl">{{ trim(str_replace('Rp', '', $summary['total_pagu_formatted'])) }}</span>
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Alokasi BA BUN Penyaluran Aceh</span>
        <span class="font-bold text-blue-700 font-mono">100%</span>
      </div>
    </div>

    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Realisasi Salur</span>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
      </div>
      <div class="flex items-baseline gap-1 text-emerald-700 font-mono tabular-nums font-extrabold tracking-tight whitespace-nowrap">
        <span class="text-sm font-bold opacity-75">Rp</span>
        <span class="text-xl sm:text-2xl">{{ trim(str_replace('Rp', '', $summary['total_realisasi_formatted'])) }}</span>
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Sisa: {{ $summary['sisa_pagu_short'] }} ({{ number_format($summary['persen_sisa'], 2, ',', '.') }}%)</span>
        <span class="font-semibold text-emerald-700">SP2D Online</span>
      </div>
    </div>

    <div class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between gap-4">
        <div>
          <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Persentase Penyaluran</div>
          <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 font-mono tabular-nums tracking-tight leading-none">
            {{ number_format($summary['persen_realisasi'], 2, '.', ',') }}%
          </div>
        </div>
        <div class="relative w-14 h-14 shrink-0 flex items-center justify-center">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="26" fill="none" stroke="#d1fae5" stroke-width="6"></circle>
            <circle cx="32" cy="32" r="26" fill="none" stroke="#059669" stroke-width="6"
                    stroke-linecap="round"
                    stroke-dasharray="163.36"
                    stroke-dashoffset="{{ round(163.36 * (1 - ($summary['persen_realisasi'] / 100)), 2) }}"></circle>
          </svg>
          <span class="absolute text-[11px] font-mono font-bold text-emerald-800 tabular-nums">{{ number_format($summary['persen_realisasi'], 1) }}%</span>
        </div>
      </div>
      <div class="text-xs text-slate-500 flex items-center justify-between pt-3 mt-3 border-t border-slate-100">
        <span>Target Nasional Q4: 90%</span>
        <span class="font-semibold text-emerald-700">Optimal (&ge; 90%)</span>
      </div>
    </div>
  </div>

  <!-- 3. RESUME SATKER PENYALUR BA BUN -->
  <section class="fintech-card p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Resume Satker Penyalur Transfer Ke Daerah (BA BUN)</h2>
        <p class="text-xs text-slate-500 mt-0.5">Ringkasan kinerja 3 kelompok satker penyalur lingkup Provinsi Aceh</p>
      </div>
      <span class="text-xs text-slate-500 font-mono tabular-nums">Pagu: {{ $summary['total_pagu_short'] }} · Salur: {{ $summary['total_realisasi_short'] }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      @foreach ($satkerBUN as $sb)
        <div class="rounded-xl border border-slate-200/90 bg-slate-50/50 p-4 flex flex-col justify-between">
          <div>
            <div class="flex items-start justify-between gap-2 mb-2.5">
              <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-white text-slate-700 border border-slate-200">
                Satker {{ $sb['kode'] }}
              </span>
              <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $sb['pct'] >= 95 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($sb['pct'] >= 90 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                {{ $sb['status'] }}
              </span>
            </div>

            <h3 class="text-[13px] font-bold text-slate-900 leading-snug mb-1">{{ $sb['nama'] }}</h3>
            <p class="text-[11px] text-slate-500 mb-3">{{ $sb['sub'] }}</p>

            <div class="space-y-1.5 text-xs font-mono tabular-nums bg-white p-3 rounded-lg border border-slate-200/70">
              <div class="flex items-baseline justify-between gap-2">
                <span class="text-[11px] font-sans text-slate-500">Pagu</span>
                <span class="font-semibold text-slate-800 whitespace-nowrap">Rp {{ number_format($sb['pagu'], 0, ',', '.') }}</span>
              </div>
              <div class="flex items-baseline justify-between gap-2">
                <span class="text-[11px] font-sans text-slate-500">Realisasi</span>
                <span class="font-bold {{ $sb['pct'] >= 95 ? 'text-emerald-700' : 'text-blue-700' }} whitespace-nowrap">Rp {{ number_format($sb['realisasi'], 0, ',', '.') }}</span>
              </div>
            </div>
          </div>

          <div class="mt-3 pt-2.5 border-t border-slate-200/70">
            <div class="flex items-center justify-between text-xs mb-1.5">
              <span class="text-[11px] text-slate-500 font-medium">Capaian Salur</span>
              <span class="font-mono tabular-nums font-extrabold {{ $sb['pct'] >= 95 ? 'text-emerald-700' : 'text-blue-700' }}">{{ number_format($sb['pct'], 2, ',', '.') }}%</span>
            </div>
            <div class="w-full bg-slate-200/80 rounded-full h-1.5 overflow-hidden">
              <div class="{{ $sb['pct'] >= 95 ? 'bg-emerald-500' : ($sb['pct'] >= 90 ? 'bg-blue-600' : 'bg-amber-500') }} h-1.5 rounded-full" style="width: {{ min($sb['pct'], 100) }}%"></div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 4. RESUME PORSI DBH & OTONOMI KHUSUS (2 DONUT CHARTS) -->
  @php
    $dbhTotalSummary = $dbhDaerah['total'] ?? ['pagu' => 0, 'realisasi' => 0, 'pct' => 0];
    $dbhRegions = collect($dbhDaerah)->except(['total'])->sortByDesc('realisasi');
    $dbhRegionCount = $dbhRegions->count();
    $dbhTopRegions = $dbhRegions->take(6)->values();
    $dbhOtherRegions = $dbhRegions->slice(6);
    $dbhOtherReal = $dbhOtherRegions->sum('realisasi');
    $dbhOtherPorsi = ($dbhTotalSummary['realisasi'] ?? 0) > 0
        ? round(($dbhOtherReal / $dbhTotalSummary['realisasi']) * 100, 1)
        : 0.0;
    $dbhBadgeClasses = [
        ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600'],
        ['bg' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500'],
        ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        ['bg' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500'],
        ['bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'dot' => 'bg-indigo-500'],
        ['bg' => 'bg-cyan-50 text-cyan-700 border-cyan-200', 'dot' => 'bg-cyan-500'],
    ];
    $otsusSumPagu = array_sum(array_column($otsusItems, 'pagu'));
  @endphp

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Chart 1: Porsi Realisasi DBH -->
    <section class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Porsi Realisasi DBH (Per Daerah)</h3>
          <p class="text-xs text-slate-500 mt-0.5">Total Realisasi Salur DBH: Rp {{ number_format(($dbhTotalSummary['realisasi'] ?? 0) / 1e9, 2, ',', '.') }} Miliar</p>
        </div>
        <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">{{ $dbhRegionCount }} Daerah</span>
      </div>

      <div class="relative w-full h-[260px] sm:h-[280px] my-3 flex items-center justify-center">
        <canvas id="chartPorsiDbhDaerah"></canvas>
      </div>

      <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-center gap-1.5 text-[11px]">
        @foreach($dbhTopRegions as $idx => $reg)
          @php $cls = $dbhBadgeClasses[$idx % count($dbhBadgeClasses)]; @endphp
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border {{ $cls['bg'] }} font-semibold"><span class="w-2 h-2 rounded-full {{ $cls['dot'] }}"></span> {{ $reg['nama'] }}: {{ number_format($reg['porsi'], 1, ',', '.') }}%</span>
        @endforeach
        @if($dbhOtherRegions->isNotEmpty())
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border border-slate-200 bg-slate-100 text-slate-700 font-semibold"><span class="w-2 h-2 rounded-full bg-slate-500"></span> Lainnya ({{ $dbhOtherRegions->count() }} Pemda): {{ number_format($dbhOtherPorsi, 1, ',', '.') }}%</span>
        @endif
      </div>
    </section>

    <!-- Chart 2: Porsi Pagu Otsus -->
    <section class="fintech-card p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Porsi Pagu Otonomi Khusus (Per Uraian)</h3>
          <p class="text-xs text-slate-500 mt-0.5">Total Alokasi Otsus &amp; Tambahan DBH: Rp {{ number_format($otsusSumPagu / 1e12, 2, ',', '.') }} Triliun</p>
        </div>
        <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">{{ count($otsusItems) }} Uraian</span>
      </div>

      <div class="relative w-full h-[260px] sm:h-[280px] my-3 flex items-center justify-center">
        <canvas id="chartPorsiOtsusUraian"></canvas>
      </div>

      <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-center gap-1.5 text-[11px]">
        @foreach ($otsusPorsi as $op)
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border border-slate-200 bg-slate-50 text-slate-700 font-semibold"><span class="w-2 h-2 rounded-full" style="background-color: {{ $op['color'] }}"></span> {{ $op['label_singkat'] }}: {{ number_format($op['porsi'], 1, ',', '.') }}%</span>
        @endforeach
      </div>
    </section>
  </div>

  <!-- 5. SECTION RINCIAN DANA BAGI HASIL (DBH) -->
  <section class="fintech-card overflow-hidden">
    <div class="p-4 border-b border-slate-200/80 bg-slate-50/70 space-y-3">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Rincian Dana Bagi Hasil (DBH)</h2>
          <p class="text-xs text-slate-500 mt-0.5">Alokasi &amp; Penyaluran DBH Pajak dan Sumber Daya Alam se-Aceh</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <label for="dbhDaerahSelect" class="text-xs font-semibold text-slate-600">Wilayah Pemda:</label>
          <select id="dbhDaerahSelect" onchange="filterDbhByDaerah(this.value)" class="bg-white border border-slate-200 text-xs font-semibold text-blue-700 rounded-xl px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 cursor-pointer">
            <option value="total">TOTAL DBH ({{ $dbhRegionCount }} PEMDA)</option>
            @foreach($dbhRegions as $rKey => $reg)
              <option value="{{ $rKey }}">{{ $reg['nama'] }} ({{ number_format($reg['porsi'], 1, ',', '.') }}%)</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="w-full sm:w-96 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               id="dbhSearchInput"
               onkeyup="filterDbhTable()"
               placeholder="Cari jenis DBH (PPh, PBB, Cukai, Migas, Sawit)..."
               class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition-all font-medium">
      </div>
    </div>

    @php
      $dbhTotalPagu = collect($dbhItems)->sum('pagu');
      $dbhTotalReal = collect($dbhItems)->sum('realisasi');
      $dbhTotalPct = $dbhTotalPagu > 0 ? round(($dbhTotalReal / $dbhTotalPagu) * 100, 2) : 0;
    @endphp
    <div id="dbhDaerahBanner" class="px-4 py-2.5 bg-blue-50/70 border-b border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-blue-900 font-medium">
      <span id="dbhDaerahBannerText">Menampilkan Data: <strong>TOTAL KESELURUHAN DBH ACEH ({{ $dbhRegionCount }} PEMDA)</strong></span>
      <span id="dbhBannerSummary" class="text-xs font-mono tabular-nums text-blue-700 font-semibold">Pagu: Rp {{ number_format($dbhTotalPagu / 1e9, 2, ',', '.') }} M · Realisasi: Rp {{ number_format($dbhTotalReal / 1e9, 2, ',', '.') }} M ({{ number_format($dbhTotalPct, 2, ',', '.') }}%)</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse" id="dbhDataTable">
        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold border-b border-slate-200 text-[11px]">
          <tr>
            <th class="py-3 px-4 w-12 text-center select-none">No</th>
            <th class="py-3 px-4 min-w-[280px] select-none">Uraian Dana Bagi Hasil</th>
            <th onclick="sortDbhTable('pagu')" class="py-3 px-4 text-right whitespace-nowrap cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Pagu</span> <span id="dbhSort-pagu" class="text-[10px] text-slate-400">↕</span>
            </th>
            <th onclick="sortDbhTable('realisasi')" class="py-3 px-4 text-right whitespace-nowrap cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Realisasi</span> <span id="dbhSort-realisasi" class="text-[10px] text-slate-400">↕</span>
            </th>
            <th onclick="sortDbhTable('pct')" class="py-3 px-4 text-left w-40 whitespace-nowrap cursor-pointer hover:text-blue-700 transition-colors select-none">
              <span>Serapan</span> <span id="dbhSort-pct" class="text-[10px] text-slate-400">↕</span>
            </th>
            <th class="py-3 px-4 text-center w-20 select-none">Detail</th>
          </tr>
        </thead>
        <tbody id="dbhTableBody" class="divide-y divide-slate-100 text-slate-700">
          @foreach ($dbhItems as $idx => $it)
            @php
              $sisa = max(0, $it['pagu'] - $it['realisasi']);
              $barColor = $it['pct'] >= 100 ? 'bg-emerald-500' : ($it['pct'] >= 95 ? 'bg-blue-600' : 'bg-amber-500');
              $pctColor = $it['pct'] >= 100 ? 'text-emerald-700' : ($it['pct'] >= 95 ? 'text-blue-700' : 'text-amber-700');
              $searchStr = strtolower($it['uraian'] . ' ' . $it['kategori']);
            @endphp
            <tr onclick="openDbhModal(this)"
                class="dbh-row hover:bg-blue-50/40 transition-colors cursor-pointer group"
                data-index="{{ $idx }}"
                data-search="{{ $searchStr }}"
                data-pagu="{{ $it['pagu'] }}"
                data-realisasi="{{ $it['realisasi'] }}"
                data-pct="{{ $it['pct'] }}"
                data-uraian="{{ $it['uraian'] }}"
                data-kategori="{{ $it['kategori'] }}"
                data-status="{{ $it['status'] }}"
                data-pagu-fmt="Rp {{ number_format($it['pagu'], 0, ',', '.') }}"
                data-real-fmt="Rp {{ number_format($it['realisasi'], 0, ',', '.') }}"
                data-sisa-fmt="Rp {{ number_format($sisa, 0, ',', '.') }}">
              <td class="px-4 text-center font-mono tabular-nums text-slate-400 font-semibold">{{ $it['no'] }}</td>
              <td class="px-4">
                <div class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug">
                  {{ $it['uraian'] }}
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">
                  Kategori: <span class="text-blue-700 font-mono font-semibold">{{ $it['kategori'] }}</span>
                </div>
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                Rp {{ number_format($it['pagu'], 0, ',', '.') }}
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-bold text-emerald-700 whitespace-nowrap">
                Rp {{ number_format($it['realisasi'], 0, ',', '.') }}
              </td>
              <td class="px-4">
                <div class="flex items-center justify-between font-mono tabular-nums text-[11px] font-bold {{ $pctColor }} mb-1">
                  <span>{{ number_format($it['pct'], 2, '.', ',') }}%</span>
                  <span class="text-[10px] px-1.5 py-0.5 rounded font-sans font-semibold {{ $it['pct'] >= 100 ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">{{ $it['status'] }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                  <div class="{{ $barColor }} h-2 rounded-full transition-all duration-300" style="width: {{ min($it['pct'], 100) }}%"></div>
                </div>
              </td>
              <td class="px-4 text-center">
                <button type="button" class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700 hover:bg-blue-600 hover:text-white transition-colors">
                  Rincian
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="bg-slate-100/90 border-t-2 border-slate-300 font-mono tabular-nums font-bold text-xs text-slate-900">
          <tr>
            <td colspan="2" id="dbhFooterTitle" class="py-3.5 px-4 text-center uppercase tracking-wider font-extrabold text-slate-800">
              TOTAL DANA BAGI HASIL (KONSOLIDASI SE-ACEH)
            </td>
            <td id="dbhFooterPagu" class="py-3.5 px-4 text-right font-bold whitespace-nowrap">
              Rp {{ number_format($dbhTotalPagu, 0, ',', '.') }}
            </td>
            <td id="dbhFooterReal" class="py-3.5 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">
              Rp {{ number_format($dbhTotalReal, 0, ',', '.') }}
            </td>
            <td id="dbhFooterPct" class="py-3.5 px-4">
              <div class="flex items-center justify-between text-emerald-700 font-extrabold mb-1">
                <span id="dbhFooterPctText">{{ number_format($dbhTotalPct, 2, '.', ',') }}%</span>
                <span id="dbhFooterBadge" class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase font-sans">{{ $dbhTotalPct >= 95 ? 'Optimal' : ($dbhTotalPct >= 80 ? 'On Track' : 'Perhatian') }}</span>
              </div>
              <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div id="dbhFooterBar" class="bg-emerald-600 h-2 rounded-full" style="width: {{ min($dbhTotalPct, 100) }}%"></div>
              </div>
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
      <span id="dbhCountInfo">Menampilkan <strong class="text-slate-800 tabular-nums">{{ count($dbhItems) }}</strong> dari {{ count($dbhItems) }} jenis Dana Bagi Hasil</span>
      <span class="font-mono text-[11px] text-slate-400">Penyaluran 7 KPPN Se-Aceh · Kanwil DJPb Provinsi Aceh</span>
    </div>
  </section>

  <!-- 6. SECTION RINCIAN OTONOMI KHUSUS -->
  <section class="fintech-card overflow-hidden">
    <div class="p-4 border-b border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Rincian Otonomi Khusus Berdasarkan Daerah</h2>
        <p class="text-xs text-slate-500 mt-0.5">Alokasi Dana Otsus Aceh (DOKA) dan Tambahan DBH Migas Otonomi Khusus</p>
      </div>
      <span class="self-start sm:self-auto px-3 py-1 rounded-full text-xs font-mono font-bold bg-amber-50 text-amber-800 border border-amber-200">
        Provinsi Aceh · DOKA TA 2026
      </span>
    </div>

    @php
      $otsusRealSum = array_sum(array_column($otsusItems, 'realisasi'));
      $otsusPctSum = $otsusSumPagu > 0 ? round(($otsusRealSum / $otsusSumPagu) * 100, 2) : 98.76;
    @endphp
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold border-b border-slate-200 text-[11px]">
          <tr>
            <th class="py-3 px-4 min-w-[320px]">Uraian Otonomi Khusus</th>
            <th class="py-3 px-4 text-right whitespace-nowrap">Pagu</th>
            <th class="py-3 px-4 text-right whitespace-nowrap">Realisasi</th>
            <th class="py-3 px-4 text-left w-40 whitespace-nowrap">Serapan</th>
            <th class="py-3 px-4 text-center w-20">Detail</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
          @foreach ($otsusItems as $idx => $it)
            @php
              $barColor = $it['pct'] >= 95 ? 'bg-emerald-500' : ($it['pct'] >= 90 ? 'bg-blue-600' : 'bg-amber-500');
              $pctColor = $it['pct'] >= 95 ? 'text-emerald-700' : ($it['pct'] >= 90 ? 'text-blue-700' : 'text-amber-700');
            @endphp
            <tr onclick="openOtsusModal({{ $idx }})" class="hover:bg-amber-50/30 transition-colors cursor-pointer group">
              <td class="px-4">
                <div class="font-bold text-slate-900 group-hover:text-amber-700 transition-colors leading-snug">
                  {{ $it['uraian'] }}
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">
                  Satker Penyalur: <span class="font-mono text-amber-700 font-semibold">{{ $it['kode_satker'] }}</span> · {{ $it['nama_satker'] }}
                </div>
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                Rp {{ number_format($it['pagu'], 0, ',', '.') }}
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-bold text-emerald-700 whitespace-nowrap">
                Rp {{ number_format($it['realisasi'], 0, ',', '.') }}
              </td>
              <td class="px-4">
                <div class="flex items-center justify-between font-mono tabular-nums text-[11px] font-bold {{ $pctColor }} mb-1">
                  <span>{{ number_format($it['pct'], 2, '.', ',') }}%</span>
                  <span class="text-[10px] px-1.5 py-0.5 rounded font-sans font-semibold {{ $it['pct'] >= 95 ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">{{ $it['status'] }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                  <div class="{{ $barColor }} h-2 rounded-full transition-all duration-300" style="width: {{ min($it['pct'], 100) }}%"></div>
                </div>
              </td>
              <td class="px-4 text-center">
                <button type="button" class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 transition-colors">
                  Rincian
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="bg-amber-50/60 border-t-2 border-amber-200 font-mono tabular-nums font-bold text-xs text-slate-900">
          <tr>
            <td class="py-3.5 px-4 font-extrabold text-slate-800 uppercase tracking-wide">
              Total Otonomi Khusus Aceh
            </td>
            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap">
              Rp {{ number_format($otsusSumPagu ?: 4136238270000, 0, ',', '.') }}
            </td>
            <td class="py-3.5 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">
              Rp {{ number_format($otsusRealSum ?: 4084988425350, 0, ',', '.') }}
            </td>
            <td class="py-3.5 px-4">
              <div class="flex items-center justify-between text-emerald-700 font-extrabold mb-1">
                <span>{{ number_format($otsusPctSum, 2, ',', '.') }}%</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase font-sans">Optimal</span>
              </div>
              <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ min($otsusPctSum, 100) }}%"></div>
              </div>
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <!-- 7. SECTION PAGU REALISASI PER KELOMPOK SATKER BA BUN -->
  <section class="fintech-card overflow-hidden">
    <div class="p-4 border-b border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Pagu &amp; Realisasi per Kelompok Satker BA BUN</h2>
        <p class="text-xs text-slate-500 mt-0.5">Satker Penyalur Transfer Umum, Transfer Khusus, dan Dana Desa / Otsus (7 KPPN se-Aceh)</p>
      </div>
      <span class="self-start sm:self-auto px-3 py-1 rounded-full text-xs font-mono font-bold bg-blue-50 text-blue-700 border border-blue-200">
        {{ count($satkerBUN) }} Kelompok · {{ $summary['total_satker'] }} Satker
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold border-b border-slate-200 text-[11px]">
          <tr>
            <th class="py-3 px-4 w-12 text-center select-none">No</th>
            <th class="py-3 px-4 w-24 select-none">Kode</th>
            <th class="py-3 px-4 min-w-[300px] select-none">Nama Satker</th>
            <th class="py-3 px-4 text-right whitespace-nowrap select-none">Pagu</th>
            <th class="py-3 px-4 text-right whitespace-nowrap select-none">Realisasi</th>
            <th class="py-3 px-4 text-left w-40 whitespace-nowrap select-none">Serapan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
          @foreach ($satkerBUN as $sb)
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="px-4 text-center font-mono tabular-nums text-slate-400 font-semibold">{{ $sb['no'] }}</td>
              <td class="px-4 font-mono tabular-nums font-bold text-slate-900">{{ $sb['kode'] }}</td>
              <td class="px-4">
                <div class="font-bold text-slate-900 leading-snug">{{ $sb['nama'] }}</div>
                <div class="text-[11px] text-slate-500 uppercase tracking-wide mt-0.5">{{ $sb['sub'] }}</div>
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                Rp {{ number_format($sb['pagu'], 0, ',', '.') }}
              </td>
              <td class="px-4 text-right font-mono tabular-nums font-bold text-emerald-700 whitespace-nowrap">
                Rp {{ number_format($sb['realisasi'], 0, ',', '.') }}
              </td>
              <td class="px-4">
                <div class="flex items-center justify-between font-mono tabular-nums text-[11px] font-bold {{ $sb['pct'] >= 95 ? 'text-emerald-700' : 'text-blue-700' }} mb-1">
                  <span>{{ number_format($sb['pct'], 2, '.', ',') }}%</span>
                  <span class="text-[10px] px-1.5 py-0.5 rounded font-sans font-semibold {{ $sb['pct'] >= 95 ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">{{ $sb['status'] }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                  <div class="{{ $sb['pct'] >= 95 ? 'bg-emerald-500' : 'bg-blue-600' }} h-2 rounded-full transition-all duration-300" style="width: {{ min($sb['pct'], 100) }}%"></div>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="bg-slate-100/90 border-t-2 border-slate-300 font-mono tabular-nums font-bold text-xs text-slate-900">
          <tr>
            <td colspan="3" class="py-3.5 px-4 text-center uppercase tracking-wider font-extrabold text-slate-800">
              TOTAL ALOKASI TKD BA BUN ACEH ({{ $summary['total_satker'] }} SATKER)
            </td>
            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap">{{ $summary['total_pagu_formatted'] }}</td>
            <td class="py-3.5 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">{{ $summary['total_realisasi_formatted'] }}</td>
            <td class="py-3.5 px-4">
              <div class="flex items-center justify-between text-emerald-700 font-extrabold mb-1">
                <span>{{ number_format($summary['persen_realisasi'], 2, ',', '.') }}%</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase font-sans">SINTESA Real</span>
              </div>
              <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ min($summary['persen_realisasi'], 100) }}%"></div>
              </div>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <!-- 7B. SECTION PENYALURAN DANA DESA 2026 & RINGKASAN BOS-BOP / TPG -->
  @if(!empty($danaDesaList) && count($danaDesaList) > 0)
    @php
      $ddPaguSum = collect($danaDesaList)->sum('pagu');
      $ddRealSum = collect($danaDesaList)->sum('realisasi');
      $ddPctSum = $ddPaguSum > 0 ? round(($ddRealSum / $ddPaguSum) * 100, 2) : 0;
      $tkdExtra = app(\App\Services\SintesaImportService::class)->getSummary('tkd_extra_summary') ?? [];
    @endphp
    <section class="fintech-card overflow-hidden">
      <div class="p-4 border-b border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Penyaluran Dana Desa per Kabupaten/Kota T.A. 2026</h2>
          <p class="text-xs text-slate-500 mt-0.5">Data SINTESA TKD Dana Desa · {{ count($danaDesaList) }} Pemerintah Daerah di Aceh</p>
        </div>
        <span class="self-start sm:self-auto px-3 py-1 rounded-full text-xs font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
          Salur: {{ number_format($ddPctSum, 2, ',', '.') }}%
        </span>
      </div>

      @if(!empty($tkdExtra))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 p-4 bg-slate-50/50 border-b border-slate-200/80">
          <div class="p-4 rounded-xl bg-white border border-slate-200/90 flex items-center justify-between gap-3">
            <div>
              <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Penyaluran BOS &amp; BOP ({{ $tkdExtra['bos_bop']['rows'] ?? 0 }} Baris)</div>
              <div class="text-base font-extrabold text-blue-700 font-mono tabular-nums mt-1">Rp {{ number_format($tkdExtra['bos_bop']['total_nilai'] ?? 0, 0, ',', '.') }}</div>
              <div class="text-xs text-slate-500 mt-0.5">{{ number_format($tkdExtra['bos_bop']['total_siswa'] ?? 0, 0, ',', '.') }} Peserta Didik Penerima</div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold">BOS-BOP</span>
          </div>
          <div class="p-4 rounded-xl bg-white border border-slate-200/90 flex items-center justify-between gap-3">
            <div>
              <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tunjangan Profesi Guru / TPG ({{ $tkdExtra['tpg']['rows'] ?? 0 }} Baris)</div>
              <div class="text-base font-extrabold text-emerald-700 font-mono tabular-nums mt-1">Rp {{ number_format($tkdExtra['tpg']['total_nilai'] ?? 0, 0, ',', '.') }}</div>
              <div class="text-xs text-slate-500 mt-0.5">Tersalur T.A. 2026 via KPPN Wilayah Aceh</div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">TPG 2026</span>
          </div>
        </div>
      @endif

      <div class="overflow-x-auto max-h-[420px] overflow-y-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead class="bg-slate-50/95 backdrop-blur-sm text-slate-500 uppercase tracking-wider font-bold border-b border-slate-200 text-[11px] sticky top-0">
            <tr>
              <th class="py-3 px-4 w-10 text-center">No</th>
              <th class="py-3 px-4">Pemerintah Daerah</th>
              <th class="py-3 px-4">KPPN Penyalur</th>
              <th class="py-3 px-4 text-right">Pagu Dana Desa</th>
              <th class="py-3 px-4 text-right">Realisasi Salur</th>
              <th class="py-3 px-4 w-36">% Salur</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-slate-700">
            @foreach ($danaDesaList as $dd)
              @php $ddPct = (float) ($dd['persentase'] ?? 0); @endphp
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-4 text-center font-mono tabular-nums text-slate-400">{{ $loop->iteration }}</td>
                <td class="px-4 font-bold text-slate-900">{{ $dd['pemda_nama'] ?? '-' }}</td>
                <td class="px-4 text-xs text-slate-500 font-mono">[{{ $dd['kppn_kode'] ?? '-' }}] {{ $dd['kppn_nama'] ?? '-' }}</td>
                <td class="px-4 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">Rp {{ number_format($dd['pagu'] ?? 0, 0, ',', '.') }}</td>
                <td class="px-4 text-right font-mono tabular-nums font-bold text-emerald-700 whitespace-nowrap">Rp {{ number_format($dd['realisasi'] ?? 0, 0, ',', '.') }}</td>
                <td class="px-4">
                  <div class="flex items-center justify-between font-mono tabular-nums text-[11px] font-bold text-slate-800 mb-1">
                    <span>{{ number_format($ddPct, 2, ',', '.') }}%</span>
                  </div>
                  <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ min($ddPct, 100) }}%"></div>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot class="bg-slate-100/90 border-t-2 border-slate-300 font-mono tabular-nums font-bold text-xs text-slate-900">
            <tr>
              <td colspan="3" class="py-3.5 px-4 text-center uppercase tracking-wider font-extrabold text-slate-800">
                TOTAL DANA DESA ACEH ({{ count($danaDesaList) }} PEMDA)
              </td>
              <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap">Rp {{ number_format($ddPaguSum, 0, ',', '.') }}</td>
              <td class="py-3.5 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">Rp {{ number_format($ddRealSum, 0, ',', '.') }}</td>
              <td class="py-3.5 px-4 font-extrabold text-emerald-700">{{ number_format($ddPctSum, 2, ',', '.') }}%</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>
  @endif

  <!-- 8. MODAL DETAIL INSPECTOR TKD -->
  <div id="tkdDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="relative w-full max-w-xl max-h-[92vh] flex flex-col bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto">

      <div class="p-5 bg-gradient-to-r from-[#091326] to-[#1e3a8a] text-white flex items-start justify-between gap-3 shrink-0">
        <div>
          <div class="flex flex-wrap items-center gap-2 mb-1.5">
            <span id="mtkdBadge" class="px-2 py-0.5 rounded-md font-mono text-xs font-bold bg-blue-500/20 text-blue-200 border border-blue-400/30">DBH</span>
            <span id="mtkdStatusBadge" class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">Optimal</span>
          </div>
          <h3 id="mtkdTitle" class="text-base font-extrabold text-white leading-snug">Uraian Komponen Transfer</h3>
          <p id="mtkdSubtitle" class="text-xs text-slate-300 mt-1 font-medium">Klasifikasi &amp; Penyaluran Daerah</p>
        </div>
        <button type="button" onclick="closeTkdModal()" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white transition-colors shrink-0">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <div class="p-5 space-y-4 overflow-y-auto flex-1">
        <div class="p-4 rounded-xl bg-blue-50/60 border border-blue-100 space-y-2 text-xs">
          <div>
            <span class="text-[11px] font-bold text-blue-800 uppercase tracking-wider block">Uraian Komponen</span>
            <span id="mtkdUraian" class="font-bold text-slate-900 text-sm"></span>
          </div>
          <div class="pt-1.5 border-t border-blue-100">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Kategori / Sumber Dana</span>
            <span id="mtkdKategori" class="text-slate-800 font-semibold"></span>
          </div>
          <div class="pt-1.5 border-t border-blue-100">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Keterangan / Regulasi</span>
            <p id="mtkdKeterangan" class="text-slate-700 leading-relaxed mt-0.5"></p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
            <div class="text-[11px] font-bold text-slate-500 uppercase">Pagu Alokasi</div>
            <div id="mtkdPagu" class="text-sm font-extrabold text-slate-900 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
          <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80">
            <div class="text-[11px] font-bold text-emerald-700 uppercase">Realisasi Salur</div>
            <div id="mtkdReal" class="text-sm font-extrabold text-emerald-700 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
          <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-200/80">
            <div class="text-[11px] font-bold text-amber-800 uppercase">Sisa Alokasi</div>
            <div id="mtkdSisa" class="text-sm font-extrabold text-amber-700 font-mono tabular-nums mt-1">Rp 0</div>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
          <div class="flex items-center justify-between text-xs">
            <span class="font-semibold text-slate-600">Persentase Penyaluran</span>
            <span id="mtkdPct" class="font-mono tabular-nums font-extrabold text-slate-900 text-sm">0%</span>
          </div>
          <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden">
            <div id="mtkdBar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" style="width: 0%"></div>
          </div>
        </div>
      </div>

      <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 shrink-0">
        <span class="text-[11px] text-slate-500 font-mono">Transfer Ke Daerah · Kanwil DJPb Provinsi Aceh</span>
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
          <button type="button" onclick="copyTkdInfo()" id="btnCopyTkd" class="flex-1 sm:flex-none px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors">
            Salin Info
          </button>
          <button type="button" onclick="closeTkdModal()" class="flex-1 sm:flex-none px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white transition-colors">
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
  const dbhItemsData = @json($dbhItems);
  const otsusItemsData = @json($otsusItems);
  const dbhDaerahData = @json($dbhDaerah);
  const otsusPorsiData = @json($otsusPorsi);

  let chartDbhDaerah = null;
  let chartOtsusUraian = null;
  let activeDbhDaerah = 'total';

  function formatRp(val) {
    return 'Rp ' + Math.round(val).toLocaleString('id-ID');
  }

  function initChartDbhDaerah() {
    const ctx = document.getElementById('chartPorsiDbhDaerah');
    if (!ctx || typeof Chart === 'undefined') return;

    const sortedRegions = Object.entries(dbhDaerahData)
      .filter(([k]) => k !== 'total')
      .sort((a, b) => (b[1].realisasi || 0) - (a[1].realisasi || 0));

    const palette = ['#2563eb', '#e11d48', '#10b981', '#f59e0b', '#4f46e5', '#06b6d4'];
    const top6 = sortedRegions.slice(0, 6);
    const rest = sortedRegions.slice(6);

    const chartSlices = top6.map(([key, item], idx) => ({
      key,
      label: item.nama,
      porsi: item.porsi || 0,
      realisasi: item.realisasi || 0,
      color: item.color || palette[idx] || '#64748b'
    }));

    if (rest.length > 0) {
      const restReal = rest.reduce((s, [, x]) => s + (x.realisasi || 0), 0);
      const totalReal = dbhDaerahData['total']?.realisasi || sortedRegions.reduce((s, [, x]) => s + (x.realisasi || 0), 0);
      const restPorsi = totalReal > 0 ? Math.round((restReal / totalReal) * 1000) / 10 : 0;
      chartSlices.push({
        key: 'lainnya',
        label: `LAINNYA (${rest.length} PEMDA)`,
        porsi: restPorsi,
        realisasi: restReal,
        color: '#64748b'
      });
    }

    chartDbhDaerah = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: chartSlices.map(s => s.label),
        datasets: [{
          data: chartSlices.map(s => s.porsi),
          backgroundColor: chartSlices.map(s => s.color),
          borderWidth: 2,
          borderColor: '#ffffff',
          hoverOffset: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                const slice = chartSlices[ctx.dataIndex];
                return ` ${ctx.label}: ${ctx.raw}% (${formatRp(slice.realisasi)})`;
              }
            }
          }
        },
        onClick: (evt, elements) => {
          if (elements.length > 0) {
            const idx = elements[0].index;
            const key = chartSlices[idx]?.key;
            const selectEl = document.getElementById('dbhDaerahSelect');
            if (selectEl && key && key !== 'lainnya') {
              selectEl.value = key;
              filterDbhByDaerah(key);
            }
          }
        }
      }
    });
  }

  function initChartOtsusUraian() {
    const ctx = document.getElementById('chartPorsiOtsusUraian');
    if (!ctx || typeof Chart === 'undefined') return;

    chartOtsusUraian = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: otsusPorsiData.map(o => o.label_singkat),
        datasets: [{
          data: otsusPorsiData.map(o => o.porsi),
          backgroundColor: otsusPorsiData.map(o => o.color),
          borderWidth: 2,
          borderColor: '#ffffff',
          hoverOffset: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                const item = otsusPorsiData[ctx.dataIndex];
                return ` ${item.label}: ${ctx.raw}% (${formatRp(item.pagu)})`;
              }
            }
          }
        }
      }
    });
  }

  function filterDbhByDaerah(regionKey) {
    activeDbhDaerah = regionKey;
    const bannerText = document.getElementById('dbhDaerahBannerText');
    const bannerSummary = document.getElementById('dbhBannerSummary');
    const item = dbhDaerahData[regionKey] || dbhDaerahData['total'];
    const hasExactItems = regionKey !== 'total' && item && item.items && Object.keys(item.items).length > 0;

    if (bannerText) {
      bannerText.innerHTML = regionKey === 'total'
        ? `Menampilkan Data: <strong>TOTAL KESELURUHAN DBH ACEH</strong> (Data SINTESA)`
        : (hasExactItems
            ? `Menampilkan Data: <strong>${item.nama.toUpperCase()}</strong> (Porsi ${item.porsi}% se-Aceh · Data SINTESA per Jenis Akun)`
            : `Menampilkan Data: <strong>${item.nama.toUpperCase()}</strong> — Porsi ${item.porsi}% se-Aceh`);
    }

    const porsiFactor = (item?.porsi || 100) / 100.0;
    const rows = document.querySelectorAll('#dbhTableBody tr');
    let sumExactPagu = 0;
    let sumExactReal = 0;

    rows.forEach(r => {
      const idx = parseInt(r.getAttribute('data-index') || '0');
      const baseItem = dbhItemsData[idx];
      if (!baseItem) return;

      let calcPagu = baseItem.pagu;
      let calcReal = baseItem.realisasi;
      let hideZero = false;

      if (regionKey !== 'total') {
        if (hasExactItems) {
          const exact = item.items[baseItem.akun_kode];
          calcPagu = exact ? exact.pagu : 0;
          calcReal = exact ? exact.realisasi : 0;
          hideZero = (calcPagu === 0 && calcReal === 0);
          sumExactPagu += calcPagu;
          sumExactReal += calcReal;
        } else {
          calcPagu = Math.round(baseItem.pagu * porsiFactor);
          calcReal = Math.round(baseItem.realisasi * porsiFactor);
        }
      }

      if (hideZero) {
        r.setAttribute('data-region-hidden', '1');
      } else {
        r.removeAttribute('data-region-hidden');
      }

      const calcPct = calcPagu > 0 ? (calcReal / calcPagu) * 100 : 0;
      const statusTxt = calcPct >= 95 ? 'Optimal' : (calcPct >= 80 ? 'On Track' : 'Perhatian');

      r.setAttribute('data-pagu', calcPagu);
      r.setAttribute('data-realisasi', calcReal);
      r.setAttribute('data-pct', calcPct.toFixed(2));
      r.cells[2].textContent = formatRp(calcPagu);
      r.cells[3].textContent = formatRp(calcReal);

      const pctSpans = r.cells[4].querySelectorAll('span');
      if (pctSpans[0]) pctSpans[0].textContent = calcPct.toFixed(2) + '%';
      if (pctSpans[1]) {
        pctSpans[1].textContent = statusTxt;
        pctSpans[1].className = `text-[10px] px-1.5 py-0.5 rounded font-sans font-semibold ${calcPct >= 100 ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700'}`;
      }
      const bar = r.cells[4].querySelector('.h-2 > div');
      if (bar) {
        bar.style.width = Math.min(calcPct, 100) + '%';
        bar.className = `${calcPct >= 100 ? 'bg-emerald-500' : (calcPct >= 95 ? 'bg-blue-600' : 'bg-amber-500')} h-2 rounded-full transition-all duration-300`;
      }
    });

    filterDbhTable();

    const baseTotalPagu = dbhItemsData.reduce((s, x) => s + (x.pagu || 0), 0);
    const baseTotalReal = dbhItemsData.reduce((s, x) => s + (x.realisasi || 0), 0);
    const calcTotalPagu = regionKey === 'total' ? baseTotalPagu : (hasExactItems ? sumExactPagu : (item.pagu || Math.round(baseTotalPagu * porsiFactor)));
    const calcTotalReal = regionKey === 'total' ? baseTotalReal : (hasExactItems ? sumExactReal : (item.realisasi || Math.round(baseTotalReal * porsiFactor)));
    const calcTotalPct = calcTotalPagu > 0 ? (calcTotalReal / calcTotalPagu) * 100 : 0;

    if (bannerSummary) {
      bannerSummary.textContent = `Pagu: Rp ${(calcTotalPagu / 1e9).toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2})} M · Realisasi: Rp ${(calcTotalReal / 1e9).toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2})} M (${calcTotalPct.toFixed(2).replace('.', ',')}%)`;
    }

    const footerTitle = document.getElementById('dbhFooterTitle');
    const footerPagu = document.getElementById('dbhFooterPagu');
    const footerReal = document.getElementById('dbhFooterReal');
    const footerPctText = document.getElementById('dbhFooterPctText');
    const footerBadge = document.getElementById('dbhFooterBadge');
    const footerBar = document.getElementById('dbhFooterBar');

    if (footerTitle) {
      footerTitle.textContent = regionKey === 'total'
        ? 'TOTAL DANA BAGI HASIL (KONSOLIDASI SE-ACEH)'
        : `TOTAL DANA BAGI HASIL (${item.nama.toUpperCase()})`;
    }
    if (footerPagu) footerPagu.textContent = formatRp(calcTotalPagu);
    if (footerReal) footerReal.textContent = formatRp(calcTotalReal);
    if (footerPctText) footerPctText.textContent = calcTotalPct.toFixed(2).replace('.', ',') + '%';
    if (footerBadge) footerBadge.textContent = calcTotalPct >= 95 ? 'Optimal' : (calcTotalPct >= 80 ? 'On Track' : 'Perhatian');
    if (footerBar) footerBar.style.width = Math.min(calcTotalPct, 100) + '%';
  }

  function filterDbhTable() {
    const q = (document.getElementById('dbhSearchInput')?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('#dbhTableBody tr');
    let visible = 0;
    let regionTotal = 0;

    rows.forEach(r => {
      if (r.getAttribute('data-region-hidden') === '1') {
        r.classList.add('hidden');
        return;
      }
      regionTotal++;
      const searchStr = r.getAttribute('data-search') || '';
      if (!q || searchStr.includes(q)) {
        r.classList.remove('hidden');
        visible++;
      } else {
        r.classList.add('hidden');
      }
    });

    const info = document.getElementById('dbhCountInfo');
    if (info) {
      info.innerHTML = `Menampilkan <strong class="text-slate-800 tabular-nums">${visible}</strong> dari ${regionTotal} jenis Dana Bagi Hasil`;
    }
  }

  let dbhSortCol = '';
  let dbhSortAsc = true;

  function sortDbhTable(col) {
    const tbody = document.getElementById('dbhTableBody');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    if (dbhSortCol === col) {
      dbhSortAsc = !dbhSortAsc;
    } else {
      dbhSortCol = col;
      dbhSortAsc = false;
    }

    rows.sort((a, b) => {
      const valA = parseFloat(a.getAttribute(`data-${col}`) || '0');
      const valB = parseFloat(b.getAttribute(`data-${col}`) || '0');
      return dbhSortAsc ? valA - valB : valB - valA;
    });

    rows.forEach(r => tbody.appendChild(r));

    document.querySelectorAll('[id^="dbhSort-"]').forEach(el => el.textContent = '↕');
    const icon = document.getElementById(`dbhSort-${col}`);
    if (icon) icon.textContent = dbhSortAsc ? '↑' : '↓';
  }

  let activeTkdModalData = null;

  function openDbhModal(row) {
    const idx = parseInt(row.getAttribute('data-index') || '0');
    const item = dbhItemsData[idx];
    if (!item) return;

    const currentDaerah = dbhDaerahData[activeDbhDaerah] || dbhDaerahData['total'];
    const exact = activeDbhDaerah !== 'total' && currentDaerah?.items
      ? (currentDaerah.items[item.akun_kode] || { pagu: 0, realisasi: 0 })
      : null;
    const porsiFactor = (currentDaerah?.porsi || 100) / 100.0;
    const calcPagu = activeDbhDaerah === 'total' ? item.pagu : (exact ? exact.pagu : Math.round(item.pagu * porsiFactor));
    const calcReal = activeDbhDaerah === 'total' ? item.realisasi : (exact ? exact.realisasi : Math.round(item.realisasi * porsiFactor));
    const calcSisa = Math.max(0, calcPagu - calcReal);
    const calcPct = calcPagu > 0 ? Math.round((calcReal / calcPagu) * 10000) / 100 : 0;
    const calcStatus = calcPct >= 95 ? 'Optimal' : (calcPct >= 80 ? 'On Track' : 'Perhatian');

    const regionInfo = activeDbhDaerah !== 'total'
      ? ` · Data ${currentDaerah.nama} (${currentDaerah.porsi}%): Alokasi ${formatRp(calcPagu)}, Salur ${formatRp(calcReal)}`
      : '';

    activeTkdModalData = {
      badge: 'DANA BAGI HASIL',
      status: calcStatus,
      title: item.uraian,
      subtitle: `Kategori: ${item.kategori} · ${activeDbhDaerah === 'total' ? 'Konsolidasi Provinsi Aceh' : currentDaerah.nama}`,
      uraian: item.uraian,
      kategori: `${item.kategori} (BA BUN Transfer Umum · Akun ${item.akun_kode || '-'})`,
      keterangan: 'Penyaluran dana bagi hasil pusat-daerah untuk pendapatan asli daerah sesuai realisasi penerimaan perpajakan dan sumber daya alam.' + regionInfo,
      pagu: formatRp(calcPagu),
      real: formatRp(calcReal),
      sisa: formatRp(calcSisa),
      pct: calcPct
    };

    renderTkdModal();
  }

  function openOtsusModal(idx) {
    const item = otsusItemsData[idx];
    if (!item) return;

    activeTkdModalData = {
      badge: 'OTONOMI KHUSUS ACEH',
      status: item.status,
      title: item.uraian,
      subtitle: `Satker: ${item.kode_satker} · ${item.nama_satker}`,
      uraian: item.uraian,
      kategori: 'Dana Otonomi Khusus & Tambahan DBH Migas (UUPA No. 11/2006)',
      keterangan: item.keterangan,
      pagu: formatRp(item.pagu),
      real: formatRp(item.realisasi),
      sisa: formatRp(item.sisa),
      pct: item.pct
    };

    renderTkdModal();
  }

  function renderTkdModal() {
    if (!activeTkdModalData) return;
    const d = activeTkdModalData;

    document.getElementById('mtkdBadge').textContent = d.badge;
    document.getElementById('mtkdStatusBadge').textContent = d.status.toUpperCase();
    document.getElementById('mtkdTitle').textContent = d.title;
    document.getElementById('mtkdSubtitle').textContent = d.subtitle;
    document.getElementById('mtkdUraian').textContent = d.uraian;
    document.getElementById('mtkdKategori').textContent = d.kategori;
    document.getElementById('mtkdKeterangan').textContent = d.keterangan;

    document.getElementById('mtkdPagu').textContent = d.pagu;
    document.getElementById('mtkdReal').textContent = d.real;
    document.getElementById('mtkdSisa').textContent = d.sisa;
    document.getElementById('mtkdPct').textContent = d.pct.toFixed(2) + '%';

    const bar = document.getElementById('mtkdBar');
    bar.style.width = Math.min(d.pct, 100) + '%';
    bar.className = (d.pct >= 95 ? 'bg-emerald-600' : 'bg-blue-600') + ' h-2.5 rounded-full transition-all duration-500';

    document.getElementById('tkdDetailModal').classList.remove('hidden');
  }

  function closeTkdModal() {
    document.getElementById('tkdDetailModal').classList.add('hidden');
  }

  function copyTkdInfo() {
    if (!activeTkdModalData) return;
    const d = activeTkdModalData;
    const text = `[SIPANTAS Kanwil DJPb Aceh - Transfer Ke Daerah]\nKomponen: ${d.title}\nKategori: ${d.kategori}\nPagu Alokasi: ${d.pagu}\nRealisasi Salur: ${d.real} (${d.pct.toFixed(2)}%)\nSisa Dana: ${d.sisa}`;
    navigator.clipboard.writeText(text).then(() => {
      const btn = document.getElementById('btnCopyTkd');
      const orig = btn.textContent;
      btn.textContent = 'Disalin!';
      setTimeout(() => btn.textContent = orig, 1800);
    });
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeTkdModal();
  });
  document.getElementById('tkdDetailModal')?.addEventListener('click', e => {
    if (e.target.id === 'tkdDetailModal') closeTkdModal();
  });

  document.addEventListener('DOMContentLoaded', () => {
    initChartDbhDaerah();
    initChartOtsusUraian();
  });
</script>
@endpush
