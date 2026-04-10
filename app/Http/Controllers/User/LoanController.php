<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user  = \Illuminate\Support\Facades\Auth::user();
        $query = $user->loans()->with('book.category');

        // History usually means returned books, but we can show all if not filtered.
        // For "Riwayat", we might want to prioritize completed ones or just show latest.
        if ($request->search) {
            $query->whereHas('book', function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(10)->withQueryString();

        return view('user.loans.index', compact('loans'));
    }

    public function active()
    {
        /** @var \App\Models\User $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        $loans = $user->activeLoans()->with('book.category')->latest()->paginate(10);

        return view('user.loans.active', compact('loans'));
    }

    public function returns()
    {
        /** @var \App\Models\User $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        $loans = $user->activeLoans()->with('book.category')->latest()->paginate(10);

        return view('user.loans.returns', compact('loans'));
    }

    public function returnBook(Request $request, Loan $loan)
    {
        if ($loan->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        $returnDate = \Carbon\Carbon::today();
        $fine = 0;

        if ($returnDate > $loan->due_date) {
            $days = $returnDate->diffInDays($loan->due_date);
            $fine = $days * 1000;
        }

        $loan->update([
            'status'      => 'returned',
            'return_date' => $returnDate,
            'fine'        => $fine,
        ]);

        $loan->book->increment('stock');

        $msg = 'Buku berhasil dikembalikan!';
        if ($fine > 0) {
            $msg .= ' Denda: Rp ' . number_format($fine, 0, ',', '.');
        }

        return back()->with('success', $msg);
    }

    public function fines()
    {
        /** @var \App\Models\User $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        // Get all loans that have fines (either returned late or currently overdue)
        $loansWithFines = $user->loans()
            ->with('book.category')
            ->where(function($q) {
                $q->where('fine', '>', 0)
                  ->orWhere(function($sq) {
                      $sq->where('status', 'borrowed')
                         ->where('due_date', '<', \now());
                  });
            })
            ->latest()
            ->get();

        $totalFine = $user->loans()->sum('fine');
        
        // Potential fines for currently overdue books
        $potentialFine = 0;
        foreach ($user->activeLoans as $loan) {
            if ($loan->isOverdue()) {
                $potentialFine += $loan->calculateFine();
            }
        }

        return view('user.loans.fines', compact('loansWithFines', 'totalFine', 'potentialFine'));
    }

    public function show(Loan $loan)
    {
        // Ensure user can only see their own loans
        if ($loan->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        $loan->load('book.category');

        return view('user.loans.show', compact('loan'));
    }
}
