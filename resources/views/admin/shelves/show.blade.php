@extends('layouts.admin')

@section('title', 'Detail Rak - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Rak Buku / Detail')
@section('page-title', 'Detail Rak Buku')
@section('page-description', 'Informasi lengkap rak penyimpanan koleksi buku perpustakaan.')

@section('styles')
<style>
    .shelf-detail-page {
        color: #26364b;
    }

    .detail-heading {
        margin-bottom: 24px;
    }

    .detail-heading h4 {
        color: #102E68;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .detail-heading p {
        color: #8492a6;
        font-size: 13px;
        margin-bottom: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(16, 46, 104, .04);
        overflow: hidden;
    }

    .detail-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .detail-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .detail-icon {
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

    .detail-card-title {
        color: #102E68;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .detail-card-subtitle {
        color: #91a0b4;
        font-size: 12px;
        margin: 0;
    }

    .detail-card-body {
        padding: 26px 24px;
    }

    .detail-item {
        height: 100%;
        padding: 17px 18px;
        background: #f8fafd;
        border: 1px solid #edf1f6;
        border-radius: 9px;
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #8492a6;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .detail-label i {
        color: #1760B5;
        font-size: 15px;
    }

    .detail-value {
        color: #26364b;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .detail-value.code {
        color: #1760B5;
        letter-spacing: .4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-active {
        background: #e8f7ef;
        color: #198754;
    }

    .status-inactive {
        background: #eef1f5;
        color: #64748b;
    }

    .detail-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 17px 24px;
        border-top: 1px solid #edf1f6;
        background: #fcfdff;
    }

    .detail-card-footer .btn {
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-edit-shelf {
        background: #1760B5;
        border: 1px solid #1760B5;
        color: white;
    }

    .btn-edit-shelf:hover {
        background: #102E68;
        border-color: #102E68;
        color: white;
    }

    .btn-back-shelf {
        background: white;
        border: 1px solid #dfe6ef;
        color: #64748b;
    }

    .btn-back-shelf:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 576px) {
        .detail-card-header,
        .detail-card-body,
        .detail-card-footer {
            padding: 17px;
        }

        .detail-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-card-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .detail-card-footer .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="shelf-detail-page">

    {{-- Page Heading --}}
    <div class="detail-heading">
        <h4>Informasi Detail Rak</h4>
        <p>
            Lihat informasi lengkap rak penyimpanan buku
            yang dipilih.
        </p>
    </div>

    {{-- Detail Card --}}
    <div class="detail-card">

        {{-- Card Header --}}
        <div class="detail-card-header">
            <div class="detail-card-heading">
                <div class="detail-icon">
                    <i class="bi bi-bookshelf"></i>
                </div>

                <div>
                    <div class="detail-card-title">
                        Informasi Rak
                    </div>

                    <p class="detail-card-subtitle">
                        Detail data rak penyimpanan buku.
                    </p>
                </div>
            </div>

            <a href="{{ route('shelves.edit', $shelf) }}"
               class="btn btn-edit-shelf">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Rak
            </a>
        </div>

        {{-- Card Body --}}
        <div class="detail-card-body">
            <div class="row g-3">

                {{-- Kode Rak --}}
                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">
                            <i class="bi bi-upc-scan"></i>
                            Kode Rak
                        </div>

                        <p class="detail-value code">
                            {{ $shelf->code }}
                        </p>
                    </div>
                </div>

                {{-- Lokasi --}}
                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">
                            <i class="bi bi-geo-alt"></i>
                            Lokasi Rak
                        </div>

                        <p class="detail-value">
                            {{ $shelf->location }}
                        </p>
                    </div>
                </div>

                {{-- Kapasitas --}}
                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">
                            <i class="bi bi-box-seam"></i>
                            Kapasitas Penyimpanan
                        </div>

                        <p class="detail-value">
                            {{ $shelf->capacity }} buku
                        </p>
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">
                            <i class="bi bi-toggle-on"></i>
                            Status Rak
                        </div>

                        @if($shelf->status)
                            <span class="status-badge status-active">
                                <i class="bi bi-check-circle-fill"></i>
                                Aktif
                            </span>
                        @else
                            <span class="status-badge status-inactive">
                                <i class="bi bi-x-circle-fill"></i>
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- Card Footer --}}
        <div class="detail-card-footer">
            <a href="{{ route('shelves.index') }}"
               class="btn btn-back-shelf">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Daftar Rak
            </a>

            <a href="{{ route('shelves.edit', $shelf) }}"
               class="btn btn-edit-shelf">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Informasi Rak
            </a>
        </div>

    </div>

</div>
@endsection
