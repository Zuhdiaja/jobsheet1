<?php
require '../auth.php';
require '../db_connect.php';

$id = $_GET['id'];
$query = "SELECT * FROM tb_menu WHERE id = $id";
$result = pg_query($conn, $query);
$data = pg_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $data['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp_name, "../img/" . $gambar);
    }

    $update = "UPDATE tb_menu SET nama='$nama', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
    $result = pg_query($conn, $update);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="css/form.css">
</head>

<body>
    <header class="navbar">Edit Menu ZuhdiFood</header>

    <div class="form-container">
        <h2>Edit Menu</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Menu:</label>
                <input type="text" name="nama" value="<?php echo ($data['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="deskripsi" required><?php echo ($data['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Baru (opsional):</label>
                <input type="file" name="gambar" accept="image/*">
                <img src="../img/<?php echo ($data['gambar']) ?>" class="preview-img" alt="Gambar Saat Ini">
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-submit">Update</button>
                <a href="index.php" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</body>

</html>