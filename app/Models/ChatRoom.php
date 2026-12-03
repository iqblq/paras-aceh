<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ChatRoom extends Model
{
    protected $table    = 'chat_rooms';
    protected $fillable = ['type', 'nama', 'jabatan_id', 'kanwil_id', 'kppn_id', 'dibuat_manual', 'dibuat_oleh', 'pinned_message_id'];

    public function members(): HasMany
    {
        return $this->hasMany(ChatRoomMember::class, 'room_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'room_id')->orderBy('created_at');
    }

    public function lastMessage(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'room_id')->latest()->limit(1);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function pinnedMessage(): BelongsTo
    {
        return $this->belongsTo(ChatMessage::class, 'pinned_message_id');
    }

    // Private room antara dua user (cari yang sudah ada)
    public static function findPrivate(int $userAId, int $userBId): ?self
    {
        return static::where('type', 'private')
            ->whereHas('members', fn ($q) => $q->where('user_id', $userAId))
            ->whereHas('members', fn ($q) => $q->where('user_id', $userBId))
            ->first();
    }

    // Nama tampilan room dari perspektif user tertentu
    public function displayName(int $forUserId): string
    {
        if ($this->type === 'group') return $this->nama ?? 'Grup';
        $other = $this->members->firstWhere('user_id', '!=', $forUserId);
        return $other?->user?->nama ?? 'Pengguna';
    }
}
