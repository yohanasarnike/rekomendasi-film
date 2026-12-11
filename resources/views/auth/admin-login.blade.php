<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Rekomendasi Film</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f0f;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card-auth {
            background-color: #181818;
            border: 1px solid #2b2b2b;
            border-radius: 12px;
        }

        .form-control {
            background-color: #222222;
            border: 1px solid #383838;
            color: #ffffff;
        }

        .form-control:focus {
            background-color: #222222;
            border-color: #e50914;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(229, 9, 20, 0.25);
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

        .btn-red {
            transition: .3s ease;
        }

        .btn-red:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(229, 9, 20, .2);
        }

        .admin-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(229, 9, 20, 0.12);
            border-radius: 50%;
            margin: 0 auto 15px;
        }

        /* ANIMATION */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi kartu login */
        .card-auth {
            animation: fadeUp .9s ease forwards;
        }

        /* Menghormati pengaturan reduce motion */
        @media (prefers-reduced-motion: reduce) {
            .card-auth {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card card-auth p-4 p-md-5 shadow">

                    <div class="text-center mb-4">

                        <div class="admin-icon">
                            <i class="fa-solid fa-user-shield text-danger fs-2"></i>
                        </div>

                        <h4 class="fw-bold mb-1">Login Admin</h4>

                        <p class="text-secondary small mb-0">
                            Masuk ke halaman administrator
                        </p>

                    </div>

                    @if (session('success'))
                        <div class="alert alert-success small">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small text-secondary">
                                Email Admin
                            </label>

                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                placeholder="admin@email.com" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small text-secondary">
                                Password
                            </label>

                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Masukkan password" required>
                        </div>

                        <button type="submit" class="btn btn-red w-100 py-2 mb-3">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>
                            Login sebagai Admin
                        </button>

                        <div class="text-center small text-secondary">
                            Bukan admin?
                            <a href="{{ route('login') }}" class="text-danger text-decoration-none fw-medium">
                                Login sebagai pengguna
                            </a>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>

</body>

</html>
