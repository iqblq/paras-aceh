<div @open-pengaduan.window="$wire.set('showPanel', true)"
     @open-chat.window="$wire.set('showPanel', false)">
    @php
        $statusCfg    = ['baru'=>['Baru','bg-blue-100 text-blue-700'],'diproses'=>['Diproses','bg-amber-100 text-amber-700'],'selesai'=>['Menunggu Feedback','bg-green-100 text-green-700'],'ditutup'=>['Ditutup','bg-slate-100 text-slate-500']];
        $prioritasCfg = ['tinggi'=>['Tinggi','text-red-600'],'sedang'=>['Sedang','text-amber-600'],'rendah'=>['Rendah','text-slate-500']];
        $kategoriLabel= ['kendala_menu'=>'Kendala Menu','usulan'=>'Usulan','pertanyaan'=>'Pertanyaan','lainnya'=>'Lainnya'];
    @endphp

    {{-- ── Panel ───────────────────────────────────────────────────── --}}
    @if ($showPanel)
        <div class="fixed inset-0 z-40" wire:click="tutup"></div>

        <div class="fixed bottom-24 right-6 z-50 flex w-96 flex-col rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200"
            style="max-height: 560px;">

            {{-- Header --}}
            <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-4 py-3">
                <div class="flex items-center gap-2">
                    @if ($view !== 'list')
                        <button wire:click="kembali"
                            class="mr-0.5 flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                    @endif
                    <h2 class="text-sm font-semibold text-slate-800">
                        @if ($view === 'form') Kirim Pengaduan / Usulan
                        @elseif ($view === 'detail') Detail Pengaduan
                        @else Pengaduan & Usulan
                        @endif
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    @if ($view === 'list')
                        <button
                            @click="$wire.bukaFormWithMenu(document.getElementById('__menuCtx')?.dataset?.menu ?? '')"
                            class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition">
                            + Buat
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

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto">

                {{-- ── VIEW: LIST ──────────────────────────────────── --}}
                @if ($view === 'list')
                    @if ($tikets->isEmpty())
                        <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-slate-600">Belum ada pengaduan</p>
                            <p class="mt-1 text-xs text-slate-400">Klik "+ Buat" untuk mengirim pengaduan atau usulan.</p>
                        </div>
                    @else
                        <ul class="divide-y divide-slate-100">
                            @foreach ($tikets as $tiket)
                                @php [$sLabel, $sCls] = $statusCfg[$tiket->status]; @endphp
                                <li wire:click="bukaDetail({{ $tiket->id }})"
                                    class="cursor-pointer px-4 py-3 hover:bg-slate-50 transition
                                        {{ $tiket->status === 'selesai' ? 'bg-green-50/50' : '' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-sm font-medium text-slate-800 leading-snug">{{ $tiket->judul }}</p>
                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-400">
                                        <span>{{ $kategoriLabel[$tiket->kategori] }}</span>
                                        @if ($tiket->menu_terkait)
                                            <span>·</span>
                                            <span>{{ $tiket->menu_terkait }}</span>
                                        @endif
                                        <span>·</span>
                                        <span>{{ $tiket->created_at->format('d M Y') }}</span>
                                    </div>

                                    {{-- Progress bar (untuk yang masih aktif) --}}
                                    @if (in_array($tiket->status, ['diproses', 'selesai']))
                                        <div class="mt-2">
                                            <div class="flex items-center justify-between mb-0.5">
                                                <span class="text-[10px] text-slate-400">Progres</span>
                                                <span class="text-[10px] font-semibold text-slate-600">{{ $tiket->persentase_progres }}%</span>
                                            </div>
                                            <div class="h-1.5 w-full rounded-full bg-slate-100">
                                                <div class="h-1.5 rounded-full transition-all
                                                    {{ $tiket->persentase_progres >= 100 ? 'bg-green-500' : 'bg-blue-500' }}"
                                                    style="width: {{ $tiket->persentase_progres }}%"></div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Deadline info --}}
                                    @if ($tiket->deadline && $tiket->status === 'diproses')
                                        @php $hariSisa = now()->startOfDay()->diffInDays($tiket->deadline->startOfDay(), false); @endphp
                                        <p class="mt-1 text-[10px] {{ $hariSisa <= 3 ? 'text-red-600 font-semibold' : 'text-slate-400' }}">
                                            Target: {{ $tiket->deadline->format('d M Y') }}
                                            ({{ $hariSisa > 0 ? $hariSisa . ' hari lagi' : ($hariSisa === 0 ? 'hari ini' : 'terlewat') }})
                                        </p>
                                    @endif

                                    {{-- Feedback window untuk status selesai --}}
                                    @if ($tiket->status === 'selesai' && $tiket->auto_tutup_at)
                                        @php
                                            $sisaJam = now()->diffInHours($tiket->auto_tutup_at, false);
                                            $sisaMenit = now()->diffInMinutes($tiket->auto_tutup_at, false);
                                        @endphp
                                        <div class="mt-1.5 rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1.5">
                                            <p class="text-[10px] font-semibold text-amber-700">⚡ Berikan feedback — klik untuk lihat</p>
                                            <p class="text-[10px] text-amber-600">
                                                Auto tutup: {{ $tiket->auto_tutup_at->format('d M Y, H:i') }}
                                                @if ($sisaJam > 0)
                                                    ({{ $sisaJam }} jam lagi)
                                                @elseif ($sisaMenit > 0)
                                                    ({{ $sisaMenit }} menit lagi)
                                                @endif
                                            </p>
                                        </div>
                                    @endif

                                    @if ($tiket->balasan && $tiket->status === 'diproses')
                                        <p class="mt-1 text-[11px] text-blue-600 font-medium">Ada tanggapan dari admin →</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                {{-- ── VIEW: FORM ───────────────────────────────────── --}}
                @elseif ($view === 'form')
                    @if ($terkirim)
                        <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-800">Pengaduan Terkirim!</p>
                            <p class="mt-1 text-xs text-slate-500">Tanggapan akan muncul di daftar pengaduanmu.</p>
                            <button wire:click="kembali"
                                class="mt-4 rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-800 transition">
                                Lihat Daftar
                            </button>
                        </div>
                    @else
                        <form wire:submit="kirim" class="space-y-3.5 px-4 py-4">
                            {{-- Info Menu (readonly) --}}
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Info Menu</label>
                                <input type="text" value="{{ $infoMenu ?: 'Umum' }}" readonly
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600 cursor-not-allowed">
                            </div>
                            {{-- Kategori --}}
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Kategori</label>
                                <select wire:model="kategori"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                    <option value="kendala_menu">Kendala Menu</option>
                                    <option value="usulan">Usulan Pengembangan</option>
                                    <option value="pertanyaan">Pertanyaan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            {{-- Judul --}}
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Judul</label>
                                <input type="text" wire:model="judul"
                                    placeholder="Ringkasan singkat pengaduanmu"
                                    class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                        {{ $errors->has('judul') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                                @error('judul') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                            {{-- Prioritas --}}
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Prioritas</label>
                                <select wire:model="prioritas"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                    <option value="rendah">Rendah</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="tinggi">Tinggi</option>
                                </select>
                            </div>
                            {{-- Penjelasan --}}
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-slate-500 uppercase tracking-wide">Penjelasan</label>
                                <textarea wire:model="penjelasan" rows="4"
                                    placeholder="Jelaskan secara detail pengaduan atau usulanmu..."
                                    class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                                        {{ $errors->has('penjelasan') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"></textarea>
                                @error('penjelasan') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" wire:loading.attr="disabled"
                                class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 disabled:opacity-60 transition">
                                <span wire:loading.remove wire:target="kirim">Kirim Pengaduan</span>
                                <span wire:loading wire:target="kirim">Mengirim...</span>
                            </button>
                        </form>
                    @endif

                {{-- ── VIEW: DETAIL ─────────────────────────────────── --}}
                @elseif ($view === 'detail' && $detail)
                    @php
                        [$sLabel, $sCls] = $statusCfg[$detail->status];
                        [$pLabel, $pCls] = $prioritasCfg[$detail->prioritas];
                        $menungguFeedbackDetail = $detail->status === 'selesai' && is_null($detail->feedback_action);
                    @endphp
                    <div class="px-4 py-4 space-y-4">

                        {{-- Info Pengajuan --}}
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2.5">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Info Pengajuan</p>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                                <div>
                                    <p class="text-slate-400">Kategori</p>
                                    <p class="font-semibold text-slate-700">{{ $kategoriLabel[$detail->kategori] }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-400">Prioritas</p>
                                    <p class="font-semibold {{ $pCls }}">{{ $pLabel }}</p>
                                </div>
                                @if ($detail->menu_terkait)
                                    <div class="col-span-2">
                                        <p class="text-slate-400">Menu</p>
                                        <p class="font-semibold text-slate-700">{{ $detail->menu_terkait }}</p>
                                    </div>
                                @endif
                                <div class="col-span-2">
                                    <p class="text-slate-400">Tanggal Kirim</p>
                                    <p class="font-semibold text-slate-700">{{ $detail->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 mb-1">Judul</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $detail->judul }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 mb-1">Penjelasan</p>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $detail->isi }}</p>
                            </div>
                        </div>

                        {{-- Status & Progres --}}
                        <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Tanggapan & Progres</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500">Status</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                            </div>

                            @if ($detail->deadline && $detail->status === 'diproses')
                                @php $hariSisa = now()->startOfDay()->diffInDays($detail->deadline->startOfDay(), false); @endphp
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Target Penyelesaian</span>
                                    <span class="{{ $hariSisa <= 3 ? 'text-red-600 font-semibold' : 'text-slate-700 font-medium' }}">
                                        {{ $detail->deadline->format('d M Y') }}
                                        ({{ $hariSisa > 0 ? $hariSisa . ' hari lagi' : ($hariSisa === 0 ? 'hari ini' : 'terlewat') }})
                                    </span>
                                </div>
                            @endif

                            <div>
                                <div class="mb-1 flex items-center justify-between">
                                    <span class="text-xs text-slate-500">Progres Penyelesaian</span>
                                    <span class="text-xs font-bold text-slate-700">
                                        {{ in_array($detail->status, ['selesai', 'ditutup']) ? 100 : $detail->persentase_progres }}%
                                    </span>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100">
                                    @php $displayProgres = in_array($detail->status, ['selesai', 'ditutup']) ? 100 : $detail->persentase_progres; @endphp
                                    <div class="h-2.5 rounded-full transition-all
                                        {{ $displayProgres >= 100 ? 'bg-green-500' : ($displayProgres >= 50 ? 'bg-blue-500' : 'bg-amber-400') }}"
                                        style="width: {{ $displayProgres }}%"></div>
                                </div>
                            </div>

                            @if ($detail->balasan)
                                <div class="rounded-lg border border-blue-100 bg-blue-50 p-3">
                                    <p class="text-[10px] font-semibold text-blue-600 mb-1">Catatan dari Admin</p>
                                    <p class="text-sm text-slate-700 leading-relaxed">{{ $detail->balasan }}</p>
                                    @if ($detail->dibalas_at)
                                        <p class="mt-2 text-[10px] text-slate-400">
                                            {{ $detail->ditanganiOleh?->nama ?? 'Admin' }} · {{ $detail->dibalas_at->format('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <p class="text-xs text-slate-400 italic">Belum ada tanggapan dari admin.</p>
                            @endif
                        </div>

                        {{-- Feedback section: hanya saat status selesai & belum feedback --}}
                        @if ($menungguFeedbackDetail)
                            @php
                                $sisaJam = $detail->auto_tutup_at ? now()->diffInHours($detail->auto_tutup_at, false) : null;
                                $sisaMenit = $detail->auto_tutup_at ? now()->diffInMinutes($detail->auto_tutup_at, false) : null;
                            @endphp
                            <div class="rounded-xl border-2 border-amber-300 bg-amber-50 p-4 space-y-3">
                                <div>
                                    <p class="text-sm font-bold text-amber-800">Apakah tindak lanjut sudah sesuai?</p>
                                    @if ($detail->auto_tutup_at)
                                        <p class="text-xs text-amber-600 mt-0.5">
                                            Batas feedback: {{ $detail->auto_tutup_at->format('d M Y, H:i') }}
                                            @if ($sisaJam !== null && $sisaJam > 0)
                                                <span class="font-semibold">({{ $sisaJam }} jam lagi)</span>
                                            @elseif ($sisaMenit !== null && $sisaMenit > 0)
                                                <span class="font-semibold text-red-600">({{ $sisaMenit }} menit lagi!)</span>
                                            @endif
                                        </p>
                                        <p class="text-[10px] text-amber-500 mt-0.5">
                                            Jika tidak ada feedback, tiket akan otomatis ditutup.
                                        </p>
                                    @endif
                                </div>

                                @if (! $showRevisiForm)
                                    <div class="flex gap-2">
                                        <button wire:click="terimaFeedback({{ $detail->id }})"
                                            wire:loading.attr="disabled"
                                            class="flex-1 rounded-lg bg-green-600 py-2 text-xs font-semibold text-white hover:bg-green-700 disabled:opacity-60 transition">
                                            <span wire:loading.remove wire:target="terimaFeedback({{ $detail->id }})">✓ Terima Perbaikan</span>
                                            <span wire:loading wire:target="terimaFeedback({{ $detail->id }})">Memproses...</span>
                                        </button>
                                        <button wire:click="$set('showRevisiForm', true)"
                                            class="flex-1 rounded-lg border border-amber-300 bg-white py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition">
                                            ↩ Minta Revisi
                                        </button>
                                    </div>
                                @else
                                    <div class="space-y-2">
                                        <label class="block text-xs font-semibold text-slate-600">Catatan Revisi</label>
                                        <textarea wire:model="catatanRevisi" rows="3"
                                            placeholder="Jelaskan apa yang masih perlu diperbaiki atau ditambahkan..."
                                            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300
                                                {{ $errors->has('catatanRevisi') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"></textarea>
                                        @error('catatanRevisi') <p class="text-[11px] text-red-600">{{ $message }}</p> @enderror
                                        <div class="flex gap-2">
                                            <button wire:click="mintaRevisi({{ $detail->id }})"
                                                wire:loading.attr="disabled"
                                                class="flex-1 rounded-lg bg-amber-600 py-2 text-xs font-semibold text-white hover:bg-amber-700 disabled:opacity-60 transition">
                                                <span wire:loading.remove wire:target="mintaRevisi({{ $detail->id }})">Kirim Revisi</span>
                                                <span wire:loading wire:target="mintaRevisi({{ $detail->id }})">Mengirim...</span>
                                            </button>
                                            <button wire:click="$set('showRevisiForm', false)"
                                                class="rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-600 hover:bg-slate-50 transition">
                                                Batal
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Riwayat feedback sebelumnya (jika ditutup) --}}
                        @if ($detail->status === 'ditutup' && $detail->feedback_action === 'diterima')
                            <div class="rounded-xl border border-green-200 bg-green-50 p-3">
                                <p class="text-xs font-semibold text-green-700">✓ Kamu telah menerima tindak lanjut ini</p>
                                <p class="text-[10px] text-green-600 mt-0.5">{{ $detail->feedback_at?->format('d M Y, H:i') }}</p>
                            </div>
                        @endif

                    </div>
                @endif

            </div>
        </div>
    @endif
</div>
