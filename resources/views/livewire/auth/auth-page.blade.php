<div
    x-data="{
        panel: '{{ $initialPanel }}',
        showPass: false,
        realPw: '',
        peekActive: false,
        peekTimer: null,
        rememberMe: $wire.entangle('rememberUsername'),
        realId: {{ json_encode($identifier) }},
    realNama: {{ json_encode($nama) }},
    realNip: {{ json_encode($nip) }},
    emailDomainSel: '@kemenkeu.go.id',
    emailDomainPart: '',
    realEmail: {{ json_encode($emailPrefix) }},
    realHpRaw: {{ json_encode(substr($hp, 2)) }},
    showKantorModal: false,
    showJabatanModal: false,
    kantorSaved: {{ json_encode(!empty($kantorTipe)) }},
    jabatanSaved: {{ json_encode((bool) $this->finalJabatanId) }},
    kantorModalError: '',
    kantorDdOpen: '',
    tmpKantorTipe: '',
    tmpKanwilId: '',
    tmpKppnId: '',
    allKanwil: @js($this->kanwilOptions->map(fn($k) => ['id' => (string) $k->id, 'nama' => $k->nama])->values()),
    allKppn: @js(\App\Models\Kppn::orderBy('nama')->get()->groupBy('kanwil_id')->map(fn($g) => $g->map(fn($k) => ['id' => (string) $k->id, 'nama' => $k->nama])->values())),

        get tmpKppnOptions() {
            if (!this.tmpKanwilId) return [];
            return this.allKppn[this.tmpKanwilId] || [];
        },
        get tmpKanwilNama() {
            if (!this.tmpKanwilId) return 'Pilih Kanwil';
            const k = this.allKanwil.find(k => k.id === this.tmpKanwilId);
            return k ? k.nama : 'Pilih Kanwil';
        },
        get tmpKppnNama() {
            if (!this.tmpKppnId) return 'Pilih KPPN';
            const k = this.tmpKppnOptions.find(k => k.id === this.tmpKppnId);
            return k ? k.nama : 'Pilih KPPN';
        },

        get dispHp() {
            const d = this.realHpRaw;
            if (!d) return '';
            if (d.length <= 2) return d;
            let r = d.slice(0, 2);
            for (let i = 2; i < d.length; i += 4) r += ' - ' + d.slice(i, i + 4);
            return r;
        },

        get emailDomainValid() {
            if (this.emailDomainSel !== 'custom') return true;
            return this.emailDomainPart.length > 0 && /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(this.emailDomainPart);
        },

        get dispPw() {
            if (this.showPass) return this.realPw;
            const n = this.realPw.length;
            if (n === 0) return '';
            if (this.peekActive) return '•'.repeat(n - 1) + this.realPw[n - 1];
            return '•'.repeat(n);
        },

        get idLabel() {
            if (!this.realId) return 'NIP / Username';
            return /^\d/.test(this.realId) ? 'NIP' : 'Username';
        },

        switchPanel(name) {
            this.panel = name;
            const titles = { login: 'Masuk — SI-PANTAS', register: 'Daftar — SI-PANTAS', cek: 'Cek Status — SI-PANTAS' };
            document.title = titles[name] ?? 'SI-PANTAS';
        },

        pwKeydown(e) {
            const el = this.$refs.pwDisplay;
            const s = el.selectionStart, en = el.selectionEnd;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) { this.realPw = this.realPw.slice(0, s) + this.realPw.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s > 0) { this.realPw = this.realPw.slice(0, s - 1) + this.realPw.slice(s); this.$nextTick(() => el.setSelectionRange(s - 1, s - 1)); }
                this.peekActive = false; clearTimeout(this.peekTimer);
            } else if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) { this.realPw = this.realPw.slice(0, s) + this.realPw.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s < this.realPw.length) { this.realPw = this.realPw.slice(0, s) + this.realPw.slice(s + 1); this.$nextTick(() => el.setSelectionRange(s, s)); }
                this.peekActive = false; clearTimeout(this.peekTimer);
            } else if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                e.preventDefault();
                this.realPw = this.realPw.slice(0, s) + e.key + this.realPw.slice(en);
                this.peekActive = true; clearTimeout(this.peekTimer);
                this.peekTimer = setTimeout(() => { this.peekActive = false; }, 750);
                this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
            }
        },

        pwPaste(e) {
            e.preventDefault();
            const el = this.$refs.pwDisplay, s = el.selectionStart, en = el.selectionEnd;
            const txt = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!txt) return;
            this.realPw = this.realPw.slice(0, s) + txt + this.realPw.slice(en);
            this.peekActive = false; clearTimeout(this.peekTimer);
            this.$nextTick(() => el.setSelectionRange(s + txt.length, s + txt.length));
        },

        idKeydown(e) {
            const el = this.$refs.idDisplay, s = el.selectionStart, en = el.selectionEnd;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Escape'].includes(e.key)) return;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) { this.realId = this.realId.slice(0, s) + this.realId.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s > 0) { this.realId = this.realId.slice(0, s - 1) + this.realId.slice(s); this.$nextTick(() => el.setSelectionRange(s - 1, s - 1)); }
                return;
            }
            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) { this.realId = this.realId.slice(0, s) + this.realId.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s < this.realId.length) { this.realId = this.realId.slice(0, s) + this.realId.slice(s + 1); this.$nextTick(() => el.setSelectionRange(s, s)); }
                return;
            }
            if (e.key.length !== 1) return;
            e.preventDefault();
            const ch = e.key;
            const result = this.realId.slice(0, s) + ch + this.realId.slice(en);
            const firstChar = result[0] || ch;
            const isNip = /^\d$/.test(firstChar);
            const newLen = this.realId.length - (en - s) + 1;
            if (isNip) {
                if (!/^\d$/.test(ch) || newLen > 18) return;
                this.realId = this.realId.slice(0, s) + ch + this.realId.slice(en);
            } else {
                if (!/^[a-zA-Z0-9_\-]$/.test(ch) || newLen > 20) return;
                this.realId = this.realId.slice(0, s) + ch.toUpperCase() + this.realId.slice(en);
            }
            this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
        },

        idPaste(e) {
            e.preventDefault();
            const el = this.$refs.idDisplay, s = el.selectionStart, en = el.selectionEnd;
            const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!raw) return;
            const result = this.realId.slice(0, s) + raw + this.realId.slice(en);
            const firstChar = result[0] || raw[0];
            const isNip = firstChar && /^\d$/.test(firstChar);
            const baseLen = this.realId.length - (en - s);
            let filtered = isNip ? raw.replace(/\D/g, '') : raw.replace(/[^a-zA-Z0-9_\-]/g, '').toUpperCase();
            filtered = filtered.slice(0, (isNip ? 18 : 20) - baseLen);
            if (!filtered) return;
            this.realId = this.realId.slice(0, s) + filtered + this.realId.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + filtered.length, s + filtered.length));
        },

        namaKeydown(e) {
            const el = this.$refs.namaDisplay, s = el.selectionStart, en = el.selectionEnd;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Escape'].includes(e.key)) return;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) { this.realNama = this.realNama.slice(0, s) + this.realNama.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s > 0) { this.realNama = this.realNama.slice(0, s - 1) + this.realNama.slice(s); this.$nextTick(() => el.setSelectionRange(s - 1, s - 1)); }
                return;
            }
            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) { this.realNama = this.realNama.slice(0, s) + this.realNama.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s < this.realNama.length) { this.realNama = this.realNama.slice(0, s) + this.realNama.slice(s + 1); this.$nextTick(() => el.setSelectionRange(s, s)); }
                return;
            }
            if (e.key.length !== 1) return;
            e.preventDefault();
            if (!/^[a-zA-Z .,\-']$/.test(e.key)) return;
            const ch = /^[a-zA-Z]$/.test(e.key) ? e.key.toUpperCase() : e.key;
            this.realNama = this.realNama.slice(0, s) + ch + this.realNama.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
        },

        namaPaste(e) {
            e.preventDefault();
            const el = this.$refs.namaDisplay, s = el.selectionStart, en = el.selectionEnd;
            const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!raw) return;
            const cleaned = raw.replace(/[^a-zA-Z .,\-']/g, '').toUpperCase();
            if (!cleaned) return;
            this.realNama = this.realNama.slice(0, s) + cleaned + this.realNama.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + cleaned.length, s + cleaned.length));
        },

        nipKeydown(e) {
            const el = this.$refs.nipDisplay, s = el.selectionStart, en = el.selectionEnd;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Escape'].includes(e.key)) return;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) { this.realNip = this.realNip.slice(0, s) + this.realNip.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s > 0) { this.realNip = this.realNip.slice(0, s - 1) + this.realNip.slice(s); this.$nextTick(() => el.setSelectionRange(s - 1, s - 1)); }
                return;
            }
            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) { this.realNip = this.realNip.slice(0, s) + this.realNip.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s < this.realNip.length) { this.realNip = this.realNip.slice(0, s) + this.realNip.slice(s + 1); this.$nextTick(() => el.setSelectionRange(s, s)); }
                return;
            }
            if (e.key.length !== 1) return;
            e.preventDefault();
            if (!/^\d$/.test(e.key)) return;
            if (this.realNip.length - (en - s) >= 18) return;
            this.realNip = this.realNip.slice(0, s) + e.key + this.realNip.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
        },

        nipPaste(e) {
            e.preventDefault();
            const el = this.$refs.nipDisplay, s = el.selectionStart, en = el.selectionEnd;
            const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!raw) return;
            const baseLen = this.realNip.length - (en - s);
            const filtered = raw.replace(/\D/g, '').slice(0, 18 - baseLen);
            if (!filtered) return;
            this.realNip = this.realNip.slice(0, s) + filtered + this.realNip.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + filtered.length, s + filtered.length));
        },

        emailKeydown(e) {
            const el = this.$refs.emailDisplay, s = el.selectionStart, en = el.selectionEnd;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Escape'].includes(e.key)) return;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) { this.realEmail = this.realEmail.slice(0, s) + this.realEmail.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s > 0) { this.realEmail = this.realEmail.slice(0, s - 1) + this.realEmail.slice(s); this.$nextTick(() => el.setSelectionRange(s - 1, s - 1)); }
                return;
            }
            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) { this.realEmail = this.realEmail.slice(0, s) + this.realEmail.slice(en); this.$nextTick(() => el.setSelectionRange(s, s)); }
                else if (s < this.realEmail.length) { this.realEmail = this.realEmail.slice(0, s) + this.realEmail.slice(s + 1); this.$nextTick(() => el.setSelectionRange(s, s)); }
                return;
            }
            if (e.key.length !== 1) return;
            e.preventDefault();
            if (!/^[a-zA-Z0-9._+\-]$/.test(e.key)) return;
            if (this.realEmail.length - (en - s) >= 60) return;
            const ch = e.key.toLowerCase();
            this.realEmail = this.realEmail.slice(0, s) + ch + this.realEmail.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
        },

        emailPaste(e) {
            e.preventDefault();
            const el = this.$refs.emailDisplay, s = el.selectionStart, en = el.selectionEnd;
            const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!raw) return;
            const baseLen = this.realEmail.length - (en - s);
            const cleaned = raw.replace(/[^a-zA-Z0-9._+\-]/g, '').toLowerCase().slice(0, 60 - baseLen);
            if (!cleaned) return;
            this.realEmail = this.realEmail.slice(0, s) + cleaned + this.realEmail.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + cleaned.length, s + cleaned.length));
        },

        hpRawToFmt(rawPos) {
            let fmtPos = 0, rawCount = 0, inGroup = 0, groupSize = 2;
            while (rawCount < rawPos) {
                rawCount++; fmtPos++; inGroup++;
                if (inGroup === groupSize) {
                    if (rawCount < rawPos) fmtPos += 3;
                    inGroup = 0; groupSize = 4;
                }
            }
            return fmtPos;
        },

        hpFmtToRaw(fmtPos, formatted) {
            let count = 0;
            for (let i = 0; i < fmtPos && i < formatted.length; i++) {
                if (/\d/.test(formatted[i])) count++;
            }
            return count;
        },

        hpKeydown(e) {
            const el = this.$refs.hpDisplay;
            const fmt = this.dispHp;
            const s = el.selectionStart, en = el.selectionEnd;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Escape'].includes(e.key)) return;
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) {
                    const rawS = this.hpFmtToRaw(s, fmt), rawE = this.hpFmtToRaw(en, fmt);
                    this.realHpRaw = this.realHpRaw.slice(0, rawS) + this.realHpRaw.slice(rawE);
                    this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(rawS), this.hpRawToFmt(rawS)));
                } else if (s > 0) {
                    const rawPos = this.hpFmtToRaw(s, fmt);
                    if (rawPos > 0) {
                        this.realHpRaw = this.realHpRaw.slice(0, rawPos - 1) + this.realHpRaw.slice(rawPos);
                        this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(rawPos - 1), this.hpRawToFmt(rawPos - 1)));
                    }
                }
                return;
            }
            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) {
                    const rawS = this.hpFmtToRaw(s, fmt), rawE = this.hpFmtToRaw(en, fmt);
                    this.realHpRaw = this.realHpRaw.slice(0, rawS) + this.realHpRaw.slice(rawE);
                    this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(rawS), this.hpRawToFmt(rawS)));
                } else {
                    const rawPos = this.hpFmtToRaw(s, fmt);
                    if (rawPos < this.realHpRaw.length) {
                        this.realHpRaw = this.realHpRaw.slice(0, rawPos) + this.realHpRaw.slice(rawPos + 1);
                        this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(rawPos), this.hpRawToFmt(rawPos)));
                    }
                }
                return;
            }
            if (e.key.length !== 1) return;
            e.preventDefault();
            if (!/^\d$/.test(e.key)) return;
            const rawS = this.hpFmtToRaw(s, fmt), rawE = this.hpFmtToRaw(en, fmt);
            if (this.realHpRaw.length - (rawE - rawS) >= 14) return;
            if (rawS === 0 && (e.key === '0' || e.key === '8')) return;
            this.realHpRaw = this.realHpRaw.slice(0, rawS) + e.key + this.realHpRaw.slice(rawE);
            this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(rawS + 1), this.hpRawToFmt(rawS + 1)));
        },

        hpPaste(e) {
            e.preventDefault();
            const el = this.$refs.hpDisplay;
            const fmt = this.dispHp;
            const s = el.selectionStart, en = el.selectionEnd;
            const rawS = this.hpFmtToRaw(s, fmt), rawE = this.hpFmtToRaw(en, fmt);
            let digits = ((e.clipboardData || window.clipboardData).getData('text') || '').replace(/\D/g, '');
            if (digits.startsWith('08')) digits = digits.slice(2);
            else if (digits.startsWith('8') || digits.startsWith('0')) digits = digits.slice(1);
            if (rawS === 0) while (digits.length > 0 && (digits[0] === '0' || digits[0] === '8')) digits = digits.slice(1);
            const available = 14 - (this.realHpRaw.length - (rawE - rawS));
            const filtered = digits.slice(0, available);
            if (!filtered) return;
            this.realHpRaw = this.realHpRaw.slice(0, rawS) + filtered + this.realHpRaw.slice(rawE);
            const newRawPos = rawS + filtered.length;
            this.$nextTick(() => el.setSelectionRange(this.hpRawToFmt(newRawPos), this.hpRawToFmt(newRawPos)));
        }
    }"
    @password-cleared.window="realPw = ''; peekActive = false; clearTimeout(peekTimer);"
    class="relative select-none"
>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- PANEL: LOGIN                                                --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-show="panel === 'login'"
         x-transition:enter="transition ease-out duration-280"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2">

        <h2 class="text-lg font-semibold text-slate-800 mb-3 text-center">Masuk ke Akun Anda</h2>

        <form @submit.prevent="$wire.identifier = realId; $wire.password = realPw; $wire.login()" novalidate>

            {{-- NIP / Username --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    <span x-text="idLabel">NIP / Username</span>
                </label>
                <input type="text" x-ref="idDisplay" x-effect="$el.value = realId"
                    @keydown="idKeydown($event)" @paste="idPaste($event)"
                    :inputmode="realId.length === 0 || /^\d/.test(realId) ? 'numeric' : 'text'"
                    autocomplete="username" placeholder="Ketik NIP atau username"
                    class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition
                        {{ $errors->has('identifier') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                        focus:outline-none focus:ring-2 focus:border-transparent">
                @error('identifier')
                    <p class="mt-1.5 text-xs text-red-600 flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 mt-px shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="text" x-ref="pwDisplay" x-effect="$el.value = dispPw"
                        @keydown="pwKeydown($event)" @paste="pwPaste($event)"
                        autocomplete="off" spellcheck="false" placeholder="Masukkan password"
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-lg border text-sm transition
                            {{ $errors->has('password') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                            focus:outline-none focus:ring-2 focus:border-transparent">
                    <button type="button"
                        @click="showPass = !showPass; peekActive = false; clearTimeout(peekTimer);"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none rounded p-1"
                        tabindex="-1">
                        <svg x-show="!showPass" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                        <svg x-show="showPass" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" style="display:none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600 flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 mt-px shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            {{-- Ingat Username --}}
            <div class="flex justify-center mb-3">
                <button type="button" @click="rememberMe = !rememberMe"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-sm border transition-all duration-200 select-none"
                    :class="rememberMe ? 'text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100' : 'text-slate-400 bg-slate-50 border-slate-200 hover:bg-slate-100 hover:text-slate-500'">
                    <span>Ingat Username</span>
                    <svg x-show="!rememberMe" x-cloak class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path d="M2.5 2.5l9 9M11.5 2.5l-9 9"/>
                    </svg>
                    <svg x-show="rememberMe" x-cloak class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 7.5l3.5 3.5 6.5-6.5"/>
                    </svg>
                </button>
            </div>

            {{-- Tombol Masuk --}}
            <button type="submit"
                class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold rounded-lg transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-60 flex items-center justify-center gap-2"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="login" class="animate-spin w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login">Memproses...</span>
            </button>
        </form>

        {{-- Link ke panel lain --}}
        <div class="mt-5 space-y-2">
            <button type="button" @click="switchPanel('register')"
                class="flex items-center gap-3 w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition-all duration-150 group">
                <span class="flex items-center justify-center w-8 h-8 rounded-md bg-white border border-slate-200 text-blue-600 shrink-0 transition-all duration-150 group-hover:border-blue-200 group-hover:bg-blue-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                    </svg>
                </span>
                <div class="flex-1 text-left">
                    <p class="text-xs text-slate-400 leading-none mb-0.5">Belum punya akun?</p>
                    <p class="text-sm font-medium text-slate-700 group-hover:text-blue-700 transition-colors duration-150">Daftar di sini</p>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-400 group-hover:translate-x-0.5 transition-all duration-150 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </button>

            <button type="button" @click="switchPanel('cek')"
                class="flex items-center gap-3 w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition-all duration-150 group">
                <span class="flex items-center justify-center w-8 h-8 rounded-md bg-white border border-slate-200 text-blue-600 shrink-0 transition-all duration-150 group-hover:border-blue-200 group-hover:bg-blue-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                    </svg>
                </span>
                <div class="flex-1 text-left">
                    <p class="text-xs text-slate-400 leading-none mb-0.5">Sudah daftar?</p>
                    <p class="text-sm font-medium text-slate-700 group-hover:text-blue-700 transition-colors duration-150">Cek status pendaftaran</p>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-400 group-hover:translate-x-0.5 transition-all duration-150 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- PANEL: DAFTAR                                               --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-show="panel === 'register'"
         x-transition:enter="transition ease-out duration-280"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         style="display:none;">

        <div class="mb-1">
            <button type="button" @click="switchPanel('login')"
                class="flex items-center gap-1 text-sm text-slate-400 hover:text-slate-600 transition-colors mb-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                <span>Kembali</span>
            </button>
            <h2 class="text-lg font-semibold text-slate-800 text-center">Daftar Akun</h2>
        </div>
        <p class="mb-4 text-sm text-slate-500 text-center">Isi data di bawah. Permohonan akan ditinjau admin kantor Anda.</p>

        <form @submit.prevent="$wire.nama = realNama; $wire.nip = realNip; $wire.emailPrefix = realEmail; $wire.emailDomain = (emailDomainSel === 'custom' ? '@' + emailDomainPart : emailDomainSel); $wire.hp = '08' + realHpRaw; $wire.daftar()" novalidate class="space-y-4">

            <div>
                <label class="auth-label">
                    Nama Lengkap
                    <span class="relative -top-px ml-1 group inline-flex items-center">
                        <span :class="realNama.length > 0 ? 'border-blue-300 text-blue-500' : 'border-slate-300 text-slate-400'"
                            class="inline-flex items-center justify-center w-3 h-3 rounded-full border text-[8px] font-bold leading-none cursor-default select-none">!</span>
                        <span x-text="realNama.length > 0 ? 'Isi sudah sesuai' : 'Wajib diisi'"
                            :class="realNama.length > 0 ? 'bg-blue-100 text-slate-800' : 'bg-slate-700 text-white'"
                            class="pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-1.5 z-20 px-2 py-1 rounded text-[10px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150"></span>
                    </span>
                </label>
                <input x-ref="namaDisplay" x-effect="$el.value = realNama"
                    @keydown="namaKeydown($event)" @paste="namaPaste($event)"
                    type="text" autocomplete="name" placeholder="Nama pegawai"
                    class="auth-input {{ $errors->has('nama') ? 'auth-input-error' : '' }}"
                    :class="realNama.length > 0 ? 'auth-input-filled' : ''">
                @error('nama') <p class="auth-errmsg" x-show="realNama.length === 0">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="auth-label">
                    NIP
                    <span class="relative -top-px ml-1 group inline-flex items-center">
                        <span :class="realNip.length === 18 ? 'border-blue-300 text-blue-500' : (realNip.length > 0 ? 'border-red-300 text-red-500' : 'border-slate-300 text-slate-400')"
                            class="inline-flex items-center justify-center w-3 h-3 rounded-full border text-[8px] font-bold leading-none cursor-default select-none">!</span>
                        <span x-text="realNip.length === 18 ? 'Isi sudah sesuai' : (realNip.length > 0 ? 'Seharusnya terisi 18 digit' : 'Wajib diisi')"
                            :class="realNip.length === 18 ? 'bg-blue-100 text-slate-800' : (realNip.length > 0 ? 'bg-red-100 text-slate-800' : 'bg-slate-700 text-white')"
                            class="pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-1.5 z-20 px-2 py-1 rounded text-[10px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150"></span>
                    </span>
                </label>
                <input x-ref="nipDisplay" x-effect="$el.value = realNip"
                    @keydown="nipKeydown($event)" @paste="nipPaste($event)"
                    type="text" inputmode="numeric" maxlength="18" placeholder="18 digit angka"
                    class="auth-input {{ $errors->has('nip') ? 'auth-input-error' : '' }}"
                    :class="realNip.length > 0 && realNip.length < 18 ? 'auth-input-error' : (realNip.length === 18 ? 'auth-input-filled' : '')">
                @error('nip') <p class="auth-errmsg" x-show="realNip.length === 0">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="auth-label">
                    Email
                    <span class="relative -top-px ml-1 group inline-flex items-center">
                        <span :class="(realEmail.length > 0 && emailDomainValid) ? 'border-blue-300 text-blue-500' : ((emailDomainSel === 'custom' && emailDomainPart.length > 0 && !emailDomainValid) ? 'border-red-300 text-red-500' : 'border-slate-300 text-slate-400')"
                            class="inline-flex items-center justify-center w-3 h-3 rounded-full border text-[8px] font-bold leading-none cursor-default select-none">!</span>
                        <span x-text="(realEmail.length > 0 && emailDomainValid) ? 'Isi sudah sesuai' : ((emailDomainSel === 'custom' && emailDomainPart.length > 0 && !emailDomainValid) ? 'Format domain tidak valid' : 'Wajib diisi')"
                            :class="(realEmail.length > 0 && emailDomainValid) ? 'bg-blue-100 text-slate-800' : ((emailDomainSel === 'custom' && emailDomainPart.length > 0 && !emailDomainValid) ? 'bg-red-100 text-slate-800' : 'bg-slate-700 text-white')"
                            class="pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-1.5 z-20 px-2 py-1 rounded text-[10px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150"></span>
                    </span>
                </label>
                <div class="flex overflow-hidden rounded-lg border {{ $errors->has('emailPrefix') || $errors->has('emailDomain') ? 'border-red-400 bg-red-50' : 'border-slate-300' }} focus-within:ring-2 focus-within:ring-blue-300 focus-within:border-transparent"
                     :class="(emailDomainSel === 'custom' && emailDomainPart.length > 0 && !emailDomainValid) ? 'border-red-400 bg-red-50' : (realEmail.length > 0 && emailDomainValid ? 'border-blue-400 bg-blue-50' : '')">
                    <input x-ref="emailDisplay" x-effect="$el.value = realEmail"
                        @keydown="emailKeydown($event)" @paste="emailPaste($event)"
                        type="text" autocomplete="email" placeholder="nama.email"
                        class="min-w-0 flex-1 bg-transparent px-3.5 py-2.5 text-sm outline-none">

                    {{-- Dropdown domain (saat bukan custom) --}}
                    <div x-show="emailDomainSel !== 'custom'" class="relative flex shrink-0 items-stretch border-l border-slate-300">
                        <select x-model="emailDomainSel"
                            @change="if (emailDomainSel === 'custom') $nextTick(() => $refs.domainCustomInput?.focus())"
                            class="appearance-none bg-slate-100 pl-3 pr-7 py-2.5 text-sm text-slate-600 focus:outline-none cursor-pointer h-full">
                            <option value="@kemenkeu.go.id">@kemenkeu.go.id</option>
                            <option value="@gmail.com">@gmail.com</option>
                            <option value="custom">Custom...</option>
                        </select>
                        <span class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </span>
                    </div>

                    {{-- Input custom domain --}}
                    <div x-show="emailDomainSel === 'custom'" style="display:none" class="flex shrink-0 items-stretch">
                        <span class="flex items-center border-l border-slate-300 bg-slate-100 px-2 text-sm text-slate-500 select-none">@</span>
                        <input x-ref="domainCustomInput" x-model="emailDomainPart"
                            type="text" placeholder="domain.com"
                            class="min-w-0 w-28 bg-transparent border-l border-slate-300 px-2 py-2.5 text-sm outline-none">
                        <button type="button"
                            @click="emailDomainSel = '@kemenkeu.go.id'; emailDomainPart = ''"
                            class="flex items-center border-l border-slate-300 bg-slate-100 px-2 text-slate-400 hover:text-slate-600 transition-colors"
                            tabindex="-1" title="Batal custom">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                @error('emailPrefix') <p class="auth-errmsg" x-show="realEmail.length === 0">{{ $message }}</p> @enderror
                @error('emailDomain') <p class="auth-errmsg">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="auth-label">
                    Nomor HP / WhatsApp
                    <span class="relative -top-px ml-1 group inline-flex items-center">
                        <span :class="realHpRaw.length >= 8 ? 'border-blue-300 text-blue-500' : (realHpRaw.length > 0 ? 'border-red-300 text-red-500' : 'border-slate-300 text-slate-400')"
                            class="inline-flex items-center justify-center w-3 h-3 rounded-full border text-[8px] font-bold leading-none cursor-default select-none">!</span>
                        <span x-text="realHpRaw.length >= 8 ? 'Isi sudah sesuai' : (realHpRaw.length > 0 ? 'Seharusnya terisi 10 - 16 digit' : 'Wajib diisi')"
                            :class="realHpRaw.length >= 8 ? 'bg-blue-100 text-slate-800' : (realHpRaw.length > 0 ? 'bg-red-100 text-slate-800' : 'bg-slate-700 text-white')"
                            class="pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-1.5 z-20 px-2 py-1 rounded text-[10px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150"></span>
                    </span>
                </label>
                <div class="flex overflow-hidden rounded-lg border {{ $errors->has('hp') ? 'border-red-400 bg-red-50' : 'border-slate-300' }} focus-within:ring-2 focus-within:ring-blue-300 focus-within:border-transparent"
                     :class="realHpRaw.length > 0 && realHpRaw.length < 8 ? 'border-red-400 bg-red-50' : (realHpRaw.length >= 8 ? 'border-blue-400 bg-blue-50' : '')">
                    <span class="flex items-center bg-slate-100 border-r border-slate-300 px-3 text-sm text-slate-500 select-none font-medium">08</span>
                    <input x-ref="hpDisplay" x-effect="$el.value = dispHp"
                        @keydown="hpKeydown($event)" @paste="hpPaste($event)"
                        type="text" inputmode="numeric" placeholder="XX - XXXX - XXXX"
                        class="min-w-0 flex-1 bg-transparent px-3 py-2.5 text-sm outline-none">
                </div>
                @error('hp') <p class="auth-errmsg" x-show="realHpRaw.length === 0">{{ $message }}</p> @enderror
            </div>

            {{-- Tombol Pilih Kantor & Jabatan --}}
            <div class="border-t border-slate-100 pt-4 space-y-3">
                <div class="flex gap-2">
                    {{-- Tombol Pilih Kantor --}}
                    <button type="button" @click="tmpKantorTipe = $wire.kantorTipe; tmpKanwilId = $wire.kanwilId; tmpKppnId = $wire.kppnId; kantorDdOpen = ''; showKantorModal = true"
                        :class="kantorSaved
                            ? 'bg-blue-600 hover:bg-blue-700 text-white border-blue-600'
                            : 'bg-slate-100 hover:bg-slate-200 text-slate-500 border-slate-200'"
                        class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg border text-sm font-medium transition-all duration-150">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                        <span x-text="kantorSaved ? 'Ubah Kantor' : 'Pilih Kantor'"></span>
                    </button>

                    {{-- Tombol Pilih Jabatan --}}
                    <button type="button"
                        @click="kantorSaved && (showJabatanModal = true)"
                        :disabled="!kantorSaved"
                        :class="jabatanSaved
                            ? 'bg-blue-600 hover:bg-blue-700 text-white border-blue-600'
                            : (kantorSaved
                                ? 'bg-white hover:bg-slate-50 text-slate-600 border-slate-300'
                                : 'bg-slate-50 text-slate-300 border-slate-200 cursor-not-allowed')"
                        class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg border text-sm font-medium transition-all duration-150">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                        <span x-text="jabatanSaved ? 'Ubah Jabatan' : 'Pilih Jabatan'"></span>
                    </button>
                </div>

                {{-- Info Kantor dan Jabatan Dipilih --}}
                <div x-show="kantorSaved" class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-400 mb-1">Kantor dan Jabatan Dipilih</p>
                    <p class="text-sm font-medium text-blue-800">{{ $this->selectedKantorNama ?? '-' }}</p>
                    @if ($this->infoJabatan)
                        <p class="text-sm text-blue-700 mt-0.5">{{ $this->infoJabatan }}</p>
                    @endif
                </div>

                {{-- Error validasi --}}
                @error('kantorTipe') <p class="auth-errmsg">{{ $message }}</p> @enderror
                @error('kanwilId')   <p class="auth-errmsg">{{ $message }}</p> @enderror
                @error('kppnId')     <p class="auth-errmsg">{{ $message }}</p> @enderror
                @error('peranId')    <p class="auth-errmsg">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60 flex items-center justify-center gap-2"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="daftar" class="animate-spin w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span wire:loading.remove wire:target="daftar">Kirim Permohonan</span>
                <span wire:loading wire:target="daftar">Memproses...</span>
            </button>
        </form>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- PANEL: CEK PENDAFTARAN                                      --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-show="panel === 'cek'"
         x-transition:enter="transition ease-out duration-280"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         style="display:none;">

        <div class="mb-4">
            <button type="button" @click="switchPanel('login')"
                class="flex items-center gap-1 text-sm text-slate-400 hover:text-slate-600 transition-colors mb-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                <span>Kembali</span>
            </button>
            <h2 class="text-lg font-semibold text-slate-800 text-center">Cek Status Pendaftaran</h2>
        </div>

        @if (! $checked)
            <p class="mb-5 text-sm text-slate-500">Masukkan NIP dan token yang kamu terima saat mendaftar.</p>
            <form wire:submit="cek" novalidate class="space-y-4">
                <div>
                    <label class="auth-label">NIP</label>
                    <input wire:model="cekNip" type="text" inputmode="numeric" maxlength="18" placeholder="18 digit angka"
                        class="auth-input {{ $errors->has('cekNip') ? 'auth-input-error' : '' }}">
                    @error('cekNip') <p class="auth-errmsg">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="auth-label">Token Pendaftaran</label>
                    <input wire:model="cekToken" type="text" maxlength="4" placeholder="4 karakter, cth. A3K9"
                        class="auth-input uppercase tracking-widest font-mono {{ $errors->has('cekToken') ? 'auth-input-error' : '' }}">
                    @error('cekToken') <p class="auth-errmsg">{{ $message }}</p> @enderror
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60 flex items-center justify-center gap-2"
                    wire:loading.attr="disabled">
                    <svg wire:loading wire:target="cek" class="animate-spin w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span wire:loading.remove wire:target="cek">Cek Status</span>
                    <span wire:loading wire:target="cek">Mencari...</span>
                </button>
            </form>

        @else
            @if (! $result)
                <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                        <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-red-700">Data tidak ditemukan</p>
                    <p class="mt-1 text-sm text-red-500">NIP atau token tidak cocok.</p>
                </div>

            @elseif ($result->status === 'pending')
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100">
                            <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-amber-800">Menunggu Persetujuan</p>
                            <p class="text-sm text-amber-600">Permohonan sedang ditinjau oleh admin.</p>
                        </div>
                    </div>
                    <dl class="space-y-1.5 text-sm">
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-amber-600">Nama</dt><dd class="text-amber-900 font-medium">{{ $result->nama }}</dd></div>
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-amber-600">Jabatan</dt><dd class="text-amber-900">{{ $result->jabatan?->nama ?? '-' }}</dd></div>
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-amber-600">Kantor</dt><dd class="text-amber-900">{{ $result->kanwil?->nama ?? $result->kppn?->nama ?? '-' }}</dd></div>
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-amber-600">Didaftarkan</dt><dd class="text-amber-900">{{ $result->created_at->format('d M Y, H:i') }}</dd></div>
                    </dl>
                </div>

            @elseif ($result->status === 'approved')
                <div class="rounded-xl border border-green-200 bg-green-50 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100">
                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-green-800">Permohonan Disetujui!</p>
                            <p class="text-sm text-green-600">Oleh {{ $result->reviewedBy?->nama ?? 'Admin' }} — {{ $result->reviewed_at?->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <dl class="space-y-1.5 text-sm mb-4">
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-green-700">Nama</dt><dd class="text-green-900 font-medium">{{ $result->nama }}</dd></div>
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-green-700">Jabatan</dt><dd class="text-green-900">{{ $result->jabatan?->nama ?? '-' }}</dd></div>
                        <div class="flex gap-3"><dt class="w-24 shrink-0 text-green-700">Kantor</dt><dd class="text-green-900">{{ $result->kanwil?->nama ?? $result->kppn?->nama ?? '-' }}</dd></div>
                    </dl>
                    @if ($result->generated_password)
                        <div class="rounded-lg border border-green-300 bg-white p-4 text-center mb-3">
                            <p class="text-xs text-green-600 mb-1">Password awal kamu:</p>
                            <p class="font-mono text-xl font-bold tracking-wider text-green-800">{{ $result->generated_password }}</p>
                        </div>
                        <p class="text-xs text-green-600 mb-4">Gunakan password ini untuk login pertama kali. Kamu akan diminta mengganti setelah masuk.</p>
                    @else
                        <div class="rounded-lg border border-green-200 bg-white px-4 py-3 mb-4">
                            <p class="text-sm text-green-700">Password sudah diambil atau dikirim langsung oleh admin. Hubungi admin jika belum menerima.</p>
                        </div>
                    @endif
                    <button type="button" @click="switchPanel('login')"
                        class="block w-full rounded-lg bg-green-700 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-green-800">
                        Login Sekarang →
                    </button>
                </div>

            @elseif ($result->status === 'rejected')
                <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100">
                            <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-red-700">Permohonan Ditolak</p>
                            <p class="text-sm text-red-500">Oleh {{ $result->reviewedBy?->nama ?? 'Admin' }} — {{ $result->reviewed_at?->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    @if ($result->rejection_reason)
                        <div class="rounded-lg border border-red-200 bg-white px-4 py-3 mb-4">
                            <p class="text-xs font-medium text-red-500 mb-1">Alasan penolakan:</p>
                            <p class="text-sm text-red-700">{{ $result->rejection_reason }}</p>
                        </div>
                    @endif
                    <button type="button" @click="switchPanel('register')"
                        class="block w-full rounded-lg border border-red-300 bg-white py-2.5 text-center text-sm font-medium text-red-700 transition hover:bg-red-50">
                        Daftar Ulang
                    </button>
                </div>
            @endif

            <button wire:click="resetCek" class="mt-4 w-full text-center text-sm text-slate-400 hover:text-slate-600 transition-colors">
                ← Cek dengan data berbeda
            </button>
        @endif
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: PILIH KANTOR                                         --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-show="showKantorModal" x-cloak
         class="fixed inset-0 z-[9998] flex items-center justify-center bg-black/40 p-4"
         @keydown.escape.window="showKantorModal = false; kantorModalError = ''; kantorDdOpen = ''">

        <div class="bg-white rounded-xl shadow-xl w-[360px] max-h-[90vh] flex flex-col"
             @click.stop @click="kantorDdOpen = ''">

            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 shrink-0">
                <h3 class="text-base font-semibold text-slate-800">Pilih Kantor</h3>
                <button type="button" @click="showKantorModal = false; kantorModalError = ''; kantorDdOpen = ''"
                    class="text-slate-400 hover:text-slate-600 transition-colors rounded p-0.5">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-5 py-4 space-y-3 overflow-y-auto flex-1 min-h-0">

                    {{-- Jenis Kantor --}}
                    <div>
                        <label class="auth-label">Jenis Kantor</label>
                        <div class="relative" @click.stop>
                            <button type="button" @click="kantorDdOpen = kantorDdOpen === 'tipe' ? '' : 'tipe'"
                                :class="tmpKantorTipe ? 'border-blue-400 bg-blue-50 text-slate-700' : 'border-slate-300 bg-white text-slate-500'"
                                class="w-full flex items-center justify-between rounded-lg border px-3.5 py-2.5 text-sm transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent">
                                <span x-text="tmpKantorTipe === 'kanwil' ? 'Kanwil DJPb' : (tmpKantorTipe === 'kppn' ? 'KPPN' : 'Pilih jenis kantor')"></span>
                                <svg :class="{ 'text-blue-400': tmpKantorTipe, 'text-slate-400': !tmpKantorTipe, 'rotate-180': kantorDdOpen === 'tipe' }"
                                    class="w-4 h-4 shrink-0 transition-transform duration-150"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </button>
                            <div x-show="kantorDdOpen === 'tipe'" x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white shadow-lg overflow-hidden divide-y divide-slate-100">
                                <button type="button"
                                    @click="tmpKantorTipe = 'kanwil'; tmpKanwilId = ''; tmpKppnId = ''; kantorDdOpen = ''; kantorModalError = ''"
                                    :class="tmpKantorTipe === 'kanwil' ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600'"
                                    class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-left transition-colors">
                                    <span class="w-4 h-4 shrink-0 flex items-center justify-center">
                                        <svg x-show="tmpKantorTipe === 'kanwil'" class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                    </span>
                                    <span :class="tmpKantorTipe === 'kanwil' ? 'font-medium' : ''">Kanwil DJPb</span>
                                </button>
                                <button type="button"
                                    @click="tmpKantorTipe = 'kppn'; tmpKanwilId = ''; tmpKppnId = ''; kantorDdOpen = ''; kantorModalError = ''"
                                    :class="tmpKantorTipe === 'kppn' ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600'"
                                    class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-left transition-colors">
                                    <span class="w-4 h-4 shrink-0 flex items-center justify-center">
                                        <svg x-show="tmpKantorTipe === 'kppn'" class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                    </span>
                                    <span :class="tmpKantorTipe === 'kppn' ? 'font-medium' : ''">KPPN</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Pilih Kanwil --}}
                    <div>
                        <label class="auth-label">Pilih Kanwil</label>
                        <div class="relative" @click.stop>
                            <button type="button" @click="kantorDdOpen = kantorDdOpen === 'kanwil' ? '' : 'kanwil'"
                                :disabled="!tmpKantorTipe"
                                :class="{
                                    'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed': !tmpKantorTipe,
                                    'border-blue-400 bg-blue-50 text-slate-700 cursor-pointer': tmpKantorTipe && tmpKanwilId,
                                    'border-slate-300 bg-white text-slate-500 cursor-pointer': tmpKantorTipe && !tmpKanwilId
                                }"
                                class="w-full flex items-center justify-between rounded-lg border px-3.5 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent">
                                <span class="truncate" x-text="tmpKanwilNama"></span>
                                <svg :class="{
                                        'text-slate-300': !tmpKantorTipe,
                                        'text-blue-400': tmpKantorTipe && tmpKanwilId,
                                        'text-slate-400': tmpKantorTipe && !tmpKanwilId,
                                        'rotate-180': kantorDdOpen === 'kanwil'
                                    }"
                                    class="w-4 h-4 shrink-0 ml-2 transition-transform duration-150"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </button>
                            <div x-show="kantorDdOpen === 'kanwil'" x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white shadow-lg overflow-hidden">
                                <div class="overflow-y-auto auth-scroll divide-y divide-slate-100" style="max-height: 192px;">
                                    <template x-for="kanwil in allKanwil" :key="kanwil.id">
                                        <button type="button"
                                            @click="tmpKanwilId = kanwil.id; tmpKppnId = ''; kantorDdOpen = ''; kantorModalError = ''"
                                            :class="tmpKanwilId === kanwil.id ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600'"
                                            class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-left transition-colors">
                                            <span class="w-4 h-4 shrink-0 flex items-center justify-center">
                                                <svg x-show="tmpKanwilId === kanwil.id" class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                </svg>
                                            </span>
                                            <span :class="tmpKanwilId === kanwil.id ? 'font-medium' : ''" x-text="kanwil.nama"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pilih KPPN --}}
                    <div>
                        <label class="auth-label">Pilih KPPN</label>
                        <div class="relative" @click.stop>
                            <button type="button" @click="kantorDdOpen = kantorDdOpen === 'kppn' ? '' : 'kppn'"
                                :disabled="tmpKantorTipe !== 'kppn' || !tmpKanwilId"
                                :class="{
                                    'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed': tmpKantorTipe !== 'kppn' || !tmpKanwilId,
                                    'border-blue-400 bg-blue-50 text-slate-700 cursor-pointer': tmpKantorTipe === 'kppn' && tmpKanwilId && tmpKppnId,
                                    'border-slate-300 bg-white text-slate-500 cursor-pointer': tmpKantorTipe === 'kppn' && tmpKanwilId && !tmpKppnId
                                }"
                                class="w-full flex items-center justify-between rounded-lg border px-3.5 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent">
                                <span class="truncate" x-text="tmpKppnNama"></span>
                                <svg :class="{
                                        'text-slate-300': tmpKantorTipe !== 'kppn' || !tmpKanwilId,
                                        'text-blue-400': tmpKantorTipe === 'kppn' && tmpKanwilId && tmpKppnId,
                                        'text-slate-400': tmpKantorTipe === 'kppn' && tmpKanwilId && !tmpKppnId,
                                        'rotate-180': kantorDdOpen === 'kppn'
                                    }"
                                    class="w-4 h-4 shrink-0 ml-2 transition-transform duration-150"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </button>
                            <div x-show="kantorDdOpen === 'kppn'" x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white shadow-lg overflow-hidden">
                                <div class="overflow-y-auto auth-scroll divide-y divide-slate-100" style="max-height: 192px;">
                                    <template x-for="kppn in tmpKppnOptions" :key="kppn.id">
                                        <button type="button"
                                            @click="tmpKppnId = kppn.id; kantorDdOpen = ''; kantorModalError = ''"
                                            :class="tmpKppnId === kppn.id ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600'"
                                            class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-left transition-colors">
                                            <span class="w-4 h-4 shrink-0 flex items-center justify-center">
                                                <svg x-show="tmpKppnId === kppn.id" class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                </svg>
                                            </span>
                                            <span :class="tmpKppnId === kppn.id ? 'font-medium' : ''" x-text="kppn.nama"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center gap-3 px-5 py-4 border-t border-slate-100 bg-slate-50 rounded-b-xl shrink-0">
                <p x-show="kantorModalError" x-text="kantorModalError" x-cloak
                    class="flex-1 text-xs text-red-600"></p>
                <div class="flex gap-3 ml-auto">
                    <button type="button" @click="showKantorModal = false; kantorModalError = ''; kantorDdOpen = ''"
                        class="px-4 py-2 text-sm text-slate-600 border border-slate-300 rounded-lg hover:bg-white transition">
                        Batal
                    </button>
                    <button type="button"
                        @click="
                            if (!tmpKantorTipe) { kantorModalError = 'Pilih jenis kantor terlebih dahulu.'; return; }
                            if (!tmpKanwilId) { kantorModalError = 'Pilih Kanwil terlebih dahulu.'; return; }
                            if (tmpKantorTipe === 'kppn' && !tmpKppnId) { kantorModalError = 'Pilih KPPN terlebih dahulu.'; return; }
                            kantorModalError = '';
                            if (kantorSaved) { jabatanSaved = false; }
                            $wire.simpanKantor(tmpKantorTipe, tmpKanwilId, tmpKantorTipe === 'kppn' ? tmpKppnId : '');
                            kantorSaved = true;
                            kantorDdOpen = '';
                            showKantorModal = false;
                        "
                        class="px-4 py-2 text-sm font-semibold bg-blue-700 hover:bg-blue-800 text-white rounded-lg transition">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: PILIH JABATAN                                        --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-show="showJabatanModal" x-cloak
         class="fixed inset-0 z-[9998] flex items-center justify-center bg-black/40"
         @keydown.escape.window="showJabatanModal = false">
        <div class="bg-white rounded-xl shadow-xl w-[360px] max-h-[90vh] flex flex-col" @click.stop>
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 shrink-0">
                <h3 class="text-base font-semibold text-slate-800">Pilih Jabatan</h3>
                <button type="button" @click="showJabatanModal = false"
                    class="text-slate-400 hover:text-slate-600 transition-colors rounded p-0.5">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4 space-y-3 overflow-y-auto">
                @if ($kantorTipe === 'kanwil')
                    <div>
                        <label class="auth-label">Pilih Bagian / Bidang <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <select wire:model.live="bagianBidangId" class="auth-input">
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
                        <label class="auth-label">Pilih Subbagian / Seksi / Jabatan Fungsional <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <select wire:model.live="subUnitId" class="auth-input">
                            <option value="">-- Tidak dipilih --</option>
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

                @if ($subUnitId && !$this->subUnitIsJafung)
                    <div>
                        <label class="auth-label">Pilih Peran / Jabatan</label>
                        <select wire:model.live="peranId" class="auth-input">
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
                    </div>
                @endif

                @if ($this->infoJabatan)
                    <div class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2.5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-400 mb-1">Jabatan dipilih</p>
                        <p class="text-sm font-medium text-blue-800">{{ $this->infoJabatan }}</p>
                    </div>
                @endif
            </div>

            @php $jabatanReady = (bool) $this->finalJabatanId; @endphp
            <div class="flex gap-3 justify-end px-5 py-4 border-t border-slate-100 bg-slate-50 shrink-0">
                <button type="button" @click="showJabatanModal = false"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-300 rounded-lg hover:bg-white transition">
                    Batal
                </button>
                <button type="button"
                    @click="{{ $jabatanReady ? 'jabatanSaved = true; showJabatanModal = false;' : '' }}"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition
                        {{ $jabatanReady ? 'bg-blue-700 hover:bg-blue-800 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                    Simpan
                </button>
            </div>
        </div>
    </div>

</div>
