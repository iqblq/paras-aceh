<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Avatar extends Model
{
    protected $fillable = ['filename', 'gender', 'umur_min', 'umur_max', 'is_silhouette'];

    protected $casts = [
        'is_silhouette' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
