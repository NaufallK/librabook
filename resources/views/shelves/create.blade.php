@extends('layouts.admin')

@section('title', 'Tambah Rak - LIBRABOOK')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('shelves.index') }}"
           class="text-sm font-medium text-[#1760B5] hover:text-[#102E68]">
            ← Kembali ke Daftar Rak
        </a>

        <h2 class="mt-3 text-2xl font-bold text-slate-800">
            Tambah Rak Buku
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Masukkan informasi rak baru perpustakaan.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('shelves.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="code" class="mb-2 block text-sm font-semibold text-slate-700">
                    Kode Rak
                </label>

                <input type="text"
                       id="code"
                       name="code"
                       value="{{ old('code') }}"
                       placeholder="Contoh: RAK-A01"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">
                    Lokasi Rak
                </label>

                <input type="text"
                       id="location"
                       name="location"
                       value="{{ old('location') }}"
                       placeholder="Contoh: Lantai 1 - Area Fiksi"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="capacity" class="mb-2 block text-sm font-semibold text-slate-700">
                    Kapasitas Rak
                </label>

                <input type="number"
                       id="capacity"
                       name="capacity"
                       value="{{ old('capacity') }}"
                       min="1"
                       placeholder="Contoh: 100"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

                <p class="mt-1 text-xs text-slate-500">
                    Masukkan kapasitas maksimum buku yang dapat disimpan.
                </p>

                @error('capacity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Rak
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('shelves.index') }}"
                   class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-[#1760B5] px-6 py-3 text-sm font-semibold text-white hover:bg-[#102E68]">
                    Simpan Rak
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
