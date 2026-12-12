<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesUploads
{
    /** Simpan upload ke public/uploads/{folder}; file lama hasil upload dihapus saat diganti. */
    protected function saveImage(Request $request, string $folder, ?string $old = null): ?string
    {
        if (! $request->hasFile('gambar')) {
            return $old;
        }

        $file = $request->file('gambar');
        $name = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('uploads/' . $folder), $name);

        $this->deleteImage($old);

        return 'uploads/' . $folder . '/' . $name;
    }

    /** Hanya menghapus file hasil upload (uploads/...), gambar bawaan di imags/ tidak disentuh. */
    protected function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'date' => ':attribute bukan tanggal yang valid.',
            'in' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus :values.',
            'unique' => ':attribute sudah dipakai.',
            'email' => ':attribute bukan email yang valid.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, strip, dan garis bawah.',
        ];
    }
}
