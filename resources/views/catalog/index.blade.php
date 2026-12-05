@extends('layouts.admin')

@section('title', 'Katalog Buku - LibraBook')
@section('breadcrumb', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-description', 'Temukan buku yang ingin kamu baca dan pinjam.')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- Banner Katalog --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#102E68] to-[#1760B5] p-6 text-white shadow-lg sm:p-8">
        <div class="max-w-2xl">
            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-100">
                Perpustakaan LibraBook
            </span>
            <h2 class="mt-4 text-2xl font-bold sm:text-3xl">
                Temukan Buku Favoritmu
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-blue-100">
                Jelajahi koleksi buku perpustakaan dan temukan bacaan menarik untuk menambah wawasanmu.
            </p>
            <a href="{{ route('loans.create') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#1760B5] transition hover:bg-blue-50">
                Ajukan Peminjaman
                <span>→</span>
            </a>
        </div>
    </div>

    {{-- Pencarian --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Jelajahi Koleksi</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Cari buku berdasarkan judul atau penulis.
                </p>
            </div>

            {{-- Tampilan pencarian frontend --}}
            <div class="relative w-full sm:max-w-sm">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">⌕</span>
                <input
                    type="text"
                    placeholder="Cari buku..."
                    class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm outline-none transition focus:border-[#1760B5] focus:ring-4 focus:ring-blue-100"
                >
            </div>
        </div>
    </div>

    {{-- Daftar Buku --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Koleksi Buku</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Pilih buku untuk melihat informasi lebih lanjut.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse($books as $book)
                <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg">

                    {{-- Area Cover --}}
                    <div class="flex h-48 items-center justify-center bg-gradient-to-br from-blue-50 to-slate-100">
                        <div class="flex h-24 w-20 items-center justify-center rounded-lg bg-white shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-[#1760B5]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Informasi Buku --}}
                    <div class="space-y-3 p-5">
                        <div>
                            <span class="text-xs font-semibold text-[#1760B5]">
                                {{ $book->category->name ?? 'Tanpa Kategori' }}
                            </span>

                            <h4 class="mt-1 line-clamp-2 font-bold text-slate-800">
                                {{ $book->title }}
                            </h4>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $book->author }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                            <span class="text-xs text-slate-500">Stok tersedia</span>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $book->stock_available > 0
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-red-50 text-red-600' }}">
                                {{ $book->stock_available }} buku
                            </span>
                        </div>

                        <a href="{{ route('catalog.show', $book) }}"
                           class="flex w-full items-center justify-center rounded-xl border border-[#1760B5] px-4 py-2.5 text-sm font-semibold text-[#1760B5] transition hover:bg-[#1760B5] hover:text-white">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                    <div class="text-5xl">📚</div>
                    <h4 class="mt-4 font-bold text-slate-700">
                        Belum Ada Koleksi Buku
                    </h4>
                    <p class="mt-2 text-sm text-slate-500">
                        Koleksi buku belum tersedia saat ini.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

    {{-- Pagination --}}
    @if($books->hasPages())
        <div class="rounded-xl border border-slate-200 bg-white px-5 py-4">
            {{ $books->links() }}
        </div>
    @endif

</div>
@endsection