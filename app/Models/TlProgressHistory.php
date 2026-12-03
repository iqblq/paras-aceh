<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class TlProgressHistory extends Model
{


    protected $fillable = [

        'tl_matrix_id',

        'user_id',

        'progress',

        'status',

        'aktivitas',

        'catatan',

    ];



    /*
    |--------------------------------------------------------------------------
    | Relasi ke MTL
    |--------------------------------------------------------------------------
    */

    public function matrix(): BelongsTo
    {

        return $this->belongsTo(
            TlMatrix::class,
            'tl_matrix_id'
        );

    }



    /*
    |--------------------------------------------------------------------------
    | User yang melakukan update
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {

        return $this->belongsTo(
            User::class,
            'user_id'
        );

    }



    /*
    |--------------------------------------------------------------------------
    | Dokumen pada progress ini
    |--------------------------------------------------------------------------
    */

    public function documents()
    {

        return $this->hasMany(
            TlDocument::class,
            'tl_progress_history_id'
        );

    }


}