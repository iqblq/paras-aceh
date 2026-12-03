<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use App\Models\TlMatrix;
use App\Models\TlAssignment;
use App\Models\SkloJabatan;
use App\Models\Jabatan;

class AddAssignment extends Component
{
    public $matrixId;
    public $jabatan_id;

    public function mount($matrixId)
    {
        $this->matrixId = $matrixId;
    }

    public function save()
    {
        abort_unless(auth()->user()->canAssignMtl(), 403);

        $this->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
        ], [
            'jabatan_id.required' => 'Pilih jabatan penanggung jawab.',
        ]);

        $matrix = TlMatrix::findOrFail($this->matrixId);

        // 1. Buat Assignment Baru
        TlAssignment::create([
            'tl_matrix_id' => $matrix->id,
            'jabatan_id'   => $this->jabatan_id,
            'role'         => 'penanggung_jawab',
        ]);

        // 2. Ambil SELURUH unit_id dari SEMUA penanggung jawab SKLO yang ditugaskan pada matriks ini
        $allAssignedJabatanIds = TlAssignment::where('tl_matrix_id', $matrix->id)
            ->pluck('jabatan_id')
            ->toArray();

        $activeUnitIds = Jabatan::whereIn('id', $allAssignedJabatanIds)
            ->whereNotNull('unit_id')
            ->pluck('unit_id')
            ->unique()
            ->toArray();

        // 3. Sync TOTAL unit pivot (Menimpa & membuang unit lama seperti PAPK yang tidak punya penugasan)
        if (!empty($activeUnitIds)) {
            $matrix->units()->sync($activeUnitIds);
        }

        $this->reset(['jabatan_id']);
        $this->dispatch('close-modal');
        $this->dispatch('show-alert', message: 'Penugasan berhasil ditambahkan.');
        
        return redirect()->route('mtl.detail', $matrix->id);
    }

    public function render()
    {
        // Filter jabatan yang belum ditugaskan pada matriks ini
        $assignedJabatanIds = TlAssignment::where('tl_matrix_id', $this->matrixId)
            ->pluck('jabatan_id')
            ->toArray();

        $availableJabatans = SkloJabatan::with('jabatan')
            ->where('aktif', true)
            ->get()
            ->pluck('jabatan')
            ->filter(fn($j) => !in_array($j->id, $assignedJabatanIds));

        return view('components.mtl.add-assignment', [
            'availableJabatans' => $availableJabatans
        ]);
    }
}