# 📌 Implementation Plan: Optimasi Face Recognition OpenCV LBPH & Sistem Absensi

Dokumen ini merangkum analisis masalah, temuan evaluasi, serta rencana optimasi teknis untuk sistem absensi berbasis **OpenCV Local Binary Patterns Histograms (LBPH)** tanpa mengubah metode dasar skripsi dan tanpa merusak arsitektur UI/Laravel yang ada.

---

## 📑 Executive Summary & Scope

- **Metode AI Utama**: OpenCV + Local Binary Patterns Histograms (LBPH). (Wajib dipertahankan sesuai batasan Tugas Akhir / Skripsi).
- **Cakupan Aplikasi**: Menjaga 100% antarmuka UI Laravel (Dashboard Admin, Kiosk Auto-Scan, Cooldown Cuti, Threshold Alpha, Auto-Camera Lock) dan fokus hanya pada penguatan *pipeline* Python (`python_scripts/recognizer.py`).

---

## 🔍 Analisis Masalah & Evaluasi Lapangan

Berdasarkan pengujian manual dan evaluasi beberapa prompt terakhir, ditemukan 3 faktor utama penyebab ketidak-konsistenan pengenalan wajah:

1. **Sensitivitas Geometri Piksel LBPH (Multi-Angle Variation)**:
   - Pengambilan sampel foto di dunia nyata tidak selalu 100% simetris (variasi sudut mendongak, menunduk, dan miring sedikit berbeda-beda).
   - Parameter standar LBPH (`radius=1, neighbors=8`) terlalu sempit sehingga perubahan sudut tipis menyebabkan pergeseran koordinat piksel dan pembengkakan nilai *confidence*.
2. **Celah Fallback Full-Frame (Gambar 16:9)**:
   - Foto bukti absensi yang disimpan di database berukuran 16:9 (bermanfaat untuk bukti fisik admin).
   - Namun di skrip Python lama, jika *Haar Cascade* gagal memotong wajah karena sudut miring, terdapat *fallback* yang memaksa me-resize **seluruh gambar 16:9 (termasuk tembok/latar belakang)** ke $200 \times 200$ piksel. Hal ini memasukkan *noise* latar belakang ke matriks LBPH sehingga sistem salah menebak ID user (*false positive*).
3. **Arah Pandangan Mata (Gaze Direction)**:
   - Secara teori LBPH, arah bola mata tidak memengaruhi histogram karena LBPH berfokus pada mikro-tekstur kulit dan kontur tulang wajah. Permasalahan utama murni terletak pada **presisi pemotongan area wajah (*Face Cropping*)**.

---

## 🛠️ Rencana Strategi Optimasi OpenCV LBPH

### 1. Dynamic Multi-Crop Augmentation saat Training
- **Masalah**: Foto sampel manusia di lapangan tidak mungkin memiliki batas potong yang 100% identik.
- **Solusi**: Saat 1 foto sampel diunggah, skrip Python akan otomatis membangkitkan 3–4 variasi potongan (*crop variants*: potongan pas, potongan longgar +5%, dan pergeseran 2px).
- **Dampak**: Model LBPH dilatih untuk mengenali toleransi pergeseran potong wajah riil.

### 2. Tuning Parameter Optimal LBPH (`radius=2, neighbors=16`)
- **Masalah**: Radius 1 piksel terlalu kaku terhadap lekukan wajah saat mendongak/menunduk.
- **Solusi**: Mengubah instansiasi recognizer menjadi `cv2.face.LBPHFaceRecognizer_create(radius=2, neighbors=16, grid_x=8, grid_y=8)`.
- **Dampak**: Jangkauan 16 tetangga biner pada radius 2px jauh lebih tahan (*robust*) terhadap perubahan sudut dan distorsi perspektif.

### 3. Eliminasi Fallback Gambar Full-Frame (Strict Face ROI)
- **Masalah**: Pengolahan gambar 16:9 saat wajah tidak terdeteksi mencemari histogram LBPH.
- **Solusi**: Menghapus *fallback full-frame*. Jika *Haar Cascade* gagal menemukan wajah presisi di area oval fokus, sistem secara tegas mengembalikan penolakan (*reject*):
  > *"Wajah tidak terdeteksi di dalam area fokus. Posisikan wajah tepat di dalam oval."*
- **Dampak**: Menghilangkan 100% *false positive* akibat latar belakang tembok/ruangan.

### 4. Multi-Sample Minimum Distance Matching
- **Masalah**: Pembandingan tunggal rentan terhadap perbedaan sudut uji.
- **Solusi**: Membandingkan histogram uji terhadap jarak terkecil (*minimum distance score*) dari seluruh variasi sampel terlatih per user ID dengan threshold ketat ($\le 80.0$).
- **Dampak**: Jika salah satu sudut sampel terlatih cocok, sistem dapat memvalidasi identitas dengan tingkat kepastian tinggi.

### 5. Single-Face Enforcement (Pencegahan Fraud 3 Wajah dalam 1 Kamera)
- **Masalah**: Potensi kecurangan jika 3 orang berdiri bersamaan di depan kamera HP/Kiosk.
- **Solusi**: Jika `len(detected_faces) > 1`, sistem langsung menolak pemrosesan dan mengembalikan pesan:
  > *"Terdeteksi lebih dari satu wajah di kamera. Pastikan hanya ada satu orang di depan kamera."*

---

## 📊 Rencana Pengujian & Verifikasi

1. **Uji Validasi Threshold**: Memastikan nilai *confidence* wajah asli berada di bawah `80.0` dan wajah asing tertolak di atas `80.0`.
2. **Uji Angle 5 Pose**: Memverifikasi kecocokan sampel foto 1 (Lurus), 2 (Kanan), 3 (Kiri), 4 (Mendongak), dan 5 (Menunduk).
3. **Uji Integrasi Kiosk**: Memastikan alur auto-scan, auto-lock kamera, deteksi Alpha, dan auto-checkout di Laravel Kiosk berjalan stabil tanpa error.
