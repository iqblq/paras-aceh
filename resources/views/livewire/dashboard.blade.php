<div>
    {{-- Greeting --}}
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">
            Selamat datang, {{ $user->nama }}
        </h1>
        <p class="mt-0.5 text-sm text-slate-500">
            {{ $user->jabatan?->singkatan ?? 'Sekretaris' }}
            @if ($user->unit) · {{ $user->unit->unit_nama }} @endif
            · {{ $user->kantor()?->nama }}
        </p>
    </div>

    {{-- Role badge --}}
    @if ($user->isAdmin())
        <div class="mb-5">
            @php $roleLabel = match($user->adminRole?->role) {
                'superadmin'   => ['Superadmin',   'bg-purple-100 text-purple-700'],
                'admin_kanwil' => ['Admin Kanwil',  'bg-blue-100 text-blue-700'],
                'admin_kppn'   => ['Admin KPPN',    'bg-teal-100 text-teal-700'],
                default        => ['Admin',         'bg-slate-100 text-slate-700'],
            }; @endphp
            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $roleLabel[1] }}">
                <span class="h-1.5 w-1.5 rounded-full" style="background:currentColor"></span>
                {{ $roleLabel[0] }}
            </span>
        </div>
    @endif

    {{-- ── Stat Cards ─────────────────────────────────────────── --}}
    @if ($user->isSuperadmin())
        {{-- Superadmin: statistik global --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-6">
            <x-stat-card label="Total User"         value="{{ $stats['totalUser'] }}"   sub="di semua kantor"          color="blue"/>
            <x-stat-card label="User Aktif"          value="{{ $stats['userAktif'] }}"   sub="dari {{ $stats['totalUser'] }} total" color="green"/>
            <x-stat-card label="Kanwil"              value="{{ $stats['totalKanwil'] }}" sub="DJPb seluruh Indonesia"   color="purple"/>
            <x-stat-card label="KPPN"                value="{{ $stats['totalKppn'] }}"  sub="dari semua kanwil"        color="indigo"/>
            <x-stat-card label="Pendaftaran Pending" value="{{ $stats['pending'] }}"     sub="menunggu persetujuan"     color="{{ $stats['pending'] > 0 ? 'red' : 'slate' }}"/>
            <x-stat-card label="Aktivitas Hari Ini"  value="{{ $stats['logHariIni'] }}"  sub="total aksi hari ini"      color="amber"/>
        </div>

    @elseif ($user->isAdminKanwil())
        {{-- Admin Kanwil --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-6">
            <x-stat-card label="User di Lingkup"     value="{{ $stats['totalUser'] }}"  sub="{{ $user->kanwil?->nama }}"          color="blue"/>
            <x-stat-card label="User Aktif"          value="{{ $stats['userAktif'] }}"  sub="dari {{ $stats['totalUser'] }} total" color="green"/>
            <x-stat-card label="KPPN di Bawah"       value="{{ $stats['totalKppn'] }}"  sub="kantor pelayanan"                    color="indigo"/>
            <x-stat-card label="Pendaftaran Pending" value="{{ $stats['pending'] }}"    sub="menunggu persetujuan"                 color="{{ $stats['pending'] > 0 ? 'red' : 'slate' }}"/>
            <x-stat-card label="Aktivitas Hari Ini"  value="{{ $stats['logHariIni'] }}" sub="aktivitas di lingkup kanwil"          color="amber"/>
        </div>

    @elseif ($user->isAdminKppn())
        {{-- Admin KPPN --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-6">
            <x-stat-card label="User di KPPN"        value="{{ $stats['totalUser'] }}"  sub="{{ $user->kppn?->nama }}" color="blue"/>
            <x-stat-card label="User Aktif"          value="{{ $stats['userAktif'] }}"  sub="dari {{ $stats['totalUser'] }} total" color="green"/>
            <x-stat-card label="Pendaftaran Pending" value="{{ $stats['pending'] }}"    sub="menunggu persetujuan"     color="{{ $stats['pending'] > 0 ? 'red' : 'slate' }}"/>
            <x-stat-card label="Aktivitas Hari Ini"  value="{{ $stats['logHariIni'] }}" sub="aktivitas di KPPN"        color="amber"/>
        </div>

    @else
    {{-- User biasa / LO / Pelaksana --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">


        <x-stat-card 
            label="Total MTL"
            value="{{ $stats['totalMtl'] ?? 0 }}"
            sub="tugas yang diterima"
            color="blue"
        />


        <x-stat-card 
            label="MTL Berjalan"
            value="{{ $stats['mtlBerjalan'] ?? 0 }}"
            sub="sedang diproses"
            color="amber"
        />


        <x-stat-card 
            label="MTL Selesai"
            value="{{ $stats['mtlSelesai'] ?? 0 }}"
            sub="sudah disetujui"
            color="green"
        />


        <x-stat-card 
            label="Aktivitas Saya"
            value="{{ $stats['logSendiri'] ?? 0 }}"
            sub="total aksi tercatat"
            color="purple"
        />


    </div>



    {{-- Informasi Modul Aktif --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6">


        <h2 class="text-lg font-semibold text-slate-800 mb-4">
            Monitoring Tugas
        </h2>


        <div class="grid md:grid-cols-2 gap-4">


            <div class="rounded-lg bg-blue-50 p-4">

                <p class="text-sm text-slate-500">
                    Jabatan
                </p>

                <p class="font-semibold text-blue-700">
                    {{ $user->jabatan?->nama ?? '-' }}
                </p>

            </div>



            <div class="rounded-lg bg-slate-50 p-4">

                <p class="text-sm text-slate-500">
                    Kantor
                </p>

                <p class="font-semibold text-slate-700">
                    {{ $user->kantor()?->nama ?? '-' }}
                </p>

            </div>


        </div>


    </div>

@endif

    {{-- Placeholder konten fitur --}}
    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
        <p class="text-sm text-slate-400">Fitur monitoring & laporan akan ditampilkan di sini.</p>
    </div>
</div>
