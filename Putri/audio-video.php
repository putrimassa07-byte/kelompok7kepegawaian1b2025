<?php
$halaman = 'audio-video'; $judul_halaman = 'Audio Video';
include 'includes/header.php';
?>
<h1>Audio Video</h1>
<div class="audio-video-grid">
<section class="kartu">
  <h2>Video Perkenalan Diri</h2>
 <iframe src="https://drive.google.com/file/d/1TiWuDO_uH9dVJiCAcRQ0p5sYYTL-QSre/preview"
        width="640" height="360" allow="autoplay" allowfullscreen></iframe>
  <?php if ($youtube_id): ?>
    <h2>Video YouTube</h2>
    <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($youtube_id) ?>" allowfullscreen></iframe>
  <?php endif; ?>
</section>
<section class="kartu">
  <h2>Lagu Favorit</h2>
  <?php foreach ($lagu as $l): ?>
    <div class="lagu">
      <strong><?= htmlspecialchars($l['judul']) ?></strong>
      <audio controls preload="metadata">
        <source src="assets/audio/<?= htmlspecialchars(rawurlencode($l['file']), ENT_QUOTES, 'UTF-8') ?>" type="audio/mpeg">
        Browser tidak mendukung audio.
      </audio>
    </div>
  <?php endforeach; ?>
</section>
</div>
<?php include 'includes/footer.php'; ?>
