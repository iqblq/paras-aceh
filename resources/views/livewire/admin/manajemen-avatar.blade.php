<div>
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Manajemen Avatar</h1>
            <p class="mt-0.5 text-sm text-slate-500">Template avatar yang tersedia untuk dipilih user saat login pertama.</p>
        </div>
        <button wire:click="$set('showForm', true)"
            class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Avatar
        </button>
    </div>

    {{-- Avatar Laki-laki --}}
    <div class="mb-6">
        <h2 class="mb-3 text-sm font-semibold text-slate-600">Laki-laki ({{ $avatarLaki->count() }})</h2>
        <div class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8">
            @foreach ($avatarLaki as $avatar)
                <x-avatar-card :avatar="$avatar" />
            @endforeach
            @if ($avatarLaki->isEmpty())
                <p class="col-span-full text-sm text-slate-400 italic">Belum ada avatar laki-laki.</p>
            @endif
        </div>
    </div>

    {{-- Avatar Perempuan --}}
    <div class="mb-6">
        <h2 class="mb-3 text-sm font-semibold text-slate-600">Perempuan ({{ $avatarPerempuan->count() }})</h2>
        <div class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8">
            @foreach ($avatarPerempuan as $avatar)
                <x-avatar-card :avatar="$avatar" />
            @endforeach
            @if ($avatarPerempuan->isEmpty())
                <p class="col-span-full text-sm text-slate-400 italic">Belum ada avatar perempuan.</p>
            @endif
        </div>
    </div>

    {{-- ── Modal Tambah Avatar ───────────────────────────────────── --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-5 text-base font-semibold text-slate-800">Tambah Avatar Baru</h3>

                <div class="space-y-4">
                    {{-- Upload file --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">File Gambar</label>
                        <input wire:model="file" type="file" accept=".jpg,.jpeg,.png,.svg"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-slate-400">JPG, PNG, atau SVG. Maks 512 KB.</p>
                        @error('file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        @if ($file)
                            <img src="{{ $file->temporaryUrl() }}" class="mt-2 h-16 w-16 rounded-full object-cover border border-slate-200">
                        @endif
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Gender</label>
                        <div class="flex gap-4">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                                <input wire:model="gender" type="radio" value="laki" class="text-blue-600"> Laki-laki
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                                <input wire:model="gender" type="radio" value="perempuan" class="text-blue-600"> Perempuan
                            </label>
                        </div>
                    </div>

                    {{-- Siluet toggle --}}
                    <div class="flex items-center gap-3">
                        <input wire:model.live="isSilhouette" type="checkbox" id="isSilhouette"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600">
                        <label for="isSilhouette" class="text-sm text-slate-700">Ini adalah avatar siluet (tanpa kelompok umur)</label>
                    </div>

                    {{-- Kelompok umur --}}
                    @if (! $isSilhouette)
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Usia Min</label>
                                <input wire:model="umurMin" type="number" min="1" max="99" placeholder="20"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                        {{ $errors->has('umurMin') ? 'border-red-400' : '' }}">
                                @error('umurMin') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Usia Maks</label>
                                <input wire:model="umurMax" type="number" min="1" max="99" placeholder="30"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                        {{ $errors->has('umurMax') ? 'border-red-400' : '' }}">
                                @error('umurMax') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('showForm', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="simpan" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpan">Simpan</span>
                        <span wire:loading wire:target="simpan">Mengupload...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
