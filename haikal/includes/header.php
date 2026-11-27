<?php require_once __DIR__.'/config.php';
$hal = $hal ?? ''; $judul = $judul ?? '';
$kel = $pdo->query("SELECT id,judul FROM keluarga ORDER BY urutan,id")->fetchAll();
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | <?= e(NAMA) ?></title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><nav class="nav">
<a class="brand" href="index.php"><?= e(NAMA) ?></a>
<input type="checkbox" id="tg"><label for="tg" class="burger">☰</label>
<ul class="menu">
<li><a href="index.php" class="<?= $hal=='beranda'?'on':'' ?>">Beranda</a></li>
<li class="dd"><a href="profil.php" class="<?= $hal=='profil'?'on':'' ?>">Profil ▾</a>
  <ul><?php foreach ($kel as $k): ?><li><a href="profil.php?id=<?= $k['id'] ?>"><?= e($k['judul']) ?></a></li><?php endforeach; ?></ul></li>
<li><a href="audio-video.php" class="<?= $hal=='av'?'on':'' ?>">Audio Video</a></li>
<li><a href="galeri.php" class="<?= $hal=='galeri'?'on':'' ?>">Galeri</a></li>
<li class="dd"><a href="berita.php" class="<?= $hal=='berita'?'on':'' ?>">Berita ▾</a>
  <ul><?php foreach ($KATEGORI as $s=>$n): ?><li><a href="berita.php?k=<?= $s ?>"><?= e($n) ?></a></li><?php endforeach; ?></ul></li>
<li><a href="about.php" class="<?= $hal=='about'?'on':'' ?>">About</a></li>
</ul></nav></header><main class="wrap">
