<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => Event::count(),
            'mendatang' => Event::whereDate('tanggal', '>=', today())->count(),
            'selesai' => Event::whereDate('tanggal', '<', today())->count(),
            'terbaru' => Event::latest('id_event')->take(5)->get(),
        ]);
    }
}
