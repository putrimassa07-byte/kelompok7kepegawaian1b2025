<?php
// Berita Politik Indonesia nomor 1. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'politik';
$judul  = 'Prabowo serukan perbaikan sistem politik dan ekonomi Indonesia';
$sumber = 'https://jogja.antaranews.com/berita/867959/prabowo-serukan-perbaikan-sistem-politik-dan-ekonomi-indonesia';
$isi    = <<<'TEKS'
"Presiden Prabowo Subianto menyerukan perlunya perbaikan sistem politik dan ekonomi di Indonesia agar demokrasi tidak hanya dikuasai oleh kelompok yang memiliki banyak uang. Hal tersebut disampaikan saat menghadiri acara Tanwir dan Milad ke-114 Muhammadiyah di Palu, Sulawesi Tengah, pada 14 November 2026.

Prabowo menyoroti tingginya biaya politik untuk menduduki jabatan publik, seperti menjadi kepala daerah maupun anggota DPR. Menurutnya, kondisi tersebut perlu diperbaiki agar sistem demokrasi dapat berjalan lebih adil dan tidak mudah dipengaruhi oleh kepentingan kelompok tertentu.

Selain itu, Prabowo juga menekankan pentingnya memperbaiki sistem ekonomi nasional sesuai dengan Pasal 33 dan Pasal 34 UUD 1945. Ia menginginkan agar kekayaan alam Indonesia dikelola dengan baik dan hasilnya dapat dinikmati oleh seluruh masyarakat, bukan hanya kelompok tertentu.

Melalui pembenahan tersebut, pemerintah berharap sistem politik dan ekonomi Indonesia dapat berjalan lebih baik, mengurangi kesenjangan, serta meningkatkan kesejahteraan masyarakat. Prabowo juga mengajak para pemimpin politik untuk bersama-sama melakukan perubahan demi kepentingan bangsa dan negara."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
