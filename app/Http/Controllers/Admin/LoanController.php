<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, Loan, User};
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'book']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('loan_code', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%{$request->search}%"));
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Auto-update overdue status
        Loan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        $loans = $query->latest()->paginate(15)->withQueryString();
        $books = Book::where('status', 'available')->where('stock', '>', 0)->orderBy('title')->get();
        $users = User::where('role', 'anggota')->where('status', 'active')->orderBy('name')->get();

        return view('admin.loans.index', compact('loans', 'books', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'book_id'   => 'required|exists:books,id',
            'loan_date' => 'required|date',
            'due_date'  => 'required|date|after:loan_date',
            'notes'     => 'nullable|string|max:500',
        ]);

        $book = Book::findOrFail($request->book_id);

        if (!$book->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Check if user already borrows this book
        $existing = Loan::where('user_id', $request->user_id)
            ->where('book_id', $request->book_id)
            ->where('status', 'borrowed')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anggota ini sudah meminjam buku tersebut!');
        }

        Loan::create($request->only('user_id', 'book_id', 'loan_date', 'due_date', 'notes'));

        $book->decrement('stock');

        return redirect()->route('admin.loans.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function returnBook(Request $request, Loan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        $returnDate = Carbon::today();
        $fine = 0;

        if ($returnDate > $loan->due_date) {
            $days = $returnDate->diffInDays($loan->due_date);
            $fine = $days * 1000; // Rp 1.000/day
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

        session()->flash('success_loan', $loan->load(['user', 'book']));

        return back()->with('success', $msg);
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'book.category']);
        return view('admin.loans.show', compact('loan'));
    }

    public function destroy(Loan $loan)
    {
        if ($loan->status === 'borrowed') {
            return back()->with('error', 'Tidak dapat menghapus peminjaman yang masih aktif!');
        }
        $loan->delete();
        return back()->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function returns(Request $request)
    {
        $query = Loan::with(['user', 'book']);

        // Filter search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('loan_code', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%{$request->search}%"));
            });
        }

        $loans = $query->latest()->paginate(15)->withQueryString();

        // If user is Admin (Kepala), show the read-only report view
        if (auth()->user()->role === 'admin') {
            return view('admin.loans.reports', compact('loans'));
        }

        // For Petugas, show the regular return management view
        return view('admin.loans.index', compact('loans'));
    }

    public function fines(Request $request)
    {
        $query = Loan::where(function($q) {
            $q->where('fine', '>', 0)
              ->orWhere(function($sq) {
                  $sq->whereIn('status', ['borrowed', 'overdue'])
                     ->where('due_date', '<', Carbon::now());
              });
        });
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                      ->orWhere('member_id', 'like', "%{$search}%");
                })->orWhereHas('book', function($qb) use ($search) {
                    $qb->where('title', 'like', "%{$search}%");
                });
            });
        }

        $fines = $query->with(['user', 'book'])->latest()->paginate(15)->withQueryString();
        
        return view('admin.loans.fines', compact('fines'));
    }
}
