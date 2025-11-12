<?php
require '../auth.php';
require '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp_name, "../img/" . $gambar);

    $query = "INSERT INTO tb_menu (nama, deskripsi, gambar) VALUES ('$nama', '$deskripsi', '$gambar')";
    $result = pg_query($conn, $query);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan menu.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="css/form.css">
</head>
<body>
    <header class="navbar">🍽️ Tambah Menu ZuhdiFood</header>

    <div class="form-container">
        <h2>Tambah Menu Baru</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Menu:</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="deskripsi" required></textarea>
            </div>

            <div class="form-group">
                <label>Gambar:</label>
                <input type="file" name="gambar" accept="image/*" required>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="index.php" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
