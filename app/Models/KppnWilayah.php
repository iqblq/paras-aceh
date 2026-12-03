<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KppnWilayah extends Model
{
    protected $table = 'kppn_wilayah';

    protected $fillable = ['kppn_id', 'kode_omspan', 'kode_bps', 'nama'];

    public function kppn(): BelongsTo
    {
        return $this->belongsTo(Kppn::class);
    }
}
