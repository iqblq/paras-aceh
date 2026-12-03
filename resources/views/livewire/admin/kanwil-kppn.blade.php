<div>
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Data Kanwil & KPPN</h1>
            <p class="mt-0.5 text-sm text-slate-500">{{ $kanwils->count() }} Kanwil &mdash; {{ $kanwils->sum('kppns_count') }} KPPN</p>
        </div>
        <button wire:click="bukaFormKanwil()"
            class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kanwil
        </button>
    </div>

    {{-- List Kanwil --}}
    <div class="space-y-4">
        @foreach ($kanwils as $kanwil)
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white" x-data="{ open: true }">

                {{-- Kanwil header --}}
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-5 py-3">
                    <button @click="open = !open" class="flex items-center gap-2 text-left">
                        <svg class="h-4 w-4 text-slate-400 transition-transform" :class="open ? 'rotate-90' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $kanwil->nama }}</p>
                            <p class="text-xs text-slate-500">Provinsi {{ $kanwil->provinsi }} &mdash; {{ $kanwil->kppns_count }} KPPN</p>
                        </div>
                    </button>
                    <div class="flex items-center gap-2">
                        <button wire:click="bukaFormKppn({{ $kanwil->id }})"
                            class="flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah KPPN
                        </button>
                        <button wire:click="bukaFormKanwil({{ $kanwil->id }})"
                            class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- List KPPN --}}
                <div x-show="open" x-collapse>
                    @if ($kanwil->kppns->isEmpty())
                        <p class="px-5 py-4 text-sm text-slate-400 italic">Belum ada KPPN.</p>
                    @else
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="px-5 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Nama KPPN</th>
                                    <th class="px-5 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Tipe</th>
                                    <th class="px-5 py-2.5"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($kanwil->kppns->sortBy('nama') as $kppn)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-5 py-3 font-medium text-slate-800">{{ $kppn->nama }}</td>
                                        <td class="px-5 py-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                                {{ $kppn->tipe === 'A1' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                                Tipe {{ $kppn->tipe }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 text-right">
                                            <button wire:click="bukaFormKppn({{ $kanwil->id }}, {{ $kppn->id }})"
                                                class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Modal Kanwil ─────────────────────────────────────────── --}}
    @if ($showKanwilModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showKanwilModal', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-5 text-base font-semibold text-slate-800">
                    {{ $editKanwilId ? 'Edit Kanwil' : 'Tambah Kanwil Baru' }}
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama Kanwil</label>
                        <input wire:model="namaKanwil" type="text" placeholder="cth. Kanwil DJPb Provinsi Aceh"
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                {{ $errors->has('namaKanwil') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        @error('namaKanwil') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Provinsi</label>
                        <input wire:model="provinsiKanwil" type="text" placeholder="cth. Aceh"
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                {{ $errors->has('provinsiKanwil') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        @error('provinsiKanwil') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('showKanwilModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="simpanKanwil" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpanKanwil">Simpan</span>
                        <span wire:loading wire:target="simpanKanwil">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal KPPN ───────────────────────────────────────────── --}}
    @if ($showKppnModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showKppnModal', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-5 text-base font-semibold text-slate-800">
                    {{ $editKppnId ? 'Edit KPPN' : 'Tambah KPPN Baru' }}
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama KPPN</label>
                        <input wire:model="namaKppn" type="text" placeholder="cth. KPPN Banda Aceh"
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                {{ $errors->has('namaKppn') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        @error('namaKppn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Tipe KPPN</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input wire:model="tipeKppn" type="radio" value="A1" class="text-blue-600"> Tipe A1
                            </label>
                            <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input wire:model="tipeKppn" type="radio" value="A2" class="text-blue-600"> Tipe A2
                            </label>
                        </div>
                        @error('tipeKppn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('showKppnModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="simpanKppn" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpanKppn">Simpan</span>
                        <span wire:loading wire:target="simpanKppn">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
