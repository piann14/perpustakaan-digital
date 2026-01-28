@extends('layouts.app')

@section('title', 'Manajemen Buku')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manajemen Buku</h1>
            <p class="text-gray-600 mt-2">Kelola koleksi buku perpustakaan</p>
        </div>
        <a href="{{ route('admin.books.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
            <i class="fas fa-plus mr-2"></i> Tambah Buku
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white shadow rounded-lg p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Cari berdasarkan judul, pengarang, penerbit, ISBN..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Kategori</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Non-Fiksi">Non-Fiksi</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Sains">Sains</option>
                <option value="Sejarah">Sejarah</option>
                <option value="Bahasa">Bahasa</option>
            </select>
        </div>
    </div>

    <!-- Books Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengarang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tersedia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ISBN</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="booksTableBody">
                    @forelse($books as $book)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $book->judul }}</div>
                            @if($book->deskripsi)
                                <div class="text-sm text-gray-500 truncate max-w-xs">{{ $book->deskripsi }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $book->pengarang }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $book->kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $book->stok }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $book->stok_tersedia }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $book->isbn }}</td>
                        <td class="px-6 py-4 text-sm font-medium space-x-2">
                            <a href="{{ route('admin.books.edit', $book) }}" 
                               class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" 
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <i class="fas fa-book text-gray-300 text-5xl mb-4"></i>
                            <p class="text-gray-500">Belum ada data buku</p>
                            <a href="{{ route('admin.books.create') }}" class="mt-2 text-blue-600 hover:text-blue-500">
                                Tambah buku pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($books->hasPages())
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="flex-1 flex justify-between sm:hidden">
                {{ $books->links() }}
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $books->firstItem() }}</span> hingga 
                        <span class="font-medium">{{ $books->lastItem() }}</span> dari 
                        <span class="font-medium">{{ $books->total() }}</span> hasil
                    </p>
                </div>
                <div>
                    {{ $books->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
// Simple search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#booksTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    });
});

document.getElementById('categoryFilter').addEventListener('change', function() {
    const category = this.value.toLowerCase();
    const rows = document.querySelectorAll('#booksTableBody tr');
    
    rows.forEach(row => {
        if (category === '') {
            row.style.display = '';
        } else {
            const categoryCell = row.querySelector('td:nth-child(3) span');
            row.style.display = categoryCell && categoryCell.textContent.toLowerCase() === category ? '' : 'none';
        }
    });
});
</script>
@endsection
