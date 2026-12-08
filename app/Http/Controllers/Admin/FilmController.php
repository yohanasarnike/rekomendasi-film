<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $films = Film::with('genres')
            ->when($request->search, function ($query, $search) {
                $query->where('judul_film', 'like', "%{$search}%");
            })
            ->orderByDesc('id_film')
            ->paginate(10)
            ->withQueryString();

        return view('admin.film.index', compact('films'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $genres = Genre::orderBy('nama_genre')->get();

        return view('admin.film.create', compact('genres'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul_film' => 'required|string|max:255',
            'tahun_rilis' => 'required|integer|min:1888|max:' . date('Y'),
            'rating' => 'nullable|numeric|min:0|max:10',
            'durasi_film' => 'nullable|integer|min:1',
            'sinopsis_film' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bahasa' => 'nullable|string|max:100',
            'genre' => 'required|array|min:1',
            'genre.*' => 'exists:genre,id_genre',
        ], [
            'judul_film.required' => 'Judul film wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'genre.required' => 'Pilih minimal satu genre film.',
            'genre.min' => 'Pilih minimal satu genre film.',
        ]);

        // Upload poster ke folder public/poster
        $posterPath = null;

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');

            $namaFile = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('poster'), $namaFile);

            $posterPath = $namaFile;
        }

        // Simpan data film
        $film = Film::create([
            'judul_film' => $validated['judul_film'],
            'tahun_rilis' => $validated['tahun_rilis'],
            'rating' => $validated['rating'] ?? null,
            'durasi_film' => $validated['durasi_film'] ?? null,
            'sinopsis_film' => $validated['sinopsis_film'] ?? null,
            'poster' => $posterPath,
            'bahasa' => $validated['bahasa'] ?? null,
        ]);

        // Simpan genre film
        $film->genres()->sync($validated['genre']);

        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil ditambahkan!');
    }
}
