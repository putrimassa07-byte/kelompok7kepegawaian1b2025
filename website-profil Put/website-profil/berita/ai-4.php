<?php
// Berita AI nomor 4. Ganti judul, isi (copy-paste dari sumber), dan link sumber.
include __DIR__ . '/../includes/data.php';
$kat    = 'ai';
$judul  = 'Industri Tambang Mulai Gunakan Teknologi AI untuk Tingkatkan Produktivitas';
$sumber = 'https://nikel.co.id/2026/11/26/industri-tambang-mulai-gunakan-teknologi-ai-untuk-tingkatkan-produktivitas/';
$isi    = <<<'TEKS'
"Perkembangan teknologi kecerdasan buatan (Artificial Intelligence/AI) mulai dimanfaatkan dalam industri pertambangan untuk meningkatkan produktivitas dan efisiensi kerja. Penggunaan AI mencakup berbagai kegiatan, mulai dari proses eksplorasi, operasional pertambangan, hingga membantu perusahaan dalam mengambil keputusan.

Menurut Co-Chairman Indonesia Mining Institute (IMI), Prof. Irwandy Arif, penerapan teknologi AI menjadi kebutuhan penting bagi perusahaan tambang untuk mengikuti perkembangan zaman. Teknologi ini dapat membantu perusahaan mengolah data, memantau kegiatan pertambangan, serta mengurangi risiko pekerjaan yang berbahaya bagi manusia.

Beberapa perusahaan pertambangan dunia telah menggunakan teknologi AI, seperti Rio Tinto untuk mengotomatisasi pengangkutan hasil tambang, BHP untuk memantau kualitas air, dan Barrick Gold untuk menganalisis data dalam menemukan lokasi mineral.

Di Indonesia, penggunaan teknologi otomatisasi juga mulai diterapkan oleh perusahaan seperti PT Freeport Indonesia melalui sistem pengendalian kegiatan tambang dari ruang kendali. Dengan adanya teknologi AI dan otomatisasi, industri pertambangan diharapkan dapat bekerja lebih cepat, aman, efisien, serta meningkatkan hasil produksi."
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
