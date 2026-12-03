@props(['route', 'icon' => 'circle'])

@php
    $isActive = request()->routeIs($route);
    $url = Route::has($route) ? route($route) : '#';
@endphp

<a href="{{ $url }}" wire:navigate
    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
        {{ $isActive
            ? 'bg-blue-700 text-white'
            : 'text-blue-100 hover:bg-blue-800 hover:text-white' }}">
    <x-nav-icon :name="$icon" class="h-4 w-4 shrink-0"/>
    {{ $slot }}
</a>
