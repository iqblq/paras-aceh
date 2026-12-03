<?php

namespace App\Livewire\Admin;

use App\Models\Kanwil;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Daftar User')]
class DaftarUser extends Component
{
    use WithPagination;

    #[Url]
    public string $search  = '';
    #[Url]
    public string $status  = '';
    #[Url]
    public string $tipe    = '';
    #[Url]
    public string $role    = '';
    #[Url]
    public string $kanwilFilter = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updatedSearch(): void  { $this->resetPage(); }
    public function updatedStatus(): void  { $this->resetPage(); }
    public function updatedTipe(): void    { $this->resetPage(); }
    public function updatedRole(): void    { $this->resetPage(); }
    public function updatedKanwilFilter(): void { $this->resetPage(); }

    #[Computed]
    public function kanwilOptions()
    {
        return Kanwil::orderBy('provinsi')->get();
    }

    public function toggleStatus(int $userId): void
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        $target = User::findOrFail($userId);

        $this->authorize('update', $target);

        $target->update(['status' => $target->status === 'active' ? 'inactive' : 'active']);

        $this->dispatch('notify', type: 'success',
            message: 'Status user ' . $target->nama . ' diubah ke ' . $target->fresh()->status . '.');
    }

    public function render()
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        $query = User::with(['jabatan', 'unit', 'kanwil', 'kppn', 'adminRole'])
            ->manageableBy($admin)
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('nip', 'like', '%' . $this->search . '%')
                    ->orWhere('username', 'like', '%' . $this->search . '%');
            }))
            ->when($this->status,        fn ($q) => $q->where('status', $this->status))
            ->when($this->tipe,          fn ($q) => $q->where('tipe', $this->tipe))
            ->when($this->kanwilFilter && $admin->isSuperadmin(),
                fn ($q) => $q->where(function ($q) {
                    $q->where('kanwil_id', $this->kanwilFilter)
                        ->orWhereHas('kppn', fn ($q) => $q->where('kanwil_id', $this->kanwilFilter));
                }))
            ->when($this->role === 'admin', fn ($q) => $q->whereHas('adminRole'))
            ->when($this->role === 'superadmin',  fn ($q) => $q->whereHas('adminRole', fn ($q) => $q->where('role', 'superadmin')))
            ->when($this->role === 'admin_kanwil', fn ($q) => $q->whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kanwil')))
            ->when($this->role === 'admin_kppn',   fn ($q) => $q->whereHas('adminRole', fn ($q) => $q->where('role', 'admin_kppn')))
            ->when($this->role === 'regular',      fn ($q) => $q->whereDoesntHave('adminRole'))
            ->orderBy('nama');

        return view('livewire.admin.daftar-user', [
            'users'       => $query->paginate(20),
            'totalAll'    => User::manageableBy($admin)->count(),
            'totalActive' => User::manageableBy($admin)->where('status', 'active')->count(),
        ]);
    }
}
