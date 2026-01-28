# 🚀 Deploy ke Railway

## 📋 Persiapan

### 1. Push ke GitHub
```bash
# Init repo (jika belum)
git init
git add .
git commit -m "Ready for Railway deployment"
git branch -M main
git remote add origin https://github.com/username/perpustakaan-digital.git
git push -u origin main
```

### 2. Setup Railway
1. 🌐 Buka [railway.app](https://railway.app)
2. 🔑 Login dengan GitHub
3. ➕ Click "New Project"
4. 📦 "Deploy from GitHub repo"
5. 🎯 Pilih repo `perpustakaan-digital`

## ⚙️ Konfigurasi Railway

### 1. Environment Variables
Add these di Railway Settings:
```
APP_NAME=Perpustakaan Digital
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...(generate dengan php artisan key:generate --show)
APP_URL=https://nama-app.up.railway.app

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

LOG_LEVEL=error
```

### 2. Database Setup
1. 🗄️ Add Service → PostgreSQL
2. 🔗 Connect ke aplikasi
3. 📊 Railway akan auto-generate env vars:
   - RAILWAY_PRIVATE_HOST
   - RAILWAY_PRIVATE_PORT  
   - RAILWAY_DB_NAME
   - RAILWAY_DB_USER
   - RAILWAY_DB_PASSWORD

### 3. Run Migration
Setelah deploy, jalankan:
```bash
# Buka Railway Console
php artisan migrate:fresh --seed
```

## 🚀 Deploy Process

### Automatic Deploy
- 📤 Push ke GitHub = Auto deploy
- ⚡ Build otomatis
- 🔄 Restart service

### Manual Deploy
1. 🌐 Railway Dashboard
2. 🎯 Pilih project
3. 🔄 Click "Deploy"

## 🔧 Troubleshooting

### Common Issues

#### 1. Database Connection
```bash
# Check database connection
php artisan tinker
>>> DB::connection()->getPdo()
```

#### 2. Permission Issues
```bash
# Fix storage permissions
php artisan storage:link
```

#### 3. Cache Issues
```bash
# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📊 Monitoring

### Health Check
- 🌐 `https://nama-app.up.railway.app/health`
- 📊 Response: `{"status": "ok", "timestamp": "...", "app": "Perpustakaan Digital"}`

### Logs
- 📋 Railway Dashboard → Logs
- 🔍 Real-time error tracking
- 📊 Performance metrics

## 🌐 Live URL

Setelah deploy:
- 🌐 `https://nama-app.up.railway.app`
- 🔒 Auto SSL certificate
- 📱 Mobile responsive
- 🚀 Production ready

## 💡 Tips

### 1. Custom Domain
```bash
# Di Railway Dashboard
Settings → Custom Domain → Add domain
```

### 2. Environment Variables
- 🔒 Jangan hardcode credentials
- 📋 Gunakan Railway env vars
- 🔄 Update .env.example

### 3. Performance
- ⚡ Enable caching
- 📊 Monitor metrics
- 🔄 Auto-restart on failure

## 🎯 Success Criteria

✅ **Deploy Success:**
- 🌐 App accessible di Railway URL
- 🗄️ Database connected
- 📱 All pages working
- 🔒 SSL active
- 📊 Health check OK

✅ **Features Working:**
- 👤 Login/Logout
- 📚 Browse books
- 📖 Borrow/Return
- 👨‍💼 Admin panel
- 📊 Dashboard

## 🆘 Support

- 📚 [Railway Docs](https://docs.railway.app)
- 💬 [Railway Discord](https://discord.gg/railway)
- 🐛 [GitHub Issues](https://github.com/railwayapp/railway/issues)

---

🎉 **Selamat! Aplikasi Perpustakaan Digital Anda live di Railway!**
