<div class="max-w-3xl">

    {{-- Back --}}
    <a href="{{ route('admin.users.index') }}" wire:navigate
        class="mb-5 inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar User
    </a>

    {{-- ── Header user ─────────────────────────────────────────── --}}
    <div class="mb-6 flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5">
        @if ($user->avatar)
            <img src="{{ asset('images/avatars/' . $user->avatar->filename) }}"
                class="h-16 w-16 rounded-full object-cover bg-slate-100"
                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'">
        @else
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-600">
                {{ mb_substr($user->nama, 0, 1) }}
            </div>
        @endif
        <div class="flex-1">
            <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl font-bold text-slate-800">{{ $user->nama }}</h1>
                @if ($user->adminRole)
                    @php $roleLabel = match($user->adminRole->role) {
                        'superadmin'   => ['Superadmin',   'bg-purple-100 text-purple-700'],
                        'admin_kanwil' => ['Admin Kanwil', 'bg-blue-100 text-blue-700'],
                        'admin_kppn'   => ['Admin KPPN',   'bg-teal-100 text-teal-700'],
                        default        => ['Admin',        'bg-slate-100 text-slate-700'],
                    }; @endphp
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleLabel[1] }}">{{ $roleLabel[0] }}</span>
                @endif
                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                    {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                    {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ $user->jabatan?->singkatan ?? 'Sekretaris' }}
                @if ($user->unit) · {{ $user->unit->singkatan ?? $user->unit->unit_nama }} @endif
                · {{ $user->kantor()?->nama }}
            </p>
        </div>
    </div>

    <div class="space-y-4">

        {{-- ── Info Akun ────────────────────────────────────────── --}}
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <h2 class="text-sm font-semibold text-slate-700">Info Akun</h2>
                @can('update', $user)
                    @if (! $editingInfo)
                        <button wire:click="bukaEditInfo" class="text-xs text-blue-700 hover:underline">Edit</button>
                    @endif
                @endcan
            </div>

            @if ($editingInfo)
                <div class="px-5 py-4 space-y-3">
                    <div>
                        <label class="label">Nama Lengkap</label>
                        <input wire:model="editNama" type="text" class="input {{ $errors->has('editNama') ? 'input-error' : '' }}">
                        @error('editNama') <p class="errmsg">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Nomor HP / WhatsApp</label>
                        <input wire:model="editHp" type="tel" class="input {{ $errors->has('editHp') ? 'input-error' : '' }}">
                        @error('editHp') <p class="errmsg">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="simpanInfo" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">Simpan</button>
                        <button wire:click="$set('editingInfo', false)" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    </div>
                </div>
            @else
                <dl class="divide-y divide-slate-100">
                    @php $rows = [
                        'Tipe'    => $user->tipe === 'asn' ? 'ASN' : 'PPNPN / Sekretaris',
                        ($user->nip ? 'NIP' : 'NIK')   => $user->nip ?? $user->nik,
                        ($user->nip ? 'Username Login' : 'Username') => $user->nip ? 'NIP' : $user->username,
                        'Email'   => $user->nip ? ($user->email_prefix . '@kemenkeu.go.id') : '—',
                        'HP / WA' => $user->hp,
                        'Kantor'  => $user->kantor()?->nama,
                        'Jabatan' => $user->jabatan?->nama ?? 'Sekretaris',
                    ]; @endphp
                    @foreach ($rows as $label => $value)
                        <div class="flex gap-4 px-5 py-2.5">
                            <dt class="w-36 shrink-0 text-xs text-slate-400">{{ $label }}</dt>
                            <dd class="text-sm text-slate-700">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        {{-- ── Role Admin ───────────────────────────────────────── --}}
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <h2 class="text-sm font-semibold text-slate-700">Role Admin</h2>
                @if ($user->adminRole)
                    @can('revokeAdminRole', $user)
                        <button wire:click="revokeRole" wire:confirm="Cabut role admin dari {{ $user->nama }}?"
                            class="text-xs text-red-600 hover:underline">Cabut Role</button>
                    @endcan
                @elseif (! $user->isSekretaris() && count($this->assignableRoles) > 0)
                    <button wire:click="bukaRoleModal" class="text-xs text-blue-700 hover:underline">Assign Role</button>
                @endif
            </div>
            <div class="px-5 py-3">
                @if ($user->adminRole)
                    <p class="text-sm text-slate-700">{{ $roleLabel[0] ?? ucwords(str_replace('_', ' ', $user->adminRole->role)) }}</p>
                @elseif ($user->isSekretaris())
                    <p class="text-sm text-slate-400 italic">Sekretaris tidak dapat memiliki role admin.</p>
                @else
                    <p class="text-sm text-slate-400 italic">Tidak memiliki role admin.</p>
                @endif
            </div>
        </div>

        {{-- ── Jabatan Tambahan ─────────────────────────────────── --}}
        @can('update', $user)
            <div class="rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-700">Jabatan / Indukan Tambahan</h2>
                        <p class="text-xs text-slate-400">Untuk jabatan fungsional & Pelaksana lintas seksi</p>
                    </div>
                    <button wire:click="bukaJabatanTambahan" class="text-xs text-blue-700 hover:underline">+ Tambah</button>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($user->jabatanTambahan as $jt)
                        <div class="flex items-center justify-between px-5 py-3">
                            <div>
                                <p class="text-sm text-slate-700">{{ $jt->jabatan->nama }}</p>
                                @if ($jt->catatan)
                                    <p class="text-xs text-slate-400">{{ $jt->catatan }}</p>
                                @endif
                            </div>
                            <button wire:click="hapusJabatanTambahan({{ $jt->id }})"
                                wire:confirm="Hapus jabatan tambahan ini?"
                                class="text-xs text-red-500 hover:underline">Hapus</button>
                        </div>
                    @empty
                        <p class="px-5 py-3 text-sm text-slate-400 italic">Belum ada jabatan tambahan.</p>
                    @endforelse
                </div>
            </div>
        @endcan

        {{-- ── Reset Password ───────────────────────────────────── --}}
        @can('update', $user)
            <div class="rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-700">Reset Password</h2>
                        <p class="text-xs text-slate-400">
                            @if ($user->isSekretaris()) Admin mengatur password Sekretaris langsung.
                            @else Password baru akan di-generate otomatis.
                            @endif
                        </p>
                    </div>
                    <button wire:click="bukaPasswordModal" class="text-xs text-blue-700 hover:underline">Reset</button>
                </div>
                <div class="px-5 py-3 text-xs text-slate-400">
                    Login terakhir sebelum reset: user perlu login ulang dan melakukan setup pertama kali kembali.
                </div>
            </div>
        @endcan

    </div>

    {{-- ── Modal Assign Role ────────────────────────────────────── --}}
    @if ($showRoleModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showRoleModal', false)"></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Assign Role Admin</h3>
                <div>
                    <label class="label">Pilih Role</label>
                    <select wire:model="newRole" class="input {{ $errors->has('newRole') ? 'input-error' : '' }}">
                        <option value="">-- Pilih --</option>
                        @foreach ($this->assignableRoles as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('newRole') <p class="errmsg">{{ $message }}</p> @enderror
                </div>
                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('showRoleModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    <button wire:click="assignRole"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">Assign</button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal Jabatan Tambahan ───────────────────────────────── --}}
    @if ($showJabatanTambahanModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showJabatanTambahanModal', false)"></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Tambah Jabatan / Indukan</h3>
                <div class="space-y-3">
                    <div>
                        <label class="label">Jabatan / Seksi Indukan</label>
                        <select wire:model="newJabatanTambahanId" class="input {{ $errors->has('newJabatanTambahanId') ? 'input-error' : '' }}">
                            <option value="">-- Pilih --</option>
                            @foreach ($this->jabatanTambahanOptions as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                        @error('newJabatanTambahanId') <p class="errmsg">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input wire:model="newJabatanTambahanCatatan" type="text" placeholder="Alasan penugasan..." class="input">
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('showJabatanTambahanModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    <button wire:click="simpanJabatanTambahan"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">Simpan</button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal Reset Password ─────────────────────────────────── --}}
    @if ($showPasswordModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @if(! $generatedPassword) wire:click="$set('showPasswordModal', false)" @endif></div>
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">

                @if ($generatedPassword)
                    <h3 class="mb-3 text-base font-semibold text-slate-800">Password Berhasil Direset</h3>
                    <p class="mb-3 text-sm text-slate-500">Salin password berikut dan kirimkan ke {{ $user->nama }}.</p>
                    <div class="rounded-lg border-2 border-dashed border-blue-300 bg-blue-50 px-5 py-3 text-center">
                        <p class="font-mono text-xl font-bold tracking-wider text-blue-800">{{ $generatedPassword }}</p>
                    </div>
                    <p class="mt-2 text-xs text-slate-400">Password ini tidak akan ditampilkan lagi.</p>
                    <button wire:click="$set('showPasswordModal', false);$set('generatedPassword', null)"
                        class="mt-4 w-full rounded-lg bg-blue-700 py-2 text-sm font-medium text-white hover:bg-blue-800">
                        Tutup
                    </button>
                @else
                    <h3 class="mb-3 text-base font-semibold text-slate-800">Reset Password</h3>

                    @if ($user->isSekretaris())
                        <p class="mb-3 text-sm text-slate-500">Masukkan password baru untuk Sekretaris ini.</p>
                        <div>
                            <label class="label">Password Baru</label>
                            <input wire:model="newPasswordManual" type="password"
                                placeholder="Min. 8 karakter" class="input {{ $errors->has('newPasswordManual') ? 'input-error' : '' }}">
                            @error('newPasswordManual') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Password baru akan dibuat otomatis. User perlu login ulang dan melakukan setup pertama.</p>
                    @endif

                    <div class="mt-5 flex justify-end gap-3">
                        <button wire:click="$set('showPasswordModal', false)"
                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                        <button wire:click="resetPassword" wire:loading.attr="disabled"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-60">
                            <span wire:loading.remove wire:target="resetPassword">Reset Password</span>
                            <span wire:loading wire:target="resetPassword">Memproses...</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>

<style>
    .label  { @apply block mb-1.5 text-sm font-medium text-slate-700; }
    .input  { @apply w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent; }
    .input-error { @apply border-red-400 bg-red-50; }
    .errmsg { @apply mt-1 text-xs text-red-600; }
</style>
