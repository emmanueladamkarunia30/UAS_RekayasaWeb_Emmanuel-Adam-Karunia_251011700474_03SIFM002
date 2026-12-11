<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::count() > 0) {
            return;
        }

        $data = [
            ['Turnamen Basket Antar Fakultas', '2027-01-10', 'GOR Universitas Pamulang', 'Budi Santoso', 'Basket', 'Turnamen basket tahunan yang mempertemukan tim terbaik dari setiap fakultas.'],
            ['Kejuaraan Biliard Mahasiswa', '2027-01-17', 'Aula Kampus Viktor', 'Rina Marlina', 'Biliard', 'Kompetisi biliard 9-ball untuk mahasiswa dengan sistem gugur.'],
            ['Open Bulutangkis Pamulang Cup', '2027-01-24', 'GOR Bulutangkis Serpong', 'Dedi Kurniawan', 'Bulutangkis', 'Turnamen bulutangkis tunggal dan ganda kategori mahasiswa dan umum.'],
            ['Liga Futsal Kampus', '2027-02-07', 'Lapangan Futsal Puspitek', 'Ahmad Fauzi', 'Futsal', 'Liga futsal antar program studi dengan sistem kompetisi penuh.'],
            ['Fun Run 5K Pamulang', '2027-02-14', 'Taman Kota Tangerang Selatan', 'Siti Nurhaliza', 'Lari', 'Lari santai 5 kilometer untuk mahasiswa, dosen, dan masyarakat sekitar.'],
            ['Padel Challenge Series', '2027-02-21', 'Padel Court BSD', 'Rizky Pratama', 'Padel', 'Ajang perkenalan dan kompetisi padel yang sedang naik daun.'],
            ['Piala Rektor Sepak Bola', '2027-03-06', 'Stadion Mini Pamulang', 'Hendra Wijaya', 'Sepak Bola', 'Turnamen sepak bola memperebutkan Piala Rektor.'],
            ['Tenis Meja Championship', '2027-03-13', 'Gedung Olahraga Kampus', 'Lina Marlina', 'Tenis Meja', 'Kejuaraan tenis meja perorangan dan beregu.'],
            ['Pamulang Tennis Open', '2027-03-20', 'Lapangan Tenis Bintaro', 'Agus Setiawan', 'Tenis', 'Turnamen tenis lapangan keras kategori tunggal putra dan putri.'],
            ['Turnamen Voli Antar Kelas', '2027-03-27', 'Lapangan Voli Kampus', 'Maya Anggraini', 'Voli', 'Turnamen bola voli antar kelas dalam rangka dies natalis.'],
        ];

        foreach ($data as [$nama, $tgl, $tempat, $pj, $cabang, $desk]) {
            Event::create([
                'nama_event' => $nama, 'tanggal' => $tgl, 'tempat' => $tempat,
                'penanggung_jawab' => $pj, 'cabang_olahraga' => $cabang, 'deskripsi' => $desk,
            ]);
        }
    }
}
