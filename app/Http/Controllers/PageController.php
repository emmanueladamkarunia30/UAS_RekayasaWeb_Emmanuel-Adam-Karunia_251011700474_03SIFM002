<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // katalog: tampilkan semua event (maks. 12), urut tanggal terdekat
        $akanDatang = Event::orderBy('tanggal')->take(12)->get();

        $stat = [
            'event' => Event::count(),
            'cabang' => Event::whereNotNull('cabang_olahraga')->distinct()->count('cabang_olahraga'),
            'tempat' => Event::distinct()->count('tempat'),
        ];

        return view('page.home', [
            'akanDatang' => $akanDatang,
            'stat' => $stat,
            'cabang' => Event::GAMBAR_CABANG,
        ]);
    }

    public function profil()
    {
        return view('page.profil', [
            'total' => Event::count(),
            'cabang' => Event::whereNotNull('cabang_olahraga')->distinct()->count('cabang_olahraga'),
        ]);
    }

    public function cabang()
    {
        $jumlah = Event::selectRaw('cabang_olahraga, COUNT(*) as total')
            ->groupBy('cabang_olahraga')->pluck('total', 'cabang_olahraga');

        return view('page.cabang', ['daftar' => Event::GAMBAR_CABANG, 'jumlah' => $jumlah]);
    }

    public function jadwal()
    {
        $perBulan = Event::orderBy('tanggal')->get()
            ->groupBy(fn ($e) => $e->tanggal->translatedFormat('F Y'));

        return view('page.jadwal', compact('perBulan'));
    }

    public function galeri(Request $request)
    {
        $galeri = Event::query()
            ->when($request->filled('cabang'), fn ($q) => $q->where('cabang_olahraga', $request->cabang))
            ->orderBy('tanggal')->get();

        return view('page.galeri', ['galeri' => $galeri, 'cabang' => Event::CABANG]);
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

        return view('page.events', ['events' => $events, 'cabang' => Event::CABANG]);
    }

    public function eventShow(Event $event)
    {
        $lain = Event::where('id_event', '!=', $event->id_event)->orderBy('tanggal')->take(3)->get();

        return view('page.event-detail', compact('event', 'lain'));
    }
}
