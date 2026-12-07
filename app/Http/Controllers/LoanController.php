<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        /**
         * @var \App\Models\User $user
         */
        $user = Auth::user();

        $query = Loan::with(['user', 'details.book'])->latest();

        if ($user->hasRole('anggota')) {
            $query->where('user_id', $user->id);
        }

        $loans = $query->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        $books = Book::where('stock_available', '>', 0)->orderBy('title')->get();

        return view('loans.create', compact('books'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'due_date'      => ['required', 'date', 'after:today'],
            'books'         => ['required', 'array', 'min:1'],
            'books.*'       => ['exists:books,id'],
            'quantities'    => ['array'],
            'quantities.*'  => ['integer', 'min:1'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $loan = Loan::create([
                    'loan_number' => 'LN-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                    'user_id'     => Auth::id(),
                    'loan_date'   => now()->toDateString(),
                    'due_date'    => $data['due_date'],
                    'status'      => 'diajukan',
                    'notes'       => $data['notes'] ?? null,
                ]);

                foreach ($data['books'] as $bookId) {
                    $quantity = (int) ($data['quantities'][$bookId] ?? 1);

                    $book = Book::whereKey($bookId)->lockForUpdate()->firstOrFail();

                    if ($book->stock_available < $quantity) {
                        throw new \RuntimeException("Stok buku '{$book->title}' tidak mencukupi.");
                    }

                    $loan->details()->create([
                        'book_id'  => $bookId,
                        'quantity' => $quantity,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('loans.index')->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }
}
