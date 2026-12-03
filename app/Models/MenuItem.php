<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    protected $fillable = [
        'key', 'nama', 'icon', 'route_name', 'parent_id',
        'urutan', 'required_role', 'is_public', 'is_active', 'has_access_level', 'status', 'deskripsi',
    ];

    protected $casts = [
        'is_public'        => 'boolean',
        'is_active'        => 'boolean',
        'has_access_level' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('urutan');
    }

    public function jabatanAccess(): HasMany
    {
        return $this->hasMany(MenuJabatanAccess::class);
    }

    public function userAccess(): HasMany
    {
        return $this->hasMany(MenuUserAccess::class);
    }

    /** Semua menu aktif yang merupakan root (parent_id = null), terurut */
    public static function rootMenus(): Collection
    {
        return static::with(['children.jabatanAccess', 'children.userAccess', 'jabatanAccess', 'userAccess'])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();
    }
}
