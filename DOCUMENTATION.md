# 📚 Perpustakaan Digital - Documentation

**Tahun**: 2026  
**Developer**: Favian Rafif

## 📖 Overview

Aplikasi Perpustakaan Digital adalah sistem manajemen perpustakaan berbasis web yang dikembangkan menggunakan framework Laravel. Aplikasi ini dirancang untuk memfasilitasi peminjaman dan pengembalian buku secara digital, serta mengelola data koleksi buku dan anggota perpustakaan.

## Fitur Utama

### Fitur Admin
- **Dashboard**: Menampilkan statistik perpustakaan (total buku, buku tersedia, total pengguna, pinjaman aktif)
- **Manajemen Buku**: CRUD (Create, Read, Update, Delete) data buku
- **Manajemen Pengguna**: Mengelola data siswa/anggota perpustakaan
- **Manajemen Transaksi**: Memantau semua transaksi peminjaman dan pengembalian buku
- **Pengembalian Buku**: Proses pengembalian buku oleh admin

### Fitur Pengguna (Siswa)
- **Dashboard**: Menampilkan informasi pinjaman aktif, pinjaman terlambat, dan total denda
- **Katalog Buku**: Menelusuri dan mencari buku yang tersedia
- **Peminjaman Buku**: Meminjam buku yang tersedia
- **Riwayat Pinjaman**: Melihat riwayat peminjaman dan pengembalian buku
- **Pengembalian Buku**: Mengembalikan buku yang dipinjam
- **Profil**: Mengelola data pribadi

## Struktur Database

### Tabel Users
```sql
- id (Primary Key)
- name (Nama Lengkap)
- email (Email)
- password (Password terenkripsi)
- role (Enum: admin, user)
- nis (Nomor Induk Siswa)
- kelas (Kelas)
- no_telepon (Nomor Telepon)
- alamat (Alamat)
- created_at, updated_at
```

### Tabel Books
```sql
- id (Primary Key)
- judul (Judul Buku)
- pengarang (Pengarang)
- penerbit (Penerbit)
- tahun_terbit (Tahun Terbit)
- isbn (ISBN)
- stok (Jumlah Stok Total)
- stok_tersedia (Jumlah Stok Tersedia)
- deskripsi (Deskripsi Buku)
- kategori (Kategori Buku)
- created_at, updated_at
```

### Tabel Transactions
```sql
- id (Primary Key)
- user_id (Foreign Key ke users)
- book_id (Foreign Key ke books)
- tanggal_pinjam (Tanggal Peminjaman)
- tanggal_kembali (Tanggal Pengembalian)
- batas_pengembalian (Batas Pengembalian)
- status (Enum: dipinjam, dikembalikan, terlambat)
- denda (Jumlah Denda)
- catatan (Catatan Tambahan)
- created_at, updated_at
```

## Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌─────────────────┐         ┌─────────────────┐
│     Users       │         │   Transactions  │         │      Books      │
├─────────────────┤         ├─────────────────┤         ├─────────────────┤
│ id (PK)         │◄────────┤ id (PK)         │────────►│ id (PK)         │
│ name            │         │ user_id (FK)    │         │ judul           │
│ email           │         │ book_id (FK)    │         │ pengarang       │
│ password        │         │ tanggal_pinjam  │         │ penerbit        │
│ role            │         │ tanggal_kembali │         │ tahun_terbit    │
│ nis             │         │ batas_pengembalian│       │ isbn            │
│ kelas           │         │ status          │         │ stok            │
│ no_telepon      │         │ denda           │         │ stok_tersedia   │
│ alamat          │         │ catatan         │         │ deskripsi       │
│ created_at      │         │ created_at      │         │ kategori        │
│ updated_at      │         │ updated_at      │         │ created_at      │
└─────────────────┘         └─────────────────┘         │ updated_at      │
                                                     └─────────────────┘
```

## Alur Sistem

### Alur Peminjaman Buku
1. Siswa login ke sistem
2. Siswa mencari buku di katalog
3. Siswa memilih buku dan klik "Pinjam"
4. Sistem memvalidasi ketersediaan buku
5. Sistem membuat transaksi peminjaman
6. Stok tersedia buku berkurang
7. Siswa mendapatkan konfirmasi peminjaman

### Alur Pengembalian Buku
1. Siswa atau admin mengakses halaman transaksi
2. Klik tombol "Kembalikan"
3. Sistem memperbarui status transaksi
4. Sistem menghitung denda (jika terlambat)
5. Stok tersedia buku bertambah
6. Transaksi selesai

## Instalasi dan Konfigurasi

### Persyaratan Sistem
- PHP 8.2 atau lebih tinggi
- Composer
- Database (SQLite, MySQL, PostgreSQL)
- Web Server (Apache, Nginx, atau Laravel Valet)

### Langkah Instalasi
1. Clone repository
2. Install dependencies: `composer install`
3. Salin file environment: `cp .env.example .env`
4. Generate application key: `php artisan key:generate`
5. Konfigurasi database di file `.env`
6. Jalankan migrasi: `php artisan migrate`
7. Seed database: `php artisan db:seed`
8. Jalankan server: `php artisan serve`

### Akun Default
- **Admin**: admin@perpustakaan.sch.id / admin123
- **Siswa 1**: ahmad@student.sch.id / student123
- **Siswa 2**: siti@student.sch.id / student123

## Teknologi yang Digunakan

### Backend
- **Framework**: Laravel 12.0
- **Database**: SQLite (default)
- **Authentication**: Laravel Breeze
- **ORM**: Eloquent

### Frontend
- **CSS Framework**: TailwindCSS
- **Icons**: Font Awesome
- **JavaScript**: Vanilla JavaScript

### Development Tools
- **Package Manager**: Composer
- **Testing**: PHPUnit
- **Code Style**: Laravel Pint

## Fungsi dan Prosedur

### Fungsi Utama
- `AuthController::login()`: Proses autentikasi pengguna
- `AuthController::register()`: Pendaftaran pengguna baru
- `AdminController::dashboard()`: Menampilkan dashboard admin
- `UserController::borrowBook()`: Proses peminjaman buku
- `UserController::returnBook()`: Proses pengembalian buku

### Prosedur Bisnis
1. **Pendaftaran Siswa**: Siswa mendaftar dengan data lengkap
2. **Validasi Peminjaman**: Sistem memeriksa ketersediaan dan batas peminjaman
3. **Perhitungan Denda**: Denda dihitung Rp 1.000 per hari keterlambatan
4. **Laporan**: Admin dapat melihat laporan transaksi dan statistik

## Keamanan

### Implementasi Keamanan
- Password hashing menggunakan bcrypt
- CSRF protection pada semua form
- Input validation dan sanitization
- Role-based access control
- SQL injection prevention melalui Eloquent ORM

## Testing dan Debugging

### Unit Testing
- Testing untuk model relationships
- Testing untuk controller methods
- Testing untuk authentication

### Debugging
- Error logging dengan Laravel Log
- Debug mode untuk development
- Validation error handling
- Exception handling

## Maintenance

### Backup Database
```bash
# SQLite backup
cp database/database.sqlite backup/database_$(date +%Y%m%d).sqlite

# MySQL backup
mysqldql -u username -p database_name > backup.sql
```

### Update Dependencies
```bash
composer update
npm update
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Troubleshooting

### Masalah Umum
1. **Database Connection Error**: Periksa konfigurasi database di `.env`
2. **Permission Error**: Pastikan storage folder writable
3. **Migration Error**: Hapus semua tabel dan jalankan migrate ulang

### Error Codes
- **403 Forbidden**: Akses tidak diizinkan (role tidak sesuai)
- **404 Not Found**: Halaman tidak ditemukan
- **422 Validation Error**: Input tidak valid
- **500 Server Error**: Error pada server side

## Kontak dan Support

Untuk bantuan teknikal, hubungi:
- Email: admin@perpustakaan.sch.id
- Telepon: (021) 1234-5678

---

*Versi: 1.0.0*  
*Terakhir diperbarui: Januari 2024*
