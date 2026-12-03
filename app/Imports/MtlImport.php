<?php

namespace App\Imports;

use App\Models\TlMatrix;
use App\Models\TlAssignment;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MtlImport
{
    /**
     * Membaca dan menganalisis file CSV tanpa langsung menyimpan ke database.
     */
    public function parseAndValidate($filePath)
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return ['status' => false, 'message' => 'File tidak dapat dibaca atau tidak ditemukan.'];
        }

        $content = file_get_contents($filePath);
        if (!$content) {
            return ['status' => false, 'message' => 'File kosong atau tidak berisi data.'];
        }

        // Hapus BOM UTF-8 dan normalkan newline
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $lines = array_filter(explode("\n", str_replace("\r", "", $content)));

        if (count($lines) <= 1) {
            return ['status' => false, 'message' => 'Header CSV atau baris data tidak ditemukan.'];
        }

        // Deteksi delimiter (titik koma ';' atau koma ',')
        $firstLine = $lines[0];
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';

        // Ambil Header
        $rawHeader = str_getcsv(array_shift($lines), $delimiter);
        $header = array_map(function($h) {
            return strtolower(trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', str_replace(['"', "'"], '', $h))));
        }, $rawHeader);

        // Ambil seluruh nomor MTL terdaftar di Database (termasuk yang di-soft delete)
        $existingMtlNumbers = TlMatrix::withTrashed()
            ->pluck('nomor_mtl')
            ->map(fn($n) => strtoupper(trim((string)$n)))
            ->filter()
            ->toArray();

        $previewData = [];
        $seenInFile = [];

        $rowCount = 0;
        $duplicateInDbCount = 0;
        $duplicateInFileCount = 0;

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;

            $cols = str_getcsv($line, $delimiter);
            
            if (count($header) === count($cols)) {
                $rowCount++;
                $data = array_combine($header, array_map(fn($c) => trim(str_replace(['"', "'"], '', $c)), $cols));

                $nomorRaw = $data['nomor_mtl'] ?? $data['nomor_nd'] ?? $data['nomor'] ?? ('ND-' . time() . '-' . $rowCount);
                $nomorClean = strtoupper(trim((string)$nomorRaw));

                $perihal = trim($data['perihal'] ?? 'Tanpa Perihal');
                $sumber = trim($data['sumber_nd'] ?? 'DAMS Pusat');
                
                $tanggal = !empty($data['tanggal_nd']) ? trim($data['tanggal_nd']) : date('Y-m-d');
                $deadline = !empty($data['deadline']) ? trim($data['deadline']) : date('Y-m-d', strtotime('+7 days'));
                $jabatanNama = trim($data['nama_jabatan'] ?? '');

                // Cek status duplikasi
                $isDupDb = in_array($nomorClean, $existingMtlNumbers);
                $isDupFile = in_array($nomorClean, $seenInFile);

                $statusValidasi = 'Valid / Baru';

                if ($isDupDb) {
                    $duplicateInDbCount++;
                    $statusValidasi = 'Duplikat di Database';
                } elseif ($isDupFile) {
                    $duplicateInFileCount++;
                    $statusValidasi = 'Duplikat di File';
                } else {
                    $seenInFile[] = $nomorClean;
                }

                $previewData[] = [
                    'row_num'               => $rowCount,
                    'nomor_nd'              => $nomorClean,
                    'nomor_mtl'             => $nomorClean,
                    'perihal'               => $perihal,
                    'tindak_lanjut'         => $data['tindak_lanjut'] ?? '-',
                    'output_target'         => $data['output_target'] ?? '-',
                    'sumber_nd'             => $sumber,
                    'tanggal_nd'            => $tanggal,
                    'deadline'              => $deadline,
                    'deadline_penyelesaian' => $deadline,
                    'nama_jabatan'          => $jabatanNama,
                    'is_duplicate_db'       => $isDupDb,
                    'is_duplicate_file'     => $isDupFile,
                    'status_validasi'       => $statusValidasi,
                    'status'                => $statusValidasi,
                    'is_valid'              => !empty($nomorClean) && !empty($perihal)
                ];
            }
        }

        return [
            'status'               => true,
            'total_rows'           => $rowCount,
            'duplicate_db_count'   => $duplicateInDbCount,
            'duplicate_file_count' => $duplicateInFileCount,
            'rows'                 => $previewData
        ];
    }

    /**
     * Memproses eksekusi simpan ke database berdasarkan opsi yang dipilih pengguna.
     */
    public function executeImport(array $rows, $handleDuplicateOption = 'skip')
    {
        $savedCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($rows as $item) {
            $isValid = $item['is_valid'] ?? true;
            if (!$isValid) {
                $skippedCount++;
                continue;
            }

            $nomorMtl = $item['nomor_mtl'] ?? $item['nomor_nd'] ?? '';
            $existing = TlMatrix::where('nomor_mtl', $nomorMtl)->first();

            if ($existing) {
                if ($handleDuplicateOption === 'skip') {
                    $skippedCount++;
                    continue;
                } elseif ($handleDuplicateOption === 'update') {
                    $existing->update([
                        'perihal'               => $item['perihal'],
                        'tindak_lanjut'         => $item['tindak_lanjut'],
                        'output_target'         => $item['output_target'],
                        'sumber_nd'             => $item['sumber_nd'],
                        'tanggal_nd'            => !empty($item['tanggal_nd']) ? Carbon::parse($item['tanggal_nd']) : null,
                        'deadline_penyelesaian' => !empty($item['deadline_penyelesaian']) ? Carbon::parse($item['deadline_penyelesaian']) : null,
                        'updated_by'            => Auth::id(),
                    ]);
                    $updatedCount++;
                    continue;
                }
            }

            // Simpan Data Baru
            $matrix = TlMatrix::create([
                'nomor_mtl'             => $nomorMtl,
                'perihal'               => $item['perihal'],
                'tindak_lanjut'         => $item['tindak_lanjut'],
                'output_target'         => $item['output_target'],
                'sumber_nd'             => $item['sumber_nd'],
                'tanggal_nd'            => !empty($item['tanggal_nd']) ? Carbon::parse($item['tanggal_nd']) : null,
                'deadline_penyelesaian' => !empty($item['deadline_penyelesaian']) ? Carbon::parse($item['deadline_penyelesaian']) : null,
                'progress'              => 0,
                'status'                => 'opened',
                'source_input'          => 'excel_import',
                'created_by'            => Auth::id(),
            ]);

            if (!empty($item['nama_jabatan'])) {
                $jabatan = Jabatan::where('nama', 'like', '%' . trim($item['nama_jabatan']) . '%')->first();
                if ($jabatan) {
                    TlAssignment::create([
                        'tl_matrix_id' => $matrix->id,
                        'jabatan_id'   => $jabatan->id,
                        'role'         => 'penanggung_jawab',
                    ]);

                    if ($jabatan->unit_id) {
                        $matrix->units()->syncWithoutDetaching([$jabatan->unit_id]);
                    }
                }
            }

            $savedCount++;
        }

        return [
            'saved'   => $savedCount,
            'updated' => $updatedCount,
            'skipped' => $skippedCount,
        ];
    }
}