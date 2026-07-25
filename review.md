# Analisis Fitur untuk Bab 4 Skripsi (Metodologi & Implementasi)

Dokumen ini berisi analisis fitur-fitur pada **absensi-app** yang sangat relevan dan layak untuk dimasukkan ke dalam **Bab 4 (Hasil dan Pembahasan / Implementasi)** pada Laporan Skripsi Anda.

---

## 1. Modul Keamanan Absensi & Face Recognition (Utama)

Fitur ini adalah core/nilai jual utama dari skripsi Anda (terutama jika berfokus pada Computer Vision / Biometrik).

*   **Pendaftaran Wajah (Face Enrollment):**
    *   *Sisi Pengguna:* Mengambil citra wajah secara langsung menggunakan kamera (Webcam) melalui browser dengan WebRTC.
    *   *Sisi Teknis:* Citra dikonversi menjadi format Base64 di frontend, diproses secara asinkron di backend (PHP Laravel), dan disimpan di storage dalam format `.png` dengan ID karyawan sebagai pengenal unik (`user_{id}.png`).
    *   *Image Enhancement:* Penerapan filter *brightness* dan *contrast* otomatis pada sisi klien untuk memastikan kualitas gambar optimal saat diunggah.
*   **Pengenalan & Klasifikasi Wajah (Face Recognition & Verification):**
    *   *Sisi Teknis:* Integrasi Python menggunakan library **OpenCV** dengan modul **LBPH (Local Binary Patterns Histograms) Face Recognizer**.
    *   *Langkah Pemrosesan Citra:*
        1.  Konversi citra ke *grayscale*.
        2.  Penerapan metode **CLAHE (Contrast Limited Adaptive Histogram Equalization)** untuk menyamakan pencahayaan secara lokal.
        3.  Deteksi wajah menggunakan classifier **Haar Cascade** (`haarcascade_frontalface_default.xml`).
        4.  *Resizing* citra wajah menjadi resolusi $200 \times 200$ piksel.
        5.  *Data Augmentation* (rotasi $-5^\circ$ s.d $+5^\circ$, flip horizontal, manipulasi brightness $\pm20\%$) untuk meningkatkan akurasi latih.
    *   *Parameter Keputusan:*
        *   Penentuan parameter threshold kecocokan (`FACE_THRESHOLD`) yang dapat dikonfigurasi melalui file `.env` (default: `120.0`).
        *   Tindakan pencegahan: Jika wajah tidak cocok atau confidence level melebihi batas (threshold), data absensi tidak akan disimpan, dan file selfie absensi yang gagal didelete secara otomatis (rollback).

---

## 2. Modul Validasi Jaringan (Network Validation)

Fitur pendukung untuk mencegah manipulasi absensi dari jarak jauh (absen tembak).

*   **Office Network Restriction:**
    *   Validasi kecocokan IP Address Client dengan IP Gateway Kantor yang didaftarkan pada konfigurasi `.env`.
    *   Sistem menolak request absensi (Check-in/Out) jika IP pengguna tidak cocok dengan IP jaringan kantor (`config('app.office_ip')`).

---

## 3. Modul Manajemen Waktu Kerja & Shift Dinamis

Sistem tidak menggunakan nilai jam kerja *hardcoded*, melainkan dinamis.

*   **Sistem Shift Kerja:**
    *   Manajemen shift (Pagi, Siang, Malam) dengan konfigurasi dinamis: `start_time` (jam masuk), `end_time` (jam pulang), dan `late_threshold` (toleransi batas waktu keterlambatan).
*   **Perhitungan Status Kehadiran Otomatis:**
    *   Sistem membandingkan waktu Check-in pengguna dengan `late_threshold` pada shift yang ditugaskan ke karyawan.
    *   *Penetapan Status:*
        *   Tepat waktu $\rightarrow$ `hadir`.
        *   Terlambat $\le 1$ jam $\rightarrow$ `telat`.
        *   Terlambat $> 1$ jam $\rightarrow$ `alpha` (absen ditolak otomatis).
*   **Pengenalan Hari Libur & Akhir Pekan (Weekend & Holiday Detection):**
    *   Logika otomatisasi absensi mendeteksi hari Sabtu/Minggu dan hari libur nasional sehingga sistem tidak membuat status keterlambatan atau absen mangkir (`alpha`) pada hari-hari non-efektif tersebut.

---

## 4. Modul Manajemen Cuti & Izin Karyawan (Leave Management)

Menangani alur pengajuan tidak hadir yang terintegrasi langsung dengan database absensi.

*   **Pemberian Kuota Tahunan:**
    *   Setiap karyawan memiliki batas kuota cuti tahunan (default: 12 hari).
    *   Validasi otomatis sisa kuota cuti secara *real-time* saat pengajuan cuti baru dibuat.
*   **Validasi Batas Pengajuan:**
    *   Pengajuan sakit maksimal 7 hari berurutan.
    *   Pengajuan cuti maksimal 3 hari per permohonan.
*   **Sinkronisasi Otomatis Pasca Persetujuan (Auto-Generation):**
    *   Saat Admin mengubah status pengajuan cuti menjadi `approved`, sistem secara otomatis menggunakan **Database Transaction** untuk membuat baris absensi baru (`Attendance`) berstatus `sakit`, `izin`, atau `cuti` sesuai rentang tanggal yang diajukan pada hari kerja efektif (otomatis melewati libur/akhir pekan).

---

## 5. Modul Pelaporan & Laporan PDF (Reporting & Analytics)

Fitur analisis data bagi pihak manajemen/admin.

*   **Perhitungan Jam Kerja Efektif:**
    *   Penghitungan selisih waktu (`time_in` & `time_out`) menggunakan method `effectiveWorkingHours()` yang langsung menghasilkan durasi kerja riil dalam format jam dan menit (misal: `8j 15m`).
*   **Ekspor Dokumen Laporan (PDF):**
    *   Ekspor data absensi bulanan/rentang tanggal tertentu ke dokumen PDF siap cetak.
*   **Notifikasi & Dashboard Real-time:**
    *   Notifikasi instan ketika status cuti/izin diubah oleh Admin.
    *   Widget dashboard admin yang menampilkan rasio kehadiran harian, grafik tren kehadiran (line chart), serta ranking keterlambatan karyawan.

---

## 💡 Rekomendasi Penulisan Bab 4 di Laporan Skripsi:

1.  **Gunakan Diagram Alir (Flowchart):** Gambarkan flowchart dari proses **Face Verification** pada saat Check-in (bagaimana WebRTC menangkap gambar, mengirim ke backend PHP, memanggil script Python OpenCV, dan menuliskan respons JSON kembali ke PHP).
2.  **Tampilkan Persamaan Matematika LBPH:** Tuliskan formula Local Binary Patterns (LBP) untuk menunjukkan pemahaman ilmiah Anda pada bab ini.
3.  **Tabel Pengujian (Black Box):** Buat tabel pengujian fungsionalitas (terutama untuk validasi IP Wi-Fi, deteksi wajah salah, wajah benar dengan cahaya redup, dan pengurangan kuota cuti).
