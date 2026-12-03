<div
    x-data="{
        /* ── Password ─────────────────────────────── */
        showPass: false,
        realPw: '',
        peekActive: false,
        peekTimer: null,

        get dispPw() {
            if (this.showPass) return this.realPw;
            const n = this.realPw.length;
            if (n === 0) return '';
            if (this.peekActive) return '•'.repeat(n - 1) + this.realPw[n - 1];
            return '•'.repeat(n);
        },

        pwKeydown(e) {
            const el = this.$refs.pwDisplay;
            const s  = el.selectionStart;
            const en = el.selectionEnd;

            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) {
                    this.realPw = this.realPw.slice(0, s) + this.realPw.slice(en);
                    this.peekActive = false; clearTimeout(this.peekTimer);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                } else if (s > 0) {
                    this.realPw = this.realPw.slice(0, s - 1) + this.realPw.slice(s);
                    this.peekActive = false; clearTimeout(this.peekTimer);
                    this.$nextTick(() => el.setSelectionRange(s - 1, s - 1));
                }
            } else if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) {
                    this.realPw = this.realPw.slice(0, s) + this.realPw.slice(en);
                    this.peekActive = false; clearTimeout(this.peekTimer);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                } else if (s < this.realPw.length) {
                    this.realPw = this.realPw.slice(0, s) + this.realPw.slice(s + 1);
                    this.peekActive = false; clearTimeout(this.peekTimer);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                }
            } else if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                e.preventDefault();
                this.realPw = this.realPw.slice(0, s) + e.key + this.realPw.slice(en);
                this.peekActive = true;
                clearTimeout(this.peekTimer);
                this.peekTimer = setTimeout(() => { this.peekActive = false; }, 750);
                this.$nextTick(() => el.setSelectionRange(s + 1, s + 1));
            }
        },

        pwPaste(e) {
            e.preventDefault();
            const el  = this.$refs.pwDisplay;
            const s   = el.selectionStart;
            const en  = el.selectionEnd;
            const txt = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!txt) return;
            this.realPw = this.realPw.slice(0, s) + txt + this.realPw.slice(en);
            this.peekActive = false; clearTimeout(this.peekTimer);
            this.$nextTick(() => el.setSelectionRange(s + txt.length, s + txt.length));
        },

        /* ── Identifier (NIP / Username) ──────────── */
        realId: {{ json_encode($identifier) }},

        get idLabel() {
            if (!this.realId) return 'NIP / Username';
            return /^\d/.test(this.realId) ? 'NIP' : 'Username';
        },

        idKeydown(e) {
            const el = this.$refs.idDisplay;
            const s  = el.selectionStart;
            const en = el.selectionEnd;

            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (['Tab','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown',
                 'Home','End','Escape'].includes(e.key)) return;

            if (e.key === 'Backspace') {
                e.preventDefault();
                if (s !== en) {
                    this.realId = this.realId.slice(0, s) + this.realId.slice(en);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                } else if (s > 0) {
                    this.realId = this.realId.slice(0, s - 1) + this.realId.slice(s);
                    this.$nextTick(() => el.setSelectionRange(s - 1, s - 1));
                }
                return;
            }

            if (e.key === 'Delete') {
                e.preventDefault();
                if (s !== en) {
                    this.realId = this.realId.slice(0, s) + this.realId.slice(en);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                } else if (s < this.realId.length) {
                    this.realId = this.realId.slice(0, s) + this.realId.slice(s + 1);
                    this.$nextTick(() => el.setSelectionRange(s, s));
                }
                return;
            }

            if (e.key.length !== 1) return;
            e.preventDefault();

            const ch        = e.key;
            const result    = this.realId.slice(0, s) + ch + this.realId.slice(en);
            const firstChar = result[0] || ch;
            const isNip     = /^\d$/.test(firstChar);
            const newLen    = this.realId.length - (en - s) + 1;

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
            const el  = this.$refs.idDisplay;
            const s   = el.selectionStart;
            const en  = el.selectionEnd;
            const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (!raw) return;

            const result    = this.realId.slice(0, s) + raw + this.realId.slice(en);
            const firstChar = result[0] || raw[0];
            const isNip     = firstChar && /^\d$/.test(firstChar);
            const baseLen   = this.realId.length - (en - s);
            const maxLen    = isNip ? 18 : 20;

            let filtered = isNip
                ? raw.replace(/\D/g, '')
                : raw.replace(/[^a-zA-Z0-9_\-]/g, '').toUpperCase();
            filtered = filtered.slice(0, maxLen - baseLen);

            if (!filtered) return;
            this.realId = this.realId.slice(0, s) + filtered + this.realId.slice(en);
            this.$nextTick(() => el.setSelectionRange(s + filtered.length, s + filtered.length));
        },

        /* ── Ingat Username ───────────────────────── */
        rememberMe: {{ $rememberUsername ? 'true' : 'false' }},
    }"
    @password-cleared.window="realPw = ''; peekActive = false; clearTimeout(peekTimer);"
>
    <h2 class="text-lg font-semibold text-slate-800 mb-3"
        style="animation: field-enter 0.4s ease-out both;">
        Masuk ke Akun Anda
    </h2>

    <form @submit.prevent="
            $wire.identifier      = realId;
            $wire.password        = realPw;
            $wire.rememberUsername = rememberMe;
            $wire.login()
          " novalidate>

        {{-- Field NIP / Username --}}
        <div class="mb-4" style="animation: field-enter 0.4s 0.06s ease-out both;">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                <span x-text="idLabel">{{ $this->labelIdentifier }}</span>
            </label>
            <input
                type="text"
                x-ref="idDisplay"
                x-effect="$el.value = realId"
                @keydown="idKeydown($event)"
                @paste="idPaste($event)"
                :inputmode="realId.length === 0 || /^\d/.test(realId) ? 'numeric' : 'text'"
                autocomplete="username"
                placeholder="Ketik NIP atau username"
                class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition
                    {{ $errors->has('identifier') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                    focus:outline-none focus:ring-2 focus:border-transparent"
            >
            @error('identifier')
                <p class="mt-1.5 text-xs text-red-600 flex items-start gap-1.5">
                    <svg class="w-3.5 h-3.5 mt-px shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Field Password --}}
        <div class="mb-4" style="animation: field-enter 0.4s 0.12s ease-out both;">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
            <div class="relative">

                <input
                    type="text"
                    x-ref="pwDisplay"
                    x-effect="$el.value = dispPw"
                    @keydown="pwKeydown($event)"
                    @paste="pwPaste($event)"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="Masukkan password"
                    class="w-full pl-3.5 pr-10 py-2.5 rounded-lg border text-sm transition
                        {{ $errors->has('password') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-slate-300 focus:ring-blue-300' }}
                        focus:outline-none focus:ring-2 focus:border-transparent"
                >

                <button
                    type="button"
                    @click="showPass = !showPass; peekActive = false; clearTimeout(peekTimer);"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600
                           transition-colors focus:outline-none rounded p-1"
                    :title="showPass ? 'Sembunyikan password' : 'Tampilkan password'"
                    tabindex="-1"
                >
                    <svg x-show="!showPass" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                    <svg x-show="showPass" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"
                         style="display:none;">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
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
        <div class="flex justify-center mb-3" style="animation: field-enter 0.4s 0.18s ease-out both;">
            <button type="button"
                    @click="rememberMe = !rememberMe"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-sm
                           border transition-all duration-200 select-none"
                    :class="rememberMe
                              ? 'text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100'
                              : 'text-slate-400 bg-slate-50 border-slate-200 hover:bg-slate-100 hover:text-slate-500'">
                <span class="transition-colors duration-200">Ingat Username</span>
                <svg x-show="!rememberMe" x-cloak
                     class="w-3.5 h-3.5 text-slate-400 shrink-0"
                     fill="none" viewBox="0 0 14 14" stroke="currentColor"
                     stroke-width="2.5" stroke-linecap="round">
                    <path d="M2.5 2.5l9 9M11.5 2.5l-9 9"/>
                </svg>
                <svg x-show="rememberMe" x-cloak
                     class="w-3.5 h-3.5 text-blue-500 shrink-0"
                     fill="none" viewBox="0 0 14 14" stroke="currentColor"
                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 7.5l3.5 3.5 6.5-6.5"/>
                </svg>
            </button>
        </div>

        {{-- Tombol Masuk --}}
        <div style="animation: field-enter 0.4s 0.24s ease-out both;">
            <button type="submit"
                class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold
                    rounded-lg transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                    disabled:opacity-60 flex items-center justify-center gap-2"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="login"
                     class="animate-spin w-4 h-4 shrink-0"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login">Memproses...</span>
            </button>
        </div>

    </form>

    <div class="mt-5 space-y-2" style="animation: field-enter 0.4s 0.30s ease-out both;">

        <a href="{{ route('register') }}" wire:navigate
           class="flex items-center gap-3 w-full px-4 py-2.5 rounded-lg border border-slate-200
                  bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition-all duration-150 group">
            <span class="flex items-center justify-center w-8 h-8 rounded-md bg-white border border-slate-200
                         text-blue-600 shrink-0 transition-all duration-150
                         group-hover:border-blue-200 group-hover:bg-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                </svg>
            </span>
            <div class="flex-1 text-left">
                <p class="text-xs text-slate-400 leading-none mb-0.5">Belum punya akun?</p>
                <p class="text-sm font-medium text-slate-700 group-hover:text-blue-700 transition-colors duration-150">
                    Daftar di sini
                </p>
            </div>
            <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-400 group-hover:translate-x-0.5
                        transition-all duration-150 shrink-0"
                 fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </a>

        <a href="{{ route('cek-pendaftaran') }}" wire:navigate
           class="flex items-center gap-3 w-full px-4 py-2.5 rounded-lg border border-slate-200
                  bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition-all duration-150 group">
            <span class="flex items-center justify-center w-8 h-8 rounded-md bg-white border border-slate-200
                         text-blue-600 shrink-0 transition-all duration-150
                         group-hover:border-blue-200 group-hover:bg-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                </svg>
            </span>
            <div class="flex-1 text-left">
                <p class="text-xs text-slate-400 leading-none mb-0.5">Sudah daftar?</p>
                <p class="text-sm font-medium text-slate-700 group-hover:text-blue-700 transition-colors duration-150">
                    Cek status pendaftaran
                </p>
            </div>
            <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-400 group-hover:translate-x-0.5
                        transition-all duration-150 shrink-0"
                 fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </a>

    </div>

</div>
