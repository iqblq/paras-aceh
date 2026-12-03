<div wire:poll.5s="refreshBadges">
    @php $isSuperadmin = auth()->user()->isSuperadmin(); @endphp

    {{-- FAB Container --}}
    <div class="fixed bottom-6 right-6 z-40"
         x-data="{ open: false }"
         @mouseenter="open = true"
         @mouseleave="open = false"
         @focusout.window="open = false">

        {{-- ── Sub-buttons (¼ lingkaran ke kiri-atas) ──────────────── --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-75"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-75"
             class="absolute bottom-0 right-0"
             x-cloak>

            {{-- Tombol Chat (lurus ke atas, 90°) --}}
            <div class="absolute group" style="bottom: 72px; right: 0;">
                <button @click="$dispatch('open-chat'); open = false"
                    class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg hover:bg-emerald-700 transition-all duration-150 ring-2 ring-white/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    @if ($chatBadge > 0)
                        <span class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold ring-1 ring-white">
                            {{ $chatBadge > 99 ? '99+' : $chatBadge }}
                        </span>
                    @endif
                </button>
                {{-- Tooltip --}}
                <span class="pointer-events-none absolute right-14 top-1/2 -translate-y-1/2 whitespace-nowrap rounded-md bg-slate-800/90 px-2 py-1 text-xs text-white opacity-0 group-hover:opacity-100 transition-opacity duration-150 shadow">
                    Chat
                </span>
            </div>

            {{-- Tombol Pengaduan & Usulan (diagonal, 135°) — hanya untuk non-Superadmin --}}
            @if (! $isSuperadmin)
                <div class="absolute group" style="bottom: 52px; right: 52px;">
                    <button @click="$dispatch('open-pengaduan'); open = false"
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-700 text-white shadow-lg hover:bg-blue-800 transition-all duration-150 ring-2 ring-white/30">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        @if ($pengaduanBadge > 0)
                            <span class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full px-1 text-[9px] font-bold ring-1 ring-white
                                {{ Tiket::where('user_id', auth()->id())->where('status', 'selesai')->whereNull('feedback_action')->exists() ? 'bg-amber-500 animate-pulse' : 'bg-red-500' }}">
                                {{ $pengaduanBadge > 9 ? '9+' : $pengaduanBadge }}
                            </span>
                        @endif
                    </button>
                    {{-- Tooltip --}}
                    <span class="pointer-events-none absolute bottom-full right-1/2 translate-x-1/2 mb-2 whitespace-nowrap rounded-md bg-slate-800/90 px-2 py-1 text-xs text-white opacity-0 group-hover:opacity-100 transition-opacity duration-150 shadow">
                        Pengaduan & Usulan
                    </span>
                </div>
            @endif
        </div>

        {{-- ── Tombol Toggle Utama ───────────────────────────────────── --}}
        <button @click="open = !open"
            class="relative flex h-14 w-14 items-center justify-center rounded-full bg-slate-700 text-white shadow-xl ring-2 ring-white/20 hover:bg-slate-600 transition-all duration-200"
            title="Menu Cepat">
            {{-- Icon --}}
            <svg class="h-6 w-6 transition-transform duration-200" :class="{ 'rotate-45': open }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>

            {{-- Badge total --}}
            @php $totalBadge = $pengaduanBadge + $chatBadge; @endphp
            @if ($totalBadge > 0)
                <span class="absolute -top-1 -right-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold ring-2 ring-white">
                    {{ $totalBadge > 99 ? '99+' : $totalBadge }}
                </span>
            @endif
        </button>

    </div>
</div>
