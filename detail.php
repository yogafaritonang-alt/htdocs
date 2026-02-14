<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->

<?php
require 'koneksi.php';

// AMBIL STATUS TOKO
$toko_query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$toko = mysqli_fetch_assoc($toko_query);

// --- AMBIL DATA LOGO DARI DATABASE ---
$settings_result = mysqli_query($koneksi, "SELECT * FROM hero_text WHERE id = 1");
$settings = mysqli_fetch_assoc($settings_result);

if(!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = (int)$_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
$p = mysqli_fetch_assoc($result);

if(!$p) {
    echo "<script>alert('Produk tidak ditemukan!'); document.location.href='produk.php';</script>";
    exit;
}

$nomor_whatsapp = "62895419081364";
$pesan_wa = "Halo ThaYo, saya tertarik membeli produk " . $p['nama_produk'] . 
    " seharga Rp " . number_format($p['harga'], 0, ',', '.') . 
    ". Apakah stok masih tersedia?";
$link_wa = "https://wa.me/$nomor_whatsapp?text=" . urlencode($pesan_wa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail <?= $p['nama_produk']; ?> - <?= $settings['logo_text']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
</head>
<body>

    <nav>
        <!-- LOGO DINAMIS -->
        <a href="index.php" class="logo">
            <?php if(!empty($settings['logo_image'])) : ?>
                <img src="img/<?= $settings['logo_image']; ?>" alt="Logo">
            <?php endif; ?>
            <?= $settings['logo_text']; ?>
        </a>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kontak.php">Saran</a></li>
        </ul>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; flex-wrap: wrap; gap: 30px;">
            <div style="flex: 1; min-width: 300px;">
                <img src="img/<?= $p['gambar']; ?>" 
                     onerror="this.src='https://via.placeholder.com/500x500?text=Produk+UMKM'"
                     style="width: 100%; border-radius: 10px; object-fit: cover;">
            </div>

            <div style="flex: 1; min-width: 300px;">
                <h1 style="color: var(--primary); margin-bottom: 10px;"><?= $p['nama_produk']; ?></h1>
                <p style="font-size: 1.5rem; font-weight: bold; color: var(--dark); margin-bottom: 20px;">
                    Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                </p>

                <div style="margin-bottom: 20px;">
                    <strong>Kategori:</strong>
                    <span style="background: #eee; padding: 5px 10px; border-radius: 5px;"><?= $p['kategori']; ?></span>
                    <br><br>
                    <strong>Stok Tersedia:</strong> <?= $p['stok']; ?> pcs
                </div>

                <hr style="border-color: #eee; margin-bottom: 20px;">

                <h3>Deskripsi Produk</h3>
                <p style="line-height: 1.6; color: #555; margin-top: 10px;"><?= nl2br($p['deskripsi']); ?></p>
                <br><br>

                <?php if($toko['status_toko'] == 'tutup') : ?>
    			<button class="btn btn-disabled" style="flex: 2;">⛔ Mohon Maaf, Toko Sedang Tutup</button>
                <?php else : ?>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="produk.php" class="btn btn-secondary" style="flex: 1; text-align: center;">Kembali</a>
                    <a href="<?= $link_wa; ?>" target="_blank" class="btn btn-success" style="flex: 2; text-align: center;">
                        Beli Sekarang (WhatsApp)
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer style="background: #6b4f3f; color: white; text-align: center; padding: 20px; margin-top: auto;">
        <p>&copy; 2026 <?= $settings['logo_text']; ?>. Dibuat dengan Cinta.</p>
    </footer>

</body>
</html>