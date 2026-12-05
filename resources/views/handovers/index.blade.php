@extends('layouts.admin')

@section('title', 'Serah Terima Buku')
@section('breadcrumb', 'Serah Terima Buku')
@section('page-title', 'Serah Terima Buku')
@section('page-description', 'Kelola proses penyerahan buku dan riwayat serah terima.')

@section('content')
<div class="p-gutter-lg space-y-6">

    <!-- HEADER -->
    <div class="flex justify-end">
        <a href="{{ route('books.index') }}"
           class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Master Buku
        </a>
    </div>

    <!-- NOTIFICATIONS -->
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- APPROVED LOANS -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Peminjaman Disetujui
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Daftar peminjaman yang siap diserahkan kepada anggota.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">ID Pinjam</th>
                        <th class="px-5 py-4 font-semibold">Peminjam</th>
                        <th class="px-5 py-4 font-semibold">Daftar Buku</th>
                        <th class="px-5 py-4 font-semibold">Catatan & Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($approvedLoans as $loan)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-slate-600">
                                <div>#{{ $loan->id }}</div>
                                <div class="mt-1 text-xs text-slate-400">
                                    {{ $loan->loan_number }}
                                </div>
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $loan->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="space-y-3">
                                    @foreach($loan->details as $detail)
                                        <div>
                                            <p class="font-semibold text-slate-800">
                                                {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                Kode: {{ $detail->book->code ?? '-' }}
                                                · Jumlah: {{ $detail->quantity }}
                                                · Stok: {{ $detail->book->stock_available ?? 0 }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <form action="{{ route('handovers.store', $loan) }}"
                                      method="POST"
                                      class="flex min-w-[350px] gap-2">
                                    @csrf

                                    <input
                                        type="text"
                                        name="notes"
                                        placeholder="Catatan kondisi buku (opsional)"
                                        class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#1760B5] focus:ring-2 focus:ring-blue-100"
                                    >

                                    <button
                                        type="submit"
                                        onclick="return confirm('Proses serah terima semua buku dalam peminjaman ini?')"
                                        class="shrink-0 rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                                        Serahkan Buku
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <div class="text-4xl">📦</div>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Tidak Ada Peminjaman Menunggu
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada peminjaman berstatus disetujui yang menunggu serah terima.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- HANDOVER HISTORY -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Riwayat Serah Terima Buku
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Daftar transaksi penyerahan buku yang telah dilakukan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Waktu Serah Terima</th>
                        <th class="px-5 py-4 font-semibold">Peminjam</th>
                        <th class="px-5 py-4 font-semibold">Daftar Buku</th>
                        <th class="px-5 py-4 font-semibold">Petugas</th>
                        <th class="px-5 py-4 font-semibold">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($handovers as $handover)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-600">
                                {{ $handover->handed_over_at?->format('d M Y H:i') }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $handover->loan->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                <div class="space-y-2">
                                    @foreach($handover->loan->details as $detail)
                                        <div>
                                            <p class="font-semibold">
                                                {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                Kode: {{ $detail->book->code ?? '-' }}
                                                · Jumlah: {{ $detail->quantity }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $handover->officer->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $handover->notes ?? '-' }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="text-4xl">📋</div>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Belum Ada Riwayat
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Riwayat serah terima buku belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($handovers->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $handovers->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
