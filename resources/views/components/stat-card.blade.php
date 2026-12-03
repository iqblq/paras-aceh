@props(['label', 'value', 'sub' => '', 'color' => 'blue'])

@php
$colors = [
    'blue'   => 'bg-blue-50 text-blue-700',
    'green'  => 'bg-green-50 text-green-700',
    'red'    => 'bg-red-50 text-red-600',
    'amber'  => 'bg-amber-50 text-amber-700',
    'purple' => 'bg-purple-50 text-purple-700',
    'indigo' => 'bg-indigo-50 text-indigo-700',
    'teal'   => 'bg-teal-50 text-teal-700',
    'slate'  => 'bg-slate-50 text-slate-500',
];
$cls = $colors[$color] ?? $colors['blue'];
@endphp

<div class="rounded-xl border border-slate-200 bg-white p-5">
    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $label }}</p>
    <p class="mt-1.5 text-2xl font-bold {{ $cls }} inline-block rounded-lg px-2 py-0.5">
        {{ $value }}
    </p>
    @if ($sub)
        <p class="mt-1 text-xs text-slate-400 truncate">{{ $sub }}</p>
    @endif
</div>
