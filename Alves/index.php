<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Utama Kelompok</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; padding: 40px; text-align: center; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .grid-anggota { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px; }
        .card-anggota { display: block; padding: 20px; background: #0056b3; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .card-anggota:hover { background: #003d82; transform: translateY(-3px); }
    </style>
</head>
<body>
    <main class="container">
        <header>
            <h1>Portal Website Profil Kelompok</h1>
            <p>Silakan pilih nama anggota di bawah ini untuk membuka website profil masing-masing:</p>
        </header>
        
        <section class="grid-anggota">
            <!-- Link menggunakan relative path (tanpa http) -->
            <a href="alves_anggota_1/index.php" class="card-anggota">1. Alves Anggota 1</a>
            <a href="nama_anggota_2/index.php" class="card-anggota">2. Nama Anggota 2</a>
            <a href="nama_anggota_3/index.php" class="card-anggota">3. Nama Anggota 3</a>
            <a href="nama_anggota_4/index.php" class="card-anggota">4. Nama Anggota 4</a>
        </section>
    </main>
</body>
</html>