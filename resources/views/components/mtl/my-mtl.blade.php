<div class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800">

    {{-- HEADER MTL SAYA (ELEGANT & RATA KIRI) --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Matriks Tindak Lanjut Saya
                </h1>
                <p class="text-xs md:text-sm font-medium text-slate-500 mt-0.5">
                    Daftar penugasan dan monitoring progress individu • Kanwil DJPb Provinsi Aceh
                </p>
            </div>
        </div>
    </div>

    {{-- LIST PENUGASAN MTL --}}
    <div class="space-y-4">
        @forelse($assignments as $assignment)
            {{-- Mengabaikan atau menampilkan fallback jika data matrix bernilai null --}}
            @if($assignment->matrix)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4 hover:border-blue-300 transition">
                    
                    {{-- HEADER CARD: NOMOR MTL & STATUS --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-slate-900 text-white rounded-lg font-mono font-bold text-xs tracking-wide">
                                {{ $assignment->matrix?->nomor_mtl ?? 'Nomor MTL Tidak Ditemukan' }}
                            </span>

                            @if($assignment->matrix?->deadline_status === 'warning')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    ⚠️ H-7 Deadline
                                </span>
                            @elseif($assignment->matrix?->deadline_status === 'overdue')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    🚨 Overdue
                                </span>
                            @endif
                        </div>

                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                            @if(in_array($assignment->status, ['assigned', 'working'])) bg-amber-100 text-amber-800
                            @elseif($assignment->status === 'submitted') bg-purple-100 text-purple-800
                            @elseif(in_array($assignment->status, ['approved', 'closed'])) bg-emerald-100 text-emerald-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            STATUS: {{ $assignment->status }}
                        </span>
                    </div>

                    {{-- PERIHAL --}}
                    <div>
                        <h3 class="text-base font-bold text-slate-800 leading-snug">
                            {{ $assignment->matrix?->perihal ?? 'Perihal tidak ditemukan.' }}
                        </h3>
                    </div>

                    {{-- DETAIL TINDAK LANJUT & OUTPUT TARGET --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-1">
                        <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-100 space-y-1">
                            <span class="font-bold uppercase text-slate-400 block text-[10px]">Rencana Tindak Lanjut:</span>
                            <p class="text-slate-700 font-medium leading-relaxed">
                                {{ $assignment->tindak_lanjut ?: '-' }}
                            </p>
                        </div>

                        <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-100 space-y-1">
                            <span class="font-bold uppercase text-slate-400 block text-[10px]">Target Output / Capaian:</span>
                            <p class="text-slate-700 font-medium leading-relaxed">
                                {{ $assignment->output_target ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- KOMPONEN UPDATE PROGRESS LIVEWIRE --}}
                    @if(in_array($assignment->status, ['assigned', 'working']))
                        <div class="pt-3 border-t border-slate-100">
                            @livewire(
                                'mtl.update-progress',
                                [
                                    'assignmentId' => $assignment->id
                                ],
                                key('update-progress-'.$assignment->id)
                            )
                        </div>
                    @endif

                </div>
            @endif
        @empty
            <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400 shadow-xs">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 002-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="font-bold text-sm text-slate-600">Belum ada penugasan MTL.</p>
                <p class="text-xs text-slate-400 mt-0.5">Tugas MTL yang ditujukan kepada Anda akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

</div>