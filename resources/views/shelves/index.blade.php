@extends('layouts.admin')

@section('title', 'Master Rak - LIBRABOOK')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Master Rak Buku
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola data rak penyimpanan buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('shelves.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#1760B5] px-5 py-3 text-sm font-semibold text-white hover:bg-[#102E68]">
            + Tambah Rak
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('shelves.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari kode atau lokasi rak..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

            <button type="submit"
                    class="rounded-xl bg-[#102E68] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1760B5]">
                Cari
            </button>

            @if($search)
                <a href="{{ route('shelves.index') }}"
                   class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F3F7FC] text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No.</th>
                        <th class="px-6 py-4 font-semibold">Kode Rak</th>
                        <th class="px-6 py-4 font-semibold">Lokasi</th>
                        <th class="px-6 py-4 font-semibold">Kapasitas</th>
                        <th class="px-6 py-4 font-semibold">Jumlah Buku</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($shelves as $shelf)
                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $shelves->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-[#102E68]">
                                {{ $shelf->code }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $shelf->location }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $shelf->capacity }} buku
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $shelf->books_count }} buku
                            </td>

                            <td class="px-6 py-4">
                                @if($shelf->status)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('shelves.show', $shelf) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('shelves.edit', $shelf) }}"
                                       class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('shelves.destroy', $shelf) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data rak buku.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $shelves->links() }}
        </div>

    </div>

</div>

@endsection
