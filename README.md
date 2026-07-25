# Absensi App

Aplikasi absensi karyawan berbasis web menggunakan Laravel, dilengkapi dengan fitur pengenalan wajah, manajemen shift, pengajuan cuti, dan notifikasi.

---

## ⚙️ Persyaratan Sistem

Pastikan laptop/komputer sudah terinstall:

| Kebutuhan | Versi Minimum |
|-----------|--------------|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| NPM | 9+ |
| MySQL | 8.0+ |
| Python | 3.10+ |

> **Rekomendasi**: Gunakan [Laragon](https://laragon.org/) (Windows) karena sudah include PHP, MySQL, dan Composer sekaligus.

---

## 🚀 Cara Instalasi (Clone dari GitHub)

### 1. Clone repository

```bash
git clone https://github.com/Adi-149/absensi-app.git
cd absensi-app
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Install dependensi JavaScript

```bash
npm install
```

### 4. Salin file konfigurasi environment

```bash
cp .env.example .env
```

> Di Windows (Command Prompt):
> ```cmd
> copy .env.example .env
> ```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Konfigurasi database

Buka file `.env` lalu sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_app
DB_USERNAME=root
DB_PASSWORD=         # isi password MySQL jika ada
```

> Pastikan database `absensi_app` sudah dibuat di MySQL:
> ```sql
> CREATE DATABASE absensi_app;
> ```

### 7. (Opsional) Konfigurasi path Python

Jika menggunakan fitur pengenalan wajah, sesuaikan path Python di `.env`:

```env
# Contoh untuk Laragon:
PYTHON_PATH="C:/laragon/bin/python/python-3.10/python.exe"

# Atau jika Python sudah di PATH sistem:
PYTHON_PATH=python
```

### 8. Jalankan migrasi dan seeder database

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan membuat semua tabel dan mengisi data awal:

| Nama | Email | Role | Password |
|------|-------|------|----------|
| Admin | admin@gmail.com | admin | sandi1234 |
| Adil | adil@gmail.com | karyawan | sandi1234 |
| Faris | faris@gmail.com | karyawan | sandi1234 |

### 9. Buat symbolic link storage

```bash
php artisan storage:link
```

### 10. Jalankan aplikasi

Buka **dua terminal** secara bersamaan:

**Terminal 1** — Backend Laravel:
```bash
php artisan serve
```

**Terminal 2** — Frontend Vite (untuk CSS & JS):
```bash
npm run dev
```

Akses aplikasi di browser: **http://127.0.0.1:8000**

---

## 📁 Struktur Penting

```
absensi-app/
├── app/
│   ├── Http/Controllers/   # Controller aplikasi
│   ├── Models/             # Model Eloquent
│   └── Services/           # Business logic (Face recognition, dll)
├── database/
│   ├── migrations/         # Skema database
│   └── seeders/            # Data awal
├── python_scripts/         # Script Python untuk face recognition
├── resources/views/        # Tampilan Blade
└── routes/web.php          # Definisi rute
```

---

## 🐛 Troubleshooting

**Error: `Class "App\Models\Shift" not found`**
```bash
composer dump-autoload
```

**Error: `SQLSTATE: Unknown database`**
> Pastikan database `absensi_app` sudah dibuat dan konfigurasi `.env` sudah benar.

**CSS/JS tidak muncul**
> Pastikan `npm run dev` sedang berjalan di terminal terpisah.

**Error permission storage**
```bash
php artisan cache:clear
php artisan config:clear
```
