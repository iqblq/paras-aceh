<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportOldDatabase extends Command
{
    protected $signature = 'db:import-old';

    protected $description = 'Import data dari database SQLite lama ke Supabase';

    public function handle()
    {
        $this->info('Mulai import data lama...');

        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Kanwils
            |--------------------------------------------------------------------------
            */

            $kanwils = DB::connection('sqlite_old')
                ->table('kanwils')
                ->get();

            foreach ($kanwils as $data) {

                DB::table('kanwils')->insert((array) $data);

            }

            $this->info('Kanwils selesai');


            /*
            |--------------------------------------------------------------------------
            | Jabatans
            |--------------------------------------------------------------------------
            */

            $jabatans = DB::connection('sqlite_old')
                ->table('jabatans')
                ->get();

            foreach ($jabatans as $data) {

                DB::table('jabatans')->insert((array) $data);

            }

            $this->info('Jabatans selesai');


            /*
            |--------------------------------------------------------------------------
            | Users
            |--------------------------------------------------------------------------
            */

            $users = DB::connection('sqlite_old')
                ->table('users')
                ->get();

            foreach ($users as $data) {

                DB::table('users')->insert((array) $data);

            }

            $this->info('Users selesai');

        });


        $this->info('IMPORT SELESAI 🎉');

    }
}