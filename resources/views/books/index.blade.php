@extends('layouts.admin')

@section('title', 'Katalog Buku')
@section('breadcrumb', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-description', 'Kelola koleksi buku yang tersedia di perpustakaan.')

@section('content')
<div class="p-gutter-lg space-y-6">

        <!-- HEADER -->
        <div class="flex justify-end">
            <div class="flex flex-wrap gap-2">

                <a href="{{ route('handovers.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Serah Terima Buku
                </a>

                <a href="{{ route('books.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-[#1760B5] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#102E68]">
                    + Tambah Buku
                </a>

            </div>
        </div>

        <!-- NOTIFICATIONS -->
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- BOOK TABLE -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-slate-800">
                        Daftar Koleksi Buku
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi buku yang terdaftar di perpustakaan.
                    </p>
                </div>

                <span class="text-sm text-slate-500">
                    Total: {{ $books->total() }} buku
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Kode</th>
                            <th class="px-5 py-4 font-semibold">Informasi Buku</th>
                            <th class="px-5 py-4 font-semibold">Kategori</th>
                            <th class="px-5 py-4 font-semibold">Rak</th>
                            <th class="px-5 py-4 text-center font-semibold">Stok Total</th>
                            <th class="px-5 py-4 text-center font-semibold">Tersedia</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($books as $book)
                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4">
                                    <span class="rounded-md bg-blue-50 px-2.5 py-1 font-mono text-xs font-semibold text-blue-700">
                                        {{ $book->code }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $book->title }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $book->author }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $book->category->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $book->shelf->name ?? $book->shelf->code ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-center font-medium text-slate-700">
                                    {{ $book->stock_total }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $book->stock_available > 0
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700' }}">
                                        {{ $book->stock_available }} tersedia
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('books.show', $book) }}"
                                        class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                                            Detail
                                        </a>

                                        <a href="{{ route('books.edit', $book) }}"
                                        class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-50">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="text-4xl">📚</div>
                                    <p class="mt-3 font-semibold text-slate-700">
                                        Belum Ada Buku
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Koleksi buku belum tersedia.
                                    </p>

                                    <a href="{{ route('books.create') }}"
                                    class="mt-4 inline-block rounded-lg bg-[#1760B5] px-4 py-2 text-sm font-semibold text-white hover:bg-[#102E68]">
                                        Tambah Buku
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if($books->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $books->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
