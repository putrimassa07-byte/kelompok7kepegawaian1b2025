<?php
// Berita IT nomor 4.
include __DIR__ . '/../includes/data.php';
$kat    = 'it';
$judul  = 'Komdigi Minta Instansi Pemerintah Waspada Ancaman Serangan Hacker';
$sumber = 'https://katadata.co.id/digital/teknologi/6af3003ae8088/komdigi-minta-instansi-pemerintah-waspada-ancaman-serangan-hacker';
$isi    = <<<'TEKS'
Kementerian Komunikasi dan Digital (Komdigi) meminta kementerian, lembaga, pemerintah daerah, dan penyelenggara sistem elektronik (PSE) publik untuk lebih waspada terhadap ancaman serangan siber pada situs dan layanan pemerintah. Imbauan ini muncul setelah Badan Siber dan Sandi Negara (BSSN) menerbitkan Security Advisory pada 8 November 2026, dan Komdigi menindaklanjutinya dengan tiga surat imbauan pada 9 November.
Menurut data dashboard FortiGuard Labs, ada sekitar 2,2 juta percobaan serangan siber ke Indonesia dalam 24 jam hingga 10 November 2026 pukul 07.30 WIB, atau rata-rata 26 serangan per detik. Sektor keuangan menjadi sasaran utama dengan sekitar satu juta serangan. Meski begitu, ancaman yang beredar di media sosial belum terverifikasi keasliannya, sehingga langkah yang diminta bersifat antisipasi, seperti DDoS, perubahan tampilan situs (defacement), pembajakan DNS, dan phishing.
Perusahaan Vaksincom juga mengungkap bahwa 96,7 persen server pemerintah dan perusahaan di Indonesia yang terbaca versi PHP-nya masih memakai PHP versi End of Life (EOL), yaitu versi yang tidak lagi mendapat pembaruan keamanan resmi. Data ini berasal dari pemindaian per 23 Oktober 2026 dan tidak berarti semua server tersebut sudah diretas. Administrator disarankan mengaudit versi PHP, memperbarui perangkat lunak, serta memakai Web Application Firewall (WAF) atau VPN.
Kesimpulan: Keamanan sistem tidak cukup hanya dipantau saat ada ancaman, tetapi harus dijaga sejak awal dengan memperbarui perangkat lunak secara rutin. Berita ini juga menjadi pengingat bagi pelajar pemrograman web, terutama pengguna PHP, agar memakai versi yang masih mendapat dukungan keamanan.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
