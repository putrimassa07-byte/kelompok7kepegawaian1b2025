<?php
// Berita Keindahan Indonesia Timur nomor 1.
include __DIR__ . '/../includes/data.php';
$kat    = 'lifestyle';
$judul  = 'Pemkab Raja Ampat Bangun 10 Posko Pengawasan untuk Cegah Bom Ikan';
$sumber = 'https://www.antaranews.com/berita/5851399/pemkab-raja-ampat-bangun-10-posko-mitigasi-praktik-bom-ikan';
$isi    = <<<'TEKS'
Pemerintah Kabupaten Raja Ampat, Papua Barat Daya, berencana membangun sekitar 10 posko pengawasan di berbagai wilayah perairan untuk mencegah penangkapan ikan dengan bahan peledak atau bom ikan. Lokasinya mencakup wilayah Misool, kawasan barat, hingga Ayau.
Bupati Raja Ampat Oridako Burdam menyampaikan bahwa menjaga laut Raja Ampat membutuhkan kerja sama banyak pihak, mulai dari pemerintah kabupaten dan provinsi, TNI-Polri, masyarakat kampung dan adat, hingga lembaga swadaya masyarakat lingkungan. Ia mengakui kewenangan pemerintah kabupaten dalam mengawasi wilayah laut masih terbatas sehingga dukungan pemerintah provinsi sangat diperlukan.
Bupati juga mengapresiasi masyarakat dan aparat keamanan yang bekerja sama mengungkap praktik bom ikan di perairan Misool. Keterlibatan aparat dinilai penting karena pelaku terkadang mengancam warga yang melaporkan kegiatan ilegal tersebut.
Kesimpulan: Keindahan bawah laut Raja Ampat adalah aset utama yang harus dilindungi. Dengan adanya posko pengawasan dan kerja sama semua pihak, diharapkan terumbu karang dan ekosistem lautnya tetap lestari untuk generasi berikutnya.
TEKS;
if (empty($listOnly)) require __DIR__ . '/../includes/berita-template.php';
