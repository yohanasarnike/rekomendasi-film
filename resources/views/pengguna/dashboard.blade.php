<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rekomendasi Film - CineHybrid</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #141414;
            color: #ffffff;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar-dark-custom {
            background-color: #181818;
            border-bottom: 1px solid #2b2b2b;
            padding: 13px 0;
        }

        .navbar-brand {
            font-size: 22px;
            letter-spacing: -.6px;
        }

        .navbar-brand i {
            font-size: 21px;
        }

        /* BUTTON */
        .btn-red {
            background-color: #e50914;
            border: none;
            color: #ffffff;
            font-weight: 500;
            transition: .3s;
        }

        .btn-red:hover {
            background-color: #b20710;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            border-color: #e50914;
            color: #e50914;
        }

        .btn-outline-danger:hover {
            background-color: #e50914;
            border-color: #e50914;
            color: white;
        }

        /* PREFERENSI */
        .pref-summary {
            background: linear-gradient(135deg, #211c20, #191719);
            border: 1px solid #332b30;
            border-radius: 14px;
            transition: .3s;
        }

        .pref-summary:hover {
            border-color: rgba(229, 9, 20, .5);
        }

        .pref-title {
            color: #f52b35;
            font-weight: 600;
        }

        .pref-value {
            color: #aaa;
            line-height: 1.7;
        }

        /* HEADER REKOMENDASI */
        .recommendation-title {
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -.6px;
        }

        .recommendation-subtitle {
            color: #858585;
            font-size: 13px;
        }

        /* SEARCH */
        .search-box {
            position: relative;
            width: 100%;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #888;
        }

        .search-input,
        .sort-select {
            background-color: #1d1b1e;
            border: 1px solid #353035;
            color: white;
            border-radius: 9px;
            min-height: 45px;
        }

        .search-input {
            padding-left: 43px;
        }

        .search-input:focus,
        .sort-select:focus {
            background-color: #1d1b1e;
            color: white;
            border-color: #e50914;
            box-shadow: 0 0 0 .2rem rgba(229, 9, 20, .12);
        }

        .search-input::placeholder {
            color: #777;
        }

        .sort-select option {
            background-color: #1d1b1e;
            color: white;
        }

        /* MOVIE CARD */
        .movie-card {
            background-color: #1d1b1e;
            border: 1px solid #302c31;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform .35s ease, border-color .35s ease, box-shadow .35s ease;
            animation: cardEnter .65s ease both;
        }

        .movie-card:hover {
            transform: translateY(-7px);
            border-color: rgba(229, 9, 20, .7);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .3);
        }

        .movie-poster-wrap {
            width: 100%;
            aspect-ratio: 17 / 25;
            flex-shrink: 0;
            background-color: #121114;
            overflow: hidden;
            position: relative;
        }

        .movie-poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
            display: block;
            transition: transform .6s ease;
        }

        .movie-card:hover .movie-poster {
            transform: scale(1.045);
        }

        .poster-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .75), transparent 40%);
            pointer-events: none;
        }

        .favorite-btn:hover {
            transform: scale(1.12);
            color: #ff3441;
            border-color: #e50914;
        }

        .favorite-btn.active {
            color: #ff3441;
            border-color: #e50914;
        }

        .rank-badge {
            background: #e50914;
            color: white;
            font-weight: 700;
            font-size: .75rem;
            padding: 5px 11px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .match-label {
            color: #aaa;
            font-size: 11px;
        }

        .movie-title {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 6px;
        }

        .movie-meta {
            color: #929292;
            font-size: 12px;
            line-height: 1.8;
        }

        .movie-rating {
            color: #ffc107;
            font-size: 13px;
            font-weight: 600;
        }

        .genre-badge {
            background: #292529;
            border: 1px solid #3b353b;
            color: #ddd;
            font-size: 10px;
            font-weight: 400;
            padding: 5px 9px;
        }

        .movie-synopsis {
            color: #999;
            font-size: 12px;
            line-height: 1.8;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* SCORE */
        .score-container {
            background: #171518;
            border: 1px solid #302c31;
            border-radius: 10px;
            padding: 10px 5px;
            height: 100%;
            text-align: center;
        }

        .score-label {
            color: #888;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .score-value {
            font-size: 14px;
            font-weight: 700;
        }

        .score-final {
            color: #f52b35;
        }

        .score-jaccard {
            color: #45c8e8;
        }

        .score-cosine {
            color: #ffc107;
        }

        /* MATCH PROGRESS */
        .match-progress {
            height: 5px;
            background: #383338;
            border-radius: 20px;
            overflow: hidden;
        }

        .match-progress .progress-bar {
            background: linear-gradient(90deg, #a80710, #f52b35);
            border-radius: 20px;
        }

        /* MODAL */
        .movie-modal .modal-content {
            background: #1d1b1e;
            color: white;
            border: 1px solid #393339;
            border-radius: 15px;
        }

        .movie-modal .modal-header {
            border-bottom: 1px solid #393339;
        }

        .movie-modal .modal-footer {
            border-top: 1px solid #393339;
        }

        .movie-poster-wrap {
            width: 100%;
            aspect-ratio: 17 / 25;
            flex-shrink: 0;
            background-color: #121114;
            overflow: hidden;
            position: relative;
        }

        .modal-poster {
            width: 100%;
            aspect-ratio: 17/25 object-position: center;
            border-radius: 10px;
            background: #111;
            display: block;

        }

        .detail-label {
            color: #999;
            font-size: 12px;
        }

        .detail-value {
            color: white;
            font-size: 13px;
        }

        .reason-box {
            background: #262126;
            border: 1px solid #393139;
            border-radius: 10px;
            padding: 14px;
        }

        /* EMPTY STATE */
        .empty-state {
            background: #1d1b1e;
            border: 1px solid #302c31;
            border-radius: 14px;
            padding: 55px 20px;
        }

        .empty-state i {
            font-size: 42px;
            color: #e50914;
            margin-bottom: 18px;
        }

        /* ANIMATION */
        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn .7s ease both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 17px;
            }

            .recommendation-title {
                font-size: 21px;
            }

            .movie-title {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .navbar-dark-custom {
                padding: 10px 0;
            }

            .navbar-brand {
                font-size: 15px;
            }

            .navbar .btn {
                font-size: 11px;
                padding: 7px 9px;
            }

            .recommendation-title {
                font-size: 19px;
            }

            .pref-summary {
                padding: 16px !important;
            }
        }

        /* TAMBAHAN DESAIN PREFERENSI AKTIF */
        .pref-summary {
            padding: 22px !important;
            border-radius: 12px;
            background: linear-gradient(135deg, #211c20, #191719);
        }

        /* Susunan informasi preferensi */
        .pref-summary>.row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin: 0;
        }

        .pref-summary>.row>div {
            width: auto;
            max-width: none;
            padding: 0;
        }

        /* Kotak setiap informasi */
        .pref-summary .pref-value {
            height: 100%;
            min-height: 58px;
            padding: 9px 11px;
            background: #252225;
            border: 1px solid #383138;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 7px;
            font-size: 11px;
            transition: .3s ease;
        }

        .pref-summary .pref-value:hover {
            border-color: rgba(229, 9, 20, .6);
            transform: translateY(-3px);
        }

        /* Label informasi */
        .pref-summary .pref-value strong {
            font-size: 9px;
            color: #999 !important;
            font-weight: 500;
        }

        /* Nilai preferensi */
        .pref-summary .pref-value {
            color: #fff;
            font-weight: 600;
        }

        /* Ikon */
        .pref-summary .pref-value i {
            color: #f52b35 !important;
            font-size: 10px;
        }

        .pref-summary h6 {
            font-size: 13px;
        }

        .pref-summary .badge {
            font-size: 10px;
            padding: 4px 7px;
        }

        .pref-summary .btn-outline-light {
            font-size: 11px;
            padding: 5px 9px;
        }

        @media (max-width: 480px) {
            .pref-summary {
                padding: 12px !important;
            }

            .pref-summary .pref-value {
                min-height: 54px;
                padding: 8px;
                font-size: 10px;
            }
        }

        /* Tombol ubah preferensi */
        .pref-summary .btn-outline-light {
            border-radius: 8px;
            padding: 8px 13px;
            transition: .3s ease;
        }

        .pref-summary .btn-outline-light:hover {
            background: #e50914;
            border-color: #e50914;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .pref-summary>.row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* HP */
        @media (max-width: 480px) {
            .pref-summary {
                padding: 16px !important;
            }

            .pref-summary>.row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .pref-summary .pref-value {
                padding: 11px;
                font-size: 11px;
                min-height: 70px;
            }
        }


        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* PLATFORM STREAMING */
        .platform-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .platform-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            background: #292529;
            border: 1px solid #403840;
            border-radius: 8px;
            color: #fff;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: .3s ease;
        }

        .platform-badge:hover {
            background: #e50914;
            border-color: #e50914;
            color: #fff;
            transform: translateY(-2px);
        }

        .platform-empty {
            color: #888;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark navbar-dark-custom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ route('dashboard.rekomendasi') }}">
                <i></i>Dashboard
            </a>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <span class="small text-secondary d-none d-sm-inline">
                    <strong class="text-white">{{ Auth::user()->nama }}</strong>
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1 d-none d-sm-inline"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- FALLBACK MESSAGE -->
        @if ($isFallback)
            <div class="alert alert-warning small" role="alert">
                <i class="fa-solid fa-circle-info me-1"></i>
                Tidak ada film yang memenuhi seluruh filter secara ketat, sehingga sistem menampilkan peringkat
                kemiripan dari seluruh katalog film yang tersedia.
            </div>
        @endif

        <!-- PREFERENSI AKTIF -->
        <div class="pref-summary p-3 p-md-4 mb-4 fade-in">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="pref-title mb-0">
                    <i class="fa-solid fa-sliders me-2"></i>Preferensi Aktif
                </h6>
                <a href="{{ route('preferensi.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-sliders me-1"></i>
                    <span class="d-none d-sm-inline">Ubah Preferensi</span>
                    <span class="d-sm-none">Preferensi</span>
                </a>
            </div>

            <div class="row g-3 small">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="pref-value">
                        <strong class="text-light">
                            <i class="fa-solid fa-film text-danger me-1"></i>Genre:
                        </strong>
                        {{ implode(', ', $preferredGenres) }}
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="pref-value">
                        <strong class="text-light">
                            <i class="fa-regular fa-calendar text-danger me-1"></i>Tahun:
                        </strong>
                        {{ $preferensi->min_tahun }} - {{ $preferensi->max_tahun }}
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <div class="pref-value">
                        <strong class="text-light">
                            <i class="fa-solid fa-star text-danger me-1"></i>Min Rating:
                        </strong>
                        {{ $preferensi->min_rating }}
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="pref-value">
                        <strong class="text-light">
                            <i class="fa-solid fa-language text-danger me-1"></i>Bahasa & Durasi:
                        </strong>
                        {{ $preferensi->bahasa_preferensi }} / ≤ {{ $preferensi->max_durasi }}m
                    </div>
                </div>
            </div>
        </div>

        <!-- JUDUL REKOMENDASI -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 fade-in">
            <div>
                <h4 class="recommendation-title mb-1">
                    Rekomendasi Film Untukmu
                </h4>
            </div>

            <span class="text-secondary small">
                <i class="fa-solid fa-film me-1"></i>
                <span id="movieCount">{{ $rekomendasi->count() }}</span> film tersedia
            </span>
        </div>

        @if ($rekomendasi->isEmpty())

            <!-- EMPTY DATABASE -->
            <div class="empty-state text-center">
                <i class="fa-solid fa-film"></i>
                <h5 class="fw-bold text-white">Belum Ada Rekomendasi Film</h5>
            </div>
        @else
            <!-- SEARCH DAN SORT -->
            <div class="row g-3 mb-4 fade-in">

                <div class="col-12 col-md-7">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="movieSearch" class="form-control search-input"
                            placeholder="Cari judul film..." autocomplete="off">
                    </div>
                </div>

                <div class="col-12 col-md-5">
                    <select id="sortMovies" class="form-select sort-select">
                        <option value="rank">Urutan rekomendasi</option>
                        <option value="score">Skor kecocokan tertinggi</option>
                        <option value="rating">Rating tertinggi</option>
                        <option value="year">Tahun terbaru</option>
                    </select>
                </div>

            </div>

            <!-- CARD FILM -->
            <div class="row g-4" id="movieGrid">

                @foreach ($rekomendasi as $item)
                    @php
                        $film = $item->film;

                        $posterUrl =
                            !empty($film->poster) && file_exists(public_path('poster/' . $film->poster))
                                ? asset('poster/' . rawurlencode($film->poster))
                                : asset('poster/default.jpg');

                        $jaccard = (float) $item->jaccard_score * 100;
                        $cosine = (float) $item->cosine_score * 100;
                        $finalScore = (float) $item->final_score * 100;
                        $genres = $film->genres->pluck('nama_genre')->implode(', ');
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4 movie-item" data-title="{{ strtolower($film->judul_film) }}"
                        data-score="{{ $finalScore }}" data-rating="{{ (float) $film->rating }}"
                        data-year="{{ (int) $film->tahun_rilis }}" data-rank="{{ (int) $item->rank_position }}">

                        <div class="movie-card shadow-sm">

                            <!-- POSTER -->
                            <div class="movie-poster-wrap">

                                <img src="{{ $posterUrl }}" alt="{{ $film->judul_film }}" class="movie-poster"
                                    loading="lazy">

                                <div class="poster-overlay"></div>
                            </div>

                            <!-- MOVIE CONTENT -->
                            <div class="p-3 d-flex flex-column flex-grow-1">

                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="rank-badge">
                                        #{{ $item->rank_position }} Match
                                    </span>

                                    <span class="movie-rating">
                                        <i class="fa-solid fa-star me-1"></i>
                                        {{ number_format((float) $film->rating, 1) }}
                                    </span>
                                </div>

                                <h5 class="movie-title">
                                    {{ $film->judul_film }}
                                </h5>

                                <div class="movie-meta mb-2">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    {{ $film->tahun_rilis }}

                                    <span class="mx-1">•</span>

                                    <i class="fa-regular fa-clock me-1"></i>
                                    {{ $film->durasi_film }} menit

                                    <span class="mx-1">•</span>

                                    {{ $film->bahasa }}
                                </div>

                                <!-- GENRE -->
                                @if ($film->genres->isNotEmpty())
                                    <div class="mb-3 d-flex flex-wrap gap-1">
                                        @foreach ($film->genres as $g)
                                            <span class="badge genre-badge">
                                                {{ $g->nama_genre }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- SYNOPSIS -->
                                <p class="movie-synopsis mb-3">
                                    {{ $film->sinopsis_film }}
                                </p>

                                <!-- DETAIL BUTTON -->
                                <button type="button" class="btn btn-red w-100 detail-btn" data-bs-toggle="modal"
                                    data-bs-target="#movieDetailModal" data-title="{{ $film->judul_film }}"
                                    data-year="{{ $film->tahun_rilis }}" data-language="{{ $film->bahasa }}"
                                    data-duration="{{ $film->durasi_film }}"
                                    data-rating="{{ number_format((float) $film->rating, 1) }}"
                                    data-poster="{{ $posterUrl }}" data-genres="{{ $genres }}"
                                    data-synopsis="{{ $film->sinopsis_film }}"
                                    data-platforms="{{ $film->platform ?? '' }}"
                                    data-jaccard="{{ number_format($jaccard, 1) }}"
                                    data-cosine="{{ number_format($cosine, 1) }}"
                                    data-final="{{ number_format($finalScore, 1) }}">

                                    <i class="fa-solid fa-circle-info me-2"></i>
                                    Detail Film
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- SEARCH EMPTY STATE -->
            <div id="searchEmpty" class="empty-state text-center mt-3" style="display:none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h5 class="fw-bold text-white">Film Tidak Ditemukan</h5>
                <p class="text-secondary small mb-0">
                    Coba gunakan judul film yang berbeda.
                </p>
            </div>
        @endif
    </div>


    <!-- MOVIE DETAIL MODAL -->
    <div class="modal fade movie-modal" id="movieDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-film text-danger me-2"></i>
                        Detail Film
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row g-4">

                        <div class="col-12 col-md-4">
                            <img src="" id="detailPoster" class="modal-poster" alt="Poster film">
                        </div>

                        <div class="col-12 col-md-8">

                            <h4 class="fw-bold mb-2" id="detailTitle"></h4>

                            <div class="d-flex flex-wrap gap-3 small text-secondary mb-3">
                                <span>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <span id="detailYear"></span>
                                </span>

                                <span>
                                    <i class="fa-solid fa-star text-warning me-1"></i>
                                    <span id="detailRating"></span>
                                </span>

                                <span>
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <span id="detailDuration"></span> menit
                                </span>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label mb-2">Genre</div>
                                <div class="detail-value" id="detailGenres"></div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label mb-2">Bahasa</div>
                                <div class="detail-value" id="detailLanguage"></div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label mb-2">Sinopsis</div>
                                <p class="detail-value lh-lg mb-0" id="detailSynopsis"></p>
                            </div>
                            
                            <!-- PLATFORM STREAMING -->
                            <div class="mb-3">
                                <div class="detail-label mb-2">
                                    {{-- <i class="fa-solid fa-play text-danger me-1"></i> --}}
                                    Tersedia di Platform
                                </div>

                                <div id="detailPlatforms" class="platform-list">
                                </div>
                            </div>

                        </div>
                    </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =================================
            // PENCARIAN FILM
            // =================================

            const searchInput = document.getElementById('movieSearch');
            const movieGrid = document.getElementById('movieGrid');
            const searchEmpty = document.getElementById('searchEmpty');
            const movieCount = document.getElementById('movieCount');

            function filterMovies() {
                if (!searchInput || !movieGrid) return;

                const keyword = searchInput.value.toLowerCase().trim();
                const cards = movieGrid.querySelectorAll('.movie-item');

                let visibleCount = 0;

                cards.forEach(card => {
                    const title = card.dataset.title || '';
                    const isVisible = title.includes(keyword);

                    card.style.display = isVisible ? '' : 'none';

                    if (isVisible) visibleCount++;
                });

                movieCount.textContent = visibleCount;

                if (searchEmpty) {
                    searchEmpty.style.display =
                        visibleCount === 0 ? 'block' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterMovies);
            }


            // =================================
            // SORTING FILM
            // =================================

            const sortSelect = document.getElementById('sortMovies');

            if (sortSelect && movieGrid) {

                sortSelect.addEventListener('change', function() {

                    const cards = Array.from(
                        movieGrid.querySelectorAll('.movie-item')
                    );

                    const sortType = this.value;

                    cards.sort((a, b) => {

                        if (sortType === 'score') {
                            return Number(b.dataset.score) - Number(a.dataset.score);
                        }

                        if (sortType === 'rating') {
                            return Number(b.dataset.rating) - Number(a.dataset.rating);
                        }

                        if (sortType === 'year') {
                            return Number(b.dataset.year) - Number(a.dataset.year);
                        }

                        return Number(a.dataset.rank) - Number(b.dataset.rank);
                    });

                    cards.forEach(card => movieGrid.appendChild(card));

                    filterMovies();
                });
            }


            // =================================
            // MODAL DETAIL FILM
            // =================================

            const detailButtons = document.querySelectorAll('.detail-btn');

            detailButtons.forEach(button => {

                button.addEventListener('click', function() {

                    const data = this.dataset;

                    document.getElementById('detailTitle').textContent = data.title || '-';
                    document.getElementById('detailYear').textContent = data.year || '-';
                    document.getElementById('detailRating').textContent = data.rating || '-';
                    document.getElementById('detailDuration').textContent = data.duration || '-';
                    document.getElementById('detailLanguage').textContent = data.language || '-';
                    document.getElementById('detailGenres').textContent = data.genres || '-';
                    document.getElementById('detailSynopsis').textContent =
                        data.synopsis || 'Sinopsis belum tersedia.';
                    // =================================
                    // PLATFORM STREAMING
                    // =================================

                    const platformContainer =
                        document.getElementById('detailPlatforms');

                    platformContainer.innerHTML = '';

                    const platforms = (data.platforms || '')
                        .split(',')
                        .map(platform => platform.trim())
                        .filter(platform => platform !== '');

                    if (platforms.length > 0) {

                        platforms.forEach(platform => {

                            const badge = document.createElement('span');

                            badge.className = 'platform-badge';

                            const icon = document.createElement('i');
                            icon.className = 'fa-solid fa-play';

                            badge.appendChild(icon);
                            badge.appendChild(
                                document.createTextNode(platform)
                            );

                            platformContainer.appendChild(badge);

                        });

                    } else {

                        const empty = document.createElement('span');

                        empty.className = 'platform-empty';
                        empty.textContent = 'Informasi platform belum tersedia.';

                        platformContainer.appendChild(empty);

                    }

                    document.getElementById('detailPoster').src = data.poster || '';

                    document.getElementById('detailJaccard').textContent =
                        (data.jaccard || '0') + '%';

                    document.getElementById('detailCosine').textContent =
                        (data.cosine || '0') + '%';

                    document.getElementById('detailFinal').textContent =
                        (data.final || '0') + '%';
                });
            });

        });
    </script>
</body>
</html>
