<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PreferensiController;
use App\Models\Pengguna;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();
        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    })->name('dashboard');


    Route::get('/dashboard/rekomendasi', [RekomendasiController::class, 'index'])
        ->name('dashboard.rekomendasi');
    Route::get('/preferensi', [PreferensiController::class, 'index'])->name('preferensi.index');
    Route::post('/preferensi', [PreferensiController::class, 'store'])->name('preferensi.store');

    Route::get('/user/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();
        return 'Login Pengguna Berhasil: ' . e($user->nama) . ' (' . e($user->role) . ') '
            . '<form method="POST" action="' . route('logout') . '">' . csrf_field()
            . '<button type="submit">Logout</button></form>';
    })->name('user.dashboard');

    Route::get('/admin/dashboard', function () {
        /** @var Pengguna $user */
        $user = Auth::user();
        return 'Login Admin Berhasil: ' . e($user->nama) . ' (' . e($user->role) . ') '
            . '<form method="POST" action="' . route('logout') . '">' . csrf_field()
            . '<button type="submit">Logout</button></form>';
    })->name('admin.dashboard');
});
