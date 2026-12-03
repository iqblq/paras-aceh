<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class TlImportLog extends Model
{


    protected $fillable = [

        'nama_file',

        'storage_path',

        'total_data',

        'berhasil',

        'gagal',

        'status',

        'uploaded_by',

        'error_log',

    ];



    /*
    |--------------------------------------------------------------------------
    | User upload Excel
    |--------------------------------------------------------------------------
    */

    public function uploader(): BelongsTo
    {

        return $this->belongsTo(
            User::class,
            'uploaded_by'
        );

    }


}