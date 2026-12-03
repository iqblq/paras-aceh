<div class="min-h-screen bg-slate-50/70 -m-6 p-6 md:p-8 space-y-8 font-sans text-slate-800">

    {{-- HEADER EDIT MTL --}}
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 border-b border-slate-200/80 pb-5">
        <div class="flex items-center gap-4 text-left">
            <div class="p-3 bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-2xl shadow-lg shadow-blue-900/20 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Edit Matriks Tindak Lanjut
                </h1>
                <p class="text-xs md:text-sm font-medium text-slate-500 mt-0.5">
                    Perbarui parameter data dan dokumen lampiran • {{ $matrix->nomor_mtl }}
                </p>
            </div>
        </div>

        <a href="{{ route('mtl.detail', $matrix->id) }}" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-2 self-start md:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Detail
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-2xl text-xs font-semibold shadow-xs flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- MAIN FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-800"></span>
                    Form Perubahan Data Matriks
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan data yang diubah sesuai dengan dokumen fisik Nota Dinas</p>
            </div>
        </div>

        <form wire:submit="update" class="p-6 md:p-8 space-y-6">

            {{-- NOMOR MTL & NOMOR NOTA DINAS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nomor MTL / Identitas Matriks <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="nomor_mtl" placeholder="Masukkan Nomor MTL..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                    @error('nomor_mtl') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nomor Nota Dinas</label>
                    <input type="text" wire:model="sumber_nd" placeholder="Masukkan Nomor Nota Dinas..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                    @error('sumber_nd') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- PERIHAL --}}
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Perihal Nota Dinas <span class="text-rose-500">*</span></label>
                <textarea wire:model="perihal" rows="2" placeholder="Uraikan ringkasan perihal Nota Dinas..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"></textarea>
                @error('perihal') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            {{-- URAIAN --}}
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Uraian / Ringkasan Detail</label>
                <textarea wire:model="uraian" rows="3" placeholder="Uraikan rincian penjelasan jika ada..." class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition"></textarea>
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
                    @error('deadline_penyelesaian') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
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
                        <button type="button" wire:click="addOutputField" class="text-xs font-bold text-blue-900 hover:text-blue-700 flex items-center gap-1 transition">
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
                                       placeholder="Masukkan nama output / capaian..." 
                                       class="w-full bg-slate-50/70 border border-slate-300 rounded-xl px-4 py-2 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                                
                                @if(count($target_outputs) > 1)
                                    <button type="button" 
                                            wire:click="removeOutputField({{ $index }})" 
                                            class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition shrink-0" 
                                            title="Hapus Output">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-slate-400 italic">Masing-masing output ini akan menjadi kriteria capaian terpisah pada modul detail.</p>
                </div>
            </div>

            {{-- DOKUMEN NOTA DINAS TERSIMPAN (EXISTING) --}}
            <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                <label class="block text-xs font-bold uppercase text-slate-700">
                    Dokumen Nota Dinas Tersimpan
                </label>

                @php
                    $mainDocs = isset($matrix->documents) ? $matrix->documents->where('jenis', '!=', 'bukti_output') : collect();
                @endphp

                @if($mainDocs->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($mainDocs as $doc)
                            <div class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-slate-200 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <svg class="w-4 h-4 text-blue-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <span class="truncate font-semibold text-slate-800" title="{{ $doc->nama_file }}">{{ $doc->nama_file }}</span>
                                </div>
                                <button type="button" 
                                        wire:click="deleteExistingDocument({{ $doc->id }})" 
                                        wire:confirm="Apakah Anda yakin ingin menghapus dokumen Nota Dinas ini?"
                                        class="text-rose-600 hover:text-rose-800 font-bold ml-2 text-xs px-2 py-1 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Belum ada dokumen Nota Dinas yang terikat pada MTL ini.</p>
                @endif
            </div>

            {{-- UNGGAH DOKUMEN NOTA DINAS BARU / SUSULAN --}}
            <div class="p-5 bg-blue-50/50 border border-blue-100/80 rounded-2xl space-y-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-blue-950 mb-1">
                        Unggah Dokumen Nota Dinas Baru (PDF, Excel, Word, JPG, PNG)
                    </label>
                    <p class="text-[11px] text-slate-500">Pilih berkas jika ingin menambahkan dokumen Nota Dinas utama atau berkas susulan ke dalam matriks ini (Maksimal 10 MB per berkas).</p>
                </div>

                <div class="flex items-center gap-3">
                    <input type="file" 
                           wire:model="new_attachments" 
                           multiple 
                           accept=".pdf,.xlsx,.xls,.doc,.docx,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-900 file:text-white hover:file:bg-blue-800 border border-slate-200 bg-white rounded-xl cursor-pointer"
                    >
                </div>

                <div wire:loading wire:target="new_attachments" class="text-xs text-blue-800 font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                    Sedang memproses unggahan Nota Dinas...
                </div>

                @if(!empty($new_attachments))
                    <div class="pt-2 border-t border-blue-100/80">
                        <p class="text-[11px] font-bold uppercase text-slate-500 mb-2">Berkas Nota Dinas baru yang akan ditambahkan:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($new_attachments as $idx => $file)
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg border border-slate-200 text-xs">
                                    <span class="truncate font-semibold text-slate-700">{{ $file->getClientOriginalName() }}</span>
                                    <button type="button" wire:click="removeNewAttachment({{ $idx }})" class="text-rose-500 hover:text-rose-700 font-bold ml-2 text-xs">
                                        ✕
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- SUBMIT BUTTONS --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('mtl.detail', $matrix->id) }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-900/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>