@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas dan informasi perpustakaan.')

@section('content')
    <div class="p-gutter-lg">
        <h2 class="font-headline text-headline-md text-light-on-surface">
            Selamat Datang, {{ Auth::user()->name }}!
        </h2>

        <p class="mt-2 font-body text-body-md text-light-on-surface-muted">
            Selamat bekerja. Berikut ringkasan aktivitas perpustakaan hari ini.
        </p>
    </div>
@endsection
