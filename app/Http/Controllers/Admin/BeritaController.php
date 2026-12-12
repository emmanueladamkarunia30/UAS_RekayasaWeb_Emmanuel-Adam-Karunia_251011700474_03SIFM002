<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    use HandlesUploads;

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:200',
            'tanggal' => 'required|date',
            'status' => 'required|in:terbit,draft',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->pesan(), [
            'judul' => 'Judul', 'tanggal' => 'Tanggal', 'status' => 'Status', 'isi' => 'Isi berita', 'gambar' => 'Gambar',
        ]);
    }

    public function index()
    {
        return view('admin.berita.index', ['berita' => Berita::orderByDesc('tanggal')->get()]);
    }

    public function create()
    {
        return view('admin.berita.form', ['berita' => new Berita(['tanggal' => now(), 'status' => 'terbit'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->saveImage($request, 'berita');

        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.form', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->saveImage($request, 'berita', $berita->gambar);

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diubah.');
    }

    public function destroy(Berita $berita)
    {
        $this->deleteImage($berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
