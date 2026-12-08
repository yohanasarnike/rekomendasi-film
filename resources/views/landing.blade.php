<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Film</title>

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

            /* TAMBAHAN ANIMASI NAVBAR */
            animation: navbarEnter 1s ease both;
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

            /* TAMBAHAN ANIMASI BACKGROUND */
            background-size: 100% 100%, 100% 100%;
            animation: heroBackground 15s ease-in-out infinite alternate;
        }

        .hero-content {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;

            /* TAMBAHAN ANIMASI HERO */
            animation: heroEntrance 1s ease both;
        }

        .hero h1 {
            font-size: clamp(36px, 4.2vw, 50px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 22px;

            /* TAMBAHAN ANIMASI JUDUL */
            animation: fadeUp 1s ease .2s both;
        }

        .hero h1 span {
            color: #f52b35;
        }

        .subtitle {
            font-size: 15px;
            color: #e5e5e5;
            margin-bottom: 35px;
            line-height: 1.5;

            /* TAMBAHAN ANIMASI SUBTITLE */
            animation: fadeUp 1s ease .5s both;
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

            /* TAMBAHAN ANIMASI TOMBOL */
            animation: fadeUp 1s ease .8s both;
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

            /* TAMBAHAN TRANSISI TOMBOL */
            transition: transform .3s ease, box-shadow .3s ease, background .3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-4px) scale(1.04);
            box-shadow: 0 10px 30px rgba(229, 9, 20, .35);
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, .7);
            color: white;
            background: rgba(0, 0, 0, .3);

            /* TAMBAHAN TRANSISI SIGN UP */
            transition: all .3s ease;
        }

        .btn-outline:hover {
            background: white;
            color: black;
            transform: translateY(-3px);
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

        .feature-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f52b35;
            margin-bottom: 18px;
            transition: transform 0.3s ease;
        }

        .feature-icon svg {
            width: 38px;
            height: 38px;
            stroke: currentColor;
            stroke-width: 1.7;
            fill: none;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.12);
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

        /* TAMBAHAN ANIMASI HERO DAN NAVBAR */
        @keyframes navbarEnter {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroEntrance {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        @keyframes heroBackground {
            from {
                background-size: 100% 100%, 100% 100%;
            }

            to {
                background-size: 100% 100%, 110% 110%;
            }
        }

        /* Menghormati pengaturan pengurangan animasi */
        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .navbar,
            .hero-content,
            .hero h1,
            .subtitle,
            .hero-buttons {
                animation: none;
            }

            .hero {
                animation: none;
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
            About <span> CineHybrid </span>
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
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="M7 3v18M17 3v18M3 8h4M3 16h4M17 8h4M17 16h4" />
                    </svg>
                </div>
                <h3>Movie Preferences</h3>
                <p>
                    Pilih genre, tahun rilis, rating, bahasa,
                    dan durasi film sesuai keinginanmu.
                </p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                        <path d="m19 14 1.1 2.9L23 18l-2.9 1.1L19 22l-1.1-2.9L15 18l2.9-1.1L19 14Z" />
                    </svg>
                </div>
                <h3>Movie Recommendations</h3>
                <p>
                    Temukan rekomendasi film berdasarkan
                    preferensi dan kemiripan karakteristik film.
                </p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                </div>
                <h3>Movie Search</h3>
                <p>
                    Cari film dengan mudah berdasarkan
                    judul, genre, tahun rilis atau bahasa
                </p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Movie Recommendation System.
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
