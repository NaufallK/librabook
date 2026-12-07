@extends('layouts.admin')

@section('title', 'Dashboard Anggota - LibraBook')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard Anggota')
@section('page-description', 'Selamat datang di layanan perpustakaan LibraBook.')

@section('content')

<style>
    .member-welcome {
        background: linear-gradient(120deg, #102E68, #1760B5);
        border-radius: 16px;
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(16, 46, 104, .10);
    }

    .member-welcome::after {
        content: "\f4c0";
        font-family: "bootstrap-icons";
        position: absolute;
        right: 35px;
        top: 5px;
        font-size: 125px;
        color: rgba(255,255,255,.08);
    }

    .member-welcome-content {
        position: relative;
        z-index: 1;
    }

    .member-welcome-label {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(255,255,255,.75);
        margin-bottom: 10px;
    }

    .member-welcome h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .member-welcome p {
        max-width: 510px;
        font-size: 14px;
        line-height: 1.7;
        color: rgba(255,255,255,.85);
        margin-bottom: 20px;
    }

    .member-primary-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 17px;
        background: white;
        color: #102E68;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .member-primary-btn:hover {
        background: #EAF2FF;
        color: #102E68;
        transform: translateY(-2px);
    }

    .member-section-title {
        color: #102E68;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .member-section-description {
        color: #7B8798;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .member-menu-card {
        height: 100%;
        background: white;
        border: 1px solid #E8EDF5;
        border-radius: 13px;
        padding: 23px;
        transition: .2s ease;
    }

    .member-menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 22px rgba(16,46,104,.07);
        border-color: #CBDCF5;
    }

    .member-menu-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EDF4FF;
        color: #1760B5;
        border-radius: 11px;
        font-size: 21px;
        margin-bottom: 16px;
    }

    .member-menu-card h6 {
        font-size: 15px;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 8px;
    }

    .member-menu-card p {
        color: #7B8798;
        font-size: 12px;
        line-height: 1.7;
        min-height: 42px;
        margin-bottom: 17px;
    }

    .member-menu-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #1760B5;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .member-menu-link:hover {
        color: #102E68;
        gap: 11px;
    }

    .member-info {
        background: #F0F6FF;
        border: 1px solid #DCEAFF;
        border-radius: 13px;
        padding: 19px 22px;
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .member-info-icon {
        color: #1760B5;
        font-size: 21px;
    }

    .member-info h6 {
        font-size: 13px;
        font-weight: 700;
        color: #174B91;
        margin-bottom: 5px;
    }

    .member-info p {
        font-size: 12px;
        color: #64748B;
        line-height: 1.6;
        margin-bottom: 0;
    }

    @media (max-width: 576px) {
        .member-welcome {
            padding: 24px 20px;
        }

        .member-welcome h3 {
            font-size: 21px;
        }

        .member-welcome::after {
            right: 5px;
            font-size: 85px;
        }

        .member-menu-card {
            padding: 19px;
        }
    }
</style>

<div class="container-fluid p-0">

    {{-- Welcome Section --}}
    <div class="member-welcome mb-4">

        <div class="member-welcome-content">

            <div class="member-welcome-label">
                <i class="bi bi-stars me-1"></i>
                Member Dashboard
            </div>

            <h3>
                Halo, {{ Auth::user()->name }}!
            </h3>

            <p>
                Selamat datang di LibraBook. Temukan buku favoritmu
                dan nikmati kemudahan layanan peminjaman buku
                melalui perpustakaan kami.
            </p>

            <a href="{{ route('loans.create') }}"
               class="member-primary-btn">
                <i class="bi bi-book-half"></i>
                Ajukan Peminjaman
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </div>

    {{-- Menu Anggota --}}
    <div class="mb-4">

        <div class="mb-3">
            <h5 class="member-section-title">
                Menu Anggota
            </h5>

            <p class="member-section-description">
                Akses layanan perpustakaan melalui menu berikut.
            </p>
        </div>

        <div class="row g-3">

            {{-- Peminjaman Saya --}}
            <div class="col-md-6">
                <div class="member-menu-card">

                    <div class="member-menu-icon">
                        <i class="bi bi-journal-bookmark"></i>
                    </div>

                    <h6>Peminjaman Saya</h6>

                    <p>
                        Lihat daftar peminjaman buku dan pantau
                        status peminjaman yang sedang berlangsung.
                    </p>

                    <a href="{{ route('loans.index') }}"
                       class="member-menu-link">
                        Lihat Peminjaman
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

            {{-- Ajukan Peminjaman --}}
            <div class="col-md-6">
                <div class="member-menu-card">

                    <div class="member-menu-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>

                    <h6>Ajukan Peminjaman</h6>

                    <p>
                        Ajukan peminjaman buku melalui formulir
                        yang tersedia di LibraBook.
                    </p>

                    <a href="{{ route('loans.create') }}"
                       class="member-menu-link">
                        Mulai Pengajuan
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>

    {{-- Informasi --}}
    <div class="member-info">

        <div class="member-info-icon">
            <i class="bi bi-info-circle-fill"></i>
        </div>

        <div>
            <h6>Informasi Layanan</h6>

            <p>
                Pastikan kamu memantau status peminjaman buku
                secara berkala melalui menu Peminjaman Saya.
                Jika membutuhkan bantuan, silakan hubungi
                petugas perpustakaan.
            </p>
        </div>

    </div>

</div>

@endsection
