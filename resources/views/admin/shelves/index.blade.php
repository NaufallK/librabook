@extends('layouts.admin')

@section('title', 'Data Rak - LibraBook Admin')
@section('breadcrumb', 'Rak Buku')
@section('page-title', 'Manajemen Rak Buku')
@section('page-description', 'Kelola data rak penyimpanan koleksi buku perpustakaan.')

@section('content')
<div class="p-gutter-lg space-y-gutter-lg">

    {{-- Header halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div>
            <h2 class="font-headline text-headline-md text-light-on-surface">
                Daftar Rak Buku
            </h2>
            <p class="font-body text-body-sm text-light-on-surface-muted mt-1">
                Informasi kode, lokasi, kapasitas, dan status rak.
            </p>
        </div>

        <a href="{{ route('shelves.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-light-primary text-white font-label text-label-md hover:bg-light-secondary transition-colors">
            <span class="material-symbols-outlined text-title-md">add</span>
            Tambah Rak
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-4 rounded-md bg-green-100 text-green-800 font-body text-body-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-md bg-red-100 text-red-800 font-body text-body-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Card tabel --}}
    <div class="bg-white border border-light-outline-variant rounded-lg overflow-hidden">

        {{-- Search --}}
        <div class="p-gutter-md border-b border-light-outline-variant">
            <form action="{{ route('shelves.index') }}" method="GET"
                  class="flex flex-col sm:flex-row gap-gutter-sm">

                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-muted">
                        search
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau lokasi rak..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-md border border-light-outline-variant font-body text-body-sm focus:ring-2 focus:ring-light-secondary focus:border-light-secondary"
                    >
                </div>

                <button type="submit"
                        class="px-5 py-2.5 rounded-md bg-light-primary text-white font-label text-label-md hover:bg-light-secondary">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('shelves.index') }}"
                       class="px-5 py-2.5 rounded-md border border-light-outline-variant text-light-on-surface font-label text-label-md text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">

                <thead class="bg-light-surface-container-low">
                    <tr class="font-label text-label-sm text-light-on-surface-muted">
                        <th class="px-gutter-md py-gutter-md">No.</th>
                        <th class="px-gutter-md py-gutter-md">Kode Rak</th>
                        <th class="px-gutter-md py-gutter-md">Lokasi</th>
                        <th class="px-gutter-md py-gutter-md">Kapasitas</th>
                        <th class="px-gutter-md py-gutter-md">Status</th>
                        <th class="px-gutter-md py-gutter-md text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-light-outline-variant">

                    @forelse($shelves as $shelf)
                        <tr class="hover:bg-light-surface-container-low transition-colors">

                            <td class="px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface-muted">
                                {{ $shelves->firstItem() + $loop->index }}
                            </td>

                            <td class="px-gutter-md py-gutter-md font-label text-label-md text-light-primary">
                                {{ $shelf->code }}
                            </td>

                            <td class="px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface">
                                {{ $shelf->location }}
                            </td>

                            <td class="px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface">
                                {{ $shelf->capacity }} buku
                            </td>

                            <td class="px-gutter-md py-gutter-md">
                                @if($shelf->status)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 font-label text-label-sm">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 font-label text-label-sm">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-gutter-md py-gutter-md">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('shelves.show', $shelf) }}"
                                       title="Detail"
                                       class="p-2 rounded-md text-light-secondary hover:bg-light-surface-container">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </a>

                                    <a href="{{ route('shelves.edit', $shelf) }}"
                                       title="Edit"
                                       class="p-2 rounded-md text-amber-600 hover:bg-amber-50">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>

                                    <form action="{{ route('shelves.destroy', $shelf) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus"
                                                class="p-2 rounded-md text-red-600 hover:bg-red-50">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-md py-12 text-center">
                                <span class="material-symbols-outlined text-4xl text-light-outline">
                                    inventory_2
                                </span>
                                <p class="font-label text-label-md text-light-on-surface mt-2">
                                    Data rak belum tersedia.
                                </p>
                                <p class="font-body text-body-sm text-light-on-surface-muted">
                                    Silakan tambahkan rak baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-gutter-md border-t border-light-outline-variant">
            {{ $shelves->links() }}
        </div>

    </div>
</div>
@endsection
