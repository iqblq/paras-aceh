<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class SkloJabatan extends Model
{

    protected $fillable = [

        'jabatan_id',

        'aktif',

    ];



    public function jabatan(): BelongsTo
    {

        return $this->belongsTo(
            Jabatan::class
        );

    }

    public function skloJabatan()
{
    return $this->hasOne(
        SkloJabatan::class
    );
}

}