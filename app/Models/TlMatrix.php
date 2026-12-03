<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TlMatrix extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nomor_mtl',
        'perihal',
        'uraian',
        'tindak_lanjut',
        'output_target',
        'target_outputs',
        'sumber_nd',
        'tanggal_nd',
        'deadline_penyelesaian',
        'progress',
        'status',
        'status_waktu',
        'tanggal_selesai',
        'source_input',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_nd'            => 'date',
        'deadline_penyelesaian' => 'date',
        'tanggal_selesai'       => 'date',
        'target_outputs'        => 'array',
        'progress'              => 'integer',
    ];

    /**
     * Event Boot Model untuk Cleanup File Fisik saat Force Delete
     */
    protected static function booted(): void
    {
        static::forceDeleting(function (TlMatrix $matrix) {
            foreach ($matrix->documents as $doc) {
                if ($doc->storage_path && Storage::disk('public')->exists($doc->storage_path)) {
                    Storage::disk('public')->delete($doc->storage_path);
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI RDBMS
    |--------------------------------------------------------------------------
    */
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(
            Unit::class,
            'tl_matrix_units',
            'tl_matrix_id',
            'unit_id'
        );
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(
            TlAssignment::class,
            'tl_matrix_id'
        );
    }

    public function progressHistories(): HasMany
    {
        return $this->hasMany(
            TlProgressHistory::class,
            'tl_matrix_id'
        )->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(
            TlDocument::class,
            'tl_matrix_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR PROGRES OTOMATIS BERDASARKAN PEMENUHAN BUKTI OUTPUT
    |--------------------------------------------------------------------------
    */
    public function getProgressAttribute($value): int
    {
        return $this->calculated_progress;
    }

    public function getProgressSummaryAttribute(): int
    {
        return $this->calculated_progress;
    }

    public function getCurrentProgressAttribute(): int
    {
        return $this->calculated_progress;
    }

    /**
     * Kalkulasi Dinamis Progres berdasarkan Rasio Bukti Terunggah
     */
    public function getCalculatedProgressAttribute(): int
    {
        // 1. Ambil daftar target output
        $targetOutputsList = is_array($this->target_outputs) && !empty($this->target_outputs)
            ? $this->target_outputs
            : array_filter(array_map('trim', explode(',', $this->output_target ?? '')));

        $totalTarget = count($targetOutputsList);

        if ($totalTarget === 0) {
            return 0;
        }

        // 2. Hitung berapa output yang telah memiliki file bukti_output
        $proofDocs = $this->relationLoaded('documents')
            ? $this->documents->where('jenis', 'bukti_output')
            : $this->documents()->where('jenis', 'bukti_output')->get();
        
        $uploadedCount = 0;
        foreach ($targetOutputsList as $outText) {
            $trimmed = trim($outText);
            $hasProof = $proofDocs->contains(fn($doc) => str_contains($doc->keterangan ?? '', $trimmed));
            if ($hasProof) {
                $uploadedCount++;
            }
        }

        return min(100, (int) round(($uploadedCount / $totalTarget) * 100));
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR TANGGAL PENYELESAIAN AKTUAL (PEMBACAAN FISIK DOKUMEN)
    |--------------------------------------------------------------------------
    */
    public function getActualCompletionDateAttribute(): Carbon
    {
        // 1. Cek dokumen bukti_output dengan tanggal_penyelesaian terbaru
        $proofDocs = $this->relationLoaded('documents')
            ? $this->documents->where('jenis', 'bukti_output')
            : $this->documents()->where('jenis', 'bukti_output')->get();

        $latestDocDate = $proofDocs->pluck('tanggal_penyelesaian')->filter()->max();

        if ($latestDocDate) {
            return Carbon::parse($latestDocDate)->startOfDay();
        }

        // 2. Jika tidak ada tanggal_penyelesaian di dokumen, gunakan field tanggal_selesai di matriks
        if ($this->tanggal_selesai) {
            return Carbon::parse($this->tanggal_selesai)->startOfDay();
        }

        // 3. Fallback jika status closed gunakan updated_at
        if ($this->status === 'closed' && $this->updated_at) {
            return Carbon::parse($this->updated_at)->startOfDay();
        }

        return Carbon::today();
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR STATUS DEADLINE, AGING, & COMPLIANCE (NULL-SAFE)
    |--------------------------------------------------------------------------
    */

    /**
     * Menghitung Durasi Keterlambatan dalam Hari (Telat Berapa Hari)
     */
    public function getDaysLateAttribute(): int
    {
        if (!$this->deadline_penyelesaian) {
            return 0;
        }

        $deadline = Carbon::parse($this->deadline_penyelesaian)->startOfDay();
        $isClosed = $this->status === 'closed' || $this->calculated_progress >= 100;

        // Jika sudah selesai, gunakan Tanggal Penyelesaian Fisik Aktual
        if ($isClosed) {
            $completionDate = $this->actual_completion_date;
            return $completionDate->gt($deadline) ? (int) $deadline->diffInDays($completionDate) : 0;
        }

        // Jika belum selesai tapi sudah melewati deadline
        $today = Carbon::today();
        return $today->gt($deadline) ? (int) $deadline->diffInDays($today) : 0;
    }

    public function getAgingStatusAttribute(): string
    {
        if (!$this->deadline_penyelesaian) {
            return 'normal';
        }

        $deadline = Carbon::parse($this->deadline_penyelesaian)->endOfDay();
        $today = Carbon::today();

        if ($today->gt($deadline)) {
            $lateDays = $deadline->diffInDays($today);
            return $lateDays >= 30 ? 'escalation' : 'overdue';
        }

        if ($today->gte($deadline->copy()->subDays(5))) {
            return 'warning';
        }

        return 'normal';
    }

    public function getDeadlineStatusAttribute(): string
    {
        $isClosed = $this->status === 'closed' || $this->calculated_progress >= 100;

        if ($isClosed || $this->tanggal_selesai) {
            return 'closed';
        }

        if (!$this->deadline_penyelesaian) {
            return 'normal';
        }

        $deadline = Carbon::parse($this->deadline_penyelesaian)->endOfDay();

        if (now()->gt($deadline)) {
            return 'overdue';
        }

        if (now()->diffInDays($deadline, false) <= 7) {
            return 'warning';
        }

        return 'normal';
    }

    public function getDaysRemainingAttribute(): int
    {
        if (!$this->deadline_penyelesaian) {
            return 0;
        }

        return (int) Carbon::today()->diffInDays(
            Carbon::parse($this->deadline_penyelesaian),
            false
        );
    }

    public function getComplianceStatusAttribute(): string
    {
        if (!$this->deadline_penyelesaian) {
            return 'on_track';
        }

        $deadline = Carbon::parse($this->deadline_penyelesaian)->startOfDay();
        $isClosed = $this->status === 'closed' || $this->calculated_progress >= 100;

        if ($isClosed) {
            $completionDate = $this->actual_completion_date;
            return $completionDate->gt($deadline) ? 'late' : 'on_time';
        }

        if (Carbon::today()->gt($deadline)) {
            return 'overdue';
        }

        return 'on_track';
    }

    public function getComputedComplianceStatusAttribute(): string
    {
        return $this->compliance_status;
    }
}