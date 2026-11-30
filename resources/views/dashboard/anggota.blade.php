@extends('layouts.app')
@section('title', 'Dashboard Anggota')
@section('content')
<div class="alert alert-success">
    <h4>Dashboard Anggota</h4>
    <p class="mb-0">Selamat datang, {{ Auth::user()->name }}. Anda login
sebagai Anggota.</p>
</div>
@endsection
