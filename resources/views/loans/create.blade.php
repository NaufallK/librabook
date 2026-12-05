@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<h4 class="mb-3">Ajukan Peminjaman</h4>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('loans.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="due_date" class="form-label">Tanggal Jatuh Tempo</label>
        <input type="date" name="due_date" id="due_date"
               class="form-control @error('due_date') is-invalid @enderror"
               value="{{ old('due_date') }}"
               min="{{ now()->addDay()->toDateString() }}" required>
        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Buku</label>

        @forelse($books as $book)
            <div class="border rounded p-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="books[]"
                           id="book-{{ $book->id }}" value="{{ $book->id }}">
                    <label class="form-check-label" for="book-{{ $book->id }}">
                        {{ $book->title }} — stok tersedia: {{ $book->stock_available }}
                    </label>
                </div>
                <input type="number" name="quantities[{{ $book->id }}]"
                       class="form-control form-control-sm mt-1" style="max-width: 100px"
                       value="1" min="1" max="{{ $book->stock_available }}">
            </div>
        @empty
            <p class="text-muted">Tidak ada buku dengan stok tersedia.</p>
        @endforelse

        @error('books')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="notes" class="form-label">Catatan (opsional)</label>
        <textarea name="notes" id="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
    <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
