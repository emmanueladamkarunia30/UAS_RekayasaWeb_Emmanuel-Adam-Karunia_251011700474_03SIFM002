<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use HandlesUploads;

    private function validated(Request $request, bool $gambarWajib): array
    {
        return $request->validate([
            'judul' => 'required|string|max:150',
            'keterangan' => 'nullable|string|max:255',
            'gambar' => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->pesan(), ['judul' => 'Judul', 'keterangan' => 'Keterangan', 'gambar' => 'Gambar']);
    }

    public function index()
    {
        return view('admin.galeri.index', ['galeri' => Galeri::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.galeri.form', ['galeri' => new Galeri()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['gambar'] = $this->saveImage($request, 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.form', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $this->validated($request, false);
        $data['gambar'] = $this->saveImage($request, 'galeri', $galeri->gambar);

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->deleteImage($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
