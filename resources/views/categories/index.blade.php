@extends('layouts.app')
@section('title', 'Master Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Kategori Buku</h3>
    <a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Kategori</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('categories.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / deskripsi kategori..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
        @if($search)
            <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">Reset</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th style="width: 60px;">#</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="width: 130px;">Jumlah Buku</th>
                <th style="width: 160px;" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td>{{ $category->description ?: '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $category->books_count ?? 0 }} buku</span></td>                    <td class="text-end">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori
ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection
