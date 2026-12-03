<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogoPeta extends Model
{
    protected $table    = 'logo_peta';
    protected $fillable = ['nama', 'jenis', 'gambar', 'kanwil_id', 'kppn_id', 'is_default'];
    protected $casts    = ['is_default' => 'boolean'];

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(Kanwil::class);
    }

    public function kppn(): BelongsTo
    {
        return $this->belongsTo(Kppn::class);
    }

    public static function aktif(): ?self
    {
        return static::where('is_default', true)->first();
    }

    public static function untukLoginPage(): ?self
    {
        $mode = PengaturanApp::get('mode_peta', 'manual');

        if ($mode === 'otomatis') {
            return static::where('jenis', 'nasional')->first()
                ?? static::where('is_default', true)->first();
        }

        return static::where('is_default', true)->first();
    }
}
