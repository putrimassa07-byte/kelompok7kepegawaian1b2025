<?php
// Berita Pemrograman nomor 4. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'pemrograman';
$judul  = 'Koding-kecerdasan artifisial dalam pembelajaran mendalam';
$sumber = 'https://jogja.antaranews.com/berita/865671/koding-kecerdasan-artifisial-dalam-pembelajaran-mendalam';
$isi    = <<<'TEKS'
"Perkembangan teknologi kecerdasan buatan (Artificial Intelligence/AI) dan pembelajaran koding mulai diterapkan dalam dunia pendidikan untuk meningkatkan kemampuan berpikir kritis, kreativitas, dan keterampilan siswa dalam menyelesaikan masalah. Koding tidak hanya mengajarkan cara membuat program komputer, tetapi juga melatih siswa memahami pola, menyusun langkah-langkah, dan mencari solusi secara sistematis.

Melalui pembelajaran mendalam, siswa tidak hanya dituntut untuk menghafal materi, tetapi juga memahami, menerapkan, dan mengevaluasi pengetahuan yang diperoleh. Teknologi AI dapat digunakan sebagai alat bantu dalam proses belajar, tetapi siswa tetap harus mampu memeriksa kebenaran informasi dan tidak sepenuhnya bergantung pada jawaban dari AI.

Penerapan koding dan AI juga dapat dikombinasikan dengan berbagai mata pelajaran melalui kegiatan proyek. Oleh karena itu, guru perlu membimbing siswa agar dapat menggunakan teknologi secara bijak, bertanggung jawab, dan sesuai kebutuhan.

Dengan adanya pembelajaran koding dan kecerdasan artifisial, diharapkan generasi muda mampu menghadapi perkembangan teknologi dengan memiliki kemampuan berpikir kritis, kreatif, mandiri, serta mampu memanfaatkan teknologi untuk menyelesaikan berbagai permasalahan dalam kehidupan sehari-hari."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
