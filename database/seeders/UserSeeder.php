<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // password otomatis di-hash oleh cast 'hashed' pada model User
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Emmanuel Adam Karunia', 'email' => 'admin@example.com', 'password' => 'admin123']
        );
    }
}
