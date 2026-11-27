<?php
// Berita Keindahan Indonesia Timur nomor 3.
include __DIR__ . '/../includes/data.php';
$kat    = 'lifestyle';
$judul  = 'Banda Neira Festival 2026 Hadirkan Parade Belang hingga Panen Pala';
$sumber = 'https://www.indonesia.travel/id/en/events/event-detail/banda-neira-festival-2026';
$isi    = <<<'TEKS'
Banda Neira Festival 2026 digelar di Kabupaten Maluku Tengah, Maluku, pada 12 sampai 14 November 2026 dengan tiket masuk gratis. Festival ini merayakan warisan budaya Banda Neira, pulau yang dahulu dikenal sebagai sumber pala paling berharga di dunia.
Rangkaian acaranya antara lain parade Belang yang menjadi ciri khas Banda, pameran budaya dari enam kampung adat, pertunjukan seni lokal, tarian Cakalele, serta Upacara Panen Pala yang melibatkan seribu penari. Pengunjung juga dapat mengikuti pendakian Gunung Api Banda dan lomba lari Nutmeg Trail Run yang melewati situs bersejarah dan kebun pala.
Kesimpulan: Banda Neira menawarkan perpaduan sejarah, budaya, dan keindahan alam. Festival ini menjadi cara yang menarik untuk memperkenalkan Maluku kepada wisatawan sekaligus menjaga tradisi masyarakat setempat.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
