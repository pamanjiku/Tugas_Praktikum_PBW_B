<?php
require_once "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    exit("ID kategori tidak valid.");
}

// Mengambil nama kategori
$stmt = $koneksi->prepare(
    "SELECT nama_kategori FROM kategori WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Kategori tidak ditemukan.");
}

$nama_kategori = $data['nama_kategori'];

// Memeriksa apakah kategori masih digunakan oleh buku
$stmt = $koneksi->prepare(
    "SELECT COUNT(*) AS jumlah FROM buku WHERE kategori = ?"
);

$stmt->bind_param("s", $nama_kategori);
$stmt->execute();

$hasil = $stmt->get_result()->fetch_assoc();

if ($hasil['jumlah'] > 0) {
    exit("Kategori tidak dapat dihapus karena masih digunakan oleh buku.");
}

// Menghapus kategori
$stmt = $koneksi->prepare(
    "DELETE FROM kategori WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: kategori.php");
    exit;
}

echo "Gagal menghapus kategori: " . $stmt->error;
?>
