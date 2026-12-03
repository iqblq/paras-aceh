<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationRequest extends Model
{
    protected $fillable = [
        'nama', 'nip', 'email_prefix', 'email_domain', 'hp',
        'jabatan_id', 'kanwil_id', 'kppn_id',
        'token', 'status', 'unit_id',
        'reviewed_by', 'reviewed_at', 'rejection_reason',
        'generated_password', 'user_id',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    protected $hidden = ['generated_password'];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(Kanwil::class);
    }

    public function kppn(): BelongsTo
    {
        return $this->belongsTo(Kppn::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
