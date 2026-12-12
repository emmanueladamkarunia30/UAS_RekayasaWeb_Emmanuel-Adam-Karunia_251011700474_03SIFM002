<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\Event;
use Illuminate\Database\Seeder;

class CabangSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: data yang sudah diubah admin tidak ditimpa saat seeding ulang
        foreach (Event::GAMBAR_CABANG as $nama => $file) {
            Cabang::firstOrCreate(
                ['nama' => $nama],
                ['gambar' => 'imags/' . $file, 'deskripsi' => 'Event olahraga cabang ' . $nama . '.']
            );
        }
    }
}
