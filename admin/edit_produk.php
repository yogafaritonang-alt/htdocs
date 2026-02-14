<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
session_start();
require '../koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = $_GET['id'];

$result = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
$p = mysqli_fetch_assoc($result);

if(!$p) {
    echo "<script>alert('Data tidak ditemukan!'); document.location.href='produk.php';</script>";
    exit;
}

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];
    $gambar = $_POST['gambar_text']; 

    $query = "UPDATE produk SET 
                nama_produk = '$nama',
                harga = '$harga',
                stok = '$stok',
                deskripsi = '$deskripsi',
                kategori = '$kategori',
                gambar = '$gambar'
              WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk Berhasil Diupdate!'); document.location.href='produk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="produk.php">Kembali</a>
        </div>

        <div class="main-content">
            <h1>Edit Produk</h1>
            <div class="card" style="max-width: 600px; padding: 20px;">
                <form action="" method="post">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" value="<?= $p['nama_produk']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $p['harga']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $p['stok']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Makanan" <?= ($p['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                            <option value="Minuman" <?= ($p['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                            <option value="Paket" <?= ($p['kategori'] == 'Paket') ? 'selected' : ''; ?>>Paket Oleh-oleh</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama File Gambar</label>
                        <input type="text" name="gambar_text" class="form-control" value="<?= $p['gambar']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="form-control"><?= $p['deskripsi']; ?></textarea>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update Produk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>