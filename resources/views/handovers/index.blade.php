@extends('layouts.app')

@section('title', 'Serah Terima Buku - LibraBook')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Serah Terima Buku (T3)</h3>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Master Buku</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card mb-4">
    <div class="card-header bg-dark text-white">Peminjaman Disetujui (Siap Diserahkan)</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="80">ID Loan</th>
                    <th>Nama Peminjam</th>
                    <th>Daftar Buku</th>
                    <th width="120">Status</th>
                    <th width="320">Proses Serah Terima</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>#{{ $loan->id }}</td>
                        <td>{{ $loan->user->name ?? '-' }}</td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach ($loan->details as $detail)
                                    <li>
                                        <code>{{ $detail->book->code ?? '' }}</code> - {{ $detail->book->title ?? '-' }}
                                        <strong>({{ $detail->quantity ?? 1 }} buku)</strong>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $loan->status }}</span></td>
                        <td>
                            <form action="{{ route('handovers.store', $loan) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan (opsional)">
                                <button type="submit" class="btn btn-sm btn-success text-nowrap" onclick="return confirm('Proses serah terima buku ini?')">
                                    Serahkan Buku
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Tidak ada peminjaman berstatus disetujui.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Riwayat Serah Terima Terbaru</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Waktu</th>
                    <th>ID Loan</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($handovers as $handover)
                    <tr>
                        <td>{{ $handover->handed_over_at?->format('d/m/Y H:i') }}</td>
                        <td>#{{ $handover->loan_id }}</td>
                        <td>{{ $handover->loan->user->name ?? '-' }}</td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach ($handover->loan->details ?? [] as $detail)
                                    <li>{{ $detail->book->title ?? '-' }} ({{ $detail->quantity ?? 1 }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $handover->officer->name ?? '-' }}</td>
                        <td>{{ $handover->notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat serah terima.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
