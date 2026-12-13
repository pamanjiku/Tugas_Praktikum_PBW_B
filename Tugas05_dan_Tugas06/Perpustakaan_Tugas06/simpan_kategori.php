<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_kategori = trim($_POST['nama_kategori'] ?? '');

    if ($nama_kategori === '') {
        exit("Nama kategori wajib diisi.");
    }

    $stmt = $koneksi->prepare(
        "INSERT INTO kategori (nama_kategori) VALUES (?)"
    );

    $stmt->bind_param("s", $nama_kategori);

    if ($stmt->execute()) {
        header("Location: kategori.php");
        exit;
    } else {
        if ($stmt->errno == 1062) {
            exit("Kategori sudah tersedia.");
        }

        exit("Gagal menyimpan kategori: " . $stmt->error);
    }
}

header("Location: kategori.php");
exit;
?>
