@extends('layouts.admin')

@section('title', 'Dashboard Petugas - LibraBook Admin')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard Petugas')
@section('page-description', 'Selamat datang di panel administrasi LibraBook.')

@section('content')

<style>
    .dashboard-welcome {
        background: linear-gradient(120deg, #102E68 0%, #1760B5 100%);
        border-radius: 18px;
        overflow: hidden;
        position: relative;
    }

    .dashboard-welcome::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -85px;
    }

    .dashboard-menu {
        border: 1px solid #E9EEF5;
        border-radius: 16px;
        transition: all .25s ease;
    }

    .dashboard-menu:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(16,46,104,.09) !important;
        border-color: #C9D9F0;
    }

    .dashboard-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard-link {
        text-decoration: none;
        font-size: .875rem;
        font-weight: 600;
    }
</style>

{{-- Welcome Card --}}
<div class="dashboard-welcome shadow-sm mb-4">
    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-inline-flex align-items-center gap-2 rounded-pill px-3 py-2 mb-3"
                     style="background: rgba(255,255,255,.15);">
                    <i class="bi bi-person-check-fill text-white"></i>
                    <span class="text-white small fw-semibold">Panel Petugas</span>
                </div>

                <h3 class="fw-bold text-white mb-2">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h3>

                <p class="text-white mb-0" style="opacity: .8;">
                    Anda login sebagai Petugas Perpustakaan.
                    Kelola koleksi buku, peminjaman, serah terima,
                    dan pengembalian melalui dashboard ini.
                </p>
            </div>

            <div class="col-md-4 d-none d-md-flex justify-content-end">
                <div class="rounded-4 d-flex align-items-center justify-content-center"
                     style="width: 110px; height: 110px; background: rgba(255,255,255,.14);">
                    <i class="bi bi-building text-white" style="font-size: 3.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Menu Utama --}}
<div class="mb-3">
    <h5 class="fw-bold mb-1" style="color: #102E68;">Menu Utama</h5>
    <p class="text-muted small mb-0">
        Akses seluruh fitur pengelolaan perpustakaan.
    </p>
</div>

<div class="row g-4">

    {{-- Katalog Buku --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #EAF2FF;">
                    <i class="bi bi-journal-bookmark-fill fs-3" style="color: #1760B5;"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Katalog Buku</h6>
                <p class="text-muted small mb-4">
                    Lihat dan kelola koleksi buku yang tersedia di perpustakaan.
                </p>

                <div class="mt-auto">
                    <a href="{{ route('books.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2"
                       style="color: #1760B5;">
                        Lihat Buku <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Kategori Buku --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #E9F7EF;">
                    <i class="bi bi-tags-fill fs-3 text-success"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Kategori Buku</h6>
                <p class="text-muted small mb-4">
                    Kelola pengelompokan kategori koleksi buku perpustakaan.
                </p>

                <div class="mt-auto">
                    <a href="{{ route('categories.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2 text-success">
                        Lihat Kategori <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Rak Buku --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #FFF5E5;">
                    <i class="bi bi-bookshelf fs-3" style="color: #D99118;"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Rak Buku</h6>
                <p class="text-muted small mb-4">
                    Lihat dan atur lokasi penyimpanan koleksi buku.
                </p>

                <div class="mt-auto">
                    <a href="{{ route('shelves.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2"
                       style="color: #C18412;">
                        Lihat Rak <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Peminjaman --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #E7F5FA;">
                    <i class="bi bi-journal-arrow-up fs-3 text-info"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Peminjaman</h6>
                <p class="text-muted small mb-4">
                    Pantau dan kelola transaksi peminjaman buku anggota.
                </p>

                <div class="mt-auto d-flex flex-column align-items-start gap-2">
                    <a href="{{ route('loans.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2 text-info">
                        Lihat Peminjaman
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="{{ route('loans.approvals') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2"
                       style="color: #1760B5;">
                        <i class="bi bi-clipboard-check"></i>
                        Persetujuan Pengajuan
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Serah Terima Buku --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #F1ECFF;">
                    <i class="bi bi-journal-arrow-down fs-3" style="color: #7652C8;"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Serah Terima Buku</h6>
                <p class="text-muted small mb-4">
                    Kelola proses penyerahan buku kepada anggota.
                </p>

                <div class="mt-auto">
                    <a href="{{ route('handovers.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2"
                       style="color: #7652C8;">
                        Lihat Serah Terima <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengembalian Buku --}}
    <div class="col-md-6 col-xl-4">
        <div class="card dashboard-menu shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="dashboard-icon mb-3" style="background: #E6F7F1;">
                    <i class="bi bi-arrow-counterclockwise fs-3 text-success"></i>
                </div>

                <h6 class="fw-bold mb-2" style="color: #102E68;">Pengembalian Buku</h6>
                <p class="text-muted small mb-4">
                    Proses pengembalian buku dan pantau riwayat pengembalian anggota.
                </p>

                <div class="mt-auto">
                    <a href="{{ route('returns.index') }}"
                       class="dashboard-link d-inline-flex align-items-center gap-2 text-success">
                        Lihat Pengembalian <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
