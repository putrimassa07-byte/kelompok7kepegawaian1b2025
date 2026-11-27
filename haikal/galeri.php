<?php $hal='galeri'; $judul='Galeri'; include 'includes/header.php';
$g = $pdo->query("SELECT * FROM galeri ORDER BY id")->fetchAll(); ?>
<h1>Galeri</h1>
<div class="galeri">
<?php foreach ($g as $f): ?>
  <a href="uploads/foto/<?= e($f['foto']) ?>" class="gitem" data-cap="<?= e($f['keterangan']) ?>">
    <img src="uploads/foto/<?= e($f['foto']) ?>" loading="lazy" alt="<?= e($f['keterangan']) ?>"></a>
<?php endforeach; ?>
</div>
<div id="lb" class="lb" hidden>
  <button class="x" aria-label="Tutup">&times;</button>
  <button class="nv pv" aria-label="Sebelumnya">&#10094;</button>
  <img id="lbimg" alt=""><p id="lbcap"></p>
  <button class="nv nx" aria-label="Berikutnya">&#10095;</button>
</div>
<?php include 'includes/footer.php'; ?>
