<?php
require '../auth.php';
require '../db_connect.php';

$id = $_GET['id'];

$query = "DELETE FROM tb_menu WHERE id = $id";
$result = pg_query($conn, $query);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>
