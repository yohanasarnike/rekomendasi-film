<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rekomendasi Film</title>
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
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-auth p-4 p-md-5 shadow">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-clapperboard text-danger fs-2 mb-2"></i>
                    <h4 class="fw-bold mb-1">Login</h4>
                    <p class="text-secondary small mb-0">Masuk menggunakan email dan password Anda</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success small">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small text-secondary">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small text-secondary">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-red w-100 py-2 mb-3">
                        Login
                    </button>

                    <div class="text-center small text-secondary">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-danger text-decoration-none fw-medium">Daftar akun</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>