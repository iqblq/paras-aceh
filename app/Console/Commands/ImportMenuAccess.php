<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportMenuAccess extends Command
{
    protected $signature = 'db:import-menu';

    protected $description = 'Import menu dan akses dari SQLite lama';

    public function handle()
    {
        $this->info('Import menu mulai...');


        DB::transaction(function () {


            // ADMIN ROLES
            $roles = DB::connection('sqlite_old')
                ->table('admin_roles')
                ->get();

            foreach ($roles as $role) {
                DB::table('admin_roles')->updateOrInsert(
                    ['id' => $role->id],
                    (array) $role
                    );
            }

            $this->info('Admin roles selesai');


            // MENU ITEMS
            $menus = DB::connection('sqlite_old')
                ->table('menu_items')
                ->get();

            foreach ($menus as $menu) {
                DB::table('menu_items')->updateOrInsert(
                    ['id' => $menu->id],
                    (array) $menu
                    );
            }

            $this->info('Menu items selesai');


            // MENU ACCESS
            $access = DB::connection('sqlite_old')
                ->table('menu_jabatan_access')
                ->get();

            foreach ($access as $item) {
                DB::table('menu_jabatan_access')->updateOrInsert(
                    ['id' => $item->id],
                    (array) $item
                    );
            }

            $this->info('Menu access selesai');

        });


        $this->info('IMPORT MENU SELESAI 🎉');
    }
}