<?php $hal='berita'; include 'includes/config.php';
$q = $pdo->prepare("SELECT * FROM berita WHERE id=?"); $q->execute([(int)($_GET['id'] ?? 0)]); $b = $q->fetch();
$judul = $b['judul'] ?? 'Berita'; include 'includes/header.php';
if (!$b) { echo '<p>Berita tidak ditemukan.</p>'; } else { ?>
<article class="artikel">
  <p class="kat"><?= e($KATEGORI[$b['kategori']] ?? '') ?> &middot; <?= e($b['tanggal']) ?></p>
  <h1><?= e($b['judul']) ?></h1>
  <?php if ($b['gambar']): ?><img src="uploads/berita/<?= e($b['gambar']) ?>" alt=""><?php endif; ?>
  <div><?= nl2br(e($b['isi'])) ?></div>
  <p class="sumber"><strong>Sumber:</strong> <a href="<?= e($b['sumber']) ?>" target="_blank" rel="noopener"><?= e($b['sumber']) ?></a></p>
  <p><a href="berita.php?k=<?= e($b['kategori']) ?>">&larr; Kembali</a></p>
</article>
<?php } include 'includes/footer.php'; ?>
