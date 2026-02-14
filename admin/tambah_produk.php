<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
session_start();
require '../koneksi.php';

if(isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $harga = htmlspecialchars($_POST['harga']);
    $stok = htmlspecialchars($_POST['stok']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $kategori = htmlspecialchars($_POST['kategori']);
    
    $gambar = "placeholder.jpg";
    
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        
        if(move_uploaded_file($tmp_file, "../img/" . $nama_file)) {
            $gambar = $nama_file;
        } else {
            echo "<script>alert('Gagal mengupload gambar!');</script>";
        }
    }

    $query = "INSERT INTO produk (nama_produk, harga, stok, deskripsi, kategori, gambar) 
              VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$kategori', '$gambar')";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); document.location.href='produk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="produk.php">Kembali</a>
        </div>

        <div class="main-content">
            <h1>Tambah Produk Baru</h1>
            <div class="card" style="max-width: 600px; padding: 20px;">

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Paket">Paket Oleh-oleh</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small style="color: #666;">Format: JPG, PNG, JPEG, WEBP. Biarkan kosong jika ingin pakai gambar default.</small>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="form-control"></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Simpan Produk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
