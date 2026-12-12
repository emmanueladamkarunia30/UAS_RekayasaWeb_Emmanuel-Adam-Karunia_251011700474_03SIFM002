<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CabangSeeder::class,
            EventSeeder::class,
            ProfilSeeder::class,
            BeritaSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
