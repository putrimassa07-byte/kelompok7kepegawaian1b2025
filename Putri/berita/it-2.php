<?php
// Berita IT nomor 2. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'it';
$judul  = 'Aplikasi Pengelola Password Dibobol Hacker, Data Pengguna Diklaim Aman';
$sumber = 'https://tekno.kompas.com/read/2026/11/26/08450027/aplikasi-pengelola-password-dibobol-hacker-data-pengguna-diklaim-aman';
$isi    = <<<'TEKS'
"Aplikasi pengelola kata sandi 1Password mengalami serangan peretasan yang menyebabkan sebagian data pelanggan berhasil diakses oleh peretas. Insiden ini mulai diselidiki pada 19 November 2026 setelah ditemukan adanya akses tidak sah terhadap akun GitHub milik salah satu karyawan perusahaan.
Melalui akun tersebut, peretas berhasil mengakses kode sumber internal perusahaan dan menyisipkan kode berbahaya untuk mengambil sejumlah informasi pelanggan, seperti nama, alamat email, identitas akun, serta waktu terakhir pengguna masuk.
Meskipun terjadi kebocoran data, pihak 1Password memastikan bahwa kata sandi dan informasi rahasia yang tersimpan di dalam brankas digital pengguna tetap aman dan tidak berhasil diakses oleh peretas. Perusahaan juga telah mengambil langkah pengamanan dengan menutup akses peretas, mengganti kredensial internal, serta meningkatkan sistem keamanan akun.
Selain itu, pengguna diimbau untuk berhati-hati terhadap email atau pesan mencurigakan yang mengatasnamakan 1Password karena data yang bocor berpotensi dimanfaatkan untuk melakukan penipuan atau pencurian informasi pribadi (phishing).
Kesimpulan: Kasus ini menunjukkan bahwa keamanan data digital sangat penting, bahkan perusahaan yang menyediakan layanan pengelola kata sandi tetap memiliki risiko serangan siber. Oleh karena itu, setiap perusahaan harus meningkatkan perlindungan sistem dan pengguna perlu menjaga kerahasiaan informasi akun agar terhindar dari kejahatan digital."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
