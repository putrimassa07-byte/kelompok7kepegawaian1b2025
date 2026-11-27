<?php
$semua_berita = [
    // KATEGORI 1: IT (5 Berita)
    ["id" => 1,  "kategori" => "IT", "judul" => "Perkembangan Infrastruktur Cloud Computing di Indonesia", "deskripsi" => "Pemanfaatan pusat data lokal semakin mempercepat layanan digital perusahaan nasional.", "gambar" => "berita_1.jpg",  "file" => "berita_1.php"],
    ["id" => 2,  "kategori" => "IT", "judul" => "Pentingnya Keamanan Siber untuk Perlindungan Data Pribadi", "deskripsi" => "Langkah-langkah dasar mengamankan akun digital dari serangan phishing dan malware.", "gambar" => "berita_2.jpg",  "file" => "berita_2.php"],
    ["id" => 3,  "kategori" => "IT", "judul" => "Perluasan Jaringan Fiber Optik di Kawasan Timur Indonesia", "deskripsi" => "Pembangunan jaringan internet berkecepatan tinggi mendukung pendidikan di Papua.", "gambar" => "berita_3.jpg",  "file" => "berita_3.php"],
    ["id" => 4,  "kategori" => "IT", "judul" => "Tren Perangkat Keras Komputer Hemat Energi Terbaru", "deskripsi" => "Arsitektur prosesor generasi baru menawarkan performa tinggi dengan konsumsi daya rendah.", "gambar" => "berita_4.jpg",  "file" => "berita_4.php"],
    ["id" => 5,  "kategori" => "IT", "judul" => "Peran Internet of Things (IoT) dalam Sektor Pertanian Modern", "deskripsi" => "Sensor kelembapan tanah membantu petani memantau kondisi lahan secara real-time.", "gambar" => "berita_5.jpg",  "file" => "berita_5.php"],

    // KATEGORI 2: AI (5 Berita)
    ["id" => 6,  "kategori" => "AI", "judul" => "Pemanfaatan Kecerdasan Buatan dalam Dunia Pendidikan Tinggi", "deskripsi" => "Mahasiswa dan dosen mulai menggunakan asisten AI untuk riset dan pembelajaran mandiri.", "gambar" => "berita_6.jpg",  "file" => "berita_6.php"],
    ["id" => 7,  "kategori" => "AI", "judul" => "Teknologi Computer Vision untuk Deteksi Dini Penyakit Tanaman", "deskripsi" => "Kamera berbasis AI mampu mengenali hama pada daun hanya melalui pemindaian foto.", "gambar" => "berita_7.jpg",  "file" => "berita_7.php"],
    ["id" => 8,  "kategori" => "AI", "judul" => "Etika dan Regulasi Penggunaan AI Generatif di Indonesia", "deskripsi" => "Pemerintah menyusun pedoman pemanfaatan kecerdasan buatan yang aman dan bertanggung jawab.", "gambar" => "berita_8.jpg",  "file" => "berita_8.php"],
    ["id" => 9,  "kategori" => "AI", "judul" => "Bagaimana Machine Learning Membantu Prakiraan Cuaca Maritim", "deskripsi" => "Analisis data satelit berbasis AI meningkatkan akurasi peringatan gelombang tinggi bagi nelayan.", "gambar" => "berita_9.jpg",  "file" => "berita_9.php"],
    ["id" => 10, "kategori" => "AI", "judul" => "Asisten Pengkodean Berbasis AI untuk Produktivitas Developer", "deskripsi" => "Alat bantu AI mempercepat proses debugging dan penulisan dokumentasi perangkat lunak.", "gambar" => "berita_10.jpg", "file" => "berita_10.php"],

    // KATEGORI 3: Politik di Indonesia (5 Berita)
    ["id" => 11, "kategori" => "Politik di Indonesia", "judul" => "Penguatan Otonomi Daerah dan Percepatan Pembangunan Papua", "deskripsi" => "Kebijakan pembangunan difokuskan pada peningkatan kualitas pendidikan dan kesehatan daerah.", "gambar" => "berita_11.jpg", "file" => "berita_11.php"],
    ["id" => 12, "kategori" => "Politik di Indonesia", "judul" => "Digitalisasi Pelayanan Publik di Pemerintahan Daerah", "deskripsi" => "Penerapan sistem pemerintahan berbasis elektronik mempermudah pengurusan administrasi warga.", "gambar" => "berita_12.jpg", "file" => "berita_12.php"],
    ["id" => 13, "kategori" => "Politik di Indonesia", "judul" => "Partisipasi Generasi Muda dalam Pengawasan Kebijakan Publik", "deskripsi" => "Mahasiswa berperan aktif menyampaikan aspirasi pembangunan daerah melalui forum diskusi.", "gambar" => "berita_13.jpg", "file" => "berita_13.php"],
    ["id" => 14, "kategori" => "Politik di Indonesia", "judul" => "Sinergi Pemerintah Pusat dan Daerah dalam Infrastruktur Maritim", "deskripsi" => "Pengembangan pelabuhan perintis memperlancar distribusi logistik di wilayah kepulauan.", "gambar" => "berita_14.jpg", "file" => "berita_14.php"],
    ["id" => 15, "kategori" => "Politik di Indonesia", "judul" => "Transparansi Anggaran Daerah melalui Portal Data Terbuka", "deskripsi" => "Masyarakat kini dapat memantau realisasi program pembangunan secara terbuka dan akuntabel.", "gambar" => "berita_15.jpg", "file" => "berita_15.php"],

    // KATEGORI 4: Pemrograman (5 Berita)
    ["id" => 16, "kategori" => "Pemrograman", "judul" => "Penerapan Arsitektur Modular pada Pengembangan Web PHP", "deskripsi" => "Memisahkan komponen header, konten, dan footer membuat struktur proyek lebih rapi.", "gambar" => "berita_16.jpg", "file" => "berita_16.php"],
    ["id" => 17, "kategori" => "Pemrograman", "judul" => "Mengenal Semantic HTML5 untuk Struktur Halaman Web Modern", "deskripsi" => "Penggunaan tag header, nav, section, dan article meningkatkan keterbacaan kode.", "gambar" => "berita_17.jpg", "file" => "berita_17.php"],
    ["id" => 18, "kategori" => "Pemrograman", "judul" => "Dasar-Dasar CSS Grid dan Flexbox untuk Tata Letak Responsif", "deskripsi" => "Teknik menyusun galeri foto dan kartu berita agar rapi di layar komputer maupun HP.", "gambar" => "berita_18.jpg", "file" => "berita_18.php"],
    ["id" => 19, "kategori" => "Pemrograman", "judul" => "Manipulasi DOM JavaScript untuk Fitur Galeri Interaktif", "deskripsi" => "Membuat pop-up gambar dan navigasi swipe sentuh tanpa memerlukan library tambahan.", "gambar" => "berita_19.jpg", "file" => "berita_19.php"],
    ["id" => 20, "kategori" => "Pemrograman", "judul" => "Tips Mengelola Proyek Kode dengan Struktur Folder yang Teratur", "deskripsi" => "Penamaan file yang konsisten memudahkan kerja sama tim dalam pengembangan aplikasi.", "gambar" => "berita_20.jpg", "file" => "berita_20.php"],

    // KATEGORI 5: Lifestyle (Keindahan Timur Indonesia & Papua) (5 Berita)
    ["id" => 21, "kategori" => "Lifestyle", "judul" => "Pesona Gugusan Pulau Karang Raja Ampat di Papua Barat Daya", "deskripsi" => "Keindahan alam bahari Raja Ampat yang menjadi destinasi wisata kelas dunia di Timur Indonesia.", "gambar" => "berita_21.jpg", "file" => "berita_21.php"],
    ["id" => 22, "kategori" => "Lifestyle", "judul" => "Menikmati Senja dan Pantai Pasir Putih di Kota Pala Fakfak", "deskripsi" => "Panorama pesisir Fakfak menawarkan ketenangan alam dan keramahan budaya lokal Papua.", "gambar" => "berita_22.jpg", "file" => "berita_22.php"],
    ["id" => 23, "kategori" => "Lifestyle", "judul" => "Keindahan Teluk Cenderawasih dan Wisata Bahari Nabire", "deskripsi" => "Kawasan taman nasional laut terluas di Indonesia dengan kekayaan terumbu karang yang alami.", "gambar" => "berita_23.jpg", "file" => "berita_23.php"],
    ["id" => 24, "kategori" => "Lifestyle", "judul" => "Pesona Lembah Baliem dan Tradisi Budaya Pegunungan Papua", "deskripsi" => "Keunikan alam pegunungan hijau dan kearifan lokal masyarakat di dataran tinggi Papua.", "gambar" => "berita_24.jpg", "file" => "berita_24.php"],
    ["id" => 25, "kategori" => "Lifestyle", "judul" => "Air Terjun Kayuni dan Wisata Alam Hutan Tropis Fakfak", "deskripsi" => "Destinasi wisata alam air jernih bertingkat yang memikat wisatawan di Papua Barat.", "gambar" => "berita_25.jpg", "file" => "berita_25.php"]
];
?>