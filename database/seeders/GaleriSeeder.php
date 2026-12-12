<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        if (Galeri::count() > 0) {
            return;
        }

        $data = [
            ['Pertandingan Basket', 'imags/basket.jpeg', 'Dokumentasi pertandingan basket antar fakultas.'],
            ['Kompetisi Futsal', 'imags/futsal.jpeg', 'Suasana liga futsal kampus.'],
            ['Fun Run', 'imags/lari.jpeg', 'Peserta fun run di garis start.'],
            ['Turnamen Voli', 'imags/voli.jpeg', 'Pertandingan voli antar kelas.'],
        ];

        foreach ($data as [$judul, $gambar, $ket]) {
            Galeri::create(['judul' => $judul, 'gambar' => $gambar, 'keterangan' => $ket]);
        }
    }
}
