<?php
// Berita Pemrograman nomor 2. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'pemrograman';
$judul  = 'Pemberdayaan Keterampilan Digital Melalui Pelatihan Dasar Pemrograman C++ dan Arduino di MBS Klaten oleh Mahasiswa UNY, Dukung Pendidikan Berkualitas dan Kemitraan';
$sumber = 'https://www.kabarnusantara.co.id/2026/11/pemberdayaan-keterampilan-digital.html';
$isi    = <<<'TEKS'
"Pendiri Cardano, Charles Hoskinson, sedang mengembangkan bahasa pemrograman baru untuk meningkatkan kemampuan jaringan blockchain Cardano. Dalam pengembangannya, ia bekerja sama dengan Lucas Rosa, seorang insinyur perangkat lunak dari perusahaan Input Output Global.

Bahasa pemrograman baru ini dirancang untuk menggabungkan permintaan transaksi dengan bukti kriptografi. Tujuannya adalah membantu pengguna menjalankan transaksi sesuai keinginan mereka sekaligus memastikan bahwa transaksi tersebut memenuhi aturan keamanan yang telah ditentukan.

Teknologi ini juga diharapkan dapat meningkatkan keamanan, menjaga privasi data, serta mempermudah pengembang dalam membuat aplikasi berbasis blockchain. Dengan adanya inovasi tersebut, aplikasi dapat memeriksa kebenaran suatu informasi tanpa harus mengulang seluruh proses perhitungannya.

Namun, hingga berita tersebut diterbitkan pada 19 Oktober 2026, Charles Hoskinson belum mengumumkan nama bahasa pemrograman tersebut, kode yang dapat digunakan secara publik, maupun tanggal peluncurannya."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
