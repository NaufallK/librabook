@extends('layouts.admin')

@section('title', 'Edit Kategori - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Kategori / Edit')
@section('page-title', 'Edit Kategori Buku')
@section('page-description', 'Perbarui informasi kategori koleksi buku perpustakaan.')

@section('styles')
<style>
    .category-form-page {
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

    .category-form-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(16, 46, 104, .04);
        overflow: hidden;
        max-width: 850px;
    }

    .category-form-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .category-form-icon {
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

    .category-form-title {
        color: #102E68;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .category-form-subtitle {
        color: #91a0b4;
        font-size: 12px;
        margin: 0;
    }

    .category-form-body {
        padding: 26px 24px;
    }

    .category-form-body .form-label {
        color: #42536b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .category-form-body .form-control {
        min-height: 42px;
        border: 1px solid #dfe6ef;
        border-radius: 8px;
        color: #34445a;
        font-size: 13px;
        box-shadow: none;
    }

    .category-form-body textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .category-form-body .form-control:focus {
        border-color: #7eafe8;
        box-shadow: 0 0 0 3px rgba(23, 96, 181, .08);
    }

    .category-form-body .form-control::placeholder {
        color: #a5b1c1;
    }

    .category-form-body .invalid-feedback {
        font-size: 12px;
    }

    .category-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 17px 24px;
        border-top: 1px solid #edf1f6;
        background: #fcfdff;
    }

    .category-form-footer .btn {
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-save-category {
        background: #1760B5;
        border: 1px solid #1760B5;
        color: #fff;
    }

    .btn-save-category:hover {
        background: #102E68;
        border-color: #102E68;
        color: #fff;
    }

    .btn-cancel-category {
        background: #fff;
        border: 1px solid #dfe6ef;
        color: #64748b;
    }

    .btn-cancel-category:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 576px) {
        .category-form-header {
            padding: 17px;
        }

        .category-form-body {
            padding: 20px 17px;
        }

        .category-form-footer {
            padding: 15px 17px;
        }

        .category-form-footer .btn {
            flex: 1;
        }
    }
</style>
@endsection

@section('content')
<div class="category-form-page">

    {{-- Page Heading --}}
    <div class="form-heading">
        <h4>Edit Informasi Kategori</h4>
        <p>
            Perbarui nama dan deskripsi kategori
            sesuai dengan informasi terbaru.
        </p>
    </div>

    {{-- Form Card --}}
    <div class="category-form-card">

        {{-- Card Header --}}
        <div class="category-form-header">
            <div class="category-form-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <div class="category-form-title">
                    Form Edit Kategori
                </div>

                <p class="category-form-subtitle">
                    Ubah informasi kategori buku yang dipilih.
                </p>
            </div>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="category-form-body">

                {{-- Nama Kategori --}}
                <div class="mb-4">
                    <label for="name" class="form-label">
                        Nama Kategori
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Contoh: Fiksi, Pendidikan, Sejarah"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-2">
                    <label for="description" class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Masukkan deskripsi singkat kategori buku..."
                    >{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Form Footer --}}
            <div class="category-form-footer">
                <a href="{{ route('categories.index') }}"
                   class="btn btn-cancel-category">
                    <i class="bi bi-x-lg me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn btn-save-category">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
