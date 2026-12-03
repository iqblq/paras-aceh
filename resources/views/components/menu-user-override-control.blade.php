@props(['menu', 'override', 'jabatanAccess' => null])
{{--
  $jabatanAccess: null|'granted'|'operator'|'verifikator'|'monitor'
    → hak akses dari jabatan user (sebelum override), ditampilkan sebagai referensi
  $override: null = ikut jabatan; ['can_access' => bool, 'access_level' => ?string]
--}}

@php
$inherited = $override === null;
$revoked   = ! $inherited && $override['can_access'] === false;
$granted   = ! $inherited && $override['can_access'] === true;
$level     = $granted ? ($override['access_level'] ?? null) : null;

// Saat ✓ diklik dari — atau ✕: auto-M. Dari sudah aktif: pertahankan level.
$grantLevel = $granted ? ($level ?? 'monitor') : 'monitor';

// Label + warna per level
$levelDisplay = [
    'operator'    => ['O', 'bg-green-100 text-green-700'],
    'verifikator' => ['V', 'bg-purple-100 text-purple-700'],
    'monitor'     => ['M', 'bg-teal-100 text-teal-700'],
    'granted'     => ['✓', 'bg-blue-100 text-blue-700'],
];
@endphp

<div class="flex items-center gap-3 shrink-0">

    {{-- Kolom "Dari Jabatan" (referensi, read-only) --}}
    <div class="flex items-center gap-1 min-w-[60px]">
        <span class="text-[10px] text-slate-400 whitespace-nowrap">Jabatan:</span>
        @if ($jabatanAccess && isset($levelDisplay[$jabatanAccess]))
            @php [$jLabel, $jCls] = $levelDisplay[$jabatanAccess]; @endphp
            <span class="flex h-6 w-6 items-center justify-center rounded text-[11px] font-bold {{ $jCls }}"
                title="Akses dari jabatan: {{ ucfirst($jabatanAccess) }}">
                {{ $jLabel }}
            </span>
        @else
            {{-- ✕ abu = tidak ada akses dari jabatan (belum dikonfigurasi) --}}
            <span class="flex h-6 w-6 items-center justify-center rounded text-[11px] font-bold bg-slate-100 text-slate-400"
                title="Jabatan tidak memiliki akses ke menu ini">
                ✕
            </span>
        @endif
    </div>

    {{-- Garis pemisah --}}
    <div class="h-6 w-px bg-slate-200"></div>

    {{-- Override: — / ✕ / ✓ --}}
    <div class="flex overflow-hidden rounded-lg border border-slate-200">
        {{-- — Ikut jabatan --}}
        <button
            wire:click="setUserOverride({{ $menu->id }}, null)"
            title="Ikut setting jabatan"
            class="flex h-7 w-8 items-center justify-center text-xs font-bold transition
                {{ $inherited
                    ? 'bg-slate-200 text-slate-600'
                    : 'bg-white text-slate-300 hover:bg-slate-100 hover:text-slate-500' }}">
            —
        </button>

        {{-- ✕ Paksa sembunyi --}}
        <button
            wire:click="setUserOverride({{ $menu->id }}, false)"
            title="Paksa sembunyikan (timpa akses jabatan)"
            class="flex h-7 w-8 items-center justify-center text-xs font-bold transition border-l border-slate-200
                {{ $revoked
                    ? 'bg-red-100 text-red-600'
                    : 'bg-white text-slate-300 hover:bg-red-50 hover:text-red-400' }}">
            ✕
        </button>

        {{-- ✓ Paksa tampil (auto-M saat baru diaktifkan) --}}
        <button
            wire:click="setUserOverride({{ $menu->id }}, true, '{{ $grantLevel }}')"
            title="{{ $granted ? 'Akses aktif' : 'Aktifkan (otomatis Monitor)' }}"
            class="flex h-7 w-8 items-center justify-center text-xs font-bold transition border-l border-slate-200
                {{ $granted
                    ? 'bg-green-100 text-green-700'
                    : 'bg-white text-slate-300 hover:bg-green-50 hover:text-green-500' }}">
            ✓
        </button>
    </div>

    {{-- Level O / V / M (hanya jika has_access_level) --}}
    @if ($menu->has_access_level)
        <div class="flex overflow-hidden rounded-lg border border-slate-200 transition
            {{ ! $granted ? 'opacity-30 pointer-events-none select-none' : '' }}">
            @foreach (['operator' => ['O','bg-green-100 text-green-700'], 'verifikator' => ['V','bg-purple-100 text-purple-700'], 'monitor' => ['M','bg-teal-100 text-teal-700']] as $val => [$lbl, $activeCls])
                <button
                    @if($granted) wire:click="setUserOverride({{ $menu->id }}, true, '{{ $val }}')" @endif
                    title="{{ ucfirst($val) }}"
                    class="flex h-7 w-7 items-center justify-center text-[11px] font-bold transition
                        {{ $loop->first ? '' : 'border-l border-slate-200' }}
                        {{ $level === $val ? $activeCls : 'bg-white text-slate-400 hover:bg-slate-50' }}
                        {{ ! $granted ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                    {{ $lbl }}
                </button>
            @endforeach
        </div>
    @endif

</div>
