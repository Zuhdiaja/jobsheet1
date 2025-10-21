<html>
    <head>
    </head>
    <body>
        <h1>Keranjang Belanja</h1>

        <?php
            $beliNovel = $_COOKIE['beliNovel'];
            $beliBuku = $_COOKIE['beliBuku'];

            echo "Jumlah novel: " . $beliNovel . "<br>";
            echo "Jumlah buku: " . $beliBuku ;
        ?>
    </body>
</html>