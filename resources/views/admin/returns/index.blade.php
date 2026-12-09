@extends('layouts.admin')

@section('title', 'Pengembalian Buku - LibraBook')
@section('breadcrumb', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')
@section('page-description', 'Kelola pengembalian buku dan pantau riwayat transaksi anggota.')

@section('content')

<style>
    .return-index {
        color: #344054;
    }

    .return-index .card {
        border: 1px solid #eaecf0 !important;
        border-radius: 12px;
    }

    .return-index .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1d2939;
    }

    .return-index .stat-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .return-index .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(16, 24, 40, .08) !important;
    }

    .return-index .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .return-index .stat-label {
        font-size: 12px;
        color: #667085;
        margin-bottom: 7px;
    }

    .return-index .stat-value {
        font-size: 27px;
        font-weight: 800;
        color: #1d2939;
        line-height: 1.2;
    }

    .return-index .nav-tabs {
        border-bottom: 1px solid #eaecf0;
        gap: 8px;
    }

    .return-index .nav-tabs .nav-link {
        border: 0;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        color: #667085;
        padding: 13px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .return-index .nav-tabs .nav-link:hover {
        color: #0d6efd;
    }

    .return-index .nav-tabs .nav-link.active {
        color: #0d6efd;
        background: transparent;
        border-bottom-color: #0d6efd;
    }

    .return-index .table thead th {
        background: #f9fafb;
        color: #667085;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        white-space: nowrap;
        padding: 15px 12px;
        border-bottom: 1px solid #eaecf0;
    }

    .return-index .table tbody td {
        padding: 15px 12px;
        font-size: 13px;
        border-color: #f0f1f3;
    }

    .return-index .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .return-index .btn {
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        padding: 8px 13px;
    }

    .return-index .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .return-index .empty-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f2f4f7;
        color: #98a2b3;
        font-size: 27px;
        margin: 0 auto 15px;
    }

    .return-index .modal-content {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
    }

    .return-index .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eaecf0;
    }

    .return-index .modal-body {
        padding: 24px;
    }

    .return-index .modal-footer {
        padding: 16px 24px;
        background: #f9fafb;
        border-top: 1px solid #eaecf0;
    }

    .return-index .book-return-item {
        border: 1px solid #eaecf0;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 12px;
    }

    .return-index .form-control {
        border-radius: 8px;
        font-size: 13px;
    }

    .return-index .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 576px) {
        .return-index .nav-tabs .nav-link {
            padding: 11px 8px;
            font-size: 11px;
        }

        .return-index .modal-body {
            padding: 16px;
        }
    }
</style>

<div class="return-index">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Peminjaman Aktif</div>
                            <div class="stat-value text-primary">
                                {{ $loans->total() }}
                            </div>
                            <div class="small text-muted mt-1">Transaksi berjalan</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-journal-bookmark"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Peminjaman Terlambat</div>
                            <div class="stat-value text-warning">
                                {{ $lateLoansCount }}
                            </div>
                            <div class="small text-muted mt-1">Perlu ditindaklanjuti</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Riwayat Pengembalian</div>
                            <div class="stat-value text-success">
                                {{ $returnRecords->total() }}
                            </div>
                            <div class="small text-muted mt-1">Catatan transaksi</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-arrow-return-left"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TAB NAVIGASI --}}
    <ul class="nav nav-tabs mb-4" id="returnTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button
                class="nav-link active"
                id="active-tab"
                data-bs-toggle="tab"
                data-bs-target="#active-content"
                type="button"
                role="tab"
                aria-controls="active-content"
                aria-selected="true"
            >
                <i class="bi bi-book-half me-1"></i>
                Pengembalian Aktif
                <span class="badge rounded-pill bg-primary ms-1">
                    {{ $loans->total() }}
                </span>
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link"
                id="history-tab"
                data-bs-toggle="tab"
                data-bs-target="#history-content"
                type="button"
                role="tab"
                aria-controls="history-content"
                aria-selected="false"
            >
                <i class="bi bi-clock-history me-1"></i>
                Riwayat Pengembalian
                <span class="badge rounded-pill bg-secondary ms-1">
                    {{ $returnRecords->total() }}
                </span>
            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- TAB PEMINJAMAN AKTIF --}}
        <div
            class="tab-pane fade show active"
            id="active-content"
            role="tabpanel"
            aria-labelledby="active-tab"
            tabindex="0"
        >

            <div class="card shadow-sm">

                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="section-title mb-1">
                                Daftar Peminjaman Aktif
                            </div>
                            <div class="small text-muted">
                                Pilih transaksi untuk memproses pengembalian buku.
                            </div>
                        </div>

                        <span class="badge bg-light text-secondary border px-3 py-2">
                            {{ $loans->total() }} Transaksi
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead>
                                <tr>
                                    <th class="ps-4">Nomor Peminjaman</th>
                                    <th>Anggota</th>
                                    <th class="text-center">Total Buku</th>
                                    <th class="text-center">Sisa Buku</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($loans as $loan)

                                    @php
                                        $totalBooks = $loan->details->sum('quantity');

                                        $returnedBooks = $loan->details->sum(
                                            fn($detail) => $detail->returnRecords->sum('quantity')
                                        );

                                        $remainingBooks = $totalBooks - $returnedBooks;

                                        $isLate = $loan->due_date->lt(today());
                                    @endphp

                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-primary">
                                                {{ $loan->loan_number }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="fw-semibold text-dark">
                                                {{ $loan->user->name ?? '-' }}
                                            </div>
                                            <small class="text-muted">
                                                Anggota perpustakaan
                                            </small>
                                        </td>

                                        <td class="text-center">
                                            {{ $totalBooks }} buku
                                        </td>

                                        <td class="text-center">
                                            <span class="fw-bold {{ $remainingBooks > 0 ? 'text-dark' : 'text-success' }}">
                                                {{ $remainingBooks }} buku
                                            </span>
                                        </td>

                                        <td>
                                            <div class="{{ $isLate ? 'text-danger fw-semibold' : '' }}">
                                                {{ $loan->due_date->format('d/m/Y') }}
                                            </div>
                                        </td>

                                        <td>
                                            @if($isLate)
                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                                    <i class="bi bi-clock-history me-1"></i>
                                                    Terlambat
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                                                    <i class="bi bi-book me-1"></i>
                                                    Dipinjam
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center pe-4">
                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#returnModal{{ $loan->id }}"
                                            >
                                                <i class="bi bi-arrow-return-left me-1"></i>
                                                Proses
                                            </button>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <div class="empty-icon">
                                                    <i class="bi bi-inbox"></i>
                                                </div>
                                                <div class="fw-bold text-dark mb-1">
                                                    Belum Ada Peminjaman Aktif
                                                </div>
                                                <div class="small text-muted">
                                                    Transaksi peminjaman yang perlu dikembalikan akan muncul di sini.
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="card-footer bg-white border-0 px-4 py-3">
                    {{ $loans->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

        {{-- TAB RIWAYAT --}}
        <div
            class="tab-pane fade"
            id="history-content"
            role="tabpanel"
            aria-labelledby="history-tab"
            tabindex="0"
        >

            <div class="card shadow-sm">

                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="section-title mb-1">
                                Riwayat Transaksi Pengembalian
                            </div>
                            <div class="small text-muted">
                                Catatan pengembalian buku yang sudah diproses petugas.
                            </div>
                        </div>

                        <span class="badge bg-light text-secondary border px-3 py-2">
                            {{ $returnRecords->total() }} Catatan
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead>
                                <tr>
                                    <th class="ps-4">Nomor Peminjaman</th>
                                    <th>Anggota</th>
                                    <th>Judul Buku</th>
                                    <th class="text-center">Jumlah Kembali</th>
                                    <th>Tanggal Kembali</th>
                                    <th class="text-center">Terlambat</th>
                                    <th>Denda</th>
                                    <th class="pe-4">Petugas</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($returnRecords as $record)

                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-primary">
                                                {{ $record->loanDetail->loan->loan_number ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $record->loanDetail->loan->user->name ?? '-' }}
                                        </td>

                                        <td>
                                            <div class="fw-semibold text-dark">
                                                {{ $record->loanDetail->book->title ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                                {{ $record->quantity }} buku
                                            </span>
                                        </td>

                                        <td>
                                            {{ $record->returned_at?->format('d/m/Y H:i') ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            @if($record->late_days > 0)
                                                <span class="text-danger fw-semibold">
                                                    {{ $record->late_days }} hari
                                                </span>
                                            @else
                                                <span class="text-success">
                                                    Tepat waktu
                                                </span>
                                            @endif
                                        </td>

                                        <td class="fw-semibold">
                                            Rp {{ number_format($record->fine_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="pe-4">
                                            {{ $record->officer->name ?? '-' }}
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <div class="empty-icon">
                                                    <i class="bi bi-clock-history"></i>
                                                </div>
                                                <div class="fw-bold text-dark mb-1">
                                                    Belum Ada Riwayat Pengembalian
                                                </div>
                                                <div class="small text-muted">
                                                    Catatan transaksi pengembalian akan ditampilkan di sini.
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="card-footer bg-white border-0 px-4 py-3">
                    {{ $returnRecords->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

    {{-- MODAL DILETAKKAN DI LUAR TABEL --}}
    @foreach($loans as $loan)

        <div
            class="modal fade"
            id="returnModal{{ $loan->id }}"
            tabindex="-1"
            aria-labelledby="returnModalLabel{{ $loan->id }}"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <div>
                            <h5
                                class="modal-title fw-bold"
                                id="returnModalLabel{{ $loan->id }}"
                            >
                                <i class="bi bi-arrow-return-left text-primary me-2"></i>
                                Form Pengembalian Buku
                            </h5>
                            <small class="text-muted">
                                Nomor Peminjaman: {{ $loan->loan_number }}
                            </small>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>

                    <form action="{{ route('returns.store', $loan) }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="alert alert-primary border-0 small">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Masukkan jumlah buku yang dikembalikan. Pengembalian dapat dilakukan sebagian.
                            </div>

                            @foreach($loan->details as $detail)

                                @php
                                    $alreadyReturned = $detail->returnRecords->sum('quantity');
                                    $remaining = $detail->quantity - $alreadyReturned;
                                @endphp

                                <div class="book-return-item">

                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                        <div>
                                            <div class="fw-bold text-dark">
                                                {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                            </div>
                                            <div class="small text-muted mt-1">
                                                <span class="me-2">
                                                    Dipinjam: {{ $detail->quantity }}
                                                </span>
                                                <span class="me-2">
                                                    Kembali: {{ $alreadyReturned }}
                                                </span>
                                                <span class="text-primary fw-semibold">
                                                    Sisa: {{ $remaining }}
                                                </span>
                                            </div>
                                        </div>

                                        @if($remaining == 0)
                                            <span class="badge bg-success-subtle text-success">
                                                Lengkap
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                Belum Lengkap
                                            </span>
                                        @endif
                                    </div>

                                    <div class="row align-items-center g-2">
                                        <div class="col-7">
                                            <label
                                                for="quantity-{{ $loan->id }}-{{ $detail->id }}"
                                                class="form-label small mb-0"
                                            >
                                                Jumlah dikembalikan sekarang
                                            </label>
                                        </div>

                                        <div class="col-5">
                                            <input
                                                id="quantity-{{ $loan->id }}-{{ $detail->id }}"
                                                type="number"
                                                name="quantities[{{ $detail->id }}]"
                                                min="0"
                                                max="{{ $remaining }}"
                                                value="{{ old('quantities.' . $detail->id, 0) }}"
                                                class="form-control form-control-sm text-center"
                                                {{ $remaining == 0 ? 'disabled' : '' }}
                                            >
                                        </div>
                                    </div>

                                </div>

                            @endforeach

                            <div class="mb-2 mt-4">
                                <label class="form-label fw-semibold">
                                    Catatan Pengembalian
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>

                                <textarea
                                    name="notes"
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="Catatan kondisi buku..."
                                >{{ old('notes') }}</textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Proses pengembalian buku ini?')"
                            >
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Pengembalian
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    @endforeach

</div>

@endsection
