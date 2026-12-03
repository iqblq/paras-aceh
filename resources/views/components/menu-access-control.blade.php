@props(['menu', 'current', 'readonly' => false, 'action' => 'setJabatanAccess'])
{{--
  $current:
    null          = ✕ (tidak ada akses)
    'granted'     = ✓ tanpa level (untuk menu non-has_access_level)
    'operator'    = ✓ + Operator
    'verifikator' = ✓ + Verifikator
    'monitor'     = ✓ + Monitor
--}}

@php
$isActive  = $current !== null;
$level     = in_array($current, ['operator', 'verifikator', 'monitor']) ? $current : null;

// Saat ✓ diklik dari state aktif: pertahankan level. Saat dari ✕: auto-M
$activateLevel = $isActive ? ($level ?? 'granted') : 'monitor';
@endphp

<div class="flex items-center gap-1.5 shrink-0">

    {{-- Toggle ✕ / ✓ --}}
    <div class="flex overflow-hidden rounded-lg border border-slate-200">
        {{-- ✕ --}}
        <button
            @if(! $readonly) wire:click="{{ $action }}({{ $menu->id }}, null)" @endif
            title="Tidak ada akses"
            class="flex h-7 w-8 items-center justify-center text-xs font-bold transition
                {{ ! $isActive
                    ? 'bg-red-100 text-red-600'
                    : 'bg-white text-slate-300 hover:bg-red-50 hover:text-red-400' }}
                {{ $readonly ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
            ✕
        </button>

        {{-- ✓ (klik dari ✕ → auto Monitor; klik dari aktif → tidak berubah) --}}
        <button
            @if(! $readonly) wire:click="{{ $action }}({{ $menu->id }}, '{{ $activateLevel }}')" @endif
            title="{{ $isActive ? 'Akses aktif' : 'Aktifkan (otomatis Monitor)' }}"
            class="flex h-7 w-8 items-center justify-center text-xs font-bold transition border-l border-slate-200
                {{ $isActive
                    ? 'bg-green-100 text-green-700'
                    : 'bg-white text-slate-300 hover:bg-green-50 hover:text-green-500' }}
                {{ $readonly ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
            ✓
        </button>
    </div>

    {{-- Level O / V / M (hanya untuk menu dengan has_access_level) --}}
    @if ($menu->has_access_level)
        <div class="flex overflow-hidden rounded-lg border border-slate-200 transition
            {{ ! $isActive ? 'opacity-30 pointer-events-none select-none' : '' }}">
            @foreach (['operator' => ['O','bg-green-100 text-green-700'], 'verifikator' => ['V','bg-purple-100 text-purple-700'], 'monitor' => ['M','bg-teal-100 text-teal-700']] as $val => [$label, $activeCls])
                <button
                    @if(! $readonly && $isActive) wire:click="{{ $action }}({{ $menu->id }}, '{{ $val }}')" @endif
                    title="{{ ucfirst($val) }}"
                    class="flex h-7 w-7 items-center justify-center text-[11px] font-bold transition
                        {{ $loop->first ? '' : 'border-l border-slate-200' }}
                        {{ $level === $val ? $activeCls : 'bg-white text-slate-400 hover:bg-slate-50' }}
                        {{ $readonly || ! $isActive ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    @endif

</div>
