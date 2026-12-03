<div>
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Slide Halaman Login</h1>
            <p class="mt-0.5 text-sm text-slate-500">Gambar yang ditampilkan di panel kanan halaman login. Diurutkan dari atas ke bawah.</p>
        </div>
        <button wire:click="$set('showForm', true)"
            class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Slide
        </button>
    </div>

    {{-- Info --}}
    <div class="mb-5 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-700">
        <span class="font-medium">Tips:</span> Gunakan gambar portrait atau landscape. Format JPG/PNG, maks 2 MB. Slide aktif akan tampil bergantian setiap 5 detik.
    </div>

    {{-- Daftar slide --}}
    <div class="space-y-3">
        @forelse ($slides as $i => $slide)
            <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

                {{-- Thumbnail --}}
                <div class="h-20 w-32 shrink-0 overflow-hidden rounded-lg bg-slate-100 border border-slate-200">
                    <img src="{{ asset('images/slides/' . $slide->gambar) }}"
                        alt="{{ $slide->judul ?? 'Slide' }}"
                        class="h-full w-full object-cover">
                </div>

                {{-- Info --}}
                <div class="min-w-0 flex-1">
                    <p class="truncate font-medium text-slate-800">
                        {{ $slide->judul ?: 'Tanpa judul' }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-400">Urutan ke-{{ $i + 1 }}</p>
                </div>

                {{-- Kontrol --}}
                <div class="flex shrink-0 items-center gap-3">

                    {{-- Toggle aktif --}}
                    <div class="flex items-center gap-2">
                        <button wire:click="toggleActive({{ $slide->id }})"
                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors
                                {{ $slide->is_active ? 'bg-green-500' : 'bg-slate-300' }}">
                            <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transition-transform
                                {{ $slide->is_active ? 'translate-x-4' : 'translate-x-0.5' }}"></span>
                        </button>
                        <span class="text-xs {{ $slide->is_active ? 'text-green-600 font-medium' : 'text-slate-400' }}">
                            {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    {{-- Pemisah --}}
                    <div class="h-5 w-px bg-slate-200"></div>

                    {{-- Urutan naik --}}
                    <button wire:click="naikUrutan({{ $slide->id }})"
                        @disabled($i === 0)
                        class="rounded-lg border border-slate-200 p-1.5 text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed"
                        title="Pindah ke atas">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                        </svg>
                    </button>

                    {{-- Urutan turun --}}
                    <button wire:click="turunUrutan({{ $slide->id }})"
                        @disabled($i === count($slides) - 1)
                        class="rounded-lg border border-slate-200 p-1.5 text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed"
                        title="Pindah ke bawah">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Pemisah --}}
                    <div class="h-5 w-px bg-slate-200"></div>

                    {{-- Hapus --}}
                    <button wire:click="$set('confirmDeleteId', {{ $slide->id }})"
                        class="rounded-lg border border-red-200 p-1.5 text-red-500 transition hover:bg-red-50"
                        title="Hapus slide">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="rounded-xl border-2 border-dashed border-slate-200 px-6 py-14 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100">
                    <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="font-medium text-slate-600">Belum ada slide</p>
                <p class="mt-1 text-sm text-slate-400">Tambahkan gambar untuk ditampilkan di halaman login.</p>
            </div>
        @endforelse
    </div>

    {{-- ── Modal Konfirmasi Hapus ────────────────────────────────────── --}}
    @if ($confirmDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('confirmDeleteId', null)"></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <p class="font-semibold text-slate-800">Hapus slide ini?</p>
                <p class="mt-1 text-sm text-slate-500">Gambar akan dihapus secara permanen dan tidak bisa dipulihkan.</p>
                <div class="mt-5 flex gap-3">
                    <button wire:click="$set('confirmDeleteId', null)"
                        class="flex-1 rounded-lg border border-slate-200 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="hapus({{ $confirmDeleteId }})" wire:loading.attr="disabled"
                        class="flex-1 rounded-lg bg-red-600 py-2 text-sm font-medium text-white transition hover:bg-red-700 disabled:opacity-60">
                        <span wire:loading.remove wire:target="hapus({{ $confirmDeleteId }})">Hapus</span>
                        <span wire:loading wire:target="hapus({{ $confirmDeleteId }})">Menghapus...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal Tambah Slide ────────────────────────────────────────── --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-5 text-base font-semibold text-slate-800">Tambah Slide Baru</h3>

                <div class="space-y-4">

                    {{-- Upload gambar --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Gambar</label>
                        <input wire:model="file" type="file" accept=".jpg,.jpeg,.png"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                                file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1
                                file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-slate-400">JPG atau PNG. Maks 2 MB.</p>
                        @error('file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        @if ($file)
                            <div class="mt-2 overflow-hidden rounded-lg border border-slate-200">
                                <img src="{{ $file->temporaryUrl() }}" class="h-32 w-full object-cover">
                            </div>
                        @endif

                        <div wire:loading wire:target="file" class="mt-2 text-xs text-blue-600">
                            Mengupload...
                        </div>
                    </div>

                    {{-- Judul (opsional) --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">
                            Judul / Keterangan
                            <span class="font-normal text-slate-400">(opsional — tampil sebagai teks di bawah gambar)</span>
                        </label>
                        <input wire:model="judul" type="text" maxlength="100"
                            placeholder="Contoh: Selamat datang di SI-PANTAS"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent
                                {{ $errors->has('judul') ? 'border-red-400' : '' }}">
                        @error('judul') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('showForm', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="simpan" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpan">Simpan</span>
                        <span wire:loading wire:target="simpan">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
