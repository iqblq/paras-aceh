<div 
    class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800"
    wire:key="detail-mtl-{{ $matrix->id }}"
>
    {{-- NOTIFIKASI SUKSES & ERROR --}}
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 rounded-r-2xl text-sm font-bold shadow-xs flex items-center gap-3">
            <svg class="w-6 h-6 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- HEADER KELOLA DETAIL --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3.5 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Detail Matriks Tindak Lanjut
                </h1>
                <p class="text-sm md:text-base font-extrabold text-blue-900 font-mono mt-1">
                    {{ $matrix->nomor_mtl }}
                </p>
            </div>
        </div>

        @if(auth()->user()->canManageMtl())
            <a href="{{ route('mtl.edit', $matrix->id) }}" class="px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-extrabold text-sm rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-2 self-start md:self-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit MTL
            </a>
        @endif
    </div>

    {{-- CARD INFORMASI UTAMA MTL --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 md:p-8 space-y-6">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-slate-900 leading-snug">
                {{ $matrix->perihal }}
            </h2>

            <div class="mt-3 flex items-center gap-3 text-sm font-bold text-slate-600">
                <span>Sumber ND: <strong class="text-slate-900 uppercase bg-slate-100 px-3 py-1 rounded-lg border border-slate-200">{{ $matrix->sumber_nd ?: '-' }}</strong></span>
            </div>

            @if($matrix->uraian)
                <p class="mt-4 text-sm text-slate-700 font-medium leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                    <span class="font-bold text-slate-500 text-xs uppercase block mb-1">Uraian / Ringkasan:</span>
                    {{ $matrix->uraian }}
                </p>
            @endif
        </div>

        <div class="pt-6 border-t border-slate-200/80 space-y-4">
            <h3 class="font-extrabold text-sm uppercase tracking-wider text-blue-950 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-800"></span>
                Informasi Tindak Lanjut & Parameter Waktu
            </h3>

            {{-- GRID PARAMETER WAKTU & STATUS KEPATUHAN --}}
            @php
                $isClosed = $matrix->status === 'closed' || $matrix->calculated_progress >= 100;
                $daysLate = $matrix->days_late ?? 0;
                $lastUpdate = $matrix->updated_at ? \Carbon\Carbon::parse($matrix->updated_at) : null;
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- TANGGAL ND --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/80 space-y-1">
                    <span class="text-xs font-bold uppercase text-slate-500 block">Tanggal ND (Penerbitan)</span>
                    <span class="text-base font-black text-slate-900 font-mono block">
                        {{ $matrix->tanggal_nd ? \Carbon\Carbon::parse($matrix->tanggal_nd)->format('d-m-Y') : '-' }}
                    </span>
                </div>

                {{-- DEADLINE --}}
                <div class="bg-amber-50/60 p-4 rounded-xl border border-amber-200/80 space-y-1">
                    <span class="text-xs font-bold uppercase text-amber-800 block">Deadline Penyelesaian</span>
                    <span class="text-base font-black text-amber-950 font-mono block">
                        {{ $matrix->deadline_penyelesaian ? \Carbon\Carbon::parse($matrix->deadline_penyelesaian)->format('d-m-Y') : '-' }}
                    </span>
                </div>

                {{-- TERAKHIR DIUPDATE --}}
                <div class="bg-blue-50/60 p-4 rounded-xl border border-blue-200/80 space-y-1">
                    <span class="text-xs font-bold uppercase text-blue-800 block">Terakhir Diupdate</span>
                    <span class="text-base font-black text-blue-950 font-mono block">
                        {{ $lastUpdate ? $lastUpdate->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') : '-' }}
                    </span>
                </div>

                {{-- STATUS KEPATUHAN WAKTU --}}
                <div class="p-4 rounded-xl border {{ $isClosed ? ($daysLate > 0 ? 'bg-amber-50 border-amber-300' : 'bg-emerald-50 border-emerald-300') : 'bg-slate-50 border-slate-200' }} space-y-1">
                    <span class="text-xs font-bold uppercase {{ $isClosed ? ($daysLate > 0 ? 'text-amber-800' : 'text-emerald-800') : 'text-slate-500' }} block">
                        Status Kepatuhan Waktu
                    </span>
                    <div>
                        @if($isClosed)
                            @if($daysLate > 0)
                                <span class="text-xs font-black text-amber-900 block">⚠️ Selesai Terlambat</span>
                                <span class="text-[11px] font-bold text-amber-700 block mt-0.5">Melewati deadline {{ $daysLate }} hari</span>
                            @else
                                <span class="text-xs font-black text-emerald-900 block">✓ Selesai Tepat Waktu</span>
                                <span class="text-[11px] font-bold text-emerald-700 block mt-0.5">Memenuhi tenggat waktu</span>
                            @endif
                        @else
                            <span class="text-xs font-bold text-slate-700 block">⏳ Dalam Proses ({{ $matrix->calculated_progress }}%)</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- DETAIL OUTPUT TARGET & UNIT TERKAIT --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                    <span class="text-xs font-bold uppercase text-slate-500 block mb-1.5">Target Output / Capaian</span>
                    
                    @php
                        $targetOutputsList = is_array($matrix->target_outputs) && !empty($matrix->target_outputs)
                            ? $matrix->target_outputs
                            : array_filter(explode(',', $matrix->output_target ?? ''));
                    @endphp

                    @if(!empty($targetOutputsList))
                        <ul class="list-disc list-inside space-y-1 text-xs font-bold text-slate-800">
                            @foreach($targetOutputsList as $outText)
                                <li>{{ trim($outText) }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs font-bold text-slate-800">-</p>
                    @endif
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                    <span class="text-xs font-bold uppercase text-slate-500 block mb-1.5">Unit Terkait</span>
                    @php
                        // Prioritaskan Unit langsung dari Penanggung Jawab SKLO yang ditugaskan
                        $unitNamesFromJabatan = $matrix->assignments
                            ->map(fn($assign) => $assign->jabatan?->unit?->nama_unit ?? $assign->jabatan?->unit_nama)
                            ->filter();

                        // Jika Penanggung Jawab SKLO sudah ada, gunakan murni unit dari SKLO tersebut.
                        // Jika belum ada penugasan SKLO, baru fallback ke unit pivot/import.
                        $allUnits = $unitNamesFromJabatan->isNotEmpty()
                            ? $unitNamesFromJabatan->unique()
                            : (isset($matrix->units) ? $matrix->units->pluck('nama_unit')->filter()->unique() : collect());
                    @endphp

                    <div class="flex flex-wrap gap-1.5">
                        @forelse($allUnits as $unitNama)
                            <span class="px-2.5 py-1 bg-blue-900 text-white font-extrabold rounded-lg text-xs shadow-2xs">
                                {{ $unitNama }}
                            </span>
                        @empty
                            <span class="text-xs font-semibold text-slate-400 italic">Belum ditentukan</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- UNGGAH BUKTI PENYELESAIAN UNTUK TIAP OUTPUT --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 md:p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    Pemenuhan Dokumen Penyelesaian Output
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Unggah berkas penyelesaian untuk tiap output (Max 10MB: PDF, Excel, Word, Gambar).</p>
            </div>
        </div>

        {{-- GRID 1 KOLOM FULL AGAR WIDE LEGA --}}
        <div class="grid grid-cols-1 gap-4">
            @forelse($targetOutputsList as $index => $outText)
                @php
                    $trimmedOut = trim($outText);
                    $fileKey = md5($trimmedOut);
                    $proofDoc = $matrix->documents->first(fn($doc) => $doc->jenis === 'bukti_output' && str_contains($doc->keterangan ?? '', $trimmedOut));
                @endphp

                <div class="p-5 bg-slate-50/80 border border-slate-200 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-blue-900 text-white rounded-lg text-xs font-mono font-bold">#{{ $index + 1 }}</span>
                            <h4 class="font-bold text-slate-900 text-sm">{{ $trimmedOut }}</h4>
                        </div>

                        @if($proofDoc)
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-900 border border-emerald-200 flex items-center gap-1">
                                ✓ Selesai (File Terunggah)
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-900 border border-amber-200">
                                Belum Diunggah
                            </span>
                        @endif
                    </div>

                    @if($proofDoc)
                        {{-- CONTAINER LEBIH WIDE DENGAN LAYOUT RESPONSIF TERANGKUT --}}
                        <div class="p-4 bg-white border border-emerald-200 rounded-xl flex flex-col md:flex-row md:items-center justify-between text-xs gap-3">
                            <div class="space-y-1">
                                <p class="font-bold text-slate-900 text-sm break-all" title="{{ $proofDoc->nama_file }}">{{ $proofDoc->nama_file }}</p>
                                <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500 font-mono">
                                    <span>{{ number_format(($proofDoc->file_size ?? 0)/1024, 1) }} KB</span>
                                    <span>•</span>
                                    <span class="font-bold text-slate-700">Tgl Realisasi Penyelesaian:</span> 
                                    <span class="font-extrabold text-blue-900 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 whitespace-nowrap">
                                        {{ !empty($proofDoc->tanggal_penyelesaian) ? \Carbon\Carbon::parse($proofDoc->tanggal_penyelesaian)->format('d-m-Y') : ($matrix->tanggal_selesai ? \Carbon\Carbon::parse($matrix->tanggal_selesai)->format('d-m-Y') : \Carbon\Carbon::parse($proofDoc->created_at)->format('d-m-Y')) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 shrink-0 self-end md:self-auto">
                                <a href="{{ asset('storage/' . $proofDoc->storage_path) }}" target="_blank" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition shadow-2xs">
                                    Lihat File
                                </a>
                                @if(auth()->user()->canManageMtl())
                                    <button 
                                        type="button" 
                                        wire:click="deleteOutputProof({{ $proofDoc->id }})" 
                                        wire:confirm="Hapus dan ganti berkas penyelesaian ini?"
                                        class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold border border-rose-200 rounded-xl text-xs transition">
                                        Ganti File
                                    </button>
                                @endif
                            </div>
                        </div>
                    @else
                        @if(auth()->user()->canManageMtl())
                            <form wire:submit.prevent="uploadOutputProof('{{ addslashes($trimmedOut) }}')" class="space-y-3 pt-2 border-t border-slate-200/80">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Tanggal Penyelesaian Output</label>
                                        <input 
                                            type="date" 
                                            wire:model="tanggal_penyelesaian_input.{{ $fileKey }}"
                                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-blue-800"
                                            title="Opsional: Isikan jika penyelesaian dilakukan di masa lalu"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Unggah Berkas Penyelesaian</label>
                                        <input 
                                            type="file" 
                                            wire:model="bukti_files.{{ $fileKey }}" 
                                            class="block w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-900 file:text-white hover:file:bg-blue-800 cursor-pointer border border-slate-300 rounded-xl bg-white"
                                        >
                                    </div>
                                </div>
                                
                                @error('bukti_files.' . $fileKey)
                                    <span class="text-rose-500 text-[11px] block font-medium">{{ $message }}</span>
                                @enderror
                                @error('tanggal_penyelesaian_input.' . $fileKey)
                                    <span class="text-rose-500 text-[11px] block font-medium">{{ $message }}</span>
                                @enderror

                                <button type="submit" wire:loading.attr="disabled" class="w-full py-2.5 bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center justify-center gap-1.5 disabled:opacity-50 cursor-pointer">
                                    <span wire:loading.remove wire:target="uploadOutputProof('{{ addslashes($trimmedOut) }}')">
                                        Kirim File Penyelesaian #{{ $index + 1 }}
                                    </span>
                                    <span wire:loading wire:target="uploadOutputProof('{{ addslashes($trimmedOut) }}')" class="flex items-center gap-1">
                                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Mengunggah...
                                    </span>
                                </button>
                            </form>
                        @else
                            <p class="text-xs text-slate-400 italic">Anda tidak memiliki hak akses untuk mengunggah berkas.</p>
                        @endif
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada target output yang ditentukan.</p>
            @endforelse
        </div>
    </div>

    {{-- DOKUMEN LAMPIRAN LAINNYA --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 md:p-8 space-y-4">
        <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            Dokumen Lampiran Nota Dinas Utama
        </h3>

        @php
            $mainDocs = $matrix->documents->where('jenis', '!=', 'bukti_output');
        @endphp

        @if($mainDocs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($mainDocs as $doc)
                    <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-300 transition">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="p-2.5 bg-blue-100 text-blue-900 rounded-xl shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="truncate text-xs">
                                <p class="font-bold text-slate-900 text-sm truncate" title="{{ $doc->nama_file }}">
                                    {{ $doc->nama_file }}
                                </p>
                                <p class="text-xs text-slate-500 font-mono mt-0.5">
                                    {{ number_format(($doc->file_size ?? 0) / 1024, 1) }} KB
                                </p>
                            </div>
                        </div>

                        <a href="{{ asset('storage/' . $doc->storage_path) }}" 
                           target="_blank" 
                           class="ml-2 px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5 shadow-2xs">
                            <span>Buka</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-5 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center">
                <p class="text-xs font-semibold text-slate-400 italic">Belum ada dokumen lampiran utama yang diunggah untuk MTL ini.</p>
            </div>
        @endif
    </div>

    {{-- DAFTAR PENUGASAN PENANGGUNG JAWAB SKLO --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 md:p-8 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-extrabold text-base text-slate-900">
                Penanggung Jawab SKLO
            </h3>

            @if(auth()->user()->canAssignMtl())
                <button
                    x-data
                    @click="$dispatch('open-assignment-modal')"
                    class="px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-900/20 transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Penugasan
                </button>
            @endif
        </div>

        <div class="space-y-3">
            @forelse($matrix->assignments as $assignment)
                <div 
                    class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs"
                    wire:key="assignment-{{ $assignment->id }}"
                >
                    <div>
                        <p class="font-bold text-slate-900 text-sm">
                            {{ $assignment->jabatan->nama ?? '-' }}
                        </p>
                        <p class="text-slate-500 font-semibold text-xs mt-0.5">
                            {{ $assignment->jabatan->unit_nama ?? $assignment->jabatan->unit?->nama_unit ?? '-' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-blue-100 text-blue-900 border border-blue-200">
                            Penanggung Jawab
                        </span>

                        @if(auth()->user()->canAssignMtl())
                            <button 
                                type="button"
                                wire:click="deleteAssignment({{ $assignment->id }})"
                                wire:confirm="Apakah Anda yakin ingin menghapus penugasan untuk {{ $assignment->jabatan->nama ?? 'jabatan ini' }}?"
                                class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition border border-rose-200/80 cursor-pointer"
                                title="Hapus Penugasan"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-slate-400 py-6 italic text-xs font-medium">
                    Belum ada penanggung jawab yang ditugaskan.
                </div>
            @endforelse
        </div>
    </div>

    {{-- MODAL TAMBAH PENUGASAN --}}
    @if(auth()->user()->canAssignMtl())
        <div
            x-data="{open:false}"
            @open-assignment-modal.window="open=true"
            @close-modal.window="open=false"
            @close-assignment-modal.window="open=false"
        >
            <div
                x-show="open"
                x-transition
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4"
                style="display:none;"
            >
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 border border-slate-200 overflow-hidden">
                    <livewire:mtl.add-assignment 
                        :matrixId="$matrix->id"
                    />
                </div>
            </div>
        </div>
    @endif
</div>