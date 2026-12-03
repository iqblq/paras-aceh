<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserJabatanTambahan extends Model
{
    protected $table = 'user_jabatan_tambahan';

    protected $fillable = ['user_id', 'jabatan_id', 'catatan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }
}
