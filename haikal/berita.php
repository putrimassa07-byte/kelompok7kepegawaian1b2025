<?php $hal='berita'; $judul='Berita'; include 'includes/header.php';
function baris($b) { ?>
  <a class="row" href="berita-detail.php?id=<?= $b['id'] ?>">
    <?php if ($b['gambar']): ?><img src="uploads/berita/<?= e($b['gambar']) ?>" alt=""><?php endif; ?>
    <div><h3><?= e($b['judul']) ?></h3><small><?= e($b['tanggal']) ?></small>
    <p><?= e(mb_substr(strip_tags($b['isi']),0,160)) ?>...</p></div></a>
<?php }
$k = $_GET['k'] ?? '';
$list = isset($KATEGORI[$k]) ? [$k=>$KATEGORI[$k]] : $KATEGORI;
foreach ($list as $s=>$n) {
    echo '<h1>'.e($n).'</h1>';
    $q = $pdo->prepare("SELECT * FROM berita WHERE kategori=? ORDER BY id LIMIT 5"); $q->execute([$s]);
    foreach ($q as $b) baris($b);
}
include 'includes/footer.php'; ?>
