@extends('layouts.admin')

@section('title', 'Serah Terima Buku - LibraBook Admin')
@section('breadcrumb', 'Serah Terima Buku')
@section('page-title', 'Serah Terima Buku')
@section('page-description', 'Kelola proses penyerahan buku kepada anggota dan pantau riwayat transaksi.')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Aksi cepat --}}
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('books.index') }}"
       class="btn btn-outline-primary rounded-3 px-4">
        <i class="bi bi-book me-2"></i>
        Master Buku
    </a>
</div>

{{-- Peminjaman disetujui --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">

    <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 44px; height: 44px; background: #EAF2FF;">
                    <i class="bi bi-box-seam fs-5" style="color: #1760B5;"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1" style="color: #102E68;">
                        Peminjaman Disetujui
                    </h5>
                    <p class="text-muted small mb-0">
                        Daftar peminjaman yang siap diproses serah terima.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background: #EAF2FF; color: #1760B5;">
                <i class="bi bi-clock-history me-1"></i>
                Menunggu Serah Terima
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="background: #F3F7FC;">
                    <th class="px-4 py-3 text-muted small text-uppercase">ID Pinjam</th>
                    <th class="py-3 text-muted small text-uppercase">Peminjam</th>
                    <th class="py-3 text-muted small text-uppercase">Buku</th>
                    <th class="py-3 text-muted small text-uppercase text-center">Stok Tersedia</th>
                    <th class="px-4 py-3 text-muted small text-uppercase" style="min-width: 300px;">
                        Catatan & Aksi
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse($approvedLoans as $loan)
                    <tr>
                        <td class="px-4 py-3">
                            <span class="fw-semibold" style="color: #1760B5;">
                                #{{ $loan->id }}
                            </span>
                        </td>

                        <td class="py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                     style="width: 36px; height: 36px; background: #EAF2FF; color: #1760B5;">
                                    {{ strtoupper(substr($loan->user->name ?? '-', 0, 1)) }}
                                </div>
                                <span class="fw-medium text-dark">
                                    {{ $loan->user->name ?? '-' }}
                                </span>
                            </div>
                        </td>

                        <td class="py-3">
                            <div class="fw-medium text-dark">
                                {{ $loan->book->title ?? '-' }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-upc me-1"></i>
                                {{ $loan->book->code ?? '-' }}
                            </small>
                        </td>

                        <td class="py-3 text-center">
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #EAF7EF; color: #198754;">
                                {{ $loan->book->stock_available ?? 0 }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <form action="{{ route('handovers.store', $loan) }}"
                                  method="POST"
                                  class="d-flex flex-column flex-sm-row gap-2">
                                @csrf

                                <input type="text"
                                       name="notes"
                                       class="form-control form-control-sm rounded-3"
                                       placeholder="Catatan kondisi buku (opsional)">

                                <button type="submit"
                                        class="btn btn-success btn-sm rounded-3 text-nowrap px-3"
                                        onclick="return confirm('Proses serah terima buku ini?')">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Serahkan Buku
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox display-5 text-muted"></i>
                            <h6 class="fw-bold mt-3 text-dark">
                                Tidak Ada Peminjaman Menunggu
                            </h6>
                            <p class="text-muted small mb-0">
                                Belum ada peminjaman berstatus disetujui yang menunggu serah terima.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Riwayat serah terima --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width: 44px; height: 44px; background: #EAF2FF;">
                <i class="bi bi-clock-history fs-5" style="color: #1760B5;"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1" style="color: #102E68;">
                    Riwayat Serah Terima
                </h5>
                <p class="text-muted small mb-0">
                    Catatan transaksi buku yang telah diserahkan kepada anggota.
                </p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="background: #F3F7FC;">
                    <th class="px-4 py-3 text-muted small text-uppercase">Waktu Serah Terima</th>
                    <th class="py-3 text-muted small text-uppercase">Peminjam</th>
                    <th class="py-3 text-muted small text-uppercase">Buku</th>
                    <th class="py-3 text-muted small text-uppercase">Petugas</th>
                    <th class="px-4 py-3 text-muted small text-uppercase">Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($handovers as $handover)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-medium text-dark small">
                                {{ $handover->handed_over_at?->format('d M Y') ?? '-' }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $handover->handed_over_at?->format('H:i') ?? '-' }}
                            </small>
                        </td>

                        <td class="py-3">
                            {{ $handover->loan->user->name ?? '-' }}
                        </td>

                        <td class="py-3">
                            <span class="fw-medium text-dark">
                                {{ $handover->loan->book->title ?? '-' }}
                            </span>
                        </td>

                        <td class="py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 32px; height: 32px; background: #F0F3F8; color: #526174;">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <span class="small text-dark">
                                    {{ $handover->officer->name ?? '-' }}
                                </span>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="small text-muted">
                                {{ $handover->notes ?? '-' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-journal-x display-5 text-muted"></i>
                            <h6 class="fw-bold mt-3 text-dark">
                                Belum Ada Riwayat
                            </h6>
                            <p class="text-muted small mb-0">
                                Riwayat serah terima buku akan muncul di sini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($handovers->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3">
            {{ $handovers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
