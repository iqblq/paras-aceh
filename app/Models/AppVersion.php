<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppVersion extends Model
{
    protected $fillable = ['major', 'minor', 'patch', 'jenis', 'keterangan'];

    public function versionString(): string
    {
        return "v{$this->major}.{$this->minor}.{$this->patch}";
    }

    public static function current(): ?static
    {
        return static::orderByDesc('id')->first();
    }

    public static function currentString(): string
    {
        try {
            return static::current()?->versionString() ?? config('app.version');
        } catch (\Throwable) {
            return config('app.version');
        }
    }
}
