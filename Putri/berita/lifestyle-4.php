<?php
// Berita Keindahan Indonesia Timur nomor 4.
include __DIR__ . '/../includes/data.php';
$kat    = 'lifestyle';
$judul  = 'Wisatawan Taman Nasional Komodo Dibatasi 1.000 Orang per Hari';
$sumber = 'https://economy.okezone.com/read/2026/04/14/320/3212355/wisatawan-taman-nasional-komodo-dibatasi-1-000-orang-per-hari-ini-alasan-menhut';
$isi    = <<<'TEKS'
Kuota kunjungan maksimum sebanyak 1.000 wisatawan per hari di Taman Nasional (TN) Komodo, Labuan Bajo, Nusa Tenggara Timur, mulai berlaku penuh pada 1 April 2026. Menteri Kehutanan Raja Juli Antoni menjelaskan alasan diberlakukannya aturan ini.
Kepala Balai Taman Nasional Komodo, Hendrikus Rani Siga, menyebutkan bahwa angka 1.000 orang per hari didasarkan pada kajian mendalam sejak 2018 yang dilakukan bersama P3E Bali Nusra dan WWF.
Kesimpulan: Pembatasan ini bertujuan menjaga habitat komodo dan lingkungan sekitarnya agar tetap lestari. Bagi wisatawan, aturan tersebut berarti perjalanan perlu direncanakan lebih awal, tetapi pengalaman berwisata di salah satu keajaiban Indonesia Timur ini dapat tetap nyaman dan terjaga.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
