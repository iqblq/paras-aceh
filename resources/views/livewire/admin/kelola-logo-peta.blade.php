<div>

    {{-- ── Header ──────────────────────────────────────────────────── --}}
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Logo Peta</h1>
            <p class="mt-0.5 text-sm text-slate-500">Kelola gambar peta untuk logo aplikasi.</p>
        </div>
        {{-- Mode Peta Toggle --}}
        <div class="flex items-center gap-3">
            <span class="text-sm font-medium text-slate-600">Mode Peta:</span>
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1">
                <button wire:click="setModePeta('manual')"
                    class="rounded-lg px-4 py-1.5 text-sm font-medium transition
                        {{ $modePeta === 'manual' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Manual
                </button>
                <button wire:click="setModePeta('otomatis')"
                    class="rounded-lg px-4 py-1.5 text-sm font-medium transition
                        {{ $modePeta === 'otomatis' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Otomatis
                </button>
            </div>
        </div>
    </div>

    {{-- Keterangan mode --}}
    <div class="mb-5 rounded-xl border px-4 py-3 text-sm
        {{ $modePeta === 'otomatis' ? 'border-blue-200 bg-blue-50 text-blue-700' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
        @if ($modePeta === 'manual')
            <span class="font-medium">Mode Manual:</span> Semua pengguna melihat peta yang diset sebagai <span class="font-semibold">Default</span>.
        @else
            <span class="font-medium">Mode Otomatis:</span> Halaman login menggunakan peta <span class="font-semibold">Nasional</span>. Setelah login, logo menyesuaikan kantor masing-masing pengguna. Tombol "Jadikan Default" dinonaktifkan.
        @endif
    </div>

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- PETA NASIONAL --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    <div class="mb-4">
        <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-400">Peta Nasional</h2>
        @if ($nasional)
            <div class="flex items-center gap-3 rounded-xl border bg-white px-4 py-3
                {{ $nasional->is_default && $modePeta === 'manual' ? 'border-blue-300 bg-blue-50/30' : 'border-slate-200' }}">

                {{-- Preview kecil --}}
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-800 overflow-hidden">
                    <img src="{{ asset('images/' . $nasional->gambar) }}" alt=""
                        class="h-8 w-8 object-contain select-none pointer-events-none" draggable="false">
                </div>

                {{-- Nama --}}
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-slate-700 text-sm">{{ $nasional->nama }}</p>
                    <p class="text-xs text-slate-400">Digunakan sebagai peta default di halaman login saat Mode Otomatis</p>
                </div>

                {{-- Badge default (manual only) --}}
                @if ($nasional->is_default && $modePeta === 'manual')
                    <span class="shrink-0 rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700">Default</span>
                @endif

                {{-- Aksi --}}
                <div class="flex shrink-0 items-center gap-2">
                    @if ($modePeta === 'manual')
                        @if (! $nasional->is_default)
                            <button wire:click="jadikanDefault({{ $nasional->id }})"
                                class="rounded-lg border border-blue-300 px-2.5 py-1 text-[10px] font-medium text-blue-700 hover:bg-blue-50 transition">
                                Jadikan Default
                            </button>
                        @else
                            <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-[10px] font-medium text-blue-600">Sedang Aktif</span>
                        @endif
                    @else
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-medium text-slate-400 cursor-not-allowed">Otomatis</span>
                    @endif
                    <button wire:click="bukaUbah({{ $nasional->id }})"
                        class="rounded-lg border border-slate-200 px-2.5 py-1 text-[10px] font-medium text-slate-600 hover:bg-slate-50 transition">
                        Ubah
                    </button>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-400 italic">Belum ada peta nasional.</p>
        @endif
    </div>

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- PETA PROVINSI (Hierarki) --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    <div>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400">Peta Provinsi & KPPN</h2>
            <button wire:click="$set('showFormProvinsi', true)"
                class="flex items-center gap-1.5 rounded-lg bg-blue-700 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-800 transition">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Peta Provinsi
            </button>
        </div>

        @forelse ($provinsiMaps as $peta)
            <div x-data="{ open: true }" class="mb-4">

                {{-- Province row header --}}
                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 cursor-pointer hover:bg-slate-50 transition"
                     @click="open = !open">
                    {{-- Chevron --}}
                    <svg class="h-4 w-4 text-slate-400 shrink-0 transition-transform duration-200"
                         :class="open ? 'rotate-90' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>

                    {{-- Preview kecil --}}
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-800 overflow-hidden">
                        <img src="{{ asset('images/' . $peta->gambar) }}" alt=""
                            class="h-8 w-8 object-contain select-none pointer-events-none" draggable="false">
                    </div>

                    {{-- Nama provinsi --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-700 text-sm">{{ $peta->nama }}</p>
                        @if ($peta->kanwil)
                            <p class="text-xs text-slate-400">{{ $peta->kanwil->nama }}</p>
                        @else
                            <p class="text-xs text-amber-500">Belum terhubung ke Kanwil</p>
                        @endif
                    </div>

                    {{-- Badge default (hanya di mode manual) --}}
                    @if ($peta->is_default && $modePeta === 'manual')
                        <span class="shrink-0 rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700">Default</span>
                    @endif

                    {{-- Aksi --}}
                    <div class="flex shrink-0 items-center gap-2" @click.stop>
                        {{-- Jadikan default --}}
                        @if ($modePeta === 'manual')
                            @if (! $peta->is_default)
                                <button wire:click="jadikanDefault({{ $peta->id }})"
                                    class="rounded-lg border border-blue-300 px-2.5 py-1 text-[10px] font-medium text-blue-700 hover:bg-blue-50 transition">
                                    Jadikan Default
                                </button>
                            @else
                                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-[10px] font-medium text-blue-600">Sedang Aktif</span>
                            @endif
                        @else
                            <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-medium text-slate-400 cursor-not-allowed">Otomatis</span>
                        @endif

                        <button wire:click="bukaUbah({{ $peta->id }})"
                            class="rounded-lg border border-slate-200 px-2.5 py-1 text-[10px] font-medium text-slate-600 hover:bg-slate-50 transition">
                            Ubah
                        </button>
                        @if (! $peta->is_default)
                            <button wire:click="$set('confirmDeleteId', {{ $peta->id }})"
                                class="rounded-lg border border-red-200 p-1 text-red-500 hover:bg-red-50 transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- KPPN sub-section (expandable) --}}
                <div x-show="open" x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mt-2 ml-8 pl-4 border-l-2 border-slate-100">

                    @php $kppnList = $kppnGroups->get($peta->kanwil_id, collect()); @endphp

                    {{-- Grid KPPN maps --}}
                    @if ($kppnList->isNotEmpty())
                        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-2 mb-2">
                            @foreach ($kppnList as $kppnPeta)
                                <div class="flex flex-col rounded-xl border border-slate-200 bg-white overflow-hidden">
                                    <div class="flex items-center justify-center bg-slate-800 h-20">
                                        <img src="{{ asset('images/' . $kppnPeta->gambar) }}" alt=""
                                            class="h-14 w-14 object-contain select-none pointer-events-none" draggable="false">
                                    </div>
                                    <div class="px-2 pt-1.5">
                                        <p class="text-[10px] font-semibold text-slate-700 truncate leading-tight"
                                           title="{{ $kppnPeta->nama }}">{{ $kppnPeta->nama }}</p>
                                        @if ($kppnPeta->kppn)
                                            <p class="text-[9px] text-slate-400 truncate">{{ $kppnPeta->kppn->nama }}</p>
                                        @endif
                                    </div>
                                    <div class="px-2 pb-2 mt-1 flex gap-1">
                                        <button wire:click="bukaUbah({{ $kppnPeta->id }})"
                                            class="flex-1 rounded border border-slate-200 py-0.5 text-[9px] font-medium text-slate-600 hover:bg-slate-50 transition">
                                            Ubah
                                        </button>
                                        <button wire:click="$set('confirmDeleteId', {{ $kppnPeta->id }})"
                                            class="rounded border border-red-200 px-1.5 py-0.5 text-red-500 hover:bg-red-50 transition">
                                            <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mb-2 text-xs text-slate-400 italic">Belum ada peta KPPN untuk provinsi ini.</p>
                    @endif

                    {{-- Tambah KPPN button --}}
                    @if ($peta->kanwil_id)
                        <button wire:click="bukaFormKppn({{ $peta->kanwil_id }})"
                            class="flex items-center gap-1.5 rounded-lg border border-dashed border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-500 hover:border-blue-400 hover:text-blue-600 transition">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Peta KPPN
                        </button>
                    @else
                        <p class="text-xs text-amber-500 italic">Hubungkan dulu ke Kanwil untuk bisa menambah peta KPPN.</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-xl border-2 border-dashed border-slate-200 py-10 text-center text-sm text-slate-400">
                Belum ada peta provinsi. Klik "Tambah Peta Provinsi" untuk mulai.
            </div>
        @endforelse
    </div>

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- MODAL: Konfirmasi Hapus --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    @if ($confirmDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('confirmDeleteId', null)"></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <p class="font-semibold text-slate-800">Hapus peta ini?</p>
                <p class="mt-1 text-sm text-slate-500">File akan dihapus permanen.</p>
                <div class="mt-5 flex gap-3">
                    <button wire:click="$set('confirmDeleteId', null)"
                        class="flex-1 rounded-lg border border-slate-200 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Batal</button>
                    <button wire:click="hapus({{ $confirmDeleteId }})" wire:loading.attr="disabled"
                        class="flex-1 rounded-lg bg-red-600 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-60 transition">
                        <span wire:loading.remove wire:target="hapus({{ $confirmDeleteId }})">Hapus</span>
                        <span wire:loading wire:target="hapus({{ $confirmDeleteId }})">...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- MODAL: Ubah Gambar Peta --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    @if ($editId)
        @php
            $allMaps = $provinsiMaps->concat($kppnGroups->flatten());
            $nasional && $allMaps = $allMaps->prepend($nasional);
            $petaEdit = $allMaps->firstWhere('id', $editId);
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('editId', null)"></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-1 text-base font-semibold text-slate-800">Ubah Gambar Peta</h3>
                <p class="mb-4 text-sm text-slate-500">
                    Peta: <span class="font-medium text-slate-700">{{ $petaEdit?->nama }}</span>
                </p>
                <div class="mb-4 flex justify-center rounded-xl bg-slate-800 p-3 h-28">
                    <img src="{{ asset('images/' . ($petaEdit?->gambar ?? '')) }}"
                        class="h-full object-contain select-none" draggable="false" alt="">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">File PNG Baru</label>
                    <input wire:model="editFileUpload" type="file" accept=".png"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                    <p class="mt-1 text-xs text-slate-400">PNG transparan, 500 × 500 px.</p>
                    @error('editFileUpload') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @if ($editFileUpload && ! $errors->has('editFileUpload'))
                        <div class="mt-2 flex justify-center rounded-lg bg-slate-800 p-2">
                            <img src="{{ $editFileUpload->temporaryUrl() }}" class="h-16 object-contain select-none" draggable="false">
                        </div>
                    @endif
                    <div wire:loading wire:target="editFileUpload" class="mt-1 text-xs text-blue-600">Memproses...</div>
                </div>
                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('editId', null)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Batal</button>
                    <button wire:click="simpanUbah" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-60 transition">
                        <span wire:loading.remove wire:target="simpanUbah">Simpan</span>
                        <span wire:loading wire:target="simpanUbah">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- MODAL: Tambah Peta Provinsi --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    @if ($showFormProvinsi)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showFormProvinsi', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-5 text-base font-semibold text-slate-800">Tambah Peta Provinsi</h3>
                <div class="space-y-4">
                    {{-- Dropdown provinsi Alpine --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Provinsi</label>
                        <div x-data="{
                                open: false,
                                search: '',
                                options: @js($this->provinsiTersedia),
                                get filtered() {
                                    if (!this.search) return this.options;
                                    return this.options.filter(o => o.toLowerCase().includes(this.search.toLowerCase()));
                                },
                                select(val) { $wire.set('namaProvinsi', val); this.search = val; this.open = false; },
                                clear() { $wire.set('namaProvinsi', ''); this.search = ''; }
                             }"
                             @click.outside="open = false" class="relative">
                            <div class="relative">
                                <input type="text" x-model="search"
                                    @focus="open = true" @input="open = true; $wire.set('namaProvinsi', '')"
                                    placeholder="Cari provinsi..."
                                    class="w-full rounded-lg border px-3.5 py-2.5 pr-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent {{ $errors->has('namaProvinsi') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                                <button type="button" x-show="!search" @click="open = !open"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <button type="button" x-show="search" @click="clear()"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute z-50 mt-1 w-full rounded-xl border border-slate-200 bg-white shadow-lg overflow-hidden"
                                style="display:none">
                                <div class="max-h-52 overflow-y-auto">
                                    <template x-for="o in filtered" :key="o">
                                        <button type="button" @click="select(o)"
                                            class="w-full px-3.5 py-2 text-left text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors"
                                            x-text="o"></button>
                                    </template>
                                    <div x-show="filtered.length === 0" class="px-3.5 py-3 text-sm text-slate-400 text-center">
                                        Semua provinsi sudah memiliki peta
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('namaProvinsi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    {{-- Upload --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">File PNG</label>
                        <input wire:model="fileProvinsi" type="file" accept=".png"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-slate-400">PNG transparan, siluet putih, 500 × 500 px, maks 2 MB.</p>
                        @error('fileProvinsi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @if ($fileProvinsi && ! $errors->has('fileProvinsi'))
                            <div class="mt-2 flex justify-center rounded-lg bg-slate-800 p-3">
                                <img src="{{ $fileProvinsi->temporaryUrl() }}" class="h-24 w-24 object-contain select-none" draggable="false">
                            </div>
                        @endif
                        <div wire:loading wire:target="fileProvinsi" class="mt-1 text-xs text-blue-600">Memproses...</div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('showFormProvinsi', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Batal</button>
                    <button wire:click="simpanProvinsi" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-60 transition">
                        <span wire:loading.remove wire:target="simpanProvinsi">Simpan</span>
                        <span wire:loading wire:target="simpanProvinsi">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ─────────────────────────────────────────────────────────────── --}}
    {{-- MODAL: Tambah Peta KPPN --}}
    {{-- ─────────────────────────────────────────────────────────────── --}}
    @if ($addKppnKanwilId)
        @php $kanwilLabel = $provinsiMaps->firstWhere('kanwil_id', $addKppnKanwilId)?->nama ?? '-'; @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('addKppnKanwilId', null)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-1 text-base font-semibold text-slate-800">Tambah Peta KPPN</h3>
                <p class="mb-4 text-sm text-slate-500">
                    Provinsi: <span class="font-medium text-slate-700">{{ $kanwilLabel }}</span>
                </p>
                <div class="space-y-4">
                    {{-- Pilih KPPN --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">KPPN</label>
                        <select wire:model="kppnIdSelected"
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent {{ $errors->has('kppnIdSelected') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                            <option value="">-- Pilih KPPN --</option>
                            @foreach ($this->kppnTersedia as $kppn)
                                <option value="{{ $kppn['id'] }}">{{ $kppn['nama'] }}</option>
                            @endforeach
                        </select>
                        @if (count($this->kppnTersedia) === 0)
                            <p class="mt-1 text-xs text-amber-600">Semua KPPN di provinsi ini sudah memiliki peta.</p>
                        @endif
                        @error('kppnIdSelected') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    {{-- Upload --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">File PNG</label>
                        <input wire:model="fileKppn" type="file" accept=".png"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-slate-400">PNG transparan, siluet putih, 500 × 500 px, maks 2 MB.</p>
                        @error('fileKppn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @if ($fileKppn && ! $errors->has('fileKppn'))
                            <div class="mt-2 flex justify-center rounded-lg bg-slate-800 p-3">
                                <img src="{{ $fileKppn->temporaryUrl() }}" class="h-24 w-24 object-contain select-none" draggable="false">
                            </div>
                        @endif
                        <div wire:loading wire:target="fileKppn" class="mt-1 text-xs text-blue-600">Memproses...</div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('addKppnKanwilId', null)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Batal</button>
                    <button wire:click="simpanKppn" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-60 transition">
                        <span wire:loading.remove wire:target="simpanKppn">Simpan</span>
                        <span wire:loading wire:target="simpanKppn">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
