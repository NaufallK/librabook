@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="alert alert-primary">
    <h4>Dashboard Petugas</h4>
    <p class="mb-0">Selamat datang, {{ Auth::user()->name }}. Anda login
sebagai Petugas.</p>
</div>
@endsection
