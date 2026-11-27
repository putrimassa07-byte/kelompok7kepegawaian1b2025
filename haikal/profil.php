<?php $hal='profil'; $judul='Profil'; include 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $p = $pdo->prepare("SELECT * FROM keluarga WHERE id=?"); $p->execute([$id]); $p = $p->fetch();
    if ($p) {
        $d = $pdo->prepare("SELECT label,nilai FROM keluarga_data WHERE keluarga_id=? ORDER BY id"); $d->execute([$id]); ?>
        <h1><?= e($p['judul']) ?></h1>
        <div class="profil">
          <img src="uploads/foto/<?= e($p['foto']) ?>" alt="<?= e($p['judul']) ?>">
          <table><?php foreach ($d as $r): ?><tr><th><?= e($r['label']) ?></th><td><?= e($r['nilai']) ?></td></tr><?php endforeach; ?></table>
        </div>
        <p><a href="profil.php">&larr; Semua anggota keluarga</a></p>
<?php } else echo '<p>Data tidak ditemukan.</p>';
} else { ?>
  <h1>Profil Keluarga</h1><div class="cards">
  <?php foreach ($kel as $k): $x=$pdo->query("SELECT foto FROM keluarga WHERE id=".(int)$k['id'])->fetch(); ?>
    <a class="card" href="profil.php?id=<?= $k['id'] ?>"><img src="uploads/foto/<?= e($x['foto']) ?>" alt=""><h3><?= e($k['judul']) ?></h3></a>
  <?php endforeach; ?></div>
<?php } include 'includes/footer.php'; ?>
