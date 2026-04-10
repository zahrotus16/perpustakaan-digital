<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Book, Loan, Category};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $totalFine = $user->loans()->sum('fine');
        $potentialFine = 0;
        foreach ($user->activeLoans as $loan) {
            if ($loan->isOverdue()) {
                $potentialFine += $loan->calculateFine();
            }
        }

        $stats = [
            'active_loans'  => $user->activeLoans()->count(),
            'total_loans'   => $user->loans()->count(),
            'returned'      => $user->loans()->where('status', 'returned')->count(),
            'total_fine'    => $totalFine + $potentialFine,
        ];

        $activeLoans = $user->activeLoans()->with('book.category')->latest()->limit(5)->get();
        $dueSoonLoans = $user->activeLoans()
            ->where('due_date', '<=', \now()->addDays(2))
            ->where('due_date', '>=', \now())
            ->get();

        $recentBooks = Book::with('category')->where('status', 'available')->latest()->limit(8)->get();
        $categories  = Category::withCount('books')->orderBy('books_count', 'desc')->limit(6)->get();

        return view('user.dashboard_anggota', compact('stats', 'activeLoans', 'recentBooks', 'categories', 'dueSoonLoans'));
    }
}
