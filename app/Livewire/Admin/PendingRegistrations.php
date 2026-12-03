<?php

namespace App\Livewire\Admin;

use App\Helpers\Generator;
use App\Models\Notifikasi;
use App\Models\RegistrationRequest;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Pendaftaran Menunggu')]
class PendingRegistrations extends Component
{
    use WithPagination;

    public ?int    $reviewingId       = null;
    public string  $rejectionReason   = '';
    public bool    $showRejectModal   = false;

    // Password yang baru di-generate setelah approve
    public ?string $approvedPassword  = null;
    public ?int    $approvedUserId    = null;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function setuje(int $id): void
    {
        $this->authorize('viewAny', User::class);

        $req = RegistrationRequest::where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        // Validasi scope: admin hanya bisa setujui request di lingkupnya
        $admin = Auth::user();
        if (! $this->requestInScope($admin, $req)) {
            abort(403);
        }

        $plainPassword = Generator::password();

        $user = User::create([
            'tipe'           => 'asn',
            'nip'            => $req->nip,
            'email_prefix'   => $req->email_prefix,
            'email_domain'   => $req->email_domain,
            'nama'           => $req->nama,
            'hp'             => $req->hp,
            'jabatan_id'     => $req->jabatan_id,
            'unit_id'        => $req->unit_id,   // Pelaksana: unit Subbag/Seksi
            'kanwil_id'      => $req->kanwil_id,
            'kppn_id'        => $req->kppn_id,
            'password'       => Hash::make($plainPassword),
            'is_first_login' => true,
            'status'         => 'active',
        ]);

        $req->update([
            'status'             => 'approved',
            'reviewed_by'        => Auth::id(),
            'reviewed_at'        => now(),
            'generated_password' => $plainPassword,
            'user_id'            => $user->id,
        ]);

        activity('registrasi')
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['nama' => $user->nama, 'nip' => $user->nip])
            ->event('registration_approved')
            ->log('Pendaftaran disetujui');

        // Tambahkan ke grup chat sesuai hierarki jabatan
        app(ChatService::class)->setupGroupsForUser($user);

        // Notifikasi ke user yang baru disetujui
        Notifikasi::kirim(
            $user->id,
            'Pendaftaran Disetujui',
            'Akun kamu sudah aktif. Gunakan NIP dan token untuk mengambil password awal.',
            'sukses',
            route('cek-pendaftaran')
        );

        $this->approvedPassword = $plainPassword;
        $this->approvedUserId   = $user->id;
    }

    public function bukaReject(int $id): void
    {
        $this->reviewingId     = $id;
        $this->rejectionReason = '';
        $this->showRejectModal = true;
    }

    public function tolak(): void
    {
        $this->authorize('viewAny', User::class);

        $this->validate([
            'rejectionReason' => 'required|string|max:255',
        ], [
            'rejectionReason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $req = RegistrationRequest::where('id', $this->reviewingId)
            ->where('status', 'pending')
            ->firstOrFail();

        $admin = Auth::user();
        if (! $this->requestInScope($admin, $req)) {
            abort(403);
        }

        $req->update([
            'status'           => 'rejected',
            'reviewed_by'      => Auth::id(),
            'reviewed_at'      => now(),
            'rejection_reason' => $this->rejectionReason,
        ]);

        activity('registrasi')
            ->causedBy(Auth::user())
            ->withProperties(['nama' => $req->nama, 'nip' => $req->nip, 'alasan' => $this->rejectionReason])
            ->event('registration_rejected')
            ->log('Pendaftaran ditolak');

        $this->showRejectModal = false;
        $this->dispatch('notify', type: 'success', message: 'Permohonan ditolak.');
    }

    private function requestInScope(User $admin, RegistrationRequest $req): bool
    {
        if ($admin->isSuperadmin()) return true;
        if ($admin->isAdminKanwil()) {
            if ($req->kanwil_id === $admin->kanwil_id) return true;
            if ($req->kppn_id && $req->kppn?->kanwil_id === $admin->kanwil_id) return true;
            return false;
        }
        if ($admin->isAdminKppn()) {
            return $req->kppn_id === $admin->kppn_id;
        }
        return false;
    }

    public function render()
    {
        $admin = Auth::user();

        $query = RegistrationRequest::with(['jabatan', 'kanwil', 'kppn'])
            ->where('status', 'pending')
            ->orderBy('created_at');

        if ($admin->isAdminKanwil()) {
            $kppnIds = \App\Models\Kppn::where('kanwil_id', $admin->kanwil_id)->pluck('id');
            $query->where(fn ($q) => $q->where('kanwil_id', $admin->kanwil_id)->orWhereIn('kppn_id', $kppnIds));
        } elseif ($admin->isAdminKppn()) {
            $query->where('kppn_id', $admin->kppn_id);
        }

        return view('livewire.admin.pending-registrations', [
            'requests' => $query->paginate(20),
        ]);
    }
}
