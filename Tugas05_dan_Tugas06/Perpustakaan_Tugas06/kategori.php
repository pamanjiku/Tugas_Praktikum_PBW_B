<?php
require_once "koneksi.php";

// Menampilkan seluruh kategori
$query = $koneksi->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Kelola Kategori</h1>
        <p>Pengelolaan Kategori Buku Perpustakaan</p>
    </div>

    <div class="card">

        <h2>Tambah Kategori</h2>

        <form method="POST" action="simpan_kategori.php">
            <input
                type="text"
                name="nama_kategori"
                placeholder="Masukkan nama kategori"
                maxlength="50"
                required
            >

            <button type="submit" class="btn">
                Tambah Kategori
            </button>
        </form>

        <h2 style="margin-top:25px;">Daftar Kategori</h2>

        <table>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php if ($query->num_rows > 0) { ?>
                <?php $no = 1; ?>

                <?php while ($data = $query->fetch_assoc()) { ?>
                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?= htmlspecialchars($data['nama_kategori']); ?>
                    </td>

                    <td>
                        <a class="action-link"
                           href="edit_kategori.php?id=<?= $data['id']; ?>">
                            Edit
                        </a> |

                        <a class="action-link"
                           href="hapus_kategori.php?id=<?= $data['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>

            <?php } else { ?>
                <tr>
                    <td colspan="3" style="text-align:center;">
                        Belum ada kategori.
                    </td>
                </tr>
            <?php } ?>

        </table>

        <br>

        <a href="index.php" class="btn btn-secondary">
            Kembali ke Daftar Buku
        </a>

    </div>
</div>

</body>
</html>
