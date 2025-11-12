<?php
require '../auth.php';
require '../db_connect.php';

$query = "SELECT * FROM tb_menu ORDER BY id ASC";
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Menu - ZuhdiFood</title>
    <link rel="stylesheet" href="/dasarWeb/uts/crud/css/style.css">

</head>
<body>
    <header class="navbar">🍽️ Tambah Menu ZuhdiFood</header>

    <main class="container">
        <div class="top-bar">
            <h2>Daftar Menu</h2>
            <div class="btn-group">
                <a href="../dashboard.php" class="btn-secondary">← Kembali ke Dashboard</a>
                <a href="add_menu.php" class="btn-primary">+ Tambah Menu</a>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Menu</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= ($row['nama']) ?></td>
                    <td><?= ($row['deskripsi']) ?></td>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="../img/<?= ($row['gambar']) ?>" width="80" class="img-thumb">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit_menu.php?id=<?= $row['id'] ?>" class="btn-warning">Edit</a>
                        <a href="delete_menu.php?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

</body>
</html>
