<div>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Pendaftaran Menunggu</h1>
        <p class="mt-0.5 text-sm text-slate-500">{{ $requests->total() }} permohonan menunggu persetujuan.</p>
    </div>

    {{-- Hasil approve: tampilkan password --}}
    @if ($approvedPassword)
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-5">
            <p class="mb-2 font-semibold text-green-800">✓ Permohonan disetujui. Salin password berikut:</p>
            <div class="flex items-center gap-3 rounded-lg border-2 border-dashed border-green-400 bg-white px-5 py-3">
                <p class="flex-1 font-mono text-xl font-bold tracking-wider text-green-900">{{ $approvedPassword }}</p>
                <button onclick="navigator.clipboard.writeText('{{ $approvedPassword }}')"
                    class="rounded-md border border-green-300 px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-100">
                    Salin
                </button>
            </div>
            <p class="mt-2 text-xs text-green-600">Password ini tidak akan ditampilkan lagi. User bisa ambil sendiri via NIP + Token.</p>
            <button wire:click="$set('approvedPassword', null)" class="mt-3 text-xs text-green-600 underline">
                Tutup
            </button>
        </div>
    @endif

    @if ($requests->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-slate-400">Tidak ada permohonan yang menunggu persetujuan.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Nama / NIP</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Jabatan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Kantor</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Daftar</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($requests as $req)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-800">{{ $req->nama }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $req->nip }}</p>
                                <p class="text-xs text-slate-400">{{ $req->email_prefix }}@kemenkeu.go.id</p>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $req->jabatan?->nama ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">
                                {{ $req->kanwil?->nama ?? $req->kppn?->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-400">
                                {{ $req->created_at->diffForHumans() }}
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="setuje({{ $req->id }})"
                                        wire:confirm="Setujui permohonan {{ $req->nama }}?"
                                        wire:loading.attr="disabled"
                                        class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-green-700 disabled:opacity-50">
                                        Setujui
                                    </button>
                                    <button wire:click="bukaReject({{ $req->id }})"
                                        class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($requests->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    @endif

    {{-- Modal Tolak --}}
    @if ($showRejectModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showRejectModal', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Tolak Permohonan</h3>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Alasan penolakan</label>
                    <textarea wire:model="rejectionReason" rows="3" placeholder="Tuliskan alasan penolakan..."
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-300
                            {{ $errors->has('rejectionReason') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"></textarea>
                    @error('rejectionReason') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('showRejectModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button wire:click="tolak" wire:loading.attr="disabled"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-60">
                        <span wire:loading.remove wire:target="tolak">Tolak Permohonan</span>
                        <span wire:loading wire:target="tolak">Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
