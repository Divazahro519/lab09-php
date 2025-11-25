<?php
include __DIR__ . '/../../config/database.php';

if ($_POST) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];
    
    $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok) 
            VALUES ('$nama', '$kategori', '$harga_jual', '$harga_beli', '$stok')";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?page=barang/list');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Tambah Barang Baru</h2>

<?php if (isset($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-group">
        <label>Nama Barang:</label>
        <input type="text" name="nama" required>
    </div>
    <div class="form-group">
        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="Komputer">Komputer</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Hand Phone">Hand Phone</option>
        </select>
    </div>
    <div class="form-group">
        <label>Harga Jual:</label>
        <input type="number" name="harga_jual" required>
    </div>
    <div class="form-group">
        <label>Harga Beli:</label>
        <input type="number" name="harga_beli" required>
    </div>
    <div class="form-group">
        <label>Stok:</label>
        <input type="number" name="stok" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-save">Simpan</button>
        <a href="index.php?page=barang/list" class="btn-cancel">Batal</a>
    </div>
</form>

<?php mysqli_close($conn); ?>