<?php
// Berita Keindahan Indonesia Timur nomor 2.
include __DIR__ . '/../includes/data.php';
$kat    = 'lifestyle';
$judul  = 'Festival Danau Sentani 2026 Dibuka, Wamenpar Minta Promosi Digencarkan hingga Bali';
$sumber = 'https://www.antaranews.com/berita/5724209/wamenpar-minta-promosi-fds-di-papua-digencarkan-hingga-ke-bali';
$isi    = <<<'TEKS'
Festival Danau Sentani (FDS) 2026 yang berlangsung pada 3 sampai 5 September 2026 di Kabupaten Jayapura, Papua, resmi dibuka oleh Wakil Menteri Pariwisata Ni Luh Puspa pada Kamis, 3 September 2026. Di sela kunjungannya, ia melihat langsung stand pelaku usaha, termasuk sajian papeda bungkus khas Papua.
Wamenpar meminta promosi festival ini diperluas hingga ke Bali. Menurutnya, penerbangan langsung dari Bali ke Papua yang kini tersedia merupakan peluang untuk menarik wisatawan mancanegara yang biasanya hanya berkunjung ke Bali.
Festival Danau Sentani termasuk salah satu dari 125 Karisma Event Nusantara (KEN) yang masuk dalam agenda pariwisata nasional, sehingga menjadi ajang penting untuk memperkenalkan budaya dan keindahan alam Papua.
Kesimpulan: Festival Danau Sentani menunjukkan bahwa keindahan Indonesia Timur bukan hanya soal alam, tetapi juga budaya dan kuliner. Promosi yang lebih luas diharapkan membuat Papua semakin dikenal oleh wisatawan dari dalam maupun luar negeri.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
