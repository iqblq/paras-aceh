<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TlMatrix;
use App\Models\TlDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditMtl extends Component
{
    use WithFileUploads;

    public $matrix;

    public $nomor_mtl;
    public $perihal;
    public $uraian;
    public $sumber_nd;
    public $tanggal_nd;
    public $deadline_penyelesaian;
    public $tindak_lanjut;
    public $output_target;

    // Array penampung target output dinamis
    public array $target_outputs = [''];

    // Array penampung berkas baru yang diunggah saat edit
    public array $new_attachments = [];

    public function mount($id)
    {
        abort_unless(auth()->user()->canManageMtl(), 403);

        $this->matrix = TlMatrix::with('documents')->findOrFail($id);

        $this->nomor_mtl             = $this->matrix->nomor_mtl;
        $this->perihal               = $this->matrix->perihal;
        $this->uraian                = $this->matrix->uraian;
        $this->sumber_nd             = $this->matrix->sumber_nd;
        $this->tindak_lanjut         = $this->matrix->tindak_lanjut;
        $this->output_target         = $this->matrix->output_target;
        $this->tanggal_nd            = $this->matrix->tanggal_nd?->format('Y-m-d');
        $this->deadline_penyelesaian = $this->matrix->deadline_penyelesaian?->format('Y-m-d');

        // Isikan array $target_outputs dari database
        if (is_array($this->matrix->target_outputs) && !empty($this->matrix->target_outputs)) {
            $this->target_outputs = array_values($this->matrix->target_outputs);
        } elseif (!empty($this->matrix->output_target)) {
            $this->target_outputs = array_map('trim', explode(',', $this->matrix->output_target));
        } else {
            $this->target_outputs = [''];
        }
    }

    // Method untuk menambah baris input target output baru
    public function addOutputField()
    {
        $this->target_outputs[] = '';
    }

    // Method untuk menghapus baris input target output pilihan
    public function removeOutputField($index)
    {
        if (count($this->target_outputs) > 1) {
            unset($this->target_outputs[$index]);
            $this->target_outputs = array_values($this->target_outputs);
        }
    }

    public function removeNewAttachment($index)
    {
        unset($this->new_attachments[$index]);
        $this->new_attachments = array_values($this->new_attachments);
    }

    public function deleteExistingDocument($documentId)
    {
        abort_unless(auth()->user()->canManageMtl(), 403);

        $doc = TlDocument::where('tl_matrix_id', $this->matrix->id)->find($documentId);

        if ($doc) {
            // Hapus file fisik jika ada di storage
            if (Storage::disk('public')->exists($doc->storage_path)) {
                Storage::disk('public')->delete($doc->storage_path);
            }

            $doc->delete();
            $this->matrix->load('documents'); // Refresh relasi dokumen
            session()->flash('success', 'Dokumen Nota Dinas berhasil dihapus.');
        }
    }

    public function update()
    {
        abort_unless(auth()->user()->canManageMtl(), 403);

        $this->validate([
            'nomor_mtl'             => 'required|string|max:255|unique:tl_matrices,nomor_mtl,' . $this->matrix->id,
            'perihal'               => 'required|string',
            'deadline_penyelesaian' => 'required|date',
            'target_outputs'        => 'nullable|array',
            'target_outputs.*'      => 'nullable|string',
            'new_attachments.*'     => 'nullable|file|max:10240',
        ]);

        // Filter array target outputs agar tidak menyimpan string kosong
        $filteredOutputs = array_values(array_filter($this->target_outputs, fn($val) => !empty(trim($val))));
        $combinedOutputText = !empty($filteredOutputs) ? implode(', ', $filteredOutputs) : $this->output_target;

        // 1. UPDATE DATA MASTER MTL
        $this->matrix->update([
            'nomor_mtl'             => $this->nomor_mtl,
            'perihal'               => $this->perihal,
            'uraian'                => $this->uraian,
            'sumber_nd'             => $this->sumber_nd,
            'tindak_lanjut'         => $this->tindak_lanjut,
            'output_target'         => $combinedOutputText,
            'target_outputs'        => $filteredOutputs,
            'tanggal_nd'            => $this->tanggal_nd,
            'deadline_penyelesaian' => $this->deadline_penyelesaian,
            'updated_by'            => Auth::id(),
        ]);

        // 2. SIMPAN DOKUMEN NOTA DINAS BARU (JIKA ADA)
        if (!empty($this->new_attachments)) {
            foreach ($this->new_attachments as $file) {
                $path = $file->store('mtl_documents', 'public');

                TlDocument::create([
                    'tl_matrix_id'   => $this->matrix->id,
                    'jenis'          => 'nota_dinas',
                    'nama_file'      => $file->getClientOriginalName(),
                    'storage_path'   => $path,
                    'file_extension' => $file->getClientOriginalExtension(),
                    'file_size'      => $file->getSize(),
                    'uploaded_by'    => Auth::id(),
                    'keterangan'     => 'Dokumen Nota Dinas Utama / Susulan',
                ]);
            }
        }

        session()->flash('success', 'Matriks Tindak Lanjut berhasil diperbarui.');

        return redirect()->route('mtl.detail', $this->matrix->id);
    }

    public function render()
    {
        return view('components.mtl.edit-mtl')
            ->layout('components.layouts.app');
    }
}