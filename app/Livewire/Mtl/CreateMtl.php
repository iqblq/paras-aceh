<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TlMatrix;
use App\Models\SkloJabatan;
use App\Models\TlAssignment;
use App\Models\TlDocument;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Imports\MtlImport;

class CreateMtl extends Component
{
    use WithFileUploads;

    // Properti khusus penampung file Excel / CSV Import
    public $file_excel;

    // Properti input manual MTL
    public $nomor_mtl;
    public $perihal;
    public $tindak_lanjut;
    public $output_target;
    
    // Dynamic Target Outputs Array
    public array $target_outputs = ['']; 

    public $sumber_nd;
    public $tanggal_nd;
    public $deadline_penyelesaian;
    public array $target_jabatan_ids = [];

    // Properti Upload Multi-File (PDF, XLSX, DOCX, JPG, PNG)
    public array $attachments = [];

    // Properti khusus Modal Preview & Validasi
    public bool $showPreviewModal = false;
    public array $previewSummary = [];
    public array $previewRows = [];
    public string $duplicateOption = 'skip';

    protected function rules()
    {
        return [
            'nomor_mtl' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tl_matrices', 'nomor_mtl')->whereNull('deleted_at'),
            ],
            'perihal'               => 'required|string',
            'deadline_penyelesaian' => 'required|date',
            'target_jabatan_ids'    => 'required|array|min:1',
            'target_jabatan_ids.*'  => 'exists:jabatans,id',
            'target_outputs'        => 'nullable|array',
            'target_outputs.*'      => 'nullable|string',
            'attachments.*'        => 'nullable|file|max:10240', // Maksimal 10MB per file
        ];
    }

    protected array $messages = [
        'nomor_mtl.required'             => 'Nomor MTL wajib diisi.',
        'nomor_mtl.unique'               => 'Nomor MTL / Nota Dinas ini sudah terdaftar di sistem. Silakan gunakan nomor lain.',
        'perihal.required'               => 'Perihal wajib diisi.',
        'deadline_penyelesaian.required' => 'Deadline penyelesaian wajib ditentukan.',
        'target_jabatan_ids.required'    => 'Pilih minimal satu Penanggung Jawab SKLO.',
        'attachments.*.max'              => 'Ukuran masing-masing file maksimal 10 MB.',
    ];

    public function mount()
    {
        abort_unless(auth()->user()->canCreateMtl(), 403);
    }

    // Metode Tambah & Hapus Field Target Output Dinamis
    public function addOutputField()
    {
        $this->target_outputs[] = '';
    }

    public function removeOutputField($index)
    {
        if (count($this->target_outputs) > 1) {
            unset($this->target_outputs[$index]);
            $this->target_outputs = array_values($this->target_outputs);
        }
    }

    public function downloadTemplate()
    {
        $csvContent = "nomor_nd;perihal;sumber_nd;tanggal_nd;deadline;nama_jabatan;tindak_lanjut;output_target\n";
        $csvContent .= "ND-101/PB.1/2026;Penyusunan Laporan Kinerja Triwulan III;Sekretariat DJPb;2026-10-01;2026-10-25;Kepala Subbagian Penilaian Kinerja;Melakukan koordinasi data;Dokumen Laporan\n";

        return response()->streamDownload(function () use ($csvContent) {
            echo "\xEF\xBB\xBF"; // UTF-8 BOM
            echo $csvContent;
        }, 'template_import_dams.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importExcel()
    {
        abort_unless(auth()->user()->canCreateMtl(), 403);

        $this->validate([
            'file_excel' => 'required|file|max:10240',
        ]);

        try {
            $importer = new MtlImport();
            $result = $importer->parseAndValidate($this->file_excel->getRealPath());

            if (!$result['status']) {
                session()->flash('error', $result['message']);
                return;
            }

            $this->previewSummary = [
                'total'          => $result['total_rows'],
                'duplicate_db'   => $result['duplicate_db_count'],
                'duplicate_file' => $result['duplicate_file_count'],
            ];

            $this->previewRows = $result['rows'];
            $this->showPreviewModal = true;

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    /**
     * FITUR BARU: Hapus Seluruh Baris Duplikat dari Pratinjau
     */
    public function removeAllDuplicates()
    {
        if (empty($this->previewRows)) {
            return;
        }

        // Filter hanya mengambil baris data yang TIDAK duplikat
        $filteredRows = array_filter($this->previewRows, function ($row) {
            $isDupDb = $row['is_duplicate_db'] ?? false;
            $isDupFile = $row['is_duplicate_file'] ?? false;
            $status = $row['status_validasi'] ?? $row['status'] ?? '';

            return !$isDupDb && !$isDupFile && !in_array($status, ['Duplikat di Database', 'Duplikat di File', 'Duplikat File']);
        });

        // Susun ulang penomoran baris (#)
        $reindexedRows = [];
        $counter = 1;
        foreach ($filteredRows as $row) {
            $row['row_num'] = $counter++;
            $reindexedRows[] = $row;
        }

        $this->previewRows = $reindexedRows;

        // Reset summary counter duplikat menjadi 0
        $this->previewSummary = [
            'total'          => count($reindexedRows),
            'duplicate_db'   => 0,
            'duplicate_file' => 0,
        ];

        session()->flash('info_modal', 'Seluruh baris duplikat telah dibuang dari pratinjau.');
    }

    public function confirmImport()
    {
        try {
            $importer = new MtlImport();
            $res = $importer->executeImport($this->previewRows, $this->duplicateOption);

            $this->showPreviewModal = false;
            $this->reset(['file_excel', 'previewRows', 'previewSummary']);

            session()->flash('success', "Import Selesai! Berhasil disimpan: {$res['saved']}, Diperbarui: {$res['updated']}, Dilewati: {$res['skipped']}.");
            return redirect()->route('mtl.index');

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan data import: ' . $e->getMessage());
        }
    }

    public function closePreview()
    {
        $this->showPreviewModal = false;
    }

    public function removeAttachment($index)
    {
        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }

    public function save()
    {
        abort_unless(auth()->user()->canCreateMtl(), 403);

        $this->validate();

        try {
            // Olah array target outputs
            $filteredOutputs = array_values(array_filter($this->target_outputs, fn($val) => !empty(trim($val))));
            $combinedOutputText = !empty($filteredOutputs) ? implode(', ', $filteredOutputs) : $this->output_target;

            // 1. SIMPAN MASTER MTL
            $matrix = TlMatrix::create([
                'nomor_mtl'             => trim($this->nomor_mtl),
                'perihal'               => $this->perihal,
                'tindak_lanjut'         => $this->tindak_lanjut,
                'output_target'         => $combinedOutputText,
                'target_outputs'        => $filteredOutputs, // Disimpan sebagai JSON/Array
                'sumber_nd'             => $this->sumber_nd,
                'tanggal_nd'            => $this->tanggal_nd,
                'deadline_penyelesaian' => $this->deadline_penyelesaian,
                'progress'              => 0,
                'status'                => 'opened',
                'source_input'          => 'manual',
                'created_by'            => Auth::id(),
            ]);

            // 2. SIMPAN PENANGGUNG JAWAB SKLO & ATTACH KE PIVOT UNITS AUTOMATIS
            $unitIdsToAttach = [];

            foreach ($this->target_jabatan_ids as $jabatanId) {
                TlAssignment::create([
                    'tl_matrix_id' => $matrix->id,
                    'jabatan_id'   => $jabatanId,
                    'role'         => 'penanggung_jawab',
                ]);

                // Ambil unit_id dari jabatan untuk disinkronkan ke pivot tl_matrix_units
                $jabatanObj = Jabatan::find($jabatanId);
                if ($jabatanObj && $jabatanObj->unit_id) {
                    $unitIdsToAttach[] = $jabatanObj->unit_id;
                }
            }

            // Sync ke pivot units agar langsung bisa difilter di Index & Dashboard
            if (!empty($unitIdsToAttach)) {
                $matrix->units()->sync(array_unique($unitIdsToAttach));
            }

            // 3. SIMPAN DOKUMEN NOTA DINAS MULTI-FILE
            if (!empty($this->attachments)) {
                foreach ($this->attachments as $file) {
                    $path = $file->store('mtl_documents', 'public');

                    TlDocument::create([
                        'tl_matrix_id'   => $matrix->id,
                        'jenis'          => 'nota_dinas',
                        'nama_file'      => $file->getClientOriginalName(),
                        'storage_path'   => $path,
                        'file_extension' => $file->getClientOriginalExtension(),
                        'file_size'      => $file->getSize(),
                        'uploaded_by'    => Auth::id(),
                        'keterangan'     => 'Dokumen Nota Dinas Utama',
                    ]);
                }
            }

            // 4. CATAT SPATIE ACTIVITY LOG
            if (function_exists('activity')) {
                activity()
                    ->performedOn($matrix)
                    ->causedBy(Auth::user())
                    ->event('created')
                    ->log("Membuat Matriks Tindak Lanjut Baru Nomor: {$this->nomor_mtl}");
            }

            // 5. RESET SELURUH INPUTAN FORM
            $this->reset([
                'nomor_mtl',
                'perihal',
                'tindak_lanjut',
                'output_target',
                'target_outputs',
                'sumber_nd',
                'tanggal_nd',
                'deadline_penyelesaian',
                'target_jabatan_ids',
                'attachments'
            ]);

            session()->flash('success', 'Matriks Tindak Lanjut berhasil disimpan.');

            return redirect()->route('mtl.index');

        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            $this->addError('nomor_mtl', 'Nomor MTL / ND ini sudah pernah terdaftar di database.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view(
            'components.mtl.create-mtl',
            [
                'jabatans' => SkloJabatan::with('jabatan')
                    ->where('aktif', true)
                    ->get()
                    ->pluck('jabatan'),
            ]
        )->layout('components.layouts.app');
    }
}