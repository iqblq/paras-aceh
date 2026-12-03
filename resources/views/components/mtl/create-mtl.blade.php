<div class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800">

    {{-- TOP BRANDING HEADER (RATA KIRI & ELEGAN) --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Perekaman Matriks Tindak Lanjut
                </h1>
                <p class="text-xs md:text-sm font-medium text-slate-500 mt-0.5">
                    Modul Entri Data Monitoring • Kanwil DJPb Provinsi Aceh
                </p>
            </div>
        </div>

        <a href="{{ route('mtl.index') }}" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-2 self-start md:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    {{-- BANNER IMPORT EXCEL DAMS --}}
    <div class="bg-gradient-to-r from-blue-950 via-slate-900 to-indigo-950 text-white rounded-2xl p-6 shadow-xl shadow-blue-950/10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 border border-blue-900/30 relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="space-y-1 max-w-xl z-10">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-400/20 text-blue-200 border border-blue-300/30 uppercase tracking-wider">Batch Automation</span>
                <h3 class="font-bold text-lg text-white">Import Massal Matriks dari Excel DAMS</h3>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">Punya puluhan Nota Dinas sekaligus? Unggah berkas `.csv` / `.xlsx` menggunakan format resmi untuk mengisi seluruh data secara otomatis.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto z-10">
            <button type="button" wire:click="downloadTemplate" class="px-3.5 py-2.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs rounded-xl backdrop-blur-md border border-white/20 transition flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Template
            </button>

            <input type="file" wire:model="file_excel" class="text-xs text-slate-300 border border-white/20 rounded-xl bg-white/10 p-1.5 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white cursor-pointer"/>

            <button type="button" wire:click="importExcel" wire:loading.attr="disabled" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 whitespace-nowrap cursor-pointer">
                <span wire:loading.remove wire:target="importExcel">Upload & Preview</span>
                <span wire:loading wire:target="importExcel">Memproses...</span>
            </button>
        </div>
    </div>

    {{-- MAIN INPUT FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-800"></span>
                    Formulir Perekaman Matriks Manual
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi parameter utama Nota Dinas dan penugasan penanggung jawab</p>
            </div>
            <span class="text-[11px] font-semibold text-slate-400 font-mono">MODUL DATA MONITORING</span>
        </div>

        <form wire:submit="save" class="p-6 md:p-8 space-y-6">

            {{-- NOMOR MTL & NOMOR NOTA DINAS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nomor MTL / Identitas Matriks <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="nomor_mtl" placeholder="Contoh: MTL260000008613" class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                    @error('nomor_mtl') 
                        <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> 
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nomor Nota Dinas</label>
                    <input type="text" wire:model="sumber_nd" placeholder="Masukkan Nomor Nota Dinas..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                    @error('sumber_nd') 
                        <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            {{-- PERIHAL --}}
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Perihal Nota Dinas <span class="text-rose-500">*</span></label>
                <textarea wire:model="perihal" rows="2" placeholder="Uraikan ringkasan perihal Nota Dinas..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"></textarea>
                @error('perihal') 
                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> 
                @enderror
            </div>

            {{-- TANGGAL ND & DEADLINE --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Tanggal Nota Dinas</label>
                    <input type="date" wire:model="tanggal_nd" class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Deadline Penyelesaian <span class="text-rose-500">*</span></label>
                    <input type="date" wire:model="deadline_penyelesaian" class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                    @error('deadline_penyelesaian') 
                        <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            {{-- TINDAK LANJUT & TARGET OUTPUT DINAMIS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Rencana Tindak Lanjut</label>
                    <textarea wire:model="tindak_lanjut" rows="4" placeholder="Langkah-langkah tindak lanjut yang harus dilakukan..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"></textarea>
                </div>

                {{-- IMPLEMENTASI INPUT DINAMIS TARGET OUTPUT --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase text-slate-600">Target Output / Capaian</label>
                        <button type="button" wire:click="addOutputField" class="text-xs font-bold text-blue-900 hover:text-blue-700 flex items-center gap-1 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Output
                        </button>
                    </div>

                    <div class="space-y-2">
                        @foreach($target_outputs as $index => $output)
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono font-bold text-slate-400 w-5">#{{ $index + 1 }}</span>
                                <input type="text" 
                                       wire:model="target_outputs.{{ $index }}" 
                                       placeholder="Contoh: Laporan Evaluasi / Berita Acara" 
                                       class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                                
                                @if(count($target_outputs) > 1)
                                    <button type="button" 
                                            wire:click="removeOutputField({{ $index }})" 
                                            class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition shrink-0 cursor-pointer" 
                                            title="Hapus Output">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-slate-400 italic">Masing-masing output ini akan menjadi field bukti unggah terpisah pada modul detail.</p>
                </div>
            </div>

            {{-- PENANGGUNG JAWAB SKLO --}}
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Penanggung Jawab SKLO (Bisa Pilih Lebih Dari 1 Jabatan) <span class="text-rose-500">*</span></label>
                
                <div class="border border-slate-200 rounded-2xl p-4 max-h-60 overflow-y-auto bg-slate-50/50 space-y-2">
                    @if(isset($jabatans) && count($jabatans) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach ($jabatans as $jabatan)
                                <label class="flex items-start gap-3 p-3 bg-white rounded-xl border border-slate-200/80 hover:border-blue-400 cursor-pointer transition shadow-2xs">
                                    <input type="checkbox" wire:model="target_jabatan_ids" value="{{ $jabatan->id }}" class="mt-0.5 rounded border-slate-300 text-blue-900 focus:ring-blue-800">
                                    <div class="text-xs">
                                        <p class="font-bold text-slate-800">{{ $jabatan->nama }}</p>
                                        @if(isset($jabatan->unit_nama) && $jabatan->unit_nama)
                                            <p class="text-[11px] text-slate-500">{{ $jabatan->unit_nama }}</p>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic p-2">Tidak ada jabatan SKLO aktif yang ditemukan.</p>
                    @endif
                </div>
                @error('target_jabatan_ids') 
                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> 
                @enderror
            </div>

            {{-- MULTI-FILE UPLOAD --}}
            <div class="p-5 bg-blue-50/50 border border-blue-100/80 rounded-2xl space-y-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-blue-950 mb-1">
                        Lampiran Output / Dokumen Pendukung (PDF, Excel, Word, JPG, PNG)
                    </label>
                    <p class="text-[11px] text-slate-500">Unggah berkas pendukung Nota Dinas. Dapat memilih lebih dari 2 berkas sekaligus (Maksimal 10 MB per berkas).</p>
                </div>

                <div class="flex items-center gap-3">
                    <input 
                        type="file" 
                        wire:model="attachments" 
                        multiple 
                        accept=".pdf,.xlsx,.xls,.doc,.docx,.jpg,.jpeg,.png"
                        class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-900 file:text-white hover:file:bg-blue-800 border border-slate-200 bg-white rounded-xl cursor-pointer"
                    >
                </div>

                <div wire:loading wire:target="attachments" class="text-xs text-blue-800 font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                    Sedang memproses lampiran...
                </div>

                @error('attachments.*') 
                    <span class="text-rose-500 text-xs block font-medium">{{ $message }}</span> 
                @enderror

                {{-- PRATINJAU BERKAS TERPILIH --}}
                @if(!empty($attachments))
                    <div class="pt-2 border-t border-blue-100/80">
                        <p class="text-[11px] font-bold uppercase text-slate-500 mb-2">Berkas terpilih untuk diunggah:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach ($attachments as $idx => $file)
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg border border-slate-200 text-xs">
                                    <div class="flex items-center gap-2 truncate">
                                        <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        <span class="truncate font-semibold text-slate-700">{{ $file->getClientOriginalName() }}</span>
                                    </div>
                                    <button type="button" wire:click="removeAttachment({{ $idx }})" class="text-rose-500 hover:text-rose-700 font-bold ml-2 text-xs cursor-pointer">
                                        ✕
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- SUBMIT BUTTONS --}}
            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <div class="flex items-center gap-2 text-xs text-slate-400">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Tersimpan secara aman dalam database Kanwil DJPb Aceh
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('mtl.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Matriks
                    </button>
                </div>
            </div>

        </form>
    </div>

    {{-- MODAL PREVIEW & VALIDASI DATA IMPORT --}}
    @if($showPreviewModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 space-y-5 transform transition-all border border-slate-100">
                
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-blue-950">Pratinjau & Validasi Data Import DAMS</h3>
                    <button type="button" wire:click="closePreview" class="text-slate-400 hover:text-slate-600 font-bold text-xl cursor-pointer">&times;</button>
                </div>

                {{-- STATISTIK DETEKSI --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="bg-blue-50 border border-blue-100 p-3.5 rounded-xl text-center">
                        <p class="text-xs text-blue-800 font-bold uppercase">Total Baris File</p>
                        <p class="text-2xl font-black text-blue-950 mt-1">{{ $previewSummary['total'] ?? 0 }}</p>
                    </div>
                    <div class="bg-amber-50 border border-amber-100 p-3.5 rounded-xl text-center">
                        <p class="text-xs text-amber-800 font-bold uppercase">Duplikat di Database</p>
                        <p class="text-2xl font-black text-amber-950 mt-1">{{ $previewSummary['duplicate_db'] ?? 0 }}</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-100 p-3.5 rounded-xl text-center">
                        <p class="text-xs text-purple-800 font-bold uppercase">Duplikat di File</p>
                        <p class="text-2xl font-black text-purple-950 mt-1">{{ $previewSummary['duplicate_file'] ?? 0 }}</p>
                    </div>
                </div>

                {{-- NOTIFIKASI INFO MODAL --}}
                @if(session()->has('info_modal'))
                    <div class="p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-900 rounded-r-xl text-xs font-semibold shadow-xs flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info_modal') }}</span>
                    </div>
                @endif

                {{-- PENANGANAN DUPLIKAT & TOMBOL HAPUS DUPLIKAT --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-amber-50/80 border-l-4 border-amber-500 p-4 rounded-xl">
                    <div class="text-xs text-amber-900 space-y-1">
                        @if(($previewSummary['duplicate_db'] ?? 0) > 0 || ($previewSummary['duplicate_file'] ?? 0) > 0)
                            <p class="font-bold">Perhatian: Ditemukan data duplikat!</p>
                            <div class="flex items-center gap-6 mt-2">
                                <label class="flex items-center gap-2 cursor-pointer font-semibold">
                                    <input type="radio" wire:model="duplicateOption" value="skip" class="text-amber-600 focus:ring-amber-500">
                                    <span>Abaikan / Skip Duplikat</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer font-semibold">
                                    <input type="radio" wire:model="duplicateOption" value="update" class="text-amber-600 focus:ring-amber-500">
                                    <span>Perbarui Data Lama (Update)</span>
                                </label>
                            </div>
                        @else
                            <p class="font-bold text-emerald-800">✓ Seluruh baris data valid dan siap diimpor ke database.</p>
                        @endif
                    </div>

                    {{-- TOMBOL HAPUS SELURUH DUPLIKAT --}}
                    @if(($previewSummary['duplicate_db'] ?? 0) > 0 || ($previewSummary['duplicate_file'] ?? 0) > 0)
                        <button 
                            type="button" 
                            wire:click="removeAllDuplicates"
                            wire:loading.attr="disabled"
                            class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 whitespace-nowrap cursor-pointer shrink-0"
                            title="Keluarkan seluruh baris duplikat dari tabel pratinjau"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Hapus Seluruh Duplikat</span>
                        </button>
                    @endif
                </div>

                {{-- TABEL PRATINJAU --}}
                <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 font-bold sticky top-0 border-b border-slate-200">
                            <tr>
                                <th class="p-3 border-r">#</th>
                                <th class="p-3 border-r">Nomor ND/MTL</th>
                                <th class="p-3 border-r">Perihal</th>
                                <th class="p-3 border-r">Deadline</th>
                                <th class="p-3">Status Validasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @if(isset($previewRows) && is_array($previewRows) && count($previewRows) > 0)
                                @foreach ($previewRows as $r)
                                    @php
                                        $isDupDb = !empty($r['is_duplicate_db']) || ($r['status_validasi'] ?? '') === 'Duplikat di Database' || ($r['status'] ?? '') === 'Duplikat di Database';
                                        $isDupFile = !empty($r['is_duplicate_file']) || ($r['status_validasi'] ?? '') === 'Duplikat di File' || ($r['status'] ?? '') === 'Duplikat di File' || ($r['status'] ?? '') === 'Duplikat File';
                                    @endphp
                                    <tr class="{{ $isDupDb ? 'bg-amber-50/60' : ($isDupFile ? 'bg-purple-50/60' : 'hover:bg-slate-50') }}">
                                        <td class="p-3 border-r text-slate-500 font-mono">{{ $r['row_num'] ?? $loop->iteration }}</td>
                                        <td class="p-3 border-r font-bold text-slate-800">{{ $r['nomor_mtl'] ?? $r['nomor_nd'] ?? '-' }}</td>
                                        <td class="p-3 border-r text-slate-600 max-w-xs truncate">{{ $r['perihal'] ?? '-' }}</td>
                                        <td class="p-3 border-r text-slate-600 whitespace-nowrap font-mono">{{ $r['deadline_penyelesaian'] ?? $r['deadline'] ?? '-' }}</td>
                                        <td class="p-3 whitespace-nowrap">
                                            @if($isDupDb)
                                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-bold text-[10px]">Duplikat DB</span>
                                            @elseif($isDupFile)
                                                <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded-full font-bold text-[10px]">Duplikat File</span>
                                            @else
                                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-bold text-[10px]">Valid / Baru</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-slate-400 font-bold">Tidak ada data pratinjau.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                    <button type="button" wire:click="closePreview" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="confirmImport" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                        <span>Konfirmasi & Simpan Ke Database</span>
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>