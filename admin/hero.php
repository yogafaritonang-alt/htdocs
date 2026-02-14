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

// --- BAGIAN 1: UPDATE TEKS BANNER (YANG LAMA) ---
if(isset($_POST['update_text'])) {
    $judul = htmlspecialchars($_POST['judul']);
    $subjudul = htmlspecialchars($_POST['subjudul']);
    $query = "UPDATE hero_text SET judul = '$judul', subjudul = '$subjudul' WHERE id = 1";
    mysqli_query($koneksi, $query);
    echo "<script>alert('Teks Banner Berhasil Diupdate!');</script>";
}

// --- BAGIAN 2: UPDATE LOGO (BARU) ---
if(isset($_POST['update_logo'])) {
    $logo_text = htmlspecialchars($_POST['logo_text']);
    
    // Cek jika ada upload gambar logo
    if(!empty($_FILES['logo_image']['name'])) {
        $nama_file = $_FILES['logo_image']['name'];
        $tmp_file = $_FILES['logo_image']['tmp_name'];
        
        // Upload
        move_uploaded_file($tmp_file, "../img/" . $nama_file);
        
        // Update database dengan gambar baru
        $query = "UPDATE hero_text SET logo_text = '$logo_text', logo_image = '$nama_file' WHERE id = 1";
    } else {
        // Update teks saja tanpa mengubah gambar
        $query = "UPDATE hero_text SET logo_text = '$logo_text' WHERE id = 1";
    }
    
    mysqli_query($koneksi, $query);
    echo "<script>alert('Logo Berhasil Diupdate!'); document.location.href='hero.php';</script>";
}

// --- BAGIAN 3: HAPUS GAMBAR LOGO ---
if(isset($_GET['hapus_logo'])) {
    // Set kolom logo_image menjadi NULL (kosong)
    mysqli_query($koneksi, "UPDATE hero_text SET logo_image = NULL WHERE id = 1");
    echo "<script>alert('Gambar Logo Dihapus! Hanya teks yang akan tampil.'); document.location.href='hero.php';</script>";
}

// --- BAGIAN 4: KELOLA GAMBAR SLIDER (YANG LAMA) ---
if(isset($_POST['upload_gambar'])) {
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    if(move_uploaded_file($tmp, "../img/" . $gambar)) {
        mysqli_query($koneksi, "INSERT INTO hero_images (gambar) VALUES ('$gambar')");
        echo "<script>alert('Gambar Slider Berhasil Ditambahkan!');</script>";
    }
}

if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM hero_images WHERE id = $id");
    echo "<script>alert('Gambar Slider Dihapus!'); document.location.href='hero.php';</script>";
}

// AMBIL DATA
$text = mysqli_query($koneksi, "SELECT * FROM hero_text WHERE id = 1");
$t = mysqli_fetch_assoc($text); // $t sekarang berisi judul, subjudul, logo_text, logo_image
$images = query("SELECT * FROM hero_images ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Tampilan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <p>Halo, <?= $_SESSION['admin']; ?></p>
            <hr style="border-color: #555; margin: 10px 0;">
            <a href="index.php">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="saran.php">Lihat Saran</a>
            <a href="hero.php" class="active">Kelola Tampilan</a>
            <a href="../logout.php" style="color: #e74c3c;">Logout</a>
        </div>

        <div class="main-content">
            <h1>Kelola Tampilan Website</h1>

            <!-- KOTAK 1: PENGATURAN LOGO (BARU) -->
            <div class="card" style="padding: 20px; margin-bottom: 20px; border-left: 5px solid #f39c12;">
                <h3>Pengaturan Logo Website</h3>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Teks Logo (Nama Brand)</label>
                        <input type="text" name="logo_text" class="form-control" value="<?= $t['logo_text']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Gambar Logo (Opsional)</label>
                        <br>
                        <?php if(!empty($t['logo_image'])) : ?>
                            <img src="../img/<?= $t['logo_image']; ?>" style="height: 50px; background: #ccc; padding: 5px; border-radius: 5px;">
                            <br>
                            <a href="hero.php?hapus_logo=true" onclick="return confirm('Hapus gambar logo?')" style="color: red; font-size: 0.9rem;">[x] Hapus Gambar Logo</a>
                            <br><br>
                        <?php endif; ?>
                        
                        <input type="file" name="logo_image" class="form-control" accept="image/*">
                        <small>Upload jika ingin menampilkan ikon/logo gambar di samping teks.</small>
                    </div>
                    
                    <button type="submit" name="update_logo" class="btn btn-primary" style="background: #f39c12;">Simpan Logo</button>
                </form>
            </div>

            <!-- KOTAK 2: UBAH TEKS BANNER -->
            <div class="card" style="padding: 20px; margin-bottom: 20px;">
                <h3>Ubah Teks Banner Utama</h3>
                <form action="" method="post">
                    <div class="form-group">
                        <label>Judul Besar</label>
                        <input type="text" name="judul" class="form-control" value="<?= $t['judul']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sub Judul (Kecil)</label>
                        <textarea name="subjudul" rows="3" class="form-control" required><?= $t['subjudul']; ?></textarea>
                    </div>
                    <button type="submit" name="update_text" class="btn btn-primary">Simpan Teks Banner</button>
                </form>
            </div>

            <!-- KOTAK 3: UBAH GAMBAR SLIDER -->
            <div class="card" style="padding: 20px;">
                <h3>Kelola Gambar Slideshow</h3>
                <form action="" method="post" enctype="multipart/form-data" style="background: #eee; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label>Tambah Gambar Baru</label>
                        <input type="file" name="gambar" class="form-control" required accept="image/*">
                    </div>
                    <button type="submit" name="upload_gambar" class="btn btn-success">+ Upload Gambar</button>
                </form>

                <p><strong>Daftar Gambar Aktif:</strong></p>
                <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));">
                    <?php foreach($images as $img) : ?>
                    <div style="position: relative; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
                        <img src="../img/<?= $img['gambar']; ?>" style="width: 100%; height: 100px; object-fit: cover;">
                        <a href="hero.php?hapus=<?= $img['id']; ?>" 
                           onclick="return confirm('Hapus gambar ini dari slider?')"
                           style="display: block; background: red; color: white; text-align: center; padding: 5px; text-decoration: none;">
                           Hapus
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</body>
</html>