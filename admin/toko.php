<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->

<?php
session_start();
if(!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../koneksi.php';

// --- PROSES SIMPAN PERUBAHAN ---
if (isset($_POST['simpan'])) {
    $pemberitahuan = mysqli_real_escape_string($koneksi, $_POST['pemberitahuan']);
    $status = $_POST['status_toko'];

    // Update data di ID 1
    // Pastikan ID 1 sudah ada di database sesuai perintah INSERT yang Anda jalankan
    $update = mysqli_query($koneksi, "UPDATE pengaturan SET pemberitahuan='$pemberitahuan', status_toko='$status' WHERE id=1");
    
    if($update) {
        echo "<script>alert('Pengaturan Toko Berhasil Disimpan!'); window.location='toko.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan perubahan!');</script>";
    }
}

// --- AMBIL DATA SAAT INI ---
// Cek jika tabel belum ada isinya (safety check)
$cek_data = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
if(mysqli_num_rows($cek_data) == 0) {
    // Jika kosong, isi otomatis
    mysqli_query($koneksi, "INSERT INTO pengaturan (id, pemberitahuan, status_toko) VALUES (1, 'Selamat Datang', 'buka')");
    $cek_data = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
}
$data = mysqli_fetch_assoc($cek_data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengaturan Toko</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menggunakan CSS yang sama dengan halaman admin lain -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        
        <!-- SIDEBAR -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <p>Halo, <?= $_SESSION['admin']; ?></p>
            <hr style="border-color: #555; margin: 10px 0;">
            
            <a href="index.php">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="saran.php">Lihat Saran</a>
            <a href="hero.php">Kelola Tampilan</a>
            
            <!-- Link Halaman Ini (Aktif) -->
            <a href="toko.php" class="active">Atur Toko</a>
            
            <a href="../logout.php" style="color: #e74c3c;">Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <h1>Pengaturan Operasional Toko</h1>
            
            <!-- FORM CARD -->
            <div class="card" style="padding: 20px; max-width: 600px; margin-top: 20px;">
                <h3 style="margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                    🏪 Atur Status & Info
                </h3>
                
                <form method="POST">
                    
                    <div class="form-group">
                        <label>📢 Teks Berjalan (Pemberitahuan)</label>
                        <small style="color: #666; display:block; margin-bottom:5px;">Akan muncul di halaman depan untuk info libur/promo.</small>
                        <textarea name="pemberitahuan" rows="4" class="form-control"><?= $data['pemberitahuan']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>🚦 Status Toko</label>
                        <select name="status_toko" class="form-control" style="font-weight: bold;">
                            <option value="buka" <?= ($data['status_toko'] == 'buka') ? 'selected' : ''; ?>>
                                🟢 BUKA (Terima Order)
                            </option>
                            <option value="tutup" <?= ($data['status_toko'] == 'tutup') ? 'selected' : ''; ?>>
                                🔴 TUTUP (Tolak Order)
                            </option>
                        </select>
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" name="simpan" class="btn btn-primary" style="width: 100%; font-size: 1.1rem;">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
            
            <!-- Info Tambahan -->
            <div class="card" style="padding: 15px; max-width: 600px; margin-top: 20px; background: #e8f4fc; border-left: 5px solid #3498db;">
                <p><strong>Catatan:</strong> Jika status toko diubah menjadi <strong>TUTUP</strong>, tombol pesan/beli di halaman depan akan otomatis disembunyikan atau dinonaktifkan.</p>
            </div>

        </div>
    </div>
</body>
</html>