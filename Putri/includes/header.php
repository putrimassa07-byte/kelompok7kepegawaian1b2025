<?php
require_once __DIR__ . '/data.php';
$base    = $base ?? '';              // '' untuk halaman utama, '../' untuk folder berita
$halaman = $halaman ?? '';
$judul_halaman = $judul_halaman ?? 'Website Profil';
function aktif($a, $b) { return $a === $b ? 'aktif' : ''; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul_halaman) ?></title>
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body class="<?= $halaman === 'beranda' ? 'beranda-page' : '' ?>">
<header class="topbar">
  <a class="brand" href="<?= $base ?>index.php">Putri Latifa Massa</a>
  <button class="burger" onclick="document.getElementById('menu').classList.toggle('buka')" aria-label="Menu">&#9776;</button>
  <nav id="menu">
    <a class="<?= aktif($halaman,'beranda') ?>" href="<?= $base ?>index.php">Beranda</a>
    <div class="dropdown">
      <a class="<?= aktif($halaman,'profil') ?>" href="<?= $base ?>profil.php">Profil &#9662;</a>
      <div class="sub">
        <?php foreach ($keluarga as $keluarga_id => $anggota): ?>
          <a href="<?= $base ?>profil.php?id=<?= urlencode($keluarga_id) ?>"><?= htmlspecialchars($anggota['label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <a class="<?= aktif($halaman,'audio-video') ?>" href="<?= $base ?>audio-video.php">Audio Video</a>
    <a class="<?= aktif($halaman,'galeri') ?>" href="<?= $base ?>galeri.php">Galeri</a>
    <div class="dropdown">
      <a class="<?= aktif($halaman,'berita') ?>" href="<?= $base ?>berita.php">Berita &#9662;</a>
      <div class="sub">
        <?php foreach ($kategori as $slug => $nama): ?>
          <a href="<?= $base ?>berita.php?kategori=<?= $slug ?>"><?= htmlspecialchars($nama) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <a class="<?= aktif($halaman,'about') ?>" href="<?= $base ?>about.php">About</a>
  </nav>
</header>
<main class="wrap">
