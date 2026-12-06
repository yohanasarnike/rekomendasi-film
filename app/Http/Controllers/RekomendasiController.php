<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\HasilRekomendasi;
use App\Models\Preferensi;
use Illuminate\Support\Facades\Auth;

class RekomendasiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $preferensi = Preferensi::where('id_pengguna', $userId)
            ->orderByDesc('id_preferensi')
            ->first();

        if (!$preferensi) {
            return redirect()->route('preferensi.index')
                ->with('success', 'Silakan pilih preferensi film terlebih dahulu.');
        }

        $preferredGenres = is_array($preferensi->genre_preferensi)
            ? $preferensi->genre_preferensi
            : (json_decode($preferensi->genre_preferensi, true) ?? []);

        // 1. Knowledge-Based Filtering (ketat sesuai preferensi + genre)
        $query = Film::with('genres')
            ->whereBetween('tahun_rilis', [$preferensi->min_tahun, $preferensi->max_tahun])
            ->where('rating', '>=', $preferensi->min_rating)
            ->where('durasi_film', '<=', $preferensi->max_durasi);

        if (!empty($preferensi->bahasa_preferensi) && strtolower($preferensi->bahasa_preferensi) !== 'semua') {
            $query->where('bahasa', $preferensi->bahasa_preferensi);
        }

        if (!empty($preferredGenres)) {
            $query->whereHas('genres', function ($q) use ($preferredGenres) {
                $q->whereIn('nama_genre', $preferredGenres);
            });
        }

        $kandidatFilm = $query->get();

        // Jika tidak ada yang cocok, kosongkan hasil rekomendasi tanpa fallback semua film
        if ($kandidatFilm->isEmpty()) {
            HasilRekomendasi::where('id_preferensi', $preferensi->id_preferensi)->delete();

            return view('pengguna.dashboard', [
                'preferensi'      => $preferensi,
                'preferredGenres' => $preferredGenres,
                'rekomendasi'     => collect(),
                'isFallback'      => false,
            ]);
        }

        $isFallback = false;

        // Siapkan query teks untuk TF-IDF & Cosine Similarity
        $bahasaQuery = (!empty($preferensi->bahasa_preferensi) && strtolower($preferensi->bahasa_preferensi) !== 'semua')
            ? $preferensi->bahasa_preferensi
            : '';
        $queryText = strtolower(trim(implode(' ', $preferredGenres) . ' ' . $bahasaQuery));
        $queryTokens = $this->tokenize($queryText);

        // Bangun dokumen sinopsis tiap film
        $docsTokens = [];
        foreach ($kandidatFilm as $film) {
            $filmGenresText = $film->genres->pluck('nama_genre')->implode(' ');
            $docText = strtolower($film->judul_film . ' ' . $filmGenresText . ' ' . $film->bahasa . ' ' . $film->sinopsis_film);
            $docsTokens[$film->id_film] = $this->tokenize($docText);
        }

        // Hitung IDF dari seluruh kandidat film + query
        $idf = $this->computeIdf($docsTokens, $queryTokens);
        $queryTfIdf = $this->computeTfIdf($queryTokens, $idf);

        // 2 & 3. Hitung Jaccard (Genre) + Cosine (TF-IDF Sinopsis) + Skor Akhir
        $scored = [];
        $setUserGenres = array_map('strtolower', $preferredGenres);

        foreach ($kandidatFilm as $film) {
            $setFilmGenres = $film->genres->pluck('nama_genre')->map(fn($g) => strtolower($g))->toArray();

            $jaccard = $this->jaccardSimilarity($setUserGenres, $setFilmGenres);
            $docTfIdf = $this->computeTfIdf($docsTokens[$film->id_film] ?? [], $idf);
            $cosine = $this->cosineSimilarity($queryTfIdf, $docTfIdf);

            $finalScore = round((0.6 * $jaccard) + (0.4 * $cosine), 4);

            $scored[] = [
                'film'          => $film,
                'jaccard_score' => round($jaccard, 4),
                'cosine_score'  => round($cosine, 4),
                'final_score'   => $finalScore,
            ];
        }

        // Urutkan dari skor tertinggi ke terendah
        usort($scored, function ($a, $b) {
            if ($b['final_score'] <=> $a['final_score']) {
                return $b['final_score'] <=> $a['final_score'];
            }
            return $b['film']->rating <=> $a['film']->rating;
        });

        // Simpan hasil ke tabel `hasil_rekomendasi` untuk id_preferensi aktif
        HasilRekomendasi::where('id_preferensi', $preferensi->id_preferensi)->delete();

        $rank = 1;
        foreach ($scored as $item) {
            HasilRekomendasi::create([
                'id_preferensi' => $preferensi->id_preferensi,
                'id_film'       => $item['film']->id_film,
                'jaccard_score' => $item['jaccard_score'],
                'cosine_score'  => $item['cosine_score'],
                'final_score'   => $item['final_score'],
                'rank_position' => $rank++,
            ]);
        }

        $rekomendasi = HasilRekomendasi::with('film.genres')
            ->where('id_preferensi', $preferensi->id_preferensi)
            ->orderBy('rank_position')
            ->get();

        return view('pengguna.dashboard', compact('preferensi', 'preferredGenres', 'rekomendasi', 'isFallback'));
    }

    private function tokenize(string $text): array
    {
        $clean = preg_replace('/[^a-z0-9\s]/', ' ', strtolower($text));
        $parts = preg_split('/\s+/', trim((string) $clean));
        return array_values(array_filter($parts, fn($w) => strlen($w) > 1));
    }

    private function jaccardSimilarity(array $setA, array $setB): float
    {
        $a = array_unique($setA);
        $b = array_unique($setB);

        if (empty($a) && empty($b)) {
            return 0.0;
        }

        $intersection = array_intersect($a, $b);
        $union = array_unique(array_merge($a, $b));

        return count($union) > 0 ? count($intersection) / count($union) : 0.0;
    }

    private function computeIdf(array $docsTokens, array $queryTokens): array
    {
        $allDocs = $docsTokens;
        $allDocs[] = $queryTokens;

        $totalDocs = count($allDocs);
        $df = [];

        foreach ($allDocs as $tokens) {
            foreach (array_unique($tokens) as $term) {
                $df[$term] = ($df[$term] ?? 0) + 1;
            }
        }

        $idf = [];
        foreach ($df as $term => $count) {
            $idf[$term] = log(($totalDocs + 1) / ($count + 1)) + 1;
        }

        return $idf;
    }

    private function computeTfIdf(array $tokens, array $idf): array
    {
        if (empty($tokens)) {
            return [];
        }

        $tfCounts = array_count_values($tokens);
        $totalTerms = count($tokens);
        $weights = [];

        foreach ($tfCounts as $term => $count) {
            $tf = $count / $totalTerms;
            $weights[$term] = $tf * ($idf[$term] ?? 1.0);
        }

        return $weights;
    }

    private function cosineSimilarity(array $vecA, array $vecB): float
    {
        if (empty($vecA) || empty($vecB)) {
            return 0.0;
        }

        $dotProduct = 0.0;
        foreach ($vecA as $term => $weightA) {
            if (isset($vecB[$term])) {
                $dotProduct += $weightA * $vecB[$term];
            }
        }

        $normA = 0.0;
        foreach ($vecA as $w) {
            $normA += $w * $w;
        }

        $normB = 0.0;
        foreach ($vecB as $w) {
            $normB += $w * $w;
        }

        $denominator = sqrt($normA) * sqrt($normB);
        return $denominator > 0 ? $dotProduct / $denominator : 0.0;
    }
}