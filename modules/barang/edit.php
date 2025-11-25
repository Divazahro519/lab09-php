<?php
include __DIR__ . '/../../config/database.php';

$id = $_GET['id'];
$sql = "SELECT * FROM data_barang WHERE id_barang = '$id'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: Data tidak ditemukan");
}

$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    die("Error: Barang tidak ditemukan");
}

if ($_POST) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];
    
    $sql = "UPDATE data_barang SET 
            nama = '$nama', 
            kategori = '$kategori', 
            harga_jual = '$harga_jual', 
            harga_beli = '$harga_beli', 
            stok = '$stok' 
            WHERE id_barang = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?page=barang/list');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Barang</h2>

<?php if (isset($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-group">
        <label>Nama Barang:</label>
        <input type="text" name="nama" value="<?= $barang['nama'] ?>" required>
    </div>
    <div class="form-group">
        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="Komputer" <?= $barang['kategori'] == 'Komputer' ? 'selected' : '' ?>>Komputer</option>
            <option value="Elektronik" <?= $barang['kategori'] == 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
            <option value="Hand Phone" <?= $barang['kategori'] == 'Hand Phone' ? 'selected' : '' ?>>Hand Phone</option>
        </select>
    </div>
    <div class="form-group">
        <label>Harga Jual:</label>
        <input type="number" name="harga_jual" value="<?= $barang['harga_jual'] ?>" required>
    </div>
    <div class="form-group">
        <label>Harga Beli:</label>
        <input type="number" name="harga_beli" value="<?= $barang['harga_beli'] ?>" required>
    </div>
    <div class="form-group">
        <label>Stok:</label>
        <input type="number" name="stok" value="<?= $barang['stok'] ?>" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-save">Update</button>
        <a href="index.php?page=barang/list" class="btn-cancel">Batal</a>
    </div>
</form>

<?php mysqli_close($conn); ?>