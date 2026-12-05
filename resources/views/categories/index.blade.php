@extends('layouts.admin')

@section('title', 'Kategori Buku')
@section('breadcrumb', 'Kategori Buku')
@section('page-title', 'Kategori Buku')
@section('page-description', 'Kelola kategori buku yang tersedia di perpustakaan.')

@section('content')
<div class="p-gutter-lg space-y-6">

        <!-- HEADER -->
    <div class="flex justify-end">
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#1760B5] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#102E68]">
            + Tambah Kategori
        </a>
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

    <!-- SEARCH -->
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('categories.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="flex-1">
                <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                    Cari Kategori
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau deskripsi kategori..."
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#1760B5] focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="rounded-lg bg-[#1760B5] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#102E68]">
                    Cari
                </button>

                @if($search)
                    <a href="{{ route('categories.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- CATEGORY TABLE -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-semibold text-slate-800">
                    Daftar Kategori
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi kategori buku perpustakaan.
                </p>
            </div>

            <span class="text-sm text-slate-500">
                Total: {{ $categories->total() }} kategori
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-4 font-semibold">Deskripsi</th>
                        <th class="px-5 py-4 text-center font-semibold">Jumlah Buku</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($categories as $category)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                    {{ $category->books_count ?? 0 }} buku
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-50">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="text-4xl">🏷️</div>

                                <p class="mt-3 font-semibold text-slate-700">
                                    Belum Ada Kategori
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada kategori buku yang terdaftar.
                                </p>

                                <a href="{{ route('categories.create') }}"
                                   class="mt-4 inline-block rounded-lg bg-[#1760B5] px-4 py-2 text-sm font-semibold text-white hover:bg-[#102E68]">
                                    Tambah Kategori
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($categories->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
