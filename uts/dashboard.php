<?php
require 'auth.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">Halo, <?= $_SESSION['user'] ?></span>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h4>Dashboard</h4>
            <p>Selamat datang di panel admin. Silakan kelola menu di bawah ini:</p>
            <a href="crud/index.php" class="btn btn-primary">Kelola Menu</a>
        </div>
    </div>
</body>

</html>