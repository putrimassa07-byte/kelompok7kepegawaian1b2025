<?php
$page_title = "Galeri Foto (16 Koleksi)";
include 'includes/header.php';

// Ganti class di bawah menjadi 'orientation-landscape' ATAU 'orientation-portrait' sesuai foto Anda
$orientasi_galeri = "orientation-portrait"; 

$daftar_foto = [
    ["file" => "galeri_1.jpg",  "caption" => "Foto Bapak"],
    ["file" => "galeri_2.jpg",  "caption" => "Foto Mama"],
    ["file" => "galeri_3.jpg",  "caption" => "Foto Kakak Pertama"],
    ["file" => "galeri_4.jpg",  "caption" => "Foto Diri Sendiri (Difotokan Orang)"],
    ["file" => "galeri_2.jpeg",  "caption" => "Foto Adik"],
    ["file" => "galeri_5.jpg",  "caption" => "Foto Keluarga Lengkap"],
    ["file" => "galeri_6.jpg",  "caption" => "Momen Kumpul Keluarga Besar di Rumah Waktu Natal"],
    ["file" => "galeri_7.jpg",  "caption" => "Momen Natal bersama Almarhum Oyang Tercinta 24 Desember 2019"],
    ["file" => "galeri_8.jpg",  "caption" => "Acara Pernikahan Mama Bong"],
    ["file" => "galeri_9.jpg",  "caption" => "Moment Libura Bersama Keluarga Besar"],
    ["file" => "galeri_10.jpg", "caption" => "Ulang Tahun Bapak"],
    ["file" => "galeri_11.jpg", "caption" => "Tim Live Streaming"],
    ["file" => "galeri_12.jpg", "caption" => "Foto bersama Himpunan Mahasiswa MI"],
    ["file" => "galeri_13.jpg", "caption" => "Foto Tim Kaderisasi"],
    ["file" => "galeri_14.jpg", "caption" => "Foto Waktu Jadi Pemeran Drama Jalan Salib"],
    ["file" => "galeri_15.jpg", "caption" => "Foto Ijazah SMP"],
    ["file" => "galeri_16.jpg", "caption" => "Waktu Bolos Di SMA"]
];
?>
<section class="gallery-section">
    <h2>Galeri Foto Pribadi & Keluarga (16 Foto)</h2>
    <p>Klik pada salah satu foto untuk membuka tampilan penuh, lalu klik panah atau geser (swipe) kiri dan kanan.</p>

    <section class="gallery-grid <?php echo $orientasi_galeri; ?>">
        <?php foreach ($daftar_foto as $index => $foto): ?>
            <figure class="gallery-item" data-index="<?php echo $index; ?>">
                <img src="assets/img/<?php echo $foto['file']; ?>" alt="<?php echo $foto['caption']; ?>">
                <figcaption><?php echo ($index + 1) . ". " . $foto['caption']; ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </section>
</section>

<dialog class="lightbox-modal">
    <section class="lightbox-content">
        <button type="button" class="btn-close" aria-label="Tutup">×</button>
        <button type="button" class="btn-prev" aria-label="Sebelumnya">❮</button>
        <img src="" alt="Preview Foto" class="lightbox-img">
        <button type="button" class="btn-next" aria-label="Selanjutnya">❯</button>
        <p class="lightbox-caption"></p>
    </section>
</dialog>

<?php include 'includes/footer.php'; ?>