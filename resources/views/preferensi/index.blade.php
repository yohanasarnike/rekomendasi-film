<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferensi Film - CineHybrid</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #141414;
            --bg-card: #1d1b1e;
            --bg-card-active: #251719;
            --border-card: #2f2c30;
            --accent-red: #e50914;
            --accent-red-dark: #9e1118;
            --text-muted-custom: #8e8a91;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-main);
            color: #ffffff;
            min-height: 100vh;
        }

        .pref-wrapper {
            max-width: 720px;
            margin: 0 auto;
            padding: 24px 16px 48px;
        }

        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .icon-btn {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 1.15rem;
            padding: 6px 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        .icon-btn:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .step-dots {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step-dot {
            width: 22px;
            height: 4px;
            border-radius: 999px;
            background-color: #3a373c;
            transition: all 0.25s ease;
        }

        .step-dot.active {
            background-color: var(--accent-red);
            width: 32px;
        }

        .skip-btn {
            background-color: #242126;
            color: #d4d0d7;
            border: 1px solid #353138;
            border-radius: 8px;
            padding: 5px 14px;
            font-size: 0.85rem;
            text-decoration: none;
            cursor: pointer;
        }

        .skip-btn:hover {
            background-color: #2f2b32;
            color: #ffffff;
        }

        .genre-tile {
            position: relative;
            background-color: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 26px 14px 20px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.15s ease, border-color 0.2s ease, background-color 0.2s ease;
            user-select: none;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .genre-tile:hover {
            transform: translateY(-2px);
            border-color: #4a454d;
        }

        .genre-tile i.genre-icon {
            font-size: 1.5rem;
            color: #e6e3e8;
        }

        .genre-tile .genre-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #f3f1f5;
        }

        .genre-checkbox {
            display: none;
        }

        .check-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: var(--accent-red);
            color: #ffffff;
            font-size: 0.72rem;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(229, 9, 20, 0.45);
        }

        .genre-checkbox:checked + .genre-tile {
            background-color: var(--bg-card-active);
            border-color: rgba(229, 9, 20, 0.65);
        }

        .genre-checkbox:checked + .genre-tile .check-badge {
            display: flex;
        }

        .criteria-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 24px;
        }

        .form-control, .form-select {
            background-color: #141316;
            border: 1px solid #353138;
            color: #ffffff;
            border-radius: 10px;
            padding: 10px 14px;
        }

        .form-control:focus, .form-select:focus {
            background-color: #141316;
            border-color: var(--accent-red);
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(229, 9, 20, 0.2);
        }

        .selection-counter {
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted-custom);
            margin-top: 22px;
            margin-bottom: 12px;
        }

        .btn-continue {
            width: 100%;
            background: linear-gradient(90deg, #b9141c 0%, #8e1319 100%);
            border: 1px solid rgba(255, 90, 95, 0.25);
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.6px;
            padding: 14px 20px;
            border-radius: 12px;
            text-transform: uppercase;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .btn-continue:hover {
            opacity: 0.95;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .step-panel {
            display: none;
        }

        .step-panel.active {
            display: block;
        }
    </style>
</head>
<body>
@php
    $genreIcons = [
        'Sci-Fi'    => 'fa-rocket',
        'Action'    => 'fa-bolt',
        'Horror'    => 'fa-skull',
        'Comedy'    => 'fa-masks-theater',
        'Drama'     => 'fa-theater-masks',
        'Romance'   => 'fa-heart',
        'Thriller'  => 'fa-magnifying-glass',
        'Animation' => 'fa-wand-magic-sparkles',
        'Adventure' => 'fa-compass',
        'Crime'     => 'fa-user-secret',
        'Fantasy'   => 'fa-dragon',
    ];

    $prefData = $preferensiTerakhir ?? ($preferensi ?? null);

    $activeGenres = old('genre_preferensi', $selectedGenres ?? []);
    if (is_string($activeGenres)) {
        $activeGenres = json_decode($activeGenres, true) ?? [];
    }
    if (!is_array($activeGenres)) {
        $activeGenres = [];
    }

    $selectedLang = old('bahasa_preferensi', $prefData->bahasa_preferensi ?? 'Semua');
    $langOptions = collect($daftarBahasa ?? ($bahasaList ?? []))
        ->filter(fn ($b) => !empty($b) && strtolower($b) !== 'semua')
        ->unique()
        ->values();
@endphp

<div class="pref-wrapper">
    <div class="top-nav">
        <button type="button" class="icon-btn" id="btnBack" title="Kembali">
            <i class="fa-solid fa-arrow-left"></i>
        </button>

        <div class="step-dots">
            <span class="step-dot active" id="dot-1"></span>
            <span class="step-dot" id="dot-2"></span>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="skip-btn">Logout</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('preferensi.store') }}" method="POST" id="prefForm">
        @csrf

        <!-- STEP 1: PILIH GENRE -->
        <div class="step-panel active" id="step-1">
            <h2 class="fw-bold mb-2">What's Your Vibe?</h2>
            <p class="small mb-4" style="color: var(--text-muted-custom);">
                Pilih genre favoritmu, {{ Auth::user()->nama }}, untuk membantu menyusun rekomendasi film yang sesuai.
            </p>

            <div class="row g-3">
                @foreach($genres as $genre)
                    @php
                        $genreName = $genre->nama_genre;
                        $iconClass = $genreIcons[$genreName] ?? 'fa-film';
                        $isChecked = in_array($genreName, $activeGenres);
                    @endphp
                    <div class="col-6 col-sm-4 col-md-3">
                        <input type="checkbox"
                               class="genre-checkbox"
                               name="genre_preferensi[]"
                               id="genre_{{ $loop->index }}"
                               value="{{ $genreName }}"
                               {{ $isChecked ? 'checked' : '' }}>
                        <label for="genre_{{ $loop->index }}" class="genre-tile">
                            <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                            <i class="fa-solid {{ $iconClass }} genre-icon"></i>
                            <span class="genre-label">{{ $genreName }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="selection-counter">
                <span id="genreCount">{{ count($activeGenres) }}</span> genres selected
            </div>

            <button type="button" class="btn-continue" id="btnToStep2">
                Continue <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
        </div>

        <!-- STEP 2: KRITERIA TAHUN, RATING, BAHASA & DURASI -->
        <div class="step-panel" id="step-2">
            <h2 class="fw-bold mb-2">Fine-Tune Your Criteria</h2>
            <p class="small mb-4" style="color: var(--text-muted-custom);">
                Atur rentang tahun rilis, rating minimum, bahasa, dan durasi maksimal film.
            </p>

            <div class="criteria-card">
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="min_tahun" class="form-label small" style="color: var(--text-muted-custom);">Tahun Minimal</label>
                        <input type="number" name="min_tahun" id="min_tahun" class="form-control"
                               value="{{ old('min_tahun', $prefData->min_tahun ?? 2000) }}"
                               min="1900" max="2026" required>
                    </div>
                    <div class="col-6">
                        <label for="max_tahun" class="form-label small" style="color: var(--text-muted-custom);">Tahun Maksimal</label>
                        <input type="number" name="max_tahun" id="max_tahun" class="form-control"
                               value="{{ old('max_tahun', $prefData->max_tahun ?? 2026) }}"
                               min="1900" max="2026" required>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="min_rating" class="form-label small" style="color: var(--text-muted-custom);">Rating Minimum (0 - 10)</label>
                        <input type="number" step="0.1" name="min_rating" id="min_rating" class="form-control"
                               value="{{ old('min_rating', $prefData->min_rating ?? 7.0) }}"
                               min="0" max="10" required>
                    </div>
                    <div class="col-md-4">
                        <label for="bahasa_preferensi" class="form-label small" style="color: var(--text-muted-custom);">Bahasa</label>
                        <select name="bahasa_preferensi" id="bahasa_preferensi" class="form-select" required>
                            <option value="Semua" {{ $selectedLang === 'Semua' ? 'selected' : '' }}>
                                Semua Bahasa
                            </option>
                            @foreach($langOptions as $bahasa)
                                <option value="{{ $bahasa }}" {{ $selectedLang === $bahasa ? 'selected' : '' }}>
                                    {{ $bahasa }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="max_durasi" class="form-label small" style="color: var(--text-muted-custom);">Durasi Maks (menit)</label>
                        <input type="number" name="max_durasi" id="max_durasi" class="form-control"
                               value="{{ old('max_durasi', $prefData->max_durasi ?? 150) }}"
                               min="1" max="500" required>
                    </div>
                </div>
            </div>

            <div class="selection-counter">
                Ready to save your preferences
            </div>

            <button type="submit" class="btn-continue">
                Save Preferences <i class="fa-solid fa-check ms-2"></i>
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const checkboxes = document.querySelectorAll('.genre-checkbox');
    const genreCountEl = document.getElementById('genreCount');
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const dot1 = document.getElementById('dot-1');
    const dot2 = document.getElementById('dot-2');
    const btnToStep2 = document.getElementById('btnToStep2');
    const btnBack = document.getElementById('btnBack');

    function updateGenreCount() {
        const checked = document.querySelectorAll('.genre-checkbox:checked').length;
        genreCountEl.textContent = checked;
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateGenreCount));

    function goToStep(stepNumber) {
        if (stepNumber === 2) {
            step1.classList.remove('active');
            step2.classList.add('active');
            dot1.classList.remove('active');
            dot2.classList.add('active');
        } else {
            step2.classList.remove('active');
            step1.classList.add('active');
            dot2.classList.remove('active');
            dot1.classList.add('active');
        }
    }

    btnToStep2.addEventListener('click', function () {
        const checked = document.querySelectorAll('.genre-checkbox:checked').length;
        if (checked === 0) {
            alert('Pilih minimal satu genre terlebih dahulu.');
            return;
        }
        goToStep(2);
    });

    btnBack.addEventListener('click', function () {
        if (step2.classList.contains('active')) {
            goToStep(1);
        } else {
            window.history.back();
        }
    });
</script>
</body>
</html>