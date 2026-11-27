<?php
// Berita Politik Indonesia nomor 4. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'politik';
$judul  = 'Survei Parameter Politik Indonesia: 80,2 Persen Responden Ingin PDI-P Oposisi';
$sumber = 'https://nasional.kompas.com/read/2026/09/09/06102341/survei-parameter-politik-indonesia-802-persen-responden-ingin-pdi-p-oposisi?utm_source=Various&utm_medium=Referral&utm_campaign=Top_Desktop';
$isi    = <<<'TEKS'
"Hasil survei lembaga Parameter Politik Indonesia menunjukkan bahwa sebanyak 80,2 persen responden menginginkan Partai Demokrasi Indonesia Perjuangan (PDI-P) tetap berada di luar pemerintahan atau menjadi oposisi pada masa pemerintahan Presiden Prabowo Subianto. Sementara itu, sebanyak 18,9 persen responden menginginkan PDI-P bergabung dengan koalisi pemerintah dan 0,9 persen lainnya tidak memberikan jawaban.
Survei tersebut dilakukan pada 20 Juli hingga 3 Agustus 2026 dengan melibatkan 1.200 responden melalui wawancara secara langsung. Hasil survei ini menunjukkan adanya harapan masyarakat agar tetap terdapat partai politik yang berperan sebagai pengawas dan penyeimbang kebijakan pemerintah.
Keberadaan oposisi dianggap penting dalam sistem demokrasi karena dapat mengawasi jalannya pemerintahan, memberikan kritik, serta menyampaikan pendapat terhadap kebijakan yang dibuat. Dengan demikian, pemerintah dapat menjalankan tugasnya dengan lebih terbuka dan bertanggung jawab.
Melalui hasil survei ini, terlihat bahwa masyarakat menginginkan sistem politik yang memiliki keseimbangan antara pihak pemerintah dan oposisi agar demokrasi di Indonesia dapat berjalan dengan baik."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
