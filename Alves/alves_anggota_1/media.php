<?php
$page_title = "Audio dan Video";
include 'includes/header.php';
?>
<section class="media-section">
    <h2>Video Perkenalan Diri (Kamera Belakang - Landscape - 3 Menit)</h2>
    <article class="video-wrapper">
        <video controls class="landscape-video" poster="assets/img/galeri_4.jpg">
            <source src="assets/media/video_perkenalan.mp4" type="video/mp4">
            Browser Anda tidak mendukung pemutar video HTML5.
        </video>
        <p><strong>Catatan:</strong> Video perkenalan diri direkam menggunakan kamera belakang HP dalam posisi landscape (durasi maksimal 3 menit).</p>
    </article>

    <hr class="divider">

    <h2>Daftar Lagu Kesukaan (Audio Playlist)</h2>
    <section class="audio-list">
        <article class="audio-item">
            <p><strong>1. Lagu Kesukaan Pertama - Judul Lagu & Penyanyi</strong></p>
            <audio controls class="audio-player">
                <source src="assets/media/lagu_favorit_1.mp3" type="audio/mpeg">
                Browser Anda tidak mendukung pemutar audio.
            </audio>
        </article>

        <article class="audio-item">
            <p><strong>2. Lagu Kesukaan Kedua - Judul Lagu & Penyanyi</strong></p>
            <audio controls class="audio-player">
                <source src="assets/media/lagu_favorit_2.mp3" type="audio/mpeg">
                Browser Anda tidak mendukung pemutar audio.
            </audio>
        </article>

        <article class="audio-item">
            <p><strong>3. Lagu Kesukaan Ketiga - Judul Lagu & Penyanyi</strong></p>
            <audio controls class="audio-player">
                <source src="assets/media/lagu_favorit_3.mp3" type="audio/mpeg">
                Browser Anda tidak mendukung pemutar audio.
            </audio>
        </article>
    </section>
</section>
<?php include 'includes/footer.php'; ?>