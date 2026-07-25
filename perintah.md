# Daftar Perintah Artisan Custom — Absensi App

Dokumen ini mencatat semua perintah artisan kustom yang telah dibuat khusus untuk project ini.

---

## 1. `attendance:reset` — Hapus Data Absensi

**File**: `app/Console/Commands/ResetAttendance.php`

Menghapus seluruh data absensi dan foto selfie absensi dari storage. Berguna untuk mengulang ujicoba absensi dari awal tanpa mengganggu data wajah.

### Penggunaan

```bash
# Hapus absensi saja (ada konfirmasi)
php artisan attendance:reset

# Hapus absensi + data cuti + reset kuota cuti
php artisan attendance:reset --with-leave

# Skip konfirmasi (untuk skrip otomatis)
php artisan attendance:reset --force

# Gabungan: hapus absensi + cuti, tanpa konfirmasi
php artisan attendance:reset --force --with-leave
```

### Yang dihapus

| Data | Keterangan |
|------|-----------|
| Tabel `attendances` | Semua record absensi |
| `storage/public/attendance/` | Foto selfie check-in dan check-out |
| Tabel `leave_requests` *(opsional)* | Dengan flag `--with-leave` |
| Kolom `leave_quota` *(opsional)* | Direset ke 12, dengan flag `--with-leave` |

---

## 2. `face:reset` — Hapus Data Wajah + Absensi (Reset Penuh)

**File**: `app/Console/Commands/ResetFaceData.php`

Reset penuh untuk ujicoba dari awal: menghapus model pengenalan wajah, foto wajah master, data absensi, dan data cuti. Setelah perintah ini, setiap user harus mendaftarkan ulang wajah mereka.

### Penggunaan

```bash
# Reset penuh (ada konfirmasi)
php artisan face:reset

# Reset penuh tanpa konfirmasi
php artisan face:reset --force

# Reset wajah saja (absensi dipertahankan)
php artisan face:reset --force --keep-attendance
```

### Yang dihapus

| Data | Keterangan |
|------|-----------|
| `storage/app/face_models/trainer.yml` | Model LBPH pengenalan wajah |
| `storage/public/faces/` | Foto wajah master semua user |
| Kolom `face_master` di tabel `users` | Status pendaftaran wajah |
| Tabel `attendances` | Semua record absensi |
| `storage/public/attendance/` | Foto selfie absensi |
| Tabel `leave_requests` | Semua data pengajuan cuti |
| Kolom `leave_quota` | Direset ke 12 |

> ⚠ **Setelah `face:reset`**, setiap user perlu login dan mendaftarkan ulang wajah mereka sebelum bisa melakukan absensi.

---

## Perbandingan Cepat

| Kebutuhan | Perintah |
|-----------|----------|
| Hanya ulang ujicoba absensi | `php artisan attendance:reset --force` |
| Ulang absensi + cuti | `php artisan attendance:reset --force --with-leave` |
| Ulang dari awal (termasuk wajah) | `php artisan face:reset --force` |
| Reset wajah saja | `php artisan face:reset --force --keep-attendance` |

---

## Tips

Untuk ujicoba singkat skenario absensi berulang:

```bash
# 1. Hapus data absensi
php artisan attendance:reset --force

# 2. Jalankan server
php artisan serve
npm run dev
```

Untuk ujicoba lengkap dari nol (termasuk pendaftaran wajah):

```bash
# 1. Reset semua
php artisan face:reset --force

# 2. Login sebagai user, daftarkan wajah di halaman absensi
# 3. Coba absensi
```
