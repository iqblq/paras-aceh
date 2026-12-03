<div class="max-w-2xl">

    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Profil Saya</h1>
        <p class="mt-0.5 text-sm text-slate-500">Kelola data pribadi dan keamanan akun Anda.</p>
    </div>

    @if ($user->isSekretaris())
        <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">
            Sebagai Sekretaris, Anda dapat mengubah nama, nomor HP, dan NIK. Password dikelola oleh administrator.
        </div>
    @endif

    <div class="space-y-4">

        {{-- ── Avatar & Info Singkat ──────────────────────────── --}}
        <div class="flex items-center gap-5 rounded-xl border border-slate-200 bg-white p-5">
            <div class="relative shrink-0">
                @if ($user->avatar)
                    <img src="{{ asset('images/avatars/' . $user->avatar->filename) }}"
                        class="h-20 w-20 rounded-full object-cover bg-slate-100 ring-2 ring-white ring-offset-2 ring-offset-slate-100"
                        onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'">
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-blue-100 text-2xl font-bold text-blue-600">
                        {{ mb_substr($user->nama, 0, 1) }}
                    </div>
                @endif

                <button wire:click="bukaAvatarModal"
                    class="absolute bottom-0 right-0 flex h-7 w-7 items-center justify-center rounded-full bg-blue-700 text-white shadow hover:bg-blue-800">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </button>
            </div>

            <div>
                <p class="text-lg font-bold text-slate-800">{{ $user->nama }}</p>
                <p class="text-sm text-slate-500">
                    {{ $user->jabatan?->singkatan ?? 'Sekretaris' }}
                    @if ($user->unit) · {{ $user->unit->singkatan ?? $user->unit->unit_nama }} @endif
                </p>
                <p class="text-sm text-slate-500">{{ $user->kantor()?->nama }}</p>
                @if ($user->adminRole)
                    @php $roleLabel = match($user->adminRole->role) {
                        'superadmin'   => ['Superadmin',   'bg-purple-100 text-purple-700'],
                        'admin_kanwil' => ['Admin Kanwil', 'bg-blue-100 text-blue-700'],
                        'admin_kppn'   => ['Admin KPPN',   'bg-teal-100 text-teal-700'],
                        default        => ['Admin',        'bg-slate-100 text-slate-700'],
                    }; @endphp
                    <span class="mt-1 inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleLabel[1] }}">
                        {{ $roleLabel[0] }}
                    </span>
                @endif
            </div>
        </div>

        {{-- ── Info Pribadi ─────────────────────────────────────── --}}
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <h2 class="text-sm font-semibold text-slate-700">Info Pribadi</h2>
                @if (! $editingInfo)
                    <button wire:click="bukaEditInfo" class="text-xs text-blue-700 hover:underline">Edit</button>
                @endif
            </div>

            @if ($editingInfo)
                <div class="space-y-3 px-5 py-4">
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

                    @if ($user->tipe === 'asn')
                        <div>
                            <label class="label">Email Dinas</label>
                            <div class="flex overflow-hidden rounded-lg border {{ $errors->has('editEmailPrefix') ? 'border-red-400 bg-red-50' : 'border-slate-300' }} focus-within:ring-2 focus-within:ring-blue-300">
                                <input wire:model="editEmailPrefix" type="text"
                                    class="min-w-0 flex-1 bg-transparent px-3.5 py-2.5 text-sm outline-none">
                                <span class="flex items-center border-l border-slate-300 bg-slate-100 px-3 text-sm text-slate-500 whitespace-nowrap">@kemenkeu.go.id</span>
                            </div>
                            @error('editEmailPrefix') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <div>
                            <label class="label">NIK</label>
                            <input wire:model="editNik" type="text" inputmode="numeric" maxlength="16"
                                placeholder="16 digit angka"
                                class="input {{ $errors->has('editNik') ? 'input-error' : '' }}">
                            @error('editNik') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <button wire:click="simpanInfo"
                            class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">Simpan</button>
                        <button wire:click="$set('editingInfo', false)"
                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    </div>
                </div>
            @else
                <dl class="divide-y divide-slate-100">
                    @php
                        if ($user->tipe === 'asn') {
                            $rows = [
                                'Nama'    => $user->nama,
                                'NIP'     => $user->nip,
                                'Email'   => ($user->email_prefix ?? '') . '@kemenkeu.go.id',
                                'HP / WA' => $user->hp,
                            ];
                        } else {
                            $rows = [
                                'Nama'     => $user->nama,
                                'NIK'      => $user->nik ?? '—',
                                'Username' => $user->username,
                                'HP / WA'  => $user->hp,
                            ];
                        }
                    @endphp
                    @foreach ($rows as $label => $value)
                        <div class="flex gap-4 px-5 py-2.5">
                            <dt class="w-28 shrink-0 text-xs text-slate-400">{{ $label }}</dt>
                            <dd class="text-sm text-slate-700 font-mono">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        {{-- ── Ganti Password ───────────────────────────────────── --}}
        @if (! $user->isSekretaris())
            <div class="rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <h2 class="text-sm font-semibold text-slate-700">Keamanan Akun</h2>
                    @if (! $showPasswordForm)
                        <button wire:click="$set('showPasswordForm', true)"
                            class="text-xs text-blue-700 hover:underline">Ganti Password</button>
                    @endif
                </div>

                @if ($showPasswordForm)
                    <div class="space-y-3 px-5 py-4">
                        {{-- Syarat password --}}
                        <div class="rounded-lg bg-slate-50 border border-slate-200 px-3 py-2.5 text-xs text-slate-500">
                            Password harus: min. 8 karakter, mengandung huruf besar, huruf kecil, angka, dan simbol.
                        </div>

                        <div>
                            <label class="label">Password Saat Ini</label>
                            <input wire:model="currentPassword" type="password"
                                class="input {{ $errors->has('currentPassword') ? 'input-error' : '' }}">
                            @error('currentPassword') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label">Password Baru</label>
                            <input wire:model="newPassword" type="password"
                                class="input {{ $errors->has('newPassword') ? 'input-error' : '' }}">
                            @error('newPassword') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label">Konfirmasi Password Baru</label>
                            <input wire:model="newPasswordConfirm" type="password"
                                class="input {{ $errors->has('newPasswordConfirm') ? 'input-error' : '' }}">
                            @error('newPasswordConfirm') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="simpanPassword"
                                class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">Simpan Password</button>
                            <button wire:click="$set('showPasswordForm', false)"
                                class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                        </div>
                    </div>
                @elseif ($passwordChanged)
                    <div class="px-5 py-3 text-sm text-green-700">
                        ✓ Password berhasil diubah.
                    </div>
                @else
                    <div class="px-5 py-3 text-sm text-slate-400">
                        Password terakhir diubah: tidak diketahui. Ubah secara berkala untuk keamanan akun.
                    </div>
                @endif
            </div>
        @endif

    </div>

    {{-- ── Modal Ganti Avatar ───────────────────────────────────── --}}
    @if ($showAvatarModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showAvatarModal', false)"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Pilih Avatar</h3>

                {{-- Grid avatar template --}}
                @if ($this->avatarOptions->isNotEmpty())
                    <div class="mb-4 grid grid-cols-5 gap-2">
                        @foreach ($this->avatarOptions as $avatar)
                            <button type="button" wire:click="$set('selectedAvatarId', {{ $avatar->id }})"
                                class="relative flex flex-col items-center rounded-xl border-2 p-1.5 transition
                                    {{ $selectedAvatarId === $avatar->id ? 'border-blue-600 bg-blue-50' : 'border-slate-200 hover:border-slate-300' }}">
                                <img src="{{ asset('images/avatars/' . $avatar->filename) }}"
                                    class="h-12 w-12 rounded-full object-cover bg-slate-100"
                                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z\'/%3E%3C/svg%3E'">
                                @if ($selectedAvatarId === $avatar->id)
                                    <span class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-blue-600">
                                        <svg class="h-2.5 w-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Upload foto sendiri --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="mb-2 text-xs font-medium text-slate-600">Atau upload foto sendiri (JPG/PNG, maks 1 MB)</p>
                    <input wire:model="uploadedAvatar" type="file" accept=".jpg,.jpeg,.png"
                        class="w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-blue-700">
                    @error('uploadedAvatar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @if ($uploadedAvatar)
                        <img src="{{ $uploadedAvatar->temporaryUrl() }}"
                            class="mt-2 h-14 w-14 rounded-full object-cover border border-slate-200">
                    @endif
                </div>

                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('showAvatarModal', false)"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                    <button wire:click="simpanAvatar" wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpanAvatar">Simpan</span>
                        <span wire:loading wire:target="simpanAvatar">Menyimpan...</span>
                    </button>
                </div>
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
