<div class="text-center">

    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-green-100">
        <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <h2 class="text-lg font-bold text-slate-800">Permohonan Terkirim!</h2>
    <p class="mt-1 text-sm text-slate-500">Catat token pendaftaran Anda di bawah ini.</p>

    {{-- Token --}}
    <div class="my-6 rounded-xl border-2 border-dashed border-blue-300 bg-blue-50 px-6 py-5">
        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-blue-500">Token Pendaftaran</p>
        <p class="text-4xl font-black tracking-[0.3em] text-blue-800">{{ $token }}</p>
        <p class="mt-1 text-xs text-blue-400">NIP: {{ $nip }}</p>
    </div>

    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-left text-sm text-amber-800">
        <p class="mb-2 font-semibold">⚠️ Simpan token ini sekarang!</p>
        <ul class="space-y-1 text-xs">
            <li>• Token ini <strong>hanya ditampilkan sekali</strong> dan tidak bisa dipulihkan.</li>
            <li>• Gunakan <strong>NIP + Token</strong> ini untuk mengambil password setelah permohonan disetujui admin.</li>
            <li>• Jika lupa token, Anda perlu mendaftar ulang dari awal.</li>
        </ul>
    </div>

    <p class="mt-6 text-sm text-slate-500">
        Permohonan sedang menunggu persetujuan admin kantor Anda.
    </p>
    <div class="mt-3 flex flex-col gap-2">
        <a href="{{ route('cek-pendaftaran') }}" wire:navigate
            class="inline-block font-medium text-blue-700 hover:underline text-sm">
            Cek status pendaftaran →
        </a>
        <a href="{{ route('ambil-password') }}" wire:navigate
            class="inline-block font-medium text-blue-700 hover:underline text-sm">
            Ambil password (setelah disetujui) →
        </a>
    </div>

    <div class="mt-6">
        <a href="{{ route('login') }}" wire:navigate
            class="text-sm text-slate-400 hover:text-slate-600">
            Kembali ke halaman login
        </a>
    </div>

</div>
