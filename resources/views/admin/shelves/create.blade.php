@extends('layouts.admin')

@section('title', 'Tambah Rak - LibraBook Admin')
@section('breadcrumb', 'Rak Buku / Tambah')
@section('page-title', 'Tambah Rak Buku')
@section('page-description', 'Tambahkan data rak penyimpanan buku.')

@section('content')
<div class="p-gutter-lg">
    <div class="max-w-3xl bg-white border border-light-outline-variant rounded-lg p-gutter-lg">
        <h2 class="font-headline text-headline-md mb-6">Form Tambah Rak</h2>

        <form action="{{ route('shelves.store') }}" method="POST">
            @csrf
            @include('admin.shelves.form', ['buttonText' => 'Simpan Rak'])
        </form>
    </div>
</div>
@endsection