<div class="space-y-5">
    {{-- MODAL HEADER --}}
    <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
        <div class="p-2.5 bg-blue-100 text-blue-900 rounded-xl shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
        </div>
        <div>
            <h3 class="text-base font-bold text-slate-900">Tambah Penugasan MTL</h3>
            <p class="text-xs text-slate-500">Pilih jabatan penanggung jawab yang akan ditugaskan.</p>
        </div>
    </div>

    <form wire:submit="save" class="space-y-4">
        {{-- PILIH JABATAN PENANGGUNG JAWAB --}}
        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">
                Target Jabatan / Penanggung Jawab <span class="text-rose-500">*</span>
            </label>
            <select wire:model="jabatan_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-800 focus:border-blue-800 transition">
                <option value="">-- Pilih Jabatan --</option>
                @foreach($availableJabatans as $jabatan)
                    <option value="{{ $jabatan->id }}">
                        {{ $jabatan->nama }} @if($jabatan->unit_nama) ({{ $jabatan->unit_nama }}) @endif
                    </option>
                @endforeach
            </select>
            @error('jabatan_id')
                <span class="text-rose-500 text-[11px] block mt-1 font-medium">{{ $message }}</span>
            @enderror
        </div>

        {{-- BUTTONS --}}
        <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
            <button type="button" @click="$dispatch('close-modal')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                Batal
            </button>
            <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-900/20 transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Penugasan
            </button>
        </div>
    </form>
</div>