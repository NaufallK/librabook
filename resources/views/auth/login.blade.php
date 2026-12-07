@extends('layouts.app')

@section('title', 'Login - LibraBook')

@section('content')

<style>
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
    }

    .login-card {
        width: 100%;
        max-width: 440px;
        border: 1px solid #E8EDF5;
        border-radius: 20px;
        overflow: hidden;
    }

    .login-header {
        background: linear-gradient(135deg, #102E68, #1760B5);
        padding: 35px 30px;
        text-align: center;
        color: white;
    }

    .login-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: rgba(255,255,255,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }

    .login-input {
        border-radius: 10px;
        padding: 11px 13px;
        border-color: #DEE5EF;
    }

    .login-input:focus {
        border-color: #1760B5;
        box-shadow: 0 0 0 .2rem rgba(23,96,181,.12);
    }

    .login-button {
        background: #1760B5;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
    }

    .login-button:hover {
        background: #102E68;
    }
</style>

<div class="login-wrapper">
    <div class="card login-card shadow-sm">

        {{-- Header --}}
        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-book-half" style="font-size: 2rem;"></i>
            </div>

            <h3 class="fw-bold mb-1">LibraBook</h3>
            <p class="mb-0 small" style="opacity: .85;">
                Sistem Informasi Perpustakaan
            </p>
        </div>

        {{-- Form --}}
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h4 class="fw-bold mb-2" style="color: #102E68;">
                    Selamat Datang!
                </h4>
                <p class="text-muted small mb-0">
                    Silakan masuk untuk melanjutkan.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3 small">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger rounded-3 small">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">
                        Alamat Email
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white"
                              style="border-color: #DEE5EF; border-radius: 10px 0 0 10px;">
                            <i class="bi bi-envelope text-muted"></i>
                        </span>

                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control login-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required>
                    </div>

                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">
                        Password
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white"
                              style="border-color: #DEE5EF; border-radius: 10px 0 0 10px;">
                            <i class="bi bi-lock text-muted"></i>
                        </span>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control login-input"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <button class="btn btn-outline-secondary"
                                type="button"
                                id="togglePassword"
                                style="border-radius: 0 10px 10px 0;">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="btn btn-primary login-button w-100 text-white">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Masuk ke LibraBook
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Pastikan email dan password yang dimasukkan sudah benar.
                </p>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>

@endsection
