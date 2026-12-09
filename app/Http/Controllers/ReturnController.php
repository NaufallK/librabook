<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\ReturnRecord;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReturnController extends Controller
{
    // Menampilkan daftar peminjaman aktif


public function index(): View
{
    // Daftar peminjaman yang masih aktif
    $loans = Loan::with([
        'user',
        'details.book',
        'details.returnRecords'
    ])
    ->where('status', 'dipinjam')
    ->latest()
    ->paginate(10, ['*'], 'active_page');

    // Jumlah pinjaman yang terlambat
    $lateLoansCount = Loan::where('status', 'dipinjam')
        ->whereDate('due_date', '<', today())
        ->count();

    // Riwayat setiap transaksi pengembalian
    $returnRecords = ReturnRecord::with([
        'loanDetail.loan.user',
        'loanDetail.book',
        'officer'
    ])
    ->latest('returned_at')
    ->paginate(10, ['*'], 'history_page');

    return view('admin.returns.index', compact(
        'loans',
        'lateLoansCount',
        'returnRecords'
    ));
}

    // Menampilkan detail peminjaman
    public function show(Loan $loan): View
    {
        abort_unless($loan->status === 'dipinjam', 404);

        $loan->load([
            'user',
            'details.book',
            'details.returnRecords'
        ]);

        return view('admin.returns.show', compact('loan'));
    }

    // Memproses pengembalian buku
    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $loan) {

            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'quantities' => 'Peminjaman ini sudah tidak aktif.',
                ]);
            }

            $details = LoanDetail::where('loan_id', $lockedLoan->id)
                ->lockForUpdate()
                ->get();

            $totalReturnedNow = 0;

            foreach ($details as $detail) {

                $quantity = (int) ($data['quantities'][$detail->id] ?? 0);

                if ($quantity === 0) {
                    continue;
                }

                $alreadyReturned = ReturnRecord::where(
                    'loan_detail_id',
                    $detail->id
                )->sum('quantity');

                $remaining = $detail->quantity - $alreadyReturned;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'quantities.' . $detail->id =>
                            'Jumlah pengembalian melebihi sisa buku.',
                    ]);
                }

                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $returnedAt = now();

                $dueDate = $lockedLoan->due_date->copy()->startOfDay();

                $today = $returnedAt->copy()->startOfDay();

                $lateDays = $today->greaterThan($dueDate)
                    ? (int) $dueDate->diffInDays($today)
                    : 0;

                // Denda Rp1.000 per buku per hari
                $fineAmount = $quantity * $lateDays * 1000;

                ReturnRecord::create([
                    'loan_detail_id' => $detail->id,
                    'officer_id' => Auth::id(),
                    'quantity' => $quantity,
                    'returned_at' => $returnedAt,
                    'late_days' => $lateDays,
                    'fine_amount' => $fineAmount,
                    'notes' => $data['notes'] ?? null,
                ]);

                // Kembalikan stok buku
                $book->increment('stock_available', $quantity);

                $totalReturnedNow += $quantity;
            }

            if ($totalReturnedNow === 0) {
                throw ValidationException::withMessages([
                    'quantities' => 'Masukkan minimal satu buku yang dikembalikan.',
                ]);
            }

            // Periksa apakah seluruh buku sudah dikembalikan
            $allReturned = true;

            foreach ($details as $detail) {
                $returned = ReturnRecord::where(
                    'loan_detail_id',
                    $detail->id
                )->sum('quantity');

                if ($returned < $detail->quantity) {
                    $allReturned = false;
                    break;
                }
            }

            if ($allReturned) {
                $lockedLoan->update([
                    'status' => 'dikembalikan',
                ]);
            }
        });

        return redirect()
            ->route('returns.index')
            ->with('success', 'Pengembalian buku berhasil dicatat.');
    }
}