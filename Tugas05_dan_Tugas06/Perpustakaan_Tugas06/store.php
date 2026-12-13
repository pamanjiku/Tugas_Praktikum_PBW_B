<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = (int) $_POST['tahun_terbit'];
    $kategori = trim($_POST['kategori']);
    $stok = (int) $_POST['stok'];

    // Validasi data
    if (
        $judul === "" ||
        $penulis === "" ||
        $penerbit === "" ||
        $kategori === "" ||
        $tahun <= 0 ||
        $stok < 0
    ) {
        exit("Data tidak valid. Stok tidak boleh kurang dari 0.");
    }

    // Menyimpan data buku
    $stmt = $koneksi->prepare(
        "INSERT INTO buku
        (judul, penulis, penerbit, tahun_terbit, kategori, stok)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssisi",
        $judul,
        $penulis,
        $penerbit,
        $tahun,
        $kategori,
        $stok
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan buku: " . $stmt->error;
    }
}
?>
