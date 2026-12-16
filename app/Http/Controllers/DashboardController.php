<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Reader;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'book_titles' => Book::count(),
            'book_copies' => (int) Book::sum('quantity'),
            'readers' => Reader::count(),
            'borrowing_copies' => (int) BorrowingDetail::whereNull('return_date')->sum('quantity'),
            'borrowing_count' => Borrowing::borrowing()->count(),
            'overdue_count' => Borrowing::overdue()->count(),
        ];

        // Sách được mượn nhiều nhất (tổng số lượng trong các chi tiết phiếu mượn)
        $topBooks = Book::with('author', 'category')
            ->withSum('borrowingDetails as times_borrowed', 'quantity')
            ->orderByDesc('times_borrowed')
            ->take(10)
            ->get()
            ->filter(fn ($book) => $book->times_borrowed > 0);

        $overdueBorrowings = Borrowing::overdue()->with('reader', 'details')->orderBy('due_date')->take(5)->get();
        $recentBorrowings = Borrowing::with('reader', 'details')->latest('id')->take(5)->get();

        return view('dashboard.index', compact('stats', 'topBooks', 'overdueBorrowings', 'recentBorrowings'));
    }
}
