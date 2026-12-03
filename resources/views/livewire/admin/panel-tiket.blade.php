<div>
    @php
        $statusCfg     = ['baru'=>['Baru','bg-blue-100 text-blue-700'],'diproses'=>['Diproses','bg-amber-100 text-amber-700'],'selesai'=>['Selesai','bg-green-100 text-green-700'],'ditutup'=>['Ditutup','bg-slate-100 text-slate-500']];
        $prioritasCfg  = ['tinggi'=>['Tinggi','text-red-600 font-semibold'],'sedang'=>['Sedang','text-amber-600'],'rendah'=>['Rendah','text-slate-500']];
        $kategoriLabel = ['kendala_menu'=>'Kendala Menu','usulan'=>'Usulan','pertanyaan'=>'Pertanyaan','lainnya'=>'Lainnya'];
        $prAdminLabel  = ['tinggi'=>'Tinggi (1–3 hari)','sedang'=>'Sedang (4–10 hari)','rendah'=>'Rendah (11–30 hari)'];
    @endphp

    {{-- Header --}}
    <div class="mb-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800">Pengaduan & Usulan</h1>
                <p class="mt-0.5 text-sm text-slate-500">Kelola pengaduan & usulan dari seluruh pengguna.</p>
            </div>
            <div class="flex gap-2">
                <select wire:model.live="filterStatus"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">Semua Status</option>
                    <option value="baru">Baru</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai (Menunggu Feedback)</option>
                    <option value="ditutup">Ditutup</option>
                </select>
                <select wire:model.live="filterKategori"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">Semua Kategori</option>
                    <option value="kendala_menu">Kendala Menu</option>
                    <option value="usulan">Usulan</option>
                    <option value="pertanyaan">Pertanyaan</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-4 flex flex-wrap gap-3">
            @if ($counts['baru'] > 0)
                <div class="flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2">
                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                    <span class="text-sm font-semibold text-blue-700">{{ $counts['baru'] }} belum ditangani</span>
                </div>
            @endif
            @if ($counts['revisi'] > 0)
                <div class="flex items-center gap-2 rounded-lg border border-orange-200 bg-orange-50 px-3 py-2">
                    <span class="h-2 w-2 rounded-full bg-orange-500 animate-pulse"></span>
                    <span class="text-sm font-semibold text-orange-700">{{ $counts['revisi'] }} revisi diminta user</span>
                </div>
            @endif
            @if ($counts['diproses'] > 0)
                <div class="flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    <span class="text-sm font-semibold text-amber-700">{{ $counts['diproses'] }} sedang diproses</span>
                </div>
            @endif
            @if ($counts['selesai'] > 0)
                <div class="flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    <span class="text-sm font-semibold text-green-700">{{ $counts['selesai'] }} menunggu feedback user</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        @if ($tikets->isEmpty())
            <div class="px-5 py-12 text-center text-sm text-slate-400">Tidak ada tiket ditemukan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50">
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Pengirim</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Pengaduan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Progres</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Deadline</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($tikets as $tiket)
                            @php
                                [$sLabel, $sCls] = $statusCfg[$tiket->status];
                                [$pLabel, $pCls] = $prioritasCfg[$tiket->prioritas];
                                $isRevisi = $tiket->feedback_action === 'revisi' && $tiket->status === 'diproses';
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition
                                {{ $tiket->status === 'baru' ? 'bg-blue-50/30' : '' }}
                                {{ $isRevisi ? 'bg-orange-50/40' : '' }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-800">{{ $tiket->user->nama }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ $tiket->user->jabatan?->singkatan ?? 'Sekretaris' }} ·
                                        {{ $tiket->user->kantor()?->nama }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-medium text-slate-800 truncate">{{ $tiket->judul }}</p>
                                    <div class="flex flex-wrap items-center gap-1 mt-0.5">
                                        <span class="text-xs text-slate-400">{{ $kategoriLabel[$tiket->kategori] }}</span>
                                        @if ($tiket->prioritas_admin)
                                            <span class="rounded px-1 py-0 text-[10px] font-semibold bg-slate-100 text-slate-600">
                                                Admin: {{ ucfirst($tiket->prioritas_admin) }}
                                            </span>
                                        @endif
                                        @if ($isRevisi)
                                            <span class="rounded px-1.5 py-0.5 text-[10px] font-bold bg-orange-100 text-orange-700 animate-pulse">
                                                ↩ Revisi diminta
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                                    @if ($tiket->status === 'selesai' && $tiket->auto_tutup_at)
                                        <p class="mt-0.5 text-[10px] text-amber-600">
                                            Auto tutup {{ $tiket->auto_tutup_at->format('d M, H:i') }}
                                        </p>
                                    @endif
                                    @if ($tiket->balasan)
                                        <p class="mt-0.5 text-[10px] text-green-600">✓ Ada keterangan</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2 min-w-24">
                                        <div class="h-1.5 flex-1 rounded-full bg-slate-100">
                                            <div class="h-1.5 rounded-full {{ $tiket->persentase_progres >= 100 ? 'bg-green-500' : 'bg-blue-500' }}"
                                                style="width: {{ $tiket->persentase_progres }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-600 w-8 text-right">{{ $tiket->persentase_progres }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($tiket->deadline)
                                        @php
                                            $hariSisa = now()->startOfDay()->diffInDays($tiket->deadline->startOfDay(), false);
                                            $deadlineCls = $hariSisa <= 0 ? 'text-red-600 font-semibold' : ($hariSisa <= 3 ? 'text-red-500' : ($hariSisa <= 10 ? 'text-amber-600' : 'text-slate-600'));
                                        @endphp
                                        <p class="text-xs {{ $deadlineCls }}">{{ $tiket->deadline->format('d M Y') }}</p>
                                        <p class="text-[10px] text-slate-400">
                                            {{ $hariSisa > 0 ? $hariSisa . ' hari lagi' : ($hariSisa === 0 ? 'Hari ini' : abs($hariSisa) . ' hari lewat') }}
                                        </p>
                                    @else
                                        <span class="text-xs text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <p class="text-xs text-slate-500">{{ $tiket->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button wire:click="bukaDetail({{ $tiket->id }})"
                                            title="Lihat Detail"
                                            class="flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-500 hover:bg-slate-100 transition">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        @if ($tiket->status === 'selesai')
                                            <button wire:click="finalisasi({{ $tiket->id }})"
                                                wire:confirm="Finalisasi dan tutup tiket ini sekarang?"
                                                title="Finalisasi Tiket"
                                                class="flex h-8 items-center gap-1 rounded-md border border-green-200 bg-green-50 px-2.5 text-xs font-semibold text-green-700 hover:bg-green-100 transition">
                                                ✓ Finalisasi
                                            </button>
                                        @endif
                                        @if ($tiket->status === 'ditutup')
                                            <span class="rounded-md border border-slate-100 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-400 cursor-default">
                                                Ditutup
                                            </span>
                                        @else
                                        <button wire:click="bukaEdit({{ $tiket->id }})"
                                            title="Tindak Lanjut"
                                            class="flex h-8 items-center gap-1 rounded-md border px-2.5
                                                {{ $tiket->status === 'baru' ? 'border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100' : ($isRevisi ? 'border-orange-200 bg-orange-50 text-orange-700 hover:bg-orange-100' : 'border-slate-200 text-slate-600 hover:bg-slate-50') }} transition text-xs font-medium">
                                            {{ $tiket->balasan ? 'Edit' : 'Tindak Lanjut' }}
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($tikets->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $tikets->links() }}</div>
            @endif
        @endif
    </div>

    {{-- ══ Modal: Lihat Detail ══════════════════════════════════════════ --}}
    @if ($viewId && $viewTiket)
        @php
            $vt = $viewTiket;
            [$sLabel, $sCls] = $statusCfg[$vt->status];
            [$pLabel, $pCls] = $prioritasCfg[$vt->prioritas];
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="tutupDetail"></div>
            <div class="relative w-full max-w-xl rounded-2xl bg-white shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">Detail Pengaduan</h3>
                    <button wire:click="tutupDetail" class="text-slate-400 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-5 space-y-5" style="max-height: 70vh;">
                    {{-- Pengirim --}}
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                            {{ mb_substr($vt->user->nama, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $vt->user->nama }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $vt->user->jabatan?->singkatan ?? 'Sekretaris' }} ·
                                {{ $vt->user->kantor()?->nama }}
                            </p>
                        </div>
                    </div>

                    {{-- Info Tiket --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-slate-400 mb-0.5">Kategori</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $kategoriLabel[$vt->kategori] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 mb-0.5">Prioritas User</p>
                            <p class="text-sm {{ $pCls }}">{{ $pLabel }}</p>
                        </div>
                        @if ($vt->prioritas_admin)
                            <div>
                                <p class="text-xs text-slate-400 mb-0.5">Prioritas Admin</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $prAdminLabel[$vt->prioritas_admin] }}</p>
                            </div>
                        @endif
                        @if ($vt->deadline)
                            <div>
                                <p class="text-xs text-slate-400 mb-0.5">Target Penyelesaian</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $vt->deadline->format('d M Y') }}</p>
                            </div>
                        @endif
                        @if ($vt->menu_terkait)
                            <div class="col-span-2">
                                <p class="text-xs text-slate-400 mb-0.5">Menu Terkait</p>
                                <p class="text-sm font-medium text-slate-700">{{ $vt->menu_terkait }}</p>
                            </div>
                        @endif
                        <div class="col-span-2">
                            <p class="text-xs text-slate-400 mb-0.5">Tanggal Kirim</p>
                            <p class="text-sm text-slate-700">{{ $vt->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">Judul</p>
                        <p class="text-sm font-semibold text-slate-800">{{ $vt->judul }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Penjelasan</p>
                        <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600 leading-relaxed max-h-48 overflow-y-auto whitespace-pre-wrap">{{ $vt->isi }}</div>
                    </div>

                    {{-- Feedback user (jika ada) --}}
                    @if ($vt->feedback_user)
                        <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-xs font-bold text-orange-700 uppercase tracking-wide">Feedback / Revisi dari User</p>
                                <span class="text-[10px] text-orange-600">{{ $vt->feedback_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $vt->feedback_user }}</p>
                        </div>
                    @endif

                    {{-- Status & Progres --}}
                    <div class="rounded-xl border border-slate-200 p-4 space-y-3">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Status Penanganan</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Status</span>
                            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                        </div>
                        @if ($vt->status === 'selesai' && $vt->auto_tutup_at)
                            <p class="text-xs text-amber-600">
                                Auto tutup: {{ $vt->auto_tutup_at->format('d M Y, H:i') }}
                            </p>
                        @endif
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm text-slate-600">Progres</span>
                                <span class="text-sm font-bold text-slate-800">{{ $vt->persentase_progres }}%</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-slate-100">
                                <div class="h-3 rounded-full transition-all
                                    {{ $vt->persentase_progres >= 100 ? 'bg-green-500' : ($vt->persentase_progres >= 50 ? 'bg-blue-500' : 'bg-amber-400') }}"
                                    style="width: {{ $vt->persentase_progres }}%"></div>
                            </div>
                        </div>
                        @if ($vt->balasan)
                            <div>
                                <p class="text-xs text-slate-400 mb-1">Keterangan</p>
                                <div class="rounded-lg bg-green-50 border border-green-100 px-4 py-3 text-sm text-slate-700 leading-relaxed max-h-32 overflow-y-auto whitespace-pre-wrap">{{ $vt->balasan }}</div>
                                @if ($vt->dibalas_at)
                                    <p class="mt-1.5 text-xs text-slate-400">
                                        Oleh {{ $vt->ditanganiOleh?->nama ?? 'Admin' }} · {{ $vt->dibalas_at->format('d M Y, H:i') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="border-t border-slate-100 px-6 py-4 flex justify-between items-center">
                    <div class="flex gap-2">
                        @if ($vt->status !== 'ditutup')
                            <button wire:click="bukaEdit({{ $vt->id }})"
                                class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                                Tindak Lanjut
                            </button>
                        @endif
                        @if ($vt->status === 'selesai')
                            <button wire:click="finalisasi({{ $vt->id }})"
                                wire:confirm="Finalisasi dan tutup tiket ini sekarang?"
                                class="rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-100 transition">
                                ✓ Finalisasi
                            </button>
                        @endif
                    </div>
                    <button wire:click="tutupDetail"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ══ Modal: Tindak Lanjut ════════════════════════════════════════ --}}
    @if ($editId)
        @php $et = $tikets->firstWhere('id', $editId) ?? \App\Models\Tiket::find($editId); @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="tutupEdit"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden"
                x-data="{ status: @entangle('editStatus').live }">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Tindak Lanjut</h3>
                        <p class="text-xs text-slate-400 mt-0.5 truncate max-w-xs">{{ $et?->judul }}</p>
                    </div>
                    <button wire:click="tutupEdit" class="text-slate-400 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-5 space-y-4" style="max-height: 65vh;">
                    {{-- Penjelasan user --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Penjelasan Pengguna</p>
                        <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600 max-h-24 overflow-y-auto leading-relaxed whitespace-pre-wrap">{{ $et?->isi }}</div>
                    </div>

                    {{-- Feedback user (jika ada) --}}
                    @if ($et?->feedback_user)
                        <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3">
                            <p class="text-[10px] font-bold text-orange-700 uppercase tracking-wide mb-1">Catatan Revisi dari User</p>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $et->feedback_user }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Status (tidak ada Baru) --}}
                        <div>
                            <label class="block mb-1.5 text-sm font-medium text-slate-700">Status</label>
                            <select wire:model.live="editStatus" x-model="status"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditutup">Ditutup (Finalisasi)</option>
                            </select>
                        </div>

                        {{-- Prioritas Admin --}}
                        <div>
                            <label class="block mb-1.5 text-sm font-medium text-slate-700">Prioritas Admin</label>
                            <select wire:model="editPrioritasAdmin"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <option value="">— Pilih —</option>
                                <option value="rendah">Rendah (11–30 hari)</option>
                                <option value="sedang">Sedang (4–10 hari)</option>
                                <option value="tinggi">Tinggi (1–3 hari)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Hanya muncul saat Diproses: Progres + Deadline --}}
                    <div x-show="status === 'diproses'" x-cloak class="space-y-4">
                        {{-- Persentase Progres --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-medium text-slate-700">Persentase Progres</label>
                                <span class="text-sm font-bold text-blue-700">{{ $editProgres }}%</span>
                            </div>
                            <input type="range" wire:model.live="editProgres"
                                min="0" max="99" step="5"
                                class="w-full h-2 rounded-lg appearance-none cursor-pointer bg-slate-200 accent-blue-600">
                            <div class="mt-2 h-2.5 w-full rounded-full bg-slate-100">
                                <div class="h-2.5 rounded-full transition-all
                                    {{ $editProgres >= 75 ? 'bg-blue-500' : ($editProgres >= 50 ? 'bg-blue-400' : 'bg-amber-400') }}"
                                    style="width: {{ $editProgres }}%"></div>
                            </div>
                            <div class="flex justify-between mt-1 text-[10px] text-slate-400">
                                <span>0%</span><span>25%</span><span>50%</span><span>75%</span><span>99%</span>
                            </div>
                        </div>

                        {{-- Deadline --}}
                        <div>
                            <label class="block mb-1.5 text-sm font-medium text-slate-700">
                                Target Penyelesaian (Deadline)
                                @if ($editPrioritasAdmin === 'tinggi')
                                    <span class="text-red-500 font-normal text-xs">(1–3 hari dari sekarang)</span>
                                @elseif ($editPrioritasAdmin === 'sedang')
                                    <span class="text-amber-600 font-normal text-xs">(4–10 hari dari sekarang)</span>
                                @elseif ($editPrioritasAdmin === 'rendah')
                                    <span class="text-slate-400 font-normal text-xs">(11–30 hari dari sekarang)</span>
                                @endif
                            </label>
                            <input type="date" wire:model="editDeadline"
                                min="{{ now()->addDay()->format('Y-m-d') }}"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                    {{ $errors->has('editDeadline') ? 'border-red-400 bg-red-50' : '' }}">
                            @error('editDeadline') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Muncul saat Selesai atau Ditutup: info auto 100% --}}
                    <div x-show="status === 'selesai' || status === 'ditutup'" x-cloak>
                        <div class="flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                            <svg class="h-4 w-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <div class="text-sm text-green-700">
                                <span class="font-semibold">Progres otomatis 100%.</span>
                                <span x-show="status === 'selesai'"> User akan mendapat 72 jam untuk memberikan feedback.</span>
                                <span x-show="status === 'ditutup'"> Tiket langsung difinalisasi.</span>
                            </div>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label class="block mb-1.5 text-sm font-medium text-slate-700">
                            Keterangan / Catatan Tanggapan
                            <span class="text-slate-400 font-normal">(opsional)</span>
                        </label>
                        <textarea wire:model="editKeterangan" rows="4"
                            placeholder="Tuliskan keterangan, catatan tanggapan, atau langkah yang sudah/sedang dilakukan..."
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                {{ $errors->has('editKeterangan') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"></textarea>
                        @error('editKeterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <p class="mt-1 text-xs text-slate-400">Keterangan ini akan terkirim sebagai notifikasi ke pengguna.</p>
                    </div>
                </div>

                <div class="border-t border-slate-100 px-6 py-4 flex justify-end gap-3">
                    <button wire:click="tutupEdit"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    <button wire:click="simpanEdit" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:opacity-60 transition">
                        <span wire:loading.remove wire:target="simpanEdit">Simpan & Kirim Notifikasi</span>
                        <span wire:loading wire:target="simpanEdit">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
