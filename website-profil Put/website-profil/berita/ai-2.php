<?php
// Berita AI nomor 2. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'ai';
$judul  = 'AI Pangkas Trafik Media hingga 70 Persen, Wamenkomdigi: Ubah Bisnis ke Relationship-Based';
$sumber = 'https://www.berandaindonesia.id/2026/11/26/ai-pangkas-trafik-media-hingga-70-persen-wamenkomdigi-ubah-bisnis-ke-relationship-based/';
$isi    = <<<'TEKS'
"Wakil Menteri Komunikasi dan Digital (Wamenkomdigi), Nezar Patria, menyampaikan bahwa perkembangan teknologi kecerdasan buatan (AI) telah mengubah cara masyarakat mencari dan memperoleh informasi. Akibatnya, jumlah kunjungan atau trafik pada media digital mengalami penurunan hingga 70 persen dalam dua tahun terakhir.

Hal ini terjadi karena masyarakat kini dapat memperoleh informasi secara langsung melalui fitur AI Overview dan AI Mode tanpa harus membuka banyak situs berita. Oleh karena itu, Nezar Patria mendorong perusahaan media untuk mengubah model bisnis yang sebelumnya bergantung pada jumlah pengunjung menjadi lebih berfokus pada hubungan dan loyalitas pembaca.

Menurutnya, media perlu membangun hubungan yang lebih dekat dengan masyarakat melalui penyajian informasi yang berkualitas dan sesuai kebutuhan pembaca. Dengan demikian, perusahaan media diharapkan mampu bertahan dan menyesuaikan diri dengan perkembangan teknologi AI.

Perubahan ini menunjukkan bahwa kemajuan teknologi AI tidak hanya memberikan kemudahan dalam memperoleh informasi, tetapi juga membawa tantangan baru bagi industri media digital".
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
