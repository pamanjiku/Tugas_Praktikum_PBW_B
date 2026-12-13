<?php
require_once "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

// Validasi ID
if ($id <= 0) {
    exit("ID buku tidak valid.");
}

// Query untuk menghapus data
$stmt = $koneksi->prepare("DELETE FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . $stmt->error;
}
?>
