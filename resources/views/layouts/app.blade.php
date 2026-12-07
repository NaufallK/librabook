<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LibraBook')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f7f9fc;
            color: #1e293b;
        }

        /* Navbar */
        .main-navbar {
            background: linear-gradient(110deg, #102e68, #1760b5);
            min-height: 72px;
            box-shadow: 0 3px 15px rgba(16, 46, 104, 0.15);
            padding: 10px 0;
        }

        /* Brand */
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #fff !important;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.17);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 11px;
            font-size: 19px;
        }

        .brand-subtitle {
            display: block;
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 0.3px;
            color: rgba(255, 255, 255, 0.75);
            margin-top: 2px;
        }

        /* Navigation */
        .navbar-nav {
            align-items: center;
            gap: 8px;
        }

        .main-navbar .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 16px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .main-navbar .nav-link:hover {
            color: #fff !important;
            background: rgba(255, 255, 255, 0.12);
        }

        /* Active Login/Register */
        .main-navbar .nav-link.active-link {
            background: #fff;
            color: #174b91 !important;
            box-shadow: 0 2px 7px rgba(0, 0, 0, 0.08);
        }

        .main-navbar .nav-link.active-link:hover {
            background: #f1f5f9;
            color: #174b91 !important;
        }

        /* Mobile Toggle */
        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 7px 10px;
            box-shadow: none !important;
        }

        .navbar-toggler-icon {
            width: 20px;
            height: 20px;
        }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid #e8edf4;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.12);
            margin-top: 10px !important;
        }

        .dropdown-item {
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background: #f1f5fb;
        }

        .user-avatar {
            width: 29px;
            height: 29px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 50%;
            margin-right: 7px;
        }

        /* Main Content */
        main {
            min-height: calc(100vh - 72px);
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                padding-top: 14px;
            }

            .navbar-nav {
                align-items: stretch;
                gap: 4px;
            }

            .main-navbar .nav-link {
                padding: 11px 13px !important;
            }

            .navbar-nav .nav-item {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
        <div class="container">

            <!-- Brand -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <span class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </span>

                <span>
                    LibraBook
                    <span class="brand-subtitle">
                        Sistem Informasi Perpustakaan
                    </span>
                </span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto">

                    @auth

                        <li class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">

                                <span class="user-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </span>

                                {{ Auth::user()->name }}

                                <span class="badge bg-light text-primary ms-1">
                                    {{ Auth::user()->role->name }}
                                </span>

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2"></i>
                                        Dashboard
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>

                        </li>

                    @else

                        <!-- Login -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active-link' : '' }}"
                               href="{{ route('login') }}">

                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Login

                            </a>
                        </li>

                        <!-- Register -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active-link' : '' }}"
                               href="{{ route('register') }}">

                                <i class="bi bi-person-plus me-1"></i>
                                Register

                            </a>
                        </li>

                    @endauth

                </ul>

            </div>

        </div>
    </nav>

    <!-- Main Content -->
    <main class="container py-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
