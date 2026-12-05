<header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">

        <!-- Left: Mobile Sidebar Toggle + Breadcrumb, Page Title & Description -->
        <div class="flex items-center gap-gutter-md min-w-0">
            <button
                type="button"
                aria-label="Buka menu navigasi admin"
                onclick="toggleAdminSidebar()"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change shrink-0"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>

            <div class="flex flex-col min-w-0">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-body text-label-sm text-light-on-surface-muted">
                    <a href="{{ route('dashboard') }}" class="hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                        Dashboard
                    </a>
                    <span aria-hidden="true">/</span>
                    <span class="text-light-secondary">
                        @yield('breadcrumb', 'Dashboard')
                    </span>
                </nav>

                <h1 class="font-headline text-title-lg text-light-on-surface">
                    @yield('page-title', 'Dashboard')
                </h1>

                <p class="font-body text-body-sm text-light-on-surface-muted truncate">
                    @yield('page-description', 'Kelola sistem perpustakaan Librabook.')
                </p>
            </div>
        </div>

        <!-- Right: Notification + Admin Profile -->
        <div class="flex items-center gap-gutter-md shrink-0">

            <!-- Notification -->
            <div class="relative">
                <button
                    type="button"
                    aria-label="Notifikasi admin"
                    onclick="toggleDropdown('admin-notif-dropdown', 'admin-profile-dropdown')"
                    class="relative inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface-muted hover:bg-light-surface-container-low hover:text-light-secondary transition-colors duration-state-change ease-state-change"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
                </button>

                <div id="admin-notif-dropdown" class="hidden absolute right-0 mt-gutter-xs w-80 rounded-lg bg-light-surface border border-light-outline-variant shadow-lg p-gutter-md flex flex-col gap-gutter-sm z-50">
                    <div class="flex items-center justify-between pb-gutter-xs border-b border-light-outline-variant">
                        <span class="font-title text-label-lg text-light-on-surface">Notifikasi Sistem</span>
                        <span class="px-2 py-0.5 rounded-full bg-light-surface-container-low text-light-secondary font-label text-label-sm tabular-nums">4 Baru</span>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <div class="p-gutter-sm rounded-md bg-light-surface-container-low">
                            <p class="font-label text-label-md text-light-on-surface">18 Reservasi Menunggu</p>
                            <p class="font-body text-body-sm text-light-on-surface-muted mt-0.5">
                                Segera tinjau pengajuan reservasi baru dari anggota.
                            </p>
                        </div>

                        <div class="p-gutter-sm rounded-md bg-light-surface-container-low">
                            <p class="font-label text-label-md text-light-on-surface">Stok Buku Menipis</p>
                            <p class="font-body text-body-sm text-light-on-surface-muted mt-0.5">
                                "Negeri 5 Menara" saat ini berstatus habis.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Profile -->
            <div class="relative">
                <button
                    type="button"
                    onclick="toggleDropdown('admin-profile-dropdown', 'admin-notif-dropdown')"
                    class="inline-flex items-center gap-gutter-sm pl-1.5 pr-gutter-sm py-1 rounded-md border border-light-outline-variant bg-light-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change"
                >
                    <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm flex items-center justify-center shrink-0">
                        {{ collect(explode(' ', Auth::user()->name))->map(fn ($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                    </div>

                    <div class="hidden sm:flex flex-col items-start text-left">
                        <span class="font-label text-label-md text-light-on-surface leading-tight">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="font-body text-label-sm text-light-on-surface-muted leading-tight">
                            Administrator
                        </span>
                    </div>

                    <span class="material-symbols-outlined text-title-md text-light-on-surface-muted" aria-hidden="true">expand_more</span>
                </button>

                <div id="admin-profile-dropdown" class="hidden absolute right-0 mt-gutter-xs w-48 rounded-lg bg-light-surface border border-light-outline-variant shadow-lg py-gutter-xs z-50">
                    <a href="#" class="flex items-center gap-gutter-sm px-gutter-md py-2 font-body text-body-sm text-light-on-surface hover:bg-light-surface-container-low">
                        <span class="material-symbols-outlined text-title-md text-light-secondary" aria-hidden="true">settings</span>
                        <span>Pengaturan Sistem</span>
                    </a>

                    <div class="border-t border-light-outline-variant my-gutter-xs"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-md py-2 font-body text-body-sm text-light-error hover:bg-light-surface-container-low">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
