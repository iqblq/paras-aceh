<div>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Log Aktivitas</h1>
        <p class="mt-0.5 text-sm text-slate-500">Riwayat semua perubahan data dalam sistem.</p>
    </div>

    {{-- Filter --}}
    <div class="mb-4 flex flex-wrap gap-3">
        {{-- Search --}}
        <div class="relative flex-1 min-w-48">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search" type="text"
                placeholder="Cari nama pelaku atau deskripsi..."
                class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>

        {{-- Filter Event --}}
        <select wire:model.live="event"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
            <option value="">Semua Aksi</option>
            <option value="login">Login</option>
            <option value="created">Dibuat</option>
            <option value="updated">Diubah</option>
            <option value="deleted">Dihapus</option>
            <option value="registration_approved">Pendaftaran Disetujui</option>
            <option value="registration_rejected">Pendaftaran Ditolak</option>
            <option value="role_assigned">Role Diberikan</option>
            <option value="role_revoked">Role Dicabut</option>
            <option value="password_reset">Reset Password</option>
        </select>

        {{-- Date range --}}
        <input wire:model.live="dateFrom" type="date"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
            title="Dari tanggal">
        <input wire:model.live="dateTo" type="date"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
            title="Sampai tanggal">

        {{-- Reset --}}
        @if ($search || $event || $dateFrom || $dateTo)
            <button wire:click="$set('search','');$set('event','');$set('dateFrom','');$set('dateTo','')"
                class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-500 hover:bg-slate-50">
                Reset
            </button>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        @if ($logs->isEmpty())
            <div class="px-5 py-12 text-center text-sm text-slate-400">
                Tidak ada log yang ditemukan.
            </div>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400 w-40">Waktu</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400 w-44">Pelaku</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400 w-32">Aksi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-400">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($logs as $log)
                        @php
                            [$eventLabel, $eventColor] = match ($log->event) {
                                'created'               => ['Dibuat',               'bg-green-100 text-green-700'],
                                'updated'               => ['Diubah',               'bg-blue-100 text-blue-700'],
                                'deleted'               => ['Dihapus',              'bg-red-100 text-red-700'],
                                'login'                 => ['Login',                'bg-slate-100 text-slate-600'],
                                'registration_approved' => ['Pendaftaran Disetujui','bg-green-100 text-green-700'],
                                'registration_rejected' => ['Pendaftaran Ditolak',  'bg-red-100 text-red-700'],
                                'role_assigned'         => ['Role Diberikan',       'bg-purple-100 text-purple-700'],
                                'role_revoked'          => ['Role Dicabut',         'bg-orange-100 text-orange-700'],
                                'password_reset'        => ['Reset Password',       'bg-amber-100 text-amber-700'],
                                default                 => [ucfirst($log->event ?? $log->description), 'bg-slate-100 text-slate-600'],
                            };

                            $changes = $log->properties['attributes'] ?? null;
                            $old     = $log->properties['old'] ?? null;
                            $hasChanges = $changes && $old;
                        @endphp

                        <tr x-data="{ open: false }" class="hover:bg-slate-50">
                            {{-- Waktu --}}
                            <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap align-top">
                                <p>{{ $log->created_at->format('d M Y') }}</p>
                                <p class="text-slate-400">{{ $log->created_at->format('H:i:s') }}</p>
                            </td>

                            {{-- Pelaku --}}
                            <td class="px-5 py-3 align-top">
                                @if ($log->causer instanceof \App\Models\User)
                                    <p class="font-medium text-slate-800">{{ $log->causer->nama }}</p>
                                    <p class="text-xs text-slate-400 font-mono">
                                        {{ $log->causer->nip ?? $log->causer->username }}
                                    </p>
                                @else
                                    <span class="text-xs text-slate-400 italic">Sistem</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-3 align-top">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $eventColor }}">
                                    {{ $eventLabel }}
                                </span>
                            </td>

                            {{-- Detail --}}
                            <td class="px-5 py-3 align-top">
                                {{-- Deskripsi umum --}}
                                <p class="text-slate-700">{{ $log->description }}</p>

                                {{-- Subject info --}}
                                @if ($log->subject instanceof \App\Models\User)
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        User: <span class="font-medium">{{ $log->subject->nama }}</span>
                                    </p>
                                @endif

                                {{-- Tampilkan perubahan jika ada (updated event) --}}
                                @if ($hasChanges)
                                    <button @click="open = !open"
                                        class="mt-1.5 text-xs text-blue-600 hover:underline">
                                        <span x-text="open ? 'Sembunyikan perubahan' : 'Lihat perubahan'"></span>
                                    </button>
                                    <div x-show="open" x-collapse class="mt-2">
                                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs space-y-1.5">
                                            @foreach ($changes as $field => $newVal)
                                                @if (isset($old[$field]) && $old[$field] !== $newVal)
                                                    <div class="flex flex-wrap gap-2">
                                                        <span class="w-32 font-medium text-slate-500 shrink-0">{{ $field }}</span>
                                                        <span class="line-through text-red-500">{{ is_array($old[$field]) ? json_encode($old[$field]) : $old[$field] }}</span>
                                                        <span class="text-slate-400">→</span>
                                                        <span class="text-green-700 font-medium">{{ is_array($newVal) ? json_encode($newVal) : $newVal }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Extra properties untuk event manual --}}
                                @if (in_array($log->event, ['login', 'registration_approved', 'registration_rejected', 'role_assigned', 'role_revoked', 'password_reset']))
                                    @php $extra = $log->properties->except(['attributes', 'old'])->toArray(); @endphp
                                    @if (! empty($extra))
                                        <div class="mt-1.5 text-xs text-slate-400">
                                            @foreach ($extra as $key => $val)
                                                <span class="mr-2">{{ $key }}: <span class="text-slate-600">{{ $val }}</span></span>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($logs->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    {{ $logs->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
