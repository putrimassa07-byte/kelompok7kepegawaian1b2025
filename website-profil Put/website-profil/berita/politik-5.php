<?php
// Berita Politik Indonesia nomor 5. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'politik';
$judul  = 'Fraksi Golkar Dukung Penuh Cawapres Pilihan Prabowo';
$sumber = 'https://news.detik.com/adv-nhl-detikcom/d-8771806/fraksi-golkar-dukung-penuh-cawapres-pilihan-prabowo';
$isi    = <<<'TEKS'
Fraksi Partai Golkar DPR RI menyatakan dukungan penuh terhadap keputusan Presiden Prabowo Subianto dalam menentukan calon wakil presiden (cawapres) yang akan mendampinginya untuk melanjutkan sisa masa jabatan pemerintahan 2024–2029.
Pelaksana Tugas Ketua Fraksi Golkar, Daniel Mutaqien Syafiuddin, menyampaikan bahwa partainya menghormati sepenuhnya hak Presiden dalam menentukan sosok wakil presiden. Menurutnya, calon yang dipilih harus memiliki visi dan tujuan yang sejalan dengan Presiden serta mampu membantu menjalankan program-program pemerintahan.
Terdapat dua nama yang menjadi perhatian publik, yaitu Andi Amran Sulaiman dan Sugiono. Namun, Fraksi Golkar menyatakan belum melakukan pembahasan resmi mengenai kedua nama tersebut dan masih menunggu arahan dari pimpinan pusat Partai Golkar.
Daniel juga menegaskan bahwa isu pergantian wakil presiden tidak memengaruhi kekompakan anggota Fraksi Golkar di DPR. Mereka tetap berkomitmen mendukung dan mengawal program pemerintahan Prabowo.
Melalui pernyataan tersebut, Golkar menunjukkan sikap politik yang tetap mendukung keputusan Presiden serta menjaga hubungan dan kerja sama dalam koalisi pemerintahan.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
