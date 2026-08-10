# 📋 Absensi Karyawan Berbasis Face Recognition (OpenCV LBPH)

Sistem Absensi Karyawan dengan Pengenalan Wajah (*Face Recognition*) otomatis berbasis Laravel + OpenCV (Python).

---

### 🚀 Cara Menjalankan Project di Komputer Lain (Plug & Play)

#### 1. Clone Repositori
```bash
git clone https://github.com/Adi-149/absensi-app.git
cd absensi-app
```

#### 2. Install Dependensi PHP & Python
```bash
# Install paket Laravel
composer install

# Install pustaka Python yang dibutuhkan
pip install opencv-python numpy
```

#### 3. Setup File Environment
```bash
# Salin konfigurasi environment
cp .env.example .env

# Generate Application Key
php artisan key:generate

# Buat symbolic link folder storage untuk akses gambar
php artisan storage:link
```

#### 4. Jalankan Aplikasi
```bash
php artisan serve
```
Buka browser di: **`http://127.0.0.1:8000`** atau **`http://127.0.0.1:8000/kiosk`**

---

### 🔑 Kredensial Login Admin Default

* **Email**: `admin@samboeng.com`
* **Password**: `password`

---

### 🛠️ Fitur Utama
1. **Pendaftaran Wajah 5 Pose (Enrollment Wizard)**: Menangkap 5 variasi sudut wajah (Lurus, Kanan, Kiri, Mendongak, Menunduk).
2. **Kiosk Face Recognition**: Absensi otomatis tanpa login, dilengkapi pendeteksian otomatis Check-In / Check-Out.
3. **Auto Camera Lock & Business Rules**: Kamera otomatis mati di luar jam kerja, dan otomatis aktif saat jam 16:00 (Check-Out). Keterlambatan > 1 jam otomatis diset ke status **Alpha**.
4. **Pembatasan Single Face**: Sistem menolak jika terdeteksi lebih dari 1 wajah di kamera.
