@props(['route'])

@php
    $isActive = request()->routeIs($route);
    $url = Route::has($route) ? route($route) : '#';
@endphp

<a href="{{ $url }}" wire:navigate
    class="flex items-center gap-2 rounded-md px-3 py-1.5 text-sm transition
        {{ $isActive
            ? 'bg-blue-700 text-white font-medium'
            : 'text-blue-200 hover:bg-blue-800 hover:text-white' }}">
    {{ $slot }}
</a>
