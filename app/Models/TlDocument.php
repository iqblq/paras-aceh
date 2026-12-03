<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class TlDocument extends Model
{
    protected $fillable = [
        'tl_matrix_id',
        'tl_progress_history_id',
        'jenis',
        'nama_file',
        'storage_path',
        'file_extension',
        'file_size',
        'uploaded_by',
        'keterangan',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'tl_matrix_id' => 'integer',
        'uploaded_by' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Dapatkan Public URL resmi file dari storage
     */
    protected function fileUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->storage_path ? Storage::disk('public')->url($this->storage_path) : null
        );
    }

    /**
     * Dapatkan ukuran file dalam format yang mudah dibaca (KB / MB)
     */
    protected function formattedSize(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->file_size) return '0 B';
                $bytes = $this->file_size;
                $units = ['B', 'KB', 'MB', 'GB'];
                $i = floor(log($bytes, 1024));
                return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI RDBMS
    |--------------------------------------------------------------------------
    */

    public function matrix(): BelongsTo
    {
        return $this->belongsTo(
            TlMatrix::class,
            'tl_matrix_id'
        );
    }

    public function progressHistory(): BelongsTo
    {
        return $this->belongsTo(
            TlProgressHistory::class,
            'tl_progress_history_id'
        );
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'uploaded_by'
        );
    }
}