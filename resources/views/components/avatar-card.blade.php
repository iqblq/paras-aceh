@props(['avatar'])

<div class="group relative flex flex-col items-center gap-1.5 rounded-xl border border-slate-200 bg-white p-2.5 text-center">
    <img
        src="{{ asset('images/avatars/' . $avatar->filename) }}"
        alt="Avatar"
        class="h-14 w-14 rounded-full object-cover bg-slate-100"
        onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'"
    >
    <p class="text-[10px] text-slate-500">
        @if ($avatar->is_silhouette)
            Siluet
        @else
            {{ $avatar->umur_min }}–{{ $avatar->umur_max }} thn
        @endif
    </p>

    {{-- Tombol hapus (muncul saat hover) --}}
    <button
        wire:click="hapus({{ $avatar->id }})"
        wire:confirm="Hapus avatar ini?"
        class="absolute -right-1.5 -top-1.5 hidden h-5 w-5 items-center justify-center rounded-full bg-red-500 text-white shadow group-hover:flex">
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
