<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\CabangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN DEPAN (PUBLIK, tanpa login) =====
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/cabang', [PageController::class, 'cabang'])->name('cabang');
Route::get('/event', [PageController::class, 'events'])->name('events');
Route::get('/event/{event}', [PageController::class, 'eventShow'])->name('events.show');
Route::get('/jadwal', [PageController::class, 'jadwal'])->name('jadwal');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{berita}', [PageController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

// ===== LOGIN / LOGOUT (manual memakai Session Laravel) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== BACKEND (wajib login) =====
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Data Event (Export PDF didaftarkan sebelum resource agar tidak tertangkap {event})
    Route::get('/events/pdf', [EventController::class, 'pdf'])->name('events.pdf');
    Route::resource('events', EventController::class);

    // Profil (satu data, hanya form edit)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Menu tambahan
    Route::resource('cabang', CabangController::class)->except('show')->parameters(['cabang' => 'cabang']);
    Route::resource('berita', BeritaController::class)->except('show')->parameters(['berita' => 'berita']);
    Route::resource('galeri', GaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);
    Route::resource('users', UserController::class)->except('show')->parameters(['users' => 'user']);
});
