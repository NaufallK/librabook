@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('breadcrumb', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('page-description', 'Perbarui informasi kategori buku perpustakaan.')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <!-- HEADER -->
    <div>
        <a href="{{ route('categories.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Kembali ke Kategori
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Edit Kategori
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi kategori buku.
        </p>
    </div>

    <!-- FORM -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
            <h2 class="font-semibold text-slate-800">
                Informasi Kategori
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Ubah informasi kategori sesuai kebutuhan.
            </p>
        </div>

        <form action="{{ route('categories.update', $category) }}"
              method="POST"
              class="space-y-5 p-6">

            @csrf
            @method('PUT')

            <!-- NAMA KATEGORI -->
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#1760B5] focus:ring-2 focus:ring-blue-100 @error('name') border-red-500 @enderror"
                >

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full resize-y rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#1760B5] focus:ring-2 focus:ring-blue-100 @error('description') border-red-500 @enderror"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTONS -->
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">

                <a href="{{ route('categories.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#1760B5] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#102E68]">
                    Perbarui Kategori
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
