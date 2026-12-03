<div>
    <h2 class="mb-1 text-lg font-semibold text-slate-800">Cek Status Pendaftaran</h2>
    <p class="mb-6 text-sm text-slate-500">Masukkan NIP dan token yang kamu terima saat mendaftar.</p>

    @if (! $checked)
        <form wire:submit="cek" novalidate class="space-y-4">
            <div>
                <label class="block mb-1.5 text-sm font-medium text-slate-700">NIP</label>
                <input wire:model="nip" type="text" inputmode="numeric" maxlength="18"
                    placeholder="18 digit angka"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                        {{ $errors->has('nip') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                @error('nip') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1.5 text-sm font-medium text-slate-700">Token Pendaftaran</label>
                <input wire:model="token" type="text" maxlength="4"
                    placeholder="4 karakter, cth. A3K9"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm uppercase tracking-widest font-mono focus:outline-none focus:ring-2 focus:ring-blue-300
                        {{ $errors->has('token') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                @error('token') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Cek Status</span>
                <span wire:loading>Mencari...</span>
            </button>
        </form>

    @else
        {{-- Hasil --}}
        @if (! $result)
            <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <p class="font-semibold text-red-700">Data tidak ditemukan</p>
                <p class="mt-1 text-sm text-red-500">NIP atau token tidak cocok. Pastikan kamu memasukkan token dengan benar (huruf besar).</p>
            </div>

        @elseif ($result->status === 'pending')
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100">
                        <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-amber-800">Menunggu Persetujuan</p>
                        <p class="text-sm text-amber-600">Permohonan kamu sedang ditinjau oleh admin.</p>
                    </div>
                </div>
                <dl class="space-y-1.5 text-sm">
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-amber-600">Nama</dt>
                        <dd class="text-amber-900 font-medium">{{ $result->nama }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-amber-600">Jabatan</dt>
                        <dd class="text-amber-900">{{ $result->jabatan?->nama ?? '-' }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-amber-600">Kantor</dt>
                        <dd class="text-amber-900">{{ $result->kanwil?->nama ?? $result->kppn?->nama ?? '-' }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-amber-600">Didaftarkan</dt>
                        <dd class="text-amber-900">{{ $result->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
                <p class="mt-4 text-xs text-amber-600">
                    Harap bersabar. Kamu akan menerima informasi dari admin kantormu setelah ditinjau.
                </p>
            </div>

        @elseif ($result->status === 'approved')
            <div class="rounded-xl border border-green-200 bg-green-50 p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-green-800">Permohonan Disetujui!</p>
                        <p class="text-sm text-green-600">
                            Disetujui oleh {{ $result->reviewedBy?->nama ?? 'Admin' }}
                            pada {{ $result->reviewed_at?->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
                <dl class="space-y-1.5 text-sm mb-5">
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-green-700">Nama</dt>
                        <dd class="text-green-900 font-medium">{{ $result->nama }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-green-700">Jabatan</dt>
                        <dd class="text-green-900">{{ $result->jabatan?->nama ?? '-' }}</dd>
                    </div>
                    <div class="flex gap-3">
                        <dt class="w-28 shrink-0 text-green-700">Kantor</dt>
                        <dd class="text-green-900">{{ $result->kanwil?->nama ?? $result->kppn?->nama ?? '-' }}</dd>
                    </div>
                </dl>

                @if ($result->generated_password)
                    <div class="rounded-lg border border-green-300 bg-white p-4 text-center mb-4">
                        <p class="text-xs text-green-600 mb-1">Password awal kamu:</p>
                        <p class="font-mono text-xl font-bold tracking-wider text-green-800">
                            {{ $result->generated_password }}
                        </p>
                    </div>
                    <p class="text-xs text-green-600 mb-4">
                        Gunakan password ini untuk login pertama kali. Kamu akan diminta mengganti password setelah masuk.
                    </p>
                @else
                    <div class="rounded-lg border border-green-200 bg-white px-4 py-3 mb-4">
                        <p class="text-sm text-green-700">
                            Password sudah diambil sebelumnya atau dikirim langsung oleh admin.
                            Hubungi admin jika kamu belum menerimanya.
                        </p>
                    </div>
                @endif

                <a href="{{ route('login') }}" wire:navigate
                    class="block w-full rounded-lg bg-green-700 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-green-800">
                    Login Sekarang →
                </a>
            </div>

        @elseif ($result->status === 'rejected')
            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100">
                        <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-700">Permohonan Ditolak</p>
                        <p class="text-sm text-red-500">
                            Ditinjau oleh {{ $result->reviewedBy?->nama ?? 'Admin' }}
                            pada {{ $result->reviewed_at?->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

                @if ($result->rejection_reason)
                    <div class="rounded-lg border border-red-200 bg-white px-4 py-3 mb-4">
                        <p class="text-xs font-medium text-red-500 mb-1">Alasan penolakan:</p>
                        <p class="text-sm text-red-700">{{ $result->rejection_reason }}</p>
                    </div>
                @endif

                <p class="text-sm text-red-600 mb-4">
                    Kamu dapat mendaftar ulang dengan data yang benar atau menghubungi admin kantormu secara langsung.
                </p>
                <a href="{{ route('register') }}" wire:navigate
                    class="block w-full rounded-lg border border-red-300 bg-white py-2.5 text-center text-sm font-medium text-red-700 transition hover:bg-red-50">
                    Daftar Ulang
                </a>
            </div>
        @endif

        {{-- Cek ulang --}}
        <button wire:click="$set('checked', false)" class="mt-4 w-full text-center text-sm text-slate-400 hover:text-slate-600">
            ← Cek dengan data berbeda
        </button>
    @endif

    <p class="mt-5 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" wire:navigate class="text-blue-700 hover:underline">← Kembali ke login</a>
    </p>
</div>
