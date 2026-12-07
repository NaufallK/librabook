@extends('layouts.admin')

@section('title', 'Ajukan Peminjaman - LibraBook')

@section('breadcrumb', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman')
@section('page-description', 'Pilih buku dan lengkapi informasi pengajuan peminjaman.')

@section('content')

<style>
    .loan-page {
        color: #263445;
        padding-bottom: 30px;
    }

    .loan-heading {
        color: #102E68;
    }

    .loan-card {
        background: #fff;
        border: 1px solid #E8EDF5;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(16, 46, 104, 0.05);
    }

    .loan-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #EAF2FF;
        color: #1760B5;
        flex-shrink: 0;
    }

    .book-option {
        border: 1px solid #E5EAF2;
        border-radius: 12px;
        padding: 16px;
        transition: all .2s ease;
    }

    .book-option:hover {
        border-color: #A9C8F2;
        background: #F8FBFF;
    }

    .book-option:has(.form-check-input:checked) {
        border-color: #1760B5;
        background: #F3F7FC;
    }

    .form-control,
    .form-select {
        border-color: #DCE3ED;
        padding: 10px 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #1760B5;
        box-shadow: 0 0 0 .2rem rgba(23, 96, 181, .12);
    }

    .btn-loan-primary {
        background: #1760B5;
        border: 1px solid #1760B5;
        color: white;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        transition: all .2s ease;
        box-shadow: 0 4px 10px rgba(23, 96, 181, .15);
    }

    .btn-loan-primary:hover {
        background: #102E68;
        border-color: #102E68;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(16, 46, 104, .2);
    }

    .loan-info {
        background: #F3F7FC;
        border: 1px solid #E5EAF2;
        border-radius: 12px;
    }

    .loan-section-title {
        font-size: 16px;
        font-weight: 750;
        color: #102E68;
    }

    @media(max-width: 576px) {
        .loan-card .card-body {
            padding: 20px !important;
        }

        .book-option {
            padding: 13px;
        }
    }
</style>

<div class="loan-page">

    {{-- Header halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold loan-heading mb-1">
                <i class="bi bi-journal-plus me-2"></i>
                Form Pengajuan Peminjaman
            </h4>

            <p class="text-muted small mb-0">
                Pilih buku yang ingin dipinjam dan lengkapi informasi pengajuan.
            </p>
        </div>

        <a href="{{ route('loans.index') }}"
           class="btn btn-outline-secondary rounded-3 px-3">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>

    </div>

    {{-- Pesan error session --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4"
             role="alert">

            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">

            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Pengajuan belum dapat diproses
            </div>

            <ul class="mb-0 ps-4 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- Kolom utama --}}
            <div class="col-lg-8">

                {{-- Pilih buku --}}
                <div class="card loan-card mb-4 overflow-hidden">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center gap-3 mb-4">

                            <div class="loan-icon">
                                <i class="bi bi-book-half fs-5"></i>
                            </div>

                            <div>
                                <h5 class="loan-section-title mb-1">
                                    Pilih Buku
                                </h5>

                                <p class="text-muted small mb-0">
                                    Pilih satu atau beberapa buku yang ingin dipinjam.
                                </p>
                            </div>

                        </div>

                        @forelse($books as $book)

                            <div class="book-option mb-3">

                                <div class="row align-items-center g-3">

                                    <div class="col">

                                        <div class="form-check">

                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="books[]"
                                                   id="book-{{ $book->id }}"
                                                   value="{{ $book->id }}"
                                                   @checked(in_array($book->id, old('books', [])))>

                                            <label class="form-check-label fw-semibold text-dark"
                                                   for="book-{{ $book->id }}">
                                                {{ $book->title }}
                                            </label>

                                        </div>

                                        <div class="small text-muted ms-4 mt-2">

                                            <i class="bi bi-box-seam me-1"></i>
                                            Stok tersedia:

                                            <span class="fw-semibold text-success">
                                                {{ $book->stock_available }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="col-12 col-sm-auto">

                                        <label for="quantity-{{ $book->id }}"
                                               class="form-label small fw-semibold text-muted mb-1">
                                            Jumlah buku
                                        </label>

                                        <input type="number"
                                               name="quantities[{{ $book->id }}]"
                                               id="quantity-{{ $book->id }}"
                                               class="form-control rounded-3"
                                               style="width: 110px;"
                                               value="{{ old('quantities.' . $book->id, 1) }}"
                                               min="1"
                                               max="{{ $book->stock_available }}">

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="text-center py-5">

                                <div class="loan-icon mx-auto mb-3"
                                     style="width: 64px; height: 64px;">
                                    <i class="bi bi-journal-x fs-2"></i>
                                </div>

                                <h6 class="fw-bold text-dark">
                                    Tidak Ada Buku Tersedia
                                </h6>

                                <p class="text-muted small mb-0">
                                    Saat ini belum ada buku dengan stok tersedia untuk dipinjam.
                                </p>

                            </div>

                        @endforelse

                        @error('books')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                {{-- Catatan pengajuan --}}
                <div class="card loan-card">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center gap-3 mb-4">

                            <div class="loan-icon">
                                <i class="bi bi-chat-left-text fs-5"></i>
                            </div>

                            <div>
                                <h5 class="loan-section-title mb-1">
                                    Catatan Pengajuan
                                </h5>

                                <p class="text-muted small mb-0">
                                    Tambahkan informasi jika diperlukan.
                                </p>
                            </div>

                        </div>

                        <label for="notes" class="form-label fw-semibold">
                            Catatan
                            <span class="text-muted fw-normal">(opsional)</span>
                        </label>

                        <textarea name="notes"
                                  id="notes"
                                  rows="4"
                                  class="form-control rounded-3 @error('notes') is-invalid @enderror"
                                  placeholder="Tulis catatan tambahan di sini...">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- Kolom samping --}}
            <div class="col-lg-4">

                {{-- Jadwal peminjaman --}}
                <div class="card loan-card mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center gap-3 mb-4">

                            <div class="loan-icon">
                                <i class="bi bi-calendar-event fs-5"></i>
                            </div>

                            <div>
                                <h5 class="loan-section-title mb-1">
                                    Jadwal Peminjaman
                                </h5>

                                <p class="text-muted small mb-0">
                                    Tentukan tanggal pengembalian.
                                </p>
                            </div>

                        </div>

                        <label for="due_date" class="form-label fw-semibold">
                            Tanggal Jatuh Tempo
                        </label>

                        <input type="date"
                               name="due_date"
                               id="due_date"
                               class="form-control rounded-3 @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}"
                               min="{{ now()->addDay()->toDateString() }}"
                               required>

                        @error('due_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="loan-info p-3 mt-3">

                            <div class="d-flex gap-2">

                                <i class="bi bi-info-circle text-primary"></i>

                                <p class="small text-muted mb-0">
                                    Pilih tanggal pengembalian sesuai ketentuan perpustakaan.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Informasi pengajuan --}}
                <div class="card loan-card mb-4"
                     style="background: #F3F7FC;">

                    <div class="card-body p-4">

                        <div class="d-flex gap-3">

                            <div class="loan-icon">
                                <i class="bi bi-lightbulb fs-5"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold loan-heading mb-2">
                                    Informasi Pengajuan
                                </h6>

                                <p class="small text-muted mb-0">
                                    Pastikan buku yang dipilih dan jumlahnya sudah sesuai sebelum mengirim pengajuan.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Tombol aksi --}}
                <div class="card loan-card">

                    <div class="card-body p-3">

                        <div class="d-grid">

                            <button type="submit"
                                    class="btn btn-loan-primary rounded-3 py-3 fw-semibold">
                                <i class="bi bi-send-fill me-2"></i>
                                Kirim Pengajuan
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
