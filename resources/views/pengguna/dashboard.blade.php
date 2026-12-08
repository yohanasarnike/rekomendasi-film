<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rekomendasi Film - CineHybrid</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #141414;
            color: #ffffff;
            min-height: 100vh;
        }

        .navbar-dark-custom {
            background-color: #181818;
            border-bottom: 1px solid #2b2b2b;
        }

        .pref-summary {
            background-color: #1d1b1e;
            border: 1px solid #2f2c30;
            border-radius: 14px;
        }



        .movie-card {
            background-color: #1d1b1e;
            border: 1px solid #2f2c30;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .movie-card:hover {
            transform: translateY(-4px);
            border-color: rgba(229, 9, 20, 0.65);
        }

        .movie-poster-wrap {
            width: 100%;
            aspect-ratio: 17 / 25;
            flex-shrink: 0;
            background-color: #121114;
            overflow: hidden;
            position: relative;
        }

        .favorite-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: 0.2s;
        }

        .favorite-btn:hover {
            transform: scale(1.1);
            color: #e50914;
        }

        .favorite-btn.active {
            color: #e50914;
        }

        .movie-poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
            display: block;
        }

        .rank-badge {
            background-color: #e50914;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .movie-synopsis {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .score-pill {
            background-color: #272429;
            border: 1px solid #3a353d;
            border-radius: 8px;
            padding: 6px 8px;
            font-size: 0.75rem;
        }

        .btn-red {
            background-color: #e50914;
            border: none;
            color: #ffffff;
            font-weight: 500;
        }

        .btn-red:hover {
            background-color: #b20710;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark navbar-dark-custom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ route('dashboard.rekomendasi') }}">
                <i class="fa-solid fa-clapperboard me-2"></i>Rekomendasi Film
            </a>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <span class="small text-secondary d-none d-sm-inline">
                    <strong class="text-white">{{ Auth::user()->nama }}</strong>
                </span>
                <a href="{{ route('preferensi.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-sliders me-1"></i> Ubah Preferensi
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($isFallback)
            <div class="alert alert-warning small" role="alert">
                <i class="fa-solid fa-circle-info me-1"></i>
                Tidak ada film yang memenuhi seluruh filter secara ketat, sehingga sistem menampilkan peringkat
                kemiripan dari seluruh katalog film yang tersedia.
            </div>
        @endif

        <!-- Ringkasan Preferensi Aktif -->
        <div class="pref-summary p-3 p-md-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h6 class="fw-semibold text-danger mb-0">
                    <i class="fa-solid fa-filter me-1"></i> Preferensi Aktif
                </h6>
                <span class="badge bg-secondary">Preferensi #{{ $preferensi->id_preferensi }}</span>
            </div>
            <div class="row g-2 small text-secondary">
                <div class="col-md-4">
                    <strong class="text-light">Genre:</strong> {{ implode(', ', $preferredGenres) }}
                </div>
                <div class="col-md-3">
                    <strong class="text-light">Tahun:</strong> {{ $preferensi->min_tahun }} -
                    {{ $preferensi->max_tahun }}
                </div>
                <div class="col-md-2">
                    <strong class="text-light">Min Rating:</strong> {{ $preferensi->min_rating }}
                </div>
                <div class="col-md-3">
                    <strong class="text-light">Bahasa & Durasi:</strong> {{ $preferensi->bahasa_preferensi }} / ≤
                    {{ $preferensi->max_durasi }}m
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Rekomendasi Film Untukmu</h4>
            <span class="text-secondary small">{{ $rekomendasi->count() }} film diurutkan berdasarkan skor</span>
        </div>

        @if ($rekomendasi->isEmpty())
            <div class="text-center py-5 text-secondary">
                Belum ada data film di database. Tambahkan data film terlebih dahulu.
            </div>
        @else
            <div class="row g-4">
                @foreach ($rekomendasi as $item)
                    @php
                        $film = $item->film;
                        $posterUrl =
                            !empty($film->poster) && file_exists(public_path('poster/' . $film->poster))
                                ? asset('poster/' . rawurlencode($film->poster))
                                : asset('poster/default.jpg');
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="movie-card shadow-sm">

                            <div class="movie-poster-wrap">
                                <img src="{{ $posterUrl }}" alt="{{ $film->judul_film }}" class="movie-poster">
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <span class="rank-badge">#{{ $item->rank_position }} Match</span>
                                    <span class="small text-warning fw-semibold">
                                        <i
                                            class="fa-solid fa-star me-1"></i>{{ number_format((float) $film->rating, 1) }}
                                    </span>
                                </div>

                                <h5 class="fw-bold mb-1">{{ $film->judul_film }}</h5>
                                <div class="small text-secondary mb-2">
                                    {{ $film->tahun_rilis }} • {{ $film->bahasa }} • {{ $film->durasi_film }} mnt
                                </div>

                                @if ($film->genres->isNotEmpty())
                                    <div class="mb-2 d-flex flex-wrap gap-1">
                                        @foreach ($film->genres as $g)
                                            <span class="badge bg-dark border border-secondary text-light fw-normal">
                                                {{ $g->nama_genre }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <p class="small text-secondary mb-3 movie-synopsis">
                                    {{ \Illuminate\Support\Str::limit($film->sinopsis_film, 120) }}
                                </p>

                                <div class="row g-2 text-center mt-auto">
                                    <div class="col-4">
                                        <div class="score-pill">
                                            <div class="text-secondary">Jaccard</div>
                                            <div class="fw-semibold text-info">
                                                {{ number_format($item->jaccard_score * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="score-pill">
                                            <div class="text-secondary">Cosine</div>
                                            <div class="fw-semibold text-warning">
                                                {{ number_format($item->cosine_score * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="score-pill">
                                            <div class="text-secondary">Final</div>
                                            <div class="fw-bold text-danger">
                                                {{ number_format($item->final_score * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
