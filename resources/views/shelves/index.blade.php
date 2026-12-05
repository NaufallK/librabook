@extends('layouts.admin')

@section('title', 'Master Rak Buku - LibraBook')

@section('breadcrumb', 'Master Rak Buku')
@section('page-title', 'Master Rak Buku')
@section('page-description', 'Kelola data rak penyimpanan buku perpustakaan.')

@section('content')

<div class="w-full px-6 py-6">

    {{-- Judul halaman dan tombol tambah --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Master Rak Buku
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola data rak penyimpanan buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('shelves.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
            + Tambah Rak
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pencarian --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('shelves.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau lokasi rak..."
                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

            <button type="submit"
                    class="rounded-lg bg-blue-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('shelves.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel rak --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-5 py-4 text-center">No.</th>
                        <th class="px-5 py-4">Kode Rak</th>
                        <th class="px-5 py-4">Lokasi</th>
                        <th class="px-5 py-4 text-center">Kapasitas</th>
                        <th class="px-5 py-4 text-center">Jumlah Buku</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @forelse ($shelves as $shelf)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-center">
                                {{ $shelves->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $shelf->code }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $shelf->location }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $shelf->capacity }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $shelf->books_count ?? 0 }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if ($shelf->status)
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('shelves.show', $shelf->id) }}"
                                       class="rounded-md bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('shelves.edit', $shelf->id) }}"
                                       class="rounded-md bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('shelves.destroy', $shelf->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-md bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <p class="font-medium text-slate-500">
                                        Belum ada data rak buku.
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Silakan tambahkan data rak buku terlebih dahulu.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($shelves->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $shelves->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
