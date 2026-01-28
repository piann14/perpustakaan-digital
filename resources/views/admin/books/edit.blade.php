@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Buku</h1>
        <p class="text-gray-600 mt-2">Perbarui informasi buku</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('admin.books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="judul" class="block text-sm font-medium text-gray-700">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('judul', $book->judul) }}" placeholder="Masukkan judul buku">
                    @error('judul')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pengarang" class="block text-sm font-medium text-gray-700">Pengarang *</label>
                    <input type="text" id="pengarang" name="pengarang" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('pengarang', $book->pengarang) }}" placeholder="Nama pengarang">
                    @error('pengarang')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="penerbit" class="block text-sm font-medium text-gray-700">Penerbit *</label>
                    <input type="text" id="penerbit" name="penerbit" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('penerbit', $book->penerbit) }}" placeholder="Nama penerbit">
                    @error('penerbit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tahun_terbit" class="block text-sm font-medium text-gray-700">Tahun Terbit *</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" required 
                           min="1900" max="{{ date('Y') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('tahun_terbit', $book->tahun_terbit) }}" placeholder="2024">
                    @error('tahun_terbit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN *</label>
                    <input type="text" id="isbn" name="isbn" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('isbn', $book->isbn) }}" placeholder="978-3-16-148410-0">
                    @error('isbn')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori *</label>
                    <select id="kategori" name="kategori" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Pilih kategori</option>
                        <option value="Fiksi" {{ old('kategori', $book->kategori) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="Non-Fiksi" {{ old('kategori', $book->kategori) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                        <option value="Teknologi" {{ old('kategori', $book->kategori) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Sains" {{ old('kategori', $book->kategori) == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Sejarah" {{ old('kategori', $book->kategori) == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                        <option value="Bahasa" {{ old('kategori', $book->kategori) == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                        <option value="Seni" {{ old('kategori', $book->kategori) == 'Seni' ? 'selected' : '' }}>Seni</option>
                        <option value="Olahraga" {{ old('kategori', $book->kategori) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok" class="block text-sm font-medium text-gray-700">Stok *</label>
                    <input type="number" id="stok" name="stok" required min="1"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           value="{{ old('stok', $book->stok) }}" placeholder="Jumlah stok">
                    @error('stok')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                              placeholder="Deskripsi singkat tentang buku (opsional)">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.books') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i> Update Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
