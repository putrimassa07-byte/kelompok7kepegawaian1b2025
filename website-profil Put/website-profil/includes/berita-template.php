<?php
// Template tampilan satu berita. Dipanggil dari file di folder /berita
$base = '../'; $halaman = 'berita'; $judul_halaman = $judul;

// Pecah isi menjadi paragraf
$paragraf = array_values(array_filter(array_map('trim', preg_split('/\R+/u', $isi)), 'strlen'));
// Buang tanda kutip pembuka/penutup yang ikut tersalin dari sumber (hanya di awal & akhir isi)
if ($paragraf) {
  $paragraf[0] = preg_replace('/^["\x{201C}\x{201D}]+/u', '', $paragraf[0]);
  $n = count($paragraf) - 1;
  $paragraf[$n] = preg_replace('/["\x{201C}\x{201D}]+(\.?)$/u', '$1', $paragraf[$n]);
}

// Perkiraan waktu baca (+- 200 kata per menit)
$jumlah_kata = str_word_count(strip_tags($isi));
$menit = max(1, (int) ceil($jumlah_kata / 200));

// Navigasi berita sebelumnya / berikutnya dalam kategori yang sama
$nomor = (int) preg_replace('/\D+/', '', basename($_SERVER['SCRIPT_NAME'], '.php'));
$prev = $nomor > 1 ? "$kat-" . ($nomor - 1) . '.php' : null;
$next = $nomor < 5 ? "$kat-" . ($nomor + 1) . '.php' : null;

$domain = parse_url($sumber, PHP_URL_HOST);
$domain = preg_replace('/^www\./', '', (string) $domain);

include __DIR__ . '/header.php';
?>
<article class="artikel">
  <span class="tag kat-<?= $kat ?>"><?= htmlspecialchars($kategori[$kat]) ?></span>
  <h1><?= htmlspecialchars($judul) ?></h1>
  <div class="artikel-meta">
    <span>&#128240; <?= htmlspecialchars($domain) ?></span>
    <span>&#9201; <?= $menit ?> menit baca</span>
    <span>&#128214; Berita <?= $nomor ?> dari 5</span>
  </div>
  <div class="artikel-isi">
    <?php foreach ($paragraf as $p): ?>
      <?php if (stripos($p, 'Kesimpulan:') === 0): ?>
        <p class="kesimpulan"><strong>Kesimpulan:</strong><?= htmlspecialchars(substr($p, strlen('Kesimpulan:'))) ?></p>
      <?php else: ?>
        <p><?= htmlspecialchars($p) ?></p>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <p class="sumber">Sumber: <a href="<?= htmlspecialchars($sumber) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($sumber) ?></a></p>
</article>
<div class="navigasi-berita">
  <a href="../berita.php?kategori=<?= $kat ?>">&larr; Daftar berita</a>
  <span>
    <?php if ($prev): ?><a href="<?= $prev ?>">&lsaquo; Sebelumnya</a><?php endif; ?>
    <?php if ($next): ?><a href="<?= $next ?>">Berikutnya &rsaquo;</a><?php endif; ?>
  </span>
</div>
<?php include __DIR__ . '/footer.php'; ?>
