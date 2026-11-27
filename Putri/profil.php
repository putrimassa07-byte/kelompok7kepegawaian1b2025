<?php
$halaman = 'profil';
$judul_halaman = 'Profil';
include 'includes/data.php';
$id = $_GET['id'] ?? '';
$ada = isset($keluarga[$id]);
if ($ada) $judul_halaman = 'Profil ' . $keluarga[$id]['label'];
include 'includes/header.php';
?>
<?php if ($ada): $k = $keluarga[$id]; ?>
  <h1>Profil: <?= htmlspecialchars($k['label']) ?></h1>
  <div class="kartu profil-grid">
    <img src="assets/img/profil/<?= htmlspecialchars($k['foto']) ?>" alt="<?= htmlspecialchars($k['label']) ?>" onerror="this.src='assets/img/placeholder.svg'">
    <table class="data">
      <?php foreach ($k['data'] as $label => $isi): ?>
        <tr><td><?= htmlspecialchars($label) ?></td><td><?= htmlspecialchars($isi) ?></td></tr>
      <?php endforeach; ?>
    </table>
  </div>
  <p><a href="profil.php">&larr; Kembali ke daftar keluarga</a></p>
<?php else: ?>
  <h1>Profil Keluarga</h1>
  <div class="daftar-keluarga">
    <?php foreach ($keluarga as $kid => $k): ?>
      <a href="profil.php?id=<?= urlencode($kid) ?>">
        <img src="assets/img/profil/<?= htmlspecialchars($k['foto']) ?>" alt="" onerror="this.src='assets/img/placeholder.svg'">
        <strong><?= htmlspecialchars($k['label']) ?></strong>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
