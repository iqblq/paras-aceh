<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Unit extends Model
{


    protected $fillable = [

        'kode_unit',

        'nama_unit',

    ];



    /*
    |--------------------------------------------------------------------------
    | Relasi ke MTL
    |--------------------------------------------------------------------------
    */

    public function matrices(): BelongsToMany
    {

        return $this->belongsToMany(

            TlMatrix::class,

            'tl_matrix_units',

            'unit_id',

            'tl_matrix_id'

        );

    }


}