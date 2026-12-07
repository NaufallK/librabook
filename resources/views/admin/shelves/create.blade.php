@extends('layouts.admin')

@section('title', 'Tambah Rak - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Rak Buku / Tambah')
@section('page-title', 'Tambah Rak Buku')
@section('page-description', 'Tambahkan data rak penyimpanan koleksi buku perpustakaan.')

@section('styles')
<style>
    .shelf-form-page {
        color: #26364b;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h4 {
        color: #102E68;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .form-heading p {
        color: #8492a6;
        font-size: 13px;
        margin-bottom: 0;
    }

    .shelf-form-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .shelf-form-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .shelf-form-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #edf5ff;
        color: #1760B5;
        font-size: 20px;
    }

    .shelf-form-title {
        color: #102E68;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .shelf-form-subtitle {
        color: #91a0b4;
        font-size: 12px;
        margin: 0;
    }

    .shelf-form-body {
        padding: 26px 24px;
    }

    /* Form fields */
    .shelf-form-body .form-label {
        color: #42536b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .shelf-form-body .form-control,
    .shelf-form-body .form-select {
        min-height: 42px;
        border: 1px solid #dfe6ef;
        border-radius: 8px;
        color: #34445a;
        font-size: 13px;
        box-shadow: none;
    }

    .shelf-form-body textarea.form-control {
        min-height: 100px;
    }

    .shelf-form-body .form-control:focus,
    .shelf-form-body .form-select:focus {
        border-color: #7eafe8;
        box-shadow: 0 0 0 3px rgba(23, 96, 181, .08);
    }

    .shelf-form-body .form-text {
        color: #94a3b8;
        font-size: 11px;
    }

    .shelf-form-body .text-danger,
    .shelf-form-body .invalid-feedback {
        font-size: 12px;
    }

    .shelf-form-body .form-check-input:checked {
        background-color: #1760B5;
        border-color: #1760B5;
    }

    .shelf-form-body .form-check-label {
        color: #536277;
        font-size: 13px;
    }

    /* Tombol yang berasal dari partial form */
    .shelf-form-body .btn {
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    .shelf-form-body .btn-primary {
        background: #1760B5;
        border-color: #1760B5;
    }

    .shelf-form-body .btn-primary:hover {
        background: #102E68;
        border-color: #102E68;
    }

    .shelf-form-body .btn-outline-secondary {
        color: #64748b;
        border-color: #dfe6ef;
    }

    .shelf-form-body .btn-outline-secondary:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 576px) {
        .shelf-form-header {
            padding: 17px;
        }

        .shelf-form-body {
            padding: 20px 17px;
        }

        .shelf-form-body .d-flex {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')
<div class="shelf-form-page">

    {{-- Page Heading --}}
    <div class="form-heading">
        <h4>Tambah Rak Baru</h4>
        <p>
            Lengkapi informasi berikut untuk menambahkan
            rak penyimpanan buku.
        </p>
    </div>

    {{-- Form Card --}}
    <div class="shelf-form-card">

        {{-- Card Header --}}
        <div class="shelf-form-header">
            <div class="shelf-form-icon">
                <i class="bi bi-bookshelf"></i>
            </div>

            <div>
                <div class="shelf-form-title">
                    Form Tambah Rak
                </div>

                <p class="shelf-form-subtitle">
                    Masukkan informasi rak buku yang akan ditambahkan.
                </p>
            </div>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('shelves.store') }}" method="POST">
            @csrf

            <div class="shelf-form-body">
                @include('admin.shelves.form', [
                    'buttonText' => 'Simpan Rak'
                ])
            </div>
        </form>

    </div>

</div>
@endsection
