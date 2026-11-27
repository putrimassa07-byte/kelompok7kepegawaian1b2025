<?php
// Berita IT nomor 1. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'it';
$judul  = 'Taktik Tak Biasa Hacker, Bobol Jaringan Perusahaan Lewat CCTV untuk Tambang Kripto';
$sumber = 'https://tekno.kompas.com/read/2026/11/26/15050097/taktik-tak-biasa-hacker-bobol-jaringan-perusahaan-lewat-cctv-untuk-tambang';
$isi    = <<<'TEKS'
Perkembangan teknologi digital ternyata juga membawa ancaman baru bagi keamanan jaringan perusahaan. Salah satunya adalah aksi peretasan yang memanfaatkan perangkat CCTV sebagai jalan masuk untuk menyusup ke jaringan komputer perusahaan.
Dalam kasus ini, peretas menggunakan celah keamanan pada perangkat lunak pengelola CCTV untuk mendapatkan akses ke sistem perusahaan. Setelah berhasil masuk, mereka memanipulasi pengaturan Windows Registry untuk mengganggu fungsi Microsoft Defender dan Windows Security sehingga sistem keamanan komputer menjadi lebih lemah.
Setelah mendapatkan akses, peretas dapat menjalankan program berbahaya yang digunakan untuk aktivitas penambangan mata uang kripto tanpa sepengetahuan perusahaan. Aktivitas tersebut dapat menguras sumber daya komputer dan mengganggu kinerja sistem.
Kejadian ini menjadi pengingat bahwa perangkat CCTV tidak hanya berfungsi sebagai alat pengawasan, tetapi juga dapat menjadi celah keamanan apabila tidak dilindungi dengan baik. Oleh karena itu, perusahaan perlu memperbarui perangkat lunak, menggunakan sistem keamanan yang kuat, serta melakukan pemantauan jaringan secara rutin untuk mencegah serangan serupa.
Kesimpulan: Serangan ini menunjukkan bahwa kejahatan siber dapat memanfaatkan perangkat sederhana seperti CCTV untuk masuk ke jaringan perusahaan. Karena itu, keamanan perangkat dan jaringan komputer harus selalu diperhatikan agar data serta sistem perusahaan tetap terlindungi.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
