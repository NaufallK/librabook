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

class HandoverController extends Controller
{
    public function index(): View
    {
        $approvedLoans = Loan::with(['user', 'book'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        $handovers = Handover::with(['loan.user', 'loan.book', 'officer'])
            ->latest('handed_over_at')
            ->paginate(10);

        return view('handovers.index', compact('approvedLoans', 'handovers'));
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $loan) {
                $lockedLoan = Loan::where('id', $loan->id)->lockForUpdate()->firstOrFail();

                if ($lockedLoan->status !== 'disetujui') {
                    throw new \RuntimeException('Serah terima hanya boleh untuk peminjaman berstatus disetujui.');
                }

                $book = Book::where('id', $lockedLoan->book_id)->lockForUpdate()->firstOrFail();

                if ($book->stock_available < 1) {
                    throw new \RuntimeException('Stok tersedia buku habis.');
                }

                $book->decrement('stock_available');

                $lockedLoan->update([
                    'status' => 'dipinjam',
                ]);

                Handover::create([
                    'loan_id'        => $lockedLoan->id,
                    'officer_id'     => Auth::id(),
                    'handed_over_at' => now(),
                    'notes'          => $request->input('notes'),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('handovers.index')->with('success', 'Serah terima buku berhasil dicatat.');
    }
}
