
@extends('admin.layouts.app')

@section('title', 'Kelola Data Film')
@section('heading', 'Kelola Data Film')

@section('content')

<style>
    .film-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .film-search {
        width: 340px;
        max-width: 100%;
        position: relative;
    }

    .film-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        z-index: 2;
    }

    .film-search input {
        padding-left: 40px;
    }

    .film-total {
        color: var(--muted);
        font-size: 12.5px;
        margin-bottom: 15px;
    }

    .film-total strong {
        color: #fff;
        font-weight: 600;
    }

    .film-panel {
        width: 100%;
        overflow: hidden;
    }

    .film-panel .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    /* TABEL */
    .film-table {
        width: 100%;
        min-width: 0;
        table-layout: fixed;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .film-table th {
        padding: 15px 8px;
        font-size: 11px;
        color: var(--muted);
        font-weight: 600;
        white-space: normal;
        background: var(--surface-2);
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
    }

    .film-table td {
        padding: 13px 8px;
        font-size: 12px;
        color: #e5e5eb;
        vertical-align: middle;
        border-bottom: 1px solid var(--line);
        overflow-wrap: break-word;
    }

    .film-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .film-table tbody tr:hover {
        background: var(--surface-2);
    }

    /* LEBAR KOLOM */
    .film-table th:nth-child(1),
    .film-table td:nth-child(1) {
        width: 4%;
    }

    .film-table th:nth-child(2),
    .film-table td:nth-child(2) {
        width: 8%;
    }

    .film-table th:nth-child(3),
    .film-table td:nth-child(3) {
        width: 19%;
    }

    .film-table th:nth-child(4),
    .film-table td:nth-child(4) {
        width: 7%;
    }

    .film-table th:nth-child(5),
    .film-table td:nth-child(5) {
        width: 8%;
    }

    .film-table th:nth-child(6),
    .film-table td:nth-child(6) {
        width: 9%;
    }

    .film-table th:nth-child(7),
    .film-table td:nth-child(7) {
        width: 19%;
    }

    .film-table th:nth-child(8),
    .film-table td:nth-child(8) {
        width: 10%;
    }

    .film-table th:nth-child(9),
    .film-table td:nth-child(9) {
        width: 16%;
    }

    .film-number {
        color: var(--muted) !important;
    }

    /* POSTER */
    .film-poster-cell {
        vertical-align: middle;
    }

    .film-poster {
        width: 48px;
        height: 68px;
        object-fit: cover;
        border-radius: 0;
        display: block;
        background: #292932;
    }

    .film-poster-empty {
        width: 48px;
        height: 68px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: var(--surface-2);
        color: var(--muted);
    }

    /* JUDUL */
    .film-title {
        color: #fff !important;
        font-weight: 600;
        overflow-wrap: anywhere;
        white-space: normal;
    }

    /* RATING */
    .film-rating {
        color: #ffc83d !important;
        white-space: nowrap;
        font-weight: 600;
    }

    .film-rating i {
        margin-right: 3px;
    }

    /* GENRE */
    .genre-badge {
        display: inline-block;
        background: var(--brand-soft);
        color: #ff666d;
        padding: 5px 8px;
        border-radius: 7px;
        font-size: 10px;
        margin: 2px 2px 2px 0;
        white-space: normal;
    }

    .film-year,
    .film-duration,
    .film-language {
        overflow-wrap: anywhere;
    }

    /* TOMBOL AKSI */
    .film-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .film-action-btn {
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: transparent;
        transition: .2s;
    }

    .film-edit {
        color: #ffc83d;
        border: 1px solid #b58a1b;
    }

    .film-edit:hover {
        background: rgba(255, 200, 61, .12);
        color: #ffd76b;
    }

    .film-delete {
        color: #ff555d;
        border: 1px solid #a52b32;
    }

    .film-delete:hover {
        background: var(--brand-soft);
        color: #ff777d;
    }

    /* DATA KOSONG */
    .film-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: var(--muted) !important;
    }

    .film-empty i {
        font-size: 30px;
        display: block;
        margin-bottom: 12px;
        color: #666674;
    }

    /* PAGINATION */
    .film-pagination {
        padding: 15px 18px;
        display: flex;
        justify-content: flex-end;
    }

    /* MODAL */
    .film-modal .modal-content {
        background: var(--surface);
        color: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
    }

    .film-modal .modal-header,
    .film-modal .modal-footer {
        border-color: var(--line);
    }

    .film-modal .modal-body {
        color: #c9c9d3;
        font-size: 13px;
    }

    .film-modal .modal-title {
        font-size: 16px;
        font-weight: 600;
    }

    .film-modal .btn-close {
        filter: invert(1) grayscale(1);
    }

    /* LAYAR KECIL */
    @media (max-width: 900px) {
        .film-table {
            min-width: 900px;
            table-layout: auto;
        }
    }

    @media (max-width: 700px) {
        .film-toolbar {
            align-items: stretch;
        }

        .film-search {
            width: 100%;
        }

        .film-toolbar .btn-red {
            width: 100%;
        }

        .film-pagination {
            justify-content: center;
        }
    }
</style>


<!-- TOOLBAR -->
<div class="film-toolbar">

    <form action="{{ route('admin.film.index') }}"
          method="GET"
          class="film-search">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari judul film..."
            value="{{ request('search') }}"
        >

    </form>

    <a href="{{ route('admin.film.create') }}"
       class="btn-red text-decoration-none">

        <i class="fa-solid fa-plus me-2"></i>
        Tambah Film

    </a>

</div>


<!-- NOTIFIKASI -->
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2"></i>
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>

@endif


<!-- TOTAL FILM -->
<div class="film-total">
    Menampilkan <strong>{{ $films->total() }}</strong> data film
</div>


<!-- TABEL FILM -->
<div class="panel film-panel">

    <div class="table-responsive">

        <table class="table film-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Poster</th>
                    <th>Judul Film</th>
                    <th>Tahun</th>
                    <th>Rating</th>
                    <th>Durasi</th>
                    <th>Genre</th>
                    <th>Bahasa</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($films as $film)

                    <tr>

                        <!-- NOMOR -->
                        <td class="film-number">
                            {{ $films->firstItem() + $loop->index }}
                        </td>

                        <!-- POSTER -->
                        <td class="film-poster-cell">

                            @if($film->poster)

                                <img
                                    src="{{ asset('poster/' . basename($film->poster)) }}"
                                    alt="{{ $film->judul_film }}"
                                    class="film-poster"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="film-poster-empty"
                                     style="display:none;">
                                    <i class="fa-solid fa-image"></i>
                                </div>

                            @else

                                <div class="film-poster-empty">
                                    <i class="fa-solid fa-image"></i>
                                </div>

                            @endif

                        </td>

                        <!-- JUDUL -->
                        <td class="film-title">
                            {{ $film->judul_film }}
                        </td>

                        <!-- TAHUN -->
                        <td class="film-year">
                            {{ $film->tahun_rilis }}
                        </td>

                        <!-- RATING -->
                        <td class="film-rating">
                            <i class="fa-solid fa-star"></i>
                            {{ $film->rating ?? '-' }}
                        </td>

                        <!-- DURASI -->
                        <td class="film-duration">
                            {{ $film->durasi_film ? $film->durasi_film . ' menit' : '-' }}
                        </td>

                        <!-- GENRE -->
                        <td>

                            @forelse($film->genres as $genre)

                                <span class="genre-badge">
                                    {{ $genre->nama_genre }}
                                </span>

                            @empty

                                <span class="muted">-</span>

                            @endforelse

                        </td>

                        <!-- BAHASA -->
                        <td class="film-language">
                            {{ $film->bahasa ?? '-' }}
                        </td>

                        <!-- AKSI -->
                        <td>

                            <div class="film-actions">

                                <a
                                    href="{{ route('admin.film.edit', $film->id_film) }}"
                                    class="film-action-btn film-edit"
                                    title="Edit film"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <button
                                    type="button"
                                    class="film-action-btn film-delete"
                                    title="Hapus film"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusFilmModal"
                                    data-film-name="{{ $film->judul_film }}"
                                    data-delete-url="{{ route('admin.film.destroy', $film->id_film) }}"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="film-empty">

                            <i class="fa-solid fa-film"></i>

                            @if(request('search'))
                                Film yang kamu cari tidak ditemukan.
                            @else
                                Belum ada data film.
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    @if($films->hasPages())

        <div class="film-pagination">
            {{ $films->links() }}
        </div>

    @endif

</div>


<!-- MODAL KONFIRMASI HAPUS -->
<div
    class="modal fade film-modal"
    id="hapusFilmModal"
    tabindex="-1"
    aria-labelledby="hapusFilmModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="hapusFilmModalLabel">
                    <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>
                    Hapus Film
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body">

                Apakah kamu yakin ingin menghapus film
                <strong id="namaFilmHapus" class="text-white"></strong>?

                <p class="muted small mt-2 mb-0">
                    Data film yang sudah dihapus tidak dapat dikembalikan.
                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-ghost"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <form id="formHapusFilm" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn-red">
                        <i class="fa-solid fa-trash me-2"></i>
                        Ya, Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<!-- SCRIPT MODAL -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('hapusFilmModal');

        modal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            const namaFilm = button.getAttribute('data-film-name');
            const deleteUrl = button.getAttribute('data-delete-url');

            document.getElementById('namaFilmHapus').textContent = namaFilm;

            document.getElementById('formHapusFilm').action = deleteUrl;

        });

    });
</script>

@endsection
