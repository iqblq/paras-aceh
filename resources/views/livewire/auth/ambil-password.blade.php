<div>
    <h2 class="mb-1 text-lg font-semibold text-slate-800">Ambil Password</h2>
    <p class="mb-6 text-sm text-slate-500">Masukkan NIP dan token pendaftaran Anda untuk melihat password awal.</p>

    @if (! $submitted)
        <form wire:submit="cari" novalidate class="space-y-4">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">NIP</label>
                <input wire:model="nip" type="text" inputmode="numeric" maxlength="18" placeholder="18 digit angka"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300
                        {{ $errors->has('nip') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                @error('nip') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Token Pendaftaran</label>
                <input wire:model="token" type="text" maxlength="4" placeholder="4 karakter, cth. A3K9"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm uppercase tracking-widest font-mono focus:outline-none focus:ring-2 focus:ring-blue-300
                        {{ $errors->has('token') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                @error('token') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Tampilkan Password</span>
                <span wire:loading>Mencari...</span>
            </button>
        </form>
    @else
        <div class="text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <p class="mb-1 text-sm text-slate-500">Password awal akun Anda:</p>
            <div class="my-4 rounded-xl border-2 border-dashed border-green-300 bg-green-50 px-6 py-4">
                <p class="font-mono text-xl font-bold tracking-wider text-green-800">{{ $generatedPassword }}</p>
            </div>

            <div class="rounded-lg border border-blue-200 bg-blue-50 p-3 text-left text-xs text-blue-700">
                <p class="font-semibold mb-1">Langkah selanjutnya:</p>
                <p>1. Login menggunakan NIP dan password di atas.</p>
                <p>2. Pilih avatar profil Anda.</p>
                <p>3. Buat password baru yang hanya Anda ketahui.</p>
            </div>

            <a href="{{ route('login') }}" wire:navigate
                class="mt-5 inline-block w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
                Login Sekarang →
            </a>
        </div>
    @endif

    <p class="mt-5 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" wire:navigate class="text-blue-700 hover:underline">← Kembali ke login</a>
    </p>
</div>
