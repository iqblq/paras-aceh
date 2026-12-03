<?php

namespace App\Livewire\Auth;

use App\Helpers\Generator;
use App\Livewire\Concerns\HasJabatanSelection;
use App\Models\Kanwil;
use App\Models\Kppn;
use App\Models\Notifikasi;
use App\Models\RegistrationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.auth')]
class AuthPage extends Component
{
    use HasJabatanSelection;

    // ── Panel awal (untuk Alpine init) ────────────────────────────
    public string $initialPanel = 'login';

    // ── Login ─────────────────────────────────────────────────────
    public string $identifier       = '';
    public string $password         = '';
    public bool   $rememberUsername = false;

    // ── Register ──────────────────────────────────────────────────
    public string $nama        = '';
    public string $nip         = '';
    public string $emailPrefix = '';
    public string $emailDomain = '@kemenkeu.go.id';
    public string $hp          = '';
    public string $kantorTipe  = '';
    public string $kanwilId    = '';
    public string $kppnId      = '';
    public string $bagianBidangId = '';
    public string $subUnitId      = '';
    public string $peranId        = '';

    // ── Cek Pendaftaran ───────────────────────────────────────────
    public string  $cekNip   = '';
    public string  $cekToken = '';
    public bool    $checked  = false;
    public ?RegistrationRequest $result = null;

    // ─────────────────────────────────────────────────────────────
    // Mount
    // ─────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->initialPanel = match (Route::currentRouteName()) {
            'register'        => 'register',
            'cek-pendaftaran' => 'cek',
            default           => 'login',
        };

        $saved = request()->cookie('si_pantas_identifier', '');
        if ($saved) {
            $this->identifier       = $saved;
            $this->rememberUsername = true;
        }
    }

    // ─────────────────────────────────────────────────────────────
    // Login
    // ─────────────────────────────────────────────────────────────

    public function login(): void
    {
        $this->validate([
            'identifier' => 'required',
            'password'   => 'required',
        ], [
            'identifier.required' => 'NIP atau username wajib diisi.',
            'password.required'   => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::lower($this->identifier) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('identifier', "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.");
            return;
        }

        if (! Auth::attempt(['identifier' => $this->identifier, 'password' => $this->password])) {
            RateLimiter::hit($throttleKey, 300);
            $label = preg_match('/^\d{1,18}$/', $this->identifier) ? 'NIP' : 'Username';
            $this->addError('identifier', "{$label} atau password salah.");
            $this->password = '';
            $this->dispatch('password-cleared');
            return;
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        if ($this->rememberUsername) {
            Cookie::queue('si_pantas_identifier', $this->identifier, 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('si_pantas_identifier'));
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        activity('auth')->causedBy($user)->performedOn($user)
            ->withProperties(['ip' => request()->ip()])->event('login')->log('Login');

        if ($user->is_first_login) {
            $this->redirect(
                $user->avatar_id ? route('first-login.password') : route('first-login.avatar'),
                navigate: true
            );
            return;
        }

        $this->redirect(route('dashboard'), navigate: true);
    }

    // ─────────────────────────────────────────────────────────────
    // Register
    // ─────────────────────────────────────────────────────────────

    public function simpanKantor(string $tipe, string $kanwil, string $kppn): void
    {
        $this->kantorTipe = $tipe;
        $this->kanwilId   = $kanwil;
        $this->kppnId     = $kppn;
        $this->resetJabatan();
    }

    public function updatedKantorTipe(): void { $this->kanwilId = ''; $this->kppnId = ''; $this->resetJabatan(); }
    public function updatedKanwilId(): void   { $this->kppnId = ''; $this->resetJabatan(); }
    public function updatedKppnId(): void     { $this->resetJabatan(); }

    #[Computed]
    public function kanwilOptions() { return Kanwil::orderBy('provinsi')->get(); }

    #[Computed]
    public function selectedKantorNama(): ?string
    {
        if ($this->kantorTipe === 'kanwil' && $this->kanwilId) {
            return $this->kanwilOptions->firstWhere('id', $this->kanwilId)?->nama;
        }
        if ($this->kantorTipe === 'kppn' && $this->kppnId) {
            return $this->kppnOptions->firstWhere('id', $this->kppnId)?->nama;
        }
        return null;
    }

    #[Computed]
    public function kppnOptions()
    {
        if (! $this->kanwilId) return collect();
        return Kppn::where('kanwil_id', $this->kanwilId)->orderBy('nama')->get();
    }

    public function daftar(): void
    {
        $jabatanId = $this->finalJabatanId;
        $unitId    = $this->finalUnitId;

        $this->validate([
            'nama'        => 'required|string|max:100',
            'nip'         => [
                'required', 'regex:/^\d{18}$/', 'unique:users,nip',
                function ($_attr, $val, $fail) {
                    if (RegistrationRequest::where('nip', $val)->where('status', 'pending')->exists()) {
                        $fail('NIP ini sudah memiliki permohonan pendaftaran yang sedang menunggu persetujuan.');
                    }
                },
            ],
            'emailPrefix' => ['required', 'max:60', 'regex:/^[a-zA-Z0-9._+\-]+$/', 'unique:users,email_prefix', 'unique:registration_requests,email_prefix'],
            'emailDomain' => ['required', 'regex:/^@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'hp'          => 'required|regex:/^08\d{8,14}$/',
            'kantorTipe'  => 'required|in:kanwil,kppn',
            'kanwilId'    => 'required|exists:kanwils,id',
            'kppnId'      => $this->kantorTipe === 'kppn' ? 'required|exists:kppns,id' : 'nullable',
        ], [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'nip.required'         => 'NIP wajib diisi.',
            'nip.regex'            => 'NIP harus tepat 18 digit angka.',
            'nip.unique'           => 'NIP ini sudah terdaftar.',
            'emailPrefix.required' => 'Email wajib diisi.',
            'emailPrefix.regex'    => 'Email hanya boleh berisi huruf, angka, titik (.), underscore (_), plus (+), dan strip (-).',
            'emailPrefix.unique'   => 'Email ini sudah terdaftar.',
            'emailDomain.required' => 'Domain email wajib dipilih.',
            'emailDomain.regex'    => 'Format domain email tidak valid.',
            'hp.required'          => 'Nomor HP/WA wajib diisi.',
            'hp.regex'             => 'Nomor HP harus diawali 08 dan terdiri dari 10–16 digit.',
            'kantorTipe.required'  => 'Pilih jenis kantor terlebih dahulu.',
            'kanwilId.required'    => 'Pilih Kanwil.',
            'kppnId.required'      => 'Pilih KPPN.',
        ]);

        if (! $jabatanId) {
            $this->addError('peranId', 'Pilihan jabatan belum lengkap.');
            return;
        }

        $token = Generator::token();

        RegistrationRequest::create([
            'nama'         => $this->nama,
            'nip'          => $this->nip,
            'email_prefix' => $this->emailPrefix,
            'email_domain' => $this->emailDomain,
            'hp'           => $this->hp,
            'jabatan_id'   => $jabatanId,
            'unit_id'      => $unitId,
            'kanwil_id'    => $this->kantorTipe === 'kanwil' ? $this->kanwilId : null,
            'kppn_id'      => $this->kantorTipe === 'kppn'   ? $this->kppnId   : null,
            'token'        => $token,
            'status'       => 'pending',
        ]);

        $this->kirimNotifikasiAdmin();

        session(['register_token' => $token, 'register_nip' => $this->nip]);
        $this->redirect(route('register.token'), navigate: true);
    }

    private function kirimNotifikasiAdmin(): void
    {
        $adminIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'superadmin'))
            ->pluck('id')->toArray();

        if ($this->kantorTipe === 'kanwil') {
            $adminIds = array_merge($adminIds,
                User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kanwil'))
                    ->where('kanwil_id', $this->kanwilId)->pluck('id')->toArray()
            );
        } else {
            $kppn = Kppn::find($this->kppnId);
            if ($kppn) {
                $adminIds = array_merge($adminIds,
                    User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kanwil'))
                        ->where('kanwil_id', $kppn->kanwil_id)->pluck('id')->toArray(),
                    User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kppn'))
                        ->where('kppn_id', $this->kppnId)->pluck('id')->toArray()
                );
            }
        }

        if (empty($adminIds)) return;

        Notifikasi::kirimKeBanyak(
            array_unique($adminIds),
            'Pendaftaran Baru Masuk',
            "{$this->nama} mengajukan pendaftaran dan menunggu persetujuan.",
            'peringatan',
            route('admin.users.pending')
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Cek Pendaftaran
    // ─────────────────────────────────────────────────────────────

    public function cek(): void
    {
        $this->validate([
            'cekNip'   => 'required|regex:/^\d{18}$/',
            'cekToken' => 'required|size:4',
        ], [
            'cekNip.required'   => 'NIP wajib diisi.',
            'cekNip.regex'      => 'NIP harus 18 digit angka.',
            'cekToken.required' => 'Token wajib diisi.',
            'cekToken.size'     => 'Token harus tepat 4 karakter.',
        ]);

        $this->result = RegistrationRequest::where('nip', $this->cekNip)
            ->where('token', strtoupper(trim($this->cekToken)))
            ->with(['jabatan', 'kanwil', 'kppn', 'reviewedBy'])
            ->latest()
            ->first();

        $this->checked = true;
    }

    public function resetCek(): void
    {
        $this->checked = false;
        $this->result  = null;
    }

    // ─────────────────────────────────────────────────────────────

    public function render()
    {
        return view('livewire.auth.auth-page')
            ->title(match ($this->initialPanel) {
                'register' => 'Daftar — SI-PANTAS',
                'cek'      => 'Cek Status — SI-PANTAS',
                default    => 'Masuk — SI-PANTAS',
            });
    }
}
