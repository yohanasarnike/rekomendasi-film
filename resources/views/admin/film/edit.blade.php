@extends('admin.layouts.app')

@section('title', 'Edit Data Film')
@section('heading', 'Edit Data Film')

@section('content')

    <style>
        .form-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .form-section-title i {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 13px;
            color: var(--brand-text);
            background: var(--brand-soft);
        }

        .genre-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .genre-chip {
            position: relative;
            margin: 0;
        }

        .genre-chip input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .genre-chip span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 50px;
            border: 1px solid #30303b;
            background: #101016;
            color: #b4b4c0;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
            transition: all .15s;
        }

        .genre-chip span:hover {
            border-color: #4a4a58;
            color: #fff;
        }

        .genre-chip input:checked+span {
            background: var(--brand-soft);
            border-color: var(--brand);
            color: var(--brand-text);
            font-weight: 600;
        }

        .genre-chip input:checked+span::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 10px;
        }

        .genre-chip input:focus-visible+span {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .poster-upload-box {
            border: 1px dashed #454550;
            border-radius: 12px;
            padding: 22px;
            background: #111117;
            transition: .2s;
        }

        .poster-upload-box:hover {
            border-color: var(--brand);
        }

        .poster-upload-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--brand-soft);
            color: var(--brand-text);
            font-size: 18px;
            margin-bottom: 12px;
        }

        .poster-preview {
            margin-top: 18px;
        }

        .poster-preview img {
            width: 125px;
            height: 175px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--line);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        @media (max-width: 700px) {
            .form-card {
                padding: 18px !important;
            }

            .form-actions {
                position: sticky;
                bottom: calc(76px + env(safe-area-inset-bottom, 0px));
                margin: 0 -18px -18px;
                padding: 12px 18px;
                background: var(--surface);
                border-top: 1px solid var(--line);
                border-radius: 0 0 var(--radius) var(--radius);
            }

            .form-actions .btn-red,
            .form-actions .btn-ghost {
                flex: 1;
            }
        }
        
        
    </style>

    <div class="mb-4">

        <a href="{{ route('admin.film.index') }}" class="muted small text-decoration-none d-inline-block mb-2">

            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali ke daftar film

        </a>

        <h4 class="fw-bold mb-1" style="font-size:20px">
            Edit Data Film
        </h4>

        <p class="muted small mb-0">
            Perbarui informasi film yang sudah tersimpan.
        </p>

    </div>

    <div class="panel p-4 form-card">

        <form action="{{ route('admin.film.update', $film->id_film) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- INFORMASI UTAMA -->
            <div class="form-section-title">
                <i class="fa-solid fa-circle-info"></i>
                Informasi utama
            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-8">

                    <label class="form-label">Judul Film *</label>

                    <input type="text" name="judul_film" class="form-control @error('judul_film') is-invalid @enderror"
                        value="{{ old('judul_film', $film->judul_film) }}" placeholder="Masukkan judul film">

                    @error('judul_film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-4">

                    <label class="form-label">Tahun Rilis *</label>

                    <input type="number" name="tahun_rilis" class="form-control @error('tahun_rilis') is-invalid @enderror"
                        value="{{ old('tahun_rilis', $film->tahun_rilis) }}" placeholder="Contoh: 2024">

                    @error('tahun_rilis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-4">

                    <label class="form-label">Rating</label>

                    <input type="number" name="rating" step="0.1" min="0" max="10"
                        class="form-control @error('rating') is-invalid @enderror"
                        value="{{ old('rating', $film->rating) }}" placeholder="Contoh: 8.5">

                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="muted">Skala rating 0 sampai 10.</small>

                </div>

                <div class="col-md-4">

                    <label class="form-label">Durasi Film (Menit)</label>

                    <input type="number" name="durasi_film" min="1"
                        class="form-control @error('durasi_film') is-invalid @enderror"
                        value="{{ old('durasi_film', $film->durasi_film) }}" placeholder="Contoh: 120">

                    @error('durasi_film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-4">

                    <label class="form-label">Bahasa</label>

                    <input type="text" name="bahasa" class="form-control @error('bahasa') is-invalid @enderror"
                        value="{{ old('bahasa', $film->bahasa) }}" placeholder="Contoh: English">

                    @error('bahasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-8">

                    <label class="form-label">
                        Platform Streaming
                    </label>

                    <input type="text" name="platform" class="form-control @error('platform') is-invalid @enderror"
                        value="{{ old('platform', $film->platform) }}" placeholder="Contoh: Netflix, Vidio, Disney+">

                    @error('platform')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


            </div>

            <hr class="my-4" style="border-color:var(--line);opacity:1">

            <!-- GENRE -->
            <div class="form-section-title">
                <i class="fa-solid fa-tags"></i>
                Genre
            </div>

            <div class="mb-4">

                <label class="form-label">Genre Film *</label>

                <div class="genre-grid">

                    @php
                        $genreTerpilih = old('genre', $film->genres->pluck('id_genre')->toArray());
                    @endphp

                    @foreach ($genres as $genre)
                        <label class="genre-chip">

                            <input type="checkbox" name="genre[]" value="{{ $genre->id_genre }}"
                                {{ in_array($genre->id_genre, $genreTerpilih) ? 'checked' : '' }}>

                            <span>{{ $genre->nama_genre }}</span>

                        </label>
                    @endforeach

                </div>

                @error('genre')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                @error('genre.*')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                <small class="muted d-block mt-2">
                    Pilih satu atau lebih genre yang sesuai dengan film.
                </small>

            </div>

            <hr class="my-4" style="border-color:var(--line);opacity:1">

            <!-- POSTER DAN SINOPSIS -->
            <div class="form-section-title">
                <i class="fa-solid fa-image"></i>
                Poster &amp; sinopsis
            </div>

            <div class="row g-3">

                <div class="col-12">

                    <label class="form-label">Poster Film</label>

                    <div class="poster-upload-box">

                        <div class="poster-upload-icon">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>

                        <div class="fw-semibold mb-1">
                            Ganti poster film
                        </div>

                        <small class="muted d-block mb-3">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti poster.
                        </small>

                        <input type="file" name="poster" id="posterInput" accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('poster') is-invalid @enderror">

                        @error('poster')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="poster-preview" id="posterPreviewContainer">

                            <small class="muted d-block mb-2" id="previewLabel">
                                Poster saat ini:
                            </small>

                            @if ($film->poster)
                                <img id="posterPreview" src="{{ asset('poster/' . basename($film->poster)) }}"
                                    alt="Poster {{ $film->judul_film }}">
                            @else
                                <img id="posterPreview" src="" alt="Preview Poster" style="display:none">

                                <div class="muted small" id="noPoster">
                                    Belum ada poster.
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

                <div class="col-12">

                    <label class="form-label">Sinopsis Film</label>

                    <textarea name="sinopsis_film" rows="5" class="form-control @error('sinopsis_film') is-invalid @enderror"
                        placeholder="Tuliskan sinopsis singkat film...">{{ old('sinopsis_film', $film->sinopsis_film) }}</textarea>

                    @error('sinopsis_film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <hr class="my-4" style="border-color:var(--line);opacity:1">

            <!-- TOMBOL -->
            <div class="form-actions">

                <a href="{{ route('admin.film.index') }}" class="btn-ghost">
                    Batal
                </a>

                <button type="submit" class="btn-red">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

    <script>
        const posterInput = document.getElementById('posterInput');
        const posterPreview = document.getElementById('posterPreview');
        const posterPreviewContainer = document.getElementById('posterPreviewContainer');
        const previewLabel = document.getElementById('previewLabel');

        let previewUrl = null;

        posterInput.addEventListener('change', function() {

            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format poster harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran poster maksimal 2 MB.');
                this.value = '';
                return;
            }

            previewUrl = URL.createObjectURL(file);

            posterPreview.src = previewUrl;
            posterPreview.style.display = 'block';
            posterPreviewContainer.style.display = 'block';

            const noPoster = document.getElementById('noPoster');

            if (noPoster) {
                noPoster.style.display = 'none';
            }

            previewLabel.textContent = 'Preview poster baru:';

        });
    </script>

@endsection
