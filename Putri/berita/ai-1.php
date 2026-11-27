<?php
// Berita AI nomor 1. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'ai';
$judul  = 'Kemensos Luncurkan Lapor Minsos, Inovasi Layanan Digital Berbasis AI';
$sumber = 'https://news.detik.com/berita/d-8771396/kemensos-luncurkan-lapor-minsos-inovasi-layanan-digital-berbasis-ai?utm_source=copy_url&utm_campaign=detikcomsocmed&utm_medium=btn&utm_content';
$isi    = <<<'TEKS'
"Kementerian Sosial (Kemensos) meluncurkan Lapor Minsos, sebuah layanan digital berbasis kecerdasan buatan (Artificial Intelligence/AI) yang bertujuan mempermudah masyarakat dalam memperoleh informasi mengenai bantuan sosial. Layanan ini dapat digunakan melalui website Cek Bansos maupun WhatsApp.
Melalui Lapor Minsos, masyarakat dapat mengajukan pertanyaan dan memperoleh informasi secara cepat tanpa harus datang langsung ke kantor Kemensos. Inovasi ini dibuat untuk mengatasi banyaknya pertanyaan masyarakat serta keterbatasan petugas dalam memberikan pelayanan.
Dengan adanya teknologi AI, Kemensos berharap pelayanan kepada masyarakat menjadi lebih cepat, mudah, efektif, dan transparan. Selain itu, layanan ini merupakan salah satu bentuk pemanfaatan perkembangan teknologi digital dalam meningkatkan kualitas pelayanan publik di Indonesia".
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
