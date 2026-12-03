<div x-data="{ confirmId: null, confirmVersion: '' }">

    {{-- Header --}}
    <div class="mb-2">
        <h1 class="text-xl font-bold text-slate-800">Manajemen Versi</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- ════════════════════════════════════════════════════════════ --}}
        {{-- KOLOM KIRI                                                    --}}
        {{-- ════════════════════════════════════════════════════════════ --}}
        <div class="space-y-3">

            {{-- Versi Aktif --}}
            @php $latest = $versions->first(); @endphp
            <div class="rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 p-4 text-white shadow-lg">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-blue-200 mb-0.5">Versi Aktif</p>
                <p class="text-2xl font-mono font-bold tracking-tight">{{ $latest?->versionString() ?? config('app.version') }}</p>
                <p class="mt-1 text-xs text-blue-100">{{ $latest?->keterangan ?? '—' }}</p>
                <div class="mt-2 flex items-center gap-2">
                    @php
                        $jenisLabel = match($latest?->jenis) {
                            'bug'        => ['Bug Fix',        'bg-emerald-500'],
                            'modul'      => ['Update Modul',   'bg-violet-500'],
                            'redesign'   => ['Redesign Ulang', 'bg-amber-500'],
                            'deployment' => ['Deployment',     'bg-blue-400'],
                            default      => ['—',              'bg-slate-400'],
                        };
                    @endphp
                    <span class="rounded-full {{ $jenisLabel[1] }} px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">
                        {{ $jenisLabel[0] }}
                    </span>
                    <span class="text-[10px] text-blue-200">
                        {{ $latest?->created_at?->translatedFormat('d M Y') ?? '' }}
                    </span>
                </div>
            </div>

            {{-- Form Tambah Versi --}}
            @php
                $curMajor = $latest?->major ?? 1;
                $curMinor = $latest?->minor ?? 0;
                $curPatch = $latest?->patch ?? 0;
            @endphp
            <div
                x-data="{
                    jenis: @entangle('jenisUpdate'),
                    major: {{ $curMajor }},
                    minor: {{ $curMinor }},
                    patch: {{ $curPatch }},
                    get nextVersion() {
                        if (this.jenis === 'bug')      return 'v'+this.major+'.'+this.minor+'.'+(this.patch+1);
                        if (this.jenis === 'modul')    return 'v'+this.major+'.'+(this.minor+1)+'.0';
                        if (this.jenis === 'redesign') return 'v'+(this.major+1)+'.0.0';
                        return '';
                    },
                    get nextLabel() {
                        if (this.jenis === 'bug')      return 'Bug Fix';
                        if (this.jenis === 'modul')    return 'Update Modul';
                        if (this.jenis === 'redesign') return 'Redesign Ulang';
                        return '';
                    }
                }"
                x-on:version-current-changed.window="major = $event.detail.major; minor = $event.detail.minor; patch = $event.detail.patch"
                class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
            >
                <p class="text-sm font-semibold text-slate-700 mb-3">Tambah Versi Baru</p>

                {{-- Pilih Jenis --}}
                <p class="mb-1.5 text-xs font-medium text-slate-500">Jenis Pembaruan</p>
                <div class="grid grid-cols-3 gap-1.5 mb-3">

                    <label :class="jenis === 'bug' ? 'border-emerald-400 bg-emerald-50 ring-1 ring-emerald-400' : 'border-slate-200 hover:border-slate-300'"
                        class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border p-2 transition">
                        <input type="radio" wire:model="jenisUpdate" value="bug" class="sr-only" @change="jenis='bug'">
                        <svg class="h-4 w-4" :class="jenis==='bug'?'text-emerald-600':'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-[10px] font-semibold" :class="jenis==='bug'?'text-emerald-700':'text-slate-500'">Bug Fix</span>
                        <span class="font-mono text-[9px]" :class="jenis==='bug'?'text-emerald-500':'text-slate-300'">+0.0.1</span>
                    </label>

                    <label :class="jenis === 'modul' ? 'border-violet-400 bg-violet-50 ring-1 ring-violet-400' : 'border-slate-200 hover:border-slate-300'"
                        class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border p-2 transition">
                        <input type="radio" wire:model="jenisUpdate" value="modul" class="sr-only" @change="jenis='modul'">
                        <svg class="h-4 w-4" :class="jenis==='modul'?'text-violet-600':'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span class="text-[10px] font-semibold" :class="jenis==='modul'?'text-violet-700':'text-slate-500'">Modul</span>
                        <span class="font-mono text-[9px]" :class="jenis==='modul'?'text-violet-500':'text-slate-300'">+0.1.0</span>
                    </label>

                    <label :class="jenis === 'redesign' ? 'border-amber-400 bg-amber-50 ring-1 ring-amber-400' : 'border-slate-200 hover:border-slate-300'"
                        class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border p-2 transition">
                        <input type="radio" wire:model="jenisUpdate" value="redesign" class="sr-only" @change="jenis='redesign'">
                        <svg class="h-4 w-4" :class="jenis==='redesign'?'text-amber-600':'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                        <span class="text-[10px] font-semibold" :class="jenis==='redesign'?'text-amber-700':'text-slate-500'">Redesign</span>
                        <span class="font-mono text-[9px]" :class="jenis==='redesign'?'text-amber-500':'text-slate-300'">+1.0.0</span>
                    </label>
                </div>

                {{-- Preview --}}
                <div class="mb-3 flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2">
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] text-slate-400 uppercase tracking-wide">Versi berikutnya</p>
                        <p class="font-mono text-lg font-bold text-slate-800" x-text="nextVersion"></p>
                    </div>
                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white"
                        :class="{
                            'bg-emerald-500': jenis === 'bug',
                            'bg-violet-500':  jenis === 'modul',
                            'bg-amber-500':   jenis === 'redesign'
                        }"
                        x-text="nextLabel"
                    ></span>
                </div>

                {{-- Keterangan --}}
                <div class="mb-3">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Keterangan <span class="text-red-400">*</span></label>
                    <input
                        type="text"
                        wire:model="keterangan"
                        placeholder="Contoh: Perbaikan bug notifikasi laporan..."
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 placeholder-slate-300 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    wire:click="tambah"
                    wire:loading.attr="disabled"
                    class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="tambah">Simpan Versi</span>
                    <span wire:loading wire:target="tambah">Menyimpan...</span>
                </button>
            </div>

        </div>

        {{-- ════════════════════════════════════════════════════════════ --}}
        {{-- KOLOM KANAN — Riwayat Versi                                  --}}
        {{-- ════════════════════════════════════════════════════════════ --}}
        <div class="lg:col-span-2 flex flex-col gap-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-slate-100 px-4 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Riwayat Versi</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $versions->count() }} versi &mdash; hapus dari terbaru ke terlama</p>
                    </div>
                </div>

                @if ($versions->isEmpty())
                    <div class="px-4 py-10 text-center text-sm text-slate-400">Belum ada riwayat versi.</div>
                @else
                    <ul class="divide-y divide-slate-100 overflow-y-auto max-h-[calc(100vh-280px)]">
                        @foreach ($versions as $v)
                            @php
                                $isLatest = $v->id === $latestId;
                                $badge = match($v->jenis) {
                                    'bug'        => ['Bug Fix',        'bg-emerald-100 text-emerald-700'],
                                    'modul'      => ['Update Modul',   'bg-violet-100 text-violet-700'],
                                    'redesign'   => ['Redesign Ulang', 'bg-amber-100 text-amber-700'],
                                    'deployment' => ['Deployment',     'bg-blue-100 text-blue-700'],
                                    default      => ['—',              'bg-slate-100 text-slate-500'],
                                };
                            @endphp
                            <li class="px-4 py-2.5 {{ $isLatest ? 'bg-blue-50/40' : '' }}">
                                <div class="flex items-center gap-3">

                                    {{-- Badge versi --}}
                                    <div class="shrink-0 w-16 text-center">
                                        <span class="font-mono text-sm font-bold {{ $isLatest ? 'text-blue-700' : 'text-slate-600' }}">
                                            {{ $v->versionString() }}
                                        </span>
                                        @if ($isLatest)
                                            <p class="text-[9px] font-bold text-blue-500 uppercase tracking-wide leading-tight">Terbaru</p>
                                        @endif
                                    </div>

                                    {{-- Konten --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <span class="rounded-full {{ $badge[1] }} px-2 py-0.5 text-[10px] font-semibold">
                                                {{ $badge[0] }}
                                            </span>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $v->created_at->translatedFormat('d M Y, H:i') }}
                                            </span>
                                        </div>

                                        @if ($editingId === $v->id)
                                            <div class="flex items-center gap-2 mt-1">
                                                <input
                                                    type="text"
                                                    wire:model="editKeterangan"
                                                    wire:keydown.enter="saveEdit"
                                                    wire:keydown.escape="cancelEdit"
                                                    class="flex-1 rounded-lg border border-blue-300 px-2.5 py-1 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                                    autofocus
                                                >
                                                <button wire:click="saveEdit"
                                                    class="shrink-0 rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                                    Simpan
                                                </button>
                                                <button wire:click="cancelEdit"
                                                    class="shrink-0 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-500 hover:bg-slate-50 transition">
                                                    Batal
                                                </button>
                                            </div>
                                            @error('editKeterangan')
                                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                            @enderror
                                        @else
                                            <p class="text-xs text-slate-600 truncate">{{ $v->keterangan ?? '—' }}</p>
                                        @endif
                                    </div>

                                    {{-- Aksi --}}
                                    @if ($editingId !== $v->id)
                                        <div class="shrink-0 flex items-center gap-1">
                                            <button wire:click="startEdit({{ $v->id }})" title="Ubah keterangan"
                                                class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-blue-600">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            @if ($isLatest && $v->id !== $initialId)
                                                <button
                                                    @click="confirmId = {{ $v->id }}; confirmVersion = '{{ $v->versionString() }}'"
                                                    title="Hapus versi terbaru"
                                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-500">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <div class="h-7 w-7"></div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Info aturan --}}
            <div class="flex items-start gap-2 rounded-xl bg-amber-50 border border-amber-100 px-3 py-2">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-amber-700">
                    <span class="font-semibold">Aturan:</span>
                    Hapus hanya bisa dari versi terbaru secara berurutan. v1.0.0 tidak dapat dihapus. Keterangan bisa diubah kapan saja.
                </p>
            </div>
        </div>

    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL KONFIRMASI HAPUS                                       --}}
    {{-- ════════════════════════════════════════════════════════════ --}}

    {{-- Backdrop --}}
    <div
        x-show="confirmId !== null"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display:none"
        class="fixed inset-0 z-50 bg-black/40"
        @click="confirmId = null"
        @keydown.escape.window="confirmId = null"
    ></div>

    {{-- Card --}}
    <div
        x-show="confirmId !== null"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display:none"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none"
        @keydown.escape.window="confirmId = null"
    >
        <div class="pointer-events-auto w-80 rounded-2xl bg-white shadow-xl p-6" @click.stop>

            <div class="mx-auto mb-3.5 flex h-11 w-11 items-center justify-center rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>

            <h3 class="text-center text-[15px] font-bold text-slate-800">Hapus Versi</h3>
            <p class="mt-1.5 text-center text-[13px] text-slate-500 leading-relaxed">
                Yakin hapus versi
                <span class="font-mono font-bold text-slate-700" x-text="confirmVersion"></span>?
                <br>Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="mt-5 flex justify-center gap-2.5">
                <button
                    @click="confirmId = null"
                    class="rounded-lg border border-slate-200 px-3.5 py-2 text-[13px] font-medium text-slate-500 transition hover:border-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    Batal
                </button>
                <button
                    @click="$wire.hapus(confirmId); confirmId = null"
                    class="rounded-lg bg-red-500 px-3.5 py-2 text-[13px] font-semibold text-white transition hover:bg-red-600 hover:shadow-md hover:shadow-red-200"
                >
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>

</div>
