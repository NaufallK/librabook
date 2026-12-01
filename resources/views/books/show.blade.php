@extends('layouts.app')

@section('title', 'Detail Buku - LibraBook')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Detail Buku</span>
                <a href="{{ route('books.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="200">Kode Buku</th>
                        <td><code>{{ $book->code }}</code></td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>{{ $book->isbn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Judul Buku</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>{{ $book->publisher ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->publication_year ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $book->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Rak</th>
                        <td>{{ $book->shelf->name ?? $book->shelf->code ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Stok Total</th>
                        <td>{{ $book->stock_total }}</td>
                    </tr>
                    <tr>
                        <th>Stok Tersedia</th>
                        <td>{{ $book->stock_available }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit Buku</a>
            </div>
        </div>
    </div>
</div>
@endsection
