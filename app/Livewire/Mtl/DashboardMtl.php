<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

use App\Models\TlMatrix;
use App\Models\Unit;
use App\Models\SkloJabatan;
use App\Services\MtlDashboardService;

#[Layout('components.layouts.app')]
#[Title('Dashboard MTL')]
class DashboardMtl extends Component
{
    /*
    |--------------------------------------------------------------------------
    | PROPERTIES INPUT FORM FILTER
    |--------------------------------------------------------------------------
    */
    public $bidang_id = '';
    public $selected_jabatan_id = '';
    public $status_kepatuhan = 'all';
    public $start_date = '';
    public $end_date = '';

    /*
    |--------------------------------------------------------------------------
    | PROPERTIES YANG BENAR-BENAR DITERAPKAN PADA QUERY
    |--------------------------------------------------------------------------
    */
    public $applied_bidang_id = '';
    public $applied_selected_jabatan_id = '';
    public $applied_status_kepatuhan = 'all';
    public $applied_start_date = '';
    public $applied_end_date = '';

    protected MtlDashboardService $dashboardService;

    public function boot(MtlDashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Eksekusi penerapan filter saat tombol 'Terapkan Filter' diklik
     */
    public function applyFilter()
    {
        $this->applied_bidang_id           = $this->bidang_id;
        $this->applied_selected_jabatan_id = $this->selected_jabatan_id;
        $this->applied_status_kepatuhan   = $this->status_kepatuhan;
        $this->applied_start_date          = $this->start_date;
        $this->applied_end_date            = $this->end_date;
    }

    /**
     * Reset seluruh filter ke kondisi semula
     */
    public function resetFilter()
    {
        $this->reset([
            'bidang_id',
            'selected_jabatan_id',
            'status_kepatuhan',
            'start_date',
            'end_date',
            'applied_bidang_id',
            'applied_selected_jabatan_id',
            'applied_status_kepatuhan',
            'applied_start_date',
            'applied_end_date',
        ]);
    }

    public function render()
    {
        $bidangs = Unit::orderBy('nama_unit')->get();

        $skloJabatans = SkloJabatan::with('jabatan')
            ->where('aktif', true)
            ->get()
            ->pluck('jabatan')
            ->filter();

        $user = auth()->user();
        $query = TlMatrix::with([
            'units',
            'assignments.jabatan.unit',
            'documents'
        ]);

        // Scope Hak Akses
        if (!$user->canViewAllMtl()) {
            $jabatanIds = $user->semuaJabatanIds();
            $query->whereHas('assignments', function ($q) use ($jabatanIds) {
                $q->whereIn('jabatan_id', $jabatanIds);
            });
        }

        // A. FILTER RENTANG PERIODE DEADLINE PENYELESAIAN
        if (!empty($this->applied_start_date) && !empty($this->applied_end_date)) {
            $query->whereBetween('deadline_penyelesaian', [$this->applied_start_date, $this->applied_end_date]);
        } elseif (!empty($this->applied_start_date)) {
            $query->where('deadline_penyelesaian', '>=', $this->applied_start_date);
        } elseif (!empty($this->applied_end_date)) {
            $query->where('deadline_penyelesaian', '<=', $this->applied_end_date);
        }

        // B. FILTER PENANGGUNG JAWAB SKLO
        if (!empty($this->applied_selected_jabatan_id)) {
            $selectedJabatan = $this->applied_selected_jabatan_id;
            $query->whereHas('assignments', function ($q) use ($selectedJabatan) {
                $q->where('jabatan_id', $selectedJabatan);
            });
        }

        // C. FILTER SEKTOR / BIDANG (PRIORITAS PRESISI BERDASARKAN SKLO)
        if (!empty($this->applied_bidang_id)) {
            $selectedUnitId = (int) $this->applied_bidang_id;
            $query->where(function ($q) use ($selectedUnitId) {
                // Utamakan unit dari Penanggung Jawab SKLO
                $q->whereHas('assignments.jabatan', function ($j) use ($selectedUnitId) {
                    $j->where('unit_id', $selectedUnitId);
                })
                // Jika belum ada penugasan SKLO, baru fallback ke unit pivot import
                ->orWhere(function ($subQ) use ($selectedUnitId) {
                    $subQ->doesntHave('assignments')
                         ->whereHas('units', fn($u) => $u->where('units.id', $selectedUnitId));
                });
            });
        }

        $allMtls = $query->get();
        $filteredMtls = $allMtls;

        // Evaluasi Kepatuhan & Status Dinamis untuk setiap Matriks
        $filteredMtls->transform(function ($mtl) {
            $realProgress = $mtl->calculated_progress;
            $isClosed = $mtl->status === 'closed' || $realProgress >= 100;

            $deadline = $mtl->deadline_penyelesaian ? \Carbon\Carbon::parse($mtl->deadline_penyelesaian)->startOfDay() : null;
            $today = \Carbon\Carbon::today();

            if ($isClosed) {
                // Gunakan tanggal penyelesaian fisik aktual (bukan updated_at)
                $completionDate = $mtl->actual_completion_date ? $mtl->actual_completion_date->startOfDay() : $today;
                
                if ($deadline && $completionDate->gt($deadline)) {
                    $mtl->computed_compliance_status = 'late';
                } else {
                    $mtl->computed_compliance_status = 'on_time';
                }
            } else {
                if ($deadline && $today->gt($deadline)) {
                    $mtl->computed_compliance_status = 'overdue';
                } else {
                    $mtl->computed_compliance_status = 'on_track';
                }
            }

            return $mtl;
        });

        // D. FILTER KEPATUHAN (JIKA DIPILIH)
        if ($this->applied_status_kepatuhan !== 'all') {
            $filteredMtls = $filteredMtls->filter(function ($mtl) {
                return ($mtl->computed_compliance_status ?? $mtl->compliance_status) === $this->applied_status_kepatuhan;
            });
        }

        // Sorting Prioritas
        $priority = [
            'overdue'  => 1,
            'late'     => 2,
            'on_track' => 3,
            'on_time'  => 4,
        ];

        $filteredMtls = $filteredMtls->sortBy(function ($mtl) use ($priority) {
            $status = $mtl->computed_compliance_status ?? $mtl->compliance_status;
            return $priority[$status] ?? 99;
        })->values();

        // Rekapitulasi Statistik KPI
        $totalCount   = $filteredMtls->count();
        $onTrackCount = $filteredMtls->where('computed_compliance_status', 'on_track')->count();
        $onTimeCount  = $filteredMtls->where('computed_compliance_status', 'on_time')->count();
        $lateCount    = $filteredMtls->where('computed_compliance_status', 'late')->count();
        $overdueCount = $filteredMtls->where('computed_compliance_status', 'overdue')->count();

        // Rekapitulasi Workflow Status (Output-Oriented)
        $openedCount  = $filteredMtls->filter(fn($m) => $m->calculated_progress == 0 && $m->status !== 'closed')->count();
        $workingCount = $filteredMtls->filter(fn($m) => $m->calculated_progress > 0 && $m->calculated_progress < 100 && $m->status !== 'closed')->count();
        $closedCount  = $filteredMtls->filter(fn($m) => $m->calculated_progress >= 100 || $m->status === 'closed')->count();

        return view('components.mtl.dashboard-mtl', [
            'totalMtl' => $totalCount,
            'onTrack'  => $onTrackCount,
            'onTime'   => $onTimeCount,
            'late'     => $lateCount,
            'overdue'  => $overdueCount,

            'complianceChart' => [
                'on_track' => $onTrackCount,
                'on_time'  => $onTimeCount,
                'late'     => $lateCount,
                'overdue'  => $overdueCount,
            ],

            'opened'    => $openedCount,
            'working'   => $workingCount,
            'closed'    => $closedCount,
            'submitted' => 0,
            'approved'  => $closedCount,

            'mtls'         => $filteredMtls,
            'bidangs'      => $bidangs,
            'skloJabatans' => $skloJabatans,
        ]);
    }
}