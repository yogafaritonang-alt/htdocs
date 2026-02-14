<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
require 'koneksi.php';

$q_toko = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$toko = mysqli_fetch_assoc($q_toko);

// Simpan status ke variabel biar gampang dipanggil
$status_toko = $toko['status_toko'];

// Mengambil 3 produk terbaru
$produk_terbaru = query("SELECT * FROM produk ORDER BY id DESC LIMIT 3");

// AMBIL DATA SETTING WEBSITE (LOGO & HERO TEXT)
$settings_result = mysqli_query($koneksi, "SELECT * FROM hero_text WHERE id = 1");
$settings = mysqli_fetch_assoc($settings_result); // Berisi judul, subjudul, logo_text, logo_image

// Ambil Gambar Slider
$hero_images = query("SELECT * FROM hero_images ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Website <?= $settings['logo_text']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
</head>
<body>

    <nav>
        <!-- LOGO DINAMIS -->
        <a href="index.php" class="logo">
            <!-- Jika ada gambar logo di database, tampilkan -->
            <?php if(!empty($settings['logo_image'])) : ?>
                <img src="img/<?= $settings['logo_image']; ?>" alt="Logo">
            <?php endif; ?>
            
            <!-- Tampilkan Teks Logo -->
            <?= $settings['logo_text']; ?>
        </a>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kontak.php">Saran</a></li>
        </ul>
    </nav>

    <!-- HERO SECTION -->
    <div class="hero">
        
        <?php if(empty($hero_images)) : ?>
             <div class="hero-slide active" style="background-color: #333;"></div>
        <?php else : ?>
            <?php $first = true; foreach($hero_images as $img) : ?>
                <div class="hero-slide <?= $first ? 'active' : ''; ?>" 
                     style="background-image: url('img/<?= $img['gambar']; ?>');">
                </div>
            <?php $first = false; endforeach; ?>
        <?php endif; ?>

        <div class="hero-content">
            <h1><?= $settings['judul']; ?></h1>
            <p><?= $settings['subjudul']; ?></p>
            <a href="produk.php" class="btn btn-secondary">Lihat Semua Produk</a>
        </div>
    </div>
    
            <div style="background: #333; color: white; padding: 10px 0; overflow: hidden;">
    			<marquee behavior="scroll" direction="left" scrollamount="7">
        		📢 Info: <?php echo $toko['pemberitahuan']; ?>
    			</marquee>
			</div>
    
    		<?php if($status_toko == 'tutup') { ?>
    		<div style="background: #e74c3c; color: white; text-align: center; padding: 15px; font-weight: bold; position: sticky; top: 0; z-index: 999;">
        	⛔ MAAF, TOKO SEDANG TUTUP. SILAHKAN KEMBALI LAGI NANTI.
    		</div>
			<?php } ?>

    <div class="container">
        <h2 style="text-align: center; margin-bottom: 20px;">Produk Terbaru</h2>
        
        <div class="grid">
            
            <?php foreach($produk_terbaru as $p) : ?>
            <div class="card">
                <img src="img/<?= $p['gambar']; ?>" 
                     onerror="this.src='https://via.placeholder.com/300x200?text=Produk+UMKM'">

                <div class="card-body">
                    <h3 class="card-title"><?= $p['nama_produk']; ?></h3>

                    <p class="card-price">
                        Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                    </p>
                    
                   <!-- LOGIKA TOMBOL TOKO TUTUP -->
<?php if($toko['status_toko'] == 'tutup') : ?>
    <button class="btn btn-disabled" style="margin-top:10px; width:100%;">
        ⛔ Toko Tutup
    </button>
<?php else : ?>
    <a href="detail.php?id=<?= $p['id']; ?>" 
       class="btn btn-outline" 
       style="margin-top:10px; width:100%;">
       Detail
    </a>
<?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div> 

    <footer style="background: #6b4f3f; color: white; text-align: center; padding: 20px; margin-top: auto;">
        <p>&copy; 2026 <?= $settings['logo_text']; ?>. Dibuat dengan Cinta.</p>
    </footer>

    <!-- Script Slideshow -->
    <script>
        const slides = document.querySelectorAll('.hero-slide');
        if(slides.length > 0) {
            let currentSlide = 0;
            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }
            setInterval(nextSlide, 5000);
        }
    </script>

</body>
</html>