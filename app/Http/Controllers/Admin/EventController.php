<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_event' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:150',
            'penanggung_jawab' => 'required|string|max:100',
            'cabang_olahraga' => ['required', Rule::in(Cabang::pluck('nama')->all())],
            'deskripsi' => 'nullable|string|max:2000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'date' => ':attribute bukan tanggal yang valid.',
            'in' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus :values.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama_event' => 'Nama event',
            'tanggal' => 'Tanggal',
            'tempat' => 'Tempat',
            'penanggung_jawab' => 'Penanggung jawab',
            'cabang_olahraga' => 'Cabang olahraga',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar',
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate($this->rules(), $this->messages(), $this->attributes());
    }

    public function index()
    {
        // DataTables menangani pencarian, urutan, dan pagination di sisi klien
        $events = Event::orderBy('id_event')->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.form', [
            'event' => new Event(['tanggal' => now()]),
            'cabangList' => Cabang::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->saveImage($request);

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', [
            'event' => $event,
            'cabangList' => Cabang::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->saveImage($request, $event->gambar);

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil diubah.');
    }

    public function destroy(Event $event)
    {
        $this->deleteImage($event->gambar);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil dihapus.');
    }

    // Export laporan PDF (DomPDF)
    public function pdf()
    {
        $pdf = Pdf::loadView('admin.events.pdf', [
            'events' => Event::orderBy('tanggal')->get(),
            'dicetak' => now()->translatedFormat('d F Y, H:i') . ' WIB',
            'pencetak' => auth()->user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-event.pdf');
    }

    /** Simpan gambar ke public/uploads/events; file lama (hasil upload) dihapus saat diganti. */
    private function saveImage(Request $request, ?string $old = null): ?string
    {
        if (! $request->hasFile('gambar')) {
            return $old;
        }

        $file = $request->file('gambar');
        $name = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('uploads/events'), $name);

        $this->deleteImage($old);

        return 'uploads/events/' . $name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
