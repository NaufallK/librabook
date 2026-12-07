@extends('layouts.app')

@section('title', 'Serah Terima Buku - LibraBook')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Serah Terima Buku (Handover)</h3>
    <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
        Master Buku
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- PEMINJAMAN DISETUJUI --}}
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
                    <th>Daftar Buku</th>
                    <th>Stok Tersedia</th>
                    <th>Catatan & Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($approvedLoans as $loan)
                    <tr>
                        <td>
                            {{ $loan->loan_number }}
                        </td>

                        <td>
                            {{ $loan->user->name ?? '-' }}
                        </td>

                        <td>
                            @foreach($loan->details as $detail)
                                <div class="mb-2">
                                    <strong>{{ $detail->book->title ?? 'Buku tidak ditemukan' }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $detail->book->code ?? '-' }}
                                        ({{ $detail->quantity }} eksemplar)
                                    </small>
                                </div>
                            @endforeach
                        </td>

                        <td>
                            @foreach($loan->details as $detail)
                                <div class="mb-2">
                                    {{ $detail->book->stock_available ?? 0 }}
                                    tersedia
                                </div>
                            @endforeach
                        </td>

                        <td>
                            <form action="{{ route('handovers.store', $loan) }}"
                                  method="POST">
                                @csrf

                                <input
                                    type="text"
                                    name="notes"
                                    class="form-control form-control-sm mb-2"
                                    placeholder="Catatan kondisi buku (opsional)"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-success text-nowrap"
                                    onclick="return confirm('Proses serah terima seluruh buku dalam transaksi ini?')"
                                >
                                    Serahkan Semua Buku
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            Tidak ada peminjaman berstatus disetujui
                            yang menunggu serah terima.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- RIWAYAT SERAH TERIMA --}}
<div class="card">
    <div class="card-header bg-dark text-white">
        Riwayat Serah Terima Buku
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu Serah Terima</th>
                    <th>ID Pinjam</th>
                    <th>Peminjam</th>
                    <th>Daftar Buku</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($handovers as $handover)
                    <tr>
                        <td>
                            {{ $handover->handed_over_at?->format('d M Y H:i') }}
                        </td>

                        <td>
                            {{ $handover->loan->loan_number ?? '-' }}
                        </td>

                        <td>
                            {{ $handover->loan->user->name ?? '-' }}
                        </td>

                        <td>
                            @foreach($handover->loan->details as $detail)
                                <div class="mb-2">
                                    {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                    <strong>({{ $detail->quantity }}x)</strong>
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ $handover->officer->name ?? '-' }}
                        </td>

                        <td>
                            {{ $handover->notes ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">
                            Belum ada riwayat serah terima.
                        </td>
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
