@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="space-y-6 lg:space-y-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-6 lg:p-8 text-white shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-2xl lg:text-3xl font-bold mb-2">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-primary-100 text-sm lg:text-base">Kelola peminjaman buku Anda dengan mudah dan efisien</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-primary-100 text-xs lg:text-sm">NIS</p>
                    <p class="font-semibold">{{ auth()->user()->nis }}</p>
                </div>
                <div class="text-right">
                    <p class="text-primary-100 text-xs lg:text-sm">Kelas</p>
                    <p class="font-semibold">{{ auth()->user()->kelas }}</p>
                </div>
                <a href="{{ route('user.profile') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm px-4 py-2 rounded-lg transition-all duration-200">
                    <i class="fas fa-user-edit mr-2"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Pinjaman Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $activeLoans->count() }}</p>
                    <p class="text-xs text-gray-500 mt-1">Buku sedang dipinjam</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-book text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Pinjaman Terlambat</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $overdueLoans->count() }}</p>
                    <p class="text-xs text-gray-500 mt-1">Perlu segera dikembalikan</p>
                </div>
                <div class="bg-red-100 p-3 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Total Denda</p>
                    <p class="text-3xl font-bold text-gray-900">Rp. {{ number_format($totalFines, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Jumlah yang harus dibayar</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-xl">
                    <i class="fas fa-money-bill text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert for overdue books -->
    @if($overdueLoans->count() > 0)
    <div class="bg-red-50 border-l-4 border-red-500 p-4 lg:p-6 rounded-xl shadow-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <div class="bg-red-100 p-2 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4 flex-1">
                <h3 class="text-lg font-semibold text-red-800 mb-2">⚠️ Peringatan Keterlambatan</h3>
                <p class="text-red-700 mb-3">
                    Anda memiliki <span class="font-bold text-red-900">{{ $overdueLoans->count() }}</span> buku yang terlambat dikembalikan!
                </p>
                <p class="text-sm text-red-600 mb-4">Segera kembalikan buku untuk menghindari denda tambahan sebesar Rp 1.000 per hari.</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('user.transactions') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-list mr-2"></i>Lihat Detail Pinjaman
                    </a>
                    <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 text-red-600 font-medium rounded-lg border border-red-300 transition-colors duration-200">
                        <i class="fas fa-book mr-2"></i>Pinjam Buku Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 lg:gap-8">
        <!-- Active Loans -->
        <div class="bg-white shadow-xl rounded-xl">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-book-reader text-primary-500 mr-3"></i>
                        Pinjaman Aktif
                    </h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $activeLoans->count() }} buku
                    </span>
                </div>
            </div>
            <div class="p-6">
                @if($activeLoans->count() > 0)
                    <div class="space-y-4">
                        @foreach($activeLoans as $loan)
                        <div class="bg-gray-50 rounded-xl p-4 hover:bg-gray-100 transition-colors duration-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                <div class="mb-3 sm:mb-0">
                                    <h4 class="font-semibold text-gray-900 mb-1">{{ $loan->book->judul }}</h4>
                                    <div class="flex flex-wrap gap-2 text-xs text-gray-500">
                                        <span><i class="fas fa-calendar-alt mr-1"></i>Pinjam: {{ $loan->tanggal_pinjam->format('d/m/Y') }}</span>
                                        <span><i class="fas fa-clock mr-1"></i>Batas: {{ $loan->batas_pengembalian->format('d/m/Y') }}</span>
                                    </div>
                                    @if($loan->isOverdue())
                                        <span class="inline-flex items-center mt-2 text-xs font-semibold text-red-600">
                                            <i class="fas fa-exclamation-circle mr-1"></i>TERLAMBAT {{ $loan->batas_pengembalian->diffInDays(now()) }} hari!
                                        </span>
                                    @endif
                                </div>
                                <form action="{{ route('user.transactions.return', $loan) }}" method="POST" class="flex-shrink-0">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center">
                                        <i class="fas fa-undo mr-2"></i>Kembalikan
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 lg:py-12">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                            <i class="fas fa-book text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada pinjaman aktif</h3>
                        <p class="text-gray-500 mb-4">Anda belum meminjam buku saat ini</p>
                        <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors duration-200">
                            <i class="fas fa-plus-circle mr-2"></i>Pinjam Buku Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Books -->
        <div class="bg-white shadow-xl rounded-xl">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-sparkles text-primary-500 mr-3"></i>
                        Buku Terbaru
                    </h2>
                    <a href="{{ route('user.books') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium transition-colors duration-200">
                        Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4">
                    @foreach($recentBooks as $book)
                    <div class="group cursor-pointer" onclick="window.location.href='{{ route('user.books.detail', $book) }}'">
                        <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl h-32 lg:h-40 flex items-center justify-center mb-3 group-hover:shadow-lg transition-all duration-200">
                            <i class="fas fa-book text-primary-600 text-3xl lg:text-4xl"></i>
                        </div>
                        <h4 class="font-medium text-gray-900 text-sm mb-1 line-clamp-2 group-hover:text-primary-600 transition-colors duration-200">{{ $book->judul }}</h4>
                        <p class="text-xs text-gray-500 mb-2">{{ $book->pengarang }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $book->stok_tersedia }} tersedia
                            </span>
                            <i class="fas fa-arrow-right text-primary-500 text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-6 lg:p-8 text-white">
        <h2 class="text-xl font-bold mb-4">🚀 Aksi Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('user.books') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center transition-all duration-200">
                <i class="fas fa-search text-2xl mb-2"></i>
                <p class="font-semibold">Cari Buku</p>
            </a>
            <a href="{{ route('user.transactions') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center transition-all duration-200">
                <i class="fas fa-history text-2xl mb-2"></i>
                <p class="font-semibold">Riwayat</p>
            </a>
            <a href="{{ route('user.profile') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center transition-all duration-200">
                <i class="fas fa-user text-2xl mb-2"></i>
                <p class="font-semibold">Profil</p>
            </a>
            <button onclick="showHelp()" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center transition-all duration-200">
                <i class="fas fa-question-circle text-2xl mb-2"></i>
                <p class="font-semibold">Bantuan</p>
            </button>
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
function showHelp() {
    alert('📚 Bantuan Perpustakaan Digital\n\n' +
          '• Cari buku di katalog\n' +
          '• Klik "Pinjam" untuk meminjam buku\n' +
          '• Kembalikan buku sebelum batas waktu\n' +
          '• Denda: Rp 1.000/hari keterlambatan\n\n' +
          'Butuh bantuan? Hubungi admin perpustakaan.');
}
</script>
@endsection
