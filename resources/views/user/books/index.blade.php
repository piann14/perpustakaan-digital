@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="space-y-6 lg:space-y-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-6 lg:p-8 text-white shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-2xl lg:text-3xl font-bold mb-2">📚 Katalog Buku</h1>
                <p class="text-primary-100 text-sm lg:text-base">Jelajahi koleksi buku perpustakaan kami</p>
            </div>
            <div class="flex items-center space-x-2">
                <div class="bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1 rounded-lg">
                    <span class="text-sm font-semibold">{{ $books->total() }} buku tersedia</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white shadow-xl rounded-xl p-6">
        <form action="{{ route('user.books.search') }}" method="GET" class="space-y-4">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" 
                               value="{{ $keyword ?? '' }}"
                               placeholder="Cari judul, pengarang, penerbit, atau ISBN..." 
                               class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
                <select name="category" class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
                    <option value="">Semua Kategori</option>
                    <option value="Fiksi" {{ (request('category') == 'Fiksi') ? 'selected' : '' }}>📖 Fiksi</option>
                    <option value="Non-Fiksi" {{ (request('category') == 'Non-Fiksi') ? 'selected' : '' }}>📚 Non-Fiksi</option>
                    <option value="Teknologi" {{ (request('category') == 'Teknologi') ? 'selected' : '' }}>💻 Teknologi</option>
                    <option value="Sains" {{ (request('category') == 'Sains') ? 'selected' : '' }}>🔬 Sains</option>
                    <option value="Sejarah" {{ (request('category') == 'Sejarah') ? 'selected' : '' }}>📜 Sejarah</option>
                    <option value="Bahasa" {{ (request('category') == 'Bahasa') ? 'selected' : '' }}>📝 Bahasa</option>
                </select>
                <button type="submit" class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-search mr-2"></i> Cari Buku
                </button>
            </div>
        </form>
    </div>

    <!-- Active Filters -->
    @if(request('search') || request('category'))
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-medium text-blue-800">Filter aktif:</span>
            @if(request('search'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    <i class="fas fa-search mr-1"></i>{{ request('search') }}
                </span>
            @endif
            @if(request('category'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    <i class="fas fa-tag mr-1"></i>{{ request('category') }}
                </span>
            @endif
            <a href="{{ route('user.books') }}" class="text-xs text-blue-600 hover:text-blue-800 underline">
                Hapus filter
            </a>
        </div>
    </div>
    @endif

    <!-- Books Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($books as $book)
        <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <!-- Book Cover -->
            <div class="relative h-48 lg:h-56 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <i class="fas fa-book text-primary-600 text-4xl lg:text-5xl group-hover:scale-110 transition-transform duration-300"></i>
                
                <!-- Category Badge -->
                <div class="absolute top-3 right-3">
                    <span class="bg-white bg-opacity-90 backdrop-blur-sm px-2 py-1 rounded-full text-xs font-medium text-gray-700">
                        {{ $book->kategori }}
                    </span>
                </div>
                
                <!-- Availability Badge -->
                <div class="absolute top-3 left-3">
                    @if($book->isAvailable())
                        <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium flex items-center">
                            <i class="fas fa-check-circle mr-1"></i>Tersedia
                        </span>
                    @else
                        <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-medium flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>Habis
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Book Info -->
            <div class="p-4 lg:p-5">
                <div class="mb-3">
                    <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors duration-200">
                        {{ $book->judul }}
                    </h3>
                    <p class="text-sm text-gray-600 mb-1">
                        <i class="fas fa-user-edit text-gray-400 mr-1"></i>{{ $book->pengarang }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-building text-gray-400 mr-1"></i>{{ $book->penerbit }}
                    </p>
                </div>
                
                <div class="flex items-center justify-between mb-3 text-xs text-gray-500">
                    <span><i class="fas fa-calendar mr-1"></i>{{ $book->tahun_terbit }}</span>
                    <span><i class="fas fa-barcode mr-1"></i>{{ $book->isbn }}</span>
                </div>
                
                @if($book->deskripsi)
                    <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $book->deskripsi }}</p>
                @endif
                
                <!-- Stock Info -->
                <div class="flex items-center justify-between mb-4 p-2 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas fa-layer-group mr-1"></i>{{ $book->stok_tersedia }} / {{ $book->stok }}
                    </span>
                    <span class="text-xs text-gray-500">tersedia</span>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('user.books.detail', $book) }}" 
                       class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm py-2 px-3 rounded-lg transition-all duration-200 group-hover:bg-primary-50 group-hover:text-primary-600">
                        <i class="fas fa-info-circle mr-1"></i> Detail
                    </a>
                    @if($book->isAvailable())
                        <form action="{{ route('user.books.borrow', $book) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Apakah Anda yakin ingin meminjam buku \"{{ $book->judul }}\"?')"
                                    class="w-full bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white text-sm py-2 px-3 rounded-lg transition-all duration-200 shadow hover:shadow-lg transform hover:-translate-y-0.5">
                                <i class="fas fa-hand-holding mr-1"></i> Pinjam
                            </button>
                        </form>
                    @else
                        <button disabled 
                                class="flex-1 bg-gray-300 text-gray-500 text-sm py-2 px-3 rounded-lg cursor-not-allowed">
                            <i class="fas fa-times-circle mr-1"></i> Habis
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 lg:py-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                <i class="fas fa-search text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada buku ditemukan</h3>
            <p class="text-gray-500 mb-6">Coba gunakan kata kunci pencarian yang berbeda atau hapus filter</p>
            <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors duration-200">
                <i class="fas fa-redo mr-2"></i>Reset Pencarian
            </a>
        </div>
        @endforelse
    </div>

    <!-- Enhanced Pagination -->
    @if($books->hasPages())
    <div class="bg-white shadow-xl rounded-xl p-6">
        <div class="flex flex-col sm:flex-row items-center justify-between">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                <span class="font-medium">Menampilkan {{ $books->firstItem() }}-{{ $books->lastItem() }}</span> 
                dari <span class="font-semibold">{{ $books->total() }}</span> buku
            </div>
            <div class="flex items-center space-x-2">
                {{ $books->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
