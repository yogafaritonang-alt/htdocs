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

// 1. Hitung Jumlah Data untuk Kotak Dashboard
$jumlah_produk = count(query("SELECT * FROM produk"));
$jumlah_saran = count(query("SELECT * FROM saran"));

// 2. Hitung Gambar Slider
$slider_query = mysqli_query($koneksi, "SELECT * FROM hero_images");
$jumlah_slider = mysqli_num_rows($slider_query);

// 3. Ambil Status Toko Saat Ini
$status_query = mysqli_query($koneksi, "SELECT status_toko FROM pengaturan WHERE id=1");
if(mysqli_num_rows($status_query) > 0) {
    $status_toko = mysqli_fetch_assoc($status_query)['status_toko'];
} else {
    $status_toko = "buka"; // Default jika data belum ada
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        
        <!-- SIDEBAR MENU -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <p style="color: #ccc; font-size: 0.9rem;">Halo, <?= $_SESSION['admin']; ?></p>
            <hr style="border-color: #555; margin: 15px 0;">
            
            <a href="index.php" class="active">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="saran.php">Lihat Saran</a>
            <a href="hero.php">Kelola Tampilan</a>
            <a href="toko.php">Atur Toko</a>
            
            <a href="../logout.php" style="color: #ff6b6b; margin-top: 20px;">Logout</a>
        </div>

        <!-- MAIN CONTENT (KOTAK-KOTAK DASHBOARD) -->
        <div class="main-content">
            <h1>Dashboard Overview</h1>
            <p style="margin-bottom: 20px; color: #666;">Selamat datang di panel kontrol admin.</p>
            
            <div class="grid">
                
                <!-- KOTAK 1: STATUS TOKO -->
                <div class="card" style="padding: 20px; text-align: center; border-top: 5px solid <?= ($status_toko == 'buka') ? '#27ae60' : '#e74c3c'; ?>;">
                    <h3>Status Toko</h3>
                    <h1 style="font-size: 2.5rem; margin: 10px 0; color: <?= ($status_toko == 'buka') ? '#27ae60' : '#e74c3c'; ?>;">
                        <?= ($status_toko == 'buka') ? '🟢 BUKA' : '🔴 TUTUP'; ?>
                    </h1>
                    <p style="color: #777; font-size: 0.9rem;">Status operasional saat ini</p>
                    <a href="toko.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Ubah Status</a>
                </div>

                <!-- KOTAK 2: TOTAL PRODUK -->
                <div class="card" style="padding: 20px; text-align: center; border-top: 5px solid #6b4f3f;">
                    <h3>Total Produk</h3>
                    <h1 style="font-size: 3rem; margin: 10px 0; color: var(--primary);"><?= $jumlah_produk; ?></h1>
                    <p style="color: #777; font-size: 0.9rem;">Produk aktif di katalog</p>
                    <a href="produk.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Kelola Produk</a>
                </div>

                <!-- KOTAK 3: MASUKAN / SARAN -->
                <div class="card" style="padding: 20px; text-align: center; border-top: 5px solid #27ae60;">
                    <h3>Pesan Masuk</h3>
                    <h1 style="font-size: 3rem; margin: 10px 0; color: var(--success);"><?= $jumlah_saran; ?></h1>
                    <p style="color: #777; font-size: 0.9rem;">Kritik & saran pelanggan</p>
                    <a href="saran.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Lihat Pesan</a>
                </div>

                <!-- KOTAK 4: BANNER SLIDER -->
                <div class="card" style="padding: 20px; text-align: center; border-top: 5px solid #2980b9;">
                    <h3>Gambar Banner</h3>
                    <h1 style="font-size: 3rem; margin: 10px 0; color: #2980b9;"><?= $jumlah_slider; ?></h1>
                    <p style="color: #777; font-size: 0.9rem;">Slide aktif di halaman depan</p>
                    <a href="hero.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Atur Tampilan</a>
                </div>

            </div>
        </div>
    </div>