<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpustakaan.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'nis' => 'ADMIN001',
            'kelas' => 'Administrator',
            'no_telepon' => '08123456789',
            'alamat' => 'Perpustakaan Sekolah',
        ]);

        // Create Sample Users
        User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@student.sch.id',
            'password' => Hash::make('student123'),
            'role' => 'user',
            'nis' => '2024001',
            'kelas' => 'XII IPA 1',
            'no_telepon' => '08123456780',
            'alamat' => 'Jl. Merdeka No. 123',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@student.sch.id',
            'password' => Hash::make('student123'),
            'role' => 'user',
            'nis' => '2024002',
            'kelas' => 'XI IPS 2',
            'no_telepon' => '08123456781',
            'alamat' => 'Jl. Pahlawan No. 456',
        ]);

        // Create Sample Books
        $books = [
            [
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'isbn' => '978-979-3062-79-7',
                'stok' => 5,
                'stok_tersedia' => 5,
                'deskripsi' => 'Novel tentang perjuangan anak-anak Belitung dalam mengejar mimpi.',
                'kategori' => 'Fiksi',
            ],
            [
                'judul' => 'Sains untuk SMA Kelas X',
                'pengarang' => 'Tim Pengajar Sains',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-298-123-4',
                'stok' => 10,
                'stok_tersedia' => 10,
                'deskripsi' => 'Buku teks lengkap untuk mata pelajaran Sains kelas X SMA.',
                'kategori' => 'Sains',
            ],
            [
                'judul' => 'Sejarah Indonesia',
                'pengarang' => 'Dr. Bambang Suryadi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2022,
                'isbn' => '978-602-03-4567-8',
                'stok' => 8,
                'stok_tersedia' => 8,
                'deskripsi' => 'Buku sejarah Indonesia dari masa prasejarah hingga modern.',
                'kategori' => 'Sejarah',
            ],
            [
                'judul' => 'Pemrograman Web dengan Laravel',
                'pengarang' => 'Rahmat Hidayat',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-6322-78-9',
                'stok' => 3,
                'stok_tersedia' => 3,
                'deskripsi' => 'Panduan lengkap belajar pemrograman web menggunakan framework Laravel.',
                'kategori' => 'Teknologi',
            ],
            [
                'judul' => 'Kamus Bahasa Indonesia Lengkap',
                'pengarang' => 'Tim Bahasa',
                'penerbit' => 'Balai Pustaka',
                'tahun_terbit' => 2021,
                'isbn' => '978-979-407-891-2',
                'stok' => 15,
                'stok_tersedia' => 15,
                'deskripsi' => 'Kamus lengkap bahasa Indonesia dengan contoh penggunaan.',
                'kategori' => 'Bahasa',
            ],
            [
                'judul' => 'Matematika untuk SMA',
                'pengarang' => 'Dr. Susilo Budi',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-298-234-5',
                'stok' => 12,
                'stok_tersedia' => 12,
                'deskripsi' => 'Buku matematika komprehensif untuk tingkat SMA.',
                'kategori' => 'Sains',
            ],
            [
                'judul' => 'Seni Budaya Indonesia',
                'pengarang' => 'Prof. Dr. Sumardi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2022,
                'isbn' => '978-602-03-5678-9',
                'stok' => 6,
                'stok_tersedia' => 6,
                'deskripsi' => 'Mengenal keanekaragaman seni dan budaya Indonesia.',
                'kategori' => 'Seni',
            ],
            [
                'judul' => 'Olahraga dan Kesehatan',
                'pengarang' => 'Dr. Hendra Wijaya',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-298-345-6',
                'stok' => 7,
                'stok_tersedia' => 7,
                'deskripsi' => 'Panduan olahraga dan kesehatan untuk siswa SMA.',
                'kategori' => 'Olahraga',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
