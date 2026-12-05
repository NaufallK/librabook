@extends('layouts.admin')

@section('title', 'Detail Rak - LibraBook Admin')
@section('breadcrumb', 'Rak Buku / Detail')
@section('page-title', 'Detail Rak Buku')
@section('page-description', 'Informasi lengkap rak penyimpanan buku.')

@section('content')
<div class="p-gutter-lg">
    <div class="max-w-3xl bg-white border border-light-outline-variant rounded-lg p-gutter-lg">

        <div class="flex justify-between items-center mb-6">
            <h2 class="font-headline text-headline-md">Informasi Rak</h2>
            <a href="{{ route('shelves.edit', $shelf) }}"
                class="px-4 py-2 rounded-md bg-light-primary text-white">
                Edit Rak
            </a>
        </div>

        <div class="space-y-5">
            <div>
                <p class="text-sm text-light-on-surface-muted">Kode Rak</p>
                <p class="font-label text-label-lg">{{ $shelf->code }}</p>
            </div>

            <div>
                <p class="text-sm text-light-on-surface-muted">Lokasi</p>
                <p>{{ $shelf->location }}</p>
            </div>

            <div>
                <p class="text-sm text-light-on-surface-muted">Kapasitas</p>
                <p>{{ $shelf->capacity }} buku</p>
            </div>

            <div>
                <p class="text-sm text-light-on-surface-muted">Status</p>
                @if($shelf->status)
                    <span class="text-green-700">Aktif</span>
                @else
                    <span class="text-gray-600">Nonaktif</span>
                @endif
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ route('shelves.index') }}"
                class="px-5 py-2.5 rounded-md border border-light-outline-variant">
                Kembali ke Daftar Rak
            </a>
        </div>

    </div>
</div>
@endsection