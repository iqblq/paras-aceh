<div wire:poll.5s
     @open-chat.window="showPanel = true; $wire.set('showPanel', true)"
     @open-pengaduan.window="$wire.set('showPanel', false)">

    @if ($showPanel)
        <div class="fixed inset-0 z-40" wire:click="tutup"></div>

        <div class="fixed bottom-24 right-6 z-50 flex w-96 flex-col rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200"
             style="max-height: 580px;"
             wire:click.stop>

            {{-- ── Header ──────────────────────────────────────────── --}}
            <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-4 py-3">
                <div class="flex items-center gap-2">
                    @if ($view !== 'rooms')
                        <button wire:click="{{ $view === 'kelola_grup' ? 'backToChat' : 'backToRooms' }}"
                            class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                    @endif
                    <h2 class="text-sm font-semibold text-slate-800">
                        @if ($view === 'chat' && $room) {{ $room->displayName(auth()->id()) }}
                        @elseif ($view === 'new_chat') Kontak Baru
                        @elseif ($view === 'buat_grup') Buat Grup Baru
                        @elseif ($view === 'kelola_grup') Kelola Anggota
                        @else Chat
                        @endif
                    </h2>
                    @if ($view === 'chat' && $room && $room->type === 'group')
                        <span class="rounded-full {{ $room->dibuat_manual ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }} px-2 py-0.5 text-[10px] font-semibold">
                            {{ $room->dibuat_manual ? 'Grup' : 'Auto' }}
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-1.5">
                    {{-- Tombol Anggota Grup --}}
                    @if ($view === 'chat' && $room && $room->type === 'group')
                        <button wire:click="$toggle('showMembers')"
                            title="Lihat Anggota"
                            class="flex h-7 w-7 items-center justify-center rounded-md transition
                                {{ $showMembers ? 'bg-emerald-100 text-emerald-700' : 'text-slate-400 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </button>
                    @endif
                    {{-- Kelola Grup (admin manual grup) --}}
                    @if ($view === 'chat' && $isAdminRoom)
                        <button wire:click="bukaKelolaGrup"
                            title="Kelola Anggota"
                            class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    @endif
                    {{-- Tombol Hapus Semua Chat --}}
                    @if ($view === 'chat' && $room && $room->type === 'private' && $messages->isNotEmpty())
                        <button wire:click="$toggle('confirmHapusSemua')"
                            title="Hapus Semua Pesan"
                            class="flex h-7 w-7 items-center justify-center rounded-md transition
                                {{ $confirmHapusSemua ? 'bg-red-100 text-red-600' : 'text-slate-400 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    @endif
                    {{-- Tombol Buat Grup --}}
                    @if ($view === 'rooms')
                        <button wire:click="bukaBuatGrup"
                            title="Buat Grup"
                            class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </button>
                        <button wire:click="bukaNewChat"
                            title="Chat Baru"
                            class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    @endif
                    <button wire:click="tutup"
                        class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- ── Body ────────────────────────────────────────────── --}}
            <div class="flex min-h-0 flex-1 flex-col">

                {{-- ── VIEW: DAFTAR ROOM ───────────────────────────── --}}
                @if ($view === 'rooms')
                    @if ($rooms->isEmpty())
                        <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-slate-600">Belum ada percakapan</p>
                            <p class="mt-1 text-xs text-slate-400">Klik + untuk chat, atau ikon grup untuk buat grup baru.</p>
                        </div>
                    @else
                        <ul class="flex-1 divide-y divide-slate-100 overflow-y-auto">
                            @foreach ($rooms as $r)
                                <li wire:click="openRoom({{ $r->id }})"
                                    class="flex cursor-pointer items-start gap-3 px-4 py-3 hover:bg-slate-50 transition
                                        {{ $r->unread > 0 ? 'bg-emerald-50/40' : '' }}">
                                    <div class="shrink-0 flex h-10 w-10 items-center justify-center rounded-full text-sm font-bold
                                        {{ $r->type === 'group' ? ($r->dibuat_manual ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700') : 'bg-blue-100 text-blue-700' }}">
                                        @if ($r->type === 'group')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        @else
                                            {{ mb_substr($r->otherUser?->nama ?? '?', 0, 1) }}
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-1">
                                            <p class="truncate text-sm font-semibold {{ $r->unread > 0 ? 'text-slate-900' : 'text-slate-700' }}">
                                                {{ $r->displayName(auth()->id()) }}
                                            </p>
                                            @if ($r->lastMsg)
                                                <span class="shrink-0 text-[10px] text-slate-400">{{ $r->lastMsg->created_at->format('H:i') }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center justify-between gap-1 mt-0.5">
                                            <p class="truncate text-xs {{ $r->unread > 0 ? 'text-slate-700 font-medium' : 'text-slate-400' }}">
                                                @if ($r->lastMsg)
                                                    @if ($r->lastMsg->user_id === auth()->id()) <span class="text-slate-400">Anda: </span> @endif
                                                    {{ $r->lastMsg->isi }}
                                                @endif
                                            </p>
                                            @if ($r->unread > 0)
                                                <span class="shrink-0 flex h-4 min-w-4 items-center justify-center rounded-full bg-emerald-600 px-1 text-[9px] font-bold text-white">
                                                    {{ $r->unread > 99 ? '99+' : $r->unread }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($r->type === 'group')
                                            <p class="text-[10px] text-slate-400">{{ $r->members->count() }} anggota</p>
                                        @elseif ($r->otherUser)
                                            <p class="text-[10px] text-slate-400 truncate">{{ $r->otherUser->jabatan?->singkatan ?? 'Sekretaris' }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                {{-- ── VIEW: CHAT ROOM ─────────────────────────────── --}}
                @elseif ($view === 'chat' && $room)

                    {{-- Strip konfirmasi hapus semua --}}
                    @if ($confirmHapusSemua)
                        <div class="shrink-0 flex items-center justify-between gap-2 border-b border-red-100 bg-red-50 px-4 py-2">
                            <p class="text-xs text-red-700 font-medium">Hapus semua pesan di percakapan ini?</p>
                            <div class="flex gap-2 shrink-0">
                                <button wire:click="hapusSemuaChat" class="rounded-md bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700 transition">Ya, Hapus</button>
                                <button wire:click="$set('confirmHapusSemua', false)" class="rounded-md border border-slate-200 px-3 py-1 text-xs text-slate-600 hover:bg-slate-50 transition">Batal</button>
                            </div>
                        </div>
                    @endif

                    {{-- Panel Anggota --}}
                    @if ($showMembers && $room->type === 'group')
                        <div class="shrink-0 border-b border-slate-100 bg-slate-50 overflow-y-auto" style="max-height: 220px;">
                            <p class="px-4 pt-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                Anggota · {{ $room->members->count() }} orang
                            </p>
                            <ul class="divide-y divide-slate-100">
                                @foreach ($room->members->sortBy(fn($m) => $m->user?->jabatan?->level ?? 9) as $member)
                                    @if ($member->user)
                                        <li class="flex items-center gap-3 px-4 py-2.5">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                                {{ $member->user_id === auth()->id() ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                                {{ mb_substr($member->user->nama, 0, 1) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-medium text-slate-800">
                                                    {{ $member->user->nama }}
                                                    @if ($member->user_id === auth()->id()) <span class="text-[10px] text-emerald-600">(Anda)</span> @endif
                                                    @if ($member->is_admin) <span class="ml-1 rounded px-1 text-[9px] font-bold bg-purple-100 text-purple-700">Admin</span> @endif
                                                </p>
                                                <p class="truncate text-xs text-slate-400">{{ $member->user->jabatan?->singkatan ?? 'Sekretaris' }}</p>
                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Banner Pesan Disematkan --}}
                    @if ($room->pinnedMessage)
                        <div class="shrink-0 flex items-start gap-2 border-b border-amber-100 bg-amber-50 px-4 py-2">
                            <button class="flex min-w-0 flex-1 items-start gap-2 text-left"
                                @click="
                                    const el = document.getElementById('msg-{{ $room->pinned_message_id }}');
                                    if (el) {
                                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    }
                                ">
                                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                                </svg>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold text-amber-700">
                                        Disematkan · {{ $room->pinnedMessage->sender?->nama }}
                                    </p>
                                    <p class="truncate text-xs text-slate-700">{{ $room->pinnedMessage->isi }}</p>
                                </div>
                            </button>
                            <button wire:click="unpinMessage" title="Lepas Sematan"
                                class="shrink-0 text-amber-400 hover:text-amber-700 transition text-lg leading-none">×</button>
                        </div>
                    @endif

                    {{-- Messages area --}}
                    <div class="flex-1 overflow-y-auto px-4 py-3 space-y-2"
                         id="chat-messages"
                         x-data
                         x-init="$el.scrollTop = $el.scrollHeight"
                         @chat-scrolled.window="$nextTick(() => $el.scrollTop = $el.scrollHeight)">

                        @if ($hasMore)
                            <div class="text-center">
                                <button wire:click="loadMore" class="text-xs text-blue-600 hover:underline">Muat pesan sebelumnya</button>
                            </div>
                        @endif

                        @foreach ($messages as $msg)
                            @php
                                $isMine   = $msg->user_id === auth()->id();
                                $canAct   = $isMine && $msg->created_at->diffInMinutes(now()) <= 30;
                                $isEditing = $editId === $msg->id;
                            @endphp
                            <div id="msg-{{ $msg->id }}" class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} items-end gap-2 group/msg">
                                @if (! $isMine && $room->type === 'group')
                                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-600">
                                        {{ mb_substr($msg->sender->nama, 0, 1) }}
                                    </div>
                                @endif
                                <div class="max-w-[72%]">
                                    @if (! $isMine && $room->type === 'group')
                                        <p class="mb-0.5 text-[10px] text-slate-500 px-1">{{ $msg->sender->nama }}</p>
                                    @endif
                                    @if (! $isEditing)
                                        <div class="mb-1 flex justify-end gap-1 opacity-0 group-hover/msg:opacity-100 transition-opacity">
                                            {{-- Pin (semua pesan, tidak terbatas waktu) --}}
                                            @if ($room->pinned_message_id !== $msg->id)
                                                <button wire:click="pinMessage({{ $msg->id }})" title="Sematkan"
                                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-amber-100 hover:text-amber-600 transition">
                                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <button wire:click="unpinMessage" title="Lepas Sematan"
                                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-600 hover:bg-amber-200 transition">
                                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                                                    </svg>
                                                </button>
                                            @endif
                                            {{-- Edit & hapus (hanya pesan sendiri ≤30 menit) --}}
                                            @if ($canAct)
                                                <button wire:click="bukaEdit({{ $msg->id }})" title="Edit"
                                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </button>
                                                <button wire:click="hapusPesan({{ $msg->id }})" wire:confirm="Hapus pesan ini?" title="Hapus"
                                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-red-100 hover:text-red-600 transition">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($isEditing)
                                        <div class="space-y-1.5">
                                            <textarea wire:model="editContent" rows="2"
                                                class="w-full rounded-xl border border-emerald-400 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400 resize-none"
                                                style="min-width: 200px;"></textarea>
                                            <div class="flex justify-end gap-1.5">
                                                <button wire:click="batalEdit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50 transition">Batal</button>
                                                <button wire:click="simpanEdit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700 transition">Simpan</button>
                                            </div>
                                        </div>
                                    @else
                                        @php $isPinned = $room->pinned_message_id === $msg->id; @endphp
                                        <div class="rounded-2xl px-3 py-2 text-sm leading-relaxed
                                            {{ $isPinned
                                                ? ($isMine ? 'rounded-br-sm' : 'rounded-bl-sm') . ' bg-amber-100 text-slate-800'
                                                : ($isMine ? 'rounded-br-sm bg-emerald-600 text-white' : 'rounded-bl-sm bg-slate-100 text-slate-800') }}">
                                            {{ $msg->isi }}
                                        </div>
                                        <p class="mt-0.5 text-[10px] {{ $isMine ? 'text-right text-emerald-500' : 'text-slate-400' }} px-1">
                                            {{ $msg->created_at->format('H:i') }}
                                            @if ($msg->diedit_at) <span class="opacity-70">· diedit</span> @endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Input area --}}
                    <div class="shrink-0 border-t border-slate-100 px-3 py-3">
                        <div class="flex items-end gap-2">
                            <textarea wire:model="messageInput"
                                wire:keydown.enter.prevent="sendMessage"
                                placeholder="Tulis pesan..."
                                rows="1"
                                class="flex-1 resize-none rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
                                style="max-height: 80px; overflow-y: auto;"></textarea>
                            <button wire:click="sendMessage" wire:loading.attr="disabled"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-60 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1.5 text-center text-[10px] text-slate-400">Enter untuk kirim</p>
                    </div>

                {{-- ── VIEW: KONTAK BARU ───────────────────────────── --}}
                @elseif ($view === 'new_chat')
                    <div class="shrink-0 px-3 pt-3">
                        <input type="text" wire:model.live.debounce.300ms="searchKontak"
                            placeholder="Cari nama, jabatan, atau kantor..."
                            class="w-full rounded-lg border border-slate-300 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                    </div>
                    <ul class="flex-1 divide-y divide-slate-100 overflow-y-auto mt-2">
                        @forelse ($kontakList as $kontak)
                            <li wire:click="startChatWith({{ $kontak->id }})"
                                class="flex cursor-pointer items-center gap-3 px-4 py-3 hover:bg-slate-50 transition">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                    {{ mb_substr($kontak->nama, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $kontak->nama }}</p>
                                    <p class="truncate text-xs text-slate-400">{{ $kontak->jabatan?->singkatan ?? 'Sekretaris' }} · {{ $kontak->kantor()?->nama }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-slate-400">
                                {{ $searchKontak ? 'Kontak tidak ditemukan.' : 'Tidak ada kontak.' }}
                            </li>
                        @endforelse
                    </ul>

                {{-- ── VIEW: BUAT GRUP ─────────────────────────────── --}}
                @elseif ($view === 'buat_grup')
                    <div class="flex-1 overflow-y-auto px-4 pt-4 space-y-4">
                        {{-- Nama Grup --}}
                        <div>
                            <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama Grup</label>
                            <input type="text" wire:model="namaGrup"
                                placeholder="Nama grup..."
                                class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400
                                    {{ $errors->has('namaGrup') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                            @error('namaGrup') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Anggota terpilih --}}
                        @if (count($pilihanAnggota) > 0)
                            <div>
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                    Terpilih ({{ count($pilihanAnggota) }})
                                </p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($pilihanAnggota as $uid)
                                        @php $u = $kontakList->firstWhere('id', $uid) ?? \App\Models\User::find($uid); @endphp
                                        @if ($u)
                                            <span class="flex items-center gap-1 rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800">
                                                {{ $u->nama }}
                                                <button wire:click="togglePilihAnggota({{ $uid }})" class="text-purple-500 hover:text-purple-800">×</button>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                                @error('pilihanAnggota') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        {{-- Cari kontak --}}
                        <div>
                            <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Tambah Anggota</label>
                            <input type="text" wire:model.live.debounce.300ms="searchKontak"
                                placeholder="Cari nama..."
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400">
                        </div>

                        {{-- List kontak --}}
                        <ul class="divide-y divide-slate-100 rounded-xl border border-slate-200 overflow-hidden">
                            @forelse ($kontakList as $kontak)
                                @php $dipilih = in_array($kontak->id, $pilihanAnggota); @endphp
                                <li wire:click="togglePilihAnggota({{ $kontak->id }})"
                                    class="flex cursor-pointer items-center gap-3 px-3 py-2.5 hover:bg-slate-50 transition
                                        {{ $dipilih ? 'bg-purple-50' : '' }}">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                        {{ $dipilih ? 'bg-purple-600 text-white' : 'bg-blue-100 text-blue-700' }}">
                                        @if ($dipilih) ✓ @else {{ mb_substr($kontak->nama, 0, 1) }} @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-slate-800">{{ $kontak->nama }}</p>
                                        <p class="truncate text-xs text-slate-400">{{ $kontak->jabatan?->singkatan ?? 'Sekretaris' }}</p>
                                    </div>
                                </li>
                            @empty
                                <li class="px-4 py-6 text-center text-sm text-slate-400">Tidak ada kontak.</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Tombol Buat --}}
                    <div class="shrink-0 border-t border-slate-100 px-4 py-3">
                        <button wire:click="buatGrup" wire:loading.attr="disabled"
                            class="w-full rounded-lg bg-purple-700 py-2.5 text-sm font-semibold text-white hover:bg-purple-800 disabled:opacity-60 transition">
                            <span wire:loading.remove wire:target="buatGrup">Buat Grup ({{ count($pilihanAnggota) + 1 }} anggota)</span>
                            <span wire:loading wire:target="buatGrup">Membuat...</span>
                        </button>
                    </div>

                {{-- ── VIEW: KELOLA GRUP ───────────────────────────── --}}
                @elseif ($view === 'kelola_grup' && $room)

                    {{-- Tab --}}
                    <div class="shrink-0 flex border-b border-slate-100">
                        <button wire:click="$set('viewGrup','anggota')"
                            class="flex-1 py-2.5 text-xs font-semibold transition
                                {{ $viewGrup === 'anggota' ? 'border-b-2 border-purple-600 text-purple-700' : 'text-slate-500 hover:text-slate-700' }}">
                            Anggota ({{ $room->members->count() }})
                        </button>
                        <button wire:click="$set('viewGrup','tambah')"
                            class="flex-1 py-2.5 text-xs font-semibold transition
                                {{ $viewGrup === 'tambah' ? 'border-b-2 border-purple-600 text-purple-700' : 'text-slate-500 hover:text-slate-700' }}">
                            + Tambah Anggota
                        </button>
                    </div>

                    @if ($viewGrup === 'anggota')
                        <ul class="flex-1 divide-y divide-slate-100 overflow-y-auto">
                            @foreach ($room->members->sortBy(fn($m) => $m->user?->nama) as $member)
                                @if ($member->user)
                                    <li class="flex items-center gap-3 px-4 py-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                            {{ $member->user_id === auth()->id() ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ mb_substr($member->user->nama, 0, 1) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-slate-800">
                                                {{ $member->user->nama }}
                                                @if ($member->user_id === auth()->id()) <span class="text-[10px] text-emerald-600">(Anda)</span> @endif
                                            </p>
                                            <p class="truncate text-xs text-slate-400">{{ $member->user->jabatan?->singkatan ?? 'Sekretaris' }}</p>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            @if ($member->is_admin)
                                                <span class="rounded px-1.5 py-0.5 text-[10px] font-bold bg-purple-100 text-purple-700">Admin</span>
                                            @endif
                                            @if ($member->user_id !== auth()->id())
                                                <button wire:click="toggleAdminAnggota({{ $member->id }})"
                                                    title="{{ $member->is_admin ? 'Cabut Admin' : 'Jadikan Admin' }}"
                                                    class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-purple-50 hover:text-purple-600 transition">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                    </svg>
                                                </button>
                                                <button wire:click="keluarkanAnggota({{ $member->id }})"
                                                    wire:confirm="Keluarkan {{ $member->user->nama }} dari grup?"
                                                    title="Keluarkan"
                                                    class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-red-50 hover:text-red-600 transition">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        {{-- Tab: Tambah Anggota --}}
                        <div class="shrink-0 px-3 pt-3">
                            <input type="text" wire:model.live.debounce.300ms="searchTambah"
                                placeholder="Cari nama atau jabatan..."
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400">
                        </div>
                        <ul class="flex-1 divide-y divide-slate-100 overflow-y-auto mt-2">
                            @forelse ($kontakTambah as $kontak)
                                <li class="flex items-center gap-3 px-4 py-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                        {{ mb_substr($kontak->nama, 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-slate-800">{{ $kontak->nama }}</p>
                                        <p class="truncate text-xs text-slate-400">{{ $kontak->jabatan?->singkatan ?? 'Sekretaris' }}</p>
                                    </div>
                                    <button wire:click="tambahKeGrup({{ $kontak->id }})"
                                        class="shrink-0 rounded-lg bg-purple-100 px-3 py-1.5 text-xs font-semibold text-purple-700 hover:bg-purple-200 transition">
                                        + Tambah
                                    </button>
                                </li>
                            @empty
                                <li class="px-4 py-8 text-center text-sm text-slate-400">
                                    {{ $searchTambah ? 'Tidak ditemukan.' : 'Semua kontak sudah menjadi anggota.' }}
                                </li>
                            @endforelse
                        </ul>
                    @endif

                    {{-- Tombol Hapus Grup (hanya di tab Anggota) --}}
                    @if ($viewGrup === 'anggota')
                        <div class="shrink-0 border-t border-slate-100 px-4 py-3">
                            @if (! $confirmHapusGrup)
                                <button wire:click="$set('confirmHapusGrup', true)"
                                    class="w-full text-xs text-red-500 hover:text-red-700 transition py-1">
                                    Hapus Grup Ini
                                </button>
                            @else
                                <div class="flex items-center gap-2">
                                    <p class="flex-1 text-xs text-red-700 font-medium">Hapus grup dan semua pesannya?</p>
                                    <button wire:click="hapusGrup" wire:loading.attr="disabled"
                                        class="shrink-0 rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 transition">
                                        Ya, Hapus
                                    </button>
                                    <button wire:click="$set('confirmHapusGrup', false)"
                                        class="shrink-0 rounded-md border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50 transition">
                                        Batal
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif

                @endif
            </div>
        </div>
    @endif
</div>
