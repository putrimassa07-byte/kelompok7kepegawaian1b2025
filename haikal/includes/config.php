<?php
// ====== UBAH BAGIAN INI SESUAI HOSTING ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_profil');
define('DB_USER', 'root');
define('DB_PASS', '');
define('ADMIN_PASS', 'hgrtwersdfgshjashagkjashkjhjhsadbfhbfh');   
define('NAMA', 'HAIKAL MUHAMMAD AMIN');
define('PRODI', 'Manajemen Informatika');
// ============================================
session_start();
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) { die('Koneksi database gagal. Cek includes/config.php'); }

$KATEGORI = [
    'it' => 'IT', 'ai' => 'AI', 'politik' => 'Politik Indonesia',
    'pemrograman' => 'Pemrograman', 'lifestyle' => 'Lifestyle (Keindahan Papua)'
];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
