<?php
$halaman = 'about'; $judul_halaman = 'About';
include 'includes/header.php';
?>
<h1>About</h1>
<section class="kartu about-deskripsi">
  <h2>Tentang Website</h2>
  <p>Website profil ini dibuat menggunakan PHP dengan struktur modular: setiap menu memiliki halaman sendiri (.php) dan bagian yang berulang (header, footer, data) dipisah ke folder <code>includes</code>.</p>
  <p>Selain itu, website ini juga menampilkan data diri saya dan keluarga, daftar berita dari berbagai kategori, serta daftar lagu favorit saya.</p>
</section>
<section class="kartu about-profil">
  <h2>Tentang Saya</h2>
  <div class="about-data">
    <img src="assets/img/about-putri.jpg" alt="Putri Latifa Massa di lapangan">
    <table class="data">
      <tr><td>Nama</td><td>Putri Latifa Massa</td></tr>
      <tr><td>NIM</td><td>16325037</td></tr>
      <tr><td>Program Studi</td><td>D3 Manajemen Informatika</td></tr>
      <tr><td>Kampus</td><td>Politeknik Negeri Fakfak</td></tr>
      <tr><td>Mata Kuliah</td><td>Pemrograman Berbasis Web</td></tr>
      <tr><td>Dosen Pengampu</td><td>Ardhyansyah Mualo, S.Kom., M.T</td></tr>
    </table>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
