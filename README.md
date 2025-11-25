# Praktikum 8: PHP Modular

## Tujuan Pembelajaran
1. Mahasiswa mampu memahami konsep dasar Modularisasi Program. 
2. Mahasiswa mampu memahami konsep dasar Fungsi pada PHP. 
3. Mahasiswa mampu membuat program Modular sederhana menggunakan PHP. 
4. Mahasiswa mampu mengimplementasikan penggunaan fungsi pada PHP  

## Pertanyaan dan Tugas
Implementasikan konsep modularisasi pada kode program praktikum 8 tentang database, 
sehingga setiap halamannya memiliki template tampilan yang sama. Dan terapkan 
penggunaan Routing agar project menjadi lebih modular. 
Gunakan struktur direktory seperti berikut: 
<img src="/directory.png" width="300">

## Struktur Folder
lab9_php_modular, buat struktur berikut:
mkdir config
mkdir views
mkdir modules
mkdir modules/barang
mkdir modules/auth
mkdir assets
mkdir assets/css
mkdir assets/js

## Langkah-langkah Projek
### Konfigurasi Koneksi Database
```php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "latihan1";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
```
## Membuat Template Views
1. Membuat Header 
```php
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
```

2. Membuat Footer
```php
</div>
        <footer>
            <p>&copy; 2024, Informatika, Universitas Pelita Bangsa</p>
        </footer>
    </div>
</body>
</html>
```

3. Membuat Halaman Home
```php
<div class="content">
    <h2>Selamat Datang di Sistem Data Barang</h2>
    <p>Ini adalah halaman home. Silakan pilih menu di atas untuk mengelola data barang.</p>
    
    <div class="features">
        <h3>Fitur yang tersedia:</h3>
        <ul>
            <li><strong>Data Barang</strong> - Melihat daftar semua barang</li>
            <li><strong>Tambah Barang</strong> - Menambah barang baru ke sistem</li>
            <li><strong>Edit Barang</strong> - Mengubah data barang yang sudah ada</li>
            <li><strong>Hapus Barang</strong> - Menghapus data barang</li>
        </ul>
    </div>
</div>
```
<img src="/home.png" width="400">

## Membuat Sistem Authentication
1. Buat Halaman Login
```php
<?php
if (isset($_SESSION['user_logged_in'])) {
    header('Location: index.php?page=home');
    exit;
}

$error = '';
if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php?page=home');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <h2>Login Sistem Data Barang</h2>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" value="admin" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" value="admin123" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>
```
<img src="/login.png" width="400">

2. Buat Halaman Logout
```php
<?php
session_destroy();

header('Location: index.php?page=auth/login');
exit;
?>
```
Tombol Logout terdapat pada halaman home, jika di klik maka akan kembali ke halaman login

## Membuat CRUD Operation
1. Buat Halaman List Barang
```php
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
```
<img src="/list.png" width="400">

2. Buat Halaman Tambah Barang
```php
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
```
<img src="/add.png" width="400">


3. Buat Halaman Edit Barang
```php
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
```
<img src="/edit.png" width="400">

4. Buat Halaman Hapus Barang
```php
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
```
<img src="/hapus.png" width="300">

## Membuat Router Utama
```php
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
```

## Membuat Styling CSS
Membuat styling CSS dan Java Script

## Konfigurasi URL Rewriting
Membuat File **.htaccsess**