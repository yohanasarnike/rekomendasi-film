
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - CineHybrid</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #080808;
            color: white;
            overflow-x: hidden;
        }

        /* BACKGROUND */
        .login-background {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 110px 20px 50px;

            background:
                linear-gradient(
                    to bottom,
                    rgba(0,0,0,.65),
                    rgba(25,0,5,.82),
                    rgba(0,0,0,.94)
                ),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba')
                center/cover no-repeat fixed;
        }

        /* NAVBAR */
        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 25px 6.5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .logo {
            color: #e50914;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1.5px;
            text-decoration: none;
        }

        .back-home {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .3s;
        }

        .back-home:hover {
            color: #f04452;
        }

        /* LOGIN CARD */
        .login-wrapper {
            width: 100%;
            max-width: 460px;
            animation: fadeUp .9s ease forwards;
        }

        .card-auth {
            background: rgba(15, 15, 15, .88);
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 15px;
            padding: 42px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(229,9,20,.13);
            border: 1px solid rgba(229,9,20,.3);
            border-radius: 16px;
            margin: 0 auto 20px;
            color: #f04452;
            font-size: 28px;
        }

        .login-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .login-description {
            color: #aaa;
            font-size: 13px;
            line-height: 1.7;
        }

        /* FORM */
        .form-label {
            color: #ddd;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .form-control {
            background: #202020;
            border: 1px solid #3a3a3a;
            border-radius: 7px;
            color: white;
            padding: 13px 15px;
            font-size: 13px;
        }

        .form-control::placeholder {
            color: #777;
        }

        .form-control:focus {
            background: #202020;
            border-color: #e50914;
            color: white;
            box-shadow: 0 0 0 3px rgba(229,9,20,.15);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            font-size: 12px;
        }

        /* BUTTON */
        .btn-red {
            background: #e50914;
            border: none;
            border-radius: 7px;
            color: white;
            font-weight: 700;
            font-size: 14px;
            padding: 14px;
            transition: .3s;
        }

        .btn-red:hover {
            background: #b20710;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(229,9,20,.2);
        }

        .register-link {
            color: #f04452;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link:hover {
            color: #ff6973;
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            background: #333;
            margin: 25px 0;
        }

        .footer-text {
            color: #777;
            font-size: 11px;
            text-align: center;
            margin-top: 25px;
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

        /* TABLET */
        @media (max-width: 768px) {
            .navbar {
                padding: 22px 5%;
            }

            .logo {
                font-size: 24px;
            }

            .login-wrapper {
                max-width: 430px;
            }

            .card-auth {
                padding: 35px;
            }
        }

        /* HP */
        @media (max-width: 480px) {
            .navbar {
                padding: 20px 5%;
            }

            .logo {
                font-size: 20px;
            }

            .back-home {
                font-size: 12px;
            }

            .login-background {
                padding: 100px 18px 35px;
                background-attachment: scroll;
            }

            .card-auth {
                padding: 30px 23px;
                border-radius: 12px;
            }

            .login-title {
                font-size: 26px;
            }

            .login-description {
                font-size: 12px;
            }

            .brand-icon {
                width: 57px;
                height: 57px;
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-wrapper {
                animation: none;
            }

            .btn-red {
                transition: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">
            CINEHYBRID
        </a>

        <a href="{{ url('/') }}" class="back-home">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Back to Home
        </a>
    </nav>

    <!-- LOGIN SECTION -->
    <section class="login-background">

        <div class="login-wrapper">

            <div class="card-auth">

                <!-- LOGIN HEADER -->
                <div class="text-center mb-4">

                    <div class="brand-icon">
                        <i class="fa-solid fa-clapperboard"></i>
                    </div>

                    <h1 class="login-title">
                        Welcome Back!
                    </h1>

                    <p class="login-description">
                        Sign in to discover movies made for your taste.
                        Your next favorite movie is waiting.
                    </p>

                </div>

                <!-- SUCCESS MESSAGE -->
                @if(session('success'))
                    <div class="alert alert-success small">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- LOGIN FORM -->
                <form action="{{ route('login.post') }}" method="POST">

                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            required
                            autofocus
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            required
                        >

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- LOGIN BUTTON -->
                    <button type="submit" class="btn btn-red w-100">

                        Sign In
                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </button>

                    <div class="divider"></div>

                    <!-- REGISTER LINK -->
                    <div class="text-center small text-secondary">

                        Don't have an account?

                        <a href="{{ route('register') }}" class="register-link">
                            Sign Up
                        </a>

                    </div>

                </form>

            </div>

            <p class="footer-text">
                © {{ date('Y') }} CineHybrid. Movie Recommendation System.
            </p>

        </div>

    </section>

</body>
</html>
