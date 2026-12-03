<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Tambah User</h1>
        <p class="mt-0.5 text-sm text-slate-500">Daftarkan ASN atau Sekretaris ke dalam sistem.</p>
    </div>

    @if ($berhasil)
        <div class="max-w-md rounded-xl border border-green-200 bg-white p-6">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-800">User berhasil ditambahkan</p>
                    <p class="text-sm text-slate-500">Salin password di bawah sebelum menutup halaman ini.</p>
                </div>
            </div>
            <div class="rounded-lg border-2 border-dashed border-blue-300 bg-blue-50 px-5 py-4 text-center">
                <p class="mb-1 text-xs font-medium uppercase tracking-wide text-blue-500">Password Awal</p>
                <p class="font-mono text-2xl font-bold tracking-wider text-blue-800">{{ $generatedPassword }}</p>
            </div>
            <p class="mt-3 text-xs text-slate-400">Password ini tidak akan ditampilkan lagi.</p>
            <div class="mt-5 flex gap-3">
                <button wire:click="tambahLagi"
                    class="flex-1 rounded-lg border border-slate-200 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Tambah User Lagi
                </button>
                <a href="{{ route('admin.users.index') }}" wire:navigate
                    class="flex-1 rounded-lg bg-blue-700 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800">
                    Ke Daftar User
                </a>
            </div>
        </div>
    @else
        <div class="rounded-xl border border-slate-200 bg-white p-6">
                    <form wire:submit="simpan" novalidate class="space-y-4">

                        {{-- Toggle ASN / Sekretaris --}}
                        <div>
                            <label class="label">Tipe User</label>
                            <div class="flex w-fit gap-1 rounded-lg border border-slate-200 bg-slate-50 p-1">
                                <button type="button" wire:click="$set('tipe', 'asn')"
                                    class="rounded-md px-4 py-1.5 text-sm font-medium transition {{ $tipe === 'asn' ? 'bg-white shadow text-blue-700' : 'text-slate-500 hover:text-slate-700' }}">ASN</button>
                                <button type="button" wire:click="$set('tipe', 'sekretaris')"
                                    class="rounded-md px-4 py-1.5 text-sm font-medium transition {{ $tipe === 'sekretaris' ? 'bg-white shadow text-blue-700' : 'text-slate-500 hover:text-slate-700' }}">Sekretaris</button>
                            </div>
                        </div>

                        {{-- Nama --}}
                        <div>
                            <label class="label">Nama Lengkap</label>
                            <input wire:model="nama" type="text" placeholder="Nama lengkap" class="input {{ $errors->has('nama') ? 'input-error' : '' }}">
                            @error('nama') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>

                        @if ($tipe === 'asn')
                            <div>
                                <label class="label">NIP</label>
                                <input wire:model="nip" type="text" inputmode="numeric" maxlength="18" placeholder="18 digit angka" class="input {{ $errors->has('nip') ? 'input-error' : '' }}">
                                @error('nip') <p class="errmsg">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label">Email Dinas</label>
                                <div class="flex overflow-hidden rounded-lg border {{ $errors->has('emailPrefix') ? 'border-red-400' : 'border-slate-300' }} focus-within:ring-2 focus-within:ring-blue-300">
                                    <input wire:model="emailPrefix" type="text" placeholder="nama.anda" class="min-w-0 flex-1 bg-transparent px-3.5 py-2.5 text-sm outline-none">
                                    <span class="flex items-center border-l border-slate-300 bg-slate-100 px-3 text-sm text-slate-500">@kemenkeu.go.id</span>
                                </div>
                                @error('emailPrefix') <p class="errmsg">{{ $message }}</p> @enderror
                            </div>
                        @else
                            <div>
                                <label class="label">NIK</label>
                                <input wire:model="nik" type="text" inputmode="numeric" maxlength="16" placeholder="16 digit angka" class="input {{ $errors->has('nik') ? 'input-error' : '' }}">
                                @error('nik') <p class="errmsg">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label">Username</label>
                                <input wire:model="username" type="text" placeholder="min. 4 karakter" class="input {{ $errors->has('username') ? 'input-error' : '' }}">
                                @error('username') <p class="errmsg">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        <div>
                            <label class="label">Nomor HP / WhatsApp</label>
                            <input wire:model="hp" type="tel" placeholder="08xxxxxxxxxx" class="input {{ $errors->has('hp') ? 'input-error' : '' }}">
                            @error('hp') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>

                        {{-- ── Pemilihan Kantor ──────────────────────────── --}}
                        <div class="border-t border-slate-100 pt-4">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Kantor</p>
                            <div class="space-y-3">

                                @can('superadmin')
                                    <div>
                                        <label class="label">Jenis Kantor</label>
                                        <select wire:model.live="kantorTipe" class="input {{ $errors->has('kantorTipe') ? 'input-error' : '' }}">
                                            <option value="">-- Pilih jenis kantor --</option>
                                            <option value="kanwil">Kanwil DJPb</option>
                                            <option value="kppn">KPPN</option>
                                        </select>
                                    </div>
                                    @if ($kantorTipe)
                                        <div>
                                            <label class="label">Pilih Kanwil</label>
                                            <select wire:model.live="kanwilId" class="input {{ $errors->has('kanwilId') ? 'input-error' : '' }}">
                                                <option value="">-- Pilih Kanwil --</option>
                                                @foreach ($this->kanwilOptions as $k)
                                                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                                @endforeach
                                            </select>
                                            @error('kanwilId') <p class="errmsg">{{ $message }}</p> @enderror
                                        </div>
                                        @if ($kantorTipe === 'kppn' && $kanwilId)
                                            <div>
                                                <label class="label">Pilih KPPN</label>
                                                <select wire:model.live="kppnId" class="input {{ $errors->has('kppnId') ? 'input-error' : '' }}">
                                                    <option value="">-- Pilih KPPN --</option>
                                                    @foreach ($this->kppnOptions as $k)
                                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                                    @endforeach
                                                </select>
                                                @error('kppnId') <p class="errmsg">{{ $message }}</p> @enderror
                                            </div>
                                        @endif
                                    @endif
                                @else
                                    {{-- Admin Kanwil / KPPN: kantor sudah terkunci --}}
                                    <div>
                                        <label class="label">Kantor</label>
                                        <input type="text" disabled value="{{ auth()->user()->kantor()?->nama }}"
                                            class="input border-slate-200 bg-slate-50 text-slate-500">
                                    </div>
                                    @if (auth()->user()->isAdminKanwil() && $tipe === 'asn')
                                        <div>
                                            <label class="label">Ditempatkan di</label>
                                            <select wire:model.live="kantorTipe" class="input">
                                                <option value="kanwil">Kanwil (kantor saya)</option>
                                                <option value="kppn">KPPN di lingkup kanwil saya</option>
                                            </select>
                                        </div>
                                        @if ($kantorTipe === 'kppn')
                                            <div>
                                                <label class="label">Pilih KPPN</label>
                                                <select wire:model.live="kppnId" class="input {{ $errors->has('kppnId') ? 'input-error' : '' }}">
                                                    <option value="">-- Pilih KPPN --</option>
                                                    @foreach ($this->kppnOptions as $k)
                                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                                    @endforeach
                                                </select>
                                                @error('kppnId') <p class="errmsg">{{ $message }}</p> @enderror
                                            </div>
                                        @endif
                                    @endif
                                @endcan

                            </div>
                        </div>

                        {{-- ── Pemilihan Jabatan (ASN saja) ──────────────── --}}
                        @php
                            $kantorReady = $kantorTipe === 'kanwil' ? (bool) $kanwilId : (bool) $kppnId;
                        @endphp

                        @if ($tipe === 'asn' && $kantorReady)
                            <div class="border-t border-slate-100 pt-4">
                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Jabatan</p>
                                <div class="space-y-3">

                                    @if ($kantorTipe === 'kanwil')
                                        <div>
                                            <label class="label">Pilih Bagian / Bidang <span class="font-normal text-slate-400">(opsional)</span></label>
                                            <select wire:model.live="bagianBidangId" class="input">
                                                <option value="">-- Tidak dipilih (Kepala Kanwil) --</option>
                                                @foreach ($this->bagianBidangOptions as $j)
                                                    <option value="{{ $j->id }}">{{ $j->unit_nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    @php $subUnitReady = $kantorTipe === 'kppn' || ($kantorTipe === 'kanwil' && $bagianBidangId); @endphp

                                    @if ($subUnitReady)
                                        <div>
                                            <label class="label">
                                                Pilih Subbagian / Seksi / Jabatan Fungsional
                                                <span class="font-normal text-slate-400">(opsional)</span>
                                            </label>
                                            <select wire:model.live="subUnitId" class="input">
                                                <option value="">
                                                    @if ($kantorTipe === 'kanwil') -- Tidak dipilih (Kepala Bagian/Bidang) --
                                                    @else -- Tidak dipilih (Kepala KPPN) -- @endif
                                                </option>
                                                @php
                                                    $strukturalOpts = $this->subUnitOptions->where('kategori', 'struktural');
                                                    $jafungOpts     = $this->subUnitOptions->where('kategori', 'fungsional');
                                                @endphp
                                                @if ($strukturalOpts->isNotEmpty())
                                                    <optgroup label="Subbagian / Seksi">
                                                        @foreach ($strukturalOpts as $j)
                                                            <option value="{{ $j->id }}">{{ $j->unit_nama }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if ($jafungOpts->isNotEmpty())
                                                    <optgroup label="Jabatan Fungsional">
                                                        @foreach ($jafungOpts as $j)
                                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select>
                                        </div>
                                    @endif

                                    @if ($subUnitId && ! $this->subUnitIsJafung)
                                        <div>
                                            <label class="label">Pilih Peran / Jabatan</label>
                                            <select wire:model.live="peranId" class="input {{ $errors->has('peranId') ? 'input-error' : '' }}">
                                                <option value="">-- Pilih peran --</option>
                                                @foreach ($this->peranOptions->where('kategori', 'struktural')->where('nama', '!=', 'Pelaksana') as $j)
                                                    <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                                @endforeach
                                                @foreach ($this->peranOptions->where('nama', 'Pelaksana') as $j)
                                                    <option value="{{ $j->id }}">Pelaksana</option>
                                                @endforeach
                                                @if ($this->peranOptions->where('kategori', 'fungsional')->isNotEmpty())
                                                    <optgroup label="Jabatan Fungsional">
                                                        @foreach ($this->peranOptions->where('kategori', 'fungsional') as $j)
                                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select>
                                            @error('peranId') <p class="errmsg">{{ $message }}</p> @enderror
                                        </div>
                                    @endif

                                    @if ($this->infoJabatan)
                                        <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-blue-400">Jabatan yang dipilih</p>
                                            <p class="text-sm font-medium text-blue-800">{{ $this->infoJabatan }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-700">
                            Password akan dibuat otomatis dan ditampilkan sekali setelah menyimpan.
                        </div>

                        <button type="submit"
                            class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>Simpan & Buat Password</span>
                            <span wire:loading>Menyimpan...</span>
                        </button>

                    </form>
                </div>
    @endif
</div>

<style>
    .label     { @apply block mb-1.5 text-sm font-medium text-slate-700; }
    .input     { @apply w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent; }
    .input-error { @apply border-red-400 bg-red-50; }
    .errmsg    { @apply mt-1 text-xs text-red-600; }

    [x-cloak] { display: none !important; }
</style>
