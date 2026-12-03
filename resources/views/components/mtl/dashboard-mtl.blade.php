<div class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800">

    {{-- TOP BRANDING HEADER --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    SI-PANTAS Executive Dashboard
                </h1>
                <p class="text-xs md:text-sm font-medium text-slate-500 mt-0.5">
                    Sistem Analisis & Monitoring Matriks Tindak Lanjut • Kanwil DJPb Provinsi Aceh
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 self-start md:self-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Realtime System Active
            </span>
            @if(auth()->user()->canCreateMtl())
                <a href="{{ route('mtl.create') }}" class="px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Matriks Baru
                </a>
            @endif
        </div>
    </div>

    {{-- EXECUTIVE KPI CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        {{-- TOTAL MTL --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl p-5 shadow-lg shadow-blue-900/15 flex flex-col justify-between min-h-[120px]">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-200/80">Total Matriks</span>
                <span class="p-1.5 bg-white/10 rounded-lg backdrop-blur-md">
                    <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
            </div>
            <div>
                <span class="text-3xl font-black tracking-tight">{{ $totalMtl }}</span>
                <span class="text-[11px] text-blue-200/70 block mt-0.5">
                    @if($applied_start_date || $applied_end_date) Filter Periode Deadline Aktif @else Filter Aktif @endif
                </span>
            </div>
        </div>

        {{-- ON TRACK --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between border-l-4 border-l-blue-600">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">On Track</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Dalam Proses</span>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-blue-600 tracking-tight">{{ $onTrack }}</span>
                <span class="text-[11px] text-slate-400 block mt-0.5">Belum Jatuh Tempo</span>
            </div>
        </div>

        {{-- ON TIME --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between border-l-4 border-l-emerald-500">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tepat Waktu</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $onTime }}</span>
                <span class="text-[11px] text-slate-400 block mt-0.5">Sesuai Tenggat</span>
            </div>
        </div>

        {{-- LATE --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between border-l-4 border-l-amber-500">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Terlambat</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Selesai</span>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-amber-600 tracking-tight">{{ $late }}</span>
                <span class="text-[11px] text-slate-400 block mt-0.5">Lewat Tenggat</span>
            </div>
        </div>

        {{-- OVERDUE --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between border-l-4 border-l-rose-600">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Overdue</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Eskalasi</span>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-rose-600 tracking-tight">{{ $overdue }}</span>
                <span class="text-[11px] text-slate-400 block mt-0.5">Melewati Deadline</span>
            </div>
        </div>

    </div>

    {{-- FILTER & GRAFIK COMPLIANCE SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- PANEL FILTER INTERAKTIF (2 KOLOM) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-6">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-blue-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.447.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                        Pusat Penyaringan Parameter Monitoring
                    </h2>
                    <span class="text-xs font-semibold text-slate-400">Multi-Parametric Filter</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- 1. FILTER BIDANG --}}
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Sektor / Bidang</label>
                        <select wire:model="bidang_id" class="w-full bg-slate-50/70 border border-slate-300/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                            <option value="">Semua Sektor / Bidang</option>
                            @foreach($bidangs as $bidang)
                                <option value="{{ $bidang->id }}">{{ $bidang->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. FILTER PENANGGUNG JAWAB (SKLO) --}}
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Penanggung Jawab SKLO</label>
                        <select wire:model="selected_jabatan_id" class="w-full bg-slate-50/70 border border-slate-300/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                            <option value="">Semua Penanggung Jawab</option>
                            @if(isset($skloJabatans) && count($skloJabatans) > 0)
                                @foreach($skloJabatans as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- 3. FILTER KEPATUHAN --}}
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Status Kepatuhan</label>
                        <select wire:model="status_kepatuhan" class="w-full bg-slate-50/70 border border-slate-300/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                            <option value="all">Semua Status Kepatuhan</option>
                            <option value="on_track">Belum Selesai (On Track)</option>
                            <option value="on_time">Selesai Tepat Waktu</option>
                            <option value="late">Selesai Terlambat</option>
                            <option value="overdue">Overdue / Melewati Deadline</option>
                        </select>
                    </div>

                    {{-- 4. FILTER PERIODE DEADLINE MULAI --}}
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Periode Deadline Mulai</label>
                        <input 
                            type="date" 
                            wire:model="start_date" 
                            class="w-full bg-slate-50/70 border border-slate-300/80 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"
                        >
                    </div>

                    {{-- 5. FILTER PERIODE DEADLINE SAMPAI --}}
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Periode Deadline Sampai</label>
                        <input 
                            type="date" 
                            wire:model="end_date" 
                            class="w-full bg-slate-50/70 border border-slate-300/80 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"
                        >
                    </div>

                </div>

                {{-- TOMBOL TERAPKAN & RESET FILTER --}}
                <div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-4">
                    <div class="text-xs">
                        @if($applied_bidang_id || $applied_selected_jabatan_id || $applied_status_kepatuhan !== 'all' || $applied_start_date || $applied_end_date)
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-900 font-bold rounded-lg border border-amber-200 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-600 animate-ping"></span>
                                Filter Sedang Diterapkan
                            </span>
                        @else
                            <span class="text-slate-400 font-medium">Belum ada filter diterapkan.</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <button 
                            type="button" 
                            wire:click="resetFilter" 
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer"
                        >
                            Reset Filter
                        </button>
                        <button 
                            type="button" 
                            wire:click="applyFilter" 
                            class="px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Terapkan Filter
                        </button>
                    </div>
                </div>

            </div>

            {{-- WORKFLOW STATUS PILLS (OUTPUT ORIENTED) --}}
            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-blue-50/60 p-3.5 rounded-xl border border-blue-100/80 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-blue-800 uppercase tracking-wider">Opened (0%)</span>
                        <span class="text-xl font-black text-blue-950 mt-0.5 block">{{ $opened }}</span>
                    </div>
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                </div>

                <div class="bg-amber-50/60 p-3.5 rounded-xl border border-amber-100/80 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-amber-800 uppercase tracking-wider">In Progress (1-99%)</span>
                        <span class="text-xl font-black text-amber-950 mt-0.5 block">{{ $working }}</span>
                    </div>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                </div>

                <div class="bg-emerald-50/60 p-3.5 rounded-xl border border-emerald-100/80 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Closed (100% Selesai)</span>
                        <span class="text-xl font-black text-emerald-950 mt-0.5 block">{{ $closed ?? $approved }}</span>
                    </div>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>
            </div>
        </div>

        {{-- DOUGHNUT CHART KEPATUHAN --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-base font-bold text-blue-950">Proporsi Kepatuhan</h2>
                <span class="text-[11px] font-bold text-blue-800 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">Real-time Ratio</span>
            </div>

            <div wire:ignore class="h-56 relative my-auto">
                <canvas id="complianceChart"></canvas>
            </div>
        </div>

    </div>

    {{-- DAFTAR MONITORING MATRIKS TINDAK LANJUT --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-blue-950">
                    Daftar Rincian Matriks Tindak Lanjut
                </h2>
                <p class="text-xs text-slate-500 font-medium">
                    Menampilkan {{ count($mtls) }} matriks berdasarkan kriteria penyaringan
                </p>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($mtls as $mtl)
                @php
                    $calcProgress = $mtl->calculated_progress;
                    $statusKepatuhan = $mtl->computed_compliance_status ?? $mtl->compliance_status;
                    
                    // Prioritaskan unit dari Penanggung Jawab SKLO agar unit import lama yang keliru tidak ikut tampil
                    $assignedUnits = $mtl->assignments
                        ->map(fn($a) => $a->jabatan?->unit?->nama_unit ?? $a->jabatan?->unit_nama)
                        ->filter();

                    $displayUnits = $assignedUnits->isNotEmpty()
                        ? $assignedUnits->unique()->join(', ')
                        : ($mtl->units->isNotEmpty() ? $mtl->units->pluck('nama_unit')->filter()->unique()->join(', ') : '-');
                @endphp
                <div class="p-6 hover:bg-slate-50/80 transition flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    
                    {{-- INFORMASI UTAMA MATRIKS --}}
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 bg-blue-950 text-white rounded-lg text-xs font-mono font-bold tracking-wide">
                                {{ $mtl->nomor_mtl }}
                            </span>

                            {{-- BADGE KEPATUHAN --}}
                            @if($statusKepatuhan == 'on_track')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    • On Track
                                </span>
                            @elseif($statusKepatuhan == 'on_time')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ✓ Selesai Tepat Waktu
                                </span>
                            @elseif($statusKepatuhan == 'late')
                                @php
                                    $deadline = $mtl->deadline_penyelesaian ? \Carbon\Carbon::parse($mtl->deadline_penyelesaian)->startOfDay() : null;
                                    $completionDate = $mtl->actual_completion_date ? $mtl->actual_completion_date->startOfDay() : \Carbon\Carbon::today();
                                    $daysLate = ($deadline && $completionDate->gt($deadline)) ? $deadline->diffInDays($completionDate) : ($mtl->days_late ?? 1);
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                    ⚠️ Selesai Terlambat (Telat {{ $daysLate }} Hari)
                                </span>
                            @elseif($statusKepatuhan == 'overdue')
                                @php
                                    $deadline = $mtl->deadline_penyelesaian ? \Carbon\Carbon::parse($mtl->deadline_penyelesaian)->startOfDay() : null;
                                    $today = \Carbon\Carbon::today();
                                    $daysOverdue = $deadline ? $deadline->diffInDays($today) : 0;
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-800 border border-rose-300">
                                    🚨 Overdue (Lewat {{ $daysOverdue }} Hari)
                                </span>
                            @endif

                            @if($mtl->deadline_status === 'warning' && $statusKepatuhan === 'on_track')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-50 text-orange-700 border border-orange-200">
                                    ⌛ H-7 Deadline
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-slate-800 leading-snug">
                            {{ $mtl->perihal }}
                        </h3>

                        {{-- METADATA --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs text-slate-600 pt-1">
                            <div>
                                <span class="text-slate-400 font-medium">Sektor/Bidang:</span>
                                <span class="font-semibold text-slate-700">{{ $displayUnits }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-medium">Penanggung Jawab:</span>
                                <span class="font-semibold text-slate-800">
                                    @if($mtl->assignments->isNotEmpty())
                                        {{ $mtl->assignments->map(fn($a) => $a->jabatan?->singkatan ?? $a->jabatan?->nama)->filter()->join(', ') }}
                                    @else
                                        <span class="text-slate-400 italic">Belum ditentukan</span>
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-medium">Tenggat Waktu:</span>
                                <span class="font-semibold text-slate-800">{{ $mtl->deadline_penyelesaian ? \Carbon\Carbon::parse($mtl->deadline_penyelesaian)->format('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- PROGRESS & AKSI --}}
                    <div class="flex items-center gap-6 lg:w-80 justify-between">
                        <div class="flex-1">
                            <div class="flex justify-between items-center text-xs font-bold mb-1.5">
                                <span class="text-slate-500 uppercase">Capaian Progress</span>
                                <span class="text-blue-900 font-extrabold text-sm">{{ $calcProgress }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden border border-slate-200/60">
                                <div class="bg-gradient-to-r from-blue-700 to-indigo-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $calcProgress }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('mtl.detail', $mtl->id) }}" class="px-4 py-2.5 bg-blue-900 hover:bg-blue-800 text-white rounded-xl text-xs font-bold transition shadow-sm whitespace-nowrap flex items-center gap-1.5">
                            Detail
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                </div>
            @empty
                <div class="p-12 text-center text-slate-400">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <p class="font-semibold text-sm">Tidak ada matriks tindak lanjut yang cocok dengan kriteria filter.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let complianceChart = null;

function renderComplianceChart() {
    const canvas = document.getElementById('complianceChart');
    if (!canvas) return;

    if (complianceChart !== null) {
        complianceChart.destroy();
        complianceChart = null;
    }

    const dataChart = [
        {{ $complianceChart['on_track'] ?? 0 }},
        {{ $complianceChart['on_time'] ?? 0 }},
        {{ $complianceChart['late'] ?? 0 }},
        {{ $complianceChart['overdue'] ?? 0 }}
    ];

    if (dataChart.every(value => value === 0)) return;

    complianceChart = new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['On Track', 'Selesai Tepat Waktu', 'Selesai Terlambat', 'Overdue'],
            datasets: [{
                data: dataChart,
                backgroundColor: ['#2563EB', '#10B981', '#F59E0B', '#E11D48'],
                borderColor: ['#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        font: { size: 11, weight: '600' }
                    }
                }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', renderComplianceChart);
document.addEventListener('livewire:navigated', renderComplianceChart);
document.addEventListener('livewire:updated', renderComplianceChart);
</script>