<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = auth()->user();
        $activeLoans = $user->activeLoans()->with('book')->get();
        $overdueLoans = $user->overdueLoans()->with('book')->get();
        $totalFines = $user->transactions()->where('denda', '>', 0)->sum('denda');
        
        $recentBooks = Book::available()->latest()->take(4)->get();

        return view('user.dashboard', compact(
            'activeLoans', 
            'overdueLoans', 
            'totalFines', 
            'recentBooks'
        ));
    }

    public function books()
    {
        $books = Book::available()->latest()->paginate(12);
        return view('user.books.index', compact('books'));
    }

    public function searchBooks(Request $request)
    {
        $keyword = $request->get('search');
        $books = Book::search($keyword)
                    ->available()
                    ->latest()
                    ->paginate(12);

        return view('user.books.index', compact('books', 'keyword'));
    }

    public function bookDetail(Book $book)
    {
        return view('user.books.detail', compact('book'));
    }

    public function borrowBook(Request $request, Book $book)
    {
        $user = auth()->user();

        // Check if user has overdue books
        if ($user->overdueLoans()->exists()) {
            return back()->with('error', 'Anda tidak dapat meminjam buku baru karena ada pinjaman yang terlambat');
        }

        // Check if user already borrowed this book
        if ($user->activeLoans()->where('book_id', $book->id)->exists()) {
            return back()->with('error', 'Anda sudah meminjam buku ini');
        }

        // Check if book is available
        if (!$book->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'tanggal_pinjam' => now(),
            'batas_pengembalian' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        // Update book stock
        $book->decrement('stok_tersedia');

        return redirect()->route('user.transactions')->with('success', 'Buku berhasil dipinjam');
    }

    public function transactions()
    {
        $transactions = auth()->user()
                            ->transactions()
                            ->with('book')
                            ->latest()
                            ->paginate(10);

        return view('user.transactions.index', compact('transactions'));
    }

    public function returnBook(Transaction $transaction)
    {
        $user = auth()->user();

        if ($transaction->user_id !== $user->id) {
            abort(403);
        }

        if ($transaction->status !== 'dipinjam') {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'denda' => $transaction->calculateFine()
        ]);

        $transaction->book->increment('stok_tersedia');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'kelas' => 'required|string',
            'no_telepon' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
