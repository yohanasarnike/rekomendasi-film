<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FavoritFilm;
use App\Models\Film;

class FilmFavoritController extends Controller
{
    // Menambahkan film ke favorit
    public function store($id_film)
    {
        $film = Film::findOrFail($id_film);

        FavoritFilm::firstOrCreate([
            'id_pengguna' => auth()->id(),
            'id_film' => $film->id_film
        ]);

        return back()->with('success', 'Film berhasil ditambahkan ke favorit!');
    }

    // Menghapus film dari favorit
    public function destroy($id_film)
    {
        FavoritFilm::where('id_pengguna', auth()->id())
            ->where('id_film', $id_film)
            ->delete();

        return back()->with('success', 'Film berhasil dihapus dari favorit!');
    }
}