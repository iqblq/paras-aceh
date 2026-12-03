<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class TlMatrixUnit extends Model
{


    protected $fillable = [

        'tl_matrix_id',

        'unit_id',

    ];



    public function matrix()
    {

        return $this->belongsTo(

            TlMatrix::class,

            'tl_matrix_id'

        );

    }



    public function unit()
    {

        return $this->belongsTo(

            Unit::class,

            'unit_id'

        );

    }


}