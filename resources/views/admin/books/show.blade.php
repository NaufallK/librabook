@extends('layouts.admin')

@section('title', 'Detail Buku - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Detail Buku')
@section('page-title', 'Detail Buku')
@section('page-description', 'Informasi lengkap mengenai koleksi buku perpustakaan.')

@section('styles')
<style>
    .book-detail-page {
        color: #24334d;
    }

    .book-detail-card {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .book-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .book-detail-header h5 {
        color: #172b4d;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .book-detail-header p {
        color: #8290a5;
        font-size: 12px;
        margin: 0;
    }

    .book-detail-body {
        padding: 24px;
    }

    .detail-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #102e68;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .detail-section-title i {
        color: #1760b5;
        font-size: 16px;
    }

    .book-detail-table {
        margin-bottom: 0;
    }

    .book-detail-table th,
    .book-detail-table td {
        padding: 13px 15px;
        border-color: #edf1f6;
        font-size: 13px;
        vertical-align: middle;
    }

    .book-detail-table th {
        width: 220px;
        color: #526078;
        font-weight: 600;
        background: #f8faff;
    }

    .book-detail-table td {
        color: #24334d;
    }

    .book-code {
        display: inline-block;
        padding: 5px 10px;
        background: #edf5ff;
        color: #1760b5;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-total {
        background: #edf5ff;
        color: #1760b5;
    }

    .stock-available {
        background: #e8f7ef;
        color: #198754;
    }

    .stock-empty {
        background: #fff0f0;
        color: #dc3545;
    }

    .book-detail-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        padding: 9px 16px;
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
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-book-outline:hover {
        background: #f3f7fc;
        color: #102e68;
    }

    @media (max-width: 767px) {
        .book-detail-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px 16px;
        }

        .book-detail-body {
            padding: 16px;
        }

        .book-detail-table th {
            width: 125px;
        }

        .book-detail-table th,
        .book-detail-table td {
            padding: 11px 10px;
            font-size: 12px;
        }

        .book-detail-footer {
            padding: 15px 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="book-detail-page">
    <div class="book-detail-card">

        <div class="book-detail-header">
            <div>
                <h5>
                    <i class="bi bi-book-half text-primary me-2"></i>
                    Informasi Buku
                </h5>
                <p>Detail informasi koleksi buku {{ $book->title }}.</p>
            </div>

            <span class="book-code">
                <i class="bi bi-upc-scan me-1"></i>
                {{ $book->code }}
            </span>
        </div>

        <div class="book-detail-body">

            {{-- Identitas Buku --}}
            <div class="detail-section-title">
                <i class="bi bi-book"></i>
                Identitas Buku
            </div>

            <div class="table-responsive">
                <table class="table table-bordered book-detail-table">
                    <tbody>
                        <tr>
                            <th>Kode Buku</th>
                            <td>
                                <span class="book-code">{{ $book->code }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>ISBN</th>
                            <td>{{ $book->isbn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Judul Buku</th>
                            <td class="fw-semibold">{{ $book->title }}</td>
                        </tr>
                        <tr>
                            <th>Penulis</th>
                            <td>{{ $book->author }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $book->publisher ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $book->publication_year ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="my-4"></div>

            {{-- Kategori dan Lokasi --}}
            <div class="detail-section-title">
                <i class="bi bi-geo-alt"></i>
                Kategori dan Lokasi Penyimpanan
            </div>

            <div class="table-responsive">
                <table class="table table-bordered book-detail-table">
                    <tbody>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $book->category->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Rak</th>
                            <td>
                                {{ $book->shelf->name ?? $book->shelf->code ?? '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="my-4"></div>

            {{-- Informasi Stok --}}
            <div class="detail-section-title">
                <i class="bi bi-box-seam"></i>
                Informasi Stok
            </div>

            <div class="table-responsive">
                <table class="table table-bordered book-detail-table">
                    <tbody>
                        <tr>
                            <th>Stok Total</th>
                            <td>
                                <span class="stock-item stock-total">
                                    <i class="bi bi-box"></i>
                                    {{ $book->stock_total }} Buku
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Stok Tersedia</th>
                            <td>
                                <span class="stock-item {{ $book->stock_available > 0 ? 'stock-available' : 'stock-empty' }}">
                                    <i class="bi bi-{{ $book->stock_available > 0 ? 'check-circle' : 'x-circle' }}"></i>
                                    {{ $book->stock_available }} Buku
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        <div class="book-detail-footer">
            <a href="{{ route('books.index') }}" class="btn btn-book-outline">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('books.edit', $book) }}" class="btn btn-book-primary">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Buku
            </a>
        </div>

    </div>
</div>
@endsection
