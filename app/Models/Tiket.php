<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tiket extends Model
{
    protected $table = 'tiket';

    protected $fillable = [
        'user_id', 'kategori', 'judul', 'isi', 'menu_terkait',
        'prioritas', 'status', 'persentase_progres',
        'deadline', 'prioritas_admin',
        'ditangani_oleh', 'balasan', 'dibalas_at',
        'feedback_user', 'feedback_action', 'feedback_at',
        'selesai_at', 'auto_tutup_at',
    ];

    protected $casts = [
        'dibalas_at'   => 'datetime',
        'feedback_at'  => 'datetime',
        'selesai_at'   => 'datetime',
        'auto_tutup_at' => 'datetime',
        'deadline'     => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ditanganiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }

    // Tutup semua tiket yang batas waktu feedbacknya sudah lewat
    public static function autoTutup(): void
    {
        static::where('status', 'selesai')
            ->whereNotNull('auto_tutup_at')
            ->where('auto_tutup_at', '<=', now())
            ->update([
                'status'             => 'ditutup',
                'persentase_progres' => 100,
                'selesai_at'         => null,
                'auto_tutup_at'      => null,
            ]);
    }
}
