<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Cabang;
use App\Models\Event;
use App\Models\Galeri;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlah' => [
                'Event' => Event::count(),
                'Cabang Olahraga' => Cabang::count(),
                'Berita' => Berita::count(),
                'Galeri' => Galeri::count(),
                'User' => User::count(),
            ],
            'terbaru' => Event::latest('id_event')->take(5)->get(),
        ]);
    }
}
