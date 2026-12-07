@extends('layouts.admin')

@section('title', 'Persetujuan Peminjaman - LibraBook')

@section('breadcrumb', 'Persetujuan Peminjaman')
@section('page-title', 'Persetujuan Peminjaman')
@section('page-description', 'Periksa dan proses pengajuan peminjaman dari anggota.')

@section('content')

<style>
    .approval-page {
        padding-bottom: 30px;
        color: #263445;
    }

    .approval-heading {
        background: linear-gradient(110deg, #102e68, #1760b5);
        border-radius: 16px;
        padding: 25px 28px;
        color: white;
        box-shadow: 0 7px 20px rgba(16, 46, 104, .12);
    }

    .approval-heading h4 {
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .approval-heading p {
        color: rgba(255,255,255,.8);
        font-size: 13px;
        margin-bottom: 0;
    }

    .approval-card {
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 35, 65, .04);
    }

    .approval-card-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .approval-card-header h6 {
        font-size: 15px;
        font-weight: 750;
        color: #102e68;
        margin-bottom: 5px;
    }

    .approval-card-header p {
        font-size: 12px;
        color: #8491a3;
        margin-bottom: 0;
    }

    .approval-table {
        min-width: 850px;
        margin-bottom: 0;
    }

    .approval-table thead th {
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

    .approval-table tbody td {
        padding: 17px 18px;
        border-color: #edf0f5;
        vertical-align: middle;
        font-size: 12px;
    }

    .approval-number {
        color: #1760b5;
        font-weight: 750;
        white-space: nowrap;
    }

    .approval-book {
        color: #34445b;
        margin-bottom: 6px;
    }

    .approval-book:last-child {
        margin-bottom: 0;
    }

    .approval-quantity {
        display: inline-block;
        background: #edf4ff;
        color: #1760b5;
        border-radius: 20px;
        padding: 3px 8px;
        font-size: 10px;
        font-weight: 700;
    }

    .approval-date {
        color: #526174;
        white-space: nowrap;
    }

    .approval-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .approval-empty i {
        font-size: 42px;
        color: #aab8ca;
    }

    .approval-empty h6 {
        font-weight: 750;
        color: #34445b;
        margin-top: 12px;
    }

    .approval-empty p {
        color: #8491a3;
        font-size: 12px;
        margin-bottom: 0;
    }

    .approval-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .approval-note {
        color: #64748b;
        font-size: 11px;
        max-width: 220px;
        white-space: normal;
    }

    .btn-approve {
        background: #198754;
        border-color: #198754;
        color: white;
    }

    .btn-approve:hover {
        background: #146c43;
        border-color: #146c43;
        color: white;
    }

    .btn-reject {
        background: white;
        border-color: #dc3545;
        color: #dc3545;
    }

    .btn-reject:hover {
        background: #dc3545;
        color: white;
    }

    @media(max-width: 576px) {
        .approval-heading {
            padding: 22px 18px;
        }

        .approval-card-header {
            padding: 17px;
        }

        .approval-pagination {
            padding: 15px;
        }
    }
</style>

<div class="approval-page">

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan gagal --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error validasi --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Periksa kembali alasan penolakan.
            </div>

            <ul class="mb-0 ps-4 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header --}}
    <div class="approval-heading mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width:46px;height:46px;background:rgba(255,255,255,.16);">
                <i class="bi bi-clipboard-check fs-4"></i>
            </div>

            <div>
                <h4>Persetujuan Peminjaman</h4>
                <p>Tinjau pengajuan anggota sebelum memberikan keputusan.</p>
            </div>
        </div>
    </div>

    {{-- Tabel pengajuan --}}
    <div class="approval-card">

        <div class="approval-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6>Daftar Pengajuan Menunggu Persetujuan</h6>
                <p>Hanya pengajuan dengan status diajukan yang ditampilkan.</p>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#fff4df;color:#a66a00;">
                <i class="bi bi-clock-history me-1"></i>
                Menunggu Diproses
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle approval-table">
                <thead>
                    <tr>
                        <th class="ps-4">No. Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Jatuh Tempo</th>
                        <th>Catatan</th>
                        <th class="pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td class="ps-4">
                                <span class="approval-number">
                                    {{ $loan->loan_number }}
                                </span>
                            </td>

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

                            <td>
                                @foreach($loan->details as $detail)
                                    <div class="approval-book">
                                        <i class="bi bi-book me-1 text-muted"></i>
                                        {{ $detail->book->title ?? '-' }}

                                        <span class="approval-quantity ms-1">
                                            {{ $detail->quantity }}x
                                        </span>
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                <span class="approval-date">
                                    {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="approval-date">
                                    {{ $loan->due_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="approval-note">
                                    {{ $loan->notes ?: 'Tidak ada catatan.' }}
                                </div>
                            </td>

                            <td class="pe-4">
                                <div class="d-flex flex-column gap-2">

                                    {{-- Setujui --}}
                                    <form action="{{ route('loans.approve', $loan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Setujui pengajuan peminjaman ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-approve btn-sm rounded-2 w-100">
                                            <i class="bi bi-check-lg me-1"></i>
                                            Setujui
                                        </button>
                                    </form>

                                    {{-- Tolak --}}
                                    <button type="button"
                                            class="btn btn-reject btn-sm rounded-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rejectModal{{ $loan->id }}">
                                        <i class="bi bi-x-lg me-1"></i>
                                        Tolak
                                    </button>

                                </div>
                            </td>
                        </tr>

                        {{-- Modal alasan penolakan --}}
                        <div class="modal fade"
                             id="rejectModal{{ $loan->id }}"
                             tabindex="-1"
                             aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4">

                                    <form action="{{ route('loans.reject', $loan->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">
                                                Tolak Pengajuan
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <p class="text-muted small">
                                                Masukkan alasan penolakan untuk pengajuan
                                                <strong>{{ $loan->loan_number }}</strong>.
                                            </p>

                                            <label for="rejection_note_{{ $loan->id }}"
                                                   class="form-label fw-semibold">
                                                Alasan Penolakan
                                            </label>

                                            <textarea name="rejection_note"
                                                      id="rejection_note_{{ $loan->id }}"
                                                      rows="3"
                                                      maxlength="500"
                                                      class="form-control rounded-3"
                                                      placeholder="Tuliskan alasan penolakan..."
                                                      required></textarea>
                                        </div>

                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button"
                                                    class="btn btn-light rounded-3"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit"
                                                    class="btn btn-danger rounded-3">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Konfirmasi Penolakan
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="approval-empty">
                                <i class="bi bi-clipboard-check"></i>

                                <h6>Tidak Ada Pengajuan Menunggu</h6>

                                <p>
                                    Semua pengajuan peminjaman sudah diproses atau belum ada pengajuan baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($loans->hasPages())
            <div class="approval-pagination">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>

@endsection
