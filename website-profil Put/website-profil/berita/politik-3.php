<?php
// Berita Politik Indonesia nomor 3. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'politik';
$judul  = 'Presiden Prabowo menegaskan Indonesia berpegang pada politik bebas aktif';
$sumber = 'https://jogja.antaranews.com/berita/834371/presiden-prabowo-menegaskan-indonesia-berpegang-pada-politik-bebas-aktif';
$isi    = <<<'TEKS'
"Presiden Prabowo Subianto menegaskan bahwa Indonesia tetap menjalankan prinsip politik luar negeri bebas aktif dan tidak memihak kepada blok atau kelompok negara tertentu. Prinsip ini merupakan warisan dari para pendiri bangsa yang bertujuan menjaga hubungan baik dengan seluruh negara.
Prabowo menyampaikan bahwa Indonesia harus menjalin persahabatan dan kerja sama dengan berbagai negara, seperti Amerika Serikat, Rusia, dan China, tanpa harus terlibat dalam pakta militer negara lain. Menurutnya, hubungan baik dengan berbagai negara penting untuk menjaga perdamaian dan melindungi kepentingan nasional.
Selain itu, Indonesia juga aktif mengikuti berbagai organisasi internasional, seperti G20, APEC, OKI, dan BRICS sebagai bentuk kerja sama dalam bidang ekonomi, politik, dan hubungan internasional.
Melalui prinsip politik bebas aktif, Indonesia diharapkan dapat mempertahankan kemandirian dalam menentukan sikap, menjaga kedaulatan negara, serta berperan dalam menciptakan perdamaian dunia tanpa memihak kekuatan tertentu."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
