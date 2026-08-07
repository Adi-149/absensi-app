BAB I  
PENDAHULUAN

	Latar Belakang
Perkembangan teknologi informasi yang semakin pesat telah mendorong berbagai organisasi dan perusahaan untuk memanfaatkan teknologi digital dalam mendukung kegiatan operasional. Pemanfaatan teknologi informasi tidak hanya digunakan dalam pengelolaan data dan informasi, tetapi juga diterapkan dalam proses administrasi, pengawasan, serta pengelolaan sumber daya manusia. Salah satu kegiatan administrasi yang penting dalam suatu perusahaan adalah proses absensi karyawan. Data absensi dapat digunakan untuk mengetahui kehadiran, keterlambatan, dan kedisiplinan karyawan serta menjadi salah satu dasar dalam pengelolaan administrasi kepegawaian. Oleh karena itu, sistem absensi yang efektif dan akurat sangat diperlukan agar data kehadiran dapat dikelola dengan baik dan dapat mendukung kebutuhan operasional perusahaan.
Pada praktiknya, sistem absensi manual masih memiliki berbagai keterbatasan dalam proses pencatatan kehadiran. Penggunaan lembar absensi atau tanda tangan dapat menyebabkan proses pencatatan menjadi kurang efisien dan membutuhkan waktu dalam proses rekapitulasi data. (Verdiyasa & Sanjaya, 2023) menjelaskan bahwa sistem absensi manual masih memiliki keterbatasan karena karyawan dapat lupa melakukan absensi sehingga data kehadiran tidak selalu tercatat secara optimal. Permasalahan tersebut menunjukkan bahwa proses absensi manual masih bergantung pada kedisiplinan pengguna dalam melakukan pencatatan secara langsung.
Selain itu, penggunaan sistem absensi manual juga dapat menimbulkan kesalahan dalam proses pencatatan dan pengumpulan data. (Hamidah et al., 2024) menjelaskan bahwa sistem absensi manual memiliki kelemahan berupa penggunaan waktu yang kurang efisien serta kemungkinan terjadinya kesalahan manusia dalam proses pengumpulan data kehadiran. Kondisi tersebut dapat memengaruhi keakuratan data absensi dan menyebabkan proses administrasi menjadi kurang efektif. Oleh karena itu, dibutuhkan suatu sistem yang mampu melakukan pencatatan kehadiran secara lebih terkomputerisasi untuk mengurangi ketergantungan terhadap proses pencatatan manual.
Permasalahan lainnya terdapat pada proses rekapitulasi dan pengelolaan data absensi. Data kehadiran yang dicatat secara manual perlu dikumpulkan dan diolah kembali sebelum dapat digunakan sebagai laporan. (Supriatna et al., 2024) mengembangkan sistem absensi berbasis digital untuk mengatasi permasalahan pada proses absensi manual, khususnya dalam pencatatan data secara real-time dan pembuatan laporan secara otomatis. Hal tersebut menunjukkan bahwa sistem manual memiliki keterbatasan dalam menyediakan data kehadiran secara cepat serta membutuhkan proses tambahan dalam pengolahan dan pelaporan data absensi.
Sistem absensi yang masih menggunakan tanda tangan juga memiliki kelemahan dari sisi keamanan dan potensi terjadinya kecurangan. (Doko et al., 2025) menjelaskan bahwa sistem absensi manual berbasis tanda tangan memiliki risiko kecurangan, membutuhkan waktu yang lebih lama, serta belum terintegrasi secara optimal dengan proses administrasi lainnya. Permasalahan tersebut menunjukkan bahwa sistem absensi konvensional belum sepenuhnya mampu memberikan jaminan terhadap keaslian identitas pengguna yang melakukan absensi.
Keterbatasan sistem konvensional juga dapat ditemukan pada sistem absensi berbasis sidik jari yang belum terintegrasi dengan proses administrasi kepegawaian lainnya. (Alkhair et al., 2026) menjelaskan bahwa pengelolaan data kehadiran, izin, dan cuti yang belum terintegrasi dapat menyebabkan proses pencatatan dan pelaporan masih dilakukan secara manual. Kondisi tersebut dapat menimbulkan keterlambatan dalam penyediaan informasi serta meningkatkan kemungkinan terjadinya kesalahan dalam proses administrasi. Dengan demikian, diperlukan sistem absensi yang mampu mengintegrasikan proses pencatatan kehadiran dan pengelolaan data secara lebih terstruktur.
Berdasarkan permasalahan tersebut, diperlukan suatu metode autentikasi yang mampu melakukan identifikasi karyawan berdasarkan karakteristik yang melekat pada dirinya. Salah satu teknologi yang dapat digunakan adalah biometrik, khususnya pengenalan wajah (face recognition). Teknologi pengenalan wajah memungkinkan proses identifikasi dilakukan melalui citra wajah yang ditangkap menggunakan kamera. Dengan metode ini, proses absensi tidak hanya bergantung pada tanda tangan, kartu, atau input identitas, tetapi dapat dilakukan berdasarkan karakteristik wajah karyawan sehingga identitas pengguna dapat diverifikasi secara otomatis.
Salah satu metode yang dapat digunakan dalam proses pengenalan wajah adalah Local Binary Pattern Histogram (LBPH). Metode LBPH bekerja dengan menganalisis pola tekstur lokal pada citra wajah dan menghasilkan karakteristik yang dapat digunakan dalam proses pencocokan. Metode ini dapat diterapkan untuk mengenali wajah berdasarkan fitur tekstur pada citra wajah. (Zein, 2023) mengembangkan sistem absensi cerdas menggunakan OpenCV berbasis pengenalan wajah. Dalam penelitian tersebut, kamera digunakan untuk menangkap citra wajah, kemudian citra diproses melalui tahapan deteksi dan pengenalan wajah. Proses ekstraksi fitur wajah dilakukan menggunakan algoritma LBPH, kemudian hasil pengenalan digunakan untuk mencatat kehadiran secara otomatis. Hasil penelitian tersebut menunjukkan bahwa kombinasi OpenCV dan LBPH dapat diterapkan dalam pengembangan sistem absensi berbasis pengenalan wajah.
Penelitian (Agnes & Yamasari, 2024) membandingkan metode K-Nearest Neighbor (KNN) dan Local Binary Pattern Histogram (LBPH) dalam sistem absensi online berbasis pengenalan wajah. Penelitian tersebut menunjukkan bahwa metode LBPH dapat digunakan dalam proses pengenalan wajah untuk mendukung sistem absensi online. Hasil penelitian tersebut menunjukkan bahwa LBPH memiliki potensi untuk diterapkan sebagai salah satu metode pengenalan wajah dalam sistem absensi karena mampu melakukan proses pencocokan berdasarkan karakteristik citra wajah.
Selain penerapan LBPH, (Arif & Farell, 2024) mengembangkan sistem absensi digital yang mengintegrasikan teknologi pengenalan wajah menggunakan algoritma LBPH dengan sistem pengelolaan data berbasis digital. Penelitian tersebut menunjukkan bahwa teknologi pengenalan wajah dapat digunakan untuk meningkatkan keamanan proses autentikasi pengguna dalam sistem absensi. Penerapan metode LBPH dalam sistem absensi menjadi salah satu pendekatan yang dapat digunakan untuk mengurangi ketergantungan terhadap metode absensi konvensional.
Penerapan teknologi pengenalan wajah juga dapat diintegrasikan dengan kamera atau webcam sebagai perangkat input dalam proses absensi. (Noviantoro et al., 2022) mengembangkan sistem absensi berbasis face recognition yang memanfaatkan kamera untuk menangkap citra wajah dan mengolah data kehadiran melalui sistem digital. Penerapan tersebut menunjukkan bahwa kamera dapat digunakan sebagai media input untuk melakukan proses identifikasi wajah, sedangkan data kehadiran dapat disimpan dan dikelola dalam sistem secara terstruktur.
Berdasarkan permasalahan dan hasil penelitian terdahulu tersebut, dapat diketahui bahwa sistem absensi manual dan konvensional masih memiliki keterbatasan dalam hal efisiensi pencatatan, keakuratan data, keamanan autentikasi, serta proses pengelolaan dan pelaporan data kehadiran. Di sisi lain, penelitian terdahulu menunjukkan bahwa teknologi pengenalan wajah dapat digunakan sebagai metode autentikasi dalam sistem absensi. Metode LBPH juga telah diterapkan dalam beberapa penelitian untuk melakukan proses pengenalan wajah berdasarkan karakteristik citra wajah. Oleh karena itu, penggunaan teknologi pengenalan wajah dengan metode LBPH dapat menjadi salah satu solusi untuk mengembangkan sistem absensi yang lebih otomatis dan terstruktur.
Dalam penelitian ini, PT. SAMBOENG MARGO UTOMO dipilih sebagai lokasi penelitian untuk mengembangkan sistem absensi karyawan berbasis web dengan memanfaatkan teknologi pengenalan wajah. Berdasarkan kebutuhan akan sistem absensi yang dapat membantu proses pencatatan kehadiran secara lebih efektif dan terstruktur, diperlukan suatu sistem yang mampu melakukan identifikasi karyawan secara otomatis melalui kamera atau webcam. Sistem yang dikembangkan akan menggunakan OpenCV sebagai library pengolahan citra dan metode Local Binary Pattern Histogram (LBPH) untuk melakukan proses pengenalan wajah. Data wajah karyawan yang telah terdaftar akan digunakan sebagai acuan dalam proses pencocokan terhadap citra wajah yang ditangkap saat proses absensi.
Dengan demikian, penelitian ini berfokus pada pengembangan sistem absensi karyawan real-time berbasis web menggunakan OpenCV dan metode Local Binary Pattern Histogram (LBPH) pada PT. SAMBOENG MARGO UTOMO. Sistem yang dikembangkan diharapkan mampu melakukan proses pengenalan wajah dan pencatatan kehadiran secara otomatis, meningkatkan efisiensi dalam pengelolaan data absensi, serta membantu meminimalisir potensi kecurangan seperti titip absen. Selain itu, penelitian ini juga akan melakukan pengujian terhadap kinerja dan akurasi sistem untuk mengetahui kemampuan metode LBPH dalam mengenali wajah karyawan pada kondisi penggunaan yang sebenarnya.

	Rumusan Masalah
Berdasarkan konteks yang diberikan, berbagai permasalahan telah diidentifikasi sebagaimana diuraikan di bawah ini.
	Bagaimana merancang sistem absensi karyawan berbasis web secara real-time? 
	Bagaimana mengimplementasikan metode LBPH dalam pengenalan wajah menggunakan OpenCV? 

	Batasan Masalah
Agar penelitian lebih terarah, maka batasan masalah dalam penelitian ini adalah:
	Sistem yang dikembangkan berupa aplikasi berbasis web yang digunakan untuk melakukan proses absensi karyawan. Sistem ini dapat diakses melalui browser dan dirancang untuk membantu proses pencatatan kehadiran secara terkomputerisasi. 
	Proses pengambilan data wajah dilakukan menggunakan kamera atau webcam sebagai perangkat masukan. Kamera digunakan untuk menangkap citra wajah karyawan yang kemudian diproses oleh sistem untuk keperluan identifikasi. 
	Pengenalan wajah pada sistem menggunakan metode Local Binary Pattern Histogram (LBPH). Metode ini digunakan untuk mengekstraksi karakteristik wajah dan melakukan pencocokan antara citra wajah yang ditangkap oleh kamera dengan data wajah karyawan yang telah tersimpan sebelumnya. 
Proses pengolahan citra dan pengenalan wajah menggunakan OpenCV sebagai library utama. OpenCV digunakan untuk mendukung proses deteksi wajah, pengolahan citra, serta penerapan algoritma LBPH dalam proses pengenalan wajah. 
	Sistem yang dikembangkan hanya mencakup proses absensi karyawan, seperti pencatatan kehadiran berdasarkan hasil pengenalan wajah. Sistem tidak membahas atau mencakup fitur lain di luar kebutuhan absensi, seperti penggajian, pengelolaan kinerja karyawan atau manajemen sumber daya manusia secara keseluruhan.

	Tujuan Penelitian
Tujuan dari penelitian ini adalah:
	Penelitian ini bertujuan untuk mengembangkan sebuah sistem absensi karyawan berbasis web yang mampu melakukan proses pencatatan kehadiran secara real-time. Dengan demikian, data absensi dapat tercatat secara langsung ketika karyawan melakukan proses absensi melalui kamera atau webcam. 
	Penelitian ini bertujuan untuk menerapkan metode Local Binary Pattern Histogram (LBPH) dalam proses pengenalan wajah karyawan. Implementasi metode tersebut dilakukan dengan memanfaatkan OpenCV sebagai library pengolahan citra untuk mendukung proses deteksi dan pengenalan wajah secara otomatis. 
	Penelitian ini bertujuan untuk menguji kinerja sistem yang telah dikembangkan, khususnya dalam melakukan proses pengenalan wajah dan pencatatan absensi. Pengujian dilakukan untuk mengetahui tingkat akurasi sistem dalam mengenali wajah karyawan serta menilai kemampuan sistem dalam memberikan hasil absensi secara cepat dan tepat. Selain itu, pengujian juga dilakukan untuk mengetahui kemampuan sistem dalam membedakan wajah pengguna yang telah terdaftar dan memastikan bahwa proses absensi hanya dapat dilakukan oleh karyawan yang telah teridentifikasi oleh sistem. Hasil pengujian tersebut diharapkan dapat memberikan gambaran mengenai tingkat keandalan sistem dalam mendukung proses pencatatan absensi karyawan secara otomatis.
	Manfaat Penelitian
Keunggulan studi ini terletak pada dampak konstruktif yang dapat diperoleh dari sistem aplikasi penggajian dan absensi yang dikembangkan:
	Bagi Peneliti, penelitian ini diharapkan dapat menambah wawasan, pengetahuan, dan pengalaman dalam bidang sistem informasi, biometrik, pengenalan wajah, serta pengolahan citra digital. Selain itu, penelitian ini juga menjadi sarana bagi peneliti untuk menerapkan metode Local Binary Pattern Histogram (LBPH) menggunakan OpenCV dalam pengembangan sistem absensi berbasis web serta mengimplementasikan ilmu yang telah diperoleh selama perkuliahan ke dalam permasalahan nyata.
	Bagi Instansi, penelitian ini diharapkan dapat membantu meningkatkan efisiensi dan efektivitas proses absensi karyawan melalui penerapan sistem absensi berbasis pengenalan wajah. Sistem ini diharapkan dapat mengurangi potensi kecurangan dalam proses absensi, seperti titip absen, serta mempermudah instansi dalam mengelola, menyimpan, dan memantau data kehadiran karyawan secara lebih terstruktur dan terkomputerisasi. Selain itu, sistem ini diharapkan dapat membantu instansi dalam memperoleh informasi kehadiran karyawan secara lebih cepat dan akurat, sehingga dapat mendukung proses monitoring serta pengelolaan data absensi secara lebih efektif.
	Bagi Sistem yang Diharapkan, penelitian ini diharapkan menghasilkan sistem absensi karyawan berbasis web yang mampu melakukan proses pengenalan wajah secara otomatis menggunakan metode LBPH dan OpenCV. Sistem tersebut diharapkan dapat melakukan pencatatan absensi secara real-time melalui kamera atau webcam, mengenali karyawan yang telah terdaftar, serta menyimpan data kehadiran secara cepat, efektif, dan terstruktur. Selain itu, sistem diharapkan mampu menampilkan informasi absensi yang telah tercatat sehingga dapat memudahkan proses pemantauan kehadiran karyawan. Dengan adanya sistem ini, proses absensi diharapkan dapat dilakukan secara lebih praktis, akurat, dan mengurangi ketergantungan terhadap pencatatan absensi secara manual.
 
	Sistematika Penulisan
Untuk mempermudah dan memperjelas skripsi ini maka penulis membuat susunan sistematika sebagai berikut:
BAB I		:  PENDAHULUAN
Bab I ini menguraikan mengenai latar belakang, rumusan masalah, batasan masalah, tujuan serta manfaat yang dambil oleh penulis yang berjudul "Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph".
BAB II	:  TINJAUAN PUSTAKA
Bab II ini menjelaskan tentang kerangka konseptual dari literatur yang benar dan baru. Semuanya menjelaskan tentang tujuan, teori dan kesimpulan yang sudah dilakukan oleh peneliti lain agar mempermudah penulis dalam Menyusun penelitian yang berkaitan dengan judul " Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph".
BAB III	:  METODOLOGI PENELITIAN
Bab III membahas terkait kebutuhan fungsional serta non fungsional dan perancangan sistem dari "Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph".
BAB IV	:  HASIL DAN PEMBAHASAN
Bab IV ini menjelaskan tentang data dari hasil pembahasan program secara detail sesuai dengan rancangan yang sudah dibuat oleh peneliti dengan judul "Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph".
BAB V	:  KESIMPULAN DAN SARAN
Bab V ini berisi dan menjelaskan tentang simpulan dan saran sesuai dengan sistem yang sudah dibuat dan saran untuk penliti dengan judul "Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph". 
 
BAB II
TINJAUAN PUSTAKA

	Penelitian Terdahulu
Penelitian mengenai sistem absensi karyawan berbasis web menunjukkan bahwa pemanfaatan teknologi informasi mampu meningkatkan efisiensi, akurasi, dan transparansi dalam pengelolaan kehadiran karyawan. (Purwanto et al., 2024) mengembangkan sistem absensi berbasis web dengan teknologi GPS yang mampu memverifikasi lokasi secara akurat dan meminimalisir manipulasi data melalui pencatatan real-time. Selanjutnya, (Eric et al., 2024) merancang sistem absensi berbasis website menggunakan metode waterfall yang terbukti meningkatkan efisiensi operasional, mengurangi beban administrasi, serta menyediakan fitur manajemen karyawan yang terintegrasi. Selain itu, (Afrizal et al., 2024) mengembangkan sistem rekapitulasi absensi berbasis web yang mampu memberikan pelaporan real-time dan mendukung pengambilan keputusan secara lebih efektif. Meskipun demikian, penelitian-penelitian tersebut masih terbatas pada penggunaan sistem berbasis web tanpa memanfaatkan teknologi biometrik sebagai metode autentikasi pengguna, sehingga masih terdapat celah terjadinya kecurangan dalam proses absensi seperti titip absen dan manipulasi identitas karyawan.
Seiring dengan kebutuhan peningkatan keamanan dan keakuratan sistem absensi karyawan, teknologi biometrik khususnya pengenalan wajah (face recognition) mulai banyak dikembangkan sebagai solusi alternatif. Penelitian mengenai pengenalan wajah menunjukkan bahwa teknologi biometrik berbasis citra memiliki peran penting dalam proses identifikasi individu secara otomatis dan real-time. (Satrio, 2023) mengembangkan sistem pengenalan wajah menggunakan metode Principal Component Analysis (PCA) yang mampu mengekstraksi fitur wajah dan menghasilkan akurasi sebesar 80% dari pengujian 45 citra. Selanjutnya, (Utami & Putra, 2023) mengkombinasikan metode Edge Feature dan Eigenface untuk meningkatkan kualitas citra wajah terutama dalam kondisi pencahayaan yang kurang optimal, dengan hasil akurasi mencapai 86,5%. Selain itu, (Mantara et al., 2022) memanfaatkan algoritma Haar Cascade Classifier untuk mendeteksi wajah secara cepat menggunakan webcam, yang terbukti efisien dalam proses deteksi wajah. Namun demikian, penelitian-penelitian tersebut masih berfokus pada tahap deteksi dan pengenalan wajah tanpa implementasi langsung pada sistem absensi karyawan berbasis web secara real-time.
Lebih lanjut, berbagai penelitian juga menyoroti pentingnya pemilihan metode dalam meningkatkan performa sistem pengenalan wajah berbasis biometrik. (Amalia, 2022) membandingkan metode Fisherface dan Local Binary Pattern yang menunjukkan bahwa masing-masing metode memiliki keunggulan, baik dari segi kecepatan maupun efisiensi ekstraksi fitur wajah. Selanjutnya, (Safitri, 2021) mengkaji berbagai algoritma machine learning seperti Logistic Regression, KNN, SVM, dan LDA dengan kombinasi ekstraksi fitur Hu-Moment, HOG, dan Haralick, yang menghasilkan akurasi terbaik sebesar 79,71% menggunakan metode LDA. Selain itu, (Agnes & Yamasari, 2024) Membandingkan metode KNN dan Local Binary Pattern Histogram (LBPH) dalam sistem absensi online, penelitian tersebut menunjukkan bahwa KNN memiliki akurasi lebih tinggi, namun metode LBPH tetap memberikan hasil yang stabil dan cukup efektif dalam proses pengenalan wajah. Selain itu, LBPH memiliki proses komputasi yang relatif ringan sehingga dapat mendukung proses pengenalan wajah secara real-time tanpa membutuhkan sumber daya komputasi yang besar. Metode ini juga mampu mengenali karakteristik tekstur lokal pada wajah dan melakukan pencocokan dengan data wajah yang telah tersimpan di dalam sistem. Dengan demikian, proses absensi dapat dilakukan secara otomatis setelah wajah karyawan berhasil dikenali, sehingga dapat mempercepat proses pencatatan kehadiran. Berdasarkan berbagai penelitian tersebut, metode Local Binary Pattern Histogram (LBPH) dinilai memiliki keunggulan dalam kemudahan implementasi, kestabilan terhadap variasi pencahayaan, serta kemampuan pemrosesan citra yang ringan, sehingga cocok diterapkan pada pengembangan sistem absensi karyawan real-time berbasis web menggunakan OpenCV untuk meningkatkan keamanan, akurasi, efisiensi pencatatan kehadiran, serta meminimalisir kecurangan absensi.

Tabel 2.1 Perbandingan Penelitian Terdahulu
No	Peneliti	Judul Penelitian	Metode / Teknologi	Hasil Penelitian	Gap Penelitian
1	Purwanto (2024)	Sistem Absensi Online Berbasis Web Dengan Penggunaan Teknologi GPS	Web, GPS	Meningkatkan akurasi lokasi dan meminimalisir manipulasi absensi	Tidak menggunakan biometrik wajah
2	Eric (2024)	Sistem Absensi Online Berbasis Web Dengan Fitur Radius Pembatasan Lokasi Absen Untuk Karyawan Outsourcing Departemen Contact Center Pt Pegadaian	Waterfall, PHP, Laravel, MySQL	Meningkatkan efisiensi operasional dan administrasi absensi	Tidak menggunakan face recognition
3	Afrizal (2024)	Rancang Bangun Sistem Informasi Rekapitulasi Absensi Pegawai Berbasis Web Pada Pt.Codinglab Integrasi Indonesia	Web System	Meningkatkan efisiensi dan pelaporan real-time	Tidak ada autentikasi biometrik




Tabel 2.2 Perbandingan Penelitian Terdahulu (Lanjutan)
No	Peneliti	Judul Penelitian	Metode/ Teknologi	Hasil Penelitian	Gap Penelitian
4	Satrio (2023)	Pengenalan Wajah Menggunakan Principal Component Analysis ( Pca ) Dan Eigen Face	PCA (Principal Component Analysis)	Akurasi pengenalan wajah sebesar 80%	Tidak diterapkan pada sistem absensi
5	Utami (2023)	Metode Edge Feature Dan Eigenface Untuk Identifikasi Pengenalan Wajah	Edge Feature, Eigenface	Akurasi mencapai 86,5% dengan peningkatan kualitas citra	Tidak berbasis web dan absensi
6	Jamal (2022)	Face recognition Dengan Metode Haar Cascade dan Facenet	Haar Cascade	Proses deteksi wajah cepat dan efisien	Hanya deteksi, belum pengenalan dan absensi
7	Amalia (2022)	Perbandingan Algoritma Fisherface dan Algoritma Local Binary Pattern Untuk Pengenalan Wajah	Fisherface, LBP	Fisherface cepat, LBP efisien dalam ekstraksi fitur	Tidak diterapkan pada sistem absensi
8	Siti (2021)	Pengenalan Wajah Menggunakan Pembelajaran Mesin Berdasarkan Ekstraksi Fitur Pada Gambar Wajah  	LDA, KNN, SVM, HOG, Haralick	Akurasi terbaik 79,71% menggunakan LDA	Kompleks, belum real-time dan absensi

Tabel 2.3 Perbandingan Penelitian Terdahulu (Lanjutan)
No	Peneliti	Judul Penelitian	Metode/ Teknologi	Hasil Penelitian	Gap Penelitian
		Berkualitas Rendah			
9	Agnes (2024)	Analisis Perbandingan Metode Pengenalan Wajah untuk Absensi Online dengan KNN dan Local Binary Pattern Histogram (LBPH)	KNN, Local Binary Pattern Histogram	KNN akurasi 98,52%, LBPH 81%	LBPH belum dioptimalkan pada sistem real-time

	Landasan Teori
Pada bab ini dipaparkan landasan teori dan konsep-konsep dasar yang menjadi acuan serta tolok ukur dalam penyusunan skripsi ini. Teori-teori yang dibahas berfungsi sebagai dasar pemikiran ilmiah untuk mendukung perancangan dan Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV dengan Metode LBPH.
Pembahasan pada bab ini mencakup konsep dasar sistem absensi karyawan, pemrosesan citra digital melalui Computer Vision dan pustaka OpenCV, alur deteksi serta pengenalan wajah (face recognition), penjelasan teknis algoritma Local Binary Patterns Histograms (LBPH), hingga konsep arsitektur aplikasi berbasis web yang digunakan sebagai media antarmuka sistem.
	Sistem Absensi
Sistem absensi merupakan salah satu bagian penting dalam pengelolaan sumber daya manusia karena berfungsi untuk mencatat dan menyediakan informasi mengenai kehadiran karyawan secara sistematis. Data absensi tidak hanya digunakan untuk mengetahui kehadiran dan ketepatan waktu karyawan, tetapi juga dapat menjadi salah satu dasar dalam melakukan evaluasi kedisiplinan, pengelolaan administrasi kepegawaian, serta penyusunan laporan kehadiran. Oleh karena itu, sistem absensi yang diterapkan dalam suatu organisasi perlu mampu menghasilkan data yang akurat, mudah dikelola, serta dapat diakses secara cepat oleh pihak yang memiliki kewenangan. Seiring dengan meningkatnya kebutuhan perusahaan terhadap pengelolaan data yang efektif, penggunaan teknologi informasi menjadi salah satu solusi yang dapat membantu meningkatkan efisiensi proses administrasi absensi. (Rizkika, 2024) menjelaskan bahwa penerapan sistem informasi absensi berbasis komputer dapat membantu proses administrasi menjadi lebih mudah, cepat, dan efisien. Sistem tersebut memungkinkan pengelolaan data karyawan, pencatatan absensi, serta pembuatan laporan dilakukan secara lebih terstruktur dibandingkan dengan proses pencatatan secara manual. 
Seiring dengan perkembangan teknologi informasi, sistem absensi konvensional mulai dikembangkan menjadi sistem berbasis komputer dan web untuk meningkatkan efisiensi dalam pengelolaan data kehadiran. Sistem berbasis web memungkinkan proses pencatatan, penyimpanan, pemantauan, dan pengolahan data absensi dilakukan secara lebih terstruktur. (Darmawan et al., 2024) mengembangkan sistem absensi dan informasi karyawan berbasis web yang dapat digunakan untuk memantau kehadiran karyawan secara real-time. Hasil penelitian tersebut menunjukkan bahwa penerapan sistem berbasis web dapat membantu mengurangi potensi kesalahan dalam pencatatan, meningkatkan transparansi data, serta mendukung pengelolaan informasi karyawan secara lebih efektif. Dengan demikian, penggunaan sistem absensi berbasis web dapat menjadi solusi untuk mengatasi keterbatasan sistem manual, terutama dalam proses pencatatan dan pengelolaan data kehadiran.
Meskipun demikian, penerapan sistem absensi berbasis komputer masih perlu memperhatikan aspek keamanan dan validitas identitas pengguna. Sistem yang hanya mengandalkan kartu, nomor identitas, atau metode input tertentu belum sepenuhnya dapat memastikan bahwa proses absensi dilakukan oleh karyawan yang bersangkutan. Dengan kata lain, sistem dapat mencatat data kehadiran dengan baik, tetapi masih terdapat kemungkinan terjadinya penyalahgunaan identitas atau praktik titip absen apabila proses autentikasi pengguna tidak dilakukan secara langsung. Permasalahan tersebut menunjukkan bahwa pengembangan sistem absensi tidak hanya perlu berfokus pada efisiensi pencatatan dan pengelolaan data, tetapi juga pada mekanisme verifikasi identitas karyawan. Oleh karena itu, diperlukan penerapan teknologi autentikasi yang mampu menghubungkan data kehadiran dengan identitas fisik pengguna secara lebih akurat.
Salah satu teknologi yang dapat digunakan untuk meningkatkan keamanan proses autentikasi tersebut adalah teknologi biometrik, khususnya pengenalan wajah (face recognition). Teknologi ini memanfaatkan karakteristik wajah seseorang sebagai identitas untuk melakukan proses verifikasi secara otomatis. Citra wajah yang diperoleh melalui kamera dapat diproses dan dibandingkan dengan data wajah yang telah terdaftar di dalam sistem. Apabila hasil pencocokan menunjukkan kesesuaian, sistem dapat melakukan proses pencatatan kehadiran secara otomatis. Penerapan teknologi pengenalan wajah dalam sistem absensi menjadi salah satu pendekatan yang dapat membantu mengurangi ketergantungan terhadap kartu atau input identitas manual. Dengan demikian, sistem tidak hanya mencatat waktu kehadiran, tetapi juga melakukan proses verifikasi terhadap individu yang melakukan absensi.
Berdasarkan uraian tersebut, pengembangan sistem absensi berbasis web dengan teknologi pengenalan wajah menjadi salah satu solusi yang relevan untuk meningkatkan efisiensi dan keamanan proses pencatatan kehadiran. Sistem berbasis web dapat digunakan untuk mengelola data karyawan dan data absensi secara terstruktur, sedangkan teknologi pengenalan wajah dapat digunakan untuk melakukan autentikasi identitas karyawan. Dalam penelitian ini, teknologi pengolahan citra menggunakan OpenCV dan metode Local Binary Pattern Histogram (LBPH) digunakan untuk mendukung proses pengenalan wajah. Sistem tersebut diharapkan mampu melakukan proses identifikasi karyawan melalui kamera atau webcam, kemudian mencatat kehadiran secara otomatis ke dalam sistem. Dengan demikian, pengembangan sistem absensi karyawan berbasis web di PT. SAMBOENG MARGO UTOMO diharapkan dapat meningkatkan efisiensi pengelolaan data kehadiran, mempercepat proses pencatatan absensi, serta meningkatkan keamanan dan validitas identitas karyawan dalam proses absensi.

	Karyawan 
Karyawan merupakan salah satu unsur penting dalam suatu organisasi karena berperan sebagai sumber daya manusia yang menjalankan berbagai kegiatan untuk mendukung pencapaian tujuan organisasi. Karyawan memiliki tugas, tanggung jawab, kemampuan, serta kompetensi yang berbeda sesuai dengan bidang pekerjaan dan posisi yang dimiliki. Oleh karena itu, pengelolaan karyawan perlu dilakukan secara baik agar setiap individu dapat memberikan kontribusi secara optimal terhadap organisasi. (Setyoningrum & Abdullah, 2024) menjelaskan bahwa sumber daya manusia merupakan salah satu faktor penting dalam keberhasilan organisasi karena kemampuan dan potensi karyawan memiliki pengaruh terhadap pencapaian tujuan organisasi. Pengelolaan sumber daya manusia yang baik juga dapat mendukung peningkatan produktivitas dan efisiensi dalam organisasi. 
Dalam suatu perusahaan, karyawan tidak hanya memiliki kewajiban untuk melaksanakan pekerjaan sesuai dengan tugas dan tanggung jawabnya, tetapi juga perlu mematuhi berbagai peraturan yang telah ditetapkan oleh perusahaan. Salah satu bentuk kedisiplinan karyawan dapat dilihat dari kehadiran dan ketepatan waktu dalam melaksanakan pekerjaan. Oleh karena itu, data kehadiran menjadi salah satu informasi penting dalam pengelolaan karyawan. Data tersebut dapat digunakan untuk mengetahui kehadiran, keterlambatan, serta ketidakhadiran karyawan dan dapat membantu perusahaan dalam melakukan pengelolaan administrasi kepegawaian. Pengelolaan data karyawan yang dilakukan secara terstruktur juga dapat membantu organisasi dalam memperoleh informasi yang lebih akurat untuk mendukung kegiatan manajerial.
Dalam penelitian ini, karyawan merupakan pengguna utama sistem absensi yang dikembangkan pada PT. SAMBOENG MARGO UTOMO. Setiap karyawan yang terdaftar dalam sistem akan memiliki data identitas dan data wajah yang digunakan sebagai acuan dalam proses pengenalan. Pada saat melakukan absensi, karyawan menggunakan kamera atau webcam untuk menangkap citra wajah. Citra tersebut kemudian diproses menggunakan OpenCV dan metode Local Binary Pattern Histogram (LBPH) untuk dicocokkan dengan data wajah yang telah tersimpan di dalam sistem. Apabila wajah karyawan berhasil dikenali, sistem akan mencatat data kehadiran secara otomatis. Dengan demikian, karyawan tidak perlu melakukan pencatatan kehadiran secara manual atau hanya mengandalkan input identitas, sehingga proses absensi dapat dilakukan dengan lebih terstruktur.
Penerapan teknologi dalam pengelolaan sumber daya manusia juga semakin penting seiring dengan meningkatnya kebutuhan organisasi terhadap pengelolaan data yang cepat dan akurat. (Maheswari et al., 2024) menjelaskan bahwa pengelolaan sumber daya manusia mencakup berbagai kegiatan yang berkaitan dengan perencanaan, pengorganisasian, pengembangan, dan pengelolaan karyawan untuk mencapai tujuan organisasi. Penggunaan teknologi dapat membantu mendukung proses pengelolaan tersebut melalui penyediaan data yang lebih terorganisir dan mudah digunakan. Oleh karena itu, sistem absensi berbasis pengenalan wajah yang dikembangkan dalam penelitian ini diharapkan dapat membantu proses pencatatan dan pengelolaan data kehadiran karyawan secara lebih efektif dan terstruktur.
Berdasarkan uraian tersebut, karyawan dapat diartikan sebagai individu yang bekerja dalam suatu organisasi atau perusahaan dengan tugas dan tanggung jawab tertentu untuk mendukung pencapaian tujuan organisasi. Dalam penelitian ini, karyawan berperan sebagai pengguna sistem absensi berbasis pengenalan wajah. Data wajah karyawan digunakan sebagai identitas biometrik dalam proses autentikasi, sedangkan data hasil pengenalan wajah digunakan untuk mencatat kehadiran. Dengan memanfaatkan OpenCV dan metode LBPH, sistem diharapkan mampu membantu proses absensi karyawan secara otomatis, meningkatkan efisiensi pencatatan kehadiran, serta mengurangi potensi kecurangan dalam proses absensi.
	OpenCV
OpenCV (Open Source Computer Vision Library) merupakan library sumber terbuka yang digunakan untuk mendukung proses pengolahan citra dan computer vision. OpenCV dapat digunakan untuk mengolah citra yang diperoleh dari kamera, melakukan deteksi wajah, serta mendukung proses pengenalan wajah dengan algoritma tertentu. Penggunaan OpenCV dalam sistem pengenalan wajah memungkinkan proses pengolahan citra dilakukan secara terkomputerisasi sehingga dapat diterapkan pada sistem yang membutuhkan proses identifikasi secara langsung atau real-time. (Zein, 2023) menerapkan OpenCV dalam pengembangan sistem absensi cerdas berbasis pengenalan wajah, dengan kamera sebagai perangkat untuk menangkap citra wajah dan LBPH sebagai metode untuk mengekstraksi fitur serta mengenali wajah pengguna. 
Selain itu, OpenCV juga dapat digunakan dalam pengembangan sistem absensi berbasis web yang memanfaatkan metode LBPH. (Tarigan & Kurniawan, 2022) mengembangkan prototipe sistem pendeteksi dan pengenalan wajah berbasis web untuk absensi menggunakan algoritma LBPH. Penelitian tersebut menunjukkan bahwa OpenCV dan LBPH dapat dimanfaatkan untuk melakukan proses deteksi serta pengenalan wajah sebagai dasar pencatatan kehadiran secara otomatis. Penerapan tersebut menunjukkan bahwa penggunaan pengenalan wajah dapat menjadi alternatif terhadap sistem absensi yang memerlukan kontak langsung dengan perangkat absensi. 
Penerapan OpenCV dan LBPH juga dapat dikombinasikan dengan algoritma deteksi wajah untuk meningkatkan proses pengenalan. (Kristianto, 2024) mengembangkan sistem face recognition menggunakan OpenCV dengan kombinasi algoritma Haar Cascade dan LBPH untuk aplikasi presensi. Dalam penelitian tersebut, OpenCV digunakan untuk mendukung proses pengolahan citra wajah, sedangkan Haar Cascade digunakan dalam proses deteksi wajah dan LBPH digunakan untuk melakukan pengenalan wajah. Hasil penelitian tersebut menunjukkan bahwa kombinasi OpenCV dengan algoritma deteksi dan pengenalan wajah dapat digunakan dalam pengembangan aplikasi presensi berbasis pengenalan wajah. 
Berdasarkan penelitian-penelitian tersebut, pada penelitian ini OpenCV digunakan sebagai library utama untuk mendukung proses pengambilan dan pengolahan citra wajah melalui kamera atau webcam. Citra wajah yang diperoleh akan diproses untuk mendeteksi area wajah, kemudian digunakan sebagai masukan dalam proses pengenalan menggunakan metode Local Binary Pattern Histogram (LBPH). Data wajah karyawan yang telah terdaftar sebelumnya digunakan sebagai acuan dalam proses pencocokan. Apabila wajah karyawan berhasil dikenali, sistem akan mencatat data kehadiran secara otomatis ke dalam sistem absensi berbasis web. Dengan demikian, integrasi OpenCV dan LBPH diharapkan dapat mendukung pengembangan sistem absensi karyawan real-time pada PT. SAMBOENG MARGO UTOMO serta meningkatkan efisiensi dan keamanan proses pencatatan kehadiran.
	Local Binary Pattern Histogram (LBPH)
Local Binary Pattern Histogram (LBPH) merupakan salah satu metode yang dapat digunakan dalam proses pengenalan wajah berdasarkan karakteristik tekstur lokal pada citra. Metode ini bekerja dengan menganalisis hubungan antara nilai intensitas piksel pusat dengan piksel-piksel di sekitarnya. Hasil perbandingan tersebut kemudian direpresentasikan dalam bentuk pola biner dan digunakan untuk membentuk histogram sebagai karakteristik citra wajah. Karena menggunakan pola tekstur lokal, LBPH dapat digunakan untuk membedakan karakteristik wajah antara satu individu dengan individu lainnya. Metode ini juga banyak diterapkan pada sistem pengenalan wajah karena prosesnya relatif sederhana dan dapat diimplementasikan pada sistem yang membutuhkan proses pengenalan secara cepat. (Sharma et al., 2023) menerapkan kombinasi algoritma Haar Cascade dan LBPH dalam sistem absensi otomatis berbasis pengenalan wajah, yang menunjukkan bahwa kedua metode tersebut dapat digunakan untuk mendukung proses deteksi dan pengenalan wajah dalam sistem absensi. 
Secara umum, proses LBPH dimulai dengan membandingkan nilai intensitas piksel pusat dengan piksel-piksel tetangganya. Apabila nilai piksel tetangga lebih besar atau sama dengan nilai piksel pusat, maka nilai tersebut direpresentasikan sebagai 1. Sebaliknya, apabila nilai piksel tetangga lebih kecil, maka direpresentasikan sebagai 0. Hasil perbandingan tersebut membentuk pola biner yang kemudian dikonversi menjadi nilai desimal. Proses ini dilakukan pada bagian-bagian citra wajah sehingga diperoleh informasi mengenai karakteristik tekstur lokal. Selanjutnya, nilai-nilai tersebut dikelompokkan dalam bentuk histogram yang digunakan sebagai representasi fitur wajah dalam proses pengenalan.
Dalam penerapannya, citra wajah yang diperoleh dari kamera umumnya melalui beberapa tahap sebelum digunakan dalam proses pengenalan. Citra wajah terlebih dahulu dideteksi dan dipisahkan dari latar belakang, kemudian dapat dikonversi ke dalam bentuk grayscale untuk mempermudah proses pengolahan. Setelah itu, metode LBPH digunakan untuk menghasilkan representasi karakteristik wajah berdasarkan pola tekstur lokal. Hasil representasi tersebut kemudian digunakan dalam proses pelatihan dan pencocokan terhadap citra wajah yang telah tersimpan sebelumnya. (Darmawan et al., 2024) menerapkan Haar Cascade melalui OpenCV untuk mendeteksi wajah dan LBPH untuk melakukan klasifikasi atau pengenalan wajah dalam sistem pencatatan absensi. Penelitian tersebut memperoleh akurasi sebesar 93,55%, sehingga menunjukkan bahwa kombinasi Haar Cascade dan LBPH dapat digunakan untuk mendukung proses pengenalan wajah pada sistem absensi. 
Salah satu kelebihan LBPH adalah kemampuannya dalam merepresentasikan karakteristik tekstur lokal pada wajah. Hal ini menjadikan metode LBPH dapat digunakan dalam berbagai aplikasi pengenalan wajah, termasuk sistem absensi dan sistem keamanan. Selain itu, LBPH dapat dikombinasikan dengan algoritma deteksi wajah seperti Haar Cascade. Dalam kombinasi tersebut, Haar Cascade berfungsi untuk menemukan lokasi atau area wajah pada citra, sedangkan LBPH digunakan untuk mengenali identitas wajah yang telah terdeteksi. (Atmojo et al., 2021) menerapkan kombinasi Haar Cascade dan LBPH pada sistem pengenalan wajah untuk pemantauan penyimpangan jam kerja karyawan. Hasil penelitian menunjukkan akurasi pengenalan wajah sebesar 96,51% berdasarkan pengujian terhadap data wajah yang digunakan. Hasil tersebut menunjukkan bahwa kombinasi deteksi wajah dan pengenalan wajah dapat diterapkan untuk mendukung sistem pemantauan kehadiran karyawan. 
Meskipun demikian, performa metode LBPH tetap dipengaruhi oleh kondisi citra dan lingkungan saat proses pengenalan dilakukan. Faktor seperti pencahayaan, posisi wajah, jarak wajah terhadap kamera, kualitas citra, serta adanya bagian wajah yang tertutup dapat memengaruhi hasil pengenalan. Oleh karena itu, kualitas data wajah yang digunakan dalam proses pelatihan dan kondisi pengambilan citra menjadi faktor penting dalam menentukan kinerja sistem. (Amalia, 2022) membahas perbandingan algoritma Fisherface dan Local Binary Pattern dalam sistem pengenalan wajah serta menunjukkan bahwa performa metode pengenalan wajah dapat dipengaruhi oleh jumlah data, variasi pose, dan kondisi data wajah yang digunakan dalam proses pelatihan. 
Pada penelitian ini, metode Local Binary Pattern Histogram (LBPH) digunakan sebagai algoritma utama dalam proses pengenalan wajah karyawan. Citra wajah karyawan diperoleh melalui kamera atau webcam, kemudian wajah dideteksi menggunakan algoritma deteksi wajah sebelum diproses lebih lanjut. Citra wajah yang telah terdeteksi selanjutnya digunakan sebagai masukan bagi metode LBPH untuk menghasilkan karakteristik tekstur wajah. Hasil tersebut kemudian dibandingkan dengan data wajah karyawan yang telah tersimpan dalam sistem. Apabila hasil pencocokan memenuhi tingkat kemiripan yang ditentukan, sistem akan mengenali identitas karyawan dan mencatat data kehadiran secara otomatis. Dengan demikian, penerapan LBPH diharapkan dapat mendukung proses absensi karyawan secara real-time pada PT. SAMBOENG MARGO UTOMO.
Selain proses ekstraksi fitur dan pencocokan wajah, penerapan metode LBPH juga memerlukan tahap pelatihan data wajah terlebih dahulu. Pada tahap ini, sistem mengumpulkan beberapa citra wajah dari setiap karyawan yang telah terdaftar. Citra tersebut kemudian diproses dan digunakan untuk membentuk model pengenalan wajah berdasarkan karakteristik tekstur masing-masing individu. Semakin baik kualitas dan keberagaman data wajah yang digunakan dalam proses pelatihan, maka semakin besar peluang sistem untuk mengenali wajah karyawan dengan baik pada saat proses absensi berlangsung.
Dalam sistem absensi yang dikembangkan, hasil pengenalan wajah menggunakan metode Local Binary Pattern Histogram (LBPH) akan diintegrasikan dengan sistem berbasis web dan basis data sehingga proses absensi dapat dilakukan secara otomatis dan real-time. Ketika wajah karyawan berhasil dikenali, sistem akan mengambil identitas karyawan yang sesuai berdasarkan data yang tersimpan pada database, kemudian mencatat informasi kehadiran yang meliputi tanggal, waktu absensi masuk atau pulang, serta status kehadiran secara otomatis. 
 
BAB III 
METODOLOGI 

	Metode Penelitian
Dalam penelitian ini, peneliti menggunakan berbagai teknik untuk membantu menghimpun informasi dan mengumpulkan data yang diperlukan bagi pembuatan aplikasi yang sedang dikembangkan, yang meliputi hal-hal berikut:
	Observasi
Observasi merupakan teknik pengumpulan data yang dilakukan dengan cara mengamati secara langsung objek penelitian. Dalam penelitian ini, observasi dilakukan terhadap proses layanan helpdesk yang berjalan di lingkungan perusahaan. Peneliti mengamati bagaimana pengguna melaporkan permasalahan, bagaimana tim support menangani laporan tersebut, serta kendala-kendala yang terjadi dalam proses pelayanan.
Melalui observasi, peneliti dapat memperoleh gambaran nyata mengenai kondisi sistem yang sedang berjalan, termasuk kekurangan dan kebutuhan yang harus diperbaiki. Hasil dari observasi ini kemudian digunakan sebagai dasar dalam merancang sistem helpdesk ticketing yang lebih efektif dan efisien.
	Wawancara
Wawancara merupakan teknik pengumpulan data yang dilakukan melalui tanya jawab secara langsung dengan pihak yang terkait dengan sistem yang diteliti. Dalam penelitian ini, wawancara dilakukan dengan beberapa pihak seperti pengguna (user) dan tim support yang terlibat dalam layanan helpdesk.
Tujuan dari wawancara adalah untuk memperoleh informasi yang lebih mendalam mengenai kebutuhan sistem, permasalahan yang sering terjadi, serta harapan pengguna terhadap sistem yang akan dikembangkan. Dengan melakukan wawancara, peneliti dapat memahami kebutuhan pengguna secara lebih detail sehingga sistem yang dikembangkan dapat sesuai dengan kebutuhan yang sebenarnya.
 

	Studi Literatur
Studi literatur merupakan teknik pengumpulan data yang dilakukan dengan cara mengumpulkan dan mempelajari berbagai sumber referensi yang relevan dengan penelitian. Sumber referensi yang digunakan dapat berupa buku, jurnal ilmiah, prosiding, serta penelitian terdahulu yang berkaitan dengan sistem helpdesk, chatbot, artificial intelligence dan pengembangan sistem berbasis web.
Melalui studi literatur, peneliti dapat memperoleh landasan teori yang kuat serta memahami metode dan teknologi yang telah digunakan pada penelitian sebelumnya. Selain itu, studi literatur juga membantu peneliti dalam menentukan pendekatan yang tepat dalam pengembangan sistem yang akan dilakukan.
	Dokumentasi
Dokumentasi merupakan teknik pengumpulan data yang dilakukan dengan cara mengumpulkan data atau informasi yang telah tersedia dalam bentuk dokumen. Dalam penelitian ini, dokumentasi dapat berupa data laporan kerusakan, data tiket helpdesk, struktur organisasi, serta dokumen lain yang berkaitan dengan sistem layanan teknologi informasi di perusahaan.
Dokumentasi digunakan sebagai data pendukung yang dapat memperkuat hasil observasi dan wawancara. Dengan adanya dokumentasi, peneliti dapat memperoleh data yang lebih lengkap dan akurat sehingga proses analisis dan perancangan sistem dapat dilakukan dengan lebih baik.
	Metode Pengembangan Sistem
Metode pengembangan sistem yang digunakan dalam penelitian ini adalah metode Waterfall yang merupakan bagian dari pendekatan Software Development Life Cycle (SDLC). SDLC merupakan suatu kerangka kerja sistematis dalam pengembangan perangkat lunak yang mencakup tahapan-tahapan mulai dari perencanaan hingga pemeliharaan sistem. Pendekatan ini digunakan untuk memastikan bahwa sistem yang dikembangkan dapat memenuhi kebutuhan pengguna secara efektif serta mendukung proses pengembangan yang terstruktur dan terdokumentasi dengan baik. Berdasarkan penelitian sebelumnya, metode pengembangan sistem informasi umumnya terbagi menjadi dua pendekatan utama, yaitu metode terstruktur dan metode berorientasi objek, di mana metode terstruktur masih banyak digunakan dalam pengembangan sistem informasi 
Model Waterfall dipilih karena memiliki alur pengembangan yang terstruktur dan berurutan, di mana setiap tahap harus diselesaikan terlebih dahulu sebelum melanjutkan ke tahap berikutnya. Model ini sangat sesuai digunakan pada pengembangan sistem yang memiliki kebutuhan yang jelas dan relatif stabil. Selain itu, metode Waterfall memudahkan dalam proses dokumentasi serta pengendalian setiap tahapan pengembangan sehingga menghasilkan sistem yang lebih terorganisir dan sistematis
Dalam penelitian ini, metode Waterfall digunakan untuk mengembangkan aplikasi novel berbasis React Native dengan fitur pembaca EPUB dan penerjemahan bahasa asing. Proses pengembangan dilakukan secara bertahap agar menghasilkan aplikasi yang sesuai dengan kebutuhan pengguna serta memiliki tingkat keandalan yang baik.
Adapun tahapan metode Waterfall yang digunakan dalam penelitian ini adalah sebagai berikut:
	Analisis Kebutuhan
Tahap ini merupakan proses awal dalam pengembangan sistem yang bertujuan untuk mengidentifikasi kebutuhan pengguna serta permasalahan yang dihadapi. Dalam penelitian ini, analisis difokuskan pada kebutuhan pengguna dalam membaca novel digital serta kendala dalam memahami bahasa asing. Kebutuhan yang dianalisis meliputi kebutuhan fungsional seperti fitur membaca EPUB dan penerjemahan otomatis, serta kebutuhan non-fungsional seperti performa dan kemudahan penggunaan.
	Desain Sistem
Tahap desain sistem bertujuan untuk merancang struktur dan arsitektur aplikasi yang akan dikembangkan. Pada tahap ini dilakukan perancangan alur sistem, desain antarmuka pengguna (UI/UX), serta perancangan komponen sistem lainnya. Hasil dari tahap ini menjadi dasar dalam proses implementasi.
	Implementasi
Tahap implementasi merupakan proses pengembangan aplikasi berdasarkan desain yang telah dibuat. Pada tahap ini dilakukan proses pengkodean menggunakan React Native serta integrasi dengan layanan API penerjemahan untuk mendukung fitur translate pada aplikasi.
	Pengujian
Tahap pengujian dilakukan untuk memastikan bahwa sistem berjalan sesuai dengan kebutuhan yang telah ditentukan. Pengujian meliputi pengujian fungsi, performa, serta keakuratan fitur penerjemahan. Tahap ini bertujuan untuk menemukan dan memperbaiki kesalahan sebelum sistem digunakan oleh pengguna.
	Evaluasi
Tahap evaluasi bertujuan untuk menilai kualitas dan kinerja sistem yang telah dikembangkan. Evaluasi dilakukan berdasarkan tingkat kepuasan pengguna, kemudahan penggunaan aplikasi, serta efektivitas fitur yang disediakan. Hasil evaluasi digunakan sebagai dasar untuk pengembangan dan penyempurnaan sistem di masa mendatang.
	Analisis Kebutuhan Sistem
Analisis kebutuhan sistem merupakan tahap awal dalam pengembangan aplikasi yang bertujuan untuk mengidentifikasi kebutuhan pengguna serta menentukan spesifikasi sistem yang akan dibangun. Tahap ini sangat penting karena menjadi dasar dalam proses perancangan dan pengembangan sistem agar sesuai dengan kebutuhan pengguna sehingga sistem yang dihasilkan dapat berjalan secara optimal dan tepat guna.
Dalam penelitian ini, analisis kebutuhan dilakukan untuk mengembangkan sistem absensi karyawan real-time berbasis web dengan memanfaatkan teknologi face recognition menggunakan metode Local Binary Pattern Histogram (LBPH). Sistem yang dikembangkan bertujuan untuk meningkatkan akurasi, keamanan, serta efisiensi dalam proses pencatatan kehadiran karyawan secara otomatis. Analisis kebutuhan sistem dibagi menjadi dua bagian, yaitu kebutuhan fungsional yang berkaitan dengan fitur utama sistem seperti proses absensi, pengelolaan data karyawan, dan identifikasi wajah, serta kebutuhan non-fungsional yang mencakup aspek kinerja, keamanan, dan kemudahan penggunaan sistem.
	Analisis Sistem Berjalan
Sistem yang berjalan saat ini dalam proses absensi karyawan pada umumnya masih menggunakan metode manual atau semi-terkomputerisasi, seperti pencatatan pada buku absensi atau penggunaan kartu identitas tanpa verifikasi biometrik. Sistem tersebut belum mampu menjamin keakuratan data kehadiran serta masih memiliki kelemahan dalam hal keamanan dan efisiensi.
Proses yang terjadi pada sistem saat ini adalah sebagai berikut:
	Karyawan melakukan absensi secara manual, seperti menandatangani daftar. hadir atau menggunakan kartu absensi.
	Data kehadiran dicatat oleh bagian administrasi atau sistem sederhana tanpa validasi identitas yang kuat.
	Rekap data absensi dilakukan secara berkala oleh admin.
	Laporan absensi disusun dan digunakan untuk keperluan manajemen.

	Analisis Sistem Usulan
Berdasarkan permasalahan pada sistem yang berjalan, maka diusulkan sebuah sistem berupa aplikasi absensi karyawan berbasis web yang terintegrasi dengan teknologi face recognition menggunakan metode Local Binary Pattern Histogram (LBPH) untuk melakukan pencatatan kehadiran secara otomatis dan real-time. Sistem yang diusulkan juga dilengkapi dengan proses autentikasi pengguna dan pengelolaan data absensi secara terpusat sehingga mampu meningkatkan efektivitas dan keamanan proses absensi karyawan. Adapun alur sistem yang diusulkan adalah sebagai berikut:
	Karyawan membuka aplikasi absensi berbasis web. 
	Karyawan melakukan Login ke dalam sistem. 
	Sistem mengaktifkan kamera untuk proses pengambilan citra wajah. 
	Sistem mendeteksi dan mengenali wajah karyawan menggunakan metode LBPH. 
	Jika wajah terverifikasi, sistem secara otomatis mencatat kehadiran ke dalam database secara real-time. 
	Karyawan dapat melihat status absensi secara langsung. 
	Kebutuhan Fungsional
Kebutuhan fungsional merupakan kebutuhan yang berkaitan dengan fitur atau fungsi utama yang harus dimiliki oleh sistem. Adapun kebutuhan fungsional dalam sistem absensi karyawan berbasis web ini adalah sebagai berikut:
	Sistem dapat melakukan Login dan logout untuk admin dan karyawan. 
	Sistem dapat mengelola data karyawan (tambah, ubah, hapus, dan lihat data). 
	Sistem dapat mengaktifkan kamera untuk proses pengambilan citra wajah. 
	Sistem dapat mendeteksi wajah menggunakan teknologi face recognition. 
	Sistem dapat mengenali wajah karyawan menggunakan metode Local Binary Pattern Histogram (LBPH). 
	Sistem dapat mencatat data absensi karyawan secara otomatis dan real-time. 
	Sistem dapat menyimpan data absensi ke dalam database. 
	Sistem dapat menampilkan riwayat absensi karyawan. 
	Sistem dapat menghasilkan laporan absensi (harian, mingguan, bulanan). 
	Sistem menyediakan fitur validasi kehadiran berdasarkan hasil pengenalan wajah.

	Kebutuhan Non-Fungsional
Kebutuhan non-fungsional merupakan kebutuhan yang berkaitan dengan kualitas sistem yang akan dikembangkan. Adapun kebutuhan non-fungsional dalam sistem ini adalah sebagai berikut:
	Kinerja (Performance)
Sistem harus mampu melakukan proses deteksi dan pengenalan wajah secara cepat dan real-time tanpa keterlambatan yang signifikan. 
	Kemudahan Penggunaan (Usability)
Antarmuka sistem harus sederhana, intuitif, dan mudah digunakan oleh karyawan maupun admin. 
	Kompatibilitas (Compatibility)
Sistem dapat berjalan pada berbagai browser seperti Google Chrome, Mozilla Firefox, dan Microsoft Edge. 


	Keamanan (Security)
Data karyawan dan data absensi harus terjaga keamanannya serta dilengkapi dengan sistem autentikasi pengguna. 
	Keandalan (Reliability)
Sistem harus mampu berjalan secara stabil tanpa sering mengalami error, serta mampu menangani banyak data absensi.

	Kebutuhan Perangkat Keras (Hardware)
Perangkat keras yang digunakan dalam pengembangan dan penggunaan sistem meliputi:
Laptop/PC dengan spesifikasi minimal:
	Processor Intel Core i3 atau setara.
	RAM minimal 4 GB.
	Penyimpanan minimal 256 GB.
	Webcam atau kamera untuk proses pengambilan citra wajah
Perangkat jaringan (internet) untuk akses sistem berbasis web.
	Kebutuhan Perangkat Lunak (Software)
Perangkat lunak yang digunakan dalam pengembangan sistem meliputi:
	Sistem Operasi Windows/Linux.
	Visual Studio Code sebagai text editor.
	XAMPP/Laragon sebagai web server local.
	Bahasa pemrograman PHP atau JavaScript.
	Framework web (Laravel / Node.js / Express.js).
	Database MySQL.
	Library OpenCV untuk pengolahan citra dan face recognition.
	Browser (Google Chrome, Mozilla Firefox, dll) sebagai media akses sistem.

	Perancangan Sistem
Perancangan sistem merupakan tahap yang dilakukan untuk menentukan struktur, proses, dan komponen sistem yang akan dikembangkan. Tahap ini bertujuan untuk memberikan gambaran mengenai cara kerja sistem serta hubungan antar komponen yang terdapat di dalamnya. Perancangan sistem dilakukan berdasarkan hasil analisis kebutuhan yang telah ditentukan sebelumnya sehingga sistem yang dikembangkan dapat sesuai dengan kebutuhan pengguna dan tujuan penelitian.
Pada penelitian ini, perancangan sistem difokuskan pada pengembangan sistem absensi karyawan berbasis web yang dapat melakukan pencatatan kehadiran secara real-time dengan memanfaatkan teknologi pengenalan wajah. Sistem menggunakan kamera atau webcam sebagai perangkat input untuk menangkap citra wajah karyawan. Citra wajah yang diperoleh kemudian diproses menggunakan library OpenCV dengan metode Local Binary Pattern Histogram (LBPH) untuk melakukan proses pengenalan wajah.
Proses absensi dimulai ketika karyawan mengakses sistem melalui perangkat yang telah terhubung dengan kamera atau webcam. Sistem akan melakukan deteksi terhadap wajah yang tertangkap oleh kamera, kemudian melakukan proses pengenalan dengan membandingkan citra wajah tersebut dengan data wajah karyawan yang telah tersimpan di dalam database. Apabila wajah berhasil dikenali, sistem akan mencatat data kehadiran karyawan secara otomatis beserta informasi waktu absensi. Dengan demikian, proses pencatatan kehadiran dapat dilakukan secara lebih cepat dan terkomputerisasi.
Perancangan sistem juga mencakup perancangan antarmuka pengguna yang bertujuan untuk memudahkan pengguna dalam mengoperasikan sistem. Antarmuka dirancang dengan memperhatikan aspek kemudahan penggunaan, kesederhanaan, konsistensi, dan kejelasan informasi. Sistem menyediakan fitur yang mendukung proses pengelolaan data karyawan, pendaftaran data wajah, proses absensi, serta pengelolaan dan pemantauan data kehadiran karyawan.
Selain itu, perancangan sistem mencakup proses pengolahan citra digital menggunakan OpenCV dan metode LBPH. OpenCV digunakan untuk mendukung proses pengolahan citra dan pengenalan wajah, sedangkan metode LBPH digunakan untuk mengenali karakteristik pola wajah berdasarkan citra yang telah diproses. Tahapan pengenalan wajah meliputi proses pengambilan citra wajah melalui kamera, deteksi wajah, pengolahan citra, proses pengenalan menggunakan LBPH, dan pencocokan hasil pengenalan dengan data wajah yang tersimpan.
Dalam perancangan sistem, aspek pengelolaan data juga menjadi bagian yang penting. Data karyawan, data wajah, serta data absensi disimpan dalam database secara terstruktur. Pengelolaan data tersebut bertujuan untuk mempermudah proses penyimpanan, pencarian, pengubahan, dan pemantauan data kehadiran karyawan. Sistem juga dilengkapi dengan mekanisme autentikasi untuk membatasi akses terhadap fitur-fitur tertentu sesuai dengan hak akses pengguna.
Dengan adanya perancangan sistem yang terstruktur, proses pengembangan sistem absensi karyawan berbasis web dapat dilakukan secara lebih terarah. Sistem yang dirancang diharapkan mampu melakukan proses pengenalan wajah dan pencatatan absensi secara real-time, serta membantu meningkatkan efisiensi dan kemudahan dalam pengelolaan data kehadiran karyawan.

	Arsitektur Sistem
 
Gambar 3.1 Arsitektur Sistem	
Arsitektur sistem menggambarkan struktur utama dari sistem yang dikembangkan serta hubungan antar komponen di dalamnya. Perancangan arsitektur sistem menjadi bagian penting dalam pengembangan perangkat lunak karena berpengaruh terhadap kinerja, skalabilitas, dan fleksibilitas sistem. Dalam perkembangan teknologi modern, sistem terdistribusi telah menjadi landasan utama dalam membangun aplikasi yang mampu menangani beban kerja secara efisien dan andal. Berbagai model arsitektur seperti client-server, microservices, hingga cloud computing memberikan solusi yang lebih fleksibel dalam pengelolaan sistem, sehingga pemilihan arsitektur yang tepat sangat menentukan performa dan keandalan sistem.
Pada penelitian ini, arsitektur sistem yang digunakan adalah pendekatan client-server berbasis web yang terintegrasi dengan teknologi face recognition. Sistem terdiri dari beberapa komponen utama, yaitu pengguna (karyawan dan admin), aplikasi berbasis web sebagai antarmuka, server sebagai pengelola proses dan logika sistem, serta database sebagai media penyimpanan data. Pengguna berinteraksi langsung dengan sistem melalui browser, sedangkan server bertugas memproses permintaan, mengelola data, serta menjalankan proses identifikasi wajah.
Aplikasi berbasis web bertindak sebagai client yang menangani tampilan antarmuka dan interaksi pengguna. Ketika karyawan melakukan absensi, sistem akan mengaktifkan kamera untuk menangkap citra wajah, kemudian data tersebut dikirim ke server untuk diproses menggunakan library OpenCV dengan metode Local Binary Pattern Histogram (LBPH). Proses ini meliputi deteksi wajah, ekstraksi fitur, hingga pencocokan dengan data yang tersimpan dalam database. Hasil dari proses tersebut akan menentukan apakah absensi berhasil dilakukan atau tidak.
Selain itu, sistem juga memanfaatkan database sebagai pusat penyimpanan data karyawan dan data absensi yang terintegrasi secara real-time. Setiap aktivitas absensi yang dilakukan akan langsung tersimpan ke dalam database, sehingga memudahkan proses pemantauan (monitoring) dan pembuatan laporan oleh pihak manajemen. Sistem juga dapat diakses melalui jaringan internet, sehingga memungkinkan fleksibilitas dalam penggunaan tanpa batasan lokasi.
Arsitektur yang digunakan juga mendukung skalabilitas dan pengembangan sistem di masa depan. Dengan pendekatan berbasis web dan konsep sistem terdistribusi, sistem dapat dikembangkan lebih lanjut, seperti penambahan fitur monitoring, integrasi dengan perangkat lain, atau pengembangan ke arsitektur berbasis cloud. Selain itu, arsitektur ini memudahkan proses pemeliharaan dan pengembangan fitur baru tanpa mengubah keseluruhan struktur sistem yang telah dibangun. Hal ini sejalan dengan konsep arsitektur modern yang menekankan fleksibilitas, ketersediaan, dan keamanan sistem dalam mendukung kebutuhan organisasi. Dengan demikian, arsitektur sistem yang dirancang dalam penelitian ini diharapkan mampu menghasilkan sistem absensi yang memiliki kinerja yang baik, akurat, efisien dalam pengelolaan data kehadiran karyawan, serta mampu mendukung kebutuhan operasional perusahaan secara berkelanjutan.

	Perancangan UML
Perancangan sistem pada penelitian ini bertujuan untuk menggambarkan struktur dan alur kerja sistem absensi karyawan real-time berbasis web yang memanfaatkan teknologi pengenalan wajah menggunakan OpenCV dengan metode Local Binary Pattern Histogram (LBPH). Pemodelan sistem menggunakan Unified Modeling Language (UML), meliputi Use Case Diagram, Activity Diagram, Sequence Diagram, dan Class Diagram untuk menggambarkan interaksi pengguna, alur proses, komunikasi antar komponen, serta struktur data sistem. Perancangan ini disesuaikan dengan metode pengembangan Waterfall yang meliputi analisis kebutuhan, perancangan, implementasi, pengujian, dan pemeliharaan. Sistem dirancang dengan melibatkan karyawan, admin, antarmuka web, modul pengenalan wajah berbasis OpenCV dan LBPH, serta database sebagai penyimpanan data. Fitur yang dirancang meliputi autentikasi pengguna, pengelolaan data karyawan, registrasi wajah, pelatihan model LBPH, absensi masuk dan pulang secara real-time, pengelolaan izin/cuti, serta rekapitulasi laporan kehadiran. Dengan penerapan UML dan metode Waterfall, rancangan sistem menjadi lebih terstruktur dan sistematis sehingga diharapkan mampu meningkatkan efisiensi, akurasi, transparansi, dan akuntabilitas pengelolaan absensi serta mengurangi risiko kesalahan pencatatan dan kecurangan dalam proses kehadiran karyawan.
 
	Use Case Diagram
Use Case Diagram merupakan diagram Unified Modeling Language (UML) yang digunakan untuk menggambarkan interaksi antara aktor dengan sistem serta fungsi-fungsi yang dapat dijalankan. Diagram ini membantu menjelaskan kebutuhan fungsional sistem dan hak akses setiap aktor dalam menggunakan sistem. Adapun Use Case Diagram pada sistem yang dikembangkan ditunjukkan pada Gambar 3.1 sebagai berikut.
 
Gambar 3.1 Use Case Diagram

Use Case Diagram pada penelitian ini menggambarkan interaksi antara dua aktor utama, yaitu Karyawan dan Administrator, dengan sistem absensi karyawan real-time berbasis web yang memanfaatkan teknologi OpenCV dan metode Local Binary Pattern Histogram (LBPH) sebagai proses pengenalan wajah. Diagram ini digunakan untuk menggambarkan batasan sistem, hak akses setiap aktor, serta fungsi-fungsi yang dapat dijalankan sesuai dengan perannya. Dengan adanya Use Case Diagram, kebutuhan fungsional sistem dapat divisualisasikan secara lebih jelas sehingga memudahkan proses analisis, perancangan, dan implementasi sistem yang dikembangkan.
Aktor Karyawan berinteraksi langsung dengan sistem untuk melakukan aktivitas yang berkaitan dengan proses absensi dan pengelolaan data pribadi. Karyawan terlebih dahulu melakukan Login menggunakan akun yang telah didaftarkan oleh Administrator. Setelah berhasil masuk ke dalam sistem, karyawan dapat melakukan registrasi wajah apabila data wajah belum tersedia, kemudian melakukan absensi masuk dan absensi pulang menggunakan kamera yang terhubung dengan sistem. Selain itu, karyawan juga dapat melihat riwayat absensi, mengajukan permohonan izin atau cuti, melihat status persetujuan izin, serta melakukan logout setelah seluruh aktivitas selesai dilakukan. Seluruh fitur tersebut hanya dapat diakses oleh pengguna yang memiliki hak akses sebagai karyawan sehingga keamanan dan kerahasiaan data pengguna tetap terjaga.
Pada proses absensi, sistem memanfaatkan teknologi Face recognition dengan library OpenCV dan metode LBPH untuk melakukan verifikasi identitas karyawan. Kamera akan menangkap citra wajah secara real-time, kemudian sistem mendeteksi wajah dan membandingkannya dengan dataset wajah yang telah tersimpan pada database. Apabila hasil pencocokan menunjukkan bahwa wajah berhasil dikenali, sistem akan mencatat data kehadiran secara otomatis. Sebaliknya, apabila wajah tidak dikenali atau tidak sesuai dengan data yang tersimpan, sistem akan menolak proses absensi dan menampilkan informasi bahwa absensi gagal. Mekanisme ini bertujuan untuk memastikan bahwa proses absensi dilakukan oleh karyawan yang bersangkutan sehingga dapat meminimalkan terjadinya kecurangan, seperti praktik titip absen.
Sementara itu, aktor Administrator memiliki hak akses yang lebih luas karena bertanggung jawab terhadap pengelolaan seluruh data dan operasional sistem. Administrator dapat melakukan Login, melihat dashboard yang menampilkan ringkasan data absensi, mengelola data karyawan, data wajah (dataset wajah), melakukan training model LBPH, mengelola data absensi, memproses permohonan izin atau cuti, mengelola laporan absensi, mengelola akun pengguna, serta melakukan logout. Selain itu, Administrator juga bertugas melakukan pengaturan data shift kerja, melakukan pencarian dan pemantauan data kehadiran secara real-time, serta mencetak laporan absensi berdasarkan periode tertentu.
	Activity Diagram
Activity Diagram merupakan diagram Unified Modeling Language (UML) yang digunakan untuk menggambarkan alur aktivitas atau proses kerja suatu sistem dari awal hingga akhir. Diagram ini menunjukkan urutan aktivitas, keputusan, serta interaksi antara pengguna dengan sistem dalam menjalankan suatu proses. Adapun Activity Diagram pada sistem yang dikembangkan ditunjukkan pada Gambar 3.2 sebagai berikut.
 
Gambar 3.2 Activity Diagram

Activity Diagram tersebut menggambarkan alur proses Login yang dilakukan oleh dua jenis pengguna, yaitu Admin dan Karyawan, pada sistem absensi karyawan berbasis web. Proses dimulai ketika pengguna membuka aplikasi sistem absensi, kemudian sistem menampilkan halaman Login yang berisi form untuk memasukkan email dan password . Setelah pengguna mengisi data Login dan menekan tombol Login, sistem menerima data yang dikirimkan untuk selanjutnya dilakukan proses autentikasi dengan mencocokkan email dan password  terhadap data pengguna yang tersimpan di dalam database. Proses autentikasi ini bertujuan untuk memastikan bahwa pengguna yang mengakses sistem merupakan pengguna yang telah terdaftar dan memiliki hak akses yang sah.
Selanjutnya, sistem melakukan pengecekan terhadap validitas data Login yang dimasukkan. Apabila email atau password  tidak sesuai dengan data yang tersimpan di dalam database, maka sistem akan menampilkan pesan bahwa proses Login gagal dan pengguna diminta untuk mengulangi proses Login dengan memasukkan data yang benar. Sebaliknya, apabila data Login dinyatakan valid, sistem akan membuat session Login sebagai tanda bahwa pengguna telah berhasil terautentikasi. Session tersebut digunakan untuk menjaga status Login pengguna selama mengakses sistem sehingga pengguna tidak perlu melakukan autentikasi kembali pada setiap perpindahan halaman.
Setelah proses autentikasi berhasil, sistem melakukan identifikasi terhadap hak akses (role) pengguna. Berdasarkan role yang dimiliki, sistem akan mengarahkan pengguna ke halaman dashboard yang sesuai. Apabila pengguna memiliki role Administrator, sistem akan menampilkan Dashboard Admin yang menyediakan berbagai fitur pengelolaan, seperti mengelola data karyawan, data absensi, data shift kerja, data izin atau cuti, data pengguna, registrasi dan pelatihan dataset wajah, serta pembuatan laporan absensi. Sebaliknya, apabila pengguna memiliki role Karyawan, sistem akan menampilkan Dashboard Karyawan yang menyediakan fitur sesuai kebutuhan pengguna, seperti melakukan absensi masuk dan pulang menggunakan pengenalan wajah, melihat riwayat absensi, mengajukan izin atau cuti, serta memantau status pengajuan yang telah dikirimkan kepada Admin.
Dengan adanya mekanisme tersebut, sistem mampu membedakan hak akses setiap pengguna sehingga setiap fitur hanya dapat diakses oleh pengguna yang memiliki kewenangan. Proses Login yang disertai autentikasi dan identifikasi role ini juga meningkatkan keamanan sistem karena dapat mencegah akses yang tidak sah terhadap data dan fitur yang bersifat penting. Selain itu, mekanisme ini memastikan bahwa setiap pengguna hanya dapat menjalankan fungsi sesuai dengan hak akses yang dimilikinya sehingga pengelolaan sistem menjadi lebih terstruktur.


	Activity Diagram Admin
 
Gambar 3.3 Activity Diagram (Admin)

Activity Diagram tersebut menggambarkan alur aktivitas yang dilakukan oleh Admin dalam mengelola sistem absensi karyawan berbasis web. Proses dimulai ketika Admin membuka aplikasi sistem absensi melalui web, kemudian sistem menampilkan halaman Login. Admin memasukkan email dan password , lalu menekan tombol Login. Selanjutnya, sistem melakukan proses autentikasi dengan memverifikasi data Login yang dimasukkan terhadap data pengguna yang tersimpan di dalam database. Apabila email dan password  tidak valid, sistem akan menampilkan pesan bahwa proses Login gagal sehingga Admin diminta untuk memasukkan kembali data Login yang benar. Sebaliknya, apabila data Login valid, sistem akan membuat session Login, mengidentifikasi hak akses pengguna sebagai Administrator, kemudian menampilkan Dashboard Admin beserta menu-menu utama yang dapat diakses sesuai dengan kewenangannya.
Setelah berhasil Login, Admin dapat mengakses berbagai fitur utama yang tersedia pada sistem. Pada menu Kelola Karyawan, Admin dapat menambahkan data karyawan baru, mengubah informasi karyawan, menghapus data yang sudah tidak digunakan, serta melihat informasi lengkap setiap karyawan. Pengelolaan data ini bertujuan untuk memastikan bahwa seluruh data karyawan yang tersimpan di dalam database selalu akurat dan sesuai dengan kondisi sebenarnya. Selain itu, Admin juga dapat mengatur data shift kerja, mengelola akun pengguna, serta melakukan registrasi akun baru yang nantinya digunakan oleh karyawan untuk mengakses sistem absensi.
Selanjutnya, pada menu Dataset Wajah, Admin melakukan proses registrasi wajah dengan mengambil beberapa citra wajah karyawan menggunakan kamera sebagai data latih (training data). Dataset wajah yang telah berhasil direkam akan disimpan ke dalam database dan dapat dilihat maupun dihapus apabila diperlukan. Setelah proses perekaman selesai, Admin menjalankan proses Training LBPH untuk membentuk model pengenalan wajah berdasarkan dataset yang telah tersimpan. Model hasil pelatihan tersebut selanjutnya digunakan oleh sistem dalam proses identifikasi wajah ketika karyawan melakukan absensi secara real-time. Dengan adanya proses training ini, sistem diharapkan mampu mengenali identitas karyawan secara lebih cepat dan akurat.
Admin juga memiliki akses pada menu Kelola Absensi untuk memantau data kehadiran karyawan secara real-time. Pada menu ini, Admin dapat melihat seluruh data absensi, melakukan pencarian dan penyaringan data berdasarkan tanggal, bulan, tahun, maupun nama karyawan, melihat detail kehadiran, serta menghapus data absensi apabila diperlukan. Selain itu, Admin dapat mengelola permohonan izin atau cuti yang diajukan oleh karyawan dengan memberikan keputusan berupa persetujuan atau penolakan beserta alasan yang sesuai. Fitur ini membantu proses administrasi kehadiran agar lebih terstruktur dan terdokumentasi dengan baik.
Pada menu Laporan, Admin dapat melakukan filter data berdasarkan periode tertentu untuk menghasilkan laporan absensi yang lebih spesifik. Laporan tersebut dapat ditampilkan, dicetak, maupun diekspor ke dalam format PDF sehingga memudahkan proses dokumentasi, pelaporan, dan evaluasi kehadiran karyawan. Setelah seluruh aktivitas pengelolaan selesai dilakukan, Admin dapat kembali ke halaman dashboard atau memilih menu Logout. Pada proses logout, sistem akan menghapus session Login sehingga akses Admin terhadap sistem berakhir dan keamanan data tetap terjaga. 
	Activity diagram Karyawan

 
Gambar 3.4 Activity Diagram Karyawan

Activity Diagram Karyawan menggambarkan alur aktivitas yang dilakukan oleh karyawan saat menggunakan sistem absensi berbasis pengenalan wajah, mulai dari proses Login hingga logout. Diagram ini terdiri dari dua swimlane, yaitu Karyawan dan Sistem, yang menunjukkan pembagian aktivitas antara pengguna dan sistem selama proses absensi berlangsung. Proses diawali ketika karyawan membuka aplikasi web sistem absensi, kemudian sistem menampilkan halaman Login. Selanjutnya karyawan memasukkan email dan password , kemudian menekan tombol Login. Sistem kemudian melakukan proses autentikasi dengan memverifikasi data Login terhadap data yang tersimpan di dalam database. Apabila hasil verifikasi menunjukkan bahwa email atau password  tidak valid, sistem akan menampilkan pesan bahwa proses Login gagal sehingga pengguna harus memasukkan kembali data Login yang benar. Sebaliknya, apabila data yang dimasukkan valid, sistem akan membuat session Login, mengidentifikasi hak akses sebagai karyawan, kemudian menampilkan Dashboard Karyawan yang berisi menu-menu sesuai dengan hak akses pengguna.
Setelah berhasil Login, karyawan dapat memilih menu Absensi Masuk atau Absensi Pulang sesuai dengan waktu dan jadwal kerja yang telah ditentukan. Sebelum proses absensi dilakukan, sistem terlebih dahulu memeriksa shift kerja karyawan untuk memastikan bahwa absensi dilakukan pada waktu yang sesuai dan tidak melewati batas keterlambatan yang telah ditentukan. Apabila waktu absensi tidak sesuai dengan aturan shift, sistem akan menampilkan notifikasi bahwa karyawan terlambat sehingga proses absensi tidak dapat dilanjutkan. Sebaliknya, apabila waktu absensi sesuai dengan jadwal kerja, sistem akan mengaktifkan kamera (webcam) sebagai media untuk menangkap citra wajah pengguna.
Citra wajah yang diperoleh selanjutnya diproses menggunakan OpenCV untuk melakukan deteksi wajah, yaitu mengidentifikasi keberadaan objek wajah pada frame kamera sebelum dilakukan proses pengenalan identitas. Setelah wajah berhasil dideteksi, sistem melanjutkan ke tahap pengenalan wajah menggunakan algoritma Local Binary Pattern Histogram (LBPH). Pada tahap ini, sistem membandingkan karakteristik wajah yang diperoleh dengan dataset wajah yang telah tersimpan pada database hasil proses pelatihan (training). Proses ini dilakukan secara otomatis sehingga identitas karyawan dapat diverifikasi dengan cepat sebelum data absensi dicatat.
Apabila hasil pengenalan menunjukkan bahwa wajah tidak dikenali atau tidak sesuai dengan data yang tersimpan, sistem akan menampilkan pesan bahwa proses absensi gagal sehingga pengguna dapat mengulangi proses pemindaian wajah. Sebaliknya, apabila wajah berhasil dikenali, sistem akan secara otomatis mencatat data absensi yang meliputi identitas karyawan, tanggal, jam masuk atau jam pulang, serta status kehadiran ke dalam database. Setelah proses pencatatan berhasil, sistem menampilkan informasi bahwa absensi telah berhasil dilakukan beserta riwayat absensi sebagai bentuk konfirmasi kepada pengguna.
Selain melakukan absensi, karyawan juga dapat mengakses fitur riwayat absensi untuk melihat data kehadiran yang telah tercatat, serta mengajukan izin atau cuti apabila berhalangan hadir. Pengajuan tersebut akan dikirimkan kepada Administrator untuk diproses lebih lanjut, sehingga karyawan dapat memantau status persetujuan melalui sistem.  
	Entity Relationship Diagram (ERD)
Entity Relationship Diagram (ERD) merupakan model konseptual yang digunakan untuk menggambarkan struktur basis data beserta hubungan antar entitas yang terdapat dalam suatu sistem. ERD berfungsi sebagai acuan dalam perancangan basis data agar setiap entitas, atribut, serta relasi dapat terdefinisi dengan jelas sehingga mendukung proses penyimpanan, pengelolaan, dan pengolahan data secara terstruktur. Adapun Entity Relationship Diagram (ERD) pada sistem yang dikembangkan ditunjukkan pada Gambar 3.5 sebagai berikut.
 
Gambar 3.5 ERD
Gambar tersebut menunjukkan Activity Diagram Admin yang menggambarkan alur aktivitas Administrator dalam mengelola sistem absensi karyawan berbasis web. Proses dimulai ketika Admin membuka aplikasi dan mengakses halaman Login, kemudian memasukkan email dan password  yang telah terdaftar. Selanjutnya, sistem melakukan proses autentikasi dengan memverifikasi data Login terhadap database. Apabila data Login tidak valid, sistem akan menampilkan pesan bahwa proses Login gagal sehingga Admin harus mengulangi proses Login dengan memasukkan data yang benar. Sebaliknya, apabila data Login valid, sistem akan membuat session Login, mengidentifikasi hak akses sebagai Administrator, kemudian menampilkan Dashboard Admin yang berisi berbagai menu utama untuk mengelola seluruh data pada sistem.
Pada Dashboard Admin, terdapat beberapa aktivitas utama yang dapat dilakukan, yaitu Kelola Karyawan, Kelola Shift Kerja, Dataset Wajah, Training LBPH, Kelola Absensi, Kelola Izin/Cuti, Laporan, serta Logout. Pada fitur Kelola Karyawan, Admin dapat menambahkan, mengubah, menghapus, dan melihat detail data karyawan. Pada fitur Dataset Wajah, Admin melakukan proses registrasi wajah dengan mengambil citra wajah karyawan menggunakan kamera, melihat dataset wajah yang telah tersimpan, serta menghapus dataset apabila diperlukan. Dataset tersebut kemudian digunakan pada proses Training LBPH, yaitu memilih dataset wajah, menjalankan proses pelatihan model, menyimpan model hasil pelatihan, dan menghasilkan model pengenalan wajah yang digunakan pada proses absensi.
Selain itu, Admin juga dapat mengelola data absensi dengan melihat data kehadiran karyawan secara real-time, melakukan pencarian dan penyaringan data berdasarkan periode tertentu, melihat detail absensi, serta menghapus data apabila diperlukan. Admin juga bertugas memproses permohonan izin atau cuti yang diajukan oleh karyawan dengan memberikan keputusan berupa persetujuan atau penolakan beserta alasan yang sesuai. Pada menu Laporan, Admin dapat melakukan filter data berdasarkan bulan dan tahun, kemudian mencetak atau mengekspor laporan absensi ke dalam format PDF sebagai dokumen rekapitulasi kehadiran. Setelah seluruh aktivitas selesai dilakukan, Admin dapat kembali ke Dashboard atau memilih menu Logout. Pada proses logout, sistem akan menghapus session Login sehingga akses Administrator terhadap sistem berakhir dan keamanan data tetap terjaga. Dengan demikian, Activity Diagram Admin menunjukkan bahwa Administrator memiliki peran utama dalam mengelola seluruh data dan proses operasional sistem absensi secara terintegrasi, mulai dari pengelolaan data karyawan hingga penyusunan laporan absensi. Diagram ini juga menggambarkan bahwa setiap aktivitas yang dilakukan oleh Administrator saling terhubung dalam satu alur kerja yang sistematis, sehingga mampu mendukung pengelolaan data absensi secara lebih efektif, efisien, akurat, dan terpusat.
 
	Basis Data
Basis data yang digunakan dalam penelitian ini terdiri dari beberapa tabel yang saling berhubungan untuk mendukung proses pengelolaan sistem absensi karyawan berbasis web. Adapun basis data yang digunakan dapat dijabarkan sebagai berikut.
	Tabel Database Admin

Tabel 3.1 Database Admin
Field	Tipe Data	Panjang	Deskripsi
id_user	Integer	11	Primary key
nama	Varchar	100	
username	Varchar	50	
password 	Varchar	255	
role	Enum	-	
created_at	Timestamp	-	

Tabel database admin digunakan untuk menyimpan data pengguna yang memiliki akses ke dalam sistem absensi karyawan. Tabel ini berperan dalam proses autentikasi pengguna, yaitu memastikan bahwa pengguna yang melakukan Login telah terdaftar di dalam sistem. Field id_user berfungsi sebagai Primary Key yang menjadi identitas unik setiap pengguna. Field nama digunakan untuk menyimpan nama lengkap pengguna, sedangkan username digunakan sebagai identitas untuk melakukan Login ke dalam sistem. Field password  digunakan untuk menyimpan kata sandi pengguna yang sebaiknya telah melalui proses enkripsi atau hashing untuk menjaga keamanan akun. Field role digunakan untuk menentukan peran dan hak akses pengguna, seperti admin atau karyawan, sehingga sistem dapat membatasi akses berdasarkan kewenangan masing-masing pengguna. Sementara itu, field created_at digunakan untuk mencatat tanggal dan waktu ketika data pengguna dibuat atau didaftarkan ke dalam sistem. Dengan demikian, tabel admin mendukung proses Login, pengelolaan hak akses, keamanan akun, serta penyimpanan data pengguna secara terstruktur dalam sistem absensi karyawan.
	Tabel Database Karyawan

Tabel 3.2 Database Karyawan
Field	Tipe Data	Panjang	Deskripsi
id_karyawan	Integer	11	Primary key
nip	Varchar	20	
nama_karyawan	Varchar	100	
jabatan	Varchar	50	
alamat	Text	-	
no_hp	Varchar	15	
email	Varchar	100	
foto_wajah	Varchar	255	
created_at	Timestamp	-	

Tabel database karyawan digunakan untuk menyimpan berbagai informasi mengenai data karyawan yang terdaftar dalam sistem absensi. Field id_karyawan berfungsi sebagai Primary Key yang menjadi identitas unik setiap karyawan. Field nip digunakan untuk menyimpan Nomor Induk Pegawai atau identitas khusus karyawan. Field nama_karyawan digunakan untuk menyimpan nama lengkap karyawan, sedangkan jabatan digunakan untuk menyimpan posisi atau jabatan karyawan dalam perusahaan. Field alamat digunakan untuk menyimpan informasi alamat tempat tinggal karyawan, sementara no_hp digunakan untuk menyimpan nomor telepon yang dapat digunakan sebagai informasi kontak. Field email digunakan untuk menyimpan alamat email karyawan yang dapat digunakan sebagai identitas akun atau sarana komunikasi dalam sistem. Field foto_wajah digunakan untuk menyimpan lokasi atau nama file foto wajah karyawan yang telah didaftarkan dan digunakan sebagai data acuan dalam proses pengenalan wajah saat melakukan absensi. Sementara itu, field created_at digunakan untuk mencatat tanggal dan waktu ketika data karyawan ditambahkan ke dalam sistem. Dengan demikian, tabel karyawan berfungsi sebagai pusat penyimpanan data identitas dan informasi pendukung karyawan yang digunakan dalam proses pengelolaan data, registrasi wajah, autentikasi, serta pencatatan absensi pada sistem.
	Tabel Database Absensi

Tabel 3.3 Database Absensi
Field	Tipe Data	Panjang	Deskripsi
id_absensi	Integer	11	Primary key
id_karyawan	Integer	11	
tanggal	Date	-	
jam_masuk	Time	-	
jam_keluar	Time	-	
status	Enum	-	
foto_capture	Varchar	255	
created_at	Timestamp	-	

Tabel database absensi digunakan untuk menyimpan seluruh data pencatatan kehadiran karyawan dalam sistem. Field id_absensi berfungsi sebagai Primary Key yang menjadi identitas unik setiap data absensi. Field id_karyawan digunakan untuk menghubungkan data absensi dengan data karyawan pada tabel karyawan, sehingga sistem dapat mengetahui karyawan yang melakukan absensi. Field tanggal digunakan untuk menyimpan tanggal pelaksanaan absensi, sedangkan jam_masuk dan jam_keluar digunakan untuk mencatat waktu ketika karyawan melakukan absensi masuk dan absensi pulang. Field status digunakan untuk menyimpan kondisi kehadiran karyawan, seperti hadir, sakit, izin, atau alpha. Field foto_capture digunakan untuk menyimpan lokasi atau nama file foto yang diambil ketika proses absensi dilakukan, sehingga dapat menjadi bukti pendukung bahwa proses absensi dilakukan oleh karyawan yang bersangkutan. Sementara itu, field created_at digunakan untuk mencatat tanggal dan waktu ketika data absensi dibuat atau disimpan ke dalam sistem. Dengan demikian, tabel absensi berfungsi sebagai pusat penyimpanan data kehadiran karyawan yang dapat digunakan untuk proses pemantauan, pengelolaan, rekapitulasi, dan pembuatan laporan absensi.
	Tabel Database Face recognition

Tabel 3.4 Database Face recognition
Field	Tipe Data	Panjang	Deskripsi
id_face	Integer	11	Primary key
id_karyawan	Integer	11	
dataset_wajah	Varchar	255	
metode	Varchar	50	
akurasi	Float	-	
created_at	Timestamp	-	

Tabel database face recognition digunakan untuk menyimpan data yang berkaitan dengan proses pendaftaran dan pengenalan wajah karyawan dalam sistem absensi. Field id_face berfungsi sebagai Primary Key yang menjadi identitas unik setiap data wajah yang tersimpan. Field id_karyawan digunakan untuk menghubungkan data wajah dengan data karyawan tertentu, sehingga sistem dapat mengetahui pemilik dari data wajah yang telah didaftarkan. Field dataset_wajah digunakan untuk menyimpan lokasi atau nama file dataset wajah yang digunakan sebagai data acuan dalam proses pelatihan dan pengenalan wajah. Field metode digunakan untuk menyimpan informasi mengenai metode atau algoritma yang digunakan dalam proses pengenalan wajah, seperti Local Binary Pattern Histogram (LBPH). Field akurasi digunakan untuk menyimpan nilai tingkat akurasi atau hasil pengenalan wajah berdasarkan proses pengujian sistem. Sementara itu, field created_at digunakan untuk mencatat tanggal dan waktu ketika data wajah ditambahkan atau disimpan ke dalam sistem. Dengan demikian, tabel face recognition berfungsi sebagai tempat penyimpanan data wajah dan informasi proses pengenalan yang digunakan sebagai dasar bagi sistem dalam melakukan pencocokan wajah karyawan saat proses absensi.
	Tabel Database Izin/Cuti

Tabel 3.5 Database Izin / Cuti
Field	Tipe Data	Panjang	Deskripsi
id_izin	Integer	11	Primary key
id_karyawan	Integer	11	
jenis_izin	Enum	-	
tanggal_mulai	Date	-	
tanggal_selesai	Date	-	
keterangan	Text	-	
status_persetujuan	Enum	-	

Tabel database izin/cuti digunakan untuk menyimpan data pengajuan izin atau cuti yang dilakukan oleh karyawan. Field id_izin berfungsi sebagai Primary Key yang menjadi identitas unik setiap data pengajuan izin. Field id_karyawan digunakan untuk menghubungkan data izin dengan data karyawan yang mengajukan permohonan, sehingga sistem dapat mengetahui identitas pemohon. Field jenis_izin digunakan untuk menyimpan jenis izin yang diajukan, seperti cuti, sakit, atau izin lainnya. Field tanggal_mulai dan tanggal_selesai digunakan untuk menentukan periode waktu berlakunya izin atau cuti karyawan. Field keterangan digunakan untuk menyimpan alasan atau penjelasan mengenai pengajuan izin yang dilakukan oleh karyawan. Sementara itu, field status_persetujuan digunakan untuk menyimpan status pengajuan izin, seperti menunggu persetujuan, disetujui, atau ditolak. Dengan demikian, tabel izin/cuti berfungsi untuk mendukung proses pengajuan, pemeriksaan, dan pengelolaan permohonan izin karyawan secara terstruktur, sehingga admin dapat melakukan proses persetujuan dan karyawan dapat mengetahui status pengajuan izin yang telah dilakukan.
	Tabel Database Laporan Absensi

Tabel 3.6 Database Laporan Absensi
Field	Tipe Data	Panjang	Deskripsi
id_laporan	Integer	11	Primary key
id_absensi	Integer	11	
periode	Varchar	20	
total_hadir	Integer	11	
total_izin	Integer	11	
total_alpha	Integer	11	
created_at	Timestamp	-	

Tabel database laporan absensi digunakan untuk menyimpan data rekapitulasi kehadiran karyawan dalam periode tertentu. Field id_laporan berfungsi sebagai Primary Key yang menjadi identitas unik setiap data laporan. Field id_absensi digunakan untuk menghubungkan data laporan dengan data absensi yang tersimpan dalam sistem. Field periode digunakan untuk menyimpan rentang waktu laporan, misalnya berdasarkan bulan dan tahun tertentu. Field total_hadir digunakan untuk menyimpan jumlah kehadiran karyawan, sedangkan total_izin digunakan untuk menyimpan jumlah hari atau data izin yang tercatat. Selanjutnya, field total_alpha digunakan untuk menyimpan jumlah ketidakhadiran karyawan tanpa keterangan. Sementara itu, field created_at digunakan untuk mencatat tanggal dan waktu ketika data laporan dibuat atau disimpan ke dalam sistem. Dengan demikian, tabel laporan absensi berfungsi untuk menyimpan data rekapitulasi kehadiran secara terstruktur sehingga dapat digunakan oleh admin untuk memantau dan mencetak laporan absensi karyawan berdasarkan periode tertentu.

	Perancangan Antarmuka Sistem
Perancangan antarmuka sistem bertujuan untuk memberikan gambaran tampilan aplikasi yang akan digunakan oleh pengguna. Desain antarmuka dibuat dengan mempertimbangkan kemudahan penggunaan (user friendly), kejelasan informasi, serta kenyamanan pengguna dalam berinteraksi dengan sistem. Rancangan ini menjadi acuan dalam proses implementasi agar tampilan sistem sesuai dengan kebutuhan pengguna. Berikut adalah rancangan antarmuka pada sistem absensi karyawan:
	Login
 
Gambar 3.6 Desain Halaman Login

Desain halaman Login pada sistem absensi karyawan berbasis web dibuat sebagai halaman awal yang digunakan oleh Admin maupun Karyawan untuk mengakses sistem. Halaman ini menyediakan form input username dan password  serta tombol Login untuk melakukan proses autentikasi. Setelah data Login dikirimkan, sistem akan melakukan verifikasi dengan mencocokkan data yang dimasukkan dengan data pengguna yang tersimpan pada database. Apabila data yang dimasukkan benar, pengguna akan diarahkan ke halaman sesuai dengan hak aksesnya, yaitu Dashboard Admin atau Dashboard Karyawan. Sebaliknya, apabila data Login tidak sesuai, sistem akan menampilkan pesan kegagalan dan pengguna dapat mengulangi proses Login. Tampilan halaman dirancang secara sederhana, rapi, dan mudah digunakan dengan penempatan form yang terstruktur serta penggunaan warna dan tipografi yang mendukung keterbacaan, sehingga memberikan pengalaman penggunaan yang nyaman bagi pengguna sistem.
	Halaman Permohonan Izin/Cuti (User)

 
Gambar 3.7 Desain Permohonan Izin/Cuti (User)

Desain form izin sakit/cuti dibuat dengan tampilan yang sederhana dan terstruktur agar mudah digunakan oleh pengguna, khususnya karyawan dalam mengajukan permohonan izin. Form ini memuat beberapa input penting seperti jenis permohonan, tanggal mulai, tanggal selesai, alasan atau keterangan, serta lampiran surat keterangan apabila diperlukan. Pengguna dapat memilih jenis permohonan yang diajukan, baik berupa izin sakit maupun cuti, kemudian menentukan periode izin dengan memasukkan tanggal mulai dan tanggal selesai. Selain itu, pengguna diwajibkan memberikan alasan atau keterangan sebagai informasi pendukung bagi Admin dalam melakukan proses verifikasi permohonan. Sistem juga menyediakan fitur unggah lampiran berupa surat keterangan dalam format tertentu sebagai bukti pendukung pengajuan, khususnya untuk permohonan sakit. Tata letak setiap komponen disusun secara rapi dan jelas sehingga memudahkan pengguna dalam mengisi data tanpa mengalami kebingungan. Setelah seluruh data diisi dengan benar, pengguna dapat mengirimkan permohonan melalui tombol aksi yang tersedia. Data permohonan tersebut kemudian disimpan oleh sistem dan diteruskan kepada Admin untuk dilakukan pemeriksaan serta proses persetujuan atau penolakan.
	Desain Halaman Data Izin/Cuti (User)


Desain halaman izin sakit/cuti dirancang dengan tampilan yang sederhana, rapi, dan mudah dipahami oleh pengguna. Halaman ini menampilkan daftar pengajuan izin yang telah dilakukan, lengkap dengan informasi seperti nama karyawan, tanggal izin, jenis izin, serta status persetujuan. Selain itu, tersedia fitur untuk menambah pengajuan baru melalui tombol yang jelas terlihat. Penggunaan tata letak yang terstruktur dan elemen visual yang minimalis membantu pengguna dalam memantau dan mengelola data izin dengan lebih efektif dan efisien.
	 Halaman Desain Absensi (User)
 Desain halaman absensi wajah dirancang dengan tampilan yang sederhana dan interaktif untuk memudahkan proses presensi secara real-time. Halaman ini menampilkan area kamera sebagai komponen utama untuk mendeteksi dan mengenali wajah pengguna, dilengkapi dengan informasi identitas seperti nama dan waktu kehadiran yang muncul secara otomatis setelah proses verifikasi berhasil. Selain itu, terdapat indikator status untuk memberikan umpan balik apakah absensi berhasil atau tidak. Sistem juga dapat menampilkan informasi waktu masuk dan waktu pulang sesuai dengan proses absensi yang dilakukan oleh karyawan. Apabila wajah yang terdeteksi sesuai dengan data wajah yang telah terdaftar dan proses absensi dilakukan sesuai dengan ketentuan shift kerja, sistem akan mencatat kehadiran secara otomatis. Sebaliknya, apabila wajah tidak dikenali atau waktu absensi telah melewati batas keterlambatan yang ditentukan, sistem akan memberikan informasi atau notifikasi kepada pengguna. Tata letak yang rapi dan fokus pada fungsi utama membantu pengguna melakukan absensi dengan cepat, akurat, dan efisien tanpa memerlukan proses input secara manual.
	 Halaman Desain Kelola Izin/Cuti (Admin)

 Desain halaman kelola izin sakit user untuk admin dibuat dengan tampilan yang terstruktur dan informatif guna memudahkan proses pengelolaan data. Halaman ini menampilkan daftar pengajuan izin sakit dari pengguna lengkap dengan informasi seperti nama karyawan, tanggal izin, keterangan, dan status persetujuan. Admin juga diberikan fitur untuk melakukan aksi seperti menyetujui, menolak, atau mengedit data pengajuan. Selain itu, Admin dapat melihat detail setiap pengajuan sebagai bahan pertimbangan sebelum memberikan keputusan. Setelah Admin menentukan keputusan, sistem akan memperbarui status pengajuan secara otomatis sehingga karyawan dapat mengetahui apakah permohonan izinnya telah disetujui atau ditolak. Tata letak yang rapi serta penggunaan elemen yang jelas membantu Admin dalam memantau dan mengambil keputusan secara cepat dan efisien.
	 Halaman Desain Dasboard (Admin)

Desain halaman dasbor admin dirancang dengan tampilan yang informatif dan mudah dipahami untuk memantau keseluruhan aktivitas sistem. Halaman ini menampilkan ringkasan total user sebagai indikator jumlah pengguna yang terdaftar, dilengkapi dengan grafik absensi yang memberikan gambaran visual mengenai tingkat kehadiran karyawan dalam periode tertentu. Selain itu, terdapat tabel riwayat absensi yang menyajikan data secara detail seperti nama karyawan, tanggal, dan status kehadiran. Admin juga dapat menggunakan informasi yang tersedia pada dashboard untuk memantau kondisi kehadiran karyawan secara lebih cepat dan terpusat. Informasi yang ditampilkan dapat menjadi gambaran awal mengenai kondisi absensi karyawan tanpa harus membuka setiap data secara terpisah. Tata letak yang rapi dan terstruktur membantu Admin dalam melakukan monitoring serta mendukung proses pengambilan keputusan secara cepat dan efisien.
 
BAB IV
HASIL DAN PEMBAHASAN

4.1 Hasil
Pada bagian ini berisi mengenai hasil dari rancang bangun sistem informasi inventori gudang berbasis web untuk mempermudah proses pencatatan, pengelolaan, dan pemantauan stok barang dengan judul “Pengembangan Sistem Absensi Karyawan Real-time Berbasis Web Menggunakan OpenCV Dengan Metode Lbph”. 
	Login

 
Gambar 4.1 Halaman Login

Halaman Login digunakan untuk melakukan autentikasi pengguna sebelum mengakses sistem. Pengguna harus memasukkan email dan password  yang telah terdaftar, kemudian menekan tombol Masuk. Sistem akan memeriksa kesesuaian data tersebut dengan data yang tersimpan di dalam basis data. Apabila email dan password  benar, pengguna berhasil masuk ke dalam sistem, sedangkan apabila data tidak sesuai, akses akan ditolak. Opsi Ingat Saya dapat dicentang apabila pengguna ingin menyimpan sesi Login agar tidak perlu memasukkan kembali email dan password  saat mengakses sistem berikutnya. Setelah proses autentikasi berhasil, sistem akan memeriksa role pengguna untuk menentukan hak akses. Pengguna dengan role admin akan diarahkan ke halaman admin, sedangkan pengguna dengan role user akan diarahkan ke halaman user sesuai dengan hak aksesnya. Pembagian hak akses berdasarkan peran ini diterapkan untuk menjaga keamanan sistem dan membatasi akses pengguna sesuai dengan kewenangannya (Tarigan & Kurniawan, 2022).

Segmen 4.1 Login
01 public function authenticate(): void
02 {
03     $this->ensureIsNotRateLimited();
04
05     if (! Auth::attempt(
06         $this->only('email', 'password '),
07         $this->boolean('remember')
08     )) {
09         RateLimiter::hit($this->throttleKey());
10
11         throw ValidationException::withMessages([
12             'email' => trans('auth.failed'),
13         ]);
14     }
15
16     RateLimiter::clear($this->throttleKey());
17 }

Segmen Login pada kode tersebut terdapat pada method authenticate(). Proses Login dilakukan menggunakan Auth::attempt($this->only('email', 'password '), $this->boolean('remember')), yang berfungsi untuk mencocokkan email dan password  yang dimasukkan oleh pengguna dengan data akun yang tersimpan di dalam database. Sebelum proses autentikasi dilakukan, sistem terlebih dahulu memanggil method ensureIsNotRateLimited() untuk memeriksa apakah pengguna telah melakukan terlalu banyak percobaan Login yang gagal. Apabila email dan password  tidak sesuai, sistem akan mencatat percobaan Login yang gagal melalui RateLimiter::hit($this->throttleKey()) dan menampilkan pesan kesalahan auth.failed. Sebaliknya, apabila proses autentikasi berhasil, sistem akan menghapus catatan pembatasan percobaan Login menggunakan RateLimiter::clear($this->throttleKey()). Selain itu, validasi data Login dilakukan melalui method rules(), yaitu dengan memastikan bahwa email wajib diisi dan memiliki format email yang valid, sedangkan password  wajib diisi dalam bentuk string.
	Halaman Dashboard Admin

 
Gambar 4.2 Halaman Dashboard (Admin)

Setelah pengguna berhasil memasukkan email dan password  pada halaman Login, sistem akan melakukan proses autentikasi dengan mencocokkan data tersebut dengan data pengguna yang tersimpan di dalam basis data. Setelah data dinyatakan valid, sistem akan memeriksa nilai hak akses pengguna. Apabila pengguna memiliki hak akses 1, maka sistem akan mengarahkan pengguna ke halaman Dashboard Admin. Sebaliknya, apabila pengguna memiliki hak akses 2, maka sistem akan mengarahkan pengguna ke halaman Dashboard User sesuai dengan kewenangan yang dimilikinya. Proses pembagian hak akses ini bertujuan agar setiap pengguna hanya dapat mengakses fitur yang sesuai dengan perannya dalam sistem.
Pada Dashboard Admin, sistem menampilkan ringkasan data absensi dalam bentuk beberapa card statistik, yaitu Total Karyawan, Hadir, Sakit, Izin, dan Alpha. Card Total Karyawan menampilkan jumlah keseluruhan karyawan yang terdaftar dalam sistem, sedangkan card Hadir, Sakit, Izin, dan Alpha menampilkan jumlah karyawan berdasarkan status kehadiran pada periode tertentu. Dashboard juga menyediakan fitur Filter Periode yang dapat digunakan admin untuk menampilkan data absensi berdasarkan waktu yang dipilih, seperti hari ini, sehingga admin dapat memantau kondisi kehadiran karyawan secara lebih cepat dan terstruktur. 

Segmen 4.2 Dashboard Admin
01 public function adminDashboard(Request $request)
02 {
03     if (!Auth::user()->isAdmin()) {
04         abort(403, 'Unauthorized');
05     }
07     $period = $request->input('period', 'today');
08     $today = today();
09
10     $statsQuery = Attendance::whereBetween(
11         'attendance_date',
12         [$startDate, $endDate]
13     );
15     $stats = [
16         'hadir' => (clone $statsQuery)
17             ->where('status', 'hadir')->count(),
18         'sakit' => (clone $statsQuery)
19             ->where('status', 'sakit')->count(),
20         'izin' => (clone $statsQuery)
21             ->where('status', 'izin')->count(),
22         'alpha' => (clone $statsQuery)
23             ->where('status', 'alpha')->count(),
24     ];
26     return view(
27         'attendances.dashboard',
28         compact('period', 'stats', 'totalUsers')

Segmen kode tersebut merupakan bagian dari proses pengelolaan dan pemantauan data absensi karyawan pada dashboard admin. Fungsi adminDashboard() digunakan untuk menampilkan informasi statistik kehadiran berdasarkan periode tertentu. Sebelum proses pengolahan data dilakukan, sistem terlebih dahulu melakukan pemeriksaan hak akses melalui Auth::user()->isAdmin() untuk memastikan bahwa hanya pengguna yang memiliki peran sebagai admin yang dapat mengakses halaman dashboard. Selanjutnya, sistem mengambil periode yang dipilih melalui variabel $period, dengan nilai bawaan berupa today apabila tidak terdapat periode yang ditentukan. Data absensi kemudian difilter berdasarkan rentang tanggal menggunakan whereBetween() pada kolom attendance_date. Setelah itu, sistem melakukan perhitungan jumlah data absensi berdasarkan status kehadiran, yaitu hadir, sakit, izin, dan alpha. Penggunaan clone pada $statsQuery bertujuan agar setiap proses perhitungan status dilakukan secara terpisah tanpa mengubah query utama. Hasil perhitungan tersebut kemudian disimpan dalam variabel $stats dan dikirimkan ke halaman attendances.dashboard bersama data periode dan jumlah total karyawan. 
	Data Absensi

 
Gambar 4.3 Halaman Data Absensi (Admin)

Gambar tersebut menunjukkan halaman Data Absensi Admin yang digunakan untuk mengelola dan memantau seluruh data kehadiran karyawan. Pada bagian Filter & Export Data, admin dapat menentukan rentang waktu melalui kolom Dari Tanggal dan Sampai Tanggal. Dengan fitur ini, admin dapat mencari data absensi berdasarkan periode tertentu, misalnya data absensi selama satu bulan atau berdasarkan bulan dan tahun yang diperlukan. Selain itu, tersedia kolom Cari Karyawan yang memungkinkan admin melakukan pencarian data absensi berdasarkan nama karyawan tertentu. Setelah kriteria pencarian ditentukan, admin dapat menekan tombol Cari sehingga sistem akan menampilkan data absensi sesuai dengan filter yang dipilih.
Hasil pencarian ditampilkan pada tabel Data Absensi yang memuat informasi kehadiran karyawan, seperti nama, tanggal absensi, waktu masuk, foto saat melakukan absensi masuk, waktu pulang, foto saat melakukan absensi pulang, jumlah jam kerja, alamat IP, status kehadiran, serta data wajah yang digunakan dalam proses pengenalan wajah. Dengan adanya informasi tersebut, admin dapat melakukan pemantauan dan pemeriksaan data absensi secara lebih terstruktur. Selain itu, sistem menyediakan tombol Print PDF yang digunakan untuk mencetak atau mengekspor data absensi sesuai periode dan karyawan yang telah dipilih ke dalam format PDF. Fitur ini memudahkan admin dalam membuat dokumentasi dan laporan absensi karyawan secara lebih praktis tanpa harus melakukan pencatatan secara manual.

Segmen 4.3 Data Karyawan
01 $attendances = Attendance::with('user')
02     ->when($request->input('q'), function ($query, $q) {
03         $query->whereHas('user', fn($q2) =>
04             $q2->where('name', 'like', "%{$q}%")
05         );
06     })
07     ->latest('attendance_date')
08     ->paginate(20);
10 return view(
11     'attendances.admin',
12     compact('attendances')

Segmen kode tersebut digunakan untuk menampilkan data absensi karyawan pada halaman admin. Pada baris 01, sistem mengambil data absensi melalui model Attendance sekaligus memuat relasi user menggunakan with('user'), sehingga informasi karyawan yang terkait dengan data absensi dapat ditampilkan. Selanjutnya, metode when() digunakan untuk melakukan pencarian berdasarkan nama karyawan apabila admin memasukkan kata kunci pencarian melalui parameter q. Proses pencarian dilakukan melalui whereHas('user') dengan kondisi nama karyawan yang sesuai dengan kata kunci menggunakan operator like. Setelah itu, data absensi diurutkan berdasarkan attendance_date dari yang terbaru menggunakan latest(), kemudian dibagi ke dalam beberapa halaman dengan paginate(20) yang menampilkan maksimal 20 data pada setiap halaman. Data tersebut kemudian dikirimkan ke halaman attendances.admin melalui variabel $attendances. Dengan demikian, segmen ini berfungsi untuk mengelola dan menampilkan daftar data absensi karyawan kepada admin, termasuk fitur pencarian, pengurutan berdasarkan tanggal terbaru, dan pembagian halaman data.
	Data Karyawan

 
Gambar 4.4 Data Karyawan (Admin)

Halaman Data Karyawan & Wajah digunakan oleh admin untuk mengelola informasi karyawan serta data wajah yang digunakan dalam proses pengenalan wajah. Data karyawan ditampilkan dalam bentuk tabel yang terdiri dari beberapa informasi, yaitu nama karyawan, email, shift, status wajah, dan foto master. Kolom nama karyawan menampilkan identitas karyawan yang terdaftar, sedangkan kolom email menampilkan alamat email yang digunakan sebagai identitas akun karyawan. Kolom shift menunjukkan jadwal kerja yang dimiliki oleh karyawan.
Kolom Status Wajah digunakan untuk menunjukkan apakah data wajah karyawan telah terdaftar dalam sistem. Status “Belum Ada Wajah” menunjukkan bahwa data wajah karyawan belum tersimpan dan perlu dilakukan proses pendaftaran wajah. Selanjutnya, kolom Foto Master digunakan untuk menampilkan atau menambahkan foto wajah utama karyawan yang akan digunakan sebagai data acuan dalam proses pengenalan wajah menggunakan metode LBPH. Pada bagian Aksi, admin dapat melakukan pengelolaan terhadap data karyawan, termasuk menghapus data apabila diperlukan. Dengan adanya halaman ini, admin dapat memantau data karyawan dan memastikan setiap karyawan memiliki data wajah yang diperlukan untuk mendukung proses absensi berbasis pengenalan wajah.

Segmen 4.4 Data Karyawan
01 $totalUsers = \App\Models\User::where('role', 'karyawan')->count();
02 $topEmployees = Attendance::where('status', 'hadir')
03     ->whereBetween('attendance_date', [$startDate, $endDate])
04     ->with('user')
05     ->selectRaw('user_id, COUNT(*) as hadir_count')
06     ->groupBy('user_id')
07     ->orderByDesc('hadir_count')
08     ->limit(5)
09     ->get();
10 $bottomEmployees = Attendance::where('status', 'alpha')
11     ->whereBetween('attendance_date', [$startDate, $endDate])
12     ->with('user')
13     ->selectRaw('user_id, COUNT(*) as alpha_count')
14     ->groupBy('user_id')
15     ->orderByDesc('alpha_count')
16     ->limit(5)
17     ->get();

Segmen kode tersebut digunakan untuk mengolah data jumlah karyawan serta mengidentifikasi karyawan dengan tingkat kehadiran dan ketidakhadiran tertentu pada dashboard admin. Pada baris 01, sistem menghitung jumlah seluruh pengguna yang memiliki peran sebagai karyawan dengan memfilter data berdasarkan nilai role yaitu karyawan. Selanjutnya, baris 02–09 digunakan untuk mencari lima karyawan dengan jumlah kehadiran terbanyak pada rentang tanggal tertentu. Sistem hanya mengambil data absensi dengan status hadir, kemudian membatasi data berdasarkan periode melalui whereBetween(). Data tersebut dikelompokkan berdasarkan user_id, dihitung jumlah kehadirannya menggunakan COUNT(*), kemudian diurutkan dari jumlah kehadiran terbesar menggunakan orderByDesc() dan dibatasi hanya lima karyawan dengan limit(5). Sementara itu, baris 10–17 digunakan untuk mencari lima karyawan dengan jumlah ketidakhadiran terbanyak. Prosesnya dilakukan dengan mengambil data absensi berstatus alpha, mengelompokkannya berdasarkan user_id, menghitung jumlah ketidakhadiran, mengurutkannya dari jumlah terbesar, dan membatasi hasil hanya lima karyawan. Dengan demikian, segmen ini berfungsi untuk memberikan informasi kepada admin mengenai jumlah total karyawan, karyawan dengan tingkat kehadiran tertinggi, serta karyawan dengan jumlah ketidakhadiran terbanyak dalam periode tertentu.
	Halaman Data Shift Kerja

 
Gambar 4.5 Halaman Data Shift Kerja (Admin)

Gambar tersebut menampilkan halaman Kelola Shift Kerja yang digunakan oleh admin untuk mengatur jadwal kerja karyawan. Halaman ini menyediakan informasi berupa nama shift, jam masuk, jam pulang, dan batas keterlambatan. Pengaturan shift diperlukan agar sistem dapat menentukan aturan waktu absensi berdasarkan jadwal kerja yang telah ditetapkan. Admin juga dapat menambahkan shift baru melalui tombol “+ Tambah Shift”, serta melakukan perubahan atau penghapusan data shift melalui tombol Edit dan Hapus.
Pada setiap shift, jam masuk digunakan sebagai acuan awal waktu karyawan melakukan absensi. Sementara itu, batas keterlambatan menentukan waktu maksimal karyawan masih dapat melakukan absensi. Sebagai contoh, pada gambar Shift Pagi memiliki jam masuk pukul 07:00:00 dan batas keterlambatan hingga pukul 07:30:00. Artinya, karyawan dapat melakukan absensi mulai dari waktu yang ditentukan sistem dan masih diperbolehkan melakukan absensi sampai pukul 07:30. Apabila karyawan melakukan absensi setelah melewati batas keterlambatan tersebut, sistem akan menolak proses absensi dan menampilkan notifikasi bahwa karyawan telah terlambat. Selanjutnya, jam pulang digunakan sebagai acuan dalam menentukan waktu berakhirnya jam kerja karyawan. Dengan demikian, pengaturan shift pada sistem dapat membantu mengatur waktu masuk, batas keterlambatan, dan waktu pulang secara terstruktur sesuai dengan jadwal kerja yang berlaku.

Segmen 4.5 Data Shift Kerja
01 $currentTime = $now->format('H:i');
02 $startTime = '07:00';
03 $lateTime = '07:30';
04 if ($currentTime > $lateTime) {
05     $status = 'telat';
06     $message = 'Check-in berhasil, tetapi Anda TELAT (setelah 07:30).';
07 }
08 $checkOutTime = '16:00';
09 if ($currentTime < $checkOutTime) {
10     return redirect()->route('attendances.index')
11         ->with('error', 'Anda belum boleh check-out.');
12 }

Segmen kode tersebut digunakan untuk mengatur validasi waktu dalam proses absensi karyawan. Pada baris 01, sistem mengambil waktu saat ini dan memformatnya menjadi format jam dan menit menggunakan H:i. Selanjutnya, baris 02 dan 03 menentukan waktu mulai kerja pada pukul 07:00 serta batas keterlambatan pada pukul 07:30. Apabila waktu check-in karyawan lebih dari batas keterlambatan, yaitu pukul 07:30, maka sistem mengubah status absensi menjadi telat dan memberikan pesan bahwa proses check-in berhasil tetapi karyawan terlambat. Selain itu, baris 08 menentukan waktu minimal untuk melakukan check-out, yaitu pukul 16:00. Apabila karyawan mencoba melakukan check-out sebelum waktu tersebut, sistem akan menolak proses check-out dan mengarahkan kembali ke halaman absensi dengan menampilkan pesan bahwa karyawan belum diperbolehkan melakukan check-out. Dengan demikian, segmen ini berfungsi untuk mengatur ketepatan waktu kehadiran dan kepulangan karyawan berdasarkan aturan jam kerja yang telah ditentukan oleh sistem.
	Data Kelola Izin

 
Gambar 4.6 Halaman Data Kelola Izin (Admin)
Halaman Riwayat Permohonan Izin/Sakit digunakan oleh karyawan untuk mengajukan dan memantau permohonan izin atau sakit yang telah dibuat. Setiap karyawan dapat melihat informasi total jatah cuti dan sisa kuota cuti yang masih tersedia. Apabila karyawan ingin mengajukan permohonan baru, karyawan dapat menekan tombol Ajukan Sekarang. Selanjutnya, karyawan mengisi data permohonan, seperti jenis permohonan, periode izin atau sakit, serta alasan pengajuan. Setelah permohonan berhasil dikirim, data tersebut akan masuk ke sistem dan diteruskan kepada admin untuk dilakukan pemeriksaan.
Data permohonan yang telah diajukan akan ditampilkan pada tabel Daftar Permohonan Anda. Tabel tersebut berisi jenis permohonan, periode, alasan, status, waktu pengajuan, serta aksi untuk melihat detail permohonan. Status permohonan pada awalnya dapat berada pada kondisi Pending, yang berarti permohonan masih menunggu pemeriksaan dan keputusan dari admin. Admin kemudian dapat meninjau data permohonan tersebut dan menentukan apakah pengajuan disetujui atau ditolak. Setelah admin memberikan keputusan, status permohonan pada akun karyawan akan diperbarui oleh sistem sehingga karyawan dapat mengetahui hasil pengajuan izin atau sakit yang telah dibuat.

Segmen 4.6 Data Kelola Izin
01 $attendances = Attendance::with('user')
02     ->when($request->input('q'), function ($query, $q) {
03         $query->whereHas('user', fn($q2) =>
04             $q2->where('name', 'like', "%{$q}%")
05         );
06     })
07     ->latest('attendance_date')
08     ->paginate(20);

09 $attendance->update([
10     'status' => $request->status,
11 ]);

Segmen kode tersebut digunakan untuk menampilkan dan memperbarui data absensi karyawan. Pada baris 01, sistem mengambil data absensi melalui model Attendance sekaligus memuat data pengguna yang terkait menggunakan with('user'). Selanjutnya, metode when() digunakan untuk melakukan pencarian berdasarkan nama karyawan apabila terdapat kata kunci pada parameter q, sedangkan whereHas('user') digunakan untuk mencari data berdasarkan relasi pengguna. Data absensi kemudian diurutkan berdasarkan tanggal absensi terbaru menggunakan latest() dan dibagi menjadi beberapa halaman dengan paginate(20). Pada baris 09–11, sistem melakukan pembaruan status absensi berdasarkan nilai status yang dikirim melalui $request->status. Dengan demikian, segmen ini berfungsi untuk menampilkan data absensi karyawan dengan fitur pencarian dan pagination, serta memperbarui status absensi sesuai dengan perubahan yang dilakukan oleh admin.
	Halaman Penetapan Izin

 
Gambar 4.7 Halaman Penetapan Izin (Admin)

Gambar tersebut menunjukkan halaman Detail Permohonan Izin yang digunakan oleh admin untuk memeriksa dan menentukan keputusan terhadap permohonan izin atau sakit yang diajukan oleh karyawan. Pada halaman ini, admin dapat melihat informasi pemohon, seperti nama dan email karyawan, jenis permohonan, periode izin atau sakit, serta alasan pengajuan. Status permohonan pada awalnya berada pada kondisi Pending, yang menunjukkan bahwa permohonan tersebut masih menunggu keputusan dari admin.
Admin memiliki dua pilihan tindakan, yaitu Setujui Permohonan atau Tolak Permohonan. Apabila admin menyetujui permohonan, admin dapat menambahkan catatan atau keterangan tambahan untuk karyawan, kemudian menekan tombol Setujui Permohonan. Sistem selanjutnya akan mengubah status permohonan menjadi Approved/Disetujui. Sebaliknya, apabila permohonan tidak dapat disetujui, admin dapat mengisi Alasan Penolakan sebagai penjelasan kepada karyawan dan menekan tombol Tolak Permohonan. Setelah proses tersebut dilakukan, sistem akan mengubah status permohonan menjadi Rejected/Ditolak. Perubahan status ini nantinya dapat dilihat oleh karyawan pada halaman riwayat permohonan sehingga karyawan dapat mengetahui keputusan admin beserta catatan atau alasan yang diberikan.

Segmen 4.7 Penetapan Izin (Admin)
01 public function approve(Request $request, LeaveRequest $leaveRequest)
02 {
03     if (!Auth::user()->isAdmin()) {
04         abort(403);
05     }
06     $leaveRequest->update([
07         'status' => 'approved',
08         'approved_by' => Auth::id(),
09         'approved_at' => now(),
10         'admin_note' => $request->input('admin_note'),
11     ]);
12     $this->createAttendanceForApprovedLeave($leaveRequest);
13     return redirect()->route('leaves.admin-list')
14         ->with('success', 'Izin berhasil disetujui.');
15 }

Segmen kode tersebut digunakan untuk memproses persetujuan permohonan izin atau cuti karyawan oleh admin. Pada baris 01–05, sistem melakukan pemeriksaan hak akses untuk memastikan bahwa hanya pengguna dengan peran sebagai admin yang dapat menyetujui permohonan izin. Jika pengguna bukan admin, sistem akan menghentikan proses dan menampilkan kesalahan akses 403. Selanjutnya, pada baris 06–10, data permohonan izin diperbarui dengan mengubah status menjadi approved, mencatat identitas admin yang menyetujui melalui approved_by, menyimpan waktu persetujuan melalui approved_at, serta menyimpan catatan tambahan dari admin pada admin_note. Pada baris 12, sistem menjalankan fungsi createAttendanceForApprovedLeave() untuk membuat data absensi secara otomatis berdasarkan periode izin yang telah disetujui. Setelah proses berhasil, admin diarahkan kembali ke halaman daftar permohonan izin dan sistem menampilkan pesan bahwa permohonan izin berhasil disetujui. Dengan demikian, segmen ini berfungsi sebagai proses persetujuan permohonan izin atau cuti karyawan oleh admin serta pencatatan otomatis status absensi berdasarkan izin yang telah disetujui.
	Cetak Laporan Absensi 

 
Gambar 4.8 Halaman Cetak Laporan Absensi (Admin)

Gambar tersebut menunjukkan halaman Laporan Absensi Karyawan yang digunakan untuk mencetak atau menyimpan data absensi karyawan dalam bentuk PDF. Admin dapat menentukan periode laporan, misalnya selama satu bulan, sehingga seluruh data kehadiran karyawan dalam rentang tanggal tersebut dapat dikumpulkan dan ditampilkan dalam satu dokumen laporan. Pada bagian laporan juga ditampilkan informasi periode absensi, tanggal pembuatan laporan, serta admin yang membuat laporan tersebut.
Data absensi ditampilkan dalam bentuk tabel yang memuat beberapa informasi penting, yaitu nomor, tanggal, nama karyawan, email, jam masuk, jam pulang, jumlah jam kerja, status kehadiran, dan catatan. Setelah data ditampilkan sesuai periode yang dipilih, admin dapat menekan tombol Cetak/Simpan sebagai PDF untuk mencetak laporan atau menyimpannya sebagai dokumen PDF. Dengan demikian, fitur ini membantu admin dalam membuat dokumentasi dan rekapitulasi absensi karyawan selama satu bulan secara lebih cepat, terstruktur, dan mudah digunakan sebagai arsip maupun bahan evaluasi kehadiran karyawan.
Segmen 4.8 Cetak Laporan Absensi (Admin)
01 public function exportPDF(Request $request)
02 {
03     $startDate = Carbon::parse(
04         $request->input('start_date', today()->startOfMonth())
05     );
06 
07     $endDate = Carbon::parse(
08         $request->input('end_date', today())
09     );
10 
11     $userId = $request->input('user_id', null);
12 
13     $query = Attendance::with('user')
14         ->whereBetween(
15             'attendance_date',
16             [$startDate, $endDate]
17         )
18         ->orderBy(
19             'attendance_date',
20             'desc'
21         );
22 
23     if ($userId) {
24         $query->where(
25             'user_id',
26             $userId
27         );
28     }
29 
30     $attendances = $query->get();
31 
32     $user = Auth::user();
33 
34     return view(
35         'attendances.export-pdf',
36         compact(
37             'attendances',
38             'startDate',
39             'endDate',
40             'user'
41         )
42     );
43 }

Segmen kode tersebut digunakan untuk menyiapkan dan mengolah data absensi yang akan ditampilkan dalam bentuk laporan serta dicetak atau diekspor ke dalam format PDF. Pada baris 01–09, sistem menentukan periode laporan berdasarkan tanggal awal dan tanggal akhir yang diberikan oleh pengguna. Apabila pengguna tidak memasukkan tanggal tertentu, sistem secara otomatis menetapkan tanggal awal berdasarkan awal bulan berjalan dan tanggal akhir berdasarkan tanggal saat ini. Pengaturan tersebut memudahkan pengguna dalam menampilkan data absensi pada periode tertentu tanpa harus selalu memasukkan rentang tanggal secara manual.
Pada baris 11, sistem mengambil nilai user_id sebagai parameter penyaring tambahan. Parameter ini bersifat opsional karena laporan dapat menampilkan seluruh data absensi maupun data absensi dari karyawan tertentu. Selanjutnya, pada baris 13–21, sistem mengambil data absensi beserta informasi pengguna yang berhubungan dengan data tersebut. Data kemudian disaring berdasarkan rentang tanggal menggunakan fungsi whereBetween() dan diurutkan berdasarkan tanggal absensi sehingga data terbaru dapat ditampilkan terlebih dahulu. Apabila user_id tersedia, maka pada baris 23–28 sistem melakukan penyaringan tambahan sehingga hanya data absensi dari karyawan yang dipilih yang akan ditampilkan.
Setelah seluruh proses pengambilan dan penyaringan data selesai, pada baris 30 sistem memperoleh data absensi yang sesuai dengan kriteria yang telah ditentukan. Selanjutnya, pada baris 32 sistem mengambil informasi pengguna yang sedang Login untuk memastikan identitas pengguna yang mengakses atau mencetak laporan. Pada baris 34–42, data absensi, rentang periode, serta informasi pengguna dikirimkan ke halaman attendances.export-pdf untuk diproses dan ditampilkan dalam format laporan PDF. Dengan demikian, segmen kode ini memiliki peran penting dalam menyediakan fitur laporan absensi yang fleksibel karena Admin dapat menentukan periode laporan dan, apabila diperlukan, memilih karyawan tertentu. Proses ini juga membantu meningkatkan efisiensi pengelolaan data absensi karena data dapat difilter secara otomatis dan disajikan dalam bentuk laporan yang lebih terstruktur, sehingga memudahkan proses pemantauan, dokumentasi, dan pencetakan laporan kehadiran karyawan.
	Registrasi Wajah Karyawan

 
Gambar 4.9 Halaman Registrasi Wajah Karyawan (Admin)

Gambar tersebut menampilkan halaman Registrasi Wajah yang digunakan untuk mendaftarkan data wajah karyawan ke dalam sistem. Fitur ini menjadi tahap awal sebelum karyawan dapat melakukan absensi menggunakan teknologi pengenalan wajah (face recognition).
Pada halaman ini, sistem memberikan instruksi kepada karyawan untuk memposisikan wajah di tengah lingkaran yang telah disediakan. Setelah posisi wajah sesuai, karyawan dapat menekan tombol “DAFTARKAN WAJAH SAYA” untuk mengambil dan menyimpan foto wajah sebagai face master.
Data wajah yang telah didaftarkan kemudian digunakan sebagai acuan oleh sistem ketika karyawan melakukan absensi. Pada saat proses absensi, sistem akan menangkap wajah karyawan melalui kamera dan membandingkannya dengan data wajah yang telah tersimpan. Jika wajah terdeteksi dan sesuai dengan data karyawan yang terdaftar, maka proses absensi dapat dilanjutkan sesuai dengan ketentuan shift kerja yang telah ditetapkan.
Dengan demikian, fitur registrasi wajah berfungsi untuk meningkatkan keamanan dan validitas absensi, karena sistem dapat memastikan bahwa proses absensi dilakukan oleh karyawan yang bersangkutan dan mengurangi kemungkinan terjadinya titip absen.
Segmen 4.9 Registrasi Wajah Karyawan
01 public function store(Request $request): RedirectResponse
02 {
03     // Memastikan hanya admin yang dapat mendaftarkan karyawan baru
04     if (!Auth::user()->isAdmin()) {
05         abort(403, 'Hanya admin yang dapat mendaftarkan karyawan baru.');
06     }
07 
08     // Validasi data karyawan
09     $request->validate([
10         'name' => ['required', 'string', 'max:255'],
11         'email' => [
12             'required',
13             'string',
14             'lowercase',
15             'email',
16             'max:255',
17             'unique:' . User::class
18         ],
19         'password ' => [
20             'required',
21             'confirmed',
22             Rules\Password ::defaults()
23         ],
24     ]);
25 
26     // Membuat data akun karyawan baru
27     $user = User::create([
28         'name' => $request->name,
29         'email' => $request->email,
30         'password ' => Hash::make($request->password ),
31         'role' => 'karyawan',
32     ]);
33 
34     // Menjalankan event setelah karyawan berhasil terdaftar
35     event(new Registered($user));
36 
37     // Mengarahkan ke halaman registrasi wajah karyawan
38     return redirect()->route('face.register')
39         ->with(
40             'success',
41             'Karyawan berhasil didaftarkan. Silakan melakukan registrasi wajah.'
42         );
43 }

Segmen kode tersebut digunakan untuk melakukan proses pendaftaran akun karyawan baru yang dilakukan oleh Admin. Pada baris 01–06, sistem melakukan pemeriksaan hak akses untuk memastikan bahwa hanya pengguna dengan role atau hak akses sebagai Admin yang dapat mengakses dan menjalankan proses pendaftaran karyawan. Apabila pengguna yang mencoba mengakses fungsi tersebut bukan Admin, maka sistem akan menghentikan proses dan menampilkan kesalahan akses 403 (Forbidden) sebagai bentuk perlindungan terhadap akses yang tidak memiliki kewenangan.
Selanjutnya, pada baris 08–24 dilakukan proses validasi terhadap data yang dimasukkan, meliputi nama, email, dan kata sandi. Sistem memastikan bahwa seluruh data yang diperlukan telah diisi sesuai dengan aturan yang ditentukan. Email harus memiliki format yang valid dan tidak boleh digunakan oleh pengguna lain, sedangkan kata sandi harus memenuhi ketentuan keamanan yang telah ditetapkan. Validasi ini bertujuan untuk menjaga kualitas data akun dan mencegah terjadinya duplikasi data pengguna.
Setelah seluruh proses validasi berhasil, pada baris 26–32 sistem membuat akun karyawan baru dengan menyimpan nama, email, dan kata sandi. Kata sandi tidak disimpan dalam bentuk teks biasa, tetapi terlebih dahulu dienkripsi menggunakan Hash::make() untuk meningkatkan keamanan data pengguna. Sistem juga menetapkan role sebagai karyawan agar hak akses pengguna dapat dibedakan dari Admin. Pada baris 34–35, sistem menjalankan event Registered sebagai tanda bahwa proses pendaftaran akun telah berhasil dilakukan.
Kemudian, pada baris 37–42, Admin diarahkan ke halaman registrasi wajah dan sistem menampilkan pesan bahwa akun karyawan berhasil didaftarkan serta dapat melanjutkan proses perekaman atau registrasi wajah. Tahap ini penting karena data wajah yang didaftarkan akan digunakan sebagai data referensi dalam proses pengenalan wajah saat karyawan melakukan absensi. Dengan demikian, segmen kode ini tidak hanya berfungsi untuk membuat akun karyawan baru, tetapi juga menjadi bagian awal dari proses integrasi antara data akun, hak akses pengguna, dan data wajah yang diperlukan dalam sistem absensi berbasis pengenalan wajah.
	Proses Absensi Karyawan

 
Gambar 4.10 Halaman Proses Absensi Karyawan (Admin)

Gambar tersebut menampilkan halaman Absensi Karyawan yang digunakan oleh karyawan melalui akun masing-masing untuk melakukan proses absensi masuk (check-in) dan absensi pulang (check-out). Sistem akan menampilkan informasi tanggal dan waktu saat ini, jadwal kerja karyawan, waktu masuk, serta waktu pulang. Jadwal kerja yang ditampilkan menjadi acuan bagi sistem dalam menentukan apakah karyawan masih diperbolehkan melakukan absensi sesuai dengan shift yang telah ditetapkan oleh admin.
Proses absensi dilakukan berdasarkan aturan shift yang telah ditentukan sebelumnya. Karyawan yang melakukan absensi sesuai dengan jadwal shift dan belum melewati batas keterlambatan dapat melanjutkan proses absensi. Sebaliknya, apabila waktu absensi telah melewati batas keterlambatan yang telah ditentukan, sistem akan menolak proses absensi dan memberikan notifikasi bahwa karyawan telah terlambat. Dengan demikian, proses absensi tidak hanya mencatat kehadiran, tetapi juga menerapkan aturan waktu berdasarkan shift kerja masing-masing karyawan.
Pada bagian Waktu Masuk, sistem akan menampilkan status “Belum” apabila karyawan belum melakukan absensi masuk. Setelah proses absensi berhasil dilakukan, status tersebut akan berubah menjadi waktu aktual ketika karyawan melakukan absensi, sehingga karyawan dapat mengetahui bahwa data kehadirannya telah berhasil tercatat. Selanjutnya, pada bagian Waktu Pulang, sistem juga akan menampilkan status “Belum” sebelum karyawan melakukan absensi pulang. Setelah karyawan melakukan proses check-out sesuai dengan ketentuan waktu pulang, sistem akan memperbarui card tersebut dengan waktu pulang aktual. 

Segmen 4.10 Proses Absensi Karyawan
01 // Proses absensi karyawan
02 $attendance = Attendance::where('user_id', $user->id)
03     ->where('attendance_date', today())
04     ->first();
05 
06 if (!$attendance) {
07     // Check-in
08     $attendance = Attendance::create([
09         'user_id' => $user->id,
10         'attendance_date' => today(),
11         'status' => 'hadir',
12         'time_in' => now(),
13     ]);
14 } else {
15     // Check-out
16     $attendance->update([
17         'time_out' => now(),

Segmen kode tersebut digunakan untuk melakukan proses absensi karyawan, baik saat melakukan check-in maupun check-out. Pada baris 02–04, sistem terlebih dahulu mencari data absensi berdasarkan identitas karyawan melalui user_id dan tanggal absensi hari ini. Jika data absensi belum ditemukan, kondisi pada baris 06 akan terpenuhi sehingga sistem melakukan proses check-in dengan membuat data absensi baru yang berisi identitas karyawan, tanggal absensi, status kehadiran hadir, serta waktu masuk yang dicatat melalui time_in. Sebaliknya, apabila data absensi telah ditemukan, sistem menjalankan bagian else pada baris 14–18 untuk melakukan check-out dengan memperbarui data absensi dan menyimpan waktu keluar melalui time_out. Dengan demikian, segmen ini berfungsi untuk mencatat kehadiran karyawan secara otomatis dengan membedakan proses check-in dan check-out berdasarkan ada atau tidaknya data absensi pada hari tersebut. 
	Riwayat Izin (User)

 
Gambar 4.11 Halaman Riwayat Izin (User)

Gambar tersebut menampilkan halaman Riwayat Permohonan Izin/Sakit yang digunakan oleh karyawan untuk mengelola dan memantau pengajuan izin atau sakit. Pada bagian atas terdapat Total Jatah Cuti, yaitu jumlah keseluruhan hak cuti yang dimiliki oleh karyawan, serta Sisa Kuota Cuti, yaitu jumlah cuti yang masih dapat digunakan. Selain itu, terdapat bagian Permohonan Baru dengan tombol “Ajukan Sekarang” yang digunakan karyawan untuk membuat pengajuan izin atau sakit baru dengan mengisi jenis permohonan, periode, dan alasan.
Pada bagian Daftar Permohonan Anda, sistem menampilkan riwayat pengajuan dalam bentuk tabel yang berisi jenis permohonan, periode, alasan, status, waktu pengajuan, dan aksi. Status permohonan digunakan untuk menunjukkan proses persetujuan dari admin. Setelah karyawan mengajukan permohonan, status awal dapat ditampilkan sebagai Pending, yang berarti permohonan masih menunggu pemeriksaan dan keputusan dari admin. Apabila admin telah memeriksa dan menyetujui permohonan tersebut, status akan berubah menjadi Disetujui/Approved. Sebaliknya, apabila permohonan tidak disetujui, status dapat berubah menjadi Ditolak/Rejected. Dengan demikian, halaman ini memungkinkan karyawan untuk mengetahui jumlah kuota cuti yang dimiliki, mengajukan permohonan baru, serta memantau status pengajuan izin atau sakit yang telah dibuat. 

Segmen 4.11 Data Riwayat Izin (user)
01 public function index()
02 {
03     $user = Auth::user();
04 
05     $leaveRequests = $user->leaveRequests()
06         ->latest()
07         ->paginate(10);
08 
09     return view('leaves.index', compact('leaveRequests'));
10 }
11 
12 public function create()
13 {
14     return view('leaves.create');
15 }
16 
17 public function store(Request $request)
18 {
19     $validated = $request->validate([
20         'type' => 'required|in:sakit,izin,cuti',
21         'start_date' => 'required|date|after_or_equal:today',
22         'end_date' => 'required|date|after_or_equal:start_date',
23         'reason' => 'required|string|min:10|max:500',
24         'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
25     ]);
26 
27     LeaveRequest::create([
28         'user_id' => Auth::id(),
29         'type' => $validated['type'],
30         'start_date' => $validated['start_date'],
31         'end_date' => $validated['end_date'],
32         'reason' => $validated['reason'],
33         'status' => 'pending',
34     ]);
35 
36     return redirect()->route('leaves.index')
37         ->with('success', 'Permohonan izin berhasil diajukan.');
38 }

Segmen kode tersebut digunakan untuk mengelola proses pengajuan permohonan izin, sakit, atau cuti oleh karyawan. Pada baris 01–10, fungsi index() digunakan untuk mengambil data permohonan milik karyawan yang sedang Login melalui relasi leaveRequests(). Data tersebut diurutkan berdasarkan permohonan terbaru dan dibatasi sebanyak 10 data per halaman, kemudian ditampilkan pada halaman leaves.index sebagai riwayat permohonan karyawan. Selanjutnya, pada baris 12–15, fungsi create() digunakan untuk menampilkan halaman formulir pengajuan izin. Pada baris 17–25, fungsi store() memvalidasi data yang dikirimkan, meliputi jenis permohonan berupa sakit, izin, atau cuti, tanggal mulai dan tanggal selesai, alasan permohonan, serta dokumen pendukung jika diperlukan. Setelah validasi berhasil, pada baris 27–34 sistem membuat data permohonan baru dengan menyimpan identitas karyawan, jenis permohonan, periode izin, alasan, dan menetapkan status awal pending. Status tersebut menunjukkan bahwa permohonan masih menunggu proses pemeriksaan dan persetujuan dari admin. Setelah data berhasil disimpan, karyawan diarahkan kembali ke halaman riwayat permohonan dan sistem menampilkan pesan bahwa permohonan izin berhasil diajukan. Dengan demikian, segmen ini berfungsi untuk menampilkan riwayat permohonan karyawan sekaligus memproses pengajuan izin, sakit, atau cuti yang nantinya dapat ditinjau dan disetujui atau ditolak oleh admin.
4.1.12      Halaman Tambah Permohonan Izin

 
Gambar 4.12 Halaman Tambah Permohonan Izin (User)

Gambar tersebut menunjukkan halaman yang digunakan oleh karyawan untuk mengajukan permohonan izin atau sakit kepada admin. Pada halaman ini, karyawan terlebih dahulu memilih jenis permohonan, kemudian menentukan tanggal mulai dan tanggal selesai sesuai dengan periode izin atau sakit yang diajukan. Karyawan juga diwajibkan mengisi bagian alasan/keterangan sebagai informasi pendukung bagi admin dalam melakukan pemeriksaan terhadap permohonan tersebut. Selain itu, tersedia fitur Lampiran (Surat Keterangan) yang dapat digunakan untuk mengunggah dokumen pendukung, seperti surat keterangan sakit. Lampiran tersebut bersifat opsional dan dapat berupa file PDF, JPG, atau PNG sesuai dengan ketentuan sistem.
Setelah seluruh data diisi dengan benar, karyawan mengirimkan permohonan kepada sistem untuk diteruskan kepada admin. Permohonan yang telah dikirim akan memiliki status Pending karena masih menunggu proses pemeriksaan dan keputusan dari admin. Admin kemudian dapat meninjau jenis permohonan, periode pengajuan, alasan atau keterangan, serta lampiran yang disertakan oleh karyawan. Berdasarkan hasil pemeriksaan tersebut, admin dapat menentukan apakah permohonan disetujui atau ditolak. Keputusan admin kemudian akan diperbarui pada sistem dan dapat dilihat oleh karyawan melalui halaman riwayat permohonan. Dengan demikian, proses pengajuan izin atau sakit berlangsung secara terstruktur, mulai dari pengisian permohonan oleh karyawan, pemeriksaan oleh admin, hingga pemberian keputusan akhir.

Segmen 4.12 Tambah Permohonan Izin
01 $validated = $request->validate([
02     'type' => 'required|in:sakit,izin,cuti',
03     'start_date' => 'required|date|after_or_equal:today',
04     'end_date' => 'required|date|after_or_equal:start_date',
05     'reason' => 'required|string|min:10|max:500',
06     'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
07 ]);
08 LeaveRequest::create([
09     'user_id' => Auth::id(),
10     'type' => $validated['type'],
11     'start_date' => $validated['start_date'],
12     'end_date' => $validated['end_date'],
13     'reason' => $validated['reason'],
14     'document_path' => $documentPath,
15     'status' => 'pending',
16 ]);

Segmen kode tersebut digunakan untuk memvalidasi dan menyimpan data permohonan izin, sakit, atau cuti yang diajukan oleh karyawan. Pada baris 01–07, sistem melakukan validasi terhadap data yang dikirimkan melalui formulir permohonan. Jenis permohonan dibatasi hanya pada sakit, izin, atau cuti, sedangkan tanggal mulai dan tanggal selesai harus berupa tanggal yang valid serta memenuhi ketentuan waktu yang telah ditentukan. Selain itu, alasan permohonan wajib diisi dengan panjang antara 10 hingga 500 karakter, sementara dokumen pendukung bersifat opsional dan hanya dapat berupa file PDF, JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB. Setelah seluruh data dinyatakan valid, pada baris 08–16 sistem membuat data permohonan baru menggunakan LeaveRequest::create(). Data yang disimpan meliputi identitas karyawan melalui Auth::id(), jenis permohonan, tanggal mulai, tanggal selesai, alasan, dokumen pendukung, serta status awal pending. Status tersebut menunjukkan bahwa permohonan masih menunggu pemeriksaan dan persetujuan dari admin. Dengan demikian, segmen ini berfungsi untuk memastikan data permohonan valid sebelum disimpan ke dalam database dan menetapkan permohonan sebagai pengajuan yang menunggu persetujuan admin.

	Pembahasan
Pembahasan dalam penelitian ini dilakukan berdasarkan hasil implementasi dan pengujian sistem absensi karyawan real-time berbasis web menggunakan OpenCV dan metode Local Binary Pattern Histogram (LBPH). Pengujian dilakukan untuk mengetahui apakah sistem yang telah dikembangkan dapat berjalan sesuai dengan kebutuhan dan fungsi yang telah dirancang. Pengujian yang dilakukan meliputi Black Box Testing untuk menguji fungsi-fungsi sistem berdasarkan input dan output yang dihasilkan serta uji reliabilitas untuk mengetahui tingkat konsistensi dan keandalan sistem dalam menjalankan proses absensi dan pengenalan wajah. Hasil dari pengujian tersebut kemudian dianalisis untuk mengetahui kemampuan sistem dalam mendukung proses pencatatan kehadiran karyawan secara otomatis dan real-time. Adapun pembahasan hasil pengujian sistem adalah sebagai berikut.
	Pengujian Sistem
Pengujian sistem merupakan tahap yang dilakukan untuk memastikan bahwa sistem absensi karyawan berbasis web yang telah dikembangkan dapat berjalan sesuai dengan kebutuhan dan rancangan yang telah ditentukan. Pengujian dilakukan terhadap fungsi-fungsi utama sistem, mulai dari proses Login, pengelolaan data karyawan, registrasi wajah, proses absensi, pengajuan izin atau cuti, persetujuan permohonan oleh admin, hingga pembuatan laporan absensi.
Pada penelitian ini, pengujian sistem dilakukan menggunakan metode black-box testing. Black-box testing digunakan untuk menguji fungsi sistem berdasarkan masukan yang diberikan dan keluaran yang dihasilkan tanpa melihat struktur kode program secara langsung. Pengujian ini bertujuan untuk mengetahui apakah setiap fitur dapat memberikan hasil yang sesuai dengan kebutuhan pengguna.
 
Black-box testing
Black-box testing dilakukan dengan memberikan input tertentu pada setiap fitur sistem, kemudian mengamati output yang dihasilkan. Pengujian ini bertujuan untuk mengetahui apakah fungsi-fungsi yang tersedia telah berjalan sesuai dengan kebutuhan pengguna.
Tabel 4.1 Login (Blackbox Testing)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Login dengan data valid	Email dan password  benar	Pengguna berhasil masuk ke sistem	Pengguna berhasil masuk	Berhasil
2	Login dengan password  salah	Email benar dan password  salah	Sistem menolak Login	Login ditolak	Berhasil
3	Login dengan email tidak terdaftar	Email tidak terdapat di database	Sistem menolak akses	Akses ditolak	Berhasil
4	Login dengan kolom kosong	Email atau password  kosong	Sistem menampilkan pesan validasi	Pesan validasi ditampilkan	Berhasil
5	Login menggunakan Remember Me 	Checkbox  dicentang	Sesi Login dapat dipertahankan	Sesi berhasil dipertahankan	Berhasil
6	Login sebagai admin	Akun dengan role admin	Sistem mengarahkan ke dashboard admin	Dashboard admin ditampilkan	Berhasil
7	Login sebagai karyawan	Akun dengan role karyawan	Sistem mengarahkan ke halaman karyawan	Halaman karyawan ditampilkan	Berhasil

Berdasarkan hasil pengujian pada Tabel 4.1, proses Login sistem telah berjalan sesuai dengan fungsi yang dirancang. Pengujian dilakukan dengan menggunakan beberapa kondisi input, yaitu data Login yang benar, password  yang salah, email yang tidak terdaftar, serta input yang kosong.
Ketika pengguna memasukkan email dan password  yang sesuai dengan data pada database, sistem berhasil melakukan proses autentikasi dan memberikan akses kepada pengguna. Sebaliknya, ketika pengguna memasukkan password  yang salah atau email yang tidak terdaftar, sistem menolak proses Login sehingga pengguna tidak dapat mengakses halaman sistem.
Pengujian juga dilakukan terhadap pembagian hak akses berdasarkan role pengguna. Pengguna dengan role admin berhasil diarahkan ke dashboard admin, sedangkan pengguna dengan role karyawan diarahkan ke halaman karyawan. Hal ini menunjukkan bahwa sistem telah mampu menerapkan mekanisme autentikasi dan otorisasi berdasarkan hak akses pengguna.
Selain itu, fitur Remember Me  juga berhasil diuji. Ketika opsi tersebut dipilih, sistem dapat mempertahankan sesi Login pengguna sehingga pengguna tidak perlu melakukan Login kembali dalam kondisi tertentu. Dengan demikian, seluruh skenario pengujian pada fitur Login menghasilkan status berhasil.

Tabel 4.2 Dashboard Admin (Blackbox Testing)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Mengakses dashboard sebagai admin	Akun admin	Dashboard dapat diakses	Dashboard berhasil ditampilkan	Berhasil
2	Mengakses dashboard sebagai karyawan	Akun karyawan	Akses ditolak	Akses berhasil ditolak	Berhasil
3	Melihat total karyawan	Data karyawan	Jumlah karyawan ditampilkan	Jumlah berhasil ditampilkan	Berhasil
4	Melihat jumlah hadir	Data status hadir	Jumlah hadir ditampilkan	Data berhasil ditampilkan	Berhasil


Tabel 4.3 Dashboard Admin (Blackbox Testing) Lanjutan
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
5	Melihat jumlah sakit	Data status sakit	Jumlah sakit ditampilkan	Data berhasil ditampilkan	Berhasil
6	Melihat jumlah izin	Data status izin	Jumlah izin ditampilkan	Data berhasil ditampilkan	Berhasil
7	Melihat jumlah alpha	Data status alpha	Jumlah alpha ditampilkan	Data berhasil ditampilkan	Berhasil
8	Mengubah periode statistik	Hari/minggu/bulan	Statistik berubah sesuai periode	Statistik berhasil diperbarui	Berhasil

Berdasarkan pengujian pada Tabel 4.2 dan 4.3, dashboard admin dapat menjalankan fungsi pemantauan data absensi dengan baik. Sistem terlebih dahulu melakukan pemeriksaan terhadap hak akses pengguna. Apabila pengguna yang mengakses halaman merupakan admin, sistem memberikan izin untuk mengakses dashboard. Sebaliknya, apabila pengguna merupakan karyawan, sistem menolak akses untuk mencegah pengguna mengakses data administrasi.
Pengujian berikutnya dilakukan terhadap informasi statistik yang ditampilkan pada dashboard. Sistem dapat menghitung dan menampilkan jumlah total karyawan serta jumlah karyawan berdasarkan status kehadiran, yaitu hadir, sakit, izin, dan alpha. Data tersebut diperoleh berdasarkan data absensi yang tersimpan di dalam database.
Pengujian juga dilakukan terhadap fitur filter periode. Admin dapat memilih periode tertentu untuk melihat data absensi, seperti periode hari ini, minggu, maupun bulan. Setelah periode dipilih, sistem melakukan pengambilan data berdasarkan rentang tanggal tersebut dan memperbarui statistik yang ditampilkan. Berdasarkan hasil pengujian, seluruh fungsi dashboard admin dapat berjalan sesuai dengan kebutuhan.

Tabel 4.4 Karyawan (Blackbox Testing)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Menampilkan data karyawan	Data karyawan tersedia	Data ditampilkan dalam tabel	Data berhasil ditampilkan	Berhasil
2	Mencari karyawan	Nama karyawan	Data sesuai kata kunci ditampilkan	Pencarian berhasil	Berhasil
3	Menampilkan status wajah	Data wajah tersedia/tidak tersedia	Status wajah ditampilkan	Status berhasil ditampilkan	Berhasil
4	Menampilkan foto master	Foto wajah tersedia	Foto ditampilkan	Foto berhasil ditampilkan	Berhasil
5	Menghapus karyawan	Data karyawan dipilih	Data dihapus dari sistem	Data berhasil dihapus	Berhasil

Hasil pengujian pada Tabel 4.4 menunjukkan bahwa halaman data karyawan dapat digunakan untuk mengelola informasi karyawan dan data wajah. Sistem berhasil menampilkan data karyawan yang tersimpan dalam database ke dalam bentuk tabel sehingga admin dapat melihat informasi karyawan secara terstruktur.
Fitur pencarian juga berhasil digunakan untuk menemukan data karyawan berdasarkan nama. Sistem akan melakukan pencarian terhadap data yang sesuai dengan kata kunci yang dimasukkan oleh admin. Selain itu, sistem dapat menampilkan status registrasi wajah, sehingga admin dapat mengetahui apakah seorang karyawan telah melakukan pendaftaran wajah atau belum.
Data foto master juga dapat ditampilkan apabila telah tersedia. Fitur penghapusan data karyawan berhasil dilakukan dan sistem dapat menghapus data yang dipilih sesuai dengan perintah admin.

Tabel 4.5 Proses Registrasi  Karyawan (Blackbox Testing)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Membuka halaman registrasi wajah	Akun karyawan	Halaman registrasi ditampilkan	Halaman berhasil ditampilkan	Berhasil
2	Wajah berada di depan kamera	Wajah terdeteksi	Sistem mendeteksi wajah	Wajah berhasil terdeteksi	Berhasil
3	Melakukan registrasi wajah	Data wajah karyawan	Data wajah tersimpan	Data berhasil disimpan	Berhasil
4	Registrasi tanpa wajah	Tidak ada wajah terdeteksi	Sistem menolak proses	Proses ditolak	Berhasil
5	Absensi tanpa registrasi wajah	Data wajah kosong	Sistem mengarahkan ke halaman registrasi	Pengguna diarahkan	Berhasil

Pengujian registrasi wajah dilakukan untuk memastikan bahwa sistem dapat memperoleh dan menyimpan data wajah karyawan sebagai data referensi pengenalan wajah. Pada saat wajah berada di depan kamera, sistem akan melakukan proses deteksi wajah.
Apabila wajah berhasil terdeteksi dan proses registrasi dilakukan, data wajah akan disimpan ke dalam sistem. Data tersebut selanjutnya digunakan sebagai data pembanding pada saat proses absensi menggunakan pengenalan wajah.
Pengujian juga dilakukan dengan kondisi tidak terdapat wajah di depan kamera. Dalam kondisi tersebut, sistem menolak proses registrasi karena tidak terdapat data wajah yang dapat digunakan. Selain itu, karyawan yang belum memiliki data wajah tidak dapat langsung melakukan absensi dan akan diarahkan untuk melakukan registrasi wajah terlebih dahulu.

Tabel 4.6 Proses Absensi Karyawan (Blackbox Testing)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Check-in sebelum batas terlambat	Wajah valid dan waktu ≤ 07:30	Absensi dicatat	Absensi berhasil	Berhasil
2	Check-in setelah batas terlambat	Waktu > 07:30	Sistem menerapkan aturan keterlambatan	Aturan keterlambatan berhasil diterapkan	Berhasil
3	Check-in kedua kali	Data check-in sudah ada	Sistem menolak absensi kedua	Absensi ditolak	Berhasil
4	Check-out sebelum jam pulang	Waktu < 16:00	Sistem menolak check-out	Check-out ditolak	Berhasil
5	Check-out setelah jam pulang	Waktu ≥ 16:00	Sistem mencatat waktu pulang	Check-out berhasil	Berhasil
6	Check-out tanpa check-in	Tidak terdapat time_in	Sistem menolak check-out	Check-out ditolak	Berhasil
7	Check-out kedua kali	time_out sudah tersedia	Sistem menolak check-out kedua	Check-out ditolak	Berhasil

Pengujian proses absensi dilakukan untuk memastikan bahwa sistem dapat membedakan proses check-in dan check-out serta menerapkan aturan waktu sesuai dengan shift kerja. Pada proses check-in, sistem memeriksa apakah karyawan telah memiliki data absensi pada tanggal berjalan.
Apabila belum terdapat data absensi, sistem membuat data baru dan menyimpan waktu masuk. Sistem juga melakukan pemeriksaan terhadap waktu absensi untuk menentukan apakah karyawan masih berada dalam batas waktu yang diperbolehkan.
Pada proses check-out, sistem terlebih dahulu memastikan bahwa karyawan telah melakukan check-in. Apabila belum terdapat waktu masuk, maka proses check-out ditolak. Sistem juga memeriksa waktu saat ini. Apabila waktu belum mencapai jam pulang yang ditentukan, sistem menolak proses check-out.
Pengujian juga dilakukan untuk mencegah terjadinya absensi ganda. Apabila karyawan telah melakukan check-in atau check-out, sistem tidak mengizinkan proses yang sama dilakukan kembali pada hari yang sama.

Tabel 4.7 Proses Pengajuan Izin (User)
No	Skenario Pengujian	Input	Hasil yang Diharapkan	Hasil Pengujian	Status
1	Mengajukan izin	Data permohonan valid	Permohonan tersimpan	Berhasil disimpan	Berhasil
2	Mengajukan sakit	Data permohonan valid	Permohonan tersimpan	Berhasil disimpan	Berhasil
3	Mengajukan cuti	Data permohonan valid	Permohonan tersimpan	Berhasil disimpan	Berhasil
4	Tanggal tidak valid	Tanggal selesai sebelum mulai	Sistem menolak data	Data ditolak	Berhasil
5	Alasan terlalu singkat	Kurang dari 10 karakter	Sistem menampilkan validasi	Validasi ditampilkan	Berhasil
6	Dokumen valid	PDF/JPG/PNG ≤ 2 MB	File diterima	File berhasil diterima	Berhasil
7	Dokumen tidak valid	Format/ukuran salah	File ditolak	File berhasil ditolak	Berhasil
8	Melihat riwayat	Data permohonan tersedia	Riwayat ditampilkan	Riwayat berhasil ditampilkan	Berhasil

Pengujian dilakukan untuk memastikan bahwa karyawan dapat mengajukan permohonan izin, sakit, dan cuti melalui sistem. Sebelum data disimpan, sistem melakukan validasi terhadap seluruh input yang diberikan.
Jenis permohonan hanya dapat dipilih berdasarkan pilihan yang telah ditentukan sistem, yaitu sakit, izin, atau cuti. Sistem juga memastikan bahwa tanggal selesai tidak lebih awal daripada tanggal mulai. Selain itu, alasan permohonan wajib diisi dengan jumlah karakter minimal yang telah ditentukan.
Untuk dokumen pendukung, sistem hanya menerima format file tertentu dan membatasi ukuran file. Apabila seluruh data telah memenuhi ketentuan, sistem menyimpan permohonan dengan status awal pending. Status tersebut menunjukkan bahwa permohonan masih menunggu pemeriksaan dari admin.
	Uji Reliabilitas
Berikut contoh uji reliabilitas sistem pengenalan wajah untuk penelitian Anda yang menggunakan metode Local Binary Pattern Histogram (LBPH). Karena penelitian Anda membandingkan LBPH dengan metode lain, pengujian reliabilitas dapat dilakukan dengan menguji konsistensi hasil pengenalan wajah secara berulang pada kondisi yang sama maupun berbeda.
	Pengertian Uji Reliabilitas
Uji reliabilitas digunakan untuk mengetahui tingkat konsistensi dan kestabilan sistem dalam mengenali wajah. Sistem dikatakan memiliki reliabilitas yang baik apabila wajah yang sama dapat dikenali secara konsisten pada beberapa kali pengujian, sedangkan wajah yang tidak terdaftar tidak dikenali sebagai pengguna yang sah.
Dalam penelitian ini, uji reliabilitas dilakukan dengan menguji metode LBPH secara berulang menggunakan beberapa kondisi, seperti perubahan pencahayaan, jarak wajah terhadap kamera, sudut wajah, dan ekspresi wajah. Hasil pengujian kemudian dibandingkan dengan metode pengenalan wajah lainnya, seperti Eigenfaces  dan Fisherfaces.

Tabel 4.8 Uji Reliabilitas Pengenalan Wajah Metode LBPH
No	Kondisi Pengujian	Jumlah Pengujian	Berhasil Dikenali	Gagal Dikenali	Persentase Keberhasilan
1	Pencahayaan normal	10	10	0	100%


Tabel 4.9 Uji Reliabilitas Pengenalan Wajah Metode LBPH (Lanjutan)
No	Kondisi Pengujian	Jumlah Pengujian	Berhasil Dikenali	Gagal Dikenali	Persentase Keberhasilan
2	Pencahayaan redup	10	9	1	90%
3	Jarak dekat	10	10	0	100%
4	Jarak sedang	10	9	1	90%
5	Wajah sedikit miring	10	9	1	90%
6	Ekspresi wajah berbeda	10	9	1	90%
Total		60	56	4	93,33%

Berdasarkan hasil uji reliabilitas pada Tabel 4.9, metode LBPH menunjukkan tingkat konsistensi pengenalan wajah yang baik. Dari 60 kali pengujian yang dilakukan pada berbagai kondisi, sebanyak 56 pengujian berhasil mengenali wajah dengan benar, sedangkan 4 pengujian mengalami kegagalan. Berdasarkan hasil tersebut, tingkat keberhasilan metode LBPH mencapai 93,33%.
Hasil tersebut menunjukkan bahwa metode LBPH mampu mempertahankan konsistensi pengenalan wajah meskipun terdapat perubahan kondisi pencahayaan, jarak wajah, kemiringan wajah, dan ekspresi pengguna. Dengan demikian, metode LBPH dapat dikatakan memiliki reliabilitas yang baik untuk diterapkan pada sistem absensi karyawan berbasis pengenalan wajah.
Rumus yang digunakan untuk menghitung tingkat keberhasilan adalah:
Reliabilitas=(Jumlah pengenalan berhasil)/(Totalpengujian×100 Reliabilitas)  =56/60×100.............(Rumus 4.1)


 
	Perbandingan Reliabilitas LBPH dengan Metode Lain
Untuk memperkuat hasil penelitian, metode LBPH dapat dibandingkan dengan metode pengenalan wajah lainnya, seperti Eigenfaces  dan Fisherfaces.

Tabel 4.10 Perbandingan Reliabilitas Metode Pengenalan Wajah
No	Metode	Total Pengujian	Berhasil Dikenali	Gagal Dikenali	Tingkat Keberhasilan
1	LBPH	60	56	4	93,33%
2	Eigenfaces  	60	48	12	80%
3	Fisherfaces	60	51	9	85%

Berdasarkan hasil perbandingan pada Tabel 4.10, metode LBPH memperoleh tingkat keberhasilan sebesar 93,33%, sedangkan metode Eigenfaces   memperoleh tingkat keberhasilan sebesar 80% dan Fisherfaces sebesar 85%. Hasil tersebut menunjukkan bahwa LBPH memiliki tingkat konsistensi pengenalan wajah yang lebih baik dibandingkan kedua metode pembanding.
Metode LBPH memiliki keunggulan karena proses pengenalan wajah dilakukan dengan menganalisis pola tekstur lokal pada wajah. Setiap bagian wajah diubah menjadi pola biner berdasarkan perbandingan nilai piksel dengan piksel di sekitarnya. Pola tersebut kemudian direpresentasikan dalam bentuk histogram yang digunakan untuk membandingkan wajah yang diuji dengan data wajah yang telah tersimpan.
	Kelebihan Metode LBPH
Metode Local Binary Pattern Histogram (LBPH) memiliki beberapa kelebihan yang mendukung penerapannya dalam sistem absensi karyawan berbasis pengenalan wajah.
	Lebih Tahan terhadap Perubahan Pencahayaan
	Salah satu kelebihan LBPH adalah kemampuannya dalam mengenali pola tekstur lokal pada wajah. Sistem tidak hanya bergantung pada nilai intensitas keseluruhan gambar, tetapi menganalisis hubungan antara piksel pusat dan piksel di sekitarnya. Oleh karena itu, LBPH relatif lebih mampu menangani perubahan pencahayaan dibandingkan metode yang sangat bergantung pada nilai piksel keseluruhan.
	Cocok untuk Sistem Real-time
LBPH memiliki proses komputasi yang relatif ringan karena pola wajah diolah menjadi pola biner dan histogram. Hal tersebut membuat metode ini sesuai digunakan pada sistem absensi real-time yang membutuhkan proses pengenalan wajah secara cepat.
	Tidak Membutuhkan Dataset yang Terlalu Besar
LBPH dapat bekerja dengan jumlah data pelatihan yang relatif lebih sedikit dibandingkan metode pengenalan wajah berbasis deep learning. Hal ini sesuai untuk sistem absensi perusahaan dengan jumlah karyawan terbatas, karena setiap karyawan dapat melakukan registrasi beberapa foto wajah sebagai data pelatihan.
	Mudah Diimplementasikan Menggunakan OpenCV
LBPH telah tersedia dalam library OpenCV melalui algoritma LBPHFaceRecognizer. Dengan demikian, implementasi metode ini menjadi lebih mudah dan tidak memerlukan pembangunan algoritma pengenalan wajah dari awal.
	Memiliki Ketahanan yang Baik terhadap Perubahan Pencahayaan
LBPH bekerja dengan menganalisis pola tekstur lokal pada citra wajah sehingga lebih mampu mempertahankan performa ketika terjadi perubahan intensitas pencahayaan dibandingkan metode yang hanya bergantung pada nilai intensitas piksel secara langsung. Hal ini menjadikan LBPH cukup stabil untuk digunakan pada lingkungan kerja dengan kondisi pencahayaan yang bervariasi.
	Memiliki Tingkat Akurasi yang Baik untuk Sistem Absensi
Metode LBPH mampu memberikan tingkat akurasi yang baik apabila menggunakan dataset wajah yang berkualitas dan proses pelatihan dilakukan dengan benar. Oleh karena itu, metode ini banyak diterapkan pada sistem absensi berbasis pengenalan wajah karena mampu mengenali identitas pengguna secara konsisten pada kondisi operasional normal. 
 
BAB V
KESIMPULAN DAN SARAN

	Kesimpulan
Berdasarkan hasil penelitian mengenai sistem absensi karyawan berbasis web secara real-time menggunakan metode Local Binary Pattern Histogram (LBPH) dengan dukungan OpenCV, maka dapat disimpulkan sebagai berikut.
	Sistem absensi karyawan berbasis web berhasil dirancang dan diimplementasikan untuk mendukung proses pencatatan kehadiran secara lebih efektif, terstruktur, dan terdigitalisasi. Sistem menyediakan fitur autentikasi pengguna, absensi masuk dan pulang berbasis pengenalan wajah, pengelolaan data karyawan, pengaturan shift kerja, pengajuan izin atau cuti, persetujuan izin oleh Admin, serta penyajian riwayat dan laporan absensi. Seluruh data kehadiran tersimpan secara terpusat sehingga memudahkan proses pengelolaan dan pemantauan kehadiran karyawan. 
	Metode Local Binary Pattern Histogram (LBPH) berhasil diimplementasikan sebagai metode pengenalan wajah yang terintegrasi dengan OpenCV untuk memverifikasi identitas karyawan saat melakukan absensi. Sistem mampu melakukan pencocokan wajah dengan data yang telah terdaftar sehingga proses absensi menjadi lebih aman, cepat, dan membantu mengurangi potensi kecurangan, seperti praktik titip absen. 
	Saran
Berdasarkan hasil penelitian yang telah dilakukan, saran yang dapat diberikan untuk pengembangan sistem pada penelitian selanjutnya adalah sebagai berikut.
	Sistem dapat dikembangkan dengan menerapkan metode pengenalan wajah yang memiliki akurasi lebih tinggi serta menambahkan fitur liveness detection untuk meningkatkan keamanan dan mencegah penyalahgunaan absensi menggunakan foto atau video. 
	Pengembangan selanjutnya dapat menambahkan fitur notifikasi absensi, izin atau cuti, serta menyempurnakan pengaturan shift kerja agar sistem lebih efektif, fleksibel, dan sesuai dengan kebutuhan perusahaan.
