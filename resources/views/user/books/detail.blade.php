@extends('layouts.app')

@section('title', $book->judul)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('user.books') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3">
                <div class="h-96 bg-gradient-to-br from-blue-100 to-indigo-200 flex items-center justify-center">
                    <i class="fas fa-book text-blue-600 text-8xl"></i>
                </div>
            </div>
            <div class="md:w-2/3 p-8">
                <div class="mb-4">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->judul }}</h1>
                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                        <span><i class="fas fa-user mr-1"></i> {{ $book->pengarang }}</span>
                        <span><i class="fas fa-building mr-1"></i> {{ $book->penerbit }}</span>
                        <span><i class="fas fa-calendar mr-1"></i> {{ $book->tahun_terbit }}</span>
                    </div>
                </div>

                <div class="mb-6">
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                        {{ $book->kategori }}
                    </span>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h3>
                    <p class="text-gray-600">
                        @if($book->deskripsi)
                            {{ $book->deskripsi }}
                        @else
                            <em class="text-gray-400">Tidak ada deskripsi tersedia untuk buku ini.</em>
                        @endif
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">ISBN</p>
                        <p class="font-semibold text-gray-900">{{ $book->isbn }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Total Stok</p>
                        <p class="font-semibold text-gray-900">{{ $book->stok }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Tersedia</p>
                        <p class="font-semibold {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->stok_tersedia }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Status</p>
                        <p class="font-semibold {{ $book->isAvailable() ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                        </p>
                    </div>
                </div>

                <div class="flex space-x-4">
                    @if($book->isAvailable())
                        <form action="{{ route('user.books.borrow', $book) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Apakah Anda yakin ingin meminjam buku \"{{ $book->judul }}\"?')"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-200">
                                <i class="fas fa-hand-holding mr-2"></i> Pinjam Buku Ini
                            </button>
                        </form>
                    @else
                        <button disabled 
                                class="flex-1 bg-gray-300 text-gray-500 font-medium py-3 px-6 rounded-lg cursor-not-allowed">
                            <i class="fas fa-times-circle mr-2"></i> Buku Tidak Tersedia
                        </button>
                    @endif
                    
                    <a href="{{ route('user.books') }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books (Optional) -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Buku Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            {{-- You can add related books logic here --}}
            <div class="bg-white shadow rounded-lg p-4 text-center text-gray-400">
                <i class="fas fa-book text-3xl mb-2"></i>
                <p class="text-sm">Fitur buku terkait akan segera hadir</p>
            </div>
        </div>
    </div>
</div>
@endsection
