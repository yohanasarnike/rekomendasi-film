@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading')
    Halo, {{ $user->nama }}

    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#e50914"
        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
        style="display:inline-block; vertical-align:middle; margin-left:5px; transform:rotate(20deg);">

        <path d="M8 12V5.5a1.5 1.5 0 0 1 3 0V11" />
        <path d="M11 10V4.5a1.5 1.5 0 0 1 3 0V11" />
        <path d="M14 10V6a1.5 1.5 0 0 1 3 0v7" />
        <path
            d="M17 12v-1a1.5 1.5 0 0 1 3 0v4.5A6.5 6.5 0 0 1 13.5 22h-1A6.5 6.5 0 0 1 7 19.5L3.5 15a1.5 1.5 0 0 1 2.3-1.9L8 15" />
    </svg>
@endsection
@section('subheading', 'Pantau sistem rekomendasi film CineHybrid dari sini.')

@section('content')

    <style>
        .topbar {
            padding: 32px 0 28px;
            margin-bottom: 36px;
        }

        .topbar h5 {
            font-size: 25px;
            font-weight: 800;
            color: #fff;
        }

        .dash-stat {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
        }

        .dash-stat .num {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.1;
            margin: 0;
        }

        .dash-stat .lbl {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid var(--line);
        }

        .panel-head h6 {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .panel-head small {
            color: var(--muted);
            font-size: 12px;
        }

        .link-red {
            color: var(--brand-text);
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
        }

        .link-red:hover {
            color: #fff;
        }

        .film-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .film-cell .poster-thumb {
            width: 36px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 0 !important;
        }

        .poster-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 13px;
        }

        .rating {
            color: #ffc83d;
            font-weight: 600;
        }

        .total-pill {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: var(--brand-text);
            background: var(--brand-soft);
            white-space: nowrap;
        }

        .user-list {
            padding: 10px 12px 14px;
        }

        .user-row {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border-radius: 12px;
            transition: background .18s;
        }

        .user-row:hover {
            background: var(--surface-2);
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            font-size: 10.5px;
            color: #7ee2a0;
            white-space: nowrap;
        }

        .status-dot i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
        }

        .user-initial {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-text);
            background: var(--brand-soft);
        }

        .user-row .nm {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
        }

        .user-row .em {
            font-size: 11.5px;
            color: var(--muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-row .meta {
            min-width: 0;
        }

        .empty-note {
            padding: 36px 24px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 800px) {
            .topbar {
                padding: 20px 0 18px;
                margin-bottom: 28px;
            }

            .topbar h5 {
                font-size: 19px;
            }
        }

        @media (max-width: 700px) {
            .dash-stat {
                padding: 16px;
                gap: 12px;
            }

            .dash-stat .stat-icon {
                width: 38px;
                height: 38px;
            }

            .dash-stat .num {
                font-size: 21px;
            }

            .panel-head {
                padding-left: 18px;
                padding-right: 18px;
            }
        }
    </style>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-5">

        <div class="col-6 col-xl-3">
            <div class="panel stat-card dash-stat">
                <div class="stat-icon">
                    <i class="fa-solid fa-film"></i>
                </div>

                <div>
                    <p class="num">{{ $totalFilm }}</p>
                    <div class="lbl">Film terdaftar</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="panel stat-card dash-stat">
                <div class="stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>

                <div>
                    <p class="num">{{ $totalGenre }}</p>
                    <div class="lbl">Genre tersedia</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="panel stat-card dash-stat">
                <div class="stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <p class="num">{{ $totalPengguna }}</p>
                    <div class="lbl">Akun terdaftar</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="panel stat-card dash-stat">
                <div class="stat-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>

                <div>
                    <p class="num">{{ $totalPreferensi }}</p>
                    <div class="lbl">Preferensi tersimpan</div>
                </div>
            </div>
        </div>

    </div>

    <!-- FILM TERBARU DAN PENGGUNA TERBARU -->
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="panel overflow-hidden h-100">

                <div class="panel-head">
                    <div>
                        <h6>Film Terbaru</h6>
                        <small>Koleksi yang terakhir ditambahkan</small>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table">

                        <thead>
                            <tr>
                                <th>Judul Film</th>
                                <th>Tahun</th>
                                <th>Rating</th>
                                <th>Bahasa</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($filmTerbaru as $film)
                                <tr>
                                    <td>
                                        <div class="film-cell">

                                            @if($film->poster)
                                                <img src="{{ asset('poster/' . basename($film->poster)) }}"
                                                    alt="{{ $film->judul_film }}" class="poster-thumb"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                                <div class="poster-thumb poster-fallback" style="display:none;">
                                                    <i class="fa-solid fa-image"></i>
                                                </div>
                                            @else
                                                <div class="poster-thumb poster-fallback">
                                                    <i class="fa-solid fa-image"></i>
                                                </div>
                                            @endif

                                            <span class="fw-semibold">
                                                {{ $film->judul_film }}
                                            </span>

                                        </div>
                                    </td>

                                    <td>{{ $film->tahun_rilis }}</td>

                                    <td>
                                        <span class="rating">
                                            <i class="fa-solid fa-star me-1"></i>
                                            {{ $film->rating ?? '-' }}
                                        </span>
                                    </td>

                                    <td>{{ $film->bahasa ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="muted text-center p-4">
                                        Belum ada data film.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel overflow-hidden h-100">

                <div class="panel-head">
                    <div>
                        <h6>Pengguna Terbaru</h6>
                        <small>Terakhir terdaftar</small>
                    </div>

                    <span class="total-pill">
                        {{ $totalPengguna }} akun
                    </span>
                </div>

                <div class="user-list">

                    @forelse($penggunaTerbaru as $pengguna)
                        <div class="user-row">

                            <div class="user-initial">
                                {{ mb_strtoupper(mb_substr($pengguna->nama, 0, 1)) }}
                            </div>

                            <div class="meta">
                                <div class="nm">
                                    {{ $pengguna->nama }}
                                </div>

                                <div class="em">
                                    <i class="fa-regular fa-envelope me-1"></i>
                                    {{ $pengguna->email }}
                                </div>
                            </div>

                            <span class="status-dot" title="Pengguna">
                                <i></i>Pengguna
                            </span>

                        </div>
                    @empty
                        <div class="empty-note">
                            <div class="stat-icon mx-auto mb-3">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>

                            Belum ada pengguna.
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

    </div>

@endsection