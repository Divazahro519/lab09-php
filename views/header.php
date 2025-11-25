<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Barang</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1>Modularisasi Menggunakan Require</h1>
        </header>
        <nav>
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=barang/list">Data Barang</a>
            <a href="index.php?page=barang/add">Tambah Barang</a>
            <?php if(isset($_SESSION['user_logged_in'])): ?>
                <span class="user-info">
                    Welcome, <?= $_SESSION['username'] ?>!
                    <a href="index.php?page=auth/logout" class="logout-btn">Logout</a>
                </span>
            <?php endif; ?>
        </nav>
        <div class="main">