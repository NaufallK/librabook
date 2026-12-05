@extends('layouts.admin')

@php
    $isMember = auth()->user()->hasRole('anggota');
@endphp

@section('title', $isMember ? 'Peminjaman Saya - LibraBook' : 'Data Peminjaman - LibraBook')
@section('breadcrumb', $isMember ? 'Peminjaman Saya' : 'Peminjaman')
@section('page-title', $isMember ? 'Peminjaman Saya' : 'Data Peminjaman')
@section('page-description', $isMember
    ? 'Pantau pengajuan dan riwayat peminjaman buku Anda.'
    : 'Kelola dan pantau pengajuan peminjaman buku anggota.')

@section('content')
<div class="p-6 space-y-6">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <span class="material-symbols-outlined">error</span>
            {{ session('error') }}
        </div>
    @endif

    {{-- Welcome Section --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-navy-primary">
                {{ $isMember ? 'Riwayat Peminjaman Saya' : 'Daftar Peminjaman' }}
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ $isMember
                    ? 'Lihat perkembangan pengajuan dan transaksi buku Anda.'
                    : 'Informasi seluruh transaksi peminjaman buku anggota.' }}
            </p>
        </div>

        @if($isMember)
            <a href="{{ route('loans.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-royal-secondary px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-primary">
                <span class="material-symbols-outlined text-lg">add</span>
                Ajukan Peminjaman
            </a>
        @endif
    </div>

    {{-- Informasi --}}
    @if($isMember)
        <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-5">
            <span class="material-symbols-outlined text-royal-secondary text-2xl">info</span>
            <div>
                <h3 class="font-semibold text-navy-primary text-sm">
                    Informasi Peminjaman
                </h3>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Periksa status pengajuan dan tanggal jatuh tempo
                    agar peminjaman buku Anda tetap terpantau.
                </p>
            </div>
        </div>
    @endif

    {{-- Riwayat --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="flex flex-col gap-1 border-b border-slate-100 px-6 py-5">
            <h3 class="font-bold text-navy-primary">
                {{ $isMember ? 'Riwayat Transaksi' : 'Seluruh Riwayat Peminjaman' }}
            </h3>
            <p class="text-xs text-slate-500">
                {{ $isMember
                    ? 'Daftar buku yang pernah dan sedang Anda ajukan.'
                    : 'Daftar pengajuan dan transaksi peminjaman anggota.' }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-ice-blue text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No. Pinjam</th>

                        @unless($isMember)
                            <th class="px-6 py-4 font-semibold">Anggota</th>
                        @endunless

                        <th class="px-6 py-4 font-semibold">Buku</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Jatuh Tempo</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($loans as $loan)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-lg bg-blue-50 px-3 py-2 font-mono text-xs font-semibold text-royal-secondary">
                                    {{ $loan->loan_number }}
                                </span>
                            </td>

                            @unless($isMember)
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $loan->user->name ?? '-' }}
                                </td>
                            @endunless

                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    @foreach($loan->details as $detail)
                                        <div class="flex items-center gap-2 text-slate-700">
                                            <span class="material-symbols-outlined text-base text-light-accent">
                                                menu_book
                                            </span>

                                            <span>
                                                {{ $detail->book->title ?? '-' }}
                                                <span class="text-xs text-slate-400">
                                                    ({{ $detail->quantity }}x)
                                                </span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $loan->due_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $statusStyles = [
                                        'diajukan' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'disetujui' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                        'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
                                        'dipinjam' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                                        'dikembalikan' => 'bg-green-50 text-green-700 ring-green-200',
                                    ];

                                    $statusLabels = [
                                        'diajukan' => 'Diajukan',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        'dipinjam' => 'Dipinjam',
                                        'dikembalikan' => 'Dikembalikan',
                                    ];

                                    $style = $statusStyles[$loan->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
                                @endphp

                                <span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $style }}">
                                    {{ $statusLabels[$loan->status] ?? ucfirst($loan->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ $isMember ? 5 : 6 }}" class="px-6 py-16 text-center">

                                <div class="mx-auto flex max-w-sm flex-col items-center">

                                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-royal-secondary">
                                        <span class="material-symbols-outlined text-4xl">
                                            library_books
                                        </span>
                                    </div>

                                    <h4 class="font-bold text-navy-primary">
                                        Belum Ada Peminjaman
                                    </h4>

                                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                        {{ $isMember
                                            ? 'Anda belum memiliki riwayat peminjaman. Mulai ajukan peminjaman buku sekarang.'
                                            : 'Belum ada data transaksi peminjaman buku.' }}
                                    </p>

                                    @if($isMember)
                                        <a href="{{ route('loans.create') }}"
                                           class="mt-5 inline-flex items-center gap-2 rounded-lg bg-royal-secondary px-5 py-3 text-sm font-semibold text-white transition hover:bg-navy-primary">
                                            <span class="material-symbols-outlined text-lg">add</span>
                                            Ajukan Peminjaman
                                        </a>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($loans->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $loans->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
