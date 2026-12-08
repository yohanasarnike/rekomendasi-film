<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineHybrid - Movie Recommendation System</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #080808;
            color: white;
        }

        /* NAVBAR */
        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 25px 6.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 10;
        }

        .logo {
            color: #e50914;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1.5px;
            text-decoration: none;
        }

        .sign-in {
            background: #e50914;
            color: white;
            padding: 11px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .sign-in:hover,
        .btn-primary:hover {
            background: #b80710;
        }

        /* HERO */
        .hero {
            min-height: 100svh;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 120px 24px 80px;

            background:
                linear-gradient(to bottom,
                    rgba(0, 0, 0, .55),
                    rgba(30, 0, 5, .75),
                    #080808),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba') center/cover no-repeat;
        }

        .hero-content {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: clamp(36px, 4.2vw, 50px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #f52b35;
        }

        .subtitle {
            font-size: 15px;
            color: #e5e5e5;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        .description {
            color: #eeeeee;
            font-size: 15px;
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: .3s;
        }

        .btn-primary {
            background: #e50914;
            color: white;
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, .7);
            color: white;
            background: rgba(0, 0, 0, .3);
        }

        .btn-outline:hover {
            background: white;
            color: black;
        }

        /* ABOUT */
        .about {
            padding: 90px 8%;
            text-align: center;
            background: #080808;
        }

        .section-title {
            font-size: 34px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .section-title span {
            color: #e50914;
        }

        .about-text {
            max-width: 800px;
            margin: auto;
            color: #aaa;
            line-height: 1.8;
            font-size: 16px;
        }

        /* FEATURES */
        .features {
            padding: 40px 8% 90px;
            background: #080808;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 35px;
        }

        .feature-card {
            background: #191919;
            border: 1px solid #292929;
            border-radius: 12px;
            padding: 30px 25px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #e50914;
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #aaa;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            padding: 25px;
            text-align: center;
            color: #777;
            border-top: 1px solid #222;
            font-size: 13px;
        }

        /* Mencegah elemen melebar keluar layar */
        html {
            width: 100%;
            overflow-x: hidden;
        }

        body {
            width: 100%;
            overflow-x: hidden;
        }

        /* TABLET */
        @media (max-width: 768px) {

            .navbar {
                padding: 20px 5%;
            }

            .logo {
                font-size: 22px;
                letter-spacing: -1px;
            }

            .sign-in {
                padding: 10px 18px;
                font-size: 13px;
            }

            .hero {
                min-height: 90vh;
                padding: 110px 25px 65px;
                background-position: center;
            }

            .hero-content {
                width: 100%;
                max-width: 600px;
            }

            .hero h1 {
                font-size: clamp(34px, 6vw, 48px);
                line-height: 1.2;
                letter-spacing: -1.5px;
            }

            .subtitle {
                font-size: 18px;
                margin-bottom: 25px;
            }

            .description {
                font-size: 14px;
                line-height: 1.7;
            }

            .about {
                padding: 65px 7%;
            }

            .about-text {
                font-size: 14px;
            }

            .features {
                padding: 35px 7% 65px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }

            .feature-card {
                padding: 23px 18px;
            }

            .feature-card h3 {
                font-size: 16px;
            }

            .feature-card p {
                font-size: 13px;
            }
        }


        /* HP */
        @media (max-width: 480px) {

            .navbar {
                padding: 18px 5%;
            }

            .logo {
                font-size: 19px;
                letter-spacing: -0.8px;
            }

            .sign-in {
                padding: 9px 15px;
                font-size: 12px;
            }

            .hero {
                min-height: 85vh;
                padding: 105px 20px 55px;
                background-position: center;
            }

            .hero h1 {
                font-size: 34px;
                line-height: 1.2;
                letter-spacing: -1px;
                margin-bottom: 18px;
            }

            .subtitle {
                font-size: 15px;
                margin-bottom: 22px;
            }

            .description {
                font-size: 13px;
                line-height: 1.7;
                margin-bottom: 25px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .btn {
                width: 100%;
                text-align: center;
                padding: 14px 18px;
                font-size: 14px;
                background: #e50914;
            }

            .about {
                padding: 55px 22px;
            }

            .section-title {
                font-size: 25px;
                line-height: 1.3;
            }

            .about-text {
                font-size: 13px;
                line-height: 1.8;
            }

            .features {
                padding: 25px 20px 55px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
                gap: 15px;
                margin-top: 25px;
            }

            .feature-card {
                padding: 25px 22px;
            }

            .feature-icon {
                font-size: 28px;
            }

            .feature-card h3 {
                font-size: 17px;
            }

            .feature-card p {
                font-size: 13px;
                line-height: 1.7;
            }

            footer {
                padding: 20px 15px;
                font-size: 11px;
            }
        }

        /* LAPTOP KECIL */
        @media (min-width: 769px) and (max-width: 1200px) {
            .hero-content {
                max-width: 750px;
            }

            .hero h1 {
                font-size: clamp(38px, 5vw, 54px);
            }

            .subtitle {
                font-size: 19px;
            }

            .description {
                font-size: 14px;
            }
        }

        /* HP KECIL */
        @media (max-width: 360px) {

            .logo {
                font-size: 17px;
            }

            .sign-in {
                padding: 8px 12px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .subtitle {
                font-size: 14px;
            }
        }


        /* SCROLL REVEAL ANIMATION */
        .reveal {
            opacity: 0;
            transform: translateY(45px);
            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Animasi bertahap untuk card */
        .feature-card.reveal:nth-child(2) {
            transition-delay: 0.15s;
        }

        .feature-card.reveal:nth-child(3) {
            transition-delay: 0.3s;
        }

        /* Menghormati pengaturan pengurangan animasi */
        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="logo"></a>

        <a href="{{ url('/register') }}" class="btn btn-outline">
            Sign Up
        </a>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">

            <h1>
                Discover Movies That
                <span> Match Your Taste.</span>
            </h1>

            <p class="subtitle">
                Your preferences. Your movies. Your entertainment.
            </p>

            {{-- <p class="description">
                Temukan rekomendasi film yang sesuai dengan selera kamu.
                CineHybrid menggabungkan metode Knowledge-Based dan
                Content-Based Filtering untuk membantu kamu menemukan
                film yang tepat.
            </p> --}}

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Mulai Sekarang
                </a>
            </div>

        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about reveal">
        <h2 class="section-title">
            About <span>CineHybrid</span>
        </h2>

        <p class="about-text">
            CineHybrid merupakan sistem rekomendasi film yang dirancang
            untuk membantu pengguna menemukan film berdasarkan preferensi
            dan karakteristik film. Dengan menggabungkan Knowledge-Based
            Filtering dan Content-Based Filtering, sistem memberikan
            rekomendasi yang lebih relevan dengan minat pengguna.
        </p>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features reveal">
        <h2 class="section-title" style="text-align:center">
            Explore <span>Our Features</span>
        </h2>

        <div class="feature-grid">

            <div class="feature-card reveal">
                <div class="feature-icon">🎬</div>
                <h3>Movie Preferences</h3>
                <p>
                    Pilih genre, tahun rilis, rating, bahasa,
                    dan durasi film sesuai keinginanmu.
                </p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">✨</div>
                <h3>Movie Recommendations</h3>
                <p>
                    Temukan rekomendasi film berdasarkan
                    preferensi dan kemiripan karakteristik film.
                </p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">❤️</div>
                <h3>Favorite Movies</h3>
                <p>
                    Simpan film favorit agar lebih mudah
                    ditemukan dan ditonton kembali.
                </p>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} CineHybrid. Movie Recommendation System.
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const revealElements = document.querySelectorAll(".reveal");

            const observer = new IntersectionObserver((entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");

                        // Animasi hanya dijalankan sekali
                        observer.unobserve(entry.target);
                    }

                });

            }, {
                threshold: 0.15
            });

            revealElements.forEach((element) => {
                observer.observe(element);
            });

        });
    </script>


</body>

</html>
