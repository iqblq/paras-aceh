<?php

namespace App\Livewire\Auth;

use App\Helpers\Generator;
use App\Livewire\Concerns\HasJabatanSelection;
use App\Models\Kanwil;
use App\Models\Kppn;
use App\Models\Notifikasi;
use App\Models\RegistrationRequest;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Daftar — SI-PANTAS')]
class Register extends Component
{
    use HasJabatanSelection;

    // ── Data personal ─────────────────────────────────────────────
    public string $nama        = '';
    public string $nip         = '';
    public string $emailPrefix = '';
    public string $hp          = '';

    // ── Pemilihan kantor ──────────────────────────────────────────
    public string $kantorTipe = '';   // 'kanwil' | 'kppn'
    public string $kanwilId   = '';
    public string $kppnId     = '';

    // ── Pemilihan jabatan (dari trait) ────────────────────────────
    public string $bagianBidangId = '';
    public string $subUnitId      = '';
    public string $peranId        = '';

    // ── Reset cascades ─────────────────────────────────────────────

    public function updatedKantorTipe(): void
    {
        $this->kanwilId = '';
        $this->kppnId   = '';
        $this->resetJabatan();
    }

    public function updatedKanwilId(): void
    {
        $this->kppnId = '';
        $this->resetJabatan();
    }

    public function updatedKppnId(): void
    {
        $this->resetJabatan();
    }

    // ── Computed: opsi kanwil & kppn ──────────────────────────────

    #[Computed]
    public function kanwilOptions()
    {
        return Kanwil::orderBy('provinsi')->get();
    }

    #[Computed]
    public function kppnOptions()
    {
        if (! $this->kanwilId) return collect();
        return Kppn::where('kanwil_id', $this->kanwilId)->orderBy('nama')->get();
    }

    // ── Submit ────────────────────────────────────────────────────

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
            'emailPrefix' => ['required', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,email_prefix', 'unique:registration_requests,email_prefix'],
            'hp'          => 'required|regex:/^08\d{8,12}$/',
            'kantorTipe'  => 'required|in:kanwil,kppn',
            'kanwilId'    => 'required|exists:kanwils,id',
            'kppnId'      => $this->kantorTipe === 'kppn' ? 'required|exists:kppns,id' : 'nullable',
        ], [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'nip.required'         => 'NIP wajib diisi.',
            'nip.regex'            => 'NIP harus tepat 18 digit angka.',
            'nip.unique'           => 'NIP ini sudah terdaftar.',
            'emailPrefix.required' => 'Email wajib diisi.',
            'emailPrefix.regex'      => 'Email hanya boleh berisi huruf, angka, titik (.), dan strip (-).',
            'emailPrefix.unique'   => 'Email ini sudah terdaftar.',
            'hp.required'          => 'Nomor HP/WA wajib diisi.',
            'hp.regex'             => 'Nomor HP harus diawali 08 dan terdiri dari 10–14 digit.',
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
            'hp'           => $this->hp,
            'jabatan_id'   => $jabatanId,
            'unit_id'      => $unitId,
            'kanwil_id'    => $this->kantorTipe === 'kanwil' ? $this->kanwilId : null,
            'kppn_id'      => $this->kantorTipe === 'kppn'   ? $this->kppnId   : null,
            'token'        => $token,
            'status'       => 'pending',
        ]);

        // Kirim notifikasi ke admin yang berwenang menyetujui
        $this->kirimNotifikasiAdmin();

        session(['register_token' => $token, 'register_nip' => $this->nip]);
        $this->redirect(route('register.token'), navigate: true);
    }

    /** Kirim notifikasi ke admin yang berwenang meninjau pendaftaran ini */
    private function kirimNotifikasiAdmin(): void
    {
        // Cari Superadmin + Admin yang berwenang (Admin Kanwil atau Admin KPPN sesuai kantor pendaftar)
        $adminIds = User::whereHas('adminRole', function ($q) {
            $q->where('role', 'superadmin');
        })->pluck('id')->toArray();

        if ($this->kantorTipe === 'kanwil') {
            $adminKanwilIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kanwil'))
                ->where('kanwil_id', $this->kanwilId)
                ->pluck('id')->toArray();
            $adminIds = array_merge($adminIds, $adminKanwilIds);
        } else {
            $kppn = Kppn::find($this->kppnId);
            if ($kppn) {
                $adminKanwilIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kanwil'))
                    ->where('kanwil_id', $kppn->kanwil_id)
                    ->pluck('id')->toArray();
                $adminKppnIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kppn'))
                    ->where('kppn_id', $this->kppnId)
                    ->pluck('id')->toArray();
                $adminIds = array_merge($adminIds, $adminKanwilIds, $adminKppnIds);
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

    public function render()
    {
        return view('livewire.auth.register');
    }
}
