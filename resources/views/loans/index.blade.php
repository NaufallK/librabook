@extends('layouts.admin')

@php
    $isPetugas = auth()->user()->hasRole('petugas');
@endphp

@section('title', $isPetugas
    ? 'Manajemen Peminjaman - LibraBook Admin'
    : 'Peminjaman Saya - LibraBook')

@section('breadcrumb', $isPetugas ? 'Peminjaman' : 'Peminjaman Saya')

@section('page-title', $isPetugas
    ? 'Manajemen Peminjaman'
    : 'Peminjaman Saya')

@section('page-description', $isPetugas
    ? 'Kelola dan pantau seluruh data peminjaman buku.'
    : 'Pantau daftar dan status peminjaman buku Anda.')

@section('content')

<style>
    .loan-page {
        padding: 10px 0 30px;
    }

    .loan-heading {
        background: linear-gradient(110deg, #102e68, #1760b5);
        border-radius: 16px;
        padding: 25px 28px;
        color: white;
        box-shadow: 0 7px 20px rgba(16, 46, 104, 0.12);
    }

    .loan-heading h4 {
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .loan-heading p {
        color: rgba(255,255,255,.8);
        font-size: 13px;
        margin-bottom: 0;
    }

    .loan-heading-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255,255,255,.16);
        font-size: 22px;
        flex-shrink: 0;
    }

    .loan-card {
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 35, 65, 0.04);
    }

    .loan-card-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .loan-card-header h6 {
        font-size: 15px;
        font-weight: 750;
        color: #102e68;
        margin-bottom: 5px;
    }

    .loan-card-header p {
        font-size: 12px;
        color: #8491a3;
        margin-bottom: 0;
    }

    .loan-table {
        margin-bottom: 0;
        min-width: 750px;
    }

    .loan-table thead th {
        background: #f3f7fc;
        color: #75849a;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 15px 18px;
        border: none;
        white-space: nowrap;
    }

    .loan-table tbody td {
        padding: 16px 18px;
        border-color: #edf0f5;
        vertical-align: middle;
        font-size: 12px;
    }

    .loan-number {
        color: #1760b5;
        font-weight: 750;
        white-space: nowrap;
    }

    .loan-book {
        color: #34445b;
        margin-bottom: 6px;
        line-height: 1.5;
    }

    .loan-book:last-child {
        margin-bottom: 0;
    }

    .loan-quantity {
        display: inline-block;
        background: #edf4ff;
        color: #1760b5;
        border-radius: 20px;
        padding: 3px 8px;
        font-size: 10px;
        font-weight: 700;
    }

    .loan-date {
        color: #526174;
        white-space: nowrap;
    }

    .loan-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #edf4ff;
        color: #1760b5;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .loan-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .loan-empty i {
        font-size: 42px;
        color: #aab8ca;
    }

    .loan-empty h6 {
        font-weight: 750;
        color: #34445b;
        margin-top: 12px;
    }

    .loan-empty p {
        color: #8491a3;
        font-size: 12px;
        margin-bottom: 0;
    }

    .loan-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    /* Tombol Ajukan Peminjaman */
    .loan-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #ffffff;
        color: #1760B5;
        border: 1px solid #ffffff;
        border-radius: 10px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
    }

    .loan-action:hover {
        background: #edf4ff;
        border-color: #edf4ff;
        color: #102E68;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0, 0, 0, .12);
    }

    .loan-action i {
        font-size: 15px;
    }

    .loan-empty-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: #1760b5;
        border: 1px solid #1760b5;
        color: white;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
        box-shadow: 0 4px 10px rgba(23, 96, 181, .15);
    }

    .loan-empty-action:hover {
        background: #102e68;
        border-color: #102e68;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(16, 46, 104, .2);
    }

    @media(max-width: 576px) {
        .loan-heading {
            padding: 22px 18px;
        }

        .loan-heading h4 {
            font-size: 19px;
        }

        .loan-action {
            width: 100%;
        }

        .loan-card-header {
            padding: 17px;
        }

        .loan-pagination {
            padding: 15px;
        }
    }
</style>

<div class="loan-page">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Heading Anggota --}}
    @unless($isPetugas)

        <div class="loan-heading mb-4">

            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="loan-heading-icon">
                        <i class="bi bi-journal-bookmark"></i>
                    </div>

                    <div>
                        <h4>Peminjaman Saya</h4>
                        <p>Pantau daftar dan status peminjaman buku Anda.</p>
                    </div>

                </div>

                <a href="{{ route('loans.create') }}" class="loan-action">
                    <i class="bi bi-plus-lg"></i>
                    Ajukan Peminjaman
                </a>

            </div>

        </div>

    @endunless
    
    {{-- Heading Petugas --}}
    @if($isPetugas)

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                    <div>
                        <h5 class="fw-bold mb-1" style="color:#102e68;">
                            <i class="bi bi-journal-arrow-up me-2"></i>
                            Daftar Peminjaman
                        </h5>

                        <p class="text-muted small mb-0">
                            Informasi transaksi peminjaman buku anggota.
                        </p>
                    </div>

                    <a href="{{ route('loans.approvals') }}"
                    class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Persetujuan Peminjaman
                    </a>

                </div>
            </div>
        </div>

    @endif

    {{-- Tabel Peminjaman --}}
    <div class="loan-card">

        <div class="loan-card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">

            <div>
                <h6>
                    {{ $isPetugas ? 'Data Transaksi Peminjaman' : 'Riwayat Peminjaman' }}
                </h6>

                <p>
                    {{ $isPetugas
                        ? 'Daftar seluruh transaksi peminjaman yang tercatat.'
                        : 'Daftar buku yang pernah atau sedang Anda pinjam.' }}
                </p>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#edf4ff;color:#1760b5;">
                <i class="bi bi-list-ul me-1"></i>
                Peminjaman
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle loan-table">

                <thead>
                    <tr>
                        <th class="ps-4">No. Pinjam</th>

                        @if($isPetugas)
                            <th>Anggota</th>
                        @endif

                        <th>Buku Dipinjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($loans as $loan)

                        <tr>

                            <td class="ps-4">
                                <span class="loan-number">
                                    {{ $loan->loan_number }}
                                </span>
                            </td>

                            @if($isPetugas)
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                             style="width:32px;height:32px;background:#edf4ff;color:#1760b5;">
                                            {{ strtoupper(substr($loan->user->name ?? '-', 0, 1)) }}
                                        </div>

                                        <span class="fw-semibold text-dark">
                                            {{ $loan->user->name ?? '-' }}
                                        </span>

                                    </div>
                                </td>
                            @endif

                            <td>
                                @foreach($loan->details as $detail)

                                    <div class="loan-book">

                                        <i class="bi bi-book me-1 text-muted"></i>

                                        {{ $detail->book->title ?? '-' }}

                                        <span class="loan-quantity ms-1">
                                            {{ $detail->quantity }}x
                                        </span>

                                    </div>

                                @endforeach
                            </td>

                            <td>
                                <span class="loan-date">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="loan-date">
                                    <i class="bi bi-calendar-check me-1 text-muted"></i>
                                    {{ $loan->due_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td class="pe-4">
                                <span class="loan-status">
                                    {{ $loan->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="{{ $isPetugas ? 6 : 5 }}"
                                class="loan-empty">

                                <i class="bi bi-journal-x"></i>

                                <h6>Belum Ada Peminjaman</h6>

                                <p>
                                    {{ $isPetugas
                                        ? 'Belum ada transaksi peminjaman yang tercatat.'
                                        : 'Anda belum memiliki riwayat peminjaman buku.' }}
                                </p>

                                @unless($isPetugas)

                                    <a href="{{ route('loans.create') }}"
                                       class="loan-empty-action mt-3">

                                        <i class="bi bi-plus-lg"></i>
                                        Ajukan Peminjaman

                                    </a>

                                @endunless

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($loans->hasPages())

            <div class="loan-pagination">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection
