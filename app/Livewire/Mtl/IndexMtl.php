<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Models\TlMatrix;
use App\Models\Unit;
use App\Models\SkloJabatan;
use Illuminate\Support\Str;
use Carbon\Carbon;

class IndexMtl extends Component
{
    use WithPagination;

    // Filter Inputs tersimpan di URL agar tidak hilang saat tombol Back diklik
    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public $selected_unit_id = '';

    #[Url(history: true)]
    public $selected_jabatan_id = '';

    #[Url(history: true)]
    public $start_date = '';

    #[Url(history: true)]
    public $end_date = '';

    // Applied Filters
    public $applied_search = '';
    public $applied_unit_id = '';
    public $applied_jabatan_id = '';
    public $applied_start_date = '';
    public $applied_end_date = '';

    public function mount()
    {
        // Otomatis terapkan filter dari URL saat halaman pertama dibuka atau setelah Back
        $this->applyFilter();
    }

    public function applyFilter()
    {
        $this->applied_search     = $this->search;
        $this->applied_unit_id    = $this->selected_unit_id;
        $this->applied_jabatan_id = $this->selected_jabatan_id;
        $this->applied_start_date = $this->start_date;
        $this->applied_end_date   = $this->end_date;
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset([
            'search', 'selected_unit_id', 'selected_jabatan_id', 'start_date', 'end_date',
            'applied_search', 'applied_unit_id', 'applied_jabatan_id', 'applied_start_date', 'applied_end_date'
        ]);
        $this->resetPage();
    }

    public function deleteMtl($id)
{
    // Cari data MTL termasuk yang terhapus sementara
    $matrix = \App\Models\TlMatrix::withTrashed()->findOrFail($id);
    
    // HAPUS SEMUA RELASI TERLEBIH DAHULU (Bila Ada)
    $matrix->assignments()->delete();
    $matrix->documents()->delete();
    $matrix->units()->detach();

    // PAKSA HAPUS PERMANEN DARI DATABASE (bukan soft delete)
    $matrix->forceDelete();

    session()->flash('success', 'Matriks Tindak Lanjut berhasil dihapus permanen dan nomor dapat digunakan kembali.');
}

    /**
     * EKSPOR DATA MATRIKS TINDAK LANJUT (.XLS NATIVE)
     */
    public function exportData()
    {
        $query = $this->getFilteredQuery();
        $matrices = $query->orderByRaw("CASE WHEN status = 'closed' THEN 1 ELSE 0 END ASC")
                          ->orderBy('deadline_penyelesaian', 'asc')
                          ->get();

        $filenameParts = ['Data_Matriks_Tindak_Lanjut'];

        if (!empty($this->applied_unit_id)) {
            $unit = Unit::find($this->applied_unit_id);
            if ($unit) {
                $filenameParts[] = Str::slug($unit->nama_unit, '_');
            }
        }

        if (!empty($this->applied_start_date) && !empty($this->applied_end_date)) {
            $filenameParts[] = 'Periode_' . $this->applied_start_date . '_sdt_' . $this->applied_end_date;
        } elseif (!empty($this->applied_start_date)) {
            $filenameParts[] = 'Mulai_' . $this->applied_start_date;
        } elseif (!empty($this->applied_end_date)) {
            $filenameParts[] = 'Sampai_' . $this->applied_end_date;
        } else {
            $filenameParts[] = 'Semua_Periode';
        }

        $filenameParts[] = date('Ymd_His');
        $fileName = implode('_', $filenameParts) . '.xls';

        return response()->streamDownload(function () use ($matrices) {
            echo '<html>';
            echo '<head>';
            echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
            echo '<style>
                    table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; }
                    th { background-color: #0f172a; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #334155; padding: 8px; }
                    td { border: 1px solid #cbd5e1; padding: 6px; vertical-align: top; }
                    .text-center { text-align: center; }
                    .text-mono { font-family: monospace; }
                  </style>';
            echo '</head>';
            echo '<body>';
            echo '<table>';
            echo '<thead>';
            echo '<tr>';
            echo '<th>No</th>';
            echo '<th>Nomor MTL / ND</th>';
            echo '<th>Perihal</th>';
            echo '<th>Sektor / Bidang</th>';
            echo '<th>Penanggung Jawab SKLO</th>';
            echo '<th>Tanggal ND</th>';
            echo '<th>Deadline Penyelesaian</th>';
            echo '<th>Progress Overall</th>';
            echo '<th>Status Workflow</th>';
            echo '<th>Status Kepatuhan Waktu</th>';
            echo '<th>Jumlah Hari Terlambat</th>';
            echo '<th>Terakhir Diupdate</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ($matrices as $index => $mtl) {
                $statusKepatuhan = $mtl->computed_compliance_status ?? $mtl->compliance_status;
                
                $kepatuhanText = match($statusKepatuhan) {
                    'on_time'  => 'Selesai Tepat Waktu',
                    'late'     => 'Selesai Terlambat',
                    'overdue'  => 'Overdue',
                    default    => 'On Track'
                };

                $units = $mtl->units->pluck('nama_unit')->join(', ') ?: '-';
                
                $assigns = $mtl->assignments->isNotEmpty()
                    ? $mtl->assignments->map(fn($a) => $a->jabatan?->singkatan ?? $a->jabatan?->nama)->filter()->join(', ')
                    : '-';

                $lastUpdate = $mtl->updated_at ? Carbon::parse($mtl->updated_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';

                echo '<tr>';
                echo '<td class="text-center">' . ($index + 1) . '</td>';
                echo '<td class="text-mono">' . htmlspecialchars($mtl->nomor_mtl) . '</td>';
                echo '<td>' . htmlspecialchars($mtl->perihal) . '</td>';
                echo '<td>' . htmlspecialchars($units) . '</td>';
                echo '<td>' . htmlspecialchars($assigns) . '</td>';
                echo '<td class="text-center">' . ($mtl->tanggal_nd ? Carbon::parse($mtl->tanggal_nd)->format('d/m/Y') : '-') . '</td>';
                echo '<td class="text-center">' . ($mtl->deadline_penyelesaian ? Carbon::parse($mtl->deadline_penyelesaian)->format('d/m/Y') : '-') . '</td>';
                echo '<td class="text-center">' . $mtl->calculated_progress . '%</td>';
                echo '<td class="text-center">' . strtoupper($mtl->status) . '</td>';
                echo '<td class="text-center">' . $kepatuhanText . '</td>';
                echo '<td class="text-center">' . ($mtl->days_late > 0 ? $mtl->days_late . ' Hari' : '0 Hari') . '</td>';
                echo '<td class="text-center">' . $lastUpdate . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</body>';
            echo '</html>';
        }, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    /**
     * Builder Query Filter Data
     */
    protected function getFilteredQuery()
    {
        $query = TlMatrix::with(['assignments.jabatan', 'documents', 'units']);

        // Search
        if (!empty($this->applied_search)) {
            $s = '%' . $this->applied_search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('nomor_mtl', 'like', $s)
                  ->orWhere('perihal', 'like', $s);
            });
        }

        // Unit
        if (!empty($this->applied_unit_id)) {
            $unitId = (int) $this->applied_unit_id;
            $query->where(function ($q) use ($unitId) {
                $q->whereHas('assignments.jabatan', fn($j) => $j->where('unit_id', $unitId))
                  ->orWhereHas('units', fn($u) => $u->where('units.id', $unitId));
            });
        }

        // Jabatan
        if (!empty($this->applied_jabatan_id)) {
            $jabatanId = $this->applied_jabatan_id;
            $query->whereHas('assignments', fn($q) => $q->where('jabatan_id', $jabatanId));
        }

        // FILTER PERIODE DEADLINE PENYELESAIAN
        if (!empty($this->applied_start_date) && !empty($this->applied_end_date)) {
            $query->whereBetween('deadline_penyelesaian', [$this->applied_start_date, $this->applied_end_date]);
        } elseif (!empty($this->applied_start_date)) {
            $query->where('deadline_penyelesaian', '>=', $this->applied_start_date);
        } elseif (!empty($this->applied_end_date)) {
            $query->where('deadline_penyelesaian', '<=', $this->applied_end_date);
        }

        return $query;
    }

    public function render()
    {
        $units = Unit::orderBy('nama_unit')->get();
        $skloJabatans = SkloJabatan::with('jabatan')->where('aktif', true)->get()->pluck('jabatan')->filter();

        // MENGURUTKAN: OPENED di atas (berdasarkan deadline terdekat), CLOSED dipindah ke paling bawah
        $matrices = $this->getFilteredQuery()
            ->orderByRaw("CASE WHEN status = 'closed' THEN 1 ELSE 0 END ASC")
            ->orderBy('deadline_penyelesaian', 'asc')
            ->get();

        return view('components.mtl.index-mtl', [
            'matrices'     => $matrices,
            'units'        => $units,
            'skloJabatans' => $skloJabatans,
        ])->layout('components.layouts.app');
    }
}