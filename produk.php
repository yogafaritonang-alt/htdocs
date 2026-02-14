<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
require 'koneksi.php'; 

// AMBIL STATUS TOKO
$toko_query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$toko = mysqli_fetch_assoc($toko_query);

$produk = query("SELECT * FROM produk ORDER BY id DESC");
$nomor_whatsapp = "62895419081364"; 

// --- AMBIL DATA LOGO DARI DATABASE ---
$settings_result = mysqli_query($koneksi, "SELECT * FROM hero_text WHERE id = 1");
$settings = mysqli_fetch_assoc($settings_result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Produk - <?= $settings['logo_text']; ?></title>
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
            <li><a href="produk.php" style="background: rgba(255,255,255,0.1); border-radius: 5px;">Produk</a></li>
            <li><a href="kontak.php">Saran</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2 style="text-align: center; margin: 30px 0;">Katalog Produk Kami</h2>
        
        <?php if(empty($produk)) : ?>
            <p style="text-align: center; color: #777;">Belum ada produk yang tersedia saat ini.</p>
        <?php else : ?>
            <div class="grid">
                <?php foreach($produk as $p) : ?>
                <?php 
                    $pesan = "Halo ThaYo, saya mau pesan " . $p['nama_produk'];
                    $link_wa_cepat = "https://wa.me/$nomor_whatsapp?text=" . urlencode($pesan);
                ?>
                <div class="card">
                    <img src="img/<?= $p['gambar']; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Produk+UMKM'">
                    
                    <div class="card-body">
                        <small style="color: #777;"><?= $p['kategori']; ?></small>
                        <h3 class="card-title"><?= $p['nama_produk']; ?></h3>
                        <p class="card-price">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                        
                       <!-- LOGIKA TOKO TUTUP -->
					<?php if($toko['status_toko'] == 'tutup') : ?>
    					<button class="btn btn-disabled" style="width: 100%;">⛔ Toko Tutup</button>
					<?php else : ?>
                    <div style="display: flex; gap: 10px; margin-top: 10px">    
    					<a href="detail.php?id=<?= $p['id']; ?>" class="btn btn-outline" style="flex: 1; text-align: center;">Detail</a>
    					<a href="<?= $link_wa_cepat; ?>" target="_blank" class="btn btn-success" style="flex: 1; text-align: center;">Beli</a>
                        </div>
					<?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer style="background: #6b4f3f; color: white; text-align: center; padding: 20px; margin-top: 30px;">
        <p>&copy; 2026 <?= $settings['logo_text']; ?>. Dibuat dengan Cinta.</p>
    </footer>
</body>
</html>