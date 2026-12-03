<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kanwil extends Model
{
    protected $fillable = ['kode', 'nama', 'provinsi'];

    public function kppns(): HasMany
    {
        return $this->hasMany(Kppn::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
