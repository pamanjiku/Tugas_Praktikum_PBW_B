<?php
require_once "koneksi.php";

$keyword = trim($_GET['keyword'] ?? '');
$urut = $_GET['urut'] ?? 'id_asc';

// Pilihan pengurutan
$daftar_urut = [
    'id_asc' => 'id ASC',
    'judul_asc' => 'judul ASC',
    'judul_desc' => 'judul DESC',
    'tahun_asc' => 'tahun_terbit ASC',
    'tahun_desc' => 'tahun_terbit DESC'
];

// Validasi pilihan pengurutan
if (!array_key_exists($urut, $daftar_urut)) {
    $urut = 'id_asc';
}

$order = $daftar_urut[$urut];

// Pencarian dan pengurutan
if ($keyword !== '') {
    $stmt = $koneksi->prepare(
        "SELECT * FROM buku
         WHERE judul LIKE ? OR penulis LIKE ?
         ORDER BY $order"
    );

    $cari = "%" . $keyword . "%";
    $stmt->bind_param("ss", $cari, $cari);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $koneksi->query(
        "SELECT * FROM buku ORDER BY $order"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Perpustakaan</h1>
        <p>Sistem Pengelolaan Data Buku</p>
    </div>

    <div class="card">

        <h2 style="margin-bottom:20px;">Daftar Buku</h2>

        <a href="create.php" class="btn">+ Tambah Buku</a>

        <form method="GET" action="index.php">

            <input
                type="text"
                name="keyword"
                placeholder="Cari judul atau penulis buku..."
                value="<?= htmlspecialchars($keyword); ?>"
            >

            <select name="urut">
                <option value="id_asc" <?= $urut == 'id_asc' ? 'selected' : ''; ?>>
                    Urutan Default
                </option>

                <option value="judul_asc" <?= $urut == 'judul_asc' ? 'selected' : ''; ?>>
                    Judul A-Z
                </option>

                <option value="judul_desc" <?= $urut == 'judul_desc' ? 'selected' : ''; ?>>
                    Judul Z-A
                </option>

                <option value="tahun_asc" <?= $urut == 'tahun_asc' ? 'selected' : ''; ?>>
                    Tahun Terlama
                </option>

                <option value="tahun_desc" <?= $urut == 'tahun_desc' ? 'selected' : ''; ?>>
                    Tahun Terbaru
                </option>
            </select>

            <button type="submit" class="btn">Cari / Urutkan</button>

            <a href="index.php" class="btn btn-secondary">Reset</a>

        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php if ($query->num_rows > 0) { ?>

                <?php while ($data = $query->fetch_assoc()) { ?>

                <tr>
                    <td><?= $data['id']; ?></td>
                    <td><?= htmlspecialchars($data['judul']); ?></td>
                    <td><?= htmlspecialchars($data['penulis']); ?></td>
                    <td><?= htmlspecialchars($data['penerbit']); ?></td>
                    <td><?= $data['tahun_terbit']; ?></td>
                    <td><?= htmlspecialchars($data['kategori']); ?></td>
                    <td><?= $data['stok']; ?></td>

                    <td>
                        <a class="action-link" href="edit.php?id=<?= $data['id']; ?>">
                            Edit
                        </a> |

                        <a class="action-link"
                           href="delete.php?id=<?= $data['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" style="text-align:center;">
                        Buku tidak ditemukan.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>
</div>

</body>
</html>
