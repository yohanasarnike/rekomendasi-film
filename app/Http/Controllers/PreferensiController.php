<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Preferensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreferensiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $preferensi = Preferensi::where('id_pengguna', $userId)
            ->orderByDesc('id_preferensi')
            ->first();

        $genres = Genre::orderBy('nama_genre')->get();

        // Ambil bahasa unik dari tabel film
        $bahasaList = Film::whereNotNull('bahasa')
            ->where('bahasa', '!=', '')
            ->distinct()
            ->orderBy('bahasa')
            ->pluck('bahasa');

        $selectedGenres = [];
        if ($preferensi) {
            $decoded = $preferensi->genre_preferensi;
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            $selectedGenres = is_array($decoded) ? $decoded : [];
        }

        return view('preferensi.index', compact('preferensi', 'genres', 'bahasaList', 'selectedGenres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'genre_preferensi'   => ['required', 'array', 'min:1'],
            'genre_preferensi.*' => ['string'],
            'min_tahun'          => ['required', 'integer', 'min:1900', 'max:2026'],
            'max_tahun'          => ['required', 'integer', 'min:1900', 'max:2026', 'gte:min_tahun'],
            'min_rating'         => ['required', 'numeric', 'min:0', 'max:10'],
            'bahasa_preferensi'  => ['required', 'string', 'max:100'],
            'max_durasi'         => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        Preferensi::create([
            'id_pengguna'       => Auth::id(),
            'genre_preferensi'  => json_encode($validated['genre_preferensi']),
            'min_tahun'         => $validated['min_tahun'],
            'max_tahun'         => $validated['max_tahun'],
            'min_rating'        => $validated['min_rating'],
            'bahasa_preferensi' => $validated['bahasa_preferensi'],
            'max_durasi'        => $validated['max_durasi'],
        ]);

        return redirect()->route('dashboard.rekomendasi')
            ->with('success', 'Preferensi tersimpan! Berikut hasil rekomendasi berdasarkan kemiripan.');
    }
}