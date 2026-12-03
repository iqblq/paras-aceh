<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $fillable = [
        'nama',
        'singkatan',
        'unit_nama',
        'unit_id', // <--- DITAMBAHKAN UNTUK RELASI RDBMS UNIK
        'tipe_kantor',
        'kategori',
        'level',
        'parent_id'
    ];

    /**
     * Relasi ke Model Unit (Foreign Key: unit_id)
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Jabatan::class, 'parent_id');
    }

    /**
     * Nama lengkap jabatan untuk dropdown assignment
     * Menampilkan unit + pegawai aktif
     */
    public function getNamaLengkapAttribute()
    {
        // Ambil pegawai aktif yang memiliki jabatan ini
        $pegawaiList = $this->users
            ->where('status', 'active')
            ->pluck('nama')
            ->take(3)
            ->implode(', ');

        $infoPegawai = $pegawaiList
            ? ' [Pegawai: ' . $pegawaiList . ']'
            : ' [Belum ada pegawai]';

        // Jika unit_nama kosong, ambil nama unit dari relasi atau parent sebagai fallback
        $unit = $this->unit?->nama_unit ?? $this->unit_nama;

        if (!$unit && $this->parent) {
            $unit = $this->parent->nama;
        }

        if (!$unit) {
            $unit = 'Kanwil/KPPN';
        }

        return $this->nama
            . ' — '
            . $unit
            . $infoPegawai;
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function jabatanTambahan(): HasMany
    {
        return $this->hasMany(UserJabatanTambahan::class);
    }
}