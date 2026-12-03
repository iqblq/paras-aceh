<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Disposition extends Model
{

    protected $fillable = [
        'nomor_disposisi',
        'tanggal_disposisi',
        'perihal',
        'instruksi',
        'sifat',
        'status',
        'created_by',
    ];


    protected $casts = [
        'tanggal_disposisi'=>'date',
    ];



    public function targets(): HasMany
    {
        return $this->hasMany(
            DispositionTarget::class
        );
    }


    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

}