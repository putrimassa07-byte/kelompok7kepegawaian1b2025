<?php
// Berita AI nomor 3. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'ai';
$judul  = 'Melatih nalar kritis dan mengedepankan nurani di era teknologi AI';
$sumber = 'https://jogja.antaranews.com/berita/871095/melatih-nalar-kritis-dan-mengedepankan-nurani-di-era-teknologi-ai';
$isi    = <<<'TEKS'
"Perkembangan teknologi kecerdasan buatan (AI) memberikan kemudahan bagi mahasiswa dalam mencari informasi dan menyelesaikan tugas akademik dengan cepat. Namun, penggunaan AI juga harus diimbangi dengan kemampuan berpikir kritis agar mahasiswa tidak hanya menerima jawaban secara langsung tanpa memahami prosesnya.

Dosen Universitas Mercu Buana Yogyakarta (UMBY), Naela Faza Fariha, menekankan pentingnya pembelajaran melalui praktik langsung, diskusi, dan ujian lisan untuk melatih kemampuan berpikir mahasiswa. Menurutnya, AI seharusnya digunakan sebagai alat bantu belajar, bukan untuk menggantikan peran dosen maupun kemampuan berpikir manusia.

Selain kemampuan akademik, pendidikan juga harus mengutamakan kejujuran, tanggung jawab, dan kepedulian terhadap sesama. Oleh karena itu, mahasiswa perlu memanfaatkan teknologi AI secara bijak dengan tetap mengedepankan nalar kritis dan nurani dalam kehidupan sehari-hari".
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
