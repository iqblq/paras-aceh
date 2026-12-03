<div>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Pengaturan Menu</h1>
        <p class="mt-0.5 text-sm text-slate-500">
            Atur menu operasional yang tampil per jabatan/subbag/seksi, atau override untuk user tertentu.
        </p>
    </div>

    {{-- Tabs --}}
    <div class="mb-5 flex gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 w-fit">
        <button wire:click="$set('tab','jabatan')"
            class="rounded-lg px-5 py-2 text-sm font-medium transition
                {{ $tab === 'jabatan' ? 'bg-white shadow text-blue-700' : 'text-slate-500 hover:text-slate-700' }}">
            Per Jabatan / Unit
            @if(! Auth::user()->isSuperadmin())
                <span class="ml-1 text-[10px] text-amber-500">(readonly)</span>
            @endif
        </button>
        <button wire:click="$set('tab','user')"
            class="rounded-lg px-5 py-2 text-sm font-medium transition
                {{ $tab === 'user' ? 'bg-white shadow text-blue-700' : 'text-slate-500 hover:text-slate-700' }}">
            Override per User
        </button>
        @superadmin
        <button wire:click="$set('tab','kelola')"
            class="rounded-lg px-5 py-2 text-sm font-medium transition
                {{ $tab === 'kelola' ? 'bg-white shadow text-blue-700' : 'text-slate-500 hover:text-slate-700' }}">
            Kelola Menu
        </button>
        @endsuperadmin
    </div>

    @if ($tab === 'jabatan')

        @if (! Auth::user()->isSuperadmin())
            <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Hanya Superadmin yang bisa mengatur akses per jabatan. Gunakan tab Override per User untuk mengatur akses individual.
            </div>
        @endif

        <div class="flex gap-4">

            {{-- Panel kiri: jabatan ─────────────────────────────── --}}
            <div class="w-72 shrink-0">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="border-b border-slate-100 px-4 py-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pilih Jabatan / Unit</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">
                            Untuk Pelaksana: pilih Subbag/Seksi tempat mereka bertugas
                        </p>
                    </div>
                    <div class="overflow-y-auto max-h-[calc(100vh-300px)]">
                        @foreach ($this->jabatanEntries as $entry)
                            @if ($entry['type'] === 'header')
                                <p class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-blue-300 bg-blue-900 border-b border-blue-800 sticky top-0">
                                    {{ $entry['label'] }}
                                </p>
                            @elseif ($entry['type'] === 'subheader')
                                <p class="px-4 pt-2 pb-1 text-[10px] font-semibold uppercase tracking-widest text-slate-400 bg-slate-50 border-b border-slate-100">
                                    {{ $entry['label'] }}
                                </p>
                            @else
                                @php
                                    $isSelected = $selectedJabatanId == $entry['jabatan_id'] && $selectedUnitId == $entry['unit_id'];
                                @endphp
                                <button wire:click="pilihJabatan({{ $entry['jabatan_id'] }}, {{ $entry['unit_id'] }}, '{{ addslashes($entry['label']) }}')"
                                    class="w-full text-left border-b border-slate-50 transition
                                        {{ $entry['type'] === 'pelaksana' ? 'pl-7 pr-4 py-2' : 'px-4 py-2.5' }}
                                        {{ $isSelected
                                            ? 'bg-blue-50 border-l-2 border-l-blue-600'
                                            : ($entry['type'] === 'pelaksana' ? 'text-slate-500 hover:bg-slate-50' : 'text-slate-700 hover:bg-slate-50') }}">
                                    @if ($entry['type'] === 'pelaksana')
                                        <p class="text-[11px] italic {{ $isSelected ? 'text-blue-600 font-medium' : 'text-slate-500' }}">
                                            {{ $entry['label'] }}
                                        </p>
                                    @else
                                        <p class="text-xs {{ $isSelected ? 'text-blue-700 font-semibold' : '' }}">{{ $entry['label'] }}</p>
                                    @endif
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Panel kanan: daftar menu ────────────────────────── --}}
            <div class="flex-1 min-w-0">
                @if (! $selectedJabatanId)
                    <div class="flex h-48 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white text-sm text-slate-400">
                        ← Pilih jabatan atau subbag/seksi
                    </div>
                @else
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <div class="border-b border-slate-100 bg-slate-50 px-5 py-3">
                            <p class="font-semibold text-slate-800 text-sm">{{ $selectedLabel }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ count($this->jabatanAccess) }} menu dikonfigurasi
                                @if ($selectedUnitId > 0)
                                    · <span class="text-amber-600">Konfigurasi khusus Pelaksana di unit ini — terpisah dari Kepala Subbag/Seksinya</span>
                                @endif
                            </p>
                        </div>

                        {{-- Legenda access level --}}
                        <div class="px-5 py-2 flex flex-wrap gap-x-4 gap-y-1 text-[10px] text-slate-500 border-b border-slate-100 bg-slate-50">
                            <span><span class="font-semibold text-slate-400">✕</span> = Tidak ada akses</span>
                            <span><span class="font-semibold text-blue-600">✓</span> = Ada akses (tanpa level)</span>
                            <span><span class="font-semibold text-green-600">O</span> = Operator (rekam + lihat)</span>
                            <span><span class="font-semibold text-purple-600">V</span> = Verifikator (rekam + lihat + approve)</span>
                            <span><span class="font-semibold text-teal-600">M</span> = Monitor (lihat saja)</span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($this->configurableMenuTree as $menu)
                                @php $isGroup = $menu->route_name === null; @endphp
                                <div class="px-5 py-3 {{ $isGroup ? 'bg-slate-50' : '' }}">

                                    {{-- Baris menu parent/single --}}
                                    @if (! $isGroup)
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-slate-800">{{ $menu->nama }}</p>
                                                @if ($menu->deskripsi)
                                                    <p class="text-xs text-slate-400">{{ $menu->deskripsi }}</p>
                                                @endif
                                            </div>
                                            <x-menu-access-control
                                                :menu="$menu"
                                                :current="$this->jabatanAccess[$menu->id] ?? null"
                                                :readonly="! Auth::user()->isSuperadmin()"
                                                :action="'setJabatanAccess'"
                                            />
                                        </div>
                                    @else
                                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">{{ $menu->nama }}</p>
                                        <div class="space-y-2.5">
                                            @foreach ($menu->children->sortBy('urutan')->filter(fn($c) => ! $c->is_public && $c->required_role === null) as $child)
                                                <div class="flex items-center justify-between pl-3 border-l-2 border-slate-200">
                                                    <div>
                                                        <p class="text-sm text-slate-800">{{ $child->nama }}</p>
                                                        @if ($child->deskripsi)
                                                            <p class="text-xs text-slate-400">{{ $child->deskripsi }}</p>
                                                        @endif
                                                    </div>
                                                    <x-menu-access-control
                                                        :menu="$child"
                                                        :current="$this->jabatanAccess[$child->id] ?? null"
                                                        :readonly="! Auth::user()->isSuperadmin()"
                                                        :action="'setJabatanAccess'"
                                                    />
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                </div>
                            @empty
                                <div class="px-5 py-8 text-center text-sm text-slate-400">
                                    Belum ada menu operasional yang aktif di sistem.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>

        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- TAB: Override per User                                    --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @if ($tab === 'user')
        <div class="flex gap-4">

            {{-- Cari user --}}
            <div class="w-72 shrink-0">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="border-b border-slate-100 px-4 py-3">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Cari User</p>
                        <input wire:model.live.debounce.300ms="searchUser" type="text"
                            placeholder="Nama, NIP, atau username..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    {{-- Hasil pencarian --}}
                    <div class="divide-y divide-slate-100 max-h-52 overflow-y-auto">
                        @if (strlen($searchUser) >= 2)
                            @forelse ($this->userSearchResults as $u)
                                <button wire:click="pilihUser({{ $u->id }})"
                                    class="w-full text-left px-4 py-2.5 transition
                                        {{ $selectedUserId === $u->id ? 'bg-blue-50' : 'hover:bg-slate-50' }}">
                                    <p class="text-sm font-medium text-slate-800">{{ $u->nama }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ $u->jabatan?->singkatan ?? 'Sekretaris' }} · {{ $u->kantor()?->nama }}
                                    </p>
                                </button>
                            @empty
                                <p class="px-4 py-3 text-sm text-slate-400 italic">Tidak ditemukan.</p>
                            @endforelse
                        @else
                            <p class="px-4 py-3 text-sm text-slate-400 italic">Ketik min. 2 karakter...</p>
                        @endif
                    </div>

                    {{-- Daftar user dengan custom menu --}}
                    @if ($this->usersWithOverrides->isNotEmpty())
                        <div class="border-t border-slate-200">
                            <div class="px-4 py-2 bg-amber-50 border-b border-amber-100">
                                <p class="text-[10px] font-semibold uppercase tracking-widest text-amber-600">
                                    Custom Menu ({{ $this->usersWithOverrides->count() }} user)
                                </p>
                            </div>
                            <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
                                @foreach ($this->usersWithOverrides as $u)
                                    <button wire:click="pilihUser({{ $u->id }})"
                                        class="w-full text-left px-4 py-2.5 transition
                                            {{ $selectedUserId === $u->id ? 'bg-blue-50' : 'hover:bg-slate-50' }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-slate-800 truncate">{{ $u->nama }}</p>
                                                <p class="text-xs text-slate-400 truncate">
                                                    @php
                                                        $isPelaksana = $u->jabatan && str_contains($u->jabatan->nama, 'Pelaksana');
                                                    @endphp
                                                    {{ $isPelaksana && $u->unit ? 'Pelaksana ' . $u->unit->unit_nama : ($u->jabatan?->singkatan ?? 'Sekretaris') }}
                                                </p>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700">
                                                {{ $u->override_count }} menu
                                            </span>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="border-t border-slate-100 px-4 py-3 text-[11px] text-slate-400 italic">
                            Belum ada user dengan custom menu.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Override menu --}}
            <div class="flex-1 min-w-0">
                @if (! $selectedUserId)
                    <div class="flex h-48 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white text-sm text-slate-400">
                        ← Cari dan pilih user
                    </div>
                @else
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <div class="border-b border-slate-100 px-5 py-3">
                            <p class="font-semibold text-slate-800">{{ $this->selectedUser?->nama }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">
                                @php
                                    $u = $this->selectedUser;
                                    $isPelaksana = $u?->jabatan && str_contains($u->jabatan->nama, 'Pelaksana');
                                    $jabatanLabel = $isPelaksana && $u->unit
                                        ? 'Pelaksana ' . $u->unit->unit_nama
                                        : ($u?->jabatan?->nama ?? 'Sekretaris');
                                @endphp
                                {{ $jabatanLabel }} · {{ $this->selectedUser?->kantor()?->nama }}
                            </p>
                        </div>

                        {{-- Legenda --}}
                        <div class="px-5 py-2 flex flex-wrap gap-x-4 gap-y-1 text-[10px] text-slate-500 border-b border-slate-100 bg-slate-50">
                            <span class="font-semibold text-slate-500 mr-1">Kolom Jabatan:</span>
                            <span><span class="rounded bg-slate-100 px-1 text-slate-400 font-bold">✕</span> = tidak ada akses dari jabatan</span>
                            <span><span class="rounded bg-teal-100 px-1 text-teal-700 font-bold">M</span>/<span class="rounded bg-green-100 px-1 text-green-700 font-bold">O</span>/<span class="rounded bg-purple-100 px-1 text-purple-700 font-bold">V</span> = level dari jabatan</span>
                            <span class="font-semibold text-slate-500 ml-2 mr-1">Override:</span>
                            <span><span class="font-semibold text-slate-500">—</span> = ikut jabatan</span>
                            <span><span class="rounded bg-red-100 px-1 text-red-600 font-bold">✕</span> = paksa sembunyi</span>
                            <span><span class="rounded bg-green-100 px-1 text-green-700 font-bold">✓</span> = paksa tampil</span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach ($this->configurableMenuTree as $menu)
                                @php $isGroup = $menu->route_name === null; @endphp
                                <div class="px-5 py-3 {{ $isGroup ? 'bg-slate-50' : '' }}">
                                    @if (! $isGroup)
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-sm text-slate-800 flex-1">{{ $menu->nama }}</p>
                                            <x-menu-user-override-control
                                                :menu="$menu"
                                                :override="$this->userOverrides[$menu->id] ?? null"
                                                :jabatan-access="$this->userJabatanAccess[$menu->id] ?? null"
                                            />
                                        </div>
                                    @else
                                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">{{ $menu->nama }}</p>
                                        <div class="space-y-2.5">
                                            @foreach ($menu->children->sortBy('urutan')->filter(fn($c) => ! $c->is_public && $c->required_role === null) as $child)
                                                <div class="flex items-center justify-between gap-3 pl-3 border-l-2 border-slate-200">
                                                    <p class="text-sm text-slate-800 flex-1">{{ $child->nama }}</p>
                                                    <x-menu-user-override-control
                                                        :menu="$child"
                                                        :override="$this->userOverrides[$child->id] ?? null"
                                                        :jabatan-access="$this->userJabatanAccess[$child->id] ?? null"
                                                    />
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- TAB: Kelola Menu                                          --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @if ($tab === 'kelola')
        @php
            $statusCfg = [
                'published' => ['Published', 'bg-green-100 text-green-700'],
                'beta'      => ['Beta',      'bg-blue-100 text-blue-700'],
                'progress'  => ['Progress',  'bg-slate-100 text-slate-500'],
            ];
        @endphp

        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-slate-500">Seret ⠿ untuk mengubah urutan. Klik ikon untuk edit/detail.</p>
            <button wire:click="bukaFormTambah()"
                class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Menu
            </button>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <ul
                x-sort="(key) => {
                    const ids = [...$el.querySelectorAll(':scope > [x-sort\\:item]')]
                        .map(el => Number(el.getAttribute('x-sort:item')));
                    $wire.simpanUrutan(null, ids);
                }"
                x-sort:config="{ animation: 150 }"
                class="divide-y divide-slate-100">

                @foreach ($this->allMenuTree as $menu)
                    <li x-sort:item="{{ $menu->id }}" wire:key="root-{{ $menu->id }}"
                        class="group">

                        {{-- Baris menu root --}}
                        <div class="flex items-center gap-3 px-4 py-3 bg-slate-50">
                            <span x-sort:handle title="Seret untuk reorder"
                                class="cursor-grab active:cursor-grabbing text-slate-300 group-hover:text-slate-500 select-none text-lg leading-none">⠿</span>

                            <div class="flex-1 flex items-center gap-2 min-w-0">
                                <p class="text-sm font-semibold text-slate-800">{{ $menu->nama }}</p>

                                {{-- Status badge --}}
                                @php [$sLabel, $sCls] = $statusCfg[$menu->status]; @endphp
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $sCls }}">{{ $sLabel }}</span>

                                @if ($menu->is_public)
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-emerald-100 text-emerald-700">Publik</span>
                                @elseif ($menu->required_role)
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-purple-100 text-purple-600">
                                        {{ $menu->required_role === 'superadmin' ? 'Superadmin' : 'Admin' }}
                                    </span>
                                @endif

                                @if (! $menu->is_active)
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-red-100 text-red-500">Nonaktif</span>
                                @endif
                            </div>

                            {{-- Aksi --}}
                            <div class="flex items-center gap-1 shrink-0">
                                {{-- Deskripsi --}}
                                @if ($menu->deskripsi)
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = !open" title="Keterangan"
                                            class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-200 hover:text-slate-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </button>
                                        <div x-show="open" @click.outside="open = false" x-transition
                                            class="absolute right-0 top-8 z-20 w-56 rounded-lg border border-slate-200 bg-white p-3 shadow-lg text-xs text-slate-600">
                                            {{ $menu->deskripsi }}
                                        </div>
                                    </div>
                                @endif

                                {{-- Status dropdown --}}
                                <select wire:change="ubahStatus({{ $menu->id }}, $event.target.value)"
                                    class="rounded-lg border border-slate-200 px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-300">
                                    @foreach ($statusCfg as $val => [$lbl, $_])
                                        <option value="{{ $val }}" @selected($menu->status === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>

                                {{-- Edit --}}
                                <button wire:click="bukaFormEdit({{ $menu->id }})" title="Edit"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-200 hover:text-blue-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>

                                {{-- Tambah sub-menu --}}
                                <button wire:click="bukaFormTambah({{ $menu->id }})" title="Tambah submenu"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-200 hover:text-green-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>

                                {{-- Hapus (semua kecuali inti sistem) --}}
                                @php $protectedKeys = ['dashboard','profil','admin.users','admin.users.index','admin.users.tambah','admin.users.pending','admin.avatar','admin.log','admin.pengaturan','admin.pengaturan.kanwil','admin.menu']; @endphp
                                @if (! in_array($menu->key, $protectedKeys))
                                    <button wire:click="hapusMenu({{ $menu->id }})" wire:confirm="Hapus menu '{{ $menu->nama }}' beserta semua submenunya?" title="Hapus"
                                        class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-red-100 hover:text-red-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Children --}}
                        @if ($menu->children->isNotEmpty())
                            <ul
                                x-sort="(key) => {
                                    const ids = [...$el.querySelectorAll(':scope > [x-sort\\:item]')]
                                        .map(el => Number(el.getAttribute('x-sort:item')));
                                    $wire.simpanUrutan({{ $menu->id }}, ids);
                                }"
                                x-sort:config="{ animation: 150 }"
                                class="divide-y divide-slate-50 bg-white">

                                @foreach ($menu->children->sortBy('urutan') as $child)
                                    <li x-sort:item="{{ $child->id }}" wire:key="child-{{ $child->id }}"
                                        class="group/c flex items-center gap-3 px-4 py-2.5 pl-10">

                                        <span x-sort:handle
                                            class="cursor-grab active:cursor-grabbing text-slate-200 group-hover/c:text-slate-400 select-none">⠿</span>

                                        <div class="flex-1 flex items-center gap-2 min-w-0">
                                            <p class="text-sm text-slate-700">{{ $child->nama }}</p>
                                            @php [$csLabel, $csCls] = $statusCfg[$child->status]; @endphp
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $csCls }}">{{ $csLabel }}</span>
                                            @if ($child->has_access_level)
                                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-amber-100 text-amber-600">O/V/M</span>
                                            @endif
                                            @if (! $child->is_active)
                                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-red-100 text-red-500">Nonaktif</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-1 shrink-0">
                                            @if ($child->deskripsi)
                                                <div x-data="{ open: false }" class="relative">
                                                    <button @click="open = !open"
                                                        class="flex h-6 w-6 items-center justify-center rounded text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                    </button>
                                                    <div x-show="open" @click.outside="open = false" x-transition
                                                        class="absolute right-0 top-7 z-20 w-52 rounded-lg border border-slate-200 bg-white p-3 shadow-lg text-xs text-slate-600">
                                                        {{ $child->deskripsi }}
                                                    </div>
                                                </div>
                                            @endif

                                            <select wire:change="ubahStatus({{ $child->id }}, $event.target.value)"
                                                class="rounded-lg border border-slate-200 px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-300">
                                                @foreach ($statusCfg as $val => [$lbl, $_])
                                                    <option value="{{ $val }}" @selected($child->status === $val)>{{ $lbl }}</option>
                                                @endforeach
                                            </select>

                                            <button wire:click="bukaFormEdit({{ $child->id }})"
                                                class="flex h-6 w-6 items-center justify-center rounded text-slate-400 hover:bg-slate-100 hover:text-blue-600">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            @if (! in_array($child->key, $protectedKeys))
                                                <button wire:click="hapusMenu({{ $child->id }})" wire:confirm="Hapus menu '{{ $child->nama }}'?"
                                                    class="flex h-6 w-6 items-center justify-center rounded text-slate-400 hover:bg-red-100 hover:text-red-600">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Modal Form Tambah/Edit Menu --}}
        @if ($showMenuModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/40" wire:click="$set('showMenuModal', false)"></div>
                <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl overflow-y-auto max-h-[90vh]">
                    <h3 class="mb-5 text-base font-semibold text-slate-800">
                        {{ $editMenuId ? 'Edit Menu' : 'Tambah Menu Baru' }}
                    </h3>

                    <div class="space-y-4">
                        {{-- Nama --}}
                        <div>
                            <label class="label">Nama Menu</label>
                            <input wire:model="formNama" type="text" placeholder="Contoh: Upload Laporan"
                                class="input {{ $errors->has('formNama') ? 'input-error' : '' }}">
                            @error('formNama') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>

                        {{-- Icon --}}
                        <div>
                            <label class="label">Ikon <span class="font-normal text-slate-400">(home / users / cog / circle)</span></label>
                            <input wire:model="formIcon" type="text" placeholder="circle"
                                class="input">
                        </div>

                        {{-- Route --}}
                        <div>
                            <label class="label">Route Name <span class="font-normal text-slate-400">(kosongkan untuk grup/parent)</span></label>
                            <input wire:model="formRoute" type="text" placeholder="laporan.upload"
                                class="input">
                            <p class="mt-1 text-xs text-slate-400">Harus sesuai dengan nama route di web.php</p>
                        </div>

                        {{-- Parent --}}
                        <div>
                            <label class="label">Masuk sebagai submenu dari <span class="font-normal text-slate-400">(kosongkan = menu utama)</span></label>
                            <select wire:model="formParentId" class="input">
                                <option value="">— Menu Utama —</option>
                                @foreach ($this->parentOptions as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="label">Status</label>
                            <div class="flex gap-3">
                                @foreach (['published' => ['Published','green'], 'beta' => ['Beta','blue'], 'progress' => ['Progress','slate']] as $val => [$lbl, $color])
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input wire:model="formStatus" type="radio" value="{{ $val }}" class="text-blue-600">
                                        <span class="text-sm font-medium text-{{ $color }}-700">{{ $lbl }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-1.5 text-xs text-slate-400">
                                Published = normal · Beta = tampil dengan label (Beta) · Progress = tersembunyi dari sidebar & konfigurasi
                            </p>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="label">Deskripsi / Keterangan <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea wire:model="formDeskripsi" rows="2" placeholder="Kegunaan menu ini..."
                                class="input resize-none"></textarea>
                        </div>

                        {{-- Opsi lanjutan --}}
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 space-y-3">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Opsi Lanjutan</p>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input wire:model="formIsPublic" type="checkbox" class="text-blue-600">
                                <span class="text-sm text-slate-700">Publik (tampil untuk semua user tanpa konfigurasi jabatan)</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input wire:model="formHasLevel" type="checkbox" class="text-blue-600">
                                <span class="text-sm text-slate-700">Mendukung level akses O / V / M</span>
                            </label>

                            <div>
                                <label class="text-sm text-slate-700">Hak role minimum</label>
                                <select wire:model="formRole" class="input mt-1">
                                    <option value="">Tidak ada (semua user bisa lihat)</option>
                                    <option value="any_admin">Admin saja</option>
                                    <option value="superadmin">Superadmin saja</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button wire:click="$set('showMenuModal', false)"
                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                        <button wire:click="simpanMenu" wire:loading.attr="disabled"
                            class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-60">
                            <span wire:loading.remove wire:target="simpanMenu">Simpan</span>
                            <span wire:loading wire:target="simpanMenu">Menyimpan...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

</div>
