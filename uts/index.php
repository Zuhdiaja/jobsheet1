<?php
include('db_connect.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>ZuhdiFood - Home</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <h1 class="logo">🍽️ ZuhdiFood</h1>
            <ul>
                <li><a href="index.php" >Home</a></li>
                <li><a href="about.html">About</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-isi">
            <h2>Selamat Datang di ZuhdiFood</h2>
            <p>Temukan berbagai resep dan inspirasi makanan lezat dari seluruh dunia!</p>
            <a href="about.php" class="btn">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <br><br><hr>

    <section class="menu">
        <h2>Menu Favorit</h2>
        <div class="menu-container">
            <?php
            $query = "SELECT * FROM tb_menu";
            $result = pg_query($conn, $query);

            if (!$result) {
                echo "<p>Gagal mengambil data menu.</p>";
            } else {
                while ($row = pg_fetch_assoc($result)) {
                    echo "
                    <div class='menu-item'>
                        <img src='img/{$row['gambar']}' alt='{$row['nama']}'>
                        <h3>{$row['nama']}</h3>
                        <p>{$row['deskripsi']}</p>
                    </div>
                    ";
                }
            }

            pg_close($conn);
            ?>
        </div>
    </section>

    <footer>
        <p>© 2025 ZuhdiFood. Hak dilindungi.</p>
    </footer>
</body>
</html>
