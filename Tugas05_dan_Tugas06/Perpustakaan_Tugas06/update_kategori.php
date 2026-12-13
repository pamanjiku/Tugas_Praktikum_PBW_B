<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST['id'] ?? 0);
    $nama_kategori = trim($_POST['nama_kategori'] ?? '');

    if ($id <= 0 || $nama_kategori === '') {
        exit("Data kategori tidak valid.");
    }

    $stmt = $koneksi->prepare(
        "UPDATE kategori SET nama_kategori = ? WHERE id = ?"
    );

    $stmt->bind_param("si", $nama_kategori, $id);

    if ($stmt->execute()) {
        header("Location: kategori.php");
        exit;
    } else {
        if ($stmt->errno == 1062) {
            exit("Nama kategori sudah tersedia.");
        }

        exit("Gagal mengubah kategori: " . $stmt->error);
    }
}

header("Location: kategori.php");
exit;
?>
