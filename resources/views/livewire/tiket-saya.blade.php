<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Tiket Saya</h1>
            <p class="mt-0.5 text-sm text-slate-500">Riwayat pengaduan dan usulan yang kamu kirimkan.</p>
        </div>
        <a href="{{ route('tiket.kirim') }}" wire:navigate
            class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Kirim Baru
        </a>
    </div>

    @php
        $statusCfg = [
            'baru'      => ['Baru',      'bg-blue-100 text-blue-700'],
            'diproses'  => ['Diproses',  'bg-amber-100 text-amber-700'],
            'selesai'   => ['Selesai',   'bg-green-100 text-green-700'],
            'ditutup'   => ['Ditutup',   'bg-slate-100 text-slate-500'],
        ];
        $kategoriLabel = [
            'kendala_menu' => 'Kendala Menu',
            'usulan'       => 'Usulan',
            'pertanyaan'   => 'Pertanyaan',
            'lainnya'      => 'Lainnya',
        ];
    @endphp

    @if ($tikets->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-slate-400">Belum ada tiket yang dikirimkan.</p>
            <a href="{{ route('tiket.kirim') }}" wire:navigate class="mt-3 inline-block text-sm text-blue-700 hover:underline">
                Kirim pengaduan pertama →
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($tikets as $tiket)
                @php [$sLabel, $sCls] = $statusCfg[$tiket->status]; @endphp
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <button wire:click="lihat({{ $tiket->id }})"
                        class="w-full text-left px-5 py-4 hover:bg-slate-50 transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-semibold text-slate-800">{{ $tiket->judul }}</p>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                                    @if ($tiket->prioritas === 'tinggi')
                                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-semibold text-red-600">Prioritas Tinggi</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $kategoriLabel[$tiket->kategori] }}
                                    @if ($tiket->menu_terkait) · {{ $tiket->menu_terkait }} @endif
                                    · {{ $tiket->created_at->format('d M Y') }}
                                </p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform mt-1
                                {{ $detailId === $tiket->id ? 'rotate-180' : '' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>

                    @if ($detailId === $tiket->id && $detail)
                        <div class="border-t border-slate-100 px-5 py-4 space-y-4">
                            {{-- Isi laporan --}}
                            <div class="rounded-lg bg-slate-50 p-4">
                                <p class="text-xs font-semibold text-slate-400 mb-1">Laporanmu:</p>
                                <p class="text-sm text-slate-700 whitespace-pre-wrap">{{ $detail->isi }}</p>
                            </div>

                            {{-- Balasan admin --}}
                            @if ($detail->balasan)
                                <div class="rounded-lg bg-blue-50 border border-blue-200 p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <p class="text-xs font-semibold text-blue-600">Balasan Admin</p>
                                        <p class="text-[10px] text-blue-400">
                                            {{ $detail->ditanganiOleh?->nama ?? 'Admin' }} ·
                                            {{ $detail->dibalas_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <p class="text-sm text-blue-800 whitespace-pre-wrap">{{ $detail->balasan }}</p>
                                </div>
                            @elseif ($detail->status === 'baru')
                                <p class="text-xs text-slate-400 italic">Belum ada balasan dari admin.</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($tikets->hasPages())
            <div class="mt-4">{{ $tikets->links() }}</div>
        @endif
    @endif
</div>
