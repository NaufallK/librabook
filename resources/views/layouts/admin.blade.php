<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LibraBook Admin')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy-primary: #102E68;
            --royal-secondary: #1760B5;
            --light-accent: #4B91E3;
            --ice-blue: #F3F7FC;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 82px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--ice-blue);
            font-family: 'Inter', sans-serif;
        }

        /* Main Layout */
        .admin-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar Desktop */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overflow-x: hidden;
            background: var(--navy-primary);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 1050;
            transition: width .25s ease, min-width .25s ease, transform .25s ease;
        }

        /* Sidebar Collapsed */
        .admin-layout.sidebar-collapsed .admin-sidebar {
            width: var(--sidebar-collapsed-width);
            min-width: var(--sidebar-collapsed-width);
        }

        .admin-content-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 28px 32px;
        }

        #admin-sidebar-overlay {
            display: none;
        }

        /* Sidebar Content When Collapsed */
        .admin-layout.sidebar-collapsed .sidebar-brand {
            padding: 16px 18px !important;
        }

        .admin-layout.sidebar-collapsed .sidebar-brand > a {
            justify-content: center;
        }

        .admin-layout.sidebar-collapsed .sidebar-label {
            display: none !important;
        }

        .admin-layout.sidebar-collapsed .admin-nav-link {
            justify-content: center;
            padding: 12px 8px;
        }

        .admin-layout.sidebar-collapsed .sidebar-toggle-btn {
            transform: rotate(180deg);
        }

        /* General */
        .text-navy {
            color: var(--navy-primary) !important;
        }

        .bg-navy {
            background-color: var(--navy-primary) !important;
        }

        .btn-navy {
            background: var(--navy-primary);
            color: white;
            border: none;
        }

        .btn-navy:hover {
            background: var(--royal-secondary);
            color: white;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        /* Tablet and Mobile */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px;
                min-width: 280px;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform .25s ease;
                z-index: 1050;
            }

            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }

            /* Disable desktop collapse on mobile */
            .admin-layout.sidebar-collapsed .admin-sidebar {
                width: 280px;
                min-width: 280px;
            }

            .admin-layout.sidebar-collapsed .sidebar-label {
                display: initial !important;
            }

            .admin-layout.sidebar-collapsed .sidebar-brand > a {
                justify-content: flex-start;
            }

            .admin-layout.sidebar-collapsed .admin-nav-link {
                justify-content: flex-start;
                padding: 12px 14px;
            }

            #admin-sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                z-index: 1040;
            }

            .admin-content-wrapper {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .admin-main {
                padding: 18px 14px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>

    <div class="admin-layout">

        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Mobile Overlay -->
        <div id="admin-sidebar-overlay"
             onclick="toggleAdminSidebar()"></div>

        <!-- Main Content -->
        <div class="admin-content-wrapper">

            <!-- Header -->
            @include('admin.partials.header')

            <!-- Page Content -->
            <main class="admin-main">
                @yield('content')
            </main>

            <!-- Footer -->
            @include('admin.partials.footer')

        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle sidebar mobile
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');

            if (sidebar) {
                sidebar.classList.toggle('mobile-open');
            }

            if (overlay) {
                overlay.classList.toggle('active');
            }
        }

        // Toggle sidebar desktop
        function toggleDesktopSidebar() {
            const layout = document.querySelector('.admin-layout');

            if (layout) {
                layout.classList.toggle('sidebar-collapsed');
            }
        }

        // Tutup sidebar mobile dengan tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.getElementById('admin-sidebar')
                    ?.classList.remove('mobile-open');

                document.getElementById('admin-sidebar-overlay')
                    ?.classList.remove('active');
            }
        });
    </script>

    @yield('scripts')

</body>
</html>
