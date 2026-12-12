<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    public function run(): void
    {
        if (Profil::count() > 0) {
            return;
        }

        Profil::create([
            'nama' => 'Sport Event',
            'tagline' => 'Agenda olahraga kampus dalam satu tempat',
            'tentang' => 'Sport Event adalah sistem informasi pengelolaan event olahraga yang mencatat jadwal, tempat, dan penanggung jawab setiap kegiatan.',
            'visi' => 'Menjadi pusat informasi event olahraga yang lengkap, akurat, dan mudah diakses.',
            'misi' => "Mendokumentasikan seluruh agenda olahraga.\nMenyajikan informasi secara informatif dan menarik.\nMendorong partisipasi mahasiswa di bidang olahraga.",
            'alamat' => 'Universitas Pamulang, Jl. Puspitek Raya No 10, Serpong, Tangerang Selatan',
            'email' => 'sistem_informasi@unpam.ac.id',
            'telepon' => '(021) 7427010',
        ]);
    }
}
