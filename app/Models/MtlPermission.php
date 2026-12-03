<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MtlPermission extends Model
{
    protected $fillable = [
        'jabatan_id',
        'can_create',
        'can_view_all',
        'can_assign',
        'can_approve',
    ];


    public function jabatan()
    {
        return $this->belongsTo(
            Jabatan::class,
            'jabatan_id'
        );
    }
}