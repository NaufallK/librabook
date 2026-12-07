@extends('layouts.admin')

@section('title', 'Edit Buku - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Edit Buku')
@section('page-title', 'Edit Buku')
@section('page-description', 'Perbarui informasi dan data koleksi buku perpustakaan.')

@section('styles')
<style>
    .book-form-page {
        color: #24334d;
    }

    .book-form-card {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .book-form-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .book-form-header h5 {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .book-form-header p {
        color: #8290a5;
        font-size: 12px;
        margin: 0;
    }

    .book-form-body {
        padding: 25px 24px;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #102e68;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .form-section-title i {
        font-size: 16px;
        color: #1760b5;
    }

    .book-form-page .form-label {
        color: #344968;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .book-form-page .form-control,
    .book-form-page .form-select {
        min-height: 42px;
        border: 1px solid #dce4ef;
        border-radius: 8px;
        color: #344968;
        font-size: 13px;
        box-shadow: none;
    }

    .book-form-page .form-control:focus,
    .book-form-page .form-select:focus {
        border-color: #1760b5;
        box-shadow: 0 0 0 3px rgba(23, 96, 181, .10);
    }

    .book-form-page .form-control::placeholder {
        color: #a4afbf;
    }

    .book-form-page .invalid-feedback {
        font-size: 11px;
    }

    .form-divider {
        border-top: 1px solid #edf1f6;
        margin: 25px 0;
    }

    .stock-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #edf5ff;
        color: #1760b5;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        margin-top: 8px;
    }

    .book-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 24px;
        background: #fbfcfe;
        border-top: 1px solid #edf1f6;
    }

    .btn-book-primary {
        background: #1760b5;
        color: #fff;
        border: 1px solid #1760b5;
        border-radius: 8px;
        padding: 9px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-book-primary:hover {
        background: #102e68;
        border-color: #102e68;
        color: #fff;
    }

    .btn-book-outline {
        background: #fff;
        color: #526078;
        border: 1px solid #d8e2ef;
        border-radius: 8px;
        padding: 9px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-book-outline:hover {
        background: #f3f7fc;
        color: #102e68;
    }

    .required-note {
        color: #8290a5;
        font-size: 11px;
    }

    @media (max-width: 767px) {
        .book-form-body {
            padding: 20px 16px;
        }

        .book-form-header {
            padding: 18px 16px;
        }

        .book-form-footer {
            padding: 15px 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="book-form-page">
    <div class="book-form-card">

        <div class="book-form-header">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-pencil-square text-primary"></i>
                <h5>Edit Informasi Buku</h5>
            </div>
            <p>
                Perbarui informasi buku:
                <strong>{{ $book->title }}</strong>
            </p>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="book-form-body">

                {{-- Identitas Buku --}}
                <div class="form-section-title">
                    <i class="bi bi-book"></i>
                    Identitas Buku
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Kode Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code', $book->code) }}"
                            required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn"
                            class="form-control @error('isbn') is-invalid @enderror"
                            value="{{ old('isbn', $book->isbn) }}"
                            placeholder="Masukkan nomor ISBN">
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            Judul Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $book->title) }}"
                            required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-divider"></div>

                {{-- Klasifikasi Buku --}}
                <div class="form-section-title">
                    <i class="bi bi-collection"></i>
                    Klasifikasi dan Lokasi
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Rak <span class="text-danger">*</span>
                        </label>
                        <select name="shelf_id"
                            class="form-select @error('shelf_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Rak --</option>
                            @foreach($shelves as $shelf)
                                <option value="{{ $shelf->id }}"
                                    {{ old('shelf_id', $book->shelf_id) == $shelf->id ? 'selected' : '' }}>
                                    {{ $shelf->name ?? $shelf->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('shelf_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-divider"></div>

                {{-- Informasi Penerbitan --}}
                <div class="form-section-title">
                    <i class="bi bi-pencil-square"></i>
                    Informasi Penerbitan
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="author"
                            class="form-control @error('author') is-invalid @enderror"
                            value="{{ old('author', $book->author) }}"
                            required>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher"
                            class="form-control @error('publisher') is-invalid @enderror"
                            value="{{ old('publisher', $book->publisher) }}"
                            placeholder="Nama penerbit">
                        @error('publisher')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="publication_year"
                            class="form-control @error('publication_year') is-invalid @enderror"
                            value="{{ old('publication_year', $book->publication_year) }}"
                            min="1900" max="{{ date('Y') }}"
                            placeholder="Contoh: 2024">
                        @error('publication_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Stok Total <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="stock_total"
                            class="form-control @error('stock_total') is-invalid @enderror"
                            value="{{ old('stock_total', $book->stock_total) }}"
                            min="0" required>

                        <div class="stock-info">
                            <i class="bi bi-box-seam"></i>
                            Stok tersedia saat ini: {{ $book->stock_available }}
                        </div>

                        @error('stock_total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="required-note mt-4">
                    <span class="text-danger">*</span> Wajib diisi
                </div>

            </div>

            <div class="book-form-footer">
                <a href="{{ route('books.index') }}" class="btn btn-book-outline">
                    <i class="bi bi-x-lg me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn btn-book-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
