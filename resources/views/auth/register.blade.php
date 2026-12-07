@extends('layouts.app')

@section('title', 'Register - LibraBook')

@section('content')

<style>
    .register-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
    }

    .register-card {
        width: 100%;
        max-width: 480px;
        border: 1px solid #E8EDF5;
        border-radius: 20px;
        overflow: hidden;
    }

    .register-header {
        background: linear-gradient(135deg, #102E68, #1760B5);
        padding: 30px;
        text-align: center;
        color: white;
    }

    .register-icon {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: rgba(255,255,255,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
    }

    .register-input {
        border-radius: 10px;
        padding: 11px 13px;
        border-color: #DEE5EF;
    }

    .register-input:focus {
        border-color: #1760B5;
        box-shadow: 0 0 0 .2rem rgba(23,96,181,.12);
    }

    .register-button {
        background: #1760B5;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
    }

    .register-button:hover {
        background: #102E68;
    }
</style>

<div class="register-wrapper">
    <div class="card register-card shadow-sm">

        {{-- Header --}}
        <div class="register-header">
            <div class="register-icon">
                <i class="bi bi-person-plus-fill" style="font-size: 2rem;"></i>
            </div>

            <h3 class="fw-bold mb-1">LibraBook</h3>
            <p class="small mb-0" style="opacity: .85;">
                Bergabung Menjadi Anggota Perpustakaan
            </p>
        </div>

        {{-- Form --}}
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h4 class="fw-bold mb-2" style="color: #102E68;">
                    Buat Akun Baru
                </h4>
                <p class="text-muted small mb-0">
                    Lengkapi informasi berikut untuk mendaftar.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Terdapat kesalahan pada data pendaftaran.
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">
                        Nama Lengkap
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white"
                              style="border-color: #DEE5EF; border-radius: 10px 0 0 10px;">
                            <i class="bi bi-person text-muted"></i>
                        </span>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control register-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               autocomplete="name"
                               required>
                    </div>

                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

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
                               class="form-control register-input @error('email') is-invalid @enderror"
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
                <div class="mb-3">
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
                               class="form-control register-input @error('password') is-invalid @enderror"
                               placeholder="Buat password"
                               autocomplete="new-password"
                               required>

                        <button class="btn btn-outline-secondary"
                                type="button"
                                id="togglePassword"
                                style="border-radius: 0 10px 10px 0;">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label for="password_confirmation"
                           class="form-label fw-semibold small">
                        Konfirmasi Password
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white"
                              style="border-color: #DEE5EF; border-radius: 10px 0 0 10px;">
                            <i class="bi bi-shield-lock text-muted"></i>
                        </span>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control register-input"
                               placeholder="Ulangi password"
                               autocomplete="new-password"
                               required>

                        <button class="btn btn-outline-secondary"
                                type="button"
                                id="toggleConfirmation"
                                style="border-radius: 0 10px 10px 0;">
                            <i class="bi bi-eye" id="confirmationIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="btn btn-primary register-button w-100 text-white">
                    <i class="bi bi-person-check me-2"></i>
                    Daftar Sebagai Anggota
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}"
                       class="fw-semibold text-decoration-none"
                       style="color: #1760B5;">
                        Masuk di sini
                    </a>
                </p>
            </div>

        </div>
    </div>
</div>

<script>
    function setupPasswordToggle(buttonId, inputId, iconId) {
        document.getElementById(buttonId).addEventListener('click', function () {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    }

    setupPasswordToggle('togglePassword', 'password', 'passwordIcon');

    setupPasswordToggle(
        'toggleConfirmation',
        'password_confirmation',
        'confirmationIcon'
    );
</script>

@endsection
