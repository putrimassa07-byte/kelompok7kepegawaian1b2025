<?php
// Berita Pemrograman nomor 3. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'pemrograman';
$judul  = 'Cognition Merilis SWE-2.1 dengan Peningkatan Besar dalam Pemrograman dan Keamanan Siber';
$sumber = 'https://www.unite.ai/id/cognition-releases-swe-2-1-with-major-coding-and-cybersecurity-gains/';
$isi    = <<<'TEKS'
"Perusahaan teknologi Cognition merilis teknologi kecerdasan buatan (AI) terbaru bernama SWE-2.1 pada 24 November 2026. Teknologi ini dikembangkan untuk meningkatkan kemampuan dalam bidang pemrograman, pengembangan perangkat lunak, dan keamanan siber.
SWE-2.1 memiliki kemampuan membantu programmer dalam menulis kode, menemukan kesalahan program, serta mendeteksi kelemahan keamanan pada sistem komputer. Teknologi ini juga mampu menjalankan tugas secara otomatis dalam waktu yang lebih lama sehingga dapat membantu menyelesaikan pekerjaan yang kompleks.
Selain itu, Cognition menghadirkan versi SWE-2.1 Lightning yang memiliki kecepatan pemrosesan hingga 10 kali lebih cepat dibandingkan versi standar. Terdapat juga SWE-2.1 Cyber yang dirancang untuk membantu pekerjaan keamanan siber, khususnya dalam mendeteksi dan menangani ancaman digital.
Dengan adanya teknologi ini, diharapkan pekerjaan programmer dan ahli keamanan komputer menjadi lebih cepat, mudah, dan efisien. Namun, kemampuan AI dalam menemukan celah keamanan juga perlu disertai sistem perlindungan agar tidak disalahgunakan oleh pihak yang tidak bertanggung jawab."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
