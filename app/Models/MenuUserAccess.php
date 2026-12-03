<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuUserAccess extends Model
{
    protected $table = 'menu_user_access';

    protected $fillable = ['menu_item_id', 'user_id', 'can_access', 'access_level'];

    protected $casts = ['can_access' => 'boolean'];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
