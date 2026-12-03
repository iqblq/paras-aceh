<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    protected $table    = 'chat_messages';
    protected $fillable = ['room_id', 'user_id', 'isi', 'diedit_at'];

    protected $casts = ['diedit_at' => 'datetime'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(ChatRoom::class, 'room_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Total pesan belum dibaca user ini di seluruh room yang ia ikuti
    public static function unreadCountForUser(User $user): int
    {
        return static::join('chat_room_members', function ($join) use ($user) {
            $join->on('chat_messages.room_id', '=', 'chat_room_members.room_id')
                ->where('chat_room_members.user_id', '=', $user->id);
        })
        ->where('chat_messages.user_id', '!=', $user->id)
        ->where(function ($q) {
            $q->whereNull('chat_room_members.last_read_at')
              ->orWhereColumn('chat_messages.created_at', '>', 'chat_room_members.last_read_at');
        })
        ->count();
    }

    // Pesan belum dibaca di satu room tertentu
    public static function unreadInRoom(int $roomId, int $userId): int
    {
        $member = ChatRoomMember::where('room_id', $roomId)->where('user_id', $userId)->first();
        if (! $member) return 0;

        return static::where('room_id', $roomId)
            ->where('user_id', '!=', $userId)
            ->when($member->last_read_at, fn ($q) => $q->where('created_at', '>', $member->last_read_at))
            ->count();
    }
}
