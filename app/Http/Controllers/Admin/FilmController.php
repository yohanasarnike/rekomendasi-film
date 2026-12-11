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
            'platform' => 'required|string|max:255',
        ], [
            'judul_film.required' => 'Judul film wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'genre.required' => 'Pilih minimal satu genre film.',
            'genre.min' => 'Pilih minimal satu genre film.',
        ]);

        $posterPath = null;

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');

            $namaFile = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('poster'), $namaFile);

            $posterPath = $namaFile;
        }

        $film = Film::create([
            'judul_film' => $validated['judul_film'],
            'tahun_rilis' => $validated['tahun_rilis'],
            'rating' => $validated['rating'] ?? null,
            'durasi_film' => $validated['durasi_film'] ?? null,
            'sinopsis_film' => $validated['sinopsis_film'] ?? null,
            'poster' => $posterPath,
            'bahasa' => $validated['bahasa'] ?? null,
            'platform' => $validated['platform'],
        ]);

        $film->genres()->sync($validated['genre']);

        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil ditambahkan!');
    }

    // HALAMAN EDIT FILM
    public function edit($id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $film = Film::with('genres')->findOrFail($id);
        $genres = Genre::orderBy('nama_genre')->get();

        return view('admin.film.edit', compact('film', 'genres'));
    }

    // PROSES UPDATE FILM
    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'judul_film' => 'required|string|max:255',
            'tahun_rilis' => 'required|integer|min:1888|max:' . date('Y'),
            'rating' => 'required|numeric|min:0|max:10',
            'durasi_film' => 'required|integer|min:1',
            'sinopsis_film' => 'required|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bahasa' => 'required|string|max:100',
            'platform' => 'required|string|max:255',
            'genre' => 'required|array|min:1',
            'genre.*' => 'exists:genre,id_genre',
        ], [
            'judul_film.required' => 'Judul film wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'rating.required' => 'Rating film wajib diisi.',
            'durasi_film.required' => 'Durasi film wajib diisi.',
            'sinopsis_film.required' => 'Sinopsis film wajib diisi.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'bahasa.required' => 'Bahasa film wajib diisi.',
            'genre.required' => 'Pilih minimal satu genre film.',
            'genre.min' => 'Pilih minimal satu genre film.',
        ]);

        $posterPath = $film->poster;

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');

            $namaFile = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('poster'), $namaFile);

            // Hapus poster lama setelah poster baru berhasil diunggah
            if ($film->poster) {
                $posterLama = public_path('poster/' . basename($film->poster));

                if (file_exists($posterLama)) {
                    unlink($posterLama);
                }
            }

            $posterPath = $namaFile;
        }

        $film->update([
            'judul_film' => $validated['judul_film'],
            'tahun_rilis' => $validated['tahun_rilis'],
            'rating' => $validated['rating'],
            'durasi_film' => $validated['durasi_film'],
            'sinopsis_film' => $validated['sinopsis_film'],
            'poster' => $posterPath,
            'bahasa' => $validated['bahasa'],
            'platform' => $validated['platform'],
        ]);

        $film->genres()->sync($validated['genre']);

        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Data film berhasil diperbarui!');
    }

    // HAPUS FILM
    public function destroy($id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $film = Film::findOrFail($id);

        if ($film->poster) {
            $posterPath = public_path('poster/' . basename($film->poster));

            if (file_exists($posterPath)) {
                unlink($posterPath);
            }
        }

        $film->delete();

        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil dihapus!');
    }
}
