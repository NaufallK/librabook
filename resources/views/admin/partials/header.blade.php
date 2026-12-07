@php
    $user = Auth::user();
    $isPetugas = $user->hasRole('petugas');
@endphp

<header class="admin-header sticky-top bg-white border-bottom shadow-sm">
    <div class="container-fluid px-4 py-3">
        <div class="d-flex align-items-center justify-content-between gap-3">

            {{-- Kiri: Toggle dan informasi halaman --}}
            <div class="d-flex align-items-center gap-3 min-w-0">

                <button
                    type="button"
                    class="btn btn-outline-primary d-lg-none"
                    onclick="toggleAdminSidebar()"
                    aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div class="min-w-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}"
                                   class="text-decoration-none">
                                    Dashboard
                                </a>
                            </li>

                            @hasSection('breadcrumb')
                                <li class="breadcrumb-item active"
                                    aria-current="page">
                                    @yield('breadcrumb')
                                </li>
                            @endif
                        </ol>
                    </nav>

                    <h5 class="fw-bold text-navy mb-1">
                        @yield('page-title', 'Dashboard')
                    </h5>

                    <p class="text-secondary small mb-0">
                        @yield(
                            'page-description',
                            $isPetugas
                                ? 'Kelola sistem perpustakaan LibraBook.'
                                : 'Selamat datang di layanan perpustakaan LibraBook.'
                        )
                    </p>
                </div>
            </div>

            {{-- Kanan: Profil --}}
            <div class="d-flex align-items-center flex-shrink-0">

                <div class="dropdown">
                    <button
                        type="button"
                        class="btn btn-light border d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <div class="admin-avatar">
                            {{ collect(explode(' ', $user->name))->map(fn ($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                        </div>

                        <div class="text-start d-none d-sm-block">
                            <div class="fw-semibold small text-dark">
                                {{ $user->name }}
                            </div>

                            <div class="text-secondary" style="font-size: 11px;">
                                {{ $isPetugas ? 'Petugas' : 'Anggota' }}
                            </div>
                        </div>

                        <i class="bi bi-chevron-down small"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li>
                            <h6 class="dropdown-header">
                                Akun Pengguna
                            </h6>
                        </li>

                        <li>
                            <div class="dropdown-item-text">
                                <div class="fw-semibold text-dark">
                                    {{ $user->name }}
                                </div>
                                <small class="text-muted">
                                    {{ $user->email }}
                                </small>
                            </div>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</header>

<style>
    .admin-header {
        z-index: 100;
    }

    .admin-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #102E68;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .admin-header .breadcrumb {
        font-size: 12px;
    }

    .admin-header .breadcrumb-item.active {
        color: #64748b;
    }

    .admin-header .dropdown-item-text {
        padding: 8px 16px;
    }

    @media (max-width: 576px) {
        .admin-header .container-fluid {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
    }
</style>
