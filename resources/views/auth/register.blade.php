<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Rekomendasi Film</title>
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
                    <i class="fa-solid fa-film text-danger fs-2 mb-2"></i>
                    <h4 class="fw-bold mb-1">Daftar Akun Pengguna</h4>
                    <p class="text-secondary small mb-0">Buat akun untuk mulai menggunakan sistem</p>
                </div>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label small text-secondary">Nama</label>
                        <input type="text" id="nama" name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small text-secondary">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="nama@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small text-secondary">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small text-secondary">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-red w-100 py-2 mb-3">
                        Daftar Akun
                    </button>

                    <div class="text-center small text-secondary">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-danger text-decoration-none fw-medium">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>