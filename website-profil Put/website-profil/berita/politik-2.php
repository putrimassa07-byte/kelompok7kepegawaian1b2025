<?php
// Berita Politik Indonesia nomor 2. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'politik';
$judul  = 'Catatan Politik Bamsoet: Pendidikan Gratis dan Relevansinya Mewujudkan Indonesia Emas 2045';
$sumber = 'http://mpr.go.id/berita/bamsoet-pendidikan-gratis-indonesia-emas-2045';
$isi    = <<<'TEKS'
"Bambang Soesatyo (Bamsoet) menyampaikan bahwa pendidikan gratis merupakan salah satu langkah penting untuk mewujudkan cita-cita Indonesia Emas 2045. Gagasan ini mendapat perhatian setelah Presiden Prabowo Subianto menyampaikan rencana penyelenggaraan pendidikan gratis mulai dari tingkat taman kanak-kanak (TK), sekolah dasar (SD), sekolah menengah pertama (SMP), sekolah menengah atas (SMA), hingga perguruan tinggi negeri (PTN).
Program pendidikan gratis diharapkan dapat memberikan kesempatan yang lebih luas kepada seluruh masyarakat untuk memperoleh pendidikan tanpa terbebani biaya. Namun, pelaksanaannya masih menghadapi beberapa tantangan, seperti kebutuhan anggaran yang besar, kurangnya jumlah guru, kesejahteraan tenaga pengajar, serta fasilitas pendidikan yang belum merata.
Selain itu, peningkatan kualitas guru dan pemanfaatan teknologi digital juga menjadi hal penting dalam dunia pendidikan. Guru diharapkan mampu mengikuti perkembangan teknologi agar proses pembelajaran menjadi lebih efektif dan sesuai dengan kebutuhan zaman.
Melalui program pendidikan gratis yang didukung peningkatan kualitas pendidikan, diharapkan Indonesia mampu menghasilkan generasi muda yang cerdas, terampil, kreatif, dan memiliki daya saing. Hal ini menjadi salah satu upaya mempersiapkan sumber daya manusia yang unggul untuk menyambut Indonesia Emas 2045."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
