@extends('layouts.admin')

@section('title', 'Pengembalian Buku - LibraBook')
@section('breadcrumb', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')
@section('page-description', 'Kelola pengembalian buku dan pantau riwayat transaksi anggota.')

@section('content')

<div class="space-y-6">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pinjaman Aktif</p>
            <h2 class="mt-2 text-2xl font-bold text-navy-primary">
                {{ $loans->total() }}
            </h2>
        </div>

        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pinjaman Terlambat</p>
            <h2 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $lateLoansCount }}
            </h2>
        </div>

        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Riwayat Pengembalian</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                {{ $returnRecords->total() }}
            </h2>
        </div>

    </div>

    {{-- Tab Navigasi --}}
    <div class="border-b border-gray-200">
        <div class="flex flex-wrap gap-6">

            <button
                type="button"
                data-tab="active"
                class="return-tab border-b-2 border-blue-700 px-2 py-3 text-sm font-semibold text-blue-700"
            >
                Pengembalian Aktif
                <span class="ml-1 rounded-full bg-blue-100 px-2 py-1 text-xs">
                    {{ $loans->total() }}
                </span>
            </button>

            <button
                type="button"
                data-tab="history"
                class="return-tab border-b-2 border-transparent px-2 py-3 text-sm font-semibold text-gray-500"
            >
                Riwayat Pengembalian
                <span class="ml-1 rounded-full bg-gray-100 px-2 py-1 text-xs">
                    {{ $returnRecords->total() }}
                </span>
            </button>

        </div>
    </div>

    {{-- TAB 1: PENGEMBALIAN AKTIF --}}
    <section id="tab-active" class="tab-content">

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b px-5 py-4">
                <h2 class="font-semibold text-navy-primary">
                    Daftar Peminjaman Aktif
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pilih transaksi untuk memproses pengembalian sebagian maupun seluruh buku.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-3">Nomor Peminjaman</th>
                            <th class="px-5 py-3">Anggota</th>
                            <th class="px-5 py-3">Total Buku</th>
                            <th class="px-5 py-3">Sisa Buku</th>
                            <th class="px-5 py-3">Jatuh Tempo</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($loans as $loan)

                            @php
                                $totalBooks = $loan->details->sum('quantity');

                                $returnedBooks = $loan->details->sum(
                                    fn($detail) => $detail->returnRecords->sum('quantity')
                                );

                                $remainingBooks = $totalBooks - $returnedBooks;

                                $isLate = $loan->due_date->lt(today());
                            @endphp

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 font-medium text-navy-primary">
                                    {{ $loan->loan_number }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $loan->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $totalBooks }} buku
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ $remainingBooks }} buku
                                </td>

                                <td class="px-5 py-4">
                                    {{ $loan->due_date->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($isLate)
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>


<td class="px-5 py-4">
    <details class="relative">
        <summary class="cursor-pointer list-none rounded-lg bg-navy-primary px-3 py-2 text-center text-xs font-medium text-white hover:bg-blue-800">
            Proses Pengembalian
        </summary>

        <div class="mt-3 min-w-72 rounded-xl border border-gray-200 bg-white p-4 shadow-lg">

            <h3 class="mb-3 font-semibold text-navy-primary">
                Form Pengembalian Buku
            </h3>

            <p class="mb-3 text-xs text-gray-500">
                Masukkan jumlah buku yang dikembalikan.
                Pengembalian boleh dilakukan sebagian.
            </p>

            <form action="{{ route('returns.store', $loan) }}" method="POST">
                @csrf

                @foreach($loan->details as $detail)
                    @php
                        $alreadyReturned = $detail->returnRecords->sum('quantity');
                        $remaining = $detail->quantity - $alreadyReturned;
                    @endphp

                    <div class="mb-4 border-b border-gray-100 pb-3">
                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                        </label>

                        <p class="mb-2 text-xs text-gray-500">
                            Dipinjam: {{ $detail->quantity }} |
                            Sudah kembali: {{ $alreadyReturned }} |
                            Sisa: {{ $remaining }}
                        </p>

                        <label class="mb-1 block text-xs text-gray-600">
                            Jumlah dikembalikan sekarang
                        </label>

                        <input
                            type="number"
                            name="quantities[{{ $detail->id }}]"
                            min="0"
                            max="{{ $remaining }}"
                            value="0"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                            {{ $remaining == 0 ? 'disabled' : '' }}
                        >
                    </div>
                @endforeach

                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Catatan (opsional)
                    </label>

                    <textarea
                        name="notes"
                        rows="2"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                        placeholder="Catatan kondisi buku..."
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-navy-primary px-4 py-2 text-sm font-medium text-white hover:bg-blue-800"
                    onclick="return confirm('Proses pengembalian buku ini?')"
                >
                    Simpan Pengembalian
                </button>
            </form>
        </div>
    </details>
</td>


                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada peminjaman aktif.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t px-5 py-4">
                {{ $loans->links() }}
            </div>

        </div>

    </section>

    {{-- TAB 2: RIWAYAT PENGEMBALIAN --}}
    <section id="tab-history" class="tab-content hidden">

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b px-5 py-4">
                <h2 class="font-semibold text-navy-primary">
                    Riwayat Transaksi Pengembalian
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Catatan setiap pengembalian buku, termasuk pengembalian sebagian.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-3">Nomor Peminjaman</th>
                            <th class="px-5 py-3">Anggota</th>
                            <th class="px-5 py-3">Judul Buku</th>
                            <th class="px-5 py-3">Jumlah Kembali</th>
                            <th class="px-5 py-3">Tanggal Kembali</th>
                            <th class="px-5 py-3">Terlambat</th>
                            <th class="px-5 py-3">Denda</th>
                            <th class="px-5 py-3">Petugas</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($returnRecords as $record)

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 font-medium text-navy-primary">
                                    {{ $record->loanDetail->loan->loan_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->loanDetail->loan->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->loanDetail->book->title ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->quantity }} buku
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->returned_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->late_days }} hari
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    Rp {{ number_format($record->fine_amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $record->officer->name ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada riwayat pengembalian buku.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t px-5 py-4">
                {{ $returnRecords->links() }}
            </div>

        </div>

    </section>

</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const tabs = document.querySelectorAll('.return-tab');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {

                const selected = this.dataset.tab;

                tabs.forEach(function (item) {
                    item.classList.remove(
                        'border-blue-700',
                        'text-blue-700'
                    );

                    item.classList.add(
                        'border-transparent',
                        'text-gray-500'
                    );
                });

                this.classList.remove(
                    'border-transparent',
                    'text-gray-500'
                );

                this.classList.add(
                    'border-blue-700',
                    'text-blue-700'
                );

                contents.forEach(function (content) {
                    content.classList.add('hidden');
                });

                document.getElementById('tab-' + selected)
                    .classList.remove('hidden');

            });

        });

    });
</script>
@endsection
