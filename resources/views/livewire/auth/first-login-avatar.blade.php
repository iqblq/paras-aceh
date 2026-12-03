<div>
    {{-- Progress --}}
    @if (! Auth::user()->isSekretaris())
        <div class="flex items-center gap-2 mb-6">
            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-700 text-white text-xs font-bold">1</span>
            <span class="text-sm font-medium text-blue-700">Pilih Avatar</span>
            <span class="flex-1 h-px bg-slate-200 mx-1"></span>
            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-400 text-xs font-bold">2</span>
            <span class="text-sm text-slate-400">Buat Password</span>
        </div>
    @endif

    <h2 class="text-lg font-semibold text-slate-800 mb-1">Selamat datang, {{ Auth::user()->nama }}!</h2>
    <p class="text-sm text-slate-500 mb-6">Pilih avatar yang mewakili Anda untuk tampil di aplikasi.</p>

    <form wire:submit="simpan">

        @error('selectedAvatarId')
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror

        @if ($avatars->isEmpty())
            <div class="text-center py-8 text-slate-400 text-sm">
                Belum ada avatar tersedia. Hubungi administrator.
            </div>
        @else
            <div class="grid grid-cols-4 gap-3 mb-6">
                @foreach ($avatars as $avatar)
                    <button type="button" wire:click="$set('selectedAvatarId', {{ $avatar->id }})"
                        class="relative flex flex-col items-center p-2 rounded-xl border-2 transition
                            {{ $selectedAvatarId === $avatar->id
                                ? 'border-blue-600 bg-blue-50'
                                : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                        <img
                            src="{{ asset('images/avatars/' . $avatar->filename) }}"
                            alt="Avatar"
                            class="w-14 h-14 rounded-full object-cover bg-slate-100"
                            onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'"
                        >
                        @if ($selectedAvatarId === $avatar->id)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-blue-600 rounded-full flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif

        <button type="submit"
            class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold
                rounded-lg transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                disabled:opacity-60"
            wire:loading.attr="disabled"
            @if ($avatars->isEmpty()) disabled @endif>
            <span wire:loading.remove>Lanjut →</span>
            <span wire:loading>Menyimpan...</span>
        </button>

    </form>
</div>
