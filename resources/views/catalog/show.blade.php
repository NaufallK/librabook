@extends('layouts.admin')

@section('title', 'Detail Buku - LibraBook')
@section('breadcrumb', 'Katalog Buku / Detail')
@section('page-title', 'Detail Buku')
@section('page-description', 'Informasi lengkap koleksi buku perpustakaan.')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Kembali --}}
    <a href="{{ route('catalog.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-[#1760B5] transition hover:text-[#102E68]">
        <span>←</span>
        Kembali ke Katalog
    </a>

    {{-- Detail Buku --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="grid grid-cols-1 md:grid-cols-5">

            {{-- Cover Buku --}}
            <div class="flex min-h-[300px] items-center justify-center bg-gradient-to-br from-blue-50 to-slate-100 p-8 md:col-span-2">
                <div class="flex h-64 w-48 items-center justify-center rounded-xl border border-blue-100 bg-white shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-[#1760B5]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>

            {{-- Informasi --}}
            <div class="space-y-6 p-6 sm:p-8 md:col-span-3">

                <div>
                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#1760B5]">
                        {{ $book->category->name ?? 'Tanpa Kategori' }}
                    </span>

                    <h2 class="mt-4 text-2xl font-bold leading-tight text-slate-800 sm:text-3xl">
                        {{ $book->title }}
                    </h2>

                    <p class="mt-2 text-slate-500">
                        Oleh {{ $book->author }}
                    </p>
                </div>

                {{-- Stok --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Ketersediaan Buku</p>

                    <div class="mt-2 flex items-center justify-between gap-3">
                        <span class="text-2xl font-bold text-slate-800">
                            {{ $book->stock_available }}
                        </span>

                        <span class="rounded-full px-3 py-1.5 text-xs font-semibold
                            {{ $book->stock_available > 0
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ $book->stock_available > 0 ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </div>

                    <p class="mt-1 text-xs text-slate-500">
                        Dari total {{ $book->stock_total }} buku.
                    </p>
                </div>

                {{-- Data Buku --}}
                <div>
                    <h3 class="mb-3 font-bold text-slate-800">Informasi Buku</h3>

                    <div class="divide-y divide-slate-100 rounded-xl border border-slate-200">
                        <div class="flex justify-between gap-4 px-4 py-3 text-sm">
                            <span class="text-slate-500">Kode Buku</span>
                            <span class="text-right font-semibold text-slate-700">{{ $book->code }}</span>
                        </div>

                        <div class="flex justify-between gap-4 px-4 py-3 text-sm">
                            <span class="text-slate-500">ISBN</span>
                            <span class="text-right font-semibold text-slate-700">{{ $book->isbn ?? '-' }}</span>
                        </div>

                        <div class="flex justify-between gap-4 px-4 py-3 text-sm">
                            <span class="text-slate-500">Penerbit</span>
                            <span class="text-right font-semibold text-slate-700">{{ $book->publisher ?? '-' }}</span>
                        </div>

                        <div class="flex justify-between gap-4 px-4 py-3 text-sm">
                            <span class="text-slate-500">Tahun Terbit</span>
                            <span class="text-right font-semibold text-slate-700">{{ $book->publication_year ?? '-' }}</span>
                        </div>

                        <div class="flex justify-between gap-4 px-4 py-3 text-sm">
                            <span class="text-slate-500">Kategori</span>
                            <span class="text-right font-semibold text-slate-700">{{ $book->category->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col gap-3 sm:flex-row">
                    @if($book->stock_available > 0)
                        <a href="{{ route('loans.create') }}"
                           class="inline-flex flex-1 items-center justify-center rounded-xl bg-[#1760B5] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#102E68]">
                            Ajukan Peminjaman
                        </a>
                    @else
                        <button disabled
                                class="flex-1 cursor-not-allowed rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500">
                            Stok Tidak Tersedia
                        </button>
                    @endif

                    <a href="{{ route('catalog.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection