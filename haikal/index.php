<?php $hal='beranda'; $judul='Beranda'; include 'includes/header.php';
$f = $pdo->query("SELECT foto FROM keluarga ORDER BY urutan,id LIMIT 1")->fetch(); ?>
<section class="hero">
  <h1>Selamat Datang di Website Profil Saya</h1>
  <p>Saya <strong><?= e(NAMA) ?></strong>, mahasiswa <?= e(PRODI) ?>. Website ini berisi profil saya dan keluarga, video, galeri foto, serta berita pilihan.</p>
</section>
<section class="cards">
  <a class="card" href="profil.php"><h3>Profil</h3><p>Profil saya dan keluarga</p></a>
  <a class="card" href="audio-video.php"><h3>Audio Video</h3><p>Video perkenalan &amp; lagu favorit</p></a>
  <a class="card" href="galeri.php"><h3>Galeri</h3><p>16 foto saya, keluarga, serta teman" saya dan foto lainya</p></a>
  <a class="card" href="berita.php"><h3>Berita</h3><p>5 kategori, 25 berita</p></a>
  <a class="card" href="about.php"><h3>About</h3><p>Tentang website ini</p></a>
</section>
<?php include 'includes/footer.php'; ?>
