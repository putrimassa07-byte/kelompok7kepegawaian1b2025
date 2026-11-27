<?php
// Berita IT nomor 5.
include __DIR__ . '/../includes/data.php';
$kat    = 'it';
$judul  = 'Kacamata AI Meta Resmi Dijual di Indonesia, Harga Mulai Rp8 Jutaan';
$sumber = 'https://www.antaranews.com/berita/5855199/kacamata-ai-meta-resmi-dijual-di-indonesia-ini-daftar-harganya';
$isi    = <<<'TEKS'
Kacamata pintar berbasis kecerdasan buatan (AI) dari Meta resmi dijual di Indonesia mulai 11 November 2026. Produk hasil kolaborasi Meta dan EssilorLuxottica ini memungkinkan penggunanya memotret, merekam video, mendengarkan musik, dan berinteraksi dengan asisten AI tanpa perlu memegang ponsel.
Ada dua lini yang dipasarkan, yaitu Ray-Ban Meta dan Oakley Meta, dengan empat model: Oakley Meta HSTN seharga Rp8.799.000, Ray-Ban Meta Gen 3 seharga Rp8.999.000, Ray-Ban Meta Optics Gen 2 seharga Rp9.399.000, dan Oakley Meta Vanguard seharga Rp10.999.000. Perangkat ini dijual lewat dealer resmi Ray-Ban dan Oakley serta gerai Optik Seis.
Ray-Ban Meta Gen 3 dibekali kamera 12 megapiksel yang dapat merekam video hingga kualitas 3K Ultra HD, enam mikrofon, dan speaker terintegrasi. Daya tahan baterainya diklaim mencapai sembilan jam pemakaian normal. Sementara itu, Oakley Meta dirancang untuk aktivitas luar ruangan dan olahraga, dengan varian Vanguard yang terhubung ke aplikasi seperti Strava dan Garmin.
Kesimpulan: Kacamata AI menunjukkan bahwa perangkat wearable makin berkembang dan menggabungkan kamera, audio, serta asisten AI dalam satu perangkat. Namun perangkat ini dirancang sebagai pelengkap, bukan pengganti smartphone, sehingga calon pembeli sebaiknya menyesuaikannya dengan kebutuhan.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
