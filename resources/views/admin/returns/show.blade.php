@extends('layouts.admin')

@section('title', 'Detail Pengembalian - LibraBook')
@section('breadcrumb', 'Pengembalian Buku / Detail')
@section('page-title', 'Detail Pengembalian')
@section('page-description', 'Periksa informasi peminjaman dan proses pengembalian buku anggota.')

@section('content')

@php
    $totalBooks = $loan->details->sum('quantity');

    $returnedBooks = $loan->details->sum(
        fn($detail) => $detail->returnRecords->sum('quantity')
    );

    $remainingBooks = $totalBooks - $returnedBooks;

    $lateDays = $loan->due_date->lt(today())
        ? (int) $loan->due_date->diffInDays(today())
        : 0;

    $isLate = $lateDays > 0;
@endphp

<style>
    .return-page {
        color: #344054;
    }

    .return-page .card {
        border: 1px solid #eaecf0 !important;
        border-radius: 12px;
    }

    .return-page .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1d2939;
    }

    .return-page .stat-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .return-page .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(16, 24, 40, .08) !important;
    }

    .return-page .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .return-page .info-label {
        color: #667085;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .return-page .info-value {
        color: #1d2939;
        font-weight: 600;
        font-size: 14px;
    }

    .return-page .table thead th {
        color: #667085;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
        background: #f9fafb;
        border-bottom: 1px solid #eaecf0;
        padding: 15px 12px;
    }

    .return-page .table tbody td {
        padding: 16px 12px;
        border-color: #f0f1f3;
        font-size: 13px;
    }

    .return-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .return-page .return-quantity {
        max-width: 100px;
        margin: auto;
        text-align: center;
        font-weight: 600;
    }

    .return-page .return-quantity:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
    }

    .return-page .fine-panel {
        background: #f5f8ff;
        border-top: 1px solid #e3eafc;
    }

    .return-page .fine-total {
        font-size: 22px;
        font-weight: 800;
        color: #0d6efd;
    }

    .return-page .form-control {
        border-color: #d0d5dd;
        border-radius: 8px;
        font-size: 13px;
    }

    .return-page .btn {
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 16px;
    }

    .return-page .card-header {
        border-radius: 12px 12px 0 0;
    }
</style>

<div class="return-page">

    {{-- ALERT VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex gap-2">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>
                    <strong>Pengembalian belum dapat disimpan.</strong>
                    <ul class="mb-0 mt-2 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- INFORMASI PEMINJAMAN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="section-title mb-1">
                        <i class="bi bi-receipt text-primary me-2"></i>
                        Informasi Peminjaman
                    </div>
                    <div class="small text-muted">
                        Detail transaksi dan identitas anggota.
                    </div>
                </div>

                @if($isLate)
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                        <i class="bi bi-clock-history me-1"></i>
                        Terlambat {{ $lateDays }} Hari
                    </span>
                @else
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                        <i class="bi bi-book-half me-1"></i>
                        Dipinjam
                    </span>
                @endif
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="info-label">Nomor Peminjaman</div>
                    <div class="info-value text-primary">
                        {{ $loan->loan_number }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Nama Anggota</div>
                    <div class="info-value">
                        <i class="bi bi-person-circle text-muted me-1"></i>
                        {{ $loan->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Tanggal Peminjaman</div>
                    <div class="info-value">
                        <i class="bi bi-calendar3 text-muted me-1"></i>
                        {{ $loan->loan_date->format('d/m/Y') }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Tanggal Jatuh Tempo</div>
                    <div class="info-value {{ $isLate ? 'text-danger' : '' }}">
                        <i class="bi bi-calendar-check text-muted me-1"></i>
                        {{ $loan->due_date->format('d/m/Y') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- RINGKASAN BUKU --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted mb-2">Total Buku Dipinjam</div>
                            <div class="fs-3 fw-bold text-primary">{{ $totalBooks }}</div>
                            <div class="small text-muted">Eksemplar</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-book"></i>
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
                            <div class="small text-muted mb-2">Sudah Dikembalikan</div>
                            <div class="fs-3 fw-bold text-success">{{ $returnedBooks }}</div>
                            <div class="small text-muted">Eksemplar</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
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
                            <div class="small text-muted mb-2">Sisa Buku</div>
                            <div class="fs-3 fw-bold text-warning">{{ $remainingBooks }}</div>
                            <div class="small text-muted">Eksemplar</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FORM PENGEMBALIAN --}}
    <form action="{{ route('returns.store', $loan) }}" method="POST">
        @csrf

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="section-title mb-1">
                            <i class="bi bi-journal-text text-primary me-2"></i>
                            Daftar Buku yang Dipinjam
                        </div>
                        <div class="small text-muted">
                            Masukkan jumlah buku yang dikembalikan pada transaksi ini.
                        </div>
                    </div>

                    <span class="badge bg-light text-secondary border">
                        {{ $loan->details->count() }} Judul Buku
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="ps-4">Informasi Buku</th>
                                <th class="text-center">Dipinjam</th>
                                <th class="text-center">Sudah Kembali</th>
                                <th class="text-center">Sisa</th>
                                <th class="text-center">Kembali Sekarang</th>
                                <th class="pe-4">Estimasi Denda</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($loan->details as $detail)

                                @php
                                    $alreadyReturned = $detail->returnRecords->sum('quantity');
                                    $remaining = $detail->quantity - $alreadyReturned;

                                    $oldQuantity = (int) old(
                                        'quantities.' . $detail->id,
                                        0
                                    );

                                    $oldQuantity = min(max($oldQuantity, 0), $remaining);
                                @endphp

                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark">
                                            {{ $detail->book->title ?? '-' }}
                                        </div>
                                        <div class="small text-muted mt-1">
                                            <i class="bi bi-upc-scan me-1"></i>
                                            {{ $detail->book->code ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="text-center fw-semibold">
                                        {{ $detail->quantity }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                            {{ $alreadyReturned }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                            {{ $remaining }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <input
                                            type="number"
                                            name="quantities[{{ $detail->id }}]"
                                            value="{{ $oldQuantity }}"
                                            min="0"
                                            max="{{ $remaining }}"
                                            data-late-days="{{ $lateDays }}"
                                            class="form-control form-control-sm return-quantity"
                                            {{ $remaining === 0 ? 'disabled' : '' }}
                                        >
                                    </td>

                                    <td class="pe-4">
                                        <span class="fine-preview fw-semibold text-dark">
                                            Rp {{ number_format(
                                                $oldQuantity * $lateDays * 1000,
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </span>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>

            {{-- INFORMASI DENDA --}}
            <div class="fine-panel p-4">

                <div class="d-flex gap-3 align-items-start mb-3">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark mb-1">Ketentuan Denda</div>
                        <div class="small text-muted">
                            Denda sebesar Rp1.000 per eksemplar per hari keterlambatan.
                        </div>
                        <div class="small mt-1">
                            Keterlambatan saat ini:
                            <strong class="{{ $isLate ? 'text-danger' : 'text-success' }}">
                                {{ $lateDays }} hari
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
                    <div>
                        <div class="fw-semibold text-dark">Estimasi Total Denda</div>
                        <div class="small text-muted">
                            Berdasarkan jumlah buku yang dikembalikan sekarang.
                        </div>
                    </div>

                    <div class="fine-total" id="total-fine">
                        Rp 0
                    </div>
                </div>

            </div>

            {{-- CATATAN --}}
            <div class="card-body p-4 border-top">

                <label for="notes" class="form-label fw-semibold">
                    <i class="bi bi-pencil-square text-primary me-1"></i>
                    Catatan Pengembalian
                    <span class="text-muted fw-normal">(Opsional)</span>
                </label>

                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    maxlength="500"
                    class="form-control"
                    placeholder="Tuliskan kondisi buku atau catatan lainnya..."
                >{{ old('notes') }}</textarea>

                <div class="form-text">
                    Maksimal 500 karakter.
                </div>

            </div>

            {{-- FOOTER TOMBOL --}}
            <div class="card-footer bg-light p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div class="small text-muted">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Pastikan jumlah buku sudah benar sebelum menyimpan.
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('returns.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Simpan transaksi pengembalian buku ini?')"
                        >
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Pengembalian
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputs = document.querySelectorAll('.return-quantity');
    const totalFineElement = document.getElementById('total-fine');

    function formatRupiah(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    function updateFine() {
        let totalFine = 0;

        inputs.forEach(function (input) {

            const max = parseInt(input.max) || 0;
            const quantity = Math.min(
                max,
                Math.max(0, parseInt(input.value) || 0)
            );

            const lateDays = parseInt(input.dataset.lateDays) || 0;
            const fine = quantity * lateDays * 1000;

            const preview = input.closest('tr')
                .querySelector('.fine-preview');

            if (preview) {
                preview.textContent = formatRupiah(fine);
            }

            totalFine += fine;
        });

        totalFineElement.textContent = formatRupiah(totalFine);
    }

    inputs.forEach(function (input) {
        input.addEventListener('input', updateFine);
    });

    updateFine();

});
</script>
@endsection
