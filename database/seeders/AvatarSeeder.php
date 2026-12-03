<?php

namespace Database\Seeders;

use App\Models\Avatar;
use Illuminate\Database\Seeder;

class AvatarSeeder extends Seeder
{
    public function run(): void
    {
        $avatars = [
            // Laki-laki per kelompok umur
            ['filename' => 'laki-20-30-1.svg', 'gender' => 'laki',      'umur_min' => 20, 'umur_max' => 30, 'is_silhouette' => false],
            ['filename' => 'laki-20-30-2.svg', 'gender' => 'laki',      'umur_min' => 20, 'umur_max' => 30, 'is_silhouette' => false],
            ['filename' => 'laki-31-40-1.svg', 'gender' => 'laki',      'umur_min' => 31, 'umur_max' => 40, 'is_silhouette' => false],
            ['filename' => 'laki-31-40-2.svg', 'gender' => 'laki',      'umur_min' => 31, 'umur_max' => 40, 'is_silhouette' => false],
            ['filename' => 'laki-41-50-1.svg', 'gender' => 'laki',      'umur_min' => 41, 'umur_max' => 50, 'is_silhouette' => false],
            ['filename' => 'laki-51-60-1.svg', 'gender' => 'laki',      'umur_min' => 51, 'umur_max' => 60, 'is_silhouette' => false],
            ['filename' => 'laki-silhouette.svg', 'gender' => 'laki',   'umur_min' => null, 'umur_max' => null, 'is_silhouette' => true],
            // Perempuan per kelompok umur
            ['filename' => 'perempuan-20-30-1.svg', 'gender' => 'perempuan', 'umur_min' => 20, 'umur_max' => 30, 'is_silhouette' => false],
            ['filename' => 'perempuan-20-30-2.svg', 'gender' => 'perempuan', 'umur_min' => 20, 'umur_max' => 30, 'is_silhouette' => false],
            ['filename' => 'perempuan-31-40-1.svg', 'gender' => 'perempuan', 'umur_min' => 31, 'umur_max' => 40, 'is_silhouette' => false],
            ['filename' => 'perempuan-31-40-2.svg', 'gender' => 'perempuan', 'umur_min' => 31, 'umur_max' => 40, 'is_silhouette' => false],
            ['filename' => 'perempuan-41-50-1.svg', 'gender' => 'perempuan', 'umur_min' => 41, 'umur_max' => 50, 'is_silhouette' => false],
            ['filename' => 'perempuan-51-60-1.svg', 'gender' => 'perempuan', 'umur_min' => 51, 'umur_max' => 60, 'is_silhouette' => false],
            ['filename' => 'perempuan-silhouette.svg', 'gender' => 'perempuan', 'umur_min' => null, 'umur_max' => null, 'is_silhouette' => true],
        ];

        foreach ($avatars as $avatar) {
            Avatar::create($avatar);
        }
    }
}
