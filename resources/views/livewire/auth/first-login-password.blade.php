<div>
    {{-- Progress --}}
    <div class="flex items-center gap-2 mb-6">
        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-green-500 text-white text-xs font-bold">✓</span>
        <span class="text-sm text-slate-400">Pilih Avatar</span>
        <span class="flex-1 h-px bg-blue-600 mx-1"></span>
        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-700 text-white text-xs font-bold">2</span>
        <span class="text-sm font-medium text-blue-700">Buat Password</span>
    </div>

    <h2 class="text-lg font-semibold text-slate-800 mb-1">Buat Password Baru</h2>
    <p class="text-sm text-slate-500 mb-6">
        Buat password pribadi Anda. Password tidak diketahui siapapun, termasuk administrator.
    </p>

    {{-- Syarat password --}}
    <div class="mb-5 p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500 space-y-1">
        <p class="font-medium text-slate-600 mb-1">Syarat password:</p>
        <p>• Minimal 8 karakter</p>
        <p>• Mengandung huruf besar (A-Z)</p>
        <p>• Mengandung huruf kecil (a-z)</p>
        <p>• Mengandung angka (0-9)</p>
        <p>• Mengandung simbol (@$!%*?&#^()-_=+)</p>
    </div>

    <form wire:submit="simpan">

        <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru</label>
            <input
                wire:model="password"
                type="password"
                autocomplete="new-password"
                placeholder="Buat password baru"
                class="w-full px-3.5 py-2.5 rounded-lg border text-sm
                    {{ $errors->has('password') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                    focus:outline-none focus:ring-2 focus:border-transparent transition"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password</label>
            <input
                wire:model="passwordConfirm"
                type="password"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                class="w-full px-3.5 py-2.5 rounded-lg border text-sm
                    {{ $errors->has('passwordConfirm') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                    focus:outline-none focus:ring-2 focus:border-transparent transition"
            >
            @error('passwordConfirm')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold
                rounded-lg transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                disabled:opacity-60"
            wire:loading.attr="disabled">
            <span wire:loading.remove>Selesai & Masuk ke Aplikasi</span>
            <span wire:loading>Menyimpan...</span>
        </button>

    </form>
</div>
