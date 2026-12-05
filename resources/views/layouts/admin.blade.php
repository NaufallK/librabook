<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LibraBook Admin')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Tailwind Configuration -->
    <script>
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'navy-primary': '#102E68',
                        'royal-secondary': '#1760B5',
                        'light-accent': '#4B91E3',
                        'ice-blue': '#F3F7FC',

                        'status-available': '#16A34A',
                        'status-available-bg': '#DCFCE7',
                        'on-status-available': '#0B2D19',

                        'status-borrowed': '#D97706',
                        'status-borrowed-bg': '#FEF3C7',
                        'on-status-borrowed': '#461F09',

                        'light-primary': '#102E68',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#DAE2FF',
                        'light-on-primary-container': '#001946',

                        'light-secondary': '#1760B5',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#D6E3FF',
                        'light-on-secondary-container': '#003063',

                        'light-tertiary': '#4B91E3',
                        'light-on-tertiary': '#282828',
                        'light-tertiary-container': '#EBF1FF',
                        'light-on-tertiary-container': '#00315D',

                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',

                        'light-background': '#FFFFFF',
                        'light-on-background': '#1A1B20',
                        'light-surface': '#FFFFFF',
                        'light-surface-dim': '#E3E2E7',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F3F7FC',
                        'light-surface-container': '#EBF1FF',
                        'light-surface-container-high': '#E1E2ED',
                        'light-surface-container-highest': '#D6E3FF',

                        'light-on-surface': '#102E68',
                        'light-on-surface-muted': '#444650',
                        'light-surface-variant': '#F3F7FC',
                        'light-on-surface-variant': '#444650',
                        'light-outline': '#747781',
                        'light-outline-variant': '#D6E3FF',

                        'light-inverse-surface': '#102E68',
                        'light-inverse-on-surface': '#FFFFFF',
                        'light-inverse-primary': '#B1C5FF',

                        'dark-primary': '#B1C5FF',
                        'dark-on-primary': '#0F2D67',
                        'dark-primary-container': '#102E68',
                        'dark-on-primary-container': '#DAE2FF',
                        'dark-secondary': '#A9C7FF',
                        'dark-on-secondary': '#003063',
                        'dark-secondary-container': '#1760B5',
                        'dark-on-secondary-container': '#D6E3FF',
                        'dark-tertiary': '#A3C9FF',
                        'dark-on-tertiary': '#00315D',
                        'dark-tertiary-container': '#004883',
                        'dark-on-tertiary-container': '#D3E3FF',
                        'dark-on-tertiary-container': '#D3E3FF',
                        'dark-error': '#FFB4AB',
                        'dark-on-error': '#690005',
                        'dark-error-container': '#93000A',
                        'dark-on-error-container': '#FFDAD6',
                        'dark-background': '#0B162C',
                        'dark-on-background': '#F3F7FC',
                        'dark-surface': '#102E68',
                        'dark-surface-dim': '#0B162C',
                        'dark-surface-bright': '#1D3E7E',
                        'dark-surface-container-lowest': '#081122',
                        'dark-surface-container-low': '#102E68',
                        'dark-surface-container': '#16387A',
                        'dark-surface-container-high': '#1E448C',
                        'dark-surface-container-highest': '#26509E',
                        'dark-on-surface': '#FFFFFF',
                        'dark-on-surface-muted': '#D6E3FF',
                        'dark-surface-variant': '#1E448C',
                        'dark-on-surface-variant': '#D6E3FF',
                        'dark-outline': '#778FCF',
                        'dark-outline-variant': '#2B447F',
                        'dark-inverse-surface': '#FFFFFF',
                        'dark-inverse-on-surface': '#102E68',
                        'dark-inverse-primary': '#102E68',
                    },

                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },

                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section-sm': '48px',
                        'section-lg': '72px',
                        'page-margin': '24px',
                    },

                    fontFamily: {
                        'display': ['Poppins', 'sans-serif'],
                        'headline': ['Poppins', 'sans-serif'],
                        'title': ['Poppins', 'sans-serif'],
                        'body': ['Inter', 'sans-serif'],
                        'label': ['Inter', 'sans-serif'],
                        'mono': ['Source Code Pro', 'monospace'],
                    },

                    fontSize: {
                        'display-lg': ['48px', { lineHeight: '58px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg-mobile': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '700' }],
                        'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
                        'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
                        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
                    },

                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '250ms',
                    },

                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                    },

                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                    },
                },
            },
        };
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Admin Layout CSS -->
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: #F3F7FC;
            font-family: 'Inter', sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .admin-sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            height: 100vh;
            overflow-y: auto;
            background: #102E68;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            flex-shrink: 0;
        }

        .admin-content-wrapper {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            width: 100%;
        }

        .admin-content-wrapper > footer {
            margin-top: 32px;
            flex-shrink: 0;
        }

        #admin-sidebar-overlay {
            display: none;
        }

        @media (max-width: 1023px) {
            .admin-layout {
                display: block;
            }

            .admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px;
                min-width: 280px;
                height: 100vh;
                min-height: 100vh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform 250ms ease;
                z-index: 1001;
            }

            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }

            #admin-sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.45);
                z-index: 1000;
            }

            .admin-content-wrapper {
                width: 100%;
            }
        }
    </style>

    @yield('styles')
</head>

<body>

    <div class="admin-layout">

        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Overlay Mobile -->
        <div id="admin-sidebar-overlay" onclick="toggleAdminSidebar()"></div>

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

    <!-- Admin JavaScript -->
    <script>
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

        function toggleDropdown(openId, closeId) {
            const openEl = document.getElementById(openId);
            const closeEl = document.getElementById(closeId);

            if (closeEl && !closeEl.classList.contains('hidden')) {
                closeEl.classList.add('hidden');
            }

            if (openEl) {
                openEl.classList.toggle('hidden');
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('admin-sidebar');
                const overlay = document.getElementById('admin-sidebar-overlay');

                if (sidebar) {
                    sidebar.classList.remove('mobile-open');
                }

                if (overlay) {
                    overlay.classList.remove('active');
                }
            }
        });
    </script>

    @yield('scripts')

</body>
</html>
