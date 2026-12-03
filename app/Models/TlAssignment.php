<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class TlAssignment extends Model
{
    protected $fillable = [
        'tl_matrix_id',
        'jabatan_id',
        'user_id',
        'role',
    ];

    protected $casts = [
        'tl_matrix_id' => 'integer',
        'jabatan_id'   => 'integer',
        'user_id'      => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | LOCAL SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePenanggungJawab(Builder $query): Builder
    {
        return $query->where('role', 'penanggung_jawab');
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

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(
            Jabatan::class,
            'jabatan_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}