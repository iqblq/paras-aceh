<div>
    <h2 class="mb-1 text-lg font-semibold text-slate-800">Daftar Akun ASN</h2>
    <p class="mb-6 text-sm text-slate-500">Isi data di bawah. Permohonan akan ditinjau admin kantor Anda.</p>

    <form wire:submit="daftar" novalidate class="space-y-4">

        {{-- ── Data Pribadi ──────────────────────────────────── --}}
        <div>
            <label class="label">Nama Lengkap</label>
            <input wire:model="nama" type="text" placeholder="Nama sesuai SK jabatan" class="input {{ $errors->has('nama') ? 'input-error' : '' }}">
            @error('nama') <p class="errmsg">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label">NIP</label>
            <input wire:model="nip" type="text" inputmode="numeric" maxlength="18" placeholder="18 digit angka" class="input {{ $errors->has('nip') ? 'input-error' : '' }}">
            @error('nip') <p class="errmsg">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label">Email Dinas</label>
            <div class="flex overflow-hidden rounded-lg border {{ $errors->has('emailPrefix') ? 'border-red-400 bg-red-50' : 'border-slate-300' }} focus-within:ring-2 focus-within:ring-blue-300 focus-within:border-transparent">
                <input wire:model="emailPrefix" type="text" placeholder="nama.anda"
                    class="min-w-0 flex-1 bg-transparent px-3.5 py-2.5 text-sm outline-none">
                <span class="flex items-center border-l border-slate-300 bg-slate-100 px-3 text-sm text-slate-500 whitespace-nowrap">@kemenkeu.go.id</span>
            </div>
            @error('emailPrefix') <p class="errmsg">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label">Nomor HP / WhatsApp</label>
            <input wire:model="hp" type="tel" placeholder="08xxxxxxxxxx" class="input {{ $errors->has('hp') ? 'input-error' : '' }}">
            @error('hp') <p class="errmsg">{{ $message }}</p> @enderror
        </div>

        {{-- ── Pemilihan Kantor ───────────────────────────────── --}}
        <div class="border-t border-slate-100 pt-4">
            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Kantor</p>

            <div class="space-y-3">
                {{-- Jenis Kantor --}}
                <div>
                    <label class="label">Jenis Kantor</label>
                    <select wire:model.live="kantorTipe" class="input {{ $errors->has('kantorTipe') ? 'input-error' : '' }}">
                        <option value="">-- Pilih jenis kantor --</option>
                        <option value="kanwil">Kanwil DJPb</option>
                        <option value="kppn">KPPN</option>
                    </select>
                    @error('kantorTipe') <p class="errmsg">{{ $message }}</p> @enderror
                </div>

                @if ($kantorTipe)
                    {{-- Pilih Kanwil --}}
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

                    {{-- Pilih KPPN (hanya jika jenis kantor = KPPN dan kanwil sudah dipilih) --}}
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
            </div>
        </div>

        {{-- ── Pemilihan Jabatan ──────────────────────────────── --}}
        @php
            $kantorReady = $kantorTipe === 'kanwil' ? (bool) $kanwilId : (bool) $kppnId;
        @endphp

        @if ($kantorReady)
            <div class="border-t border-slate-100 pt-4">
                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Jabatan</p>

                <div class="space-y-3">

                    {{-- Pilih Bagian/Bidang (Kanwil saja) --}}
                    @if ($kantorTipe === 'kanwil')
                        <div>
                            <label class="label">Pilih Bagian / Bidang <span class="text-slate-400 font-normal">(opsional — kosongkan jika Kepala Kanwil)</span></label>
                            <select wire:model.live="bagianBidangId" class="input">
                                <option value="">-- Tidak dipilih (Kepala Kanwil) --</option>
                                @foreach ($this->bagianBidangOptions as $j)
                                    <option value="{{ $j->id }}">{{ $j->unit_nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Pilih Subbagian / Seksi / Jafung --}}
                    @php
                        $subUnitReady = $kantorTipe === 'kppn' || ($kantorTipe === 'kanwil' && $bagianBidangId);
                    @endphp

                    @if ($subUnitReady)
                        <div>
                            <label class="label">
                                @if ($kantorTipe === 'kanwil')
                                    Pilih Subbagian / Seksi / Jabatan Fungsional
                                    <span class="text-slate-400 font-normal">(opsional — kosongkan jika Kepala Bagian/Bidang)</span>
                                @else
                                    Pilih Subbagian / Seksi / Jabatan Fungsional
                                    <span class="text-slate-400 font-normal">(opsional — kosongkan jika Kepala KPPN)</span>
                                @endif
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

                    {{-- Pilih Peran (hanya jika subUnit dipilih dan bukan Jafung) --}}
                    @if ($subUnitId && ! $this->subUnitIsJafung)
                        <div>
                            <label class="label">Pilih Peran / Jabatan</label>
                            <select wire:model.live="peranId" class="input {{ $errors->has('peranId') ? 'input-error' : '' }}">
                                <option value="">-- Pilih peran --</option>
                                @php
                                    $kepalaOpts    = $this->peranOptions->where('level', '<=', 3)->where('kategori', 'struktural')->where('nama', '!=', 'Pelaksana');
                                    $pelaksanaOpts = $this->peranOptions->where('nama', 'Pelaksana');
                                    $jafungOpts2   = $this->peranOptions->where('kategori', 'fungsional');
                                @endphp
                                @foreach ($kepalaOpts as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                @endforeach
                                @foreach ($pelaksanaOpts as $j)
                                    <option value="{{ $j->id }}">Pelaksana</option>
                                @endforeach
                                @if ($jafungOpts2->isNotEmpty())
                                    <optgroup label="Jabatan Fungsional">
                                        @foreach ($jafungOpts2 as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            @error('peranId') <p class="errmsg">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Info box jabatan lengkap --}}
                    @if ($this->infoJabatan)
                        <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-blue-400 mb-1">Jabatan yang dipilih</p>
                            <p class="text-sm font-medium text-blue-800">{{ $this->infoJabatan }}</p>
                        </div>
                    @endif

                </div>
            </div>
        @endif

        {{-- Submit --}}
        <button type="submit"
            class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
            wire:loading.attr="disabled">
            <span wire:loading.remove>Kirim Permohonan</span>
            <span wire:loading>Memproses...</span>
        </button>

    </form>

    <p class="mt-5 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-blue-700 hover:underline">Masuk di sini</a>
    </p>
</div>

<style>
    .label  { @apply block mb-1.5 text-sm font-medium text-slate-700; }
    .input  { @apply w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent; }
    .input-error { @apply border-red-400 bg-red-50; }
    .errmsg { @apply mt-1 text-xs text-red-600; }
</style>
