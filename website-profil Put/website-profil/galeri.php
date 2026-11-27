<?php
$halaman = 'galeri'; $judul_halaman = 'Galeri';
$foto_galeri = [
  'Foto 1.jpg',
  'Foto 2.jpg',
  'Foto 3.jpg',
  'Foto 4.jpg',
  'Foto 5.jpg',
  'Foto 6.jpg',
  'Foto 7.jpg',
  'Foto 8.jpg',
  'Foto 9.jpg',
  'Foto 10.jpg',
  'Foto 11.jpg',
  'Foto 12.jpg',
  'Foto 13.jpg',
  'Foto 14.jpg',
  'Foto 15.jpg',
  'Foto 16.jpg',
  // Tambahkan nama file foto berikutnya di sini.
];
include 'includes/header.php';
?>
<h1>Galeri Keluarga (<?= count($foto_galeri) ?> Foto)</h1>
<p style="margin-bottom:14px">Klik foto untuk memperbesar, lalu geser kiri/kanan atau pakai tombol panah.</p>
<div class="galeri">
  <?php foreach ($foto_galeri as $i => $foto): ?>
    <img src="assets/img/galeri/<?= rawurlencode($foto) ?>" alt="Foto <?= $i + 1 ?>" loading="lazy" onerror="this.src='assets/img/placeholder.svg'">
  <?php endforeach; ?>
</div>
<?php if (!$foto_galeri): ?>
  <p>Belum ada foto. Tambahkan gambar ke folder assets/img/galeri.</p>
<?php endif; ?>
<div id="lightbox">
  <button id="lb-prev" aria-label="Sebelumnya">&#8249;</button>
  <img id="lb-img" alt="">
  <button id="lb-next" aria-label="Berikutnya">&#8250;</button>
  <button id="lb-tutup" aria-label="Tutup">&times;</button>
  <div id="lb-info"></div>
</div>
<script src="assets/js/galeri.js"></script>
<?php include 'includes/footer.php'; ?>
