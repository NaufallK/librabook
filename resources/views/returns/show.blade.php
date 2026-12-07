@extends('layouts.admin')

@section('title', 'Detail Pengembalian - LibraBook')

@section('breadcrumb', 'Pengembalian Buku / Detail')

@section('page-title', 'Detail Pengembalian')

@section('page-description', 'Periksa detail peminjaman dan proses pengembalian buku anggota.')

@section('content')

@php
    $totalBooks = $loan->details->sum('quantity');

    $returnedBooks = $loan->details->sum(
        fn($detail) => $detail->returnRecords->sum('quantity')
    );

    $remainingBooks = $totalBooks - $returnedBooks;

    $lateDays = $loan->due_date->lt(today())
        ? (int) $loan->due_date->diffInDays(today())
        : 0;
@endphp

<div class="space-y-6">

    {{-- Alert --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="font-semibold">Periksa kembali data pengembalian:</p>
            <ul class="mt-2 list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Peminjaman --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-navy-primary">
                    Informasi Peminjaman
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Nomor: {{ $loan->loan_number }}
                </p>
            </div>

            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                Dipinjam
            </span>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <p class="text-sm text-gray-500">Nama Anggota</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $loan->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Peminjaman</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $loan->loan_date->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Jatuh Tempo</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $loan->due_date->format('d/m/Y') }}
                </p>
            </div>

        </div>
    </div>

    {{-- Ringkasan Buku --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Buku</p>
            <h3 class="mt-2 text-2xl font-bold text-navy-primary">
                {{ $totalBooks }}
            </h3>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Sudah Dikembalikan</p>
            <h3 class="mt-2 text-2xl font-bold text-green-600">
                {{ $returnedBooks }}
            </h3>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Sisa Buku</p>
            <h3 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $remainingBooks }}
            </h3>
        </div>

    </div>

    {{-- Form Pengembalian --}}
    <form action="{{ route('returns.store', $loan) }}" method="POST">

        @csrf

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold text-navy-primary">
                    Daftar Buku yang Dipinjam
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Masukkan jumlah eksemplar yang dikembalikan pada kolom berikut.
                    Isi 0 jika buku belum dikembalikan.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-3">Judul Buku</th>
                            <th class="px-5 py-3">Jumlah Pinjam</th>
                            <th class="px-5 py-3">Sudah Kembali</th>
                            <th class="px-5 py-3">Sisa</th>
                            <th class="px-5 py-3">Dikembalikan Sekarang</th>
                            <th class="px-5 py-3">Estimasi Denda</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($loan->details as $detail)

                            @php
                                $alreadyReturned = $detail->returnRecords->sum('quantity');

                                $remaining = $detail->quantity - $alreadyReturned;

                                $oldQuantity = (int) old(
                                    'quantities.' . $detail->id,
                                    0
                                );
                            @endphp

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4">
                                    <p class="font-medium text-navy-primary">
                                        {{ $detail->book->title ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $detail->book->code ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $detail->quantity }}
                                </td>

                                <td class="px-5 py-4 text-green-600">
                                    {{ $alreadyReturned }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-amber-600">
                                    {{ $remaining }}
                                </td>

                                <td class="px-5 py-4">

                                    <input
                                        type="number"
                                        name="quantities[{{ $detail->id }}]"
                                        value="{{ $oldQuantity }}"
                                        min="0"
                                        max="{{ $remaining }}"
                                        data-late-days="{{ $lateDays }}"
                                        class="return-quantity w-28 rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                                        {{ $remaining === 0 ? 'disabled' : '' }}
                                    >

                                </td>

                                <td class="px-5 py-4 font-medium text-navy-primary">

                                    <span class="fine-preview">
                                        Rp {{ number_format(
                                            $oldQuantity * $lateDays * 1000,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Informasi Denda --}}
            <div class="border-t border-gray-200 bg-blue-50 px-5 py-4">

                <p class="font-semibold text-navy-primary">
                    Ketentuan Denda
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    Rp1.000 per eksemplar buku per hari keterlambatan.
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    Keterlambatan saat ini:
                    <strong>{{ $lateDays }} hari</strong>
                </p>

                <div class="mt-3 flex justify-between border-t border-blue-200 pt-3">
                    <span class="font-semibold text-navy-primary">
                        Estimasi Total Denda
                    </span>

                    <span id="total-fine"
                        class="text-lg font-bold text-navy-primary">
                        Rp {{ number_format(
                            collect($loan->details)->sum(
                                fn($detail) => $detail->returnRecords->sum('quantity')
                            ) * 0,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>
                </div>

            </div>

            {{-- Catatan --}}
            <div class="border-t border-gray-200 p-5">

                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Catatan Pengembalian (Opsional)
                </label>

                <textarea
                    name="notes"
                    rows="3"
                    maxlength="500"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-blue-500 focus:outline-none"
                    placeholder="Contoh: Buku dalam kondisi baik."
                >{{ old('notes') }}</textarea>

            </div>

            {{-- Action --}}
            <div class="flex flex-wrap justify-end gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4">

                <a href="{{ route('returns.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-navy-primary px-5 py-2 text-sm font-medium text-white hover:bg-blue-800"
                    onclick="return confirm('Simpan transaksi pengembalian buku ini?')"
                >
                    <span class="material-symbols-outlined mr-1 inline-block align-middle text-base">
                        assignment_return
                    </span>
                    Simpan Pengembalian
                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const inputs = document.querySelectorAll('.return-quantity');
        const totalFineElement = document.getElementById('total-fine');

        function formatRupiah(number) {
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function updateFine() {

            let totalFine = 0;

            inputs.forEach(function (input) {

                const quantity = Math.max(0, parseInt(input.value) || 0);
                const max = parseInt(input.max) || 0;
                const lateDays = parseInt(input.dataset.lateDays) || 0;

                const fine = quantity * lateDays * 1000;

                const preview = input.closest('tr')
                    .querySelector('.fine-preview');

                if (preview) {
                    preview.textContent = formatRupiah(fine);
                }

                totalFine += fine;
            });

            totalFineElement.textContent = formatRupiah(totalFine);
        }

        inputs.forEach(function (input) {
            input.addEventListener('input', updateFine);
        });

        updateFine();

    });
</script>
@endsection
