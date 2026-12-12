<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Cabang;
use App\Models\Event;
use App\Models\Galeri;
use App\Models\Profil;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // katalog: tampilkan semua event (maks. 12), urut tanggal terdekat
        $akanDatang = Event::orderBy('tanggal')->take(12)->get();

        $stat = [
            'event' => Event::count(),
            'cabang' => Cabang::count(),
            'tempat' => Event::distinct()->count('tempat'),
        ];

        return view('page.home', [
            'akanDatang' => $akanDatang,
            'stat' => $stat,
            'cabang' => Cabang::orderBy('nama')->get(),
        ]);
    }

    public function profil()
    {
        $profil = Profil::first() ?? new Profil();
        $misi = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $profil->misi))));

        return view('page.profil', [
            'profil' => $profil,
            'misi' => $misi,
            'total' => Event::count(),
            'jumlahCabang' => Cabang::count(),
        ]);
    }

    public function cabang()
    {
        $jumlah = Event::selectRaw('cabang_olahraga, COUNT(*) as total')
            ->groupBy('cabang_olahraga')->pluck('total', 'cabang_olahraga');

        return view('page.cabang', ['daftar' => Cabang::orderBy('nama')->get(), 'jumlah' => $jumlah]);
    }

    public function jadwal()
    {
        $perBulan = Event::orderBy('tanggal')->get()
            ->groupBy(fn ($e) => $e->tanggal->translatedFormat('F Y'));

        return view('page.jadwal', compact('perBulan'));
    }

    public function berita()
    {
        $berita = Berita::where('status', 'terbit')->orderByDesc('tanggal')->paginate(6);

        return view('page.berita', compact('berita'));
    }

    public function beritaShow(Berita $berita)
    {
        // draft hanya boleh dilihat oleh admin yang sudah login
        if ($berita->status !== 'terbit' && ! auth()->check()) {
            abort(404);
        }

        $lain = Berita::where('status', 'terbit')->where('id', '!=', $berita->id)->orderByDesc('tanggal')->take(3)->get();

        return view('page.berita-detail', compact('berita', 'lain'));
    }

    public function galeri(Request $request)
    {
        $galeri = Event::query()
            ->when($request->filled('cabang'), fn ($q) => $q->where('cabang_olahraga', $request->cabang))
            ->orderBy('tanggal')->get();

        return view('page.galeri', [
            'galeri' => $galeri,
            'dokumentasi' => $request->filled('cabang') ? collect() : Galeri::latest('id')->get(),
            'cabang' => Cabang::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function events(Request $request)
    {
        $events = Event::query()
            ->when($request->filled('cabang'), fn ($q) => $q->where('cabang_olahraga', $request->cabang))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('nama_event', 'like', $kata)
                    ->orWhere('tempat', 'like', $kata)
                    ->orWhere('penanggung_jawab', 'like', $kata));
            })
            ->orderBy('tanggal')
            ->paginate(9)
            ->withQueryString();

        return view('page.events', ['events' => $events, 'cabang' => Cabang::orderBy('nama')->pluck('nama')]);
    }

    public function eventShow(Event $event)
    {
        $lain = Event::where('id_event', '!=', $event->id_event)->orderBy('tanggal')->take(3)->get();

        return view('page.event-detail', compact('event', 'lain'));
    }
}
