@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-3 text-center">Register Anggota</h3>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name"
class="form-control @error('name') is-invalid @enderror" value="{{
old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{
$message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
class="form-control @error('email') is-invalid @enderror" value="{{
old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{
$message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div
class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi
Password</label>
                        <input type="password"
name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success
w-100">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
