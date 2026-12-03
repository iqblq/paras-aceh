<div>
    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Daftar User</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ $totalActive }} aktif dari {{ $totalAll }} total user
            </p>
        </div>
        <a href="{{ route('admin.users.tambah') }}" wire:navigate
            class="flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah User
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="mb-4 flex flex-wrap gap-3">
        {{-- Search --}}
        <div class="relative flex-1 min-w-48">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search" type="text"
                placeholder="Cari nama, NIP, username..."
                class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>

        {{-- Filter Status --}}
        <select wire:model.live="status"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
            <option value="">Semua Status</option>
            <option value="active">Aktif</option>
            <option value="inactive">Nonaktif</option>
        </select>

        {{-- Filter Tipe --}}
        <select wire:model.live="tipe"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
            <option value="">Semua Tipe</option>
            <option value="asn">ASN</option>
            <option value="sekretaris">Sekretaris</option>
        </select>

        {{-- Filter Role --}}
        <select wire:model.live="role"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
            <option value="">Semua Role</option>
            <option value="admin">Admin (semua)</option>
            <option value="superadmin">Superadmin</option>
            <option value="admin_kanwil">Admin Kanwil</option>
            <option value="admin_kppn">Admin KPPN</option>
            <option value="regular">User Biasa</option>
        </select>

        {{-- Filter Kanwil (Superadmin saja) --}}
        @superadmin
            <select wire:model.live="kanwilFilter"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="">Semua Kanwil</option>
                @foreach ($this->kanwilOptions as $k)
                    <option value="{{ $k->id }}">{{ $k->provinsi }}</option>
                @endforeach
            </select>
        @endsuperadmin

        {{-- Reset filter --}}
        @if ($search || $status || $tipe || $role || $kanwilFilter)
            <button wire:click="$set('search','');$set('status','');$set('tipe','');$set('role','');$set('kanwilFilter','')"
                class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-500 hover:bg-slate-50">
                Reset
            </button>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        @if ($users->isEmpty())
            <div class="px-5 py-12 text-center text-sm text-slate-400">
                Tidak ada user yang ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50">
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">User</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Jabatan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Kantor</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Role</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50">
                                {{-- User --}}
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        @if ($user->avatar)
                                            <img src="{{ asset('images/avatars/' . $user->avatar->filename) }}"
                                                class="h-8 w-8 rounded-full object-cover bg-slate-200"
                                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'">
                                        @else
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-500">
                                                {{ mb_substr($user->nama, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-slate-800">{{ $user->nama }}</p>
                                            <p class="text-xs text-slate-400 font-mono">
                                                {{ $user->nip ?? $user->username }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Jabatan --}}
                                <td class="px-5 py-3">
                                    @if ($user->jabatan)
                                        <p class="text-slate-700">{{ $user->jabatan->singkatan ?? $user->jabatan->nama }}</p>
                                        @if ($user->unit)
                                            <p class="text-xs text-slate-400">{{ $user->unit->singkatan ?? $user->unit->unit_nama }}</p>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic">Sekretaris</span>
                                    @endif
                                </td>

                                {{-- Kantor --}}
                                <td class="px-5 py-3 text-slate-600 text-xs">
                                    {{ $user->kantor()?->nama ?? '-' }}
                                </td>

                                {{-- Role --}}
                                <td class="px-5 py-3">
                                    @if ($user->adminRole)
                                        @php $roleLabel = match($user->adminRole->role) {
                                            'superadmin'   => ['Superadmin',   'bg-purple-100 text-purple-700'],
                                            'admin_kanwil' => ['Admin Kanwil', 'bg-blue-100 text-blue-700'],
                                            'admin_kppn'   => ['Admin KPPN',   'bg-teal-100 text-teal-700'],
                                            default        => ['Admin',        'bg-slate-100 text-slate-700'],
                                        }; @endphp
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleLabel[1] }}">
                                            {{ $roleLabel[0] }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                        {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Detail --}}
                                        <a href="{{ route('admin.users.detail', $user) }}" wire:navigate
                                            class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-blue-700"
                                            title="Lihat detail">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        {{-- Toggle status --}}
                                        @can('update', $user)
                                            <button
                                                wire:click="toggleStatus({{ $user->id }})"
                                                wire:confirm="{{ $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }} user {{ $user->nama }}?"
                                                class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100
                                                    {{ $user->status === 'active' ? 'hover:text-red-600' : 'hover:text-green-600' }}"
                                                title="{{ $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                @if ($user->status === 'active')
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                @else
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
