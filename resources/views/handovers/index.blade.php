@extends('layouts.app')

@section('title', 'Serah Terima Buku - LibraBook')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Serah Terima Buku (Handover)</h3>
    <a href="{{ route('books.index') }}" class="btn btn-outline-primary">Master Buku</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        Peminjaman Disetujui (Siap Diserahkan)
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>ID Pinjam</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th class="text-center">Stok Tersedia</th>
                    <th>Catatan & Aksi Serah Terima</th>
                </tr>
            </thead>
            <tbody>
                @forelse($approvedLoans as $loan)
                    <tr>
                        <td>#{{ $loan->id }}</td>
                        <td>{{ $loan->user->name ?? '-' }}</td>
                        <td>{{ $loan->book->title ?? '-' }} (<code>{{ $loan->book->code ?? '-' }}</code>)</td>
                        <td class="text-center">{{ $loan->book->stock_available ?? 0 }}</td>
                        <td>
                            <form action="{{ route('handovers.store', $loan) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan kondisi buku (opsional)">
                                <button type="submit" class="btn btn-sm btn-success text-nowrap" onclick="return confirm('Proses serah terima buku ini?')">
                                    Serahkan Buku
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Tidak ada peminjaman berstatus disetujui yang menunggu serah terima.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        Riwayat Serah Terima Buku
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu Serah Terima</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($handovers as $handover)
                    <tr>
                        <td>{{ $handover->handed_over_at?->format('d M Y H:i') }}</td>
                        <td>{{ $handover->loan->user->name ?? '-' }}</td>
                        <td>{{ $handover->loan->book->title ?? '-' }}</td>
                        <td>{{ $handover->officer->name ?? '-' }}</td>
                        <td>{{ $handover->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat serah terima.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $handovers->links() }}
</div>
@endsection
