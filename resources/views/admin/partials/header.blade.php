<header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">

        <!-- Left: Mobile Toggle + Page Information -->
        <div class="flex items-center gap-gutter-md min-w-0">

            <button
                type="button"
                aria-label="Buka menu navigasi admin"
                onclick="toggleAdminSidebar()"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low shrink-0"
            >
                <span class="material-symbols-outlined">menu</span>
            </button>

            <div class="flex flex-col min-w-0">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-body text-label-sm text-light-on-surface-muted">
                    <a href="{{ route('dashboard') }}" class="hover:text-light-secondary">
                        Dashboard
                    </a>

                    @if(trim($__env->yieldContent('breadcrumb', 'Dashboard')) !== 'Dashboard')
                        <span>/</span>
                        <span class="text-light-secondary">
                            @yield('breadcrumb')
                        </span>
                    @endif
                </nav>

                <h1 class="font-headline text-title-lg text-light-on-surface">
                    @yield('page-title', 'Dashboard')
                </h1>

                <p class="font-body text-body-sm text-light-on-surface-muted">
                    @yield('page-description', 'Kelola sistem perpustakaan Librabook.')
                </p>
            </div>
        </div>

        <!-- Right: Admin Profile -->
        <div class="flex items-center shrink-0">

            <div class="relative">
                <button
                    type="button"
                    onclick="toggleDropdown('admin-profile-dropdown', 'admin-notif-dropdown')"
                    class="inline-flex items-center gap-gutter-sm pl-1.5 pr-gutter-sm py-1 rounded-md border border-light-outline-variant bg-light-surface hover:bg-light-surface-container-low"
                >
                    <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm flex items-center justify-center shrink-0">
                        {{ collect(explode(' ', Auth::user()->name))->map(fn ($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                    </div>

                    <div class="hidden sm:flex flex-col items-start text-left">
                        <span class="font-label text-label-md text-light-on-surface leading-tight">
                            {{ Auth::user()->name }}
                        </span>

                        <span class="font-body text-label-sm text-light-on-surface-muted leading-tight">
                            {{ ucfirst(Auth::user()->role?->name ?? 'Pengguna') }}
                        </span>
                    </div>

                    <span class="material-symbols-outlined text-title-md text-light-on-surface-muted">
                        expand_more
                    </span>
                </button>

                <!-- Profile Dropdown -->
                <div
                    id="admin-profile-dropdown"
                    class="hidden absolute right-0 mt-gutter-xs w-48 rounded-lg bg-light-surface border border-light-outline-variant shadow-lg py-gutter-xs z-50"
                >
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="w-full flex items-center gap-gutter-sm px-gutter-md py-2 font-body text-body-sm text-light-error hover:bg-light-surface-container-low"
                        >
                            <span class="material-symbols-outlined text-title-md">logout</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
