@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Peminjaman</h4>
    @if(auth()->user()->hasRole('anggota'))
        <a href="{{ route('loans.create') }}" class="btn btn-primary">Ajukan Peminjaman</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Pinjam</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td><code>{{ $loan->loan_number }}</code></td>
                        <td>{{ $loan->user->name ?? '-' }}</td>
                        <td>
                            @foreach($loan->details as $detail)
                                {{ $detail->book->title ?? '-' }} ({{ $detail->quantity }}x)<br>
                            @endforeach
                        </td>
                        <td>{{ $loan->loan_date?->format('d/m/Y') }}</td>
                        <td>{{ $loan->due_date?->format('d/m/Y') }}</td>
                        <td><span class="badge bg-secondary">{{ $loan->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $loans->links() }}</div>
@endsection
