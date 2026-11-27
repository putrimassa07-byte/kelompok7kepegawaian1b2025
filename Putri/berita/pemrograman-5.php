<?php
// Berita Pemrograman nomor 5. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'pemrograman';
$judul  = 'HIMATIF FT-UTU Sukses Gelar Kegiatan Pelatihan Programming Information Technology (PCIT)';
$sumber = 'https://utu.ac.id/himatif-ft-utu-sukses-gelar-kegiatan-pelatihan-programming-information-technology-pcit/';
$isi    = <<<'TEKS'
"Himpunan Mahasiswa Teknologi Informasi Fakultas Teknik Universitas Teuku Umar (HIMATIF FT-UTU) berhasil menyelenggarakan kegiatan pelatihan Programming Information Technology (PCIT) pada 3 Oktober 2024 di Aula Cut Meutia, Universitas Teuku Umar.

Kegiatan ini bertujuan untuk meningkatkan kemampuan mahasiswa dalam bidang pemrograman serta memperluas pengetahuan mengenai perkembangan teknologi informasi. Pelatihan tersebut diikuti oleh puluhan peserta dengan materi pembelajaran mulai dari tingkat dasar hingga lanjutan, seperti bahasa pemrograman Python, Java, dan pengembangan website.

Melalui kegiatan ini, mahasiswa diharapkan dapat meningkatkan keterampilan dalam membuat program, memahami teknologi, serta mempersiapkan diri menghadapi tantangan di era digital. Ketua HIMATIF FT-UTU, Ridwan, juga berharap kegiatan serupa dapat dilaksanakan secara rutin agar semakin banyak mahasiswa yang menguasai keterampilan teknologi informasi."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
