<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $totalBooks = Book::count();
        $availableBooks = Book::where('stok_tersedia', '>', 0)->count();
        $totalUsers = User::where('role', 'user')->count();
        $activeTransactions = Transaction::where('status', 'dipinjam')->count();
        $overdueTransactions = Transaction::where('status', 'dipinjam')
                                        ->where('batas_pengembalian', '<', now())
                                        ->count();
        
        $recentTransactions = Transaction::with(['user', 'book'])
                                        ->latest()
                                        ->take(5)
                                        ->get();

        return view('admin.dashboard', compact(
            'totalBooks', 
            'availableBooks', 
            'totalUsers', 
            'activeTransactions',
            'overdueTransactions',
            'recentTransactions'
        ));
    }

    // Book Management
    public function books()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function createBook()
    {
        return view('admin.books.create');
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|unique:books',
            'stok' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string|max:255',
        ]);

        $book = Book::create(array_merge($validated, [
            'stok_tersedia' => $validated['stok']
        ]));

        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan');
    }

    public function editBook(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function updateBook(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'stok' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string|max:255',
        ]);

        $oldStok = $book->stok;
        $book->update($validated);
        
        // Update stok_tersedia based on stock change
        $stokDifference = $validated['stok'] - $oldStok;
        $book->stok_tersedia += $stokDifference;
        $book->save();

        return redirect()->route('admin.books')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroyBook(Book $book)
    {
        if ($book->transactions()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam');
        }

        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus');
    }

    // User Management
    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'nis' => 'required|string|unique:users,nis,' . $user->id,
            'kelas' => 'required|string',
            'no_telepon' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui');
    }

    public function destroyUser(User $user)
    {
        if ($user->activeLoans()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus pengguna yang masih memiliki pinjaman aktif');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus');
    }

    // Transaction Management
    public function transactions()
    {
        $transactions = Transaction::with(['user', 'book'])
                                 ->latest()
                                 ->paginate(10);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function returnBook(Transaction $transaction)
    {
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
}
