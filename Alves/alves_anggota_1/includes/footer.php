<?php
$base_path = basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'berita_detail' ? '../' : '';
?>
    </main>
    <footer class="site-footer">
        <p>© <?php echo date('Y'); ?> Website Profil Mahasiswa. Dibuat dengan PHP Modular.</p>
    </footer>
    <script src="<?php echo $base_path; ?>assets/js/script.js"></script>
</body>
</html>