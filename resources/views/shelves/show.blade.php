@extends('layouts.admin')

@section('title', 'Detail Rak - LIBRABOOK')

@section('content')

<div class="space-y-6">

    <div>
        <a href="{{ route('shelves.index') }}"
           class="text-sm font-medium text-[#1760B5] hover:text-[#102E68]">
            ← Kembali ke Daftar Rak
        </a>

        <div class="mt-3 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Rak {{ $shelf->code }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi rak dan buku yang tersimpan di dalamnya.
                </p>
            </div>

            <a href="{{ route('shelves.edit', $shelf) }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#1760B5] px-5 py-3 text-sm font-semibold text-white hover:bg-[#102E68]">
                Edit Rak
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kode Rak</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ $shelf->code }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Lokasi</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ $shelf->location }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kapasitas</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ $shelf->capacity }} buku</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Status</p>
            <p class="mt-2 text-xl font-bold {{ $shelf->status ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $shelf->status ? 'Aktif' : 'Tidak Aktif' }}
            </p>
        </div>

    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="font-bold text-slate-800">Daftar Buku di Rak Ini</h3>
            <p class="mt-1 text-sm text-slate-500">
                {{ $shelf->books->count() }} buku terdaftar.
            </p>
        </div>

        @if($shelf->books->isEmpty())

            <div class="px-6 py-12 text-center">
                <p class="font-medium text-slate-600">Belum ada buku di rak ini.</p>
                <p class="mt-1 text-sm text-slate-400">
                    Buku yang menggunakan rak ini akan muncul di sini.
                </p>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Kode Buku</th>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Penulis</th>
                            <th class="px-6 py-4">Stok</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($shelf->books as $book)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $book->code }}
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ $book->title }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $book->author }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $book->stock_available }} / {{ $book->stock_total }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

</div>

@endsection
