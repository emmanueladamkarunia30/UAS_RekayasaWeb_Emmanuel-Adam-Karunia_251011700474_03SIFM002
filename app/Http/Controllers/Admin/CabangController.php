<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CabangController extends Controller
{
    use HandlesUploads;

    private function validated(Request $request, ?Cabang $cabang = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('cabangs', 'nama')->ignore($cabang?->id)],
            'deskripsi' => 'nullable|string|max:1000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->pesan(), ['nama' => 'Nama cabang', 'deskripsi' => 'Deskripsi', 'gambar' => 'Gambar']);
    }

    public function index()
    {
        return view('admin.cabang.index', [
            'cabang' => Cabang::orderBy('nama')->get(),
            'jumlah' => Event::selectRaw('cabang_olahraga, COUNT(*) as total')->groupBy('cabang_olahraga')->pluck('total', 'cabang_olahraga'),
        ]);
    }

    public function create()
    {
        return view('admin.cabang.form', ['cabang' => new Cabang()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->saveImage($request, 'cabang');

        Cabang::create($data);

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang olahraga berhasil ditambahkan.');
    }

    public function edit(Cabang $cabang)
    {
        return view('admin.cabang.form', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang)
    {
        $data = $this->validated($request, $cabang);
        $data['gambar'] = $this->saveImage($request, 'cabang', $cabang->gambar);

        $namaLama = $cabang->nama;
        $cabang->update($data);

        // jika nama cabang diubah, event yang memakai nama lama ikut diperbarui
        if ($namaLama !== $cabang->nama) {
            Event::where('cabang_olahraga', $namaLama)->update(['cabang_olahraga' => $cabang->nama]);
        }

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang olahraga berhasil diubah.');
    }

    public function destroy(Cabang $cabang)
    {
        if (Event::where('cabang_olahraga', $cabang->nama)->exists()) {
            return redirect()->route('admin.cabang.index')
                ->with('error', 'Cabang "' . $cabang->nama . '" masih dipakai oleh data event, tidak dapat dihapus.');
        }

        $this->deleteImage($cabang->gambar);
        $cabang->delete();

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang olahraga berhasil dihapus.');
    }
}
