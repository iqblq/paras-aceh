<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatRoomMember extends Model
{
    protected $table    = 'chat_room_members';
    protected $fillable = ['room_id', 'user_id', 'last_read_at', 'is_admin'];
    protected $casts    = ['last_read_at' => 'datetime'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(ChatRoom::class, 'room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
