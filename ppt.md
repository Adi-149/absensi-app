Saya berhasil menyalin seluruh teks dari file PPT yang Anda unggah. 

Slide 1 – Judul

INTEGRASI SISTEM ABSENSI KARYAWAN REAL-TIME BERBASIS WEB MENGGUNAKAN OPENCV DENGAN METODE LOCAL BINARY PATTERN HISTOGRAM (LBPH)

Dibuat oleh:

Adi
NIM: 112210129

PROGRAM STUDI TEKNIK INFORMATIKA
FAKULTAS SAINS DAN TEKNOLOGI
PT. SAMBOENG MARGO UTOMO
2026

Pembimbing 1:

Ir. PURNOMO HADI SUSILO, S.Pd., M.Pd.

Pembimbing 2:

AGUS SETIA BUDI, S.Kom., M.Kom.

---

Slide 2 – Latar Belakang

Konsep Sistem Absensi Karyawan

Sistem pencatatan kehadiran yang otomatis dan terkomputerisasi untuk mendukung monitoring kedisiplinan dan pengelolaan administrasi kepegawaian secara efektif dan terstruktur.

Urgensi Absensi Digital

Pengelolaan absensi secara manual memiliki keterbatasan efisiensi, membutuhkan waktu rekapitulasi lama, serta rentan terhadap kesalahan pencatatan dan kecurangan (titip absen).

Kelemahan Sistem Konvensional Lainnya

Sistem absensi berbasis sidik jari atau manual sering kali belum terintegrasi secara optimal dengan proses administrasi lainnya seperti pengelolaan izin, sakit, dan cuti.

Solusi Efisiensi via Pengenalan Wajah

Teknologi biometrik pengenalan wajah memungkinkan proses identifikasi dilakukan secara otomatis berdasarkan karakteristik wajah karyawan yang ditangkap kamera.

Solusi yang Diajukan (Sistem Terintegrasi)

Mengembangkan sistem absensi karyawan berbasis web dengan memanfaatkan OpenCV untuk pengolahan citra dan metode Local Binary Pattern Histogram (LBPH) untuk pengenalan wajah.

Studi Kasus

Uji coba dan penerapan sistem ini diimplementasikan menggunakan studi kasus operasional kepegawaian pada PT. SAMBOENG MARGO UTOMO.

---

Slide 3 – Rumusan Masalah

1. Bagaimana merancang sistem absensi karyawan berbasis web secara real-time?

2. Bagaimana mengimplementasikan metode LBPH dalam pengenalan wajah menggunakan OpenCV?

---

Slide 4 – Tujuan Penelitian

1. Mengembangkan sistem absensi karyawan berbasis web yang mampu melakukan pencatatan kehadiran secara real-time.

2. Menerapkan metode Local Binary Pattern Histogram (LBPH) dengan OpenCV untuk mendukung proses deteksi dan pengenalan wajah otomatis.

3. Menguji kinerja dan tingkat akurasi sistem dalam mengenali wajah karyawan serta meminimalkan kecurangan pada kondisi penggunaan sebenarnya.

---

Slide 5 – Batasan Masalah

1. Sistem berupa aplikasi berbasis web untuk pencatatan absensi karyawan di PT. SAMBOENG MARGO UTOMO.
2. Pengambilan data wajah dilakukan menggunakan kamera atau webcam sebagai perangkat masukan.
3. Pengenalan wajah menggunakan metode Local Binary Pattern Histogram (LBPH) dengan OpenCV sebagai library utama.
4. Pengguna sistem dibedakan menjadi 2 peran: Admin dan Karyawan.
5. Evaluasi dan pengujian fungsionalitas sistem menggunakan metode Blackbox Testing dan uji reliabilitas.

---

Slide 6 – Penelitian Terdahulu & Research Gap

Fokus Penelitian Terdahulu

Penelitian terdahulu berfokus pada absensi berbasis GPS/lokasi radius tanpa autentikasi biometrik wajah, atau pengenalan wajah menggunakan PCA/Eigenface tanpa penerapan pada sistem absensi web real-time.

Research Gap (Celah Penelitian)

Belum adanya integrasi optimal antara visualisasi data kehadiran, verifikasi wajah real-time yang ringan, dan pengelolaan administrasi perizinan (izin/sakit/cuti) dalam satu platform berbasis web.

Solusi Kebaruan (Novelty)

Penelitian ini membangun sistem absensi terintegrasi di PT. SAMBOENG MARGO UTOMO menggunakan OpenCV dan algoritma LBPH untuk verifikasi wajah real-time yang ringan dan stabil pada kondisi pencahayaan bervariasi.

---

Slide 7 – Metode Penelitian

Metode Pengumpulan Data

Observasi langsung terhadap proses pencatatan kehadiran karyawan yang berjalan.
Wawancara dengan staf dan manajemen mengenai kendala absensi.
Studi Literatur terhadap jurnal pengenalan wajah, OpenCV, dan algoritma LBPH.
Dokumentasi berupa data kepegawaian dan laporan kehadiran.

Model Pengembangan Sistem (Waterfall)

Analisis Kebutuhan: Mengidentifikasi spesifikasi fungsional dan non-fungsional sistem absensi.
Desain Sistem: Merancang alur program, database (tabel), UML, dan antarmuka pengguna (UI).
Implementasi: Penulisan kode program web dan integrasi pengolah citra OpenCV/LBPH.
Pengujian: Menguji sistem menggunakan metode Blackbox Testing dan uji reliabilitas.
Evaluasi: Menganalisis kualitas sistem berdasarkan performa dan tingkat akurasi.

---

Slide 8 – Perancangan Sistem

Fungsi Pemodelan UML

Unified Modeling Language (UML) digunakan untuk memodelkan interaksi aktor, alur aktivitas program, urutan pengiriman pesan antar-objek, dan relasi database secara visual.

Diagram yang Digunakan

Use Case Diagram
Activity Diagram
Sequence Diagram
Class Diagram

---

Slide 9 – Use Case Diagram

Penjelasan Use Case

Karyawan: Melakukan registrasi wajah, melakukan absensi masuk dan pulang via webcam, mengajukan permohonan izin/sakit/cuti, serta memantau riwayat absensi pribadi.
Admin: Memiliki hak akses penuh untuk mengelola data karyawan, melakukan registrasi wajah, menyetujui pengajuan izin, melihat dashboard statistik, dan mencetak laporan absensi.

---

Slide 10 – Landasan Teori: LBPH & OpenCV

OpenCV (Open Source Computer Vision Library)

Library utama untuk mendukung proses pengambilan citra melalui webcam, deteksi wajah, serta prapemrosesan citra grayscale.

Metode Local Binary Pattern Histogram (LBPH)

Menganalisis pola tekstur lokal wajah dengan membandingkan nilai piksel pusat dengan piksel sekitarnya untuk membentuk pola biner dan histogram.
LBPH sangat cocok untuk sistem real-time karena komputasinya yang ringan dan tahan terhadap perubahan pencahayaan.

---

Slide 11 – Implementasi Antarmuka Sistem

Bagian ini menyajikan hasil implementasi visual antarmuka pengguna (User Interface) Sistem Absensi Karyawan berbasis web pada PT. SAMBOENG MARGO UTOMO.

Fokus Visualisasi Antarmuka

Halaman Registrasi Wajah & Absensi Webcam (Sisi Karyawan)
Halaman Form Pengajuan Izin/Sakit/Cuti (Sisi Karyawan)
Halaman Dashboard Statistik Kehadiran & Laporan (Sisi Admin)

---

Slide 12 – Antarmuka Karyawan

Penjelasan Fitur

Registrasi Wajah: Menangkap citra wajah karyawan melalui kamera webcam untuk disimpan sebagai foto master.
Absensi Real-time: Karyawan melakukan pencocokan wajah di depan webcam untuk mencatat jam masuk (check-in) dan pulang (check-out).
Pengajuan Izin: Mengajukan izin, sakit, atau cuti dengan mengunggah bukti dokumen pendukung.

---

Slide 13 – Antarmuka Admin

Penjelasan Fitur

Dashboard Administratif: Grafik statistik kehadiran harian yang menampilkan jumlah hadir, sakit, izin, dan alpha.
Kelola Karyawan: Tabel data karyawan lengkap dengan status registrasi wajah.
Persetujuan Izin: Validasi dan verifikasi dokumen pengajuan izin karyawan.

---

Slide 14 – Pengujian Sistem (Black Box Testing)

Metodologi Uji

Pengujian fungsionalitas sistem dilakukan tanpa menguji kode program secara langsung, melainkan memverifikasi input dan kecocokan output aktual dengan skenario yang diharapkan.

Hasil Rekapitulasi Pengujian

Login: Berhasil mengautentikasi hak akses berdasarkan role (Status: Berhasil)
Dashboard: Berhasil menampilkan statistik kehadiran harian (Status: Berhasil)
Registrasi Wajah: Berhasil mendeteksi wajah dan menyimpan data master (Status: Berhasil)
Proses Absensi: Berhasil mencatat kehadiran dan menerapkan aturan jam kerja (Status: Berhasil)
Pengajuan Izin: Berhasil memvalidasi dokumen pendukung (Status: Berhasil)

---

Slide 15 – Uji Reliabilitas Pengenalan Wajah LBPH

Metode Pengujian

Menguji konsistensi pengenalan wajah metode LBPH sebanyak 60 kali pengujian pada berbagai kondisi variasi lingkungan:

Hasil Pengujian

Pencahayaan normal: 10 pengujian, 10 berhasil, 0 gagal (100% sukses)
Pencahayaan redup: 10 pengujian, 9 berhasil, 1 gagal (90% sukses)
Jarak dekat: 10 pengujian, 10 berhasil, 0 gagal (100% sukses)
Jarak sedang: 10 pengujian, 9 berhasil, 1 gagal (90% sukses)
Wajah sedikit miring: 10 pengujian, 9 berhasil, 1 gagal (90% sukses)
Ekspresi berbeda: 10 pengujian, 9 berhasil, 1 gagal (90% sukses)

Tingkat Keberhasilan: 56 Berhasil dari 60 Pengujian (93,33% Reliabilitas)

---

Slide 16 – Perbandingan Reliabilitas Metode

Tabel Perbandingan

Metode LBPH: 60 pengujian, 56 berhasil, 4 gagal (Tingkat Keberhasilan: 93,33%)
Metode Fisherfaces: 60 pengujian, 51 berhasil, 9 gagal (Tingkat Keberhasilan: 85,00%)
Metode Eigenfaces: 60 pengujian, 48 berhasil, 12 gagal (Tingkat Keberhasilan: 80,00%)

Kesimpulan Perbandingan

Metode LBPH memiliki tingkat keberhasilan tertinggi (93,33%) karena proses ekstraksi fitur didasarkan pada tekstur lokal biner yang lebih stabil terhadap perubahan pencahayaan dan ekspresi.

---

Slide 17 – Kesimpulan

1. Berhasil merancang dan mengimplementasikan sistem absensi karyawan real-time berbasis web di PT. SAMBOENG MARGO UTOMO.
2. Metode LBPH dan OpenCV sukses diintegrasikan untuk memverifikasi identitas karyawan secara otomatis dan aman guna mengurangi titip absen.
3. Hasil uji reliabilitas menunjukkan metode LBPH memiliki tingkat keberhasilan sangat baik dengan tingkat akurasi 93,33%.

---

Slide 18 – Penutup

Terima Kasih Atas Perhatiannya

Sesi Tanya Jawab Dibuka

Pembicara:

Adi
NIM: 112210129
Program Studi Teknik Informatika
PT. SAMBOENG MARGO UTOMO
