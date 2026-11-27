<?php
// Berita IT nomor 3.
include __DIR__ . '/../includes/data.php';
$kat    = 'it';
$judul  = 'Serangan Siber di Indonesia Tembus 2,7 Juta pada Kuartal III 2026, Ini Modusnya';
$sumber = 'https://www.jawapos.com/teknologi/2611170206/serangan-siber-di-indonesia-tembus-27-juta-kali-di-kuartal-iii-2026-cek-modusnya';
$isi    = <<<'TEKS'
Perusahaan keamanan siber Kaspersky mencatat 2.737.114 ancaman berbasis web yang berhasil dideteksi dan diblokir di Indonesia sepanjang Juli sampai September 2026. Jika dirata-rata, ada sekitar 29.751 ancaman online yang muncul setiap harinya.
Jumlah tersebut turun 27,7 persen dibandingkan kuartal II 2026 yang mencapai 3.785.282 ancaman. Data Kaspersky Security Network juga menunjukkan bahwa 11,7 persen pengguna di Indonesia terpapar ancaman online pada periode ini, sehingga peringkat Indonesia membaik ke posisi 96 dunia dari sebelumnya posisi 87.
Peramban atau browser masih menjadi pintu masuk favorit penjahat siber. Ada dua cara yang paling sering dipakai. Pertama, drive-by download, yaitu perangkat bisa terinfeksi hanya karena pengguna membuka situs yang sudah disusupi, dengan memanfaatkan celah pada browser atau plugin. Kedua, rekayasa sosial, yaitu pengguna dibujuk agar mau mengunduh file berbahaya.
Kesimpulan: Walaupun jumlah ancaman menurun, ancaman online tetap datang setiap hari. Pengguna perlu rutin memperbarui browser dan perangkat lunak, serta tidak sembarangan mengunduh file dari sumber yang tidak jelas.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
