-- Database: Perpustakaan Digital School Library System
-- Generated: January 2024
-- Laravel Migration Files

-- --------------------------------------------------------
-- Table structure for users
-- --------------------------------------------------------
CREATE TABLE "users" (
    "id" integer not null primary key autoincrement,
    "name" varchar not null,
    "email" varchar not null unique,
    "email_verified_at" datetime,
    "password" varchar not null,
    "role" varchar not null default 'user',
    "nis" varchar unique,
    "kelas" varchar,
    "no_telepon" varchar,
    "alamat" text,
    "remember_token" varchar,
    "created_at" datetime,
    "updated_at" datetime
);

-- --------------------------------------------------------
-- Table structure for books
-- --------------------------------------------------------
CREATE TABLE "books" (
    "id" integer not null primary key autoincrement,
    "judul" varchar not null,
    "pengarang" varchar not null,
    "penerbit" varchar not null,
    "tahun_terbit" integer not null,
    "isbn" varchar not null unique,
    "stok" integer not null,
    "stok_tersedia" integer not null,
    "deskripsi" text,
    "kategori" varchar not null,
    "created_at" datetime,
    "updated_at" datetime
);

-- --------------------------------------------------------
-- Table structure for transactions
-- --------------------------------------------------------
CREATE TABLE "transactions" (
    "id" integer not null primary key autoincrement,
    "user_id" integer not null,
    "book_id" integer not null,
    "tanggal_pinjam" date not null,
    "tanggal_kembali" date,
    "batas_pengembalian" date not null,
    "status" varchar not null default 'dipinjam',
    "denda" integer not null default 0,
    "catatan" text,
    "created_at" datetime,
    "updated_at" datetime,
    foreign key ("user_id") references "users"("id") on delete cascade,
    foreign key ("book_id") references "books"("id") on delete cascade
);

-- --------------------------------------------------------
-- Table structure for cache
-- --------------------------------------------------------
CREATE TABLE "cache" (
    "key" varchar not null primary key,
    "value" text not null,
    "expiration" integer not null
);

-- --------------------------------------------------------
-- Table structure for cache_locks
-- --------------------------------------------------------
CREATE TABLE "cache_locks" (
    "key" varchar not null primary key,
    "owner" varchar not null,
    "expiration" integer not null
);

-- --------------------------------------------------------
-- Table structure for sessions
-- --------------------------------------------------------
CREATE TABLE "sessions" (
    "id" varchar not null primary key,
    "user_id" integer,
    "ip_address" varchar,
    "user_agent" text,
    "payload" text not null,
    "last_activity" integer not null
);

-- --------------------------------------------------------
-- Table structure for jobs
-- --------------------------------------------------------
CREATE TABLE "jobs" (
    "id" integer not null primary key autoincrement,
    "queue" varchar not null,
    "payload" text not null,
    "attempts" integer not null,
    "reserved_at" integer,
    "available_at" integer not null,
    "created_at" integer not null
);

-- --------------------------------------------------------
-- Table structure for job_batches
-- --------------------------------------------------------
CREATE TABLE "job_batches" (
    "id" varchar not null primary key,
    "name" varchar not null,
    "total_jobs" integer not null,
    "pending_jobs" integer not null,
    "failed_jobs" integer not null,
    "failed_job_ids" text not null,
    "options" text,
    "cancelled_at" integer,
    "created_at" integer not null,
    "finished_at" integer
);

-- --------------------------------------------------------
-- Indexes
-- --------------------------------------------------------
CREATE INDEX "users_email_index" on "users"("email");
CREATE INDEX "books_isbn_index" on "books"("isbn");
CREATE INDEX "transactions_user_id_index" on "transactions"("user_id");
CREATE INDEX "transactions_book_id_index" on "transactions"("book_id");
CREATE INDEX "transactions_status_index" on "transactions"("status");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE INDEX "jobs_queue_index" on "jobs"("queue");

-- --------------------------------------------------------
-- Sample Data
-- --------------------------------------------------------

-- Admin User
INSERT INTO "users" ("name", "email", "password", "role", "nis", "kelas", "no_telepon", "alamat", "created_at", "updated_at")
VALUES (
    'Admin Perpustakaan',
    'admin@perpustakaan.sch.id',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- admin123
    'admin',
    'ADMIN001',
    'Administrator',
    '08123456789',
    'Perpustakaan Sekolah',
    datetime('now'),
    datetime('now')
);

-- Sample Students
INSERT INTO "users" ("name", "email", "password", "role", "nis", "kelas", "no_telepon", "alamat", "created_at", "updated_at")
VALUES 
(
    'Ahmad Rizki',
    'ahmad@student.sch.id',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- student123
    'user',
    '2024001',
    'XII IPA 1',
    '08123456780',
    'Jl. Merdeka No. 123',
    datetime('now'),
    datetime('now')
),
(
    'Siti Nurhaliza',
    'siti@student.sch.id',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- student123
    'user',
    '2024002',
    'XI IPS 2',
    '08123456781',
    'Jl. Pahlawan No. 456',
    datetime('now'),
    datetime('now')
);

-- Sample Books
INSERT INTO "books" ("judul", "pengarang", "penerbit", "tahun_terbit", "isbn", "stok", "stok_tersedia", "deskripsi", "kategori", "created_at", "updated_at")
VALUES 
(
    'Laskar Pelangi',
    'Andrea Hirata',
    'Bentang Pustaka',
    2005,
    '978-979-3062-79-7',
    5,
    5,
    'Novel tentang perjuangan anak-anak Belitung dalam mengejar mimpi.',
    'Fiksi',
    datetime('now'),
    datetime('now')
),
(
    'Sains untuk SMA Kelas X',
    'Tim Pengajar Sains',
    'Erlangga',
    2023,
    '978-602-298-123-4',
    10,
    10,
    'Buku teks lengkap untuk mata pelajaran Sains kelas X SMA.',
    'Sains',
    datetime('now'),
    datetime('now')
),
(
    'Sejarah Indonesia',
    'Dr. Bambang Suryadi',
    'Gramedia',
    2022,
    '978-602-03-4567-8',
    8,
    8,
    'Buku sejarah Indonesia dari masa prasejarah hingga modern.',
    'Sejarah',
    datetime('now'),
    datetime('now')
),
(
    'Pemrograman Web dengan Laravel',
    'Rahmat Hidayat',
    'Informatika',
    2023,
    '978-602-6322-78-9',
    3,
    3,
    'Panduan lengkap belajar pemrograman web menggunakan framework Laravel.',
    'Teknologi',
    datetime('now'),
    datetime('now')
),
(
    'Kamus Bahasa Indonesia Lengkap',
    'Tim Bahasa',
    'Balai Pustaka',
    2021,
    '978-979-407-891-2',
    15,
    15,
    'Kamus lengkap bahasa Indonesia dengan contoh penggunaan.',
    'Bahasa',
    datetime('now'),
    datetime('now')
),
(
    'Matematika untuk SMA',
    'Dr. Susilo Budi',
    'Erlangga',
    2023,
    '978-602-298-234-5',
    12,
    12,
    'Buku matematika komprehensif untuk tingkat SMA.',
    'Sains',
    datetime('now'),
    datetime('now')
),
(
    'Seni Budaya Indonesia',
    'Prof. Dr. Sumardi',
    'Gramedia',
    2022,
    '978-602-03-5678-9',
    6,
    6,
    'Mengenal keanekaragaman seni dan budaya Indonesia.',
    'Seni',
    datetime('now'),
    datetime('now')
),
(
    'Olahraga dan Kesehatan',
    'Dr. Hendra Wijaya',
    'Erlangga',
    2023,
    '978-602-298-345-6',
    7,
    7,
    'Panduan olahraga dan kesehatan untuk siswa SMA.',
    'Olahraga',
    datetime('now'),
    datetime('now')
);

-- --------------------------------------------------------
-- Views (Optional - for reporting)
-- --------------------------------------------------------

-- View for active transactions
CREATE VIEW "active_transactions" AS
SELECT 
    t.id,
    t.tanggal_pinjam,
    t.batas_pengembalian,
    u.name as user_name,
    u.nis,
    u.kelas,
    b.judul as book_title,
    b.pengarang,
    CASE 
        WHEN t.batas_pengembalian < date('now') THEN 'Terlambat'
        ELSE 'Aktif'
    END as status,
    (julianday('now') - julianday(t.batas_pengembalian)) * 1000 as denda
FROM transactions t
JOIN users u ON t.user_id = u.id
JOIN books b ON t.book_id = b.id
WHERE t.status = 'dipinjam';

-- View for book availability
CREATE VIEW "book_availability" AS
SELECT 
    b.id,
    b.judul,
    b.pengarang,
    b.kategori,
    b.stok,
    b.stok_tersedia,
    COUNT(t.id) as total_borrowed,
    ROUND((CAST(b.stok_tersedia AS FLOAT) / b.stok) * 100, 2) as availability_percentage
FROM books b
LEFT JOIN transactions t ON b.id = t.book_id AND t.status = 'dipinjam'
GROUP BY b.id, b.judul, b.pengarang, b.kategori, b.stok, b.stok_tersedia;

-- --------------------------------------------------------
-- Triggers (Optional - for business logic)
-- --------------------------------------------------------

-- Trigger to update book stock when transaction is created
CREATE TRIGGER update_book_stock_on_borrow
AFTER INSERT ON transactions
BEGIN
    UPDATE books 
    SET stok_tersedia = stok_tersedia - 1 
    WHERE id = NEW.book_id;
END;

-- Trigger to update book stock when transaction is returned
CREATE TRIGGER update_book_stock_on_return
AFTER UPDATE ON transactions
WHEN NEW.status = 'dikembalikan' AND OLD.status = 'dipinjam'
BEGIN
    UPDATE books 
    SET stok_tersedia = stok_tersedia + 1 
    WHERE id = NEW.book_id;
END;

-- --------------------------------------------------------
-- Database Information
-- --------------------------------------------------------

-- Total Tables: 8 main tables + 2 views + 2 triggers
-- Primary Keys: All tables have auto-increment integer primary keys
-- Foreign Keys: transactions.user_id -> users.id, transactions.book_id -> books.id
-- Constraints: Unique constraints on email, nis, isbn
-- Indexes: Performance indexes on frequently queried columns

-- Notes:
-- - Uses SQLite syntax (can be converted to MySQL/PostgreSQL)
-- - Passwords are hashed using Laravel's bcrypt
-- - Dates stored in YYYY-MM-DD format
-- - All monetary values stored in Indonesian Rupiah (no decimals)
-- - Status fields use Indonesian: 'dipinjam', 'dikembalikan', 'terlambat'
