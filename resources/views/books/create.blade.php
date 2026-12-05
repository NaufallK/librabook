@extends('layouts.admin')

@section('title', 'Tambah Buku')
@section('breadcrumb', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('page-description', 'Tambahkan koleksi buku baru ke perpustakaan.')

@section('content')
<div class="p-gutter-lg">

    <div class="max-w-4xl mx-auto">

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

            <!-- Form Header -->
            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800">
                    Informasi Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Lengkapi informasi buku yang akan ditambahkan.
                </p>
            </div>

            <form action="{{ route('books.store') }}" method="POST">
                @csrf

                <div class="p-6 space-y-5">

                    <!-- Kode Buku & ISBN -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Kode Buku <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="code"
                                value="{{ old('code') }}"
                                placeholder="Contoh: BK-001"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-500 @enderror"
                            >

                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                ISBN
                            </label>

                            <input
                                type="text"
                                name="isbn"
                                value="{{ old('isbn') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('isbn') border-red-500 @enderror"
                            >

                            @error('isbn')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Judul Buku -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                            Judul Buku <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                        >

                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori & Rak -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Kategori <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="category_id"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('category_id') border-red-500 @enderror"
                            >
                                <option value="">-- Pilih Kategori --</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Rak <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="shelf_id"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('shelf_id') border-red-500 @enderror"
                            >
                                <option value="">-- Pilih Rak --</option>

                                @foreach($shelves as $shelf)
                                    <option
                                        value="{{ $shelf->id }}"
                                        {{ old('shelf_id') == $shelf->id ? 'selected' : '' }}
                                    >
                                        {{ $shelf->name ?? $shelf->code }}
                                    </option>
                                @endforeach
                            </select>

                            @error('shelf_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Penulis & Penerbit -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Penulis <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="author"
                                value="{{ old('author') }}"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('author') border-red-500 @enderror"
                            >

                            @error('author')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Penerbit
                            </label>

                            <input
                                type="text"
                                name="publisher"
                                value="{{ old('publisher') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('publisher') border-red-500 @enderror"
                            >

                            @error('publisher')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Tahun & Stok -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Tahun Terbit
                            </label>

                            <input
                                type="number"
                                name="publication_year"
                                value="{{ old('publication_year') }}"
                                min="1900"
                                max="{{ date('Y') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('publication_year') border-red-500 @enderror"
                            >

                            @error('publication_year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Stok Total <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="number"
                                name="stock_total"
                                value="{{ old('stock_total', 1) }}"
                                min="0"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('stock_total') border-red-500 @enderror"
                            >

                            @error('stock_total')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                </div>

                <!-- Form Footer -->
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 px-6 py-4 bg-slate-50 border-t border-slate-200">

                    <a
                        href="{{ route('books.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#1760B5] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#102E68] transition"
                    >
                        Simpan Buku
                    </button>

                </div>

            </form>
        </div>

    </div>
</div>
@endsection
