<?php
require_once "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    exit("ID kategori tidak valid.");
}

$stmt = $koneksi->prepare(
    "SELECT * FROM kategori WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Kategori tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Edit Kategori</h1>
        <p>Ubah Nama Kategori Buku</p>
    </div>

    <div class="card">

        <form method="POST" action="update_kategori.php">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id']; ?>"
            >

            <label>Nama Kategori</label>

            <input
                type="text"
                name="nama_kategori"
                value="<?= htmlspecialchars($data['nama_kategori']); ?>"
                maxlength="50"
                required
            >

            <button type="submit" class="btn">
                Simpan Perubahan
            </button>

            <a href="kategori.php" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

</body>
</html>
