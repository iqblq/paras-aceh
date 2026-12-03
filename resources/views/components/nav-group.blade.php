@props(['label', 'icon' => 'circle', 'active' => false])

<div x-data="{ open: {{ $active ? 'true' : 'false' }} }">
    <button @click="open = !open"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
            {{ $active ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-800 hover:text-white' }}">
        <x-nav-icon :name="$icon" class="h-4 w-4 shrink-0"/>
        <span class="flex-1 text-left">{{ $label }}</span>
        <svg class="h-3.5 w-3.5 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-collapse class="mt-0.5 ml-4 space-y-0.5 border-l border-blue-700 pl-3">
        {{ $slot }}
    </div>
</div>
