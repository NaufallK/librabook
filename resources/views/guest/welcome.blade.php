<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'LibraBook') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102E68;
            --blue: #1760B5;
            --light-blue: #F3F7FC;
            --text-dark: #1E293B;
            --text-muted: #64748B;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #fff;
            color: var(--text-dark);
        }

        /* Navbar */
        .guest-navbar {
            background: linear-gradient(120deg, #102E68, #1760B5);
            padding: 17px 0;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,.15);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            color: white;
            letter-spacing: -.5px;
        }

        .auth-nav {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .auth-nav .nav-auth-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: .2s;
        }

        .auth-nav .nav-auth-link:hover {
            background: rgba(255,255,255,.13);
        }

        .auth-nav .nav-auth-link.active {
            background: white;
            color: var(--navy);
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(120deg, #F3F7FC 0%, #E8F1FC 100%);
            padding: 90px 0;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #DBEAFE;
            color: #174A91;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero-title {
            font-size: clamp(35px, 5vw, 55px);
            font-weight: 800;
            color: var(--navy);
            line-height: 1.2;
            letter-spacing: -1.8px;
        }

        .hero-description {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.8;
            max-width: 520px;
            margin-top: 20px;
        }

        .btn-primary-custom {
            background: var(--blue);
            color: white;
            border: 1px solid var(--blue);
            padding: 13px 24px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            border: 1px solid #CBD5E1;
            color: var(--navy);
            padding: 13px 24px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            transition: .2s;
        }

        .btn-outline-custom:hover {
            background: white;
            border-color: var(--blue);
            color: var(--blue);
        }

        /* Hero Illustration */
        .hero-illustration {
            position: relative;
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-circle {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: linear-gradient(135deg, #D6E7FA, #B7D2F2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-circle i {
            font-size: 145px;
            color: var(--navy);
            filter: drop-shadow(8px 12px 8px rgba(16,46,104,.15));
        }

        .floating-card {
            position: absolute;
            background: white;
            border-radius: 12px;
            padding: 13px 17px;
            box-shadow: 0 8px 30px rgba(16,46,104,.10);
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
        }

        .floating-card i {
            font-size: 22px;
            color: var(--blue);
        }

        .floating-card.one {
            top: 40px;
            right: 0;
        }

        .floating-card.two {
            bottom: 40px;
            left: 0;
        }

        /* Features */
        .features-section {
            padding: 80px 0;
        }

        .section-title {
            color: var(--navy);
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .section-description {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .feature-card {
            height: 100%;
            padding: 28px;
            border: 1px solid #E5EAF1;
            border-radius: 14px;
            background: white;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(16,46,104,.08);
            border-color: #C7DAF3;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            background: #EAF2FC;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.8;
            margin: 0;
        }

        /* CTA */
        .cta-section {
            padding: 20px 0 80px;
        }

        .cta-card {
            background: linear-gradient(120deg, #102E68, #1760B5);
            padding: 50px 30px;
            border-radius: 18px;
            color: white;
            text-align: center;
        }

        .cta-card h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .cta-card p {
            color: #DCE9FA;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .cta-button {
            display: inline-block;
            padding: 12px 25px;
            background: white;
            color: var(--navy);
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .cta-button:hover {
            background: #EAF2FC;
            color: var(--navy);
        }

        /* Footer */
        .guest-footer {
            background: #F8FAFD;
            border-top: 1px solid #E8EDF4;
            padding: 25px 0;
        }

        .guest-footer p {
            color: var(--text-muted);
            font-size: 12px;
            margin: 0;
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 60px 0;
            }

            .hero-illustration {
                min-height: 280px;
                margin-top: 30px;
            }

            .book-circle {
                width: 220px;
                height: 220px;
            }

            .book-circle i {
                font-size: 110px;
            }

            .floating-card.one {
                right: 0;
            }

            .floating-card.two {
                left: 0;
            }

            .features-section {
                padding: 60px 0;
            }

            .brand-name {
                font-size: 18px;
            }
        }

        @media (max-width: 420px) {
            .auth-nav .nav-auth-link {
                padding: 9px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR GUEST -->
    <nav class="guest-navbar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">

                <a href="{{ url('/') }}"
                   class="d-flex align-items-center gap-3 text-decoration-none">

                    <div class="brand-logo">
                        <i class="bi bi-book-half text-white"></i>
                    </div>

                    <span class="brand-name">LibraBook</span>
                </a>

                <div class="auth-nav">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="nav-auth-link active">
                            <i class="bi bi-grid me-1"></i>
                            Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="nav-auth-link">
                                Login
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="nav-auth-link">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <span class="hero-badge">
                        <i class="bi bi-stars"></i>
                        SELAMAT DATANG DI LIBRABOOK
                    </span>

                    <h1 class="hero-title">
                        Temukan Dunia Baru Melalui Buku.
                    </h1>

                    <p class="hero-description">
                        Selamat datang di LibraBook, layanan perpustakaan
                        digital untuk membantu Anda mengakses dan mengelola
                        peminjaman buku dengan lebih mudah dan praktis.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        @guest
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="btn-primary-custom">
                                    Mulai Bergabung
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif

                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="btn-outline-custom">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login
                                </a>
                            @endif
                        @else
                            <a href="{{ url('/dashboard') }}"
                               class="btn-primary-custom">
                                Buka Dashboard
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-illustration">

                        <div class="book-circle">
                            <i class="bi bi-book-half"></i>
                        </div>

                        <div class="floating-card one">
                            <i class="bi bi-bookmark-star"></i>
                            <span>Jelajahi Buku</span>
                        </div>

                        <div class="floating-card two">
                            <i class="bi bi-journal-check"></i>
                            <span>Peminjaman Praktis</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section">
        <div class="container">

            <div class="text-center mb-5">
                <span class="hero-badge">
                    <i class="bi bi-grid"></i>
                    LAYANAN KAMI
                </span>

                <h2 class="section-title">
                    Kemudahan dalam Satu Platform
                </h2>

                <p class="section-description mt-2">
                    Nikmati kemudahan layanan perpustakaan melalui LibraBook.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-book"></i>
                        </div>

                        <h5>Informasi Buku</h5>

                        <p>
                            Dapatkan kemudahan dalam mengenal dan menemukan
                            koleksi buku perpustakaan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-journal-arrow-up"></i>
                        </div>

                        <h5>Peminjaman Buku</h5>

                        <p>
                            Ajukan peminjaman buku melalui sistem yang
                            praktis dan mudah digunakan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <h5>Riwayat Peminjaman</h5>

                        <p>
                            Pantau informasi dan status pengajuan
                            peminjaman buku Anda.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    @guest
        <section class="cta-section">
            <div class="container">
                <div class="cta-card">

                    <h2>Mulai Perjalanan Membacamu</h2>

                    <p>
                        Bergabunglah dengan LibraBook dan nikmati
                        kemudahan layanan perpustakaan.
                    </p>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="cta-button">
                            Daftar Sekarang
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @endif

                </div>
            </div>
        </section>
    @endguest

    <!-- FOOTER -->
    <footer class="guest-footer">
        <div class="container">
            <div class="d-flex flex-column flex-md-row
                        align-items-center justify-content-between gap-2">

                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-book-half text-primary"></i>
                    <span class="fw-bold text-dark small">LibraBook</span>
                </div>

                <p>
                    &copy; {{ date('Y') }} LibraBook.
                    All rights reserved.
                </p>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
