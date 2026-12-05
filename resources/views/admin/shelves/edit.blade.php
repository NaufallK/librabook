@extends('layouts.admin')

@section('title', 'Edit Rak - LibraBook Admin')
@section('breadcrumb', 'Rak Buku / Edit')
@section('page-title', 'Edit Rak Buku')
@section('page-description', 'Perbarui informasi rak penyimpanan buku.')

@section('content')
<div class="p-gutter-lg">
    <div class="max-w-3xl bg-white border border-light-outline-variant rounded-lg p-gutter-lg">
        <h2 class="font-headline text-headline-md mb-6">Form Edit Rak</h2>

        <form action="{{ route('shelves.update', $shelf) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.shelves.form', ['buttonText' => 'Simpan Perubahan'])
        </form>
    </div>
</div>
@endsection