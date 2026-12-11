<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#101014">
    <title>@yield('title') - CineHybrid Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #101014;
            --surface: #17171e;
            --surface-2: #1d1d26;
            --line: #272731;
            --muted: #858590;
            --brand: #e50914;
            --brand-hover: #bd0710;
            --brand-soft: rgba(229, 9, 20, .13);
            --brand-text: #ff555d;
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 28px 18px;
            background: #18181f;
            border-right: 1px solid #292932;
            z-index: 100;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 45px;
            padding-left: 10px;
        }

        .brand span {
            color: var(--brand);
        }

        .menu-label {
            color: #777783;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 20px 10px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #a5a5b0;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--brand-soft);
            color: var(--brand-text);
        }

        .sidebar a.active {
            border-left: 3px solid var(--brand);
        }

        /* ===== AREA UTAMA ===== */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 0 56px 64px;
        }

        .container-admin {
            max-width: 1120px;
            margin: 0 auto;
        }

        /* ===== HEADER ADMIN BARU ===== */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 30px 0 25px;
            margin-bottom: 35px;
            border-bottom: 1px solid var(--line);
        }

        .topbar h5 {
            font-size: 23px;
            font-weight: 700;
            margin: 5px 0 3px;
            letter-spacing: -.5px;
            color: #fff;
        }

        .topbar small {
            color: var(--muted);
            font-size: 12.5px;
        }

        .header-label {
            color: var(--brand-text);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 9px 14px;
            border-radius: 14px;
            background: var(--surface);
            border: 1px solid var(--line);
            transition: .2s;
        }

        .admin-profile:hover {
            border-color: #41414d;
        }

        .admin-profile .name {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.4;
            text-align: right;
            color: #fff;
        }

        .admin-profile .role {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
            color: var(--brand-text);
            background: var(--brand-soft);
        }

        .avatar {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            background: linear-gradient(145deg, #e50914, #8d050c);
        }

        .avatar::after {
            content: "";
            position: absolute;
            right: -3px;
            bottom: -3px;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #22c55e;
            border: 2px solid var(--surface);
        }

        /* ===== KOMPONEN ===== */
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
        }

        .stat-card {
            padding: 24px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--brand);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: var(--brand-text);
            background: var(--brand-soft);
        }

        .muted {
            color: var(--muted);
        }

        .btn-red {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--brand);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s, transform .1s;
        }

        .btn-red:hover {
            background: var(--brand-hover);
            color: #fff;
        }

        .btn-red:active {
            transform: scale(.97);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #f60000a9;
            border: 1px solid #343440;
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s;
        }

        .btn-ghost:hover {
            background: var(--surface-2);
            color: #fff;
        }

        .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #d4d4dc;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            background-color: #111117 !important;
            color: #fff !important;
            border: 1px solid #353540;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13.5px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #111117 !important;
            color: #fff !important;
            border-color: var(--brand);
            box-shadow: 0 0 0 .2rem rgba(229, 9, 20, .12);
        }

        .form-control::placeholder,
        textarea::placeholder {
            color: var(--muted) !important;
            opacity: 1;
        }

        .form-control:disabled,
        .form-select:disabled {
            color: #aaa !important;
            background-color: #292932 !important;
        }

        .form-select option {
            background-color: #191920;
            color: #fff;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #eee;
            --bs-table-border-color: #2a2a34;
            margin: 0;
        }

        .table th {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            padding: 16px 20px;
            white-space: nowrap;
            background: transparent;
        }

        .table td {
            padding: 18px 20px;
            font-size: 13px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: var(--surface-2);
        }

        .poster-thumb {
            width: 48px;
            height: 65px;
            object-fit: cover;
            border-radius: 0 !important;
            flex-shrink: 0;
        }

        .genre-badge {
            display: inline-block;
            background: var(--brand-soft);
            color: #ff666d;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 11px;
            margin: 2px 2px 2px 0;
        }

        .pagination {
            margin: 20px;
            gap: 4px;
            flex-wrap: wrap;
        }

        .page-link {
            background: var(--surface);
            border-color: #30303a;
            color: #ddd;
            border-radius: 9px !important;
            font-size: 13px;
        }

        .page-item.active .page-link {
            background: var(--brand);
            border-color: var(--brand);
        }

        .alert {
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .btn-close {
            filter: invert(1) grayscale(1);
            opacity: .6;
        }

        .bottom-nav {
            display: none;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 800px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 0 18px calc(90px + env(safe-area-inset-bottom, 0px));
            }

            .topbar {
                padding: 20px 0 18px;
                margin-bottom: 24px;
            }

            .topbar h5 {
                font-size: 19px;
            }

            .topbar small {
                display: none;
            }

            .header-label {
                font-size: 8px;
            }

            .admin-profile {
                padding: 5px;
            }

            .admin-profile .name,
            .admin-profile .role {
                display: none;
            }

            .bottom-nav {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 120;
                background: rgba(24, 24, 31, .95);
                -webkit-backdrop-filter: blur(14px);
                backdrop-filter: blur(14px);
                border-top: 1px solid #292932;
                padding: 8px 10px calc(8px + env(safe-area-inset-bottom, 0px));
            }

            .bottom-nav a,
            .bottom-nav button {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                background: none;
                border: 0;
                color: #8d8d9a;
                text-decoration: none;
                font-family: inherit;
                font-size: 10.5px;
                padding: 6px 4px;
                border-radius: 12px;
            }

            .bottom-nav i {
                font-size: 18px;
            }

            .bottom-nav a.active {
                color: var(--brand-text);
                background: var(--brand-soft);
            }

            .bottom-nav form {
                flex: 1;
                display: flex;
            }

            .bottom-nav button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="brand">VIBE<span>CINEMA</span></div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <a href="{{ route('admin.film.index') }}" class="{{ request()->routeIs('admin.film.*') ? 'active' : '' }}">
            <i class="fa-solid fa-film"></i> Kelola Data Film
        </a>

        <a href="{{ route('admin.pengguna.index') }}"
            class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Kelola Data Pengguna
        </a>

        <div class="menu-label">AKUN</div>

        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button type="submit" class="btn btn-link text-start text-decoration-none w-100"
                style="color:#a5a5b0;font-size:13px;padding:13px 14px">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
            </button>
        </form>
    </aside>

    <!-- ===== KONTEN UTAMA ===== -->
    <main class="main">
        <div class="container-admin">

            <!-- HEADER ADMIN -->
            <div class="topbar">
                <div>
                    <h5>@yield('heading')</h5>
                    {{-- <small>@yield('subheading', 'Panel Administrator CineHybrid')</small> --}}
                </div>

                <div class="topbar-right">
                    <div class="admin-profile">
                        <div>
                            <div class="name">{{ auth()->user()->nama }}</div>
                            <span class="role">Administrator</span>
                        </div>

                        <div class="avatar">
                            {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ISI HALAMAN -->
            @yield('content')

        </div>
    </main>

    <!-- ===== NAVIGASI MOBILE ===== -->
    <nav class="bottom-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <a href="{{ route('admin.film.index') }}" class="{{ request()->routeIs('admin.film.*') ? 'active' : '' }}">
            <i class="fa-solid fa-film"></i> Film
        </a>

        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button type="submit">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>