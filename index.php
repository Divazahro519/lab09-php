<?php
session_start();

define('BASE_PATH', __DIR__);

$page = isset($_GET['page']) ? $_GET['page'] : 'auth/login';

if (!isset($_SESSION['user_logged_in']) && $page != 'auth/login') {
    header('Location: index.php?page=auth/login');
    exit;
}

if (isset($_SESSION['user_logged_in']) && $page == 'auth/login') {
    header('Location: index.php?page=home');
    exit;
}

$no_template_pages = ['auth/login'];
if (!in_array($page, $no_template_pages)) {
    include 'views/header.php';
}

switch($page) {
    case 'home':
        include 'views/home.php';
        break;
    case 'barang/list':
        include 'modules/barang/list.php';
        break;
    case 'barang/add':
        include 'modules/barang/add.php';
        break;
    case 'barang/edit':
        include 'modules/barang/edit.php';
        break;
    case 'barang/delete':
        include 'modules/barang/delete.php';
        break;
    case 'auth/login':
        include 'modules/auth/login.php';
        break;
    case 'auth/logout':
        include 'modules/auth/logout.php';
        break;
    default:
        echo "<h2>Halaman tidak ditemukan</h2>";
        echo "<a href='index.php?page=home'>Kembali ke Home</a>";
        break;
}

if (!in_array($page, $no_template_pages)) {
    include 'views/footer.php';
}
?>