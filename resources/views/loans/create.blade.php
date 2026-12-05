@extends('layouts.admin')

@section('title', 'Ajukan Peminjaman - LibraBook')
@section('breadcrumb', 'Peminjaman')
@section('page-title', 'Ajukan Peminjaman')
@section('page-description', 'Lengkapi formulir untuk mengajukan peminjaman buku.')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header Informasi --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#102E68] to-[#1760B5] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-100">
                    Layanan Anggota
                </span>
                <h2 class="mt-3 text-2xl font-bold">Formulir Peminjaman Buku</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
                    Pilih buku yang ingin kamu pinjam, tentukan tanggal pengembalian, lalu kirim pengajuan.
                </p>
            </div>
            <div class="hidden h-16 w-16 items-center justify-center rounded-2xl bg-white/15 sm:flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <span class="font-bold">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="font-semibold text-red-700">Periksa kembali pengajuan kamu:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Bagian 1: Tanggal --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#1760B5]">
                    01
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Informasi Peminjaman</h3>
                    <p class="mt-1 text-xs text-slate-500">Tentukan tanggal pengembalian buku.</p>
                </div>
            </div>

            <div class="p-6">
                <label for="due_date" class="mb-2 block text-sm font-semibold text-slate-700">
                    Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                </label>

                <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    value="{{ old('due_date') }}"
                    min="{{ now()->addDay()->toDateString() }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1760B5] focus:ring-4 focus:ring-blue-100 @error('due_date') border-red-500 @enderror"
                >

                <p class="mt-2 text-xs text-slate-400">
                    Pilih tanggal pengembalian sesuai ketentuan perpustakaan.
                </p>

                @error('due_date')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Bagian 2: Pilihan Buku --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#1760B5]">
                    02
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Pilih Buku</h3>
                    <p class="mt-1 text-xs text-slate-500">Pilih buku dan masukkan jumlah yang ingin dipinjam.</p>
                </div>
            </div>

            <div class="p-6">
                @forelse($books as $book)
                    <div class="mb-3 rounded-xl border border-slate-200 p-4 transition duration-200 hover:border-blue-300 hover:bg-blue-50/30">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-start gap-3">
                                <input
                                    type="checkbox"
                                    name="books[]"
                                    id="book-{{ $book->id }}"
                                    value="{{ $book->id }}"
                                    @checked(in_array($book->id, old('books', [])))
                                    class="mt-1 h-4 w-4 rounded border-slate-300 text-[#1760B5] focus:ring-[#1760B5]"
                                >

                                <label for="book-{{ $book->id }}" class="cursor-pointer">
                                    <span class="block font-semibold text-slate-800">
                                        {{ $book->title }}
                                    </span>
                                    <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Stok tersedia: {{ $book->stock_available }}
                                    </span>
                                </label>
                            </div>

                            <div class="flex items-center gap-3 sm:ml-4">
                                <label for="quantity-{{ $book->id }}" class="text-sm font-medium text-slate-600">
                                    Jumlah
                                </label>

                                <input
                                    type="number"
                                    name="quantities[{{ $book->id }}]"
                                    id="quantity-{{ $book->id }}"
                                    value="{{ old('quantities.' . $book->id, 1) }}"
                                    min="1"
                                    max="{{ $book->stock_available }}"
                                    class="w-24 rounded-lg border border-slate-300 px-3 py-2 text-center text-sm outline-none transition focus:border-[#1760B5] focus:ring-2 focus:ring-blue-100"
                                >
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/>
                            </svg>
                        </div>
                        <p class="mt-4 font-semibold text-slate-700">Stok buku tidak tersedia</p>
                        <p class="mt-1 text-sm text-slate-500">
                            Belum ada buku yang dapat dipinjam saat ini.
                        </p>
                    </div>
                @endforelse

                @error('books')
                    <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('books.*')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Bagian 3: Catatan --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#1760B5]">
                    03
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Catatan Tambahan</h3>
                    <p class="mt-1 text-xs text-slate-500">Tambahkan informasi jika diperlukan.</p>
                </div>
            </div>

            <div class="p-6">
                <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">
                    Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    maxlength="500"
                    placeholder="Tuliskan catatan tambahan di sini..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#1760B5] focus:ring-4 focus:ring-blue-100 @error('notes') border-red-500 @enderror"
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Informasi Pengajuan --}}
        <div class="flex gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
            <span class="font-bold text-[#1760B5]">i</span>
            <p class="text-xs leading-relaxed text-blue-800">
                Pengajuan peminjaman akan diproses oleh petugas perpustakaan. Pastikan buku dan tanggal pengembalian sudah sesuai sebelum mengirim pengajuan.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <a
                href="{{ route('loans.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                Batal
            </a>

            <button
                type="submit"
                @disabled($books->isEmpty())
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1760B5] px-7 py-3 text-sm font-semibold text-white shadow-md shadow-blue-900/10 transition hover:bg-[#102E68] disabled:cursor-not-allowed disabled:opacity-50"
            >
                Kirim Pengajuan
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                </svg>
            </button>
        </div>

    </form>
</div>
@endsection