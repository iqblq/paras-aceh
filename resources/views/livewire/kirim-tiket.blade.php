<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Pengaduan & Usulan</h1>
        <p class="mt-0.5 text-sm text-slate-500">Laporkan kendala, kirim usulan pengembangan, atau ajukan pertanyaan ke administrator.</p>
    </div>

    @if ($terkirim)
        <div class="rounded-xl border border-green-200 bg-white p-8 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-green-100">
                <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <p class="text-lg font-semibold text-slate-800">Laporan Terkirim!</p>
            <p class="mt-1 text-sm text-slate-500">Administrator akan segera meninjau dan merespons laporanmu.</p>
            <div class="mt-6 flex justify-center gap-3">
                <button wire:click="kirimLagi"
                    class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Kirim Lagi
                </button>
                <a href="{{ route('tiket.saya') }}" wire:navigate
                    class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-medium text-white hover:bg-blue-800">
                    Lihat Tiket Saya →
                </a>
            </div>
        </div>

    @else
        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <form wire:submit="kirim" novalidate class="space-y-5">

                {{-- Kategori --}}
                <div>
                    <label class="label">Kategori</label>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ([
                            'kendala_menu' => ['Kendala Menu',    'bg-red-50 border-red-200 text-red-700',    'ring-red-400'],
                            'usulan'       => ['Usulan',          'bg-blue-50 border-blue-200 text-blue-700', 'ring-blue-400'],
                            'pertanyaan'   => ['Pertanyaan',      'bg-amber-50 border-amber-200 text-amber-700','ring-amber-400'],
                            'lainnya'      => ['Lainnya',         'bg-slate-50 border-slate-200 text-slate-700','ring-slate-400'],
                        ] as $val => [$label, $activeCls, $ring])
                            <button type="button" wire:click="$set('kategori', '{{ $val }}')"
                                class="rounded-lg border px-3 py-2 text-sm font-medium transition
                                    {{ $kategori === $val ? $activeCls . ' ring-2 ' . $ring : 'border-slate-200 text-slate-500 hover:border-slate-300' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Menu terkait (hanya jika kendala menu) --}}
                @if ($kategori === 'kendala_menu')
                    <div>
                        <label class="label">Menu yang Bermasalah <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input wire:model="menuTerkait" type="text" placeholder="Contoh: Upload Laporan, Daftar User..."
                            class="input">
                    </div>
                @endif

                {{-- Judul --}}
                <div>
                    <label class="label">Judul</label>
                    <input wire:model="judul" type="text"
                        placeholder="{{ match($kategori) {
                            'kendala_menu' => 'Contoh: Tombol simpan tidak berfungsi di halaman X',
                            'usulan'       => 'Contoh: Usulan fitur export PDF untuk laporan',
                            'pertanyaan'   => 'Contoh: Bagaimana cara mengatur akses menu untuk jabatan baru?',
                            default        => 'Tuliskan judul singkat...',
                        } }}"
                        class="input {{ $errors->has('judul') ? 'input-error' : '' }}">
                    @error('judul') <p class="errmsg">{{ $message }}</p> @enderror
                </div>

                {{-- Isi --}}
                <div>
                    <label class="label">Penjelasan Detail</label>
                    <textarea wire:model="isi" rows="5"
                        placeholder="Jelaskan secara detail: apa yang terjadi, langkah-langkah yang sudah dilakukan, dan dampaknya..."
                        class="input resize-none {{ $errors->has('isi') ? 'input-error' : '' }}"></textarea>
                    <p class="mt-1 text-xs text-slate-400">{{ strlen($isi) }} / 2000 karakter</p>
                    @error('isi') <p class="errmsg">{{ $message }}</p> @enderror
                </div>

                {{-- Prioritas --}}
                <div>
                    <label class="label">Prioritas</label>
                    <div class="flex gap-3">
                        @foreach (['rendah' => ['Rendah','text-slate-600'], 'sedang' => ['Sedang','text-amber-600'], 'tinggi' => ['Tinggi','text-red-600']] as $val => [$label, $color])
                            <label class="flex cursor-pointer items-center gap-2">
                                <input wire:model="prioritas" type="radio" value="{{ $val }}" class="text-blue-600">
                                <span class="text-sm font-medium {{ $color }}">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>Kirim Laporan</span>
                    <span wire:loading>Mengirim...</span>
                </button>

            </form>
        </div>
    @endif

</div>

<style>
    .label  { @apply block mb-1.5 text-sm font-medium text-slate-700; }
    .input  { @apply w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent; }
    .input-error { @apply border-red-400 bg-red-50; }
    .errmsg { @apply mt-1 text-xs text-red-600; }
</style>
