<?php
// Berita AI nomor 5. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'ai';
$judul  = 'Dari Riset Kampus hingga AI, Ini 5 Arah Kolaborasi BK DPR dan Perguruan Tinggi';
$sumber = 'https://www.hukumonline.com/berita/a/dari-riset-kampus-hingga-ai--ini-5-arah-kolaborasi-bk-dpr-dan-perguruan-tinggi-lt6b0818b9e3da1/?utm_source=copy&utm_medium=berita&utm_campaign=shared_sosmed';
$isi    = <<<'TEKS'
"Badan Keahlian Dewan Perwakilan Rakyat (BK DPR) menjalin kerja sama dengan berbagai perguruan tinggi di Indonesia untuk meningkatkan kualitas penelitian dan penyusunan kebijakan pemerintah. Kerja sama ini bertujuan agar setiap kebijakan dan peraturan yang dibuat DPR memiliki dasar penelitian, data, serta kajian ilmiah yang kuat.

Melalui kolaborasi tersebut, BK DPR mendorong lima bidang kerja sama, yaitu peningkatan kemampuan sumber daya manusia, pengembangan penelitian dan kajian akademik, pertukaran pengetahuan, publikasi ilmiah, serta pemanfaatan teknologi digital dan kecerdasan buatan (AI).

Teknologi AI diharapkan dapat membantu proses penelitian, analisis hukum, dan penyusunan rancangan undang-undang agar lebih cepat dan efektif. Selain itu, perguruan tinggi memiliki peran penting dalam memberikan masukan berdasarkan hasil penelitian sehingga kebijakan yang dibuat dapat sesuai dengan kebutuhan masyarakat.

Melalui kerja sama ini, DPR berharap dapat menghasilkan kebijakan yang lebih berkualitas, berdasarkan bukti ilmiah, serta mampu mengikuti perkembangan teknologi dan kebutuhan masyarakat."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
