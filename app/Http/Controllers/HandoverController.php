<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Handover;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class HandoverController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with(['user', 'details.book'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        $handovers = Handover::with(['loan.user', 'loan.details.book', 'officer'])
            ->latest('handed_over_at')
            ->take(10)
            ->get();

        return view('handovers.index', compact('loans', 'handovers'));
    }

    public function store(Request $request, ?Loan $loan = null): RedirectResponse
    {
        $validated = $request->validate([
            'loan_id' => [$loan ? 'nullable' : 'required', 'integer', 'exists:loans,id'],
            'notes'   => ['nullable', 'string', 'max:1000'],
        ]);

        $loanId = $loan?->id ?? $validated['loan_id'];
        $notes = $validated['notes'] ?? null;

        try {
            DB::transaction(function () use ($loanId, $notes) {
                $lockedLoan = Loan::with('details')
                    ->whereKey($loanId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedLoan->status !== 'disetujui') {
                    throw new RuntimeException('Peminjaman ini tidak berstatus disetujui.');
                }

                if ($lockedLoan->details->isEmpty()) {
                    throw new RuntimeException('Detail buku pada transaksi peminjaman ini kosong.');
                }

                foreach ($lockedLoan->details as $detail) {
                    $qty = (int) ($detail->quantity ?? 1);

                    $book = Book::whereKey($detail->book_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($book->stock_available < $qty) {
                        throw new RuntimeException("Stok tersedia untuk buku \"{$book->title}\" tidak mencukupi.");
                    }

                    $book->decrement('stock_available', $qty);
                }

                $lockedLoan->update([
                    'status' => 'dipinjam',
                ]);

                Handover::create([
                    'loan_id'        => $lockedLoan->id,
                    'officer_id'     => Auth::id(),
                    'handed_over_at' => now(),
                    'notes'          => $notes,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('handovers.index')
            ->with('success', 'Serah terima buku berhasil diproses (status: dipinjam).');
    }
}
