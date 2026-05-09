Sebagai sebuah aplikasi absensi, project Anda sudah memiliki fondasi yang cukup baik dengan fitur inti (**Check-in/Out, Izin/Cuti, Admin Dashboard, Export PDF/CSV**). Namun, untuk standar aplikasi profesional atau kebutuhan skripsi/industri, ada beberapa area penting yang masih kurang.

Berikut adalah review lengkap dan saran pengembangannya:

### 1. Keamanan & Validasi (Sangat Krusial)

Aplikasi absensi berbasis web sangat rawan dimanipulasi ("tembak" absen).

- **Foto Selfie (Capture):** [DONE] Menambahkan fitur ambil foto saat absen.
- **Face Recognition (OpenCV & LBPH):** [PLANNED] Implementasi pengenalan wajah menggunakan library OpenCV dengan metode LBPH untuk verifikasi identitas secara otomatis (Sesuai Judul Skripsi).
- **Pembatasan IP/Device:** [DONE] Mencatat IP address saat absen.

### 2. Manajemen Jam Kerja (Fleksibilitas)

Di `AttendanceController`, jam kerja masih **hardcoded** (07:00, 16:00).

- **Master Jam Kerja:** Buatlah tabel konfigurasi jam kerja di database agar Admin bisa mengubah jam masuk/pulang tanpa menyentuh kode.
- **Shift Kerja:** Mendukung shift yang berbeda (misal: Shift Pagi, Shift Siang, atau Shift Malam) karena tidak semua karyawan masuk jam 07:00.
- **Hari Libur & Weekend:** Logika saat ini mungkin masih menganggap Sabtu-Minggu sebagai hari kerja. Perlu ada sistem kalender hari libur nasional.

### 3. Fitur Izin & Cuti (Leave Management)

Fitur izin sudah ada, tapi belum lengkap secara regulasi.

- **Kuota Cuti:** Belum ada sistem pembatasan jatah cuti (misal: 12 hari per tahun). User saat ini bisa mengajukan cuti berkali-kali tanpa batas.
- **Notifikasi:** Tambahkan Email atau Push Notification (menggunakan Laravel Notifications) agar Karyawan langsung tahu saat izinnya disetujui atau ditolak oleh Admin.

### 4. Pelaporan & Analisis (Reporting)

- **Otomasi Laporan Bulanan:** Tambahkan fitur untuk mengirimkan rekap absensi otomatis ke email HRD setiap akhir bulan.
- **Perhitungan Jam Kerja Efektif:** Hitung berapa jam karyawan benar-benar bekerja (Time Out - Time In) untuk membantu perhitungan lembur atau potongan gaji.
- **Late Arrival Tracking:** Dashboard admin perlu menampilkan daftar karyawan yang paling sering terlambat secara visual (grafik tren).

### 5. Peningkatan Teknis (Code Quality)

- **Database Transaction:** Di `LeaveRequestController@approve`, Anda melakukan loop untuk input data ke tabel `attendances`. Gunakan `DB::transaction` untuk memastikan jika satu data gagal, semua dibatalkan (mencegah data korup).
- **Laravel Excel:** Untuk export CSV/Excel, pertimbangkan menggunakan library `maatwebsite/excel` agar kodenya lebih bersih dibanding menulis manual string CSV.
- **Validation Logic:** Pindahkan logika validasi jam (seperti `currentTime > lateTime`) ke dalam **Request Class** atau **Service Layer** agar Controller tidak terlalu gemuk (Fat Controller).

### 6. Pengalaman Pengguna (UI/UX)

- **Real-time Clock:** Tambahkan jam digital yang berdetak secara real-time di halaman absen.
- **Status Real-time:** Gunakan AJAX/Livewire agar saat user klik "Check-in", halaman tidak perlu reload total (UX lebih smooth).

**Rekomendasi Prioritas:**
Sangat disarankan untuk mengerjakan **Geolokasi** dan **Master Jam Kerja** terlebih dahulu, karena dua hal ini adalah syarat minimum agar aplikasi absensi dianggap "layak pakai" di dunia nyata.
