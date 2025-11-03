<?php
include "koneksi.php";

$query_sql = "INSERT INTO user (id, username, password) VALUES (1, 'admin', MD5('123'))";

if (mysqli_query($Connect, $query_sql)) {
    echo "Data berhasil dimasukkan ke tabel user";
} else {
    echo "Error: " . mysqli_error($Connect);
}

mysqli_close($Connect);
?>
