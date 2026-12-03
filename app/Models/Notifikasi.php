<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'judul', 'isi', 'tipe', 'url', 'dibaca_at'];

    protected $casts = ['dibaca_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sudahDibaca(): bool
    {
        return $this->dibaca_at !== null;
    }

    /** Kirim notifikasi ke satu user */
    public static function kirim(int $userId, string $judul, string $isi, string $tipe = 'info', ?string $url = null): self
    {
        return static::create([
            'user_id' => $userId,
            'judul'   => $judul,
            'isi'     => $isi,
            'tipe'    => $tipe,
            'url'     => $url,
        ]);
    }

    /** Kirim notifikasi ke banyak user sekaligus */
    public static function kirimKeBanyak(array $userIds, string $judul, string $isi, string $tipe = 'info', ?string $url = null): void
    {
        $now  = now();
        $rows = array_map(fn ($id) => [
            'user_id'    => $id,
            'judul'      => $judul,
            'isi'        => $isi,
            'tipe'       => $tipe,
            'url'        => $url,
            'dibaca_at'  => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], $userIds);

        static::insert($rows);
    }
}
