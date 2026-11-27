<?php
$halaman = 'berita'; $judul_halaman = 'Berita';
include 'includes/data.php';
$kat = $_GET['kategori'] ?? '';
if (!isset($kategori[$kat])) $kat = '';
include 'includes/header.php';

// Ikon tiap kategori
$ikon = ['it'=>'&#128187;', 'ai'=>'&#129302;', 'politik'=>'&#127963;', 'pemrograman'=>'&#128190;', 'lifestyle'=>'&#127796;'];

// Ambil judul, ringkasan & sumber dari tiap file berita (hanya metadata, tanpa render template)
function ambil_berita($slug) {
  $hasil = [];
  for ($i = 1; $i <= 5; $i++) {
    $listOnly = true;
    include __DIR__ . "/berita/$slug-$i.php";
    $bersih = preg_replace('/^["\x{201C}\x{201D}\s]+/u', '', strip_tags($isi));
    $bersih = preg_replace('/\s+/u', ' ', $bersih);
    $domain = preg_replace('/^www\./', '', (string) parse_url($sumber, PHP_URL_HOST));
    $hasil[] = [
      'no'      => $i,
      'file'    => "berita/$slug-$i.php",
      'judul'   => $judul,
      'ringkas' => mb_substr($bersih, 0, 150) . '...',
      'domain'  => $domain,
    ];
  }
  return $hasil;
}
$tampil = $kat ? [$kat => $kategori[$kat]] : $kategori;
?>
<section class="berita-hero">
  <h1>Berita<?= $kat ? ': ' . htmlspecialchars($kategori[$kat]) : ' Pilihan' ?></h1>
  <?php if (!$kat): ?>
    <p>Kumpulan 25 berita dari 5 kategori: teknologi, kecerdasan buatan, politik, pemrograman, dan keindahan Indonesia Timur.</p>
  <?php endif; ?>
</section>

<div class="filter">
  <a class="<?= $kat === '' ? 'aktif' : '' ?>" href="berita.php">Semua</a>
  <?php foreach ($kategori as $s => $n): ?>
    <a class="<?= $kat === $s ? 'aktif' : '' ?>" href="berita.php?kategori=<?= $s ?>"><?= $ikon[$s] ?? '' ?> <?= htmlspecialchars($n) ?></a>
  <?php endforeach; ?>
</div>

<?php foreach ($tampil as $slug => $nama): ?>
  <div class="kat-judul">
    <span class="ikon"><?= $ikon[$slug] ?? '&#128240;' ?></span>
    <h2><?= htmlspecialchars($nama) ?></h2>
    <span class="garis"></span>
  </div>
  <?php foreach (ambil_berita($slug) as $b): ?>
    <div class="baris-berita">
      <div class="no"><?= $b['no'] ?></div>
      <div class="isi-baris">
        <span class="tag kat-<?= $slug ?>"><?= htmlspecialchars($nama) ?></span>
        <a class="judul-baris" href="<?= $b['file'] ?>"><?= htmlspecialchars($b['judul']) ?></a>
        <p><?= htmlspecialchars($b['ringkas']) ?></p>
        <div class="meta-baris">
          <span>&#128240; <?= htmlspecialchars($b['domain']) ?></span>
          <a class="baca-lanjut" href="<?= $b['file'] ?>">Baca selengkapnya &rarr;</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endforeach; ?>
<?php include 'includes/footer.php'; ?>
