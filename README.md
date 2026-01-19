##   Instalasi

Jika Anda lebih memilih menggunakan XAMPP atau Laragon:

### 1. Persiapan Software
Pastikan sudah terinstal:
1. **Git** - [Download](https://git-scm.com/downloads)
2. **Laragon** atau **XAMPP** - PHP 8.2+
3. **Composer** - [Download](https://getcomposer.org/download/)
4. **Node.js** (LTS) - [Download](https://nodejs.org/)

### 2. Clone Project
```bash
git clone [URL_REPOSITORY_ANDA]
cd library_app
```

### 3. Install Dependencies
```bash
# Backend
composer install

# Frontend
npm install
```

### 4. Setup Environment
```bash
# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Edit .env sesuaikan username/password database Anda
```

### 5. Setup Database
1. Buat database baru bernama `library_db` di phpMyAdmin/HeidiSQL.
2. Jalankan migrasi:
   ```bash
   php artisan migrate:fresh --seed
   ```

### 6. Jalankan Aplikasi
Buka 2 terminal berbeda:

**Terminal 1 (PHP Server):**
```bash
php artisan serve
```

**Terminal 2 (Vite/Tailwind):**
```bash
npm run dev
```

**Akses:** http://127.0.0.1:8000
