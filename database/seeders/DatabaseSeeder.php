<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $this->call([
        KanwilSeeder::class,
        KppnWilayahSeeder::class,
        JabatanSeeder::class,
        AvatarSeeder::class,
        UserSeeder::class,
        MenuItemSeeder::class,
        ModuleMenuSeeder::class,
        MtlPermissionSeeder::class,
        DevelopmentSeeder::class,
    ]);
}
}
