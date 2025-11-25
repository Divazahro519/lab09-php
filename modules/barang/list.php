<?php
include __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $sql);
?>

<h2>Data Barang</h2>

<?php if (mysqli_num_rows($result) > 0): ?>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
                <a href="index.php?page=barang/edit&id=<?= $row['id_barang'] ?>" class="btn-edit">Edit</a>
                <a href="index.php?page=barang/delete&id=<?= $row['id_barang'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Belum ada data barang.</p>
<?php endif; ?>

<div class="action-links">
    <a href="index.php?page=barang/add" class="btn-add">+ Tambah Barang Baru</a>
</div>

<?php mysqli_close($conn); ?>