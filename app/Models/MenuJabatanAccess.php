<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuJabatanAccess extends Model
{
    protected $table = 'menu_jabatan_access';

    protected $fillable = ['menu_item_id', 'jabatan_id', 'unit_id', 'access_level'];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }
}
