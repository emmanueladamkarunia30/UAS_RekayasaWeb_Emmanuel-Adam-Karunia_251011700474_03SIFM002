<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    use HandlesUploads;

    public function edit()
    {
        return view('admin.profil.edit', ['profil' => Profil::first() ?? new Profil()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'tagline' => 'nullable|string|max:200',
            'tentang' => 'nullable|string|max:3000',
            'visi' => 'nullable|string|max:1000',
            'misi' => 'nullable|string|max:2000',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:100',
            'telepon' => 'nullable|string|max:30',
        ], $this->pesan(), [
            'nama' => 'Nama', 'tagline' => 'Tagline', 'tentang' => 'Tentang', 'visi' => 'Visi',
            'misi' => 'Misi', 'alamat' => 'Alamat', 'email' => 'Email', 'telepon' => 'Telepon',
        ]);

        $profil = Profil::first();
        $profil ? $profil->update($data) : Profil::create($data);

        return redirect()->route('admin.profil.edit')->with('success', 'Profil berhasil disimpan.');
    }
}
