<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
session_start(); 

if(!isset($_SESSION['login'])) { 
    header("Location: ../login.php");
    exit;
}

require '../koneksi.php';

$produk = query("SELECT * FROM produk ORDER BY id DESC");

if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id = $id");
    echo "<script>
            alert('Produk dihapus!');
            document.location.href='produk.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <!-- Meta Viewport untuk Mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
</head>

<body>
    <div class="admin-wrapper">

        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="index.php">Dashboard</a>
            <a href="produk.php" class="active">Kelola Produk</a>
            <a href="saran.php">Lihat Saran</a>
            <a href="../logout.php" style="color: #ff6b6b;">Logout</a>
        </div>

        <div class="main-content">
            
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
                <h1>Daftar Produk</h1>

                <a href="tambah_produk.php" class="btn btn-success">
                    + Tambah Produk
                </a>
            </div>

            <!-- Wrapper Table Responsive -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $i = 1; foreach($produk as $p) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <img src="../img/<?= $p['gambar']; ?>" width="60"
                                     style="border-radius: 5px;"
                                     onerror="this.src='https://via.placeholder.com/50'">
                            </td>
                            <td>
                                <strong><?= $p['nama_produk']; ?></strong><br>
                                <small style="color: #777;"><?= $p['kategori']; ?></small>
                            </td>
                            <td>Rp <?= number_format($p['harga']); ?></td>
                            <td><?= $p['stok']; ?></td>
                            <td>
                                <a href="edit_produk.php?id=<?= $p['id']; ?>" 
                                   class="btn btn-secondary">
                                   Edit
                                </a>

                                <a href="produk.php?hapus=<?= $p['id']; ?>"
                                   onclick="return konfirmasiHapus()" 
                                   class="btn btn-danger">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>