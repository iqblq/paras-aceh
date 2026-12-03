<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TlMatrix;
use App\Models\TlDocument;
use App\Models\TlAssignment;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DetailMtl extends Component
{
    use WithFileUploads;

    public $matrixId;
    public $bukti_files = [];
    public $tanggal_penyelesaian_input = [];

    public function mount($id)
    {
        $this->matrixId = $id;
    }

    public function uploadOutputProof($outputName)
    {
        abort_unless(auth()->user()->canManageMtl(), 403);

        $fileKey = md5($outputName);

        $this->validate([
            'bukti_files.' . $fileKey => 'required|file|mimes:pdf,xls,xlsx,doc,docx,jpg,jpeg,png|max:10240',
            'tanggal_penyelesaian_input.' . $fileKey => 'nullable|date',
        ], [
            'bukti_files.*.required' => 'Pilih berkas bukti terlebih dahulu.',
            'bukti_files.*.mimes'    => 'Format berkas harus berupa PDF, Excel (XLS/XLSX), Word (DOC/DOCX), atau Gambar (JPG/PNG).',
            'bukti_files.*.max'      => 'Ukuran file maksimal 10 MB.',
            'tanggal_penyelesaian_input.*.date' => 'Format tanggal penyelesaian tidak valid.',
        ]);

        $matrix = TlMatrix::findOrFail($this->matrixId);

        if (isset($this->bukti_files[$fileKey])) {
            $file = $this->bukti_files[$fileKey];
            $path = $file->store('mtl_documents', 'public');

            // Ambil tanggal realisasi inputan user (jika dikosongkan, default ke hari ini)
            $realisasiDate = !empty($this->tanggal_penyelesaian_input[$fileKey])
                ? Carbon::parse($this->tanggal_penyelesaian_input[$fileKey])
                : Carbon::now();

            // Hapus file bukti lama jika ada
            $oldDoc = TlDocument::where('tl_matrix_id', $matrix->id)
                ->where('jenis', 'bukti_output')
                ->where('keterangan', 'like', '%' . $outputName . '%')
                ->first();

            if ($oldDoc) {
                if (Storage::disk('public')->exists($oldDoc->storage_path)) {
                    Storage::disk('public')->delete($oldDoc->storage_path);
                }
                $oldDoc->delete();
            }

            // Simpan dokumen bukti fisik baru
            TlDocument::create([
                'tl_matrix_id'         => $matrix->id,
                'jenis'                => 'bukti_output',
                'nama_file'            => $file->getClientOriginalName(),
                'storage_path'         => $path,
                'file_extension'       => $file->getClientOriginalExtension(),
                'file_size'            => $file->getSize(),
                'uploaded_by'          => Auth::id(),
                'keterangan'           => 'Bukti Penyelesaian: ' . $outputName,
                'tanggal_penyelesaian' => $realisasiDate->format('Y-m-d'),
            ]);

            // Sync status, progres, dan set tanggal_selesai matriks
            $this->recalculateProgress($matrix, $realisasiDate);

            unset($this->bukti_files[$fileKey]);
            unset($this->tanggal_penyelesaian_input[$fileKey]);

            session()->flash('success', "Bukti penyelesaian untuk '{$outputName}' berhasil diunggah.");
        }
    }

    /**
     * HAPUS BUKTI PENYELESAIAN (PUBLIC METHOD UNTUK LIVEWIRE)
     */
    public function deleteOutputProof($documentId)
    {
        abort_unless(auth()->user()->canManageMtl(), 403);

        $doc = TlDocument::where('tl_matrix_id', $this->matrixId)->find($documentId);

        if ($doc) {
            if (Storage::disk('public')->exists($doc->storage_path)) {
                Storage::disk('public')->delete($doc->storage_path);
            }

            $doc->delete();

            $matrix = TlMatrix::findOrFail($this->matrixId);
            $this->recalculateProgress($matrix);

            session()->flash('success', 'File penyelesaian berhasil dihapus.');
        }
    }

    private function recalculateProgress($matrix, Carbon $realisasiDate = null)
    {
        $targetOutputsList = is_array($matrix->target_outputs) && !empty($matrix->target_outputs)
            ? $matrix->target_outputs
            : array_filter(array_map('trim', explode(',', $matrix->output_target ?? '')));

        $totalTarget = count($targetOutputsList);

        if ($totalTarget > 0) {
            $proofDocs = TlDocument::where('tl_matrix_id', $matrix->id)
                ->where('jenis', 'bukti_output')
                ->get();

            $uploadedProofsCount = 0;
            foreach ($targetOutputsList as $outText) {
                $trimmed = trim($outText);
                if ($proofDocs->contains(fn($doc) => str_contains($doc->keterangan ?? '', $trimmed))) {
                    $uploadedProofsCount++;
                }
            }

            $autoProgress = min(100, (int) round(($uploadedProofsCount / $totalTarget) * 100));

            $updateData = [
                'progress' => $autoProgress,
                'status'   => $autoProgress >= 100 ? 'closed' : 'opened'
            ];

            // Jika ada tanggal realisasi, simpan ke kolom tanggal_selesai pada matriks
            if ($realisasiDate !== null) {
                $updateData['tanggal_selesai'] = $realisasiDate->format('Y-m-d');
            } elseif ($autoProgress < 100) {
                // Jika berkas dihapus dan belum selesai 100%, kosongkan tanggal selesai
                $updateData['tanggal_selesai'] = null;
            }

            $matrix->update($updateData);
        }
    }

    /**
     * HAPUS PENUGASAN DAN RE-SYNC PIVOT UNIT TERKAIT
     */
    public function deleteAssignment($assignmentId)
    {
        abort_unless(auth()->user()->canAssignMtl(), 403);

        // 1. Hapus penugasan terkait
        TlAssignment::where('tl_matrix_id', $this->matrixId)->where('id', $assignmentId)->delete();

        // 2. Re-sync pivot unit agar unit penugasan yang dihapus tidak tersangkut di Dashboard
        $matrix = TlMatrix::findOrFail($this->matrixId);
        
        $remainingJabatanIds = TlAssignment::where('tl_matrix_id', $matrix->id)
            ->pluck('jabatan_id')
            ->toArray();

        $remainingUnitIds = Jabatan::whereIn('id', $remainingJabatanIds)
            ->whereNotNull('unit_id')
            ->pluck('unit_id')
            ->unique()
            ->toArray();

        // Sync total (jika penugasan habis, buang unit pivot)
        $matrix->units()->sync($remainingUnitIds);

        session()->flash('success', 'Penugasan berhasil dihapus.');
    }

    public function render()
    {
        $matrix = TlMatrix::with(['assignments.jabatan.unit', 'documents', 'units'])->findOrFail($this->matrixId);

        return view('components.mtl.detail-mtl', [
            'matrix' => $matrix
        ])->layout('components.layouts.app');
    }
}