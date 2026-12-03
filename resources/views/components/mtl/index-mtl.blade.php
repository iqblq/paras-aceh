<div class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800">

    {{-- HEADER KELOLA MTL --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3.5 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 002-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Matriks Tindak Lanjut
                </h1>
                <p class="text-xs md:text-sm font-medium text-slate-500 mt-0.5">
                    Daftar monitoring tindak lanjut • Kanwil DJPb Provinsi Aceh
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 self-start md:self-auto">
            {{-- TOMBOL EKSPOR DATA --}}
            <button 
                type="button" 
                wire:click="exportData" 
                wire:loading.attr="disabled"
                class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer disabled:opacity-50"
            >
                <svg wire:loading.remove wire:target="exportData" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <svg wire:loading wire:target="exportData" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="exportData">Ekspor Data</span>
                <span wire:loading wire:target="exportData">Mengunduh...</span>
            </button>

            @if(auth()->user()->canCreateMtl())
                <a href="{{ route('mtl.create') }}" class="px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah MTL
                </a>
            @endif
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES & INFO FILTER --}}
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 rounded-r-2xl text-xs font-semibold shadow-xs flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('info_filter'))
        <div class="p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-900 rounded-r-xl text-xs font-semibold shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info_filter') }}</span>
        </div>
    @endif

    {{-- BARIS MULTI-FILTER DENGAN TOMBOL TERAPKAN & RESET --}}
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            
            {{-- 1. SEARCH --}}
            <div class="relative lg:col-span-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input 
                    type="text" 
                    wire:model="search" 
                    placeholder="Nomor MTL / Perihal..." 
                    class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-900 transition"
                >
            </div>

            {{-- 2. FILTER BIDANG --}}
            <div>
                <select 
                    wire:model="selected_unit_id" 
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-900 transition"
                >
                    <option value="">-- Semua Bidang/Unit --</option>
                    @if(isset($units) && count($units) > 0)
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            {{-- 3. FILTER PENANGGUNG JAWAB --}}
            <div>
                <select 
                    wire:model="selected_jabatan_id" 
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-900 transition"
                >
                    <option value="">-- Semua Penanggung Jawab --</option>
                    @if(isset($skloJabatans) && count($skloJabatans) > 0)
                        @foreach($skloJabatans as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            {{-- 4. PERIODE DEADLINE: MULAI --}}
            <div>
                <input 
                    type="date" 
                    wire:model="start_date" 
                    title="Deadline Mulai"
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-900 transition"
                >
            </div>

            {{-- 5. PERIODE DEADLINE: SAMPAI --}}
            <div>
                <input 
                    type="date" 
                    wire:model="end_date" 
                    title="Deadline Sampai"
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-900 transition"
                >
            </div>

        </div>

        {{-- BARIS ACTION BUTTONS DAN INDIKATOR AKTIF --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <div class="flex items-center gap-2 text-xs">
                @if($applied_search || $applied_unit_id || $applied_jabatan_id || $applied_start_date || $applied_end_date)
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-900 font-bold rounded-lg border border-amber-200 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-amber-600 animate-ping"></span>
                        Filter Sedang Aktif
                    </span>
                @else
                    <span class="text-slate-400 font-medium">Belum ada filter diterapkan.</span>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button 
                    type="button" 
                    wire:click="resetFilter" 
                    class="w-1/2 sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer"
                >
                    Reset Filter
                </button>

                <button 
                    type="button" 
                    wire:click="applyFilter" 
                    class="w-1/2 sm:w-auto px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center justify-center gap-1.5 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Terapkan Filter
                </button>
            </div>
        </div>
    </div>

    {{-- TABEL DATA MTL --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-white font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="p-4 pl-6 border-b border-slate-800">Nomor MTL</th>
                        <th class="p-4 border-b border-slate-800">Perihal</th>
                        <th class="p-4 border-b border-slate-800">Penanggung Jawab</th>
                        <th class="p-4 border-b border-slate-800 text-center">Deadline</th>
                        <th class="p-4 border-b border-slate-800 text-center">Kondisi</th>
                        <th class="p-4 border-b border-slate-800 text-center">Progress</th>
                        <th class="p-4 border-b border-slate-800 text-center">Status</th>
                        <th class="p-4 pr-6 border-b border-slate-800 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($matrices as $matrix)
                        @php
                            $realProgress = $matrix->calculated_progress;
                            $isClosed = $matrix->status === 'closed' || $realProgress >= 100;
                            $daysLate = $matrix->days_late ?? 0;
                        @endphp
                        <tr class="hover:bg-blue-50/40 transition">
                            
                            {{-- NOMOR MTL --}}
                            <td class="p-4 pl-6 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-800 rounded-lg font-mono font-bold border border-slate-200/80">
                                    {{ $matrix->nomor_mtl }}
                                </span>
                            </td>

                            {{-- PERIHAL --}}
                            <td class="p-4 max-w-xs">
                                <p class="font-bold text-slate-800 line-clamp-2 leading-relaxed" title="{{ $matrix->perihal }}">
                                    {{ $matrix->perihal }}
                                </p>
                            </td>

                            {{-- PENANGGUNG JAWAB --}}
                            <td class="p-4">
                                @forelse($matrix->assignments as $assignment)
                                    <span class="font-semibold text-slate-700 block">
                                        {{ $assignment->jabatan?->singkatan ?? $assignment->jabatan?->nama ?? '-' }}
                                    </span>
                                @empty
                                    <span class="text-slate-400 italic">Belum ditentukan</span>
                                @endforelse
                            </td>

                            {{-- DEADLINE --}}
                            <td class="p-4 text-center font-mono font-semibold text-slate-600 whitespace-nowrap">
                                {{ $matrix->deadline_penyelesaian ? \Carbon\Carbon::parse($matrix->deadline_penyelesaian)->format('d-m-Y') : '-' }}
                            </td>

                            {{-- KONDISI / BADGE LOGIKA DEADLINE & KEPATUHAN WAKTU --}}
                            <td class="p-4 text-center whitespace-nowrap">
                                @php
                                    $deadline = $matrix->deadline_penyelesaian ? \Carbon\Carbon::parse($matrix->deadline_penyelesaian)->startOfDay() : null;
                                    $today = \Carbon\Carbon::today();
                                    $diffInDays = $deadline ? $today->diffInDays($deadline, false) : null;
                                @endphp

                                @if($isClosed)
                                    @if($daysLate > 0)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-100 text-amber-900 border border-amber-300 inline-flex items-center gap-1">
                                            ⚠️ Selesai Terlambat ({{ $daysLate }} Hr)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-900 border border-emerald-300 inline-flex items-center gap-1">
                                            ✓ Selesai Tepat Waktu
                                        </span>
                                    @endif
                                @elseif(!is_null($diffInDays))
                                    @if($diffInDays < 0)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-100 text-rose-900 border border-rose-300 inline-flex items-center gap-1">
                                            🚨 Overdue (Lewat {{ abs($diffInDays) }} Hr)
                                        </span>
                                    @elseif($diffInDays == 0)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-200 text-rose-950 border border-rose-400 inline-flex items-center gap-1 animate-pulse">
                                            ⚠️ H-0 (Deadline Hari Ini!)
                                        </span>
                                    @elseif($diffInDays <= 7)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-100 text-amber-900 border border-amber-300 inline-flex items-center gap-1">
                                            ⌛ H-{{ $diffInDays }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-300 inline-flex items-center gap-1">
                                            ⏳ H-{{ $diffInDays }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400 font-bold text-xs">-</span>
                                @endif
                            </td>

                            {{-- PROGRESS --}}
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden border border-slate-200">
                                        <div class="bg-blue-800 h-1.5 rounded-full transition-all duration-300" style="width: {{ $realProgress }}%"></div>
                                    </div>
                                    <span class="font-extrabold text-blue-950 font-mono">{{ $realProgress }} %</span>
                                </div>
                            </td>

                            {{-- STATUS WORKFLOW --}}
                            <td class="p-4 text-center whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                    @if($isClosed) bg-emerald-100 text-emerald-800
                                    @elseif($matrix->status === 'opened') bg-blue-100 text-blue-800
                                    @else bg-slate-100 text-slate-700
                                    @endif">
                                    {{ $isClosed ? 'CLOSED' : $matrix->status }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="p-4 pr-6 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('mtl.detail', $matrix->id) }}" class="px-3 py-1.5 bg-blue-900 hover:bg-blue-800 text-white rounded-lg font-bold text-[11px] transition shadow-2xs">
                                        Lihat Detail
                                    </a>

                                    @if(auth()->user()->canManageMtl())
                                        <button 
                                            type="button" 
                                            wire:click="deleteMtl({{ $matrix->id }})" 
                                            wire:confirm="Apakah Anda yakin ingin menghapus MTL Nomor '{{ $matrix->nomor_mtl }}'? Data akan dicatat pada Log Aktivitas."
                                            class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg font-bold text-[11px] transition flex items-center gap-1 cursor-pointer"
                                            title="Hapus MTL"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="font-bold text-sm text-slate-600">Tidak ada data MTL yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>