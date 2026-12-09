@extends('layouts.admin')

@section('title', 'Serah Terima Buku')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Serah Terima Buku</h4>
            <p class="text-muted mb-0">
                Kelola penyerahan buku kepada peminjam dan lihat riwayat serah terima.
            </p>
        </div>

        <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-book me-1"></i>
            Data Buku
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">Terjadi kesalahan:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Daftar peminjaman yang disetujui --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-box-arrow-up-right me-2 text-primary"></i>
                    Menunggu Serah Terima
                </h5>

                <span class="badge bg-primary">
                    {{ $approvedLoans->count() }} Peminjaman
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            @forelse($approvedLoans as $loan)
                <div class="p-4 {{ !$loop->last ? 'border-bottom' : '' }}">

                    {{-- Informasi peminjam --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $loan->loan_number ?? 'Peminjaman #' . $loan->id }}
                            </h6>

                            <div class="text-muted small">
                                <i class="bi bi-person me-1"></i>
                                {{ $loan->user->name ?? 'Pengguna tidak ditemukan' }}
                            </div>
                        </div>

                        <span class="badge bg-success-subtle text-success">
                            Disetujui
                        </span>
                    </div>

                    {{-- Informasi tanggal --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="small text-muted">Tanggal Peminjaman</div>
                            <div class="fw-semibold">
                                {{ $loan->loan_date ? \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-muted">Batas Pengembalian</div>
                            <div class="fw-semibold">
                                {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d M Y') : '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- Daftar buku --}}
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th>Judul Buku</th>
                                    <th>Kode Buku</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Stok Tersedia</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($loan->details as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                        </td>
                                        <td>
                                            {{ $detail->book->code ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $detail->quantity }}
                                        </td>
                                        <td class="text-center">
                                            {{ $detail->book->stock_available ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">
                                            Tidak ada detail buku pada peminjaman ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Form serah terima --}}
                    <form action="{{ route('handovers.store', $loan) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah serah terima buku ini akan diproses?')">

                        @csrf

                        <div class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <label for="notes-{{ $loan->id }}" class="form-label fw-semibold">
                                    Catatan Serah Terima
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes-{{ $loan->id }}"
                                    class="form-control"
                                    rows="2"
                                    maxlength="500"
                                    placeholder="Tambahkan catatan jika diperlukan..."
                                >{{ old('notes') }}</textarea>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Proses Serah Terima
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h6 class="fw-bold mt-3">Tidak Ada Peminjaman</h6>
                    <p class="text-muted mb-0">
                        Belum ada peminjaman yang menunggu serah terima.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Riwayat serah terima --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Riwayat Serah Terima
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>No. Peminjaman</th>
                            <th>Peminjam</th>
                            <th>Daftar Buku</th>
                            <th>Petugas</th>
                            <th>Tanggal Serah Terima</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($handovers as $handover)
                            <tr>
                                <td class="ps-4">
                                    {{ $handovers->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $handover->loan->loan_number ?? 'Peminjaman #' . $handover->loan_id }}
                                </td>

                                <td>
                                    {{ $handover->loan->user->name ?? '-' }}
                                </td>

                                <td>
                                    @forelse($handover->loan->details as $detail)
                                        <div class="mb-1">
                                            {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                            <span class="text-muted">
                                                ({{ $detail->quantity }} buku)
                                            </span>
                                        </div>
                                    @empty
                                        <span class="text-muted">Tidak ada detail buku</span>
                                    @endforelse
                                </td>

                                <td>
                                    {{ $handover->officer->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $handover->handed_over_at
                                        ? \Carbon\Carbon::parse($handover->handed_over_at)->format('d M Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $handover->notes ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-clipboard-x display-6 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada riwayat serah terima.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($handovers->hasPages())
            <div class="card-footer bg-white">
                {{ $handovers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>
@endsection
