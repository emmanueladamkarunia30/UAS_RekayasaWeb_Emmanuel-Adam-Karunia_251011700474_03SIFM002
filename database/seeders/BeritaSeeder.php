<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        if (Berita::count() > 0) {
            return;
        }

        $data = [
            ['Pendaftaran Turnamen Basket Dibuka', '2026-12-10', 'Pendaftaran Turnamen Basket Antar Fakultas resmi dibuka. Setiap fakultas dapat mengirimkan maksimal dua tim. Informasi lengkap tersedia pada halaman Daftar Event.'],
            ['Fun Run 5K Siap Digelar', '2026-12-08', 'Panitia Fun Run 5K Pamulang memastikan rute lari telah disiapkan. Peserta dari kalangan mahasiswa, dosen, dan masyarakat sekitar dapat mengikuti kegiatan ini.'],
            ['Liga Futsal Kampus Segera Bergulir', '2026-12-05', 'Liga Futsal Kampus akan mempertemukan tim dari berbagai program studi dengan sistem kompetisi penuh.'],
        ];

        foreach ($data as [$judul, $tanggal, $isi]) {
            Berita::create(['judul' => $judul, 'tanggal' => $tanggal, 'isi' => $isi, 'status' => 'terbit']);
        }
    }
}
