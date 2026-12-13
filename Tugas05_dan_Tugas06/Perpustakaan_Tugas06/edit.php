<?php
require_once "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    exit("ID buku tidak valid.");
}

$stmt = $koneksi->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Data buku tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Perpustakaan</h1>
        <p>Sistem Pengelolaan Data Buku</p>
    </div>

    <div class="card">
        <h2 style="margin-bottom:25px;">Edit Data Buku</h2>

        <form action="update.php" method="POST">

            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <label>Judul Buku</label>
            <input type="text" name="judul"
                   value="<?= htmlspecialchars($data['judul']); ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                   value="<?= htmlspecialchars($data['penulis']); ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit"
                   value="<?= htmlspecialchars($data['penerbit']); ?>" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   value="<?= $data['tahun_terbit']; ?>"
                   min="1" required>

            <label>Kategori</label>
            <input type="text" name="kategori"
                   value="<?= htmlspecialchars($data['kategori']); ?>" required>

            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?= $data['stok']; ?>"
                   min="0" required>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>

</div>

</body>
</html>
