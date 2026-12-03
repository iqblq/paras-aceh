<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kppn extends Model
{
    protected $fillable = ['kanwil_id', 'kode_omspan', 'nama', 'tipe'];

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(Kanwil::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function wilayah(): HasMany
    {
        return $this->hasMany(KppnWilayah::class);
    }
}
