@extends('layouts.admin')

@section('title', 'Rak Buku - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Rak Buku')
@section('page-title', 'Manajemen Rak Buku')
@section('page-description', 'Kelola data rak penyimpanan koleksi buku perpustakaan.')

@section('styles')
<style>
    .shelf-page {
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

    .btn-add-shelf {
        background: #1760B5;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-add-shelf:hover {
        background: #102E68;
        color: #fff;
        transform: translateY(-1px);
    }

    .shelf-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    .shelf-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .shelf-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf1f6;
    }

    .shelf-card-title {
        color: #102E68;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .shelf-card-subtitle {
        color: #91a0b4;
        font-size: 12px;
        margin: 0;
    }

    .shelf-label {
        background: #edf5ff;
        color: #1760B5;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .shelf-search {
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #edf1f6;
    }

    .shelf-search .form-control {
        min-height: 40px;
        border-color: #e2e8f0;
        border-radius: 8px 0 0 8px;
        font-size: 13px;
        box-shadow: none;
    }

    .shelf-search .form-control:focus {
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

    .shelf-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .shelf-table thead th {
        background: #102E68;
        color: #fff;
        border: none;
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .shelf-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #edf1f6;
        color: #536277;
        font-size: 13px;
        vertical-align: middle;
    }

    .shelf-table tbody tr:last-child td {
        border-bottom: none;
    }

    .shelf-table tbody tr:hover {
        background: #f8fbff;
    }

    .shelf-number {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .shelf-code {
        color: #263f65;
        font-weight: 600;
    }

    .shelf-location {
        color: #64748b;
    }

    .shelf-capacity {
        color: #52647d;
        font-weight: 500;
    }

    .shelf-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .shelf-status.active {
        background: #e9f8ef;
        color: #21834a;
    }

    .shelf-status.inactive {
        background: #f1f3f5;
        color: #6c757d;
    }

    .shelf-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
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

    .btn-detail-shelf {
        color: #1760B5;
        background: #edf5ff;
        border: 1px solid #dceaff;
    }

    .btn-detail-shelf:hover {
        background: #1760B5;
        color: #fff;
    }

    .btn-edit-shelf {
        color: #b7791f;
        background: #fff8e8;
        border: 1px solid #f8e7bd;
    }

    .btn-edit-shelf:hover {
        background: #e6a23c;
        color: #fff;
    }

    .btn-delete-shelf {
        color: #dc3545;
        background: #fff0f1;
        border: 1px solid #ffdcdf;
    }

    .btn-delete-shelf:hover {
        color: #fff;
        background: #dc3545;
    }

    .shelf-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .shelf-empty-icon {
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

    .shelf-empty-title {
        color: #52647d;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .shelf-empty-text {
        color: #9aa8b9;
        font-size: 12px;
        margin: 0;
    }

    .shelf-pagination {
        padding: 15px 22px;
        border-top: 1px solid #edf1f6;
    }

    .shelf-pagination .pagination {
        margin-bottom: 0;
        justify-content: flex-end;
    }

    .shelf-pagination .page-link {
        color: #1760B5;
        border-color: #e5ebf3;
        font-size: 12px;
        box-shadow: none;
    }

    .shelf-pagination .page-item.active .page-link {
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

        .btn-add-shelf {
            width: 100%;
        }

        .shelf-card-header,
        .shelf-search {
            padding: 15px;
        }

        .shelf-table thead th,
        .shelf-table tbody td {
            padding: 12px;
        }

        .shelf-pagination {
            padding: 15px;
        }
    }
</style>
@endsection

@section('content')
<div class="shelf-page">

    {{-- Page Heading --}}
    <div class="page-heading d-flex justify-content-between align-items-center">
        <div>
            <h4>Daftar Rak Buku</h4>
            <p>Informasi rak penyimpanan dan kapasitas koleksi perpustakaan.</p>
        </div>

        <a href="{{ route('shelves.create') }}" class="btn btn-add-shelf">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Rak
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success shelf-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger shelf-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card Rak --}}
    <div class="shelf-card">

        {{-- Card Header --}}
        <div class="shelf-card-header">
            <div>
                <div class="shelf-card-title">Data Rak</div>
                <p class="shelf-card-subtitle">
                    Daftar rak penyimpanan buku yang tersedia di perpustakaan.
                </p>
            </div>

            <span class="shelf-label">
                <i class="bi bi-bookshelf me-1"></i>
                Rak Buku
            </span>
        </div>

        {{-- Search --}}
        <div class="shelf-search">
            <form action="{{ route('shelves.index') }}" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"
                          style="border-color: #e2e8f0;">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control border-start-0"
                           placeholder="Cari kode atau lokasi rak...">

                    <button type="submit" class="btn btn-search">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('shelves.index') }}" class="btn btn-reset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table shelf-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 65px;">No.</th>
                        <th>Kode Rak</th>
                        <th>Lokasi</th>
                        <th style="width: 150px;">Kapasitas</th>
                        <th style="width: 130px;">Status</th>
                        <th style="width: 145px;" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($shelves as $shelf)
                        <tr>
                            <td>
                                <span class="shelf-number">
                                    {{ $shelves->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <span class="shelf-code">
                                    {{ $shelf->code }}
                                </span>
                            </td>

                            <td>
                                <span class="shelf-location">
                                    <i class="bi bi-geo-alt me-1 text-secondary"></i>
                                    {{ $shelf->location }}
                                </span>
                            </td>

                            <td>
                                <span class="shelf-capacity">
                                    <i class="bi bi-book me-1 text-secondary"></i>
                                    {{ $shelf->capacity }} buku
                                </span>
                            </td>

                            <td>
                                @if($shelf->status)
                                    <span class="shelf-status active">
                                        <span class="shelf-status-dot"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="shelf-status inactive">
                                        <span class="shelf-status-dot"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('shelves.show', $shelf) }}"
                                       class="btn btn-action btn-detail-shelf"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('shelves.edit', $shelf) }}"
                                       class="btn btn-action btn-edit-shelf"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('shelves.destroy', $shelf) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-action btn-delete-shelf"
                                                title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="shelf-empty">
                                <div class="shelf-empty-icon">
                                    <i class="bi bi-bookshelf"></i>
                                </div>

                                <div class="shelf-empty-title">
                                    Data rak belum tersedia
                                </div>

                                <p class="shelf-empty-text">
                                    @if(request('search'))
                                        Tidak ditemukan rak yang sesuai dengan pencarian.
                                    @else
                                        Silakan tambahkan rak baru untuk mengelola penyimpanan buku.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($shelves->hasPages())
            <div class="shelf-pagination">
                {{ $shelves->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>
@endsection
