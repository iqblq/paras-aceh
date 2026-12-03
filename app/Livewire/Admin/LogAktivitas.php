<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Kppn;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('components.layouts.app')]
#[Title('Log Aktivitas')]
class LogAktivitas extends Component
{
    use WithPagination;

    #[Url] public string $search    = '';
    #[Url] public string $event     = '';
    #[Url] public string $dateFrom  = '';
    #[Url] public string $dateTo    = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updatingSearch():   void { $this->resetPage(); }
    public function updatingEvent():    void { $this->resetPage(); }
    public function updatingDateFrom(): void { $this->resetPage(); }
    public function updatingDateTo():   void { $this->resetPage(); }

    public function render()
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        // Batasi causer_id berdasarkan scope admin
        $scopedUserIds = null;
        if (! $admin->isSuperadmin()) {
            $scopedUserIds = User::manageableBy($admin)->pluck('id')->push($admin->id)->unique()->all();
        }

        $query = Activity::with('causer')
            ->latest()
            ->when($scopedUserIds !== null, fn ($q) =>
                $q->where(function ($q) use ($scopedUserIds) {
                    $q->whereIn('causer_id', $scopedUserIds)
                      ->where('causer_type', User::class);
                })
            )
            ->when($this->event, fn ($q) => $q->where('event', $this->event))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo,   fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->search, fn ($q) =>
                $q->where(function ($q) {
                    $q->whereHasMorph('causer', User::class, fn ($q) =>
                        $q->where('nama', 'like', '%' . $this->search . '%')
                          ->orWhere('nip', 'like', '%' . $this->search . '%')
                    )->orWhere('description', 'like', '%' . $this->search . '%');
                })
            );

        return view('livewire.admin.log-aktivitas', [
            'logs' => $query->paginate(25),
        ]);
    }
}
