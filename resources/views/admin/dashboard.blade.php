<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rekomendasi Film</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .navbar-custom {
            background-color: #181818;
            border-bottom: 1px solid #2b2b2b;
        }

        .navbar-brand {
            letter-spacing: .3px;
        }

        .main-content {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .welcome-text {
            color: #aaa;
            font-size: 14px;
        }

        .admin-card {
            background-color: #1d1b1e;
            border: 1px solid #2f2c30;
            border-radius: 14px;
            height: 100%;
            transition: .2s;
        }

        .admin-card:hover {
            border-color: #e50914;
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(229, 9, 20, .13);
            color: #e50914;
            font-size: 20px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
        }

        .stat-label {
            color: #aaa;
            font-size: 13px;
        }

        .section-card {
            background-color: #1d1b1e;
            border: 1px solid #2f2c30;
            border-radius: 14px;
            overflow: hidden;
        }

        .section-header {
            padding: 20px 22px;
            border-bottom: 1px solid #333;
        }

        .table {
            margin-bottom: 0;
            --bs-table-bg: transparent;
            --bs-table-color: #ddd;
            --bs-table-border-color: #333;
        }

        .table thead th {
            color: #aaa;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 15px 20px;
        }

        .table tbody td {
            padding: 15px 20px;
            font-size: 13px;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-admin {
            background-color: rgba(229, 9, 20, .15);
            color: #ff5c64;
            padding: 7px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-user {
            background-color: rgba(25, 135, 84, .15);
            color: #55d69e;
            padding: 7px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-red {
            background-color: #e50914;
            border: none;
            color: #fff;
        }

        .btn-red:hover {
            background-color: #b20710;
            color: #fff;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #302326;
            color: #ff525b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-data {
            padding: 30px;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        footer {
            border-top: 1px solid #2b2b2b;
            color: #777;
            font-size: 12px;
            padding: 20px 0;
        }

        @media (max-width: 576px) {
            .main-content {
                padding-top: 25px;
            }

            .stat-number {
                font-size: 23px;
            }

            .navbar-brand {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">

            <a class="navbar-brand fw-bold text-danger" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-clapperboard me-2"></i>
                Rekomendasi Film
            </a>

            <div class="d-flex align-items-center gap-3">

                <div class="d-flex align-items-center gap-2">
                    <div class="profile-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div class="d-none d-sm-block">
                        <div class="small fw-semibold">{{ $user->nama }}</div>
                        <div class="text-secondary" style="font-size: 11px;">Administrator</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container main-content">

        <!-- WELCOME -->
        <div class="mb-4">
            <h3 class="fw-bold mb-2">Dashboard Admin</h3>
            <p class="welcome-text mb-0">
                Selamat datang kembali, {{ $user->nama }}!
                Berikut ringkasan sistem rekomendasi film.
            </p>
        </div>

        <!-- INFORMASI ADMIN -->
        <div class="admin-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3">

                <div class="stat-icon" style="width: 55px; height: 55px; font-size: 23px;">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <h6 class="fw-semibold mb-1">Administrator</h6>
                    <p class="text-secondary small mb-1">
                        {{ $user->email }}
                    </p>
                    <span class="badge-admin">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        Akun Admin Aktif
                    </span>
                </div>

            </div>
        </div>

        <!-- STATISTIK -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-3">
                <div class="admin-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Total Film</span>
                        <div class="stat-icon">
                            <i class="fa-solid fa-film"></i>
                        </div>
                    </div>

                    <div class="stat-number">{{ $totalFilm }}</div>
                    <div class="stat-label">Film terdaftar</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="admin-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Total Genre</span>
                        <div class="stat-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                    </div>

                    <div class="stat-number">{{ $totalGenre }}</div>
                    <div class="stat-label">Genre tersedia</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="admin-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Total Pengguna</span>
                        <div class="stat-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>

                    <div class="stat-number">{{ $totalPengguna }}</div>
                    <div class="stat-label">Akun pengguna</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="admin-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Preferensi</span>
                        <div class="stat-icon">
                            <i class="fa-solid fa-sliders"></i>
                        </div>
                    </div>

                    <div class="stat-number">{{ $totalPreferensi }}</div>
                    <div class="stat-label">Data preferensi tersimpan</div>
                </div>
            </div>

        </div>

        <!-- DAFTAR FILM -->
        <div class="section-card mb-4" id="film-terbaru">

            <div class="section-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-semibold mb-1">
                        <i class="fa-solid fa-film text-danger me-2"></i>
                        Film Terbaru
                    </h6>
                    <span class="text-secondary small">5 film yang terakhir terdaftar</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Film</th>
                            <th>Tahun Rilis</th>
                            <th>Rating</th>
                            <th>Bahasa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($filmTerbaru as $index => $film)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $film->judul_film }}</td>
                                <td>{{ $film->tahun_rilis }}</td>
                                <td>
                                    <i class="fa-solid fa-star text-warning me-1"></i>
                                    {{ $film->rating }}
                                </td>
                                <td>{{ $film->bahasa }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    <i class="fa-solid fa-film fs-3 d-block mb-2"></i>
                                    Belum ada data film.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- DAFTAR PENGGUNA -->
        <div class="section-card mb-4" id="pengguna-terbaru">

            <div class="section-header">
                <h6 class="fw-semibold mb-1">
                    <i class="fa-solid fa-users text-danger me-2"></i>
                    Pengguna Terbaru
                </h6>
                <span class="text-secondary small">5 akun pengguna yang terakhir terdaftar</span>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penggunaTerbaru as $index => $pengguna)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $pengguna->nama }}</td>
                                <td>{{ $pengguna->email }}</td>
                                <td>
                                    <span class="badge-user">
                                        Pengguna
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    <i class="fa-solid fa-users fs-3 d-block mb-2"></i>
                                    Belum ada pengguna terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; {{ date('Y') }} Rekomendasi Film</span>
            <span>Admin Dashboard</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
