@extends('layouts.admin')

@section('title', 'Dashboard Anggota')

@section('breadcrumb', 'Dashboard Anggota')
@section('page-title', 'Dashboard Anggota')
@section('page-description', 'Selamat datang kembali di LibraBook.')

@section('content')
<div class="p-6 space-y-6">

    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-navy-primary to-royal-secondary p-8 text-white shadow-lg">
        <div class="relative z-10 max-w-2xl">
            <span class="text-sm font-medium text-blue-100">
                DIGITAL LIBRARY LIBRABOOK
            </span>

            <h2 class="mt-3 text-2xl md:text-3xl font-bold font-headline">
                Halo, {{ Auth::user()->name }}!
            </h2>

            <p class="mt-3 text-blue-100 leading-relaxed">
                Selamat datang di LibraBook. Temukan buku favoritmu,
                jelajahi koleksi perpustakaan, dan nikmati pengalaman
                membaca yang lebih mudah.
            </p>

            <a href="{{ route('catalog.index') }}"
               class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-lg bg-white text-navy-primary font-semibold hover:bg-blue-50 transition">
                <span class="material-symbols-outlined">menu_book</span>
                Jelajahi Katalog
            </a>
        </div>

        <div class="absolute -right-10 -bottom-20 opacity-10">
            <span class="material-symbols-outlined text-[260px]">
                local_library
            </span>
        </div>
    </div>

    <!-- Informasi Layanan -->
    <div>
        <h3 class="text-lg font-bold text-navy-primary mb-4">
            Layanan Perpustakaan
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Katalog -->
            <a href="{{ route('catalog.index') }}"
               class="group bg-white rounded-xl border border-blue-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-royal-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">menu_book</span>
                </div>

                <h4 class="mt-4 font-bold text-navy-primary">
                    Katalog Buku
                </h4>

                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                    Jelajahi koleksi buku yang tersedia di perpustakaan.
                </p>

                <span class="inline-flex items-center gap-1 mt-4 text-sm font-semibold text-royal-secondary">
                    Lihat Katalog
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </span>
            </a>

            <!-- Peminjaman -->
            <a href="{{ route('loans.index') }}"
               class="group bg-white rounded-xl border border-blue-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">library_books</span>
                </div>

                <h4 class="mt-4 font-bold text-navy-primary">
                    Peminjaman Saya
                </h4>

                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                    Lihat daftar dan status pengajuan peminjaman bukumu.
                </p>

                <span class="inline-flex items-center gap-1 mt-4 text-sm font-semibold text-royal-secondary">
                    Lihat Peminjaman
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </span>
            </a>

            <!-- Ajukan -->
            <a href="{{ route('loans.create') }}"
               class="group bg-white rounded-xl border border-blue-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition">
                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">add_circle</span>
                </div>

                <h4 class="mt-4 font-bold text-navy-primary">
                    Ajukan Peminjaman
                </h4>

                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                    Ajukan peminjaman buku melalui formulir online.
                </p>

                <span class="inline-flex items-center gap-1 mt-4 text-sm font-semibold text-royal-secondary">
                    Buat Pengajuan
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </span>
            </a>

        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 flex items-start gap-4">
        <span class="material-symbols-outlined text-royal-secondary text-2xl">
            info
        </span>

        <div>
            <h4 class="font-semibold text-navy-primary">
                Informasi Anggota
            </h4>

            <p class="text-sm text-gray-600 mt-1">
                Pastikan selalu memeriksa status peminjaman dan tanggal
                pengembalian buku melalui menu Peminjaman Saya.
            </p>
        </div>
    </div>

</div>
@endsection
