@props(['menuId', 'override'])
{{--
  $override = null  → ikut jabatan (abu)
  $override = true  → paksa tampil (hijau)
  $override = false → paksa sembunyi (merah)
--}}
<div class="flex rounded-lg border border-slate-200 overflow-hidden text-xs">
    <button
        wire:click="setUserOverride({{ $menuId }}, null)"
        title="Ikut setting jabatan"
        class="px-2.5 py-1.5 transition {{ $override === null ? 'bg-slate-300 text-slate-700 font-semibold' : 'bg-white text-slate-400 hover:bg-slate-50' }}">
        —
    </button>
    <button
        wire:click="setUserOverride({{ $menuId }}, true)"
        title="Paksa tampil"
        class="px-2.5 py-1.5 transition border-l border-slate-200 {{ $override === true ? 'bg-green-500 text-white font-semibold' : 'bg-white text-slate-400 hover:bg-slate-50' }}">
        ✓
    </button>
    <button
        wire:click="setUserOverride({{ $menuId }}, false)"
        title="Paksa sembunyikan"
        class="px-2.5 py-1.5 transition border-l border-slate-200 {{ $override === false ? 'bg-red-400 text-white font-semibold' : 'bg-white text-slate-400 hover:bg-slate-50' }}">
        ✕
    </button>
</div>
