<?php
include __DIR__ . '/../../config/database.php';

$id = $_GET['id'];
$sql = "DELETE FROM data_barang WHERE id_barang = '$id'";

if (mysqli_query($conn, $sql)) {
    header('Location: index.php?page=barang/list');
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>