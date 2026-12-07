@extends('layouts.admin')

@section('title', 'Kategori Buku - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Kategori')
@section('page-title', 'Kategori Buku')
@section('page-description', 'Kelola kategori untuk mengelompokkan koleksi buku perpustakaan.')

@section('styles')
<style>
    .category-page {
        color: #26364b;
    }

    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h4 {
        color: #102E68;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #8492a6;
        font-size: 13px;
        margin-bottom: 0;
    }

    .btn-add-category {
        background: #1760B5;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-add-category:hover {
        background: #102E68;
        color: #fff;
        transform: translateY(-1px);
    }

    .category-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    .category-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .category-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf1f6;
    }

    .category-card-title {
        color: #102E68;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .category-card-subtitle {
        color: #91a0b4;
        font-size: 12px;
        margin: 0;
    }

    .category-count-label {
        background: #edf5ff;
        color: #1760B5;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .category-search {
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #edf1f6;
    }

    .category-search .form-control {
        min-height: 40px;
        border-color: #e2e8f0;
        border-radius: 8px 0 0 8px;
        font-size: 13px;
        box-shadow: none;
    }

    .category-search .form-control:focus {
        border-color: #7eafe8;
    }

    .btn-search {
        background: #1760B5;
        color: #fff;
        border: none;
        font-size: 13px;
        font-weight: 500;
        padding: 0 17px;
    }

    .btn-search:hover {
        background: #102E68;
        color: #fff;
    }

    .btn-reset {
        display: flex;
        align-items: center;
        border: 1px solid #e2e8f0;
        color: #64748b;
        background: #fff;
        font-size: 13px;
        padding: 0 13px;
    }

    .btn-reset:hover {
        background: #f8fafc;
        color: #dc3545;
    }

    .category-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .category-table thead th {
        background: #102E68;
        color: #fff;
        border: none;
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .category-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #edf1f6;
        color: #536277;
        font-size: 13px;
        vertical-align: middle;
    }

    .category-table tbody tr:last-child td {
        border-bottom: none;
    }

    .category-table tbody tr:hover {
        background: #f8fbff;
    }

    .category-number {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .category-name {
        color: #263f65;
        font-weight: 600;
    }

    .category-description {
        max-width: 340px;
        white-space: normal;
        line-height: 1.6;
    }

    .book-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        background: #edf5ff;
        color: #1760B5;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 14px;
        transition: .2s ease;
    }

    .btn-edit-category {
        color: #1760B5;
        background: #edf5ff;
        border: 1px solid #dceaff;
    }

    .btn-edit-category:hover {
        background: #1760B5;
        color: #fff;
    }

    .btn-delete-category {
        color: #dc3545;
        background: #fff0f1;
        border: 1px solid #ffdcdf;
    }

    .btn-delete-category:hover {
        color: #fff;
        background: #dc3545;
    }

    .category-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .category-empty-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border-radius: 15px;
        background: #f0f5fb;
        color: #8ba6c9;
        font-size: 24px;
    }

    .category-empty-title {
        color: #52647d;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .category-empty-text {
        color: #9aa8b9;
        font-size: 12px;
        margin: 0;
    }

    .category-pagination {
        padding: 15px 22px;
        border-top: 1px solid #edf1f6;
    }

    .category-pagination .pagination {
        margin-bottom: 0;
        justify-content: flex-end;
    }

    .category-pagination .page-link {
        color: #1760B5;
        border-color: #e5ebf3;
        font-size: 12px;
        box-shadow: none;
    }

    .category-pagination .page-item.active .page-link {
        background: #1760B5;
        border-color: #1760B5;
        color: #fff;
    }

    @media (max-width: 767.98px) {
        .page-heading {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 14px;
        }

        .btn-add-category {
            width: 100%;
        }

        .category-card-header,
        .category-search {
            padding: 15px;
        }

        .category-table thead th,
        .category-table tbody td {
            padding: 12px;
        }

        .category-pagination {
            padding: 15px;
        }
    }
</style>
@endsection

@section('content')
<div class="category-page">

    {{-- Page Heading --}}
    <div class="page-heading d-flex justify-content-between align-items-center">
        <div>
            <h4>Daftar Kategori Buku</h4>
            <p>Informasi dan pengelompokan kategori koleksi perpustakaan.</p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="btn btn-add-category">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Kategori
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success category-alert alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger category-alert alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Category Card --}}
    <div class="category-card">

        {{-- Card Header --}}
        <div class="category-card-header">
            <div>
                <div class="category-card-title">Data Kategori</div>
                <p class="category-card-subtitle">
                    Daftar kategori buku yang tersedia di perpustakaan.
                </p>
            </div>

            <span class="category-count-label">
                <i class="bi bi-tags me-1"></i>
                Kategori Buku
            </span>
        </div>

        {{-- Search --}}
        <div class="category-search">
            <form method="GET" action="{{ route('categories.index') }}">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"
                          style="border-color: #e2e8f0;">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input type="text"
                           name="search"
                           class="form-control border-start-0"
                           placeholder="Cari nama atau deskripsi kategori..."
                           value="{{ $search }}">

                    <button class="btn btn-search" type="submit">
                        Cari
                    </button>

                    @if($search)
                        <a href="{{ route('categories.index') }}"
                           class="btn btn-reset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table category-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 65px;">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 145px;">Jumlah Buku</th>
                        <th style="width: 120px;" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <span class="category-number">
                                    {{ $categories->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <span class="category-name">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td>
                                <div class="category-description">
                                    {{ $category->description ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="book-count-badge">
                                    <i class="bi bi-book"></i>
                                    {{ $category->books_count ?? 0 }} buku
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-action btn-edit-category"
                                       title="Edit kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-action btn-delete-category"
                                                title="Hapus kategori">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="category-empty">
                                <div class="category-empty-icon">
                                    <i class="bi bi-tags"></i>
                                </div>

                                <div class="category-empty-title">
                                    Belum ada data kategori
                                </div>

                                <p class="category-empty-text">
                                    @if($search)
                                        Tidak ditemukan kategori yang sesuai dengan pencarian.
                                    @else
                                        Data kategori buku belum tersedia.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($categories->hasPages())
            <div class="category-pagination">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>
@endsection
