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
        $approvedLoans = Loan::with(['user', 'details.book'])
            ->where('status', 'disetujui')
            ->whereDoesntHave('handover')
            ->latest()
            ->get();

        $handovers = Handover::with([
            'loan.user',
            'loan.details.book',
            'officer'
        ])
            ->latest('handed_over_at')
            ->paginate(10);

        return view('handovers.index', compact(
            'approvedLoans',
            'handovers'
        ));
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($data, $loan) {

                $lockedLoan = Loan::whereKey($loan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedLoan->status !== 'disetujui') {
                    throw new \RuntimeException(
                        'Serah terima hanya boleh dilakukan pada peminjaman yang disetujui.'
                    );
                }

                if ($lockedLoan->handover()->exists()) {
                    throw new \RuntimeException(
                        'Peminjaman ini sudah memiliki catatan serah terima.'
                    );
                }

                $details = $lockedLoan->details;

                if ($details->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail buku pada peminjaman ini tidak ditemukan.'
                    );
                }

                $lockedBooks = [];

                // Periksa seluruh stok terlebih dahulu
                foreach ($details as $detail) {

                    $book = Book::whereKey($detail->book_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($book->stock_available < $detail->quantity) {
                        throw new \RuntimeException(
                            "Stok buku {$book->title} tidak mencukupi."
                        );
                    }

                    $lockedBooks[] = [
                        'book' => $book,
                        'quantity' => $detail->quantity,
                    ];
                }

                // Kurangi stok seluruh buku
                foreach ($lockedBooks as $item) {
                    $item['book']->decrement(
                        'stock_available',
                        $item['quantity']
                    );
                }

                // Ubah status peminjaman
                $lockedLoan->update([
                    'status' => 'dipinjam',
                ]);

                // Catat serah terima
                Handover::create([
                    'loan_id' => $lockedLoan->id,
                    'officer_id' => Auth::id(),
                    'handed_over_at' => now(),
                    'notes' => $data['notes'] ?? null,
                ]);
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('handovers.index')
            ->with('success', 'Serah terima buku berhasil dicatat.');
    }
}
