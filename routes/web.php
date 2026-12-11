<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PreferensiController;
use App\Http\Controllers\FilmFavoritController;
use App\Models\Pengguna;
use App\Models\Film;
use App\Models\Genre;
use App\Models\Preferensi;


use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\PenggunaController;

// HALAMAN AWAL
// Route::get('/', function () {
//     return view('welcome');
// });


// REGISTER PENGGUNA
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');


// LOGIN PENGGUNA
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');


// LOGIN ADMIN
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'loginAdmin'])
    ->name('admin.login.post');


// ROUTE SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // KELOLA DATA FILM ADMIN
    Route::get('/admin/film', [FilmController::class, 'index'])
        ->name('admin.film.index');

    Route::get('/admin/film/tambah', [FilmController::class, 'create'])
        ->name('admin.film.create');

    Route::post('/admin/film', [FilmController::class, 'store'])
        ->name('admin.film.store');

    Route::get('/admin/film/{id}/edit', [FilmController::class, 'edit'])
        ->name('admin.film.edit');

    Route::put('/admin/film/{id}', [FilmController::class, 'update'])
        ->name('admin.film.update');

    Route::delete('/admin/film/{id}', [FilmController::class, 'destroy'])
        ->name('admin.film.destroy');

    // KELOLA DATA PELANGGAN
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])
        ->name('admin.pengguna.index');

    Route::delete('/admin/pengguna/{id}', [PenggunaController::class, 'destroy'])
        ->name('admin.pengguna.destroy');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // DASHBOARD UTAMA
    Route::get('/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    })->name('dashboard');


    // REKOMENDASI FILM
    Route::get('/dashboard/rekomendasi', [RekomendasiController::class, 'index'])
        ->name('dashboard.rekomendasi');


    // PREFERENSI PENGGUNA
    Route::get('/preferensi', [PreferensiController::class, 'index'])
        ->name('preferensi.index');

    Route::post('/preferensi', [PreferensiController::class, 'store'])
        ->name('preferensi.store');


    // DASHBOARD PENGGUNA
    Route::get('/user/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();

        abort_unless($user->isPengguna(), 403);

        return redirect()->route('preferensi.index');
    })->name('user.dashboard');


    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();

        abort_unless($user->isAdmin(), 403);

        // DATA STATISTIK
        $totalFilm = Film::count();

        $totalGenre = Genre::count();

        $totalPengguna = Pengguna::where('role', 'pengguna')->count();

        $totalPreferensi = Preferensi::count();


        // 5 FILM TERBARU
        $filmTerbaru = Film::orderByDesc('id_film')
            ->take(5)
            ->get();


        // 5 PENGGUNA TERBARU
        $penggunaTerbaru = Pengguna::where('role', 'pengguna')
            ->orderByDesc('id_pengguna')
            ->take(5)
            ->get();


        // TAMPILKAN DASHBOARD ADMIN
        return view('admin.dashboard', compact(
            'user',
            'totalFilm',
            'totalGenre',
            'totalPengguna',
            'totalPreferensi',
            'filmTerbaru',
            'penggunaTerbaru'
        ));

    })->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {

    Route::post(
        '/film/{id_film}/favorit',
        [FilmFavoritController::class, 'store']
    )->name('favorit.store');

    Route::delete(
        '/film/{id_film}/favorit',
        [FilmFavoritController::class, 'destroy']
    )->name('favorit.destroy');

});

Route::get('/', function () {
    return view('landing');
})->name('landing');

