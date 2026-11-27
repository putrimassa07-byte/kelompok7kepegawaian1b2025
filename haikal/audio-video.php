<?php $hal='av'; $judul='Audio Video'; include 'includes/header.php';
$v = $pdo->query("SELECT * FROM media WHERE jenis='video' ORDER BY id")->fetchAll();
$a = $pdo->query("SELECT * FROM media WHERE jenis='audio' ORDER BY id")->fetchAll(); ?>
<h1>Video Perkenalan</h1>
<?php foreach ($v as $m): ?><div class="media"><h3><?= e($m['judul']) ?></h3>
<video controls preload="metadata"><source src="uploads/video/<?= e($m['file']) ?>"></video></div><?php endforeach; ?>
<h1>Lagu Favorit</h1>
<?php foreach ($a as $m): ?><div class="media"><h3><?= e($m['judul']) ?></h3>
<audio controls preload="none"><source src="uploads/audio/<?= e($m['file']) ?>"></audio></div><?php endforeach; ?>
<?php include 'includes/footer.php'; ?>
