<div class="relative" x-data @click.outside="$wire.open = false" wire:poll.5s>

    {{-- Tombol bel --}}
    <button wire:click="toggle"
        class="relative flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if ($unread > 0)
            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                {{ $unread > 9 ? '9+' : $unread }}
            </span>
        @endif
    </button>

    {{-- Dropdown --}}
    @if ($open)
        <div class="absolute right-0 top-11 z-50 w-80 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">

            {{-- Header --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <p class="text-sm font-semibold text-slate-800">
                    Notifikasi
                    @if ($unread > 0)
                        <span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-600">{{ $unread }}</span>
                    @endif
                </p>
                @if ($unread > 0)
                    <button wire:click="tandaiSemuaDibaca"
                        class="text-xs text-blue-600 hover:underline">
                        Tandai semua dibaca
                    </button>
                @endif
            </div>

            {{-- List --}}
            <div class="max-h-80 overflow-y-auto divide-y divide-slate-50">
                @forelse ($notifs as $notif)
                    @php
                        $tipeColor = match($notif->tipe) {
                            'sukses'    => 'bg-green-500',
                            'peringatan'=> 'bg-amber-500',
                            'error'     => 'bg-red-500',
                            default     => 'bg-blue-500',
                        };
                    @endphp
                    <div class="flex gap-3 px-4 py-3 {{ $notif->dibaca_at ? 'bg-white' : 'bg-blue-50' }} hover:bg-slate-50 transition">
                        {{-- Dot tipe --}}
                        <div class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $tipeColor }}"></div>

                        {{-- Konten --}}
                        <div class="flex-1 min-w-0">
                            @if ($notif->url)
                                <a href="{{ $notif->url }}" wire:click="tandaiDibaca({{ $notif->id }})" wire:navigate
                                    class="block text-sm font-medium text-slate-800 hover:text-blue-700 leading-snug">
                                    {{ $notif->judul }}
                                </a>
                            @else
                                <p class="text-sm font-medium text-slate-800 leading-snug">{{ $notif->judul }}</p>
                            @endif
                            <p class="mt-0.5 text-xs text-slate-500 line-clamp-2">{{ $notif->isi }}</p>
                            <div class="mt-1.5 flex items-center justify-between">
                                <p class="text-[10px] text-slate-400">{{ $notif->created_at->diffForHumans() }}</p>
                                <div class="flex gap-2">
                                    @if (! $notif->dibaca_at)
                                        <button wire:click="tandaiDibaca({{ $notif->id }})"
                                            class="text-[10px] text-blue-500 hover:underline">Tandai dibaca</button>
                                    @endif
                                    <button wire:click="hapus({{ $notif->id }})"
                                        class="text-[10px] text-slate-400 hover:text-red-500">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-sm text-slate-400">
                        Belum ada notifikasi.
                    </div>
                @endforelse
            </div>

            @if ($notifs->count() >= 20)
                <div class="border-t border-slate-100 px-4 py-2 text-center">
                    <span class="text-xs text-slate-400">Menampilkan 20 notifikasi terbaru</span>
                </div>
            @endif
        </div>
    @endif
</div>
