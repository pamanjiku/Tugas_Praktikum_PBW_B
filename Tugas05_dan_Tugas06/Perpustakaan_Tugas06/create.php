<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Perpustakaan</h1>
        <p>Sistem Pengelolaan Data Buku</p>
    </div>

    <div class="card">

        <h2 style="margin-bottom:25px;">Tambah Data Buku</h2>

        <form action="store.php" method="POST">

            <label>Judul Buku</label>
            <input type="text" name="judul"
                   placeholder="Masukkan judul buku" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                   placeholder="Masukkan nama penulis" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit"
                   placeholder="Masukkan nama penerbit" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   placeholder="Contoh: 2020" min="1" required>

            <label>Kategori</label>
            <input type="text" name="kategori"
                   placeholder="Contoh: Novel" required>

            <label>Stok</label>
            <input type="number" name="stok"
                   placeholder="Masukkan jumlah stok"
                   min="0" required>

            <button type="submit" class="btn">Simpan Buku</button>

            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
