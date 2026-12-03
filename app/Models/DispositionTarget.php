<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class DispositionTarget extends Model
{

    protected $fillable = [
        'disposition_id',
        'target_jabatan_id',
        'status',
        'read_at',
    ];


    protected $casts = [
        'read_at'=>'datetime',
    ];



    public function disposition(): BelongsTo
    {
        return $this->belongsTo(
            Disposition::class
        );
    }



    public function targetJabatan(): BelongsTo
    {
        return $this->belongsTo(
            Jabatan::class,
            'target_jabatan_id'
        );
    }

}