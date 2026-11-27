<?php
// DATA ANGGOTA KELUARGA (urut: Bapak, Mama, lalu kakak pertama dst, terakhir kamu).
// Tiap anggota WAJIB 10 data diri. Ubah isi sesuai keluargamu, tambah/kurangi anggota sesuai jumlah saudara.
$keluarga = [
  'bapak' => ['label'=>'Bapak', 'foto'=>'Bapak.jpeg', 'data'=>[
    'Nama Lengkap'=>'Mahfud Massa', 'Jenis Kelamin'=>'Laki-laki', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 12 Juli 1983',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SD', 'Pekerjaan'=>'Petani',
    'Hobi'=>'Menanam', 'Warna Kesukaan'=>'Biru', 'Umur'=>'43']],

  'mama' => ['label'=>'Mama', 'foto'=>'Maa.jpeg', 'data'=>[
    'Nama Lengkap'=>'Aisa Massa', 'Jenis Kelamin'=>'Perempuan', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 1 Januari 1985',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SD', 'Pekerjaan'=>'Mengurus Rumah Tangga',
    'Hobi'=>'Masak', 'Warna Kesukaan'=>'Merah', 'Umur'=>'41']],

  'kakak-1' => ['label'=>'Anak Ke1', 'foto'=>'Anak 1.jpeg', 'data'=>[
    'Nama Lengkap'=>'Hadal Massa', 'Jenis Kelamin'=>'aperempuan', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 03 Agustus 2000',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SMA', 'Pekerjaan'=>'Pelajar/Mahasiswa',
    'Hobi'=>'Scroll', 'Makanan Kesukaan'=>'Bakso', 'Umur'=>'26']],

  'kakak-2' => ['label'=>'Anak Ke2', 'foto'=>'Anak 2.jpeg', 'data'=>[
    'Nama Lengkap'=>'Umar Massa', 'Jenis Kelamin'=>'Laki-Laki', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 16 April 2002',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SMA', 'Pekerjaan'=>'Pengangguran',
    'Hobi'=>'Mancing', 'Makanan Kesukaan'=>'Ikan Bakar', 'Umur'=>'24']],

  'kakak-3' => ['label'=>'Anak Ke3', 'foto'=>'Anak 3.jpeg', 'data'=>[
    'Nama Lengkap'=>'Haruna  Massa', 'Jenis Kelamin'=>'Laki-Laki', 'Tempat, Tanggal Lahir'=>'Gulli-Guli, 10 Agustus 2004',
    'Alamat'=>'Tanama', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'Diploma', 'Pekerjaan'=>'Pengangguran',
    'Hobi'=>'Futsal', 'Makanan Kesukaan'=>'Nasi Goreng', 'Umur'=>'22']],

  'saya' => ['label'=>'Anak Ke4', 'foto'=>'Foto Saya.jpeg', 'data'=>[
    'Nama Lengkap'=>'Putri Latifa Massa', 'NIM'=>'16325037', 'Program Studi'=>'D3 Manajemen Informatika',
    'Kampus'=>'Politeknik Negeri Fakfak', 'Kelas'=>'2B', 'Jenis Kelamin'=>'Perempuan',
    'Alamat'=>'Tanama', 'Asal Daerah'=>'Saram Timur', 'Hobi'=>'Scroll', 'Makanan Kesukaan'=>'Papeda']],

  'Adik-1' => ['label'=>'Anak Ke5', 'foto'=>'Anak 5.jpeg', 'data'=>[
    'Nama Lengkap'=>'A. Jefri Massa', 'Jenis Kelamin'=>'Laki-Laki', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 04 Agustus 2009',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SMP', 'Pekerjaan'=>'Pelajar',
    'Hobi'=>'Lari', 'Makanan Kesukaan'=>'Telur Rebus', 'Umur'=>'19']],

  'Adik-2' => ['label'=>'Anak Ke6', 'foto'=>'Anak 6.jpeg', 'data'=>[
    'Nama Lengkap'=>'Asna Massa', 'Jenis Kelamin'=>'Perempuan', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 12 Juli 2011',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'SMP', 'Pekerjaan'=>'Pelajar',
    'Hobi'=>'Main Bola', 'Makanan Kesukaan'=>'Mie Goreng', 'Umur'=>'15']],

  'Adik-3' => ['label'=>'Anak Ke7', 'foto'=>'Anak 7.jpeg', 'data'=>[
    'Nama Lengkap'=>'Fariz Massa', 'Jenis Kelamin'=>'Laki-Laki', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 16 Januari 2017',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'Taman Kanak-Kanak', 'Pekerjaan'=>'Pelajar',
    'Hobi'=>'Bermain', 'Makanan Kesukaan'=>'Nasi Kuning', 'Umur'=>'7']],

  'Adik-4' => ['label'=>'Anak Ke8', 'foto'=>'Anak 8.jpeg', 'data'=>[
    'Nama Lengkap'=>'Boky Zahra Massa', 'Jenis Kelamin'=>'Perempuan', 'Tempat, Tanggal Lahir'=>'Guli-Guli, 12 Juni 2021',
    'Alamat'=>'Guli-Guli', 'Asal Daerah'=>'Seram Timur', 'Pendidikan Terakhir'=>'Taman Kanak-Kanak', 'Pekerjaan'=>'Pelajar',
    'Hobi'=>'Bermain', 'Makanan Kesukaan'=>'Mie Telur', 'Umur'=>'5']],
];

// KATEGORI BERITA (5 kategori x 5 berita = 25 file di folder /berita)
$kategori = [
  'it'          => 'IT',
  'ai'          => 'AI',
  'politik'     => 'Politik Indonesia',
  'pemrograman' => 'Pemrograman',
  'lifestyle'   => 'Lifestyle (Keindahan Indonesia Timur )',
];

$lagu = [
  ['judul'=>'Teh Hijau', 'file'=>'Teh Hijau.mp3'],
  ['judul'=>'Monocrom', 'file'=>'Monocrom.mp3'],
  ['judul'=>'Dont Let Go', 'file'=>'Dont Let Go.mp3'],
  ['judul'=>'Never Change', 'file'=>'Never Change.mp3'],
  ['judul'=>'Birds Call Your Name', 'file'=>'Birds Call Your Name.mp3'],
];


// ID video YouTube (mis. dari https://youtu.be/XXXXXXXXXXX), kosongkan jika tidak dipakai
$youtube_id = 'orqrOqn_GjI';
