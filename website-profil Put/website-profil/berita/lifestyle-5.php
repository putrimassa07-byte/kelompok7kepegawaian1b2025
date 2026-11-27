<?php
// Berita Keindahan Indonesia Timur nomor 5.
include __DIR__ . '/../includes/data.php';
$kat    = 'lifestyle';
$judul  = 'Pemkab Raja Ampat Perkuat Pariwisata Berkelanjutan di Empat Kampung Wisata';
$sumber = 'https://infopublik.id/kategori/nusantara/997666/pemkab-raja-ampat-perkuat-pariwisata-berkelanjutan-di-empat-kampung-wisata';
$isi    = <<<'TEKS'
Pemerintah Kabupaten Raja Ampat memperkuat pengembangan pariwisata berkelanjutan melalui kajian daya dukung pariwisata berbasis tapak. Kajian ini dilakukan di empat kampung wisata, yaitu Arborek, Paam, Saukabu, dan Saupapir.
Kajian daya dukung dibuat agar jumlah wisatawan dan aktivitas wisata di setiap kampung tetap sesuai dengan kemampuan lingkungan dan masyarakatnya, sehingga pariwisata tidak merusak alam dan budaya setempat.
Kesimpulan: Raja Ampat tidak hanya menjual keindahan lautnya, tetapi juga berupaya menjaganya. Pengelolaan kampung wisata yang terencana diharapkan memberi manfaat ekonomi bagi warga tanpa mengorbankan kelestarian alam.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
