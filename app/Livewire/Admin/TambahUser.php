<?php

namespace App\Livewire\Admin;

use App\Helpers\Generator;
use App\Models\Notifikasi;
use App\Livewire\Concerns\HasJabatanSelection;
use App\Models\Kanwil;
use App\Models\Kppn;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Tambah User')]
class TambahUser extends Component
{
    use HasJabatanSelection;

    public string $tipe        = 'asn';
    public string $nama        = '';
    public string $nip         = '';
    public string $emailPrefix = '';
    public string $nik         = '';
    public string $username    = '';
    public string $hp          = '';

    // Kantor
    public string $kantorTipe = '';
    public string $kanwilId   = '';
    public string $kppnId     = '';

    // Jabatan (dari trait)
    public string $bagianBidangId = '';
    public string $subUnitId      = '';
    public string $peranId        = '';

    // Hasil
    public ?string $generatedPassword = null;
    public bool    $berhasil          = false;

    public function mount(): void
    {
        $this->authorize('create', User::class);
        $this->prefillKantor();
    }

    private function prefillKantor(): void
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if ($admin->isAdminKanwil()) {
            $this->kantorTipe = 'kanwil';
            $this->kanwilId   = (string) $admin->kanwil_id;
        } elseif ($admin->isAdminKppn()) {
            $this->kantorTipe = 'kppn';
            $kppn = Kppn::find($admin->kppn_id);
            if ($kppn) {
                $this->kanwilId = (string) $kppn->kanwil_id;
                $this->kppnId   = (string) $admin->kppn_id;
            }
        }
    }

    public function updatedTipe(): void
    {
        $this->reset(['nama', 'nip', 'emailPrefix', 'nik', 'username', 'hp']);
        $this->resetJabatan();
    }

    public function updatedKantorTipe(): void
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if ($admin->isSuperadmin()) {
            $this->kanwilId = '';
            $this->kppnId   = '';
        }
        $this->resetJabatan();
    }

    public function updatedKanwilId(): void
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if ($admin->isSuperadmin()) {
            $this->kppnId = '';
        }
        $this->resetJabatan();
    }

    public function updatedKppnId(): void
    {
        $this->resetJabatan();
    }

    // ── Computed: opsi kantor ──────────────────────────────────────

    #[Computed]
    public function kanwilOptions()
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if ($admin->isSuperadmin()) return Kanwil::orderBy('provinsi')->get();
        if ($admin->isAdminKanwil()) return Kanwil::where('id', $admin->kanwil_id)->get();
        return collect();
    }

    #[Computed]
    public function kppnOptions()
    {
        if (! $this->kanwilId) return collect();
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if ($admin->isAdminKppn()) return Kppn::where('id', $admin->kppn_id)->get();
        return Kppn::where('kanwil_id', $this->kanwilId)->orderBy('nama')->get();
    }

    // ── Submit ────────────────────────────────────────────────────

    public function simpan(): void
    {
        $this->authorize('create', User::class);

        $jabatanId = $this->finalJabatanId;
        $unitId    = $this->finalUnitId;

        $rules = [
            'nama'      => 'required|string|max:100',
            'hp'        => 'required|regex:/^08\d{8,12}$/',
            'kantorTipe' => 'required|in:kanwil,kppn',
            'kanwilId'  => 'required|exists:kanwils,id',
        ];

        if ($this->kantorTipe === 'kppn') {
            $rules['kppnId'] = 'required|exists:kppns,id';
        }

        if ($this->tipe === 'asn') {
            $rules['nip']         = ['required', 'regex:/^\d{18}$/', 'unique:users,nip'];
            $rules['emailPrefix'] = ['required', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,email_prefix'];
        } else {
            $rules['nik']      = ['required', 'regex:/^\d{16}$/', 'unique:users,nik'];
            $rules['username'] = ['required', 'alpha_dash', 'min:4', 'max:30', 'unique:users,username'];
        }

        $this->validate($rules, [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'nip.required'         => 'NIP wajib diisi.',
            'nip.regex'            => 'NIP harus tepat 18 digit angka.',
            'nip.unique'           => 'NIP ini sudah terdaftar.',
            'emailPrefix.required' => 'Email wajib diisi.',
            'emailPrefix.unique'   => 'Email ini sudah terdaftar.',
            'nik.required'         => 'NIK wajib diisi.',
            'nik.regex'            => 'NIK harus tepat 16 digit angka.',
            'nik.unique'           => 'NIK ini sudah terdaftar.',
            'username.required'    => 'Username wajib diisi.',
            'username.unique'      => 'Username ini sudah dipakai.',
            'hp.regex'             => 'Nomor HP harus diawali 08 dan 10–14 digit.',
            'kanwilId.required'    => 'Pilih Kanwil.',
            'kppnId.required'      => 'Pilih KPPN.',
        ]);

        if ($this->tipe === 'asn' && ! $jabatanId) {
            $this->addError('peranId', 'Pilihan jabatan belum lengkap.');
            return;
        }

        $plainPassword = Generator::password();

        $newUser = User::create([
            'tipe'          => $this->tipe,
            'nip'           => $this->tipe === 'asn' ? $this->nip : null,
            'email_prefix'  => $this->tipe === 'asn' ? $this->emailPrefix : null,
            'nik'           => $this->tipe === 'sekretaris' ? $this->nik : null,
            'username'      => $this->tipe === 'sekretaris' ? $this->username : null,
            'nama'          => $this->nama,
            'hp'            => $this->hp,
            'kanwil_id'     => $this->kantorTipe === 'kanwil' ? $this->kanwilId : null,
            'kppn_id'       => $this->kantorTipe === 'kppn'   ? $this->kppnId   : null,
            'jabatan_id'    => $this->tipe === 'asn' ? $jabatanId : null,
            'unit_id'       => $this->tipe === 'asn' ? $unitId    : null,
            'password'      => Hash::make($plainPassword),
            'is_first_login' => true,
            'status'        => 'active',
            'created_by'    => Auth::id(),
        ]);

        // Tambahkan ke grup chat sesuai hierarki jabatan
        app(ChatService::class)->setupGroupsForUser($newUser);

        // Notifikasi ke user yang baru didaftarkan (agar tahu akun mereka sudah dibuat)
        Notifikasi::kirim(
            $newUser->id,
            'Akun Berhasil Dibuat',
            'Admin telah mendaftarkan akun Anda. Silakan login menggunakan kredensial yang diberikan.',
            'sukses',
            route('login')
        );

        $this->generatedPassword = $plainPassword;
        $this->berhasil = true;
    }

    public function tambahLagi(): void
    {
        $this->reset(['nama', 'nip', 'emailPrefix', 'nik', 'username', 'hp',
                      'bagianBidangId', 'subUnitId', 'peranId',
                      'generatedPassword', 'berhasil']);
        $this->tipe = 'asn';
        $this->prefillKantor();
    }

    public function render()
    {
        return view('livewire.admin.tambah-user');
    }
}
