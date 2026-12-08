@extends('admin.layouts.app')

@section('title', 'Kelola Data Film')
@section('heading', 'Kelola Data Film')

@section('content')

<style>
    .search-wrap {
        position: relative;
        flex: 1;
        max-width: 420px;
    }

    .search-wrap i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 13px;
        pointer-events: none;
    }

    .search-wrap .form-control {
        padding-left: 40px;
    }

    .total-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--muted);
        font-size: 12.5px;
    }

    .total-chip strong {
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    .poster-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted);
    }

    .rating {
        color: #ffc83d;
        font-weight: 600;
    }

    .col-no {
        color: var(--muted);
        width: 56px;
    }

    @media (max-width: 700px) {
        .page-head .btn-red {
            width: 100%;
        }

        .toolbar {
            flex-direction: column;
            align-items: stretch !important;
        }

        .search-wrap {
            max-width: none;
        }

        .film-table thead {
            display: none;
        }

        .film-table,
        .film-table tbody {
            display: block;
        }

        .film-table tbody tr.film-row {
            display: grid;
            grid-template-columns: 62px 1fr;
            column-gap: 14px;
            row-gap: 4px;
            padding: 16px;
            border-bottom: 1px solid var(--line);
        }

        .film-table tbody tr.film-row td {
            display: block;
            padding: 0;
            border: 0;
        }

        .film-table td.col-no {
            display: none !important;
        }

        .film-table td.col-poster {
            grid-row: 1 / span 6;
            grid-column: 1;
        }

        .film-table td.col-poster .poster-thumb {
            width: 62px;
            height: 88px;
        }

        .film-table td.col-title {
            font-size: 15px;
            grid-column: 2;
        }

        .film-table td.col-meta {
            grid-column: 2;
            color: var(--muted);
            font-size: 12px;
        }

        .film-table td.col-genre {
            grid-column: 2;
            margin-top: 4px;
        }

        .film-table tbody tr.empty-row,
        .film-table tbody tr.empty-row td {
            display: block;
        }
    }
</style>

<div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Koleksi Film</h4>
        <p class="muted small mb-0">
            Lihat dan pantau seluruh data film CineHybrid.
        </p>
    </div>

    <a href="{{ route('admin.film.create') }}" class="btn btn-red">
        <i class="fa-solid fa-plus me-2"></i>Tambah Film
    </a>
</div>

<div class="panel overflow-hidden">

    <div class="toolbar d-flex justify-content-between align-items-center gap-3 p-4 border-bottom"
         style="border-color:var(--line)!important">

        <form action="{{ route('admin.film.index') }}"
              method="GET"
              class="d-flex gap-2 flex-grow-1">

            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul film..."
                       value="{{ request('search') }}">
            </div>

            <button class="btn btn-red px-4" type="submit">
                Cari
            </button>
        </form>

        <div class="total-chip">
            <span>Total film</span>
            <strong>{{ $films->total() }}</strong>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table film-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Poster</th>
                    <th>Judul Film</th>
                    <th>Tahun</th>
                    <th>Rating</th>
                    <th>Durasi</th>
                    <th>Genre</th>
                    <th>Bahasa</th>
                </tr>
            </thead>

            <tbody>

                @forelse($films as $index => $film)

                    <tr class="film-row">

                        <td class="col-no">
                            {{ $films->firstItem() + $index }}
                        </td>

                        <td class="col-poster">

                            @if($film->poster)

                                <img
                                    src="{{ asset('poster/' . basename($film->poster)) }}"
                                    alt="{{ $film->judul_film }}"
                                    class="poster-thumb"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                <div class="poster-thumb poster-fallback"
                                     style="display:none;">
                                    <i class="fa-solid fa-image"></i>
                                </div>

                            @else

                                <div class="poster-thumb poster-fallback">
                                    <i class="fa-solid fa-image"></i>
                                </div>

                            @endif

                        </td>

                        <td class="col-title fw-semibold">
                            {{ $film->judul_film }}
                        </td>

                        <td class="col-meta">
                            {{ $film->tahun_rilis }}
                        </td>

                        <td class="col-meta">
                            <span class="rating">
                                <i class="fa-solid fa-star me-1"></i>
                                {{ $film->rating ?? '-' }}
                            </span>
                        </td>

                        <td class="col-meta">
                            {{ $film->durasi_film ? $film->durasi_film . ' menit' : '-' }}
                        </td>

                        <td class="col-genre">

                            @forelse($film->genres as $genre)
                                <span class="genre-badge">
                                    {{ $genre->nama_genre }}
                                </span>
                            @empty
                                <span class="muted">-</span>
                            @endforelse

                        </td>

                        <td class="col-meta">
                            {{ $film->bahasa ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr class="empty-row">
                        <td colspan="8" class="text-center p-5">

                            <div class="stat-icon mx-auto mb-3"
                                 style="width:60px;height:60px;font-size:24px">
                                <i class="fa-solid fa-film"></i>
                            </div>

                            <div class="fw-semibold">
                                Film tidak ditemukan
                            </div>

                            <small class="muted">
                                Coba gunakan kata kunci lain atau tambahkan film baru.
                            </small>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $films->links() }}

</div>

@endsection
