<?php
include "koneksi.php";

$query_sql = "CREATE TABLE user (
    id INT(11) PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
)";

if (mysqli_query($Connect, $query_sql)) {
    echo "Tabel user berhasil dibuat";
} else {
    echo "Error membuat tabel: " . mysqli_error($Connect);
}

mysqli_close($Connect);
?>
