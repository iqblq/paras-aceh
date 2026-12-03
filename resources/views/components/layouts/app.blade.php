<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — ' : '' }}SI-PANTAS</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

<div
    x-data="{show:false,message:''}"
    @show-alert.window="
    console.log($event.detail);
    message=$event.detail.message;
    show=true;
    setTimeout(()=>show=false,3000)
"

    x-show="show"
    x-transition
    class="fixed top-6 left-1/2 -translate-x-1/2 z-[99999]"
    style="display:none;"
>

    <div class="flex items-center gap-3 rounded-xl bg-red-600 px-6 py-4 shadow-2xl text-white">

        <svg class="w-6 h-6"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>

        </svg>


        <span class="font-semibold text-sm"
              x-text="message">
        </span>

    </div>

</div>

    {{-- Overlay mobile --}}
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-20 bg-black/40 lg:hidden"
        style="display:none"
    ></div>

    {{-- ═══ SIDEBAR ═══════════════════════════════════════════════ --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col bg-blue-900 transition-transform duration-200 lg:translate-x-0"
    >
        {{-- Logo --}}
        <div class="flex h-11 shrink-0 items-center gap-2.5 border-b border-blue-800 px-4">
            @php
                $logoMap     = \App\Models\LogoPeta::untukLoginPage()?->gambar ?? 'aceh-map.png';
                $animasiLogo = \App\Models\PengaturanApp::get('animasi_logo', 'radar');
            @endphp
            <div class="shrink-0">
                <div class="relative flex h-8 w-8 items-center justify-center overflow-hidden rounded-[9px]"
                     style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #1e3a8a 100%);">
                    <img src="{{ asset('images/' . $logoMap) }}"
                         class="absolute inset-0 h-full w-full object-contain p-1.5 pointer-events-none select-none"
                         style="opacity:0.28; filter:brightness(0) invert(1); -webkit-user-drag:none;"
                         draggable="false" alt="">

                    @if ($animasiLogo === 'radar')
                        <svg class="relative w-5 h-5" viewBox="0 0 40 40" fill="none">
                            <line x1="1" y1="20" x2="39" y2="20" stroke="rgba(96,165,250,0.18)" stroke-width="0.6"/>
                            <line x1="20" y1="1" x2="20" y2="39" stroke="rgba(96,165,250,0.18)" stroke-width="0.6"/>
                            <circle cx="20" cy="20" r="6"  fill="none" stroke="rgba(96,165,250,0.30)" stroke-width="0.9"/>
                            <circle cx="20" cy="20" r="12" fill="none" stroke="rgba(96,165,250,0.20)" stroke-width="0.9"/>
                            <circle cx="20" cy="20" r="18" fill="none" stroke="rgba(96,165,250,0.12)" stroke-width="0.9"/>
                            <g class="radar-sweep">
                                <line x1="20" y1="20" x2="20" y2="2" stroke="rgba(96,165,250,0.14)" stroke-width="10" stroke-linecap="round"/>
                                <line x1="20" y1="20" x2="20" y2="2" stroke="rgba(147,197,253,0.95)" stroke-width="1.5" stroke-linecap="round"/>
                            </g>
                            <circle cx="12" cy="10" r="2.0" fill="#60a5fa" class="blip-1"/>
                            <circle cx="24" cy="13" r="1.6" fill="#93c5fd" class="blip-2"/>
                            <circle cx="20" cy="20" r="2.2" fill="white" opacity="0.95"/>
                            <circle cx="20" cy="20" r="3.5" fill="none" stroke="rgba(96,165,250,0.55)" stroke-width="0.9" class="pulse-ring"/>
                        </svg>

                    @elseif ($animasiLogo === 'denyut')
                        <svg class="relative w-5 h-5" viewBox="0 0 40 40" fill="none">
                            <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(147,197,253,0.85)" stroke-width="1.8" class="denyut-r1"/>
                            <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(147,197,253,0.60)" stroke-width="1.4" class="denyut-r2"/>
                            <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(147,197,253,0.40)" stroke-width="1.0" class="denyut-r3"/>
                            <circle cx="20" cy="20" r="2.2" fill="white" opacity="0.95"/>
                            <circle cx="20" cy="20" r="3.5" fill="none" stroke="rgba(96,165,250,0.55)" stroke-width="0.9" class="pulse-ring"/>
                        </svg>

                    @elseif ($animasiLogo === 'jaringan')
                        <svg class="relative w-5 h-5" viewBox="0 0 40 40" fill="none">
                            <line x1="20" y1="20" x2="20" y2="5"  stroke="rgba(147,197,253,0.35)" stroke-width="0.9" class="net-l1"/>
                            <line x1="20" y1="20" x2="34" y2="11" stroke="rgba(147,197,253,0.35)" stroke-width="0.9" class="net-l2"/>
                            <line x1="20" y1="20" x2="32" y2="30" stroke="rgba(147,197,253,0.35)" stroke-width="0.9" class="net-l3"/>
                            <line x1="20" y1="20" x2="8"  y2="30" stroke="rgba(147,197,253,0.35)" stroke-width="0.9" class="net-l4"/>
                            <line x1="20" y1="20" x2="6"  y2="11" stroke="rgba(147,197,253,0.35)" stroke-width="0.9" class="net-l5"/>
                            <circle cx="20" cy="5"  r="2.2" fill="#60a5fa" class="net-n1"/>
                            <circle cx="34" cy="11" r="2.2" fill="#60a5fa" class="net-n2"/>
                            <circle cx="32" cy="30" r="2.2" fill="#60a5fa" class="net-n3"/>
                            <circle cx="8"  cy="30" r="2.2" fill="#60a5fa" class="net-n4"/>
                            <circle cx="6"  cy="11" r="2.2" fill="#60a5fa" class="net-n5"/>
                            <circle cx="20" cy="20" r="3"   fill="white" opacity="0.9"/>
                        </svg>

                    @elseif ($animasiLogo === 'siaran')
                        <svg class="relative w-5 h-5" viewBox="0 0 40 40" fill="none">
                            <path d="M 14,21 A 6 6 0 0 1 26,21"  fill="none" stroke="rgba(147,197,253,0.9)" stroke-width="1.8" stroke-linecap="round" class="siaran-w1"/>
                            <path d="M 9,21 A 11 11 0 0 1 31,21" fill="none" stroke="rgba(96,165,250,0.7)"  stroke-width="1.5" stroke-linecap="round" class="siaran-w2"/>
                            <path d="M 4,21 A 16 16 0 0 1 36,21" fill="none" stroke="rgba(59,130,246,0.5)"  stroke-width="1.2" stroke-linecap="round" class="siaran-w3"/>
                            <line x1="20" y1="26" x2="20" y2="21" stroke="rgba(147,197,253,0.7)" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="20" cy="29" r="2.5" fill="white" opacity="0.9"/>
                        </svg>
                    @endif
                </div>
            </div>
            <p class="text-sm font-bold text-white">SI-PANTAS</p>
        </div>

        {{-- Menu Dinamis --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">
            <a href="{{ route('pantau.dashboard') }}"
               class="mb-2 flex items-center gap-2 rounded-lg bg-blue-800/80 border border-blue-700/80 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                <svg class="h-4 w-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Pantau Anggaran (SIPANTAS)</span>
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.sync') }}"
                   class="mb-3 flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-blue-100 hover:bg-blue-800/70 hover:text-white transition">
                    <svg class="h-4 w-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Sinkronisasi Dataset SINTESA</span>
                </a>
            @endif

            @php
                /** @var \App\Models\User $authUser */
                $authUser    = auth()->user();
                $menuService = app(\App\Services\MenuService::class);
                $rootMenus   = \App\Models\MenuItem::rootMenus();
                $lastSection = null;
            @endphp

            @foreach ($rootMenus as $menu)
                @php $canSee = $menuService->canAccess($authUser, $menu); @endphp

                @if (! $canSee && $menu->route_name === null)
                    @php
                        // Group: tampilkan jika ada anak yang bisa diakses
                        $canSee = $menu->children->contains(fn($c) => $menuService->canAccess($authUser, $c));
                    @endphp
                @endif

                @if (! $canSee) @continue @endif

                {{-- Separator section berdasarkan urutan --}}
                @php
                    $section = match(true) {
                        $menu->urutan < 30 => null,
                        $menu->urutan < 50 => 'Administrasi',
                        $menu->urutan < 80 => 'Fitur & Layanan',
                        default            => 'Pengaturan Sistem',
                    };
                @endphp
                @if ($section && $section !== $lastSection)
                    <p class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-blue-400">
                        {{ $section }}
                    </p>
                    @php $lastSection = $section; @endphp
                @endif

                @if ($menu->route_name === null)
                    {{-- Group/parent menu --}}
                    <x-nav-group
                        :label="$menu->nama"
                        :icon="$menu->icon"
                        :active="$menu->children->filter(fn($c) => Route::has($c->route_name ?? '') && request()->routeIs($c->route_name))->isNotEmpty()"
                    >
                        @foreach ($menu->children->sortBy('urutan') as $child)
                            @if ($menuService->canAccess($authUser, $child))
                                <x-nav-sub-item :route="$child->route_name ?? 'dashboard'">
                                    {{ $child->nama }}
                                    @if ($child->status === 'beta')
                                        <span class="ml-1 rounded px-1 text-[9px] font-bold bg-blue-800 text-blue-200">Beta</span>
                                    @endif
                                    @if ($child->key === 'admin.users.pending')
                                        @php $pendingCount = \App\Models\RegistrationRequest::where('status','pending')->count(); @endphp
                                        @if ($pendingCount > 0)
                                            <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white">
                                                {{ $pendingCount > 99 ? '99+' : $pendingCount }}
                                            </span>
                                        @endif
                                    @endif
                                </x-nav-sub-item>
                            @endif
                        @endforeach
                    </x-nav-group>
                @elseif ($menu->route_name && Route::has($menu->route_name))
                    {{-- Single menu item --}}
                    <x-nav-item :route="$menu->route_name" :icon="$menu->icon">
                        {{ $menu->nama }}
                        @if ($menu->status === 'beta')
                            <span class="ml-1 rounded px-1 text-[9px] font-bold bg-blue-800 text-blue-200">Beta</span>
                        @endif
                    </x-nav-item>
                @else
                    {{-- Menu belum ada route (fitur coming soon) --}}
                    <div class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-blue-200 opacity-50 cursor-not-allowed"
                        title="{{ $menu->deskripsi ?? 'Belum tersedia' }}">
                        <x-nav-icon :name="$menu->icon" class="h-4 w-4 shrink-0"/>
                        {{ $menu->nama }}
                        <span class="ml-auto text-[9px] text-blue-300 border border-blue-700 rounded px-1">Soon</span>
                    </div>
                @endif
            @endforeach

        </nav>

        {{-- User info bawah --}}
        <div class="shrink-0 border-t border-blue-800 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                {{-- Avatar (klik → profil) --}}
                <a href="{{ route('profil') }}" wire:navigate class="shrink-0">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('images/avatars/' . auth()->user()->avatar->filename) }}"
                            class="h-9 w-9 rounded-full object-cover bg-blue-700 ring-2 ring-transparent hover:ring-blue-400 transition"
                            onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%23ffffff\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'">
                    @else
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-700 text-xs font-bold text-white hover:bg-blue-600 transition">
                            {{ mb_substr(auth()->user()->nama, 0, 1) }}
                        </div>
                    @endif
                </a>

                <a href="{{ route('profil') }}" wire:navigate class="min-w-0 flex-1 hover:opacity-80 transition">
                    <p class="truncate text-sm font-medium text-white">{{ auth()->user()->nama }}</p>
                    <p class="truncate text-xs text-blue-300">
                        {{ auth()->user()->jabatan?->singkatan ?? 'Sekretaris' }}
                    </p>
                </a>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-blue-300 transition hover:bg-blue-800 hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
            <p class="px-2 pb-1 text-center text-[10px] font-mono text-blue-800/60">{{ \App\Models\AppVersion::currentString() }}</p>
        </div>
    </aside>

    {{-- ═══ KONTEN UTAMA ═══════════════════════════════════════════ --}}
    <div class="lg:pl-64">

        {{-- Header --}}
        <header class="sticky top-0 z-10 flex h-11 items-center gap-4 border-b border-slate-200 bg-white px-4 lg:px-6">
            {{-- Hamburger (mobile) --}}
            <button @click="sidebarOpen = !sidebarOpen"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 lg:hidden">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Breadcrumb / judul halaman --}}
            <div class="flex-1 text-sm font-medium text-slate-700">
                {{ $header ?? '' }}
            </div>

            {{-- Notifikasi --}}
            @livewire('notifikasi-dropdown')

            {{-- Info kantor --}}
            <div class="hidden items-center sm:flex">
                <p class="text-xs font-semibold text-slate-700">{{ auth()->user()->kantor()?->nama }}</p>
            </div>
        </header>

        {{-- Konten --}}
        <main class="p-4 lg:p-6">
            {{ $slot }}
        </main>

    </div>

    {{-- Menu context untuk floating pengaduan (diperbarui otomatis tiap navigasi) --}}
    @php
        $__route = request()->route()?->getName() ?? '';
        $__mi = \App\Models\MenuItem::whereNotNull('route_name')->where('route_name', $__route)->with('parent')->first();
        $__menuCtx = $__mi
            ? ($__mi->parent ? $__mi->nama . ' - ' . $__mi->parent->nama : $__mi->nama)
            : match($__route) { 'dashboard' => 'Dashboard', 'profil' => 'Profil', default => '' };
    @endphp
    <div id="__menuCtx" data-menu="{{ $__menuCtx }}" class="hidden"></div>

    {{-- FAB Toggle (tombol + sub-button, untuk semua user) --}}
    @livewire('fab-toggle')

    {{-- Panel Pengaduan (tidak untuk Superadmin) --}}
    @if (! auth()->user()->isSuperadmin())
        @livewire('floating-pengaduan')
    @endif

    {{-- Panel Chat --}}
    @livewire('chat-panel')

    {{-- Leaflet.js --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    @livewireScripts
</body>
</html>
