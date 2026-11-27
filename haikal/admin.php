<?php
require 'includes/config.php';
if (isset($_GET['keluar'])) { session_destroy(); header('Location: admin.php'); exit; }
if (isset($_POST['pass'])) { if ($_POST['pass'] === ADMIN_PASS) $_SESSION['adm'] = 1; else $err = 'Password salah'; }
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin</title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="wrap">
<?php
if (empty($_SESSION['adm'])) { ?>
<h1>Login Admin</h1><?= isset($err) ? '<p style="color:red">'.e($err).'</p>' : '' ?>
<form method="post" class="adm"><label>Password</label><input type="password" name="pass" autofocus><button>Masuk</button></form>
</main></body></html><?php exit; }

function up($f, $dir, $ext, $i = null) {
    $n = $i === null ? ($_FILES[$f]['name'] ?? '') : ($_FILES[$f]['name'][$i] ?? '');
    $t = $i === null ? ($_FILES[$f]['tmp_name'] ?? '') : ($_FILES[$f]['tmp_name'][$i] ?? '');
    $er = $i === null ? ($_FILES[$f]['error'] ?? 4) : ($_FILES[$f]['error'][$i] ?? 4);
    if ($n === '' || $er !== 0) return null;
    $x = strtolower(pathinfo($n, PATHINFO_EXTENSION));
    if (!in_array($x, $ext)) return null;
    $new = uniqid() . '.' . $x;
    return move_uploaded_file($t, __DIR__."/uploads/$dir/$new") ? $new : null;
}
$IMG = ['jpg','jpeg','png','webp'];
$m = $_GET['m'] ?? 'keluarga'; $msg = '';
$tbl = ['keluarga'=>'keluarga','galeri'=>'galeri','media'=>'media','berita'=>'berita'];
if (isset($_GET['del']) && isset($tbl[$m])) {
    $pdo->prepare("DELETE FROM {$tbl[$m]} WHERE id=?")->execute([(int)$_GET['del']]);
    header("Location: admin.php?m=$m"); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    if ($m === 'keluarga') {
        $id = (int)($_POST['id'] ?? 0); $foto = up('foto', 'foto', $IMG);
        if ($id) {
            $pdo->prepare("UPDATE keluarga SET urutan=?,judul=? WHERE id=?")->execute([(int)$_POST['urutan'], $_POST['judul'], $id]);
            if ($foto) $pdo->prepare("UPDATE keluarga SET foto=? WHERE id=?")->execute([$foto, $id]);
            $pdo->prepare("DELETE FROM keluarga_data WHERE keluarga_id=?")->execute([$id]);
        } else {
            if (!$foto) $foto = 'default.jpg';
            $pdo->prepare("INSERT INTO keluarga(urutan,judul,foto) VALUES(?,?,?)")->execute([(int)$_POST['urutan'], $_POST['judul'], $foto]);
            $id = $pdo->lastInsertId();
        }
        foreach ($_POST['label'] as $i => $l) if (trim($l) !== '')
            $pdo->prepare("INSERT INTO keluarga_data(keluarga_id,label,nilai) VALUES(?,?,?)")->execute([$id, $l, $_POST['nilai'][$i]]);
        $msg = 'Profil tersimpan.';
    } elseif ($m === 'galeri') {
        $c = 0;
        foreach (($_FILES['foto']['name'] ?? []) as $i => $_) {
            $f = up('foto', 'foto', $IMG, $i);
            if ($f) { $pdo->prepare("INSERT INTO galeri(foto,keterangan) VALUES(?,?)")->execute([$f, $_POST['ket']]); $c++; }
        }
        $msg = "$c foto ditambahkan.";
    } elseif ($m === 'media') {
        $jenis = $_POST['jenis'];
        $f = up('file', $jenis, $jenis === 'video' ? ['mp4','webm'] : ['mp3','ogg','wav','m4a']);
        if (!$f) $f = basename(trim($_POST['manual']));
        if ($f) { $pdo->prepare("INSERT INTO media(jenis,judul,file) VALUES(?,?,?)")->execute([$jenis, $_POST['judul'], $f]); $msg = 'Media tersimpan.'; }
        else $msg = 'Gagal: pilih file atau isi nama file manual.';
    } elseif ($m === 'berita') {
        $g = up('gambar', 'berita', $IMG) ?: '';
        $pdo->prepare("INSERT INTO berita(kategori,judul,isi,gambar,sumber,tanggal) VALUES(?,?,?,?,?,?)")
            ->execute([$_POST['kategori'], $_POST['judul'], $_POST['isi'], $g, $_POST['sumber'], $_POST['tanggal']]);
        $msg = 'Berita tersimpan.';
    }
}
?>
<h1>Panel Admin</h1>
<div class="sub"><a href="admin.php?m=keluarga">Profil Keluarga</a><a href="admin.php?m=galeri">Galeri</a>
<a href="admin.php?m=media">Audio Video</a><a href="admin.php?m=berita">Berita</a><a href="index.php">Lihat Web</a><a href="admin.php?keluar=1">Keluar</a></div>
<?= $msg ? '<p style="background:#d4f5d4;padding:10px;border-radius:6px">'.e($msg).'</p>' : '' ?>

<?php if ($m === 'keluarga'):
  $ed = null; $dat = [];
  if (isset($_GET['edit'])) { $q=$pdo->prepare("SELECT * FROM keluarga WHERE id=?"); $q->execute([(int)$_GET['edit']]); $ed=$q->fetch();
    $q=$pdo->prepare("SELECT label,nilai FROM keluarga_data WHERE keluarga_id=? ORDER BY id"); $q->execute([(int)$_GET['edit']]); $dat=$q->fetchAll(); }
  $def = ['Nama Lengkap','Tempat Tanggal Lahir','Jenis Kelamin','NIM / Pendidikan','Prodi / Pekerjaan','Alamat','Asal Daerah','Makanan Kesukaan','Hobi','Akun Sosmed'];
  if (!$dat) foreach ($def as $d) $dat[] = ['label'=>$d,'nilai'=>'']; ?>
<h2><?= $ed ? 'Edit' : 'Tambah' ?> Anggota Keluarga</h2>
<form method="post" enctype="multipart/form-data" class="adm"><input type="hidden" name="id" value="<?= $ed['id'] ?? 0 ?>">
<div class="g2"><div><label>Urutan (1 = kakak pertama, dst; Bapak/Mama terakhir)</label><input type="number" name="urutan" value="<?= e($ed['urutan'] ?? '') ?>" required></div>
<div><label>Judul sub-menu (mis. Kakak Pertama, Bapak)</label><input name="judul" value="<?= e($ed['judul'] ?? '') ?>" required></div></div>
<label>Foto profil (jpg/png/webp, disarankan &lt; 1 MB, rasio portrait)</label><input type="file" name="foto" accept="image/*">
<h3>10 Data Diri</h3>
<?php foreach ($dat as $d): ?><div class="g2"><input name="label[]" value="<?= e($d['label']) ?>"><input name="nilai[]" value="<?= e($d['nilai']) ?>" placeholder="isi"></div><?php endforeach; ?>
<button name="simpan" value="1">Simpan</button></form>
<h2>Daftar</h2><table><?php foreach ($pdo->query("SELECT * FROM keluarga ORDER BY urutan,id") as $r): ?>
<tr><td><?= $r['urutan'] ?>. <?= e($r['judul']) ?></td><td><a href="admin.php?m=keluarga&edit=<?= $r['id'] ?>">Edit</a> | <a href="admin.php?m=keluarga&del=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endforeach; ?></table>

<?php elseif ($m === 'galeri'): ?>
<h2>Upload Foto Galeri (boleh banyak sekaligus)</h2>
<form method="post" enctype="multipart/form-data" class="adm">
<label>Pilih foto</label><input type="file" name="foto[]" multiple accept="image/*" required>
<label>Keterangan (opsional)</label><input name="ket"><button name="simpan" value="1">Upload</button></form>
<?php $n = $pdo->query("SELECT COUNT(*) c FROM galeri")->fetch()['c']; ?><h2>Foto (<?= $n ?>/16)</h2>
<div class="galeri"><?php foreach ($pdo->query("SELECT * FROM galeri ORDER BY id") as $r): ?>
<div><img src="uploads/foto/<?= e($r['foto']) ?>" style="width:100%;aspect-ratio:3/4;object-fit:cover"><a href="admin.php?m=galeri&del=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></div><?php endforeach; ?></div>

<?php elseif ($m === 'media'): ?>
<h2>Tambah Video / Audio</h2>
<form method="post" enctype="multipart/form-data" class="adm">
<label>Jenis</label><select name="jenis"><option value="video">Video</option><option value="audio">Audio</option></select>
<label>Judul</label><input name="judul" required>
<label>Upload file (mp4/webm untuk video; mp3/ogg/wav/m4a untuk audio)</label><input type="file" name="file">
<label>ATAU nama file yang sudah di-upload manual lewat File Manager (mis. perkenalan.mp4)</label><input name="manual">
<button name="simpan" value="1">Simpan</button></form>
<h2>Daftar</h2><table><?php foreach ($pdo->query("SELECT * FROM media ORDER BY jenis,id") as $r): ?>
<tr><td><?= e($r['jenis']) ?></td><td><?= e($r['judul']) ?> (<?= e($r['file']) ?>)</td><td><a href="admin.php?m=media&del=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endforeach; ?></table>

<?php elseif ($m === 'berita'): ?>
<h2>Tambah Berita</h2>
<form method="post" enctype="multipart/form-data" class="adm">
<label>Kategori</label><select name="kategori"><?php foreach ($KATEGORI as $s=>$n): ?><option value="<?= $s ?>"><?= e($n) ?></option><?php endforeach; ?></select>
<label>Judul</label><input name="judul" required><label>Tanggal</label><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
<label>Isi berita (copy-paste)</label><textarea name="isi" rows="10" required></textarea>
<label>Gambar (opsional)</label><input type="file" name="gambar" accept="image/*">
<label>Sumber (link asli berita)</label><input type="url" name="sumber" required placeholder="https://...">
<button name="simpan" value="1">Simpan</button></form>
<h2>Jumlah per kategori</h2><table><?php foreach ($KATEGORI as $s=>$n): $c=$pdo->query("SELECT COUNT(*) c FROM berita WHERE kategori='$s'")->fetch()['c']; ?>
<tr><td><?= e($n) ?></td><td><?= $c ?>/5</td></tr><?php endforeach; ?></table>
<h2>Daftar</h2><table><?php foreach ($pdo->query("SELECT id,kategori,judul FROM berita ORDER BY kategori,id") as $r): ?>
<tr><td><?= e($r['kategori']) ?></td><td><?= e($r['judul']) ?></td><td><a href="admin.php?m=berita&del=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endforeach; ?></table>
<?php endif; ?>
</main></body></html>
