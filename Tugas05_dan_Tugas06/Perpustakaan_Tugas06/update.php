<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['id'];
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = (int) $_POST['tahun_terbit'];
    $kategori = trim($_POST['kategori']);
    $stok = (int) $_POST['stok'];

    // Validasi data
    if (
        $id <= 0 ||
        $judul === "" ||
        $penulis === "" ||
        $penerbit === "" ||
        $kategori === "" ||
        $tahun <= 0 ||
        $stok < 0
    ) {
        exit("Data tidak valid. Stok tidak boleh kurang dari 0.");
    }

    // Memperbarui data buku
    $stmt = $koneksi->prepare(
        "UPDATE buku SET judul=?, penulis=?, penerbit=?,
        tahun_terbit=?, kategori=?, stok=? WHERE id=?"
    );

    $stmt->bind_param(
        "sssisii",
        $judul,
        $penulis,
        $penerbit,
        $tahun,
        $kategori,
        $stok,
        $id
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . $stmt->error;
    }
}
?>
