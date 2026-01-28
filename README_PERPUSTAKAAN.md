# 📚 Perpustakaan Digital

Sistem manajemen perpustakaan berbasis web yang modern dan responsif.

**Tahun**: 2026  
**Developer**: Favian Rafif

Aplikasi ini memudahkan proses peminjaman dan pengembalian buku secara digital.

## 🚀 Fitur Utama

### 👨‍💼 Fitur Admin
- **Dashboard** dengan statistik real-time
- **Manajemen Buku** (Tambah, Edit, Hapus)
- **Manajemen Pengguna** (Data Siswa)
- **Manajemen Transaksi** (Peminjaman & Pengembalian)
- **Laporan dan Monitoring**

### 👨‍🎓 Fitur Siswa
- **Dashboard Personal** dengan informasi pinjaman
- **Katalog Buku** dengan pencarian
- **Peminjaman Buku** online
- **Riwayat Pinjaman**
- **Profil Management**

## 🛠️ Teknologi

- **Backend**: Laravel 12.0
- **Frontend**: TailwindCSS + Font Awesome
- **Database**: SQLite (bisa diubah ke MySQL/PostgreSQL)
- **Authentication**: Laravel Auth

## 📋 Persyaratan Sistem

- PHP 8.2+
- Composer
- Web Server (Apache/Nginx)
- Database (SQLite/MySQL/PostgreSQL)

## ⚡ Quick Start

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Start Application
```bash
php artisan serve
```

## 🔑 Akun Default

### Admin
- **Email**: admin@perpustakaan.sch.id
- **Password**: admin123

### Siswa
- **Email**: ahmad@student.sch.id
- **Password**: student123
- **Email**: siti@student.sch.id
- **Password**: student123

## 📱 Screenshots

### Dashboard Admin
- Statistik perpustakaan real-time
- Monitoring transaksi terbaru
- Alert untuk buku terlambat

### Katalog Buku
- Grid view dengan cover buku
- Pencarian dan filter kategori
- Detail buku lengkap

### Manajemen Transaksi
- Status tracking (Aktif/Terlambat/Selesai)
- Perhitungan denda otomatis
- Quick return action

## 🎯 Fitur Matrix

| Fitur | User | Admin |
|-------|------|-------|
| Daftar/Login | ✅ | ✅ |
| Dashboard | ✅ | ✅ |
| Pencarian Buku | ✅ | ✅ |
| Pinjam Buku | ✅ | ❌ |
| Kembalikan Buku | ✅ | ✅ |
| CRUD Buku | ❌ | ✅ |
| CRUD User | ❌ | ✅ |
| Laporan Transaksi | ✅ (pribadi) | ✅ (semua) |

## 📊 Database Schema

### 📋 Tabel Utama
- **users**: Data pengguna (admin & siswa)
- **books**: Koleksi buku perpustakaan
- **transactions**: Riwayat peminjaman

### 🔗 Relasi
- Users ↔ Transactions (One to Many)
- Books ↔ Transactions (One to Many)

## 🎨 UI/UX Design

- **Responsive Design**: Mobile & Desktop friendly
- **Modern Interface**: Clean dan intuitive
- **Color Scheme**: Blue primary dengan gray accents
- **Icons**: Font Awesome untuk visual consistency

## 🔧 Konfigurasi

### Environment Variables
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

APP_NAME="Perpustakaan Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Database Configuration
Untuk MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

## 📈 Performa & Optimasi

- **Query Optimization**: Eloquent relationships
- **Caching**: Laravel cache system
- **Asset Optimization**: Vite untuk CSS/JS
- **Database Indexing**: Primary & foreign keys

## 🔒 Keamanan

- **Password Hashing**: Bcrypt encryption
- **CSRF Protection**: Built-in Laravel
- **Input Validation**: Server & client side
- **Role-based Access**: Admin/User permissions

## 🚀 Deployment

### Production Setup
```bash
# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Web Server Configuration

#### Apache (.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## 🐛 Troubleshooting

### Common Issues

#### 1. Database Connection Error
```bash
# Check .env configuration
php artisan config:clear
php artisan migrate:fresh --seed
```

#### 2. Permission Issues
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage
sudo chmod -R 755 storage
```

#### 3. Cache Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📝 Development

### Adding New Features
1. Create migration: `php artisan make:migration create_table_name`
2. Create model: `php artisan make:model ModelName`
3. Create controller: `php artisan make:controller ControllerName`
4. Add routes in `routes/web.php`
5. Create views in `resources/views/`

### Code Standards
- Follow PSR-12 coding standards
- Use Laravel conventions
- Comment complex logic
- Write unit tests

## 🤝 Contributing

1. Fork the repository
2. Create feature branch: `git checkout -b feature-name`
3. Commit changes: `git commit -m 'Add feature'`
4. Push to branch: `git push origin feature-name`
5. Submit pull request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

- **Email**: admin@perpustakaan.sch.id
- **Documentation**: Lihat `DOCUMENTATION.md`
- **Issues**: Report di GitHub Issues

## 🔄 Updates

### Version 1.0.0 (Januari 2024)
- Initial release
- Core features implemented
- Basic UI/UX design
- SQLite database support

### Planned Features
- 📧 Email notifications
- 📊 Advanced reporting
- 📱 Mobile app
- 🔄 Book reservation system
- 📸 QR code for books

---

**Made for School Library Management**
