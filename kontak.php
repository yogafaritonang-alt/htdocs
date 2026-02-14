<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
require 'koneksi.php';

// --- AMBIL DATA LOGO DARI DATABASE ---
$settings_result = mysqli_query($koneksi, "SELECT * FROM hero_text WHERE id = 1");
$settings = mysqli_fetch_assoc($settings_result);

if(isset($_POST['kirim'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    $query = "INSERT INTO saran (nama_pengunjung, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    mysqli_query($koneksi, $query);
    echo "<script>alert('Terima kasih atas masukan Anda!'); document.location.href='kontak.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kontak Kami - <?= $settings['logo_text']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
    <script src="js/script.js"></script>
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
            <li><a href="kontak.php" style="background: rgba(255,255,255,0.1); border-radius: 5px;">Saran</a></li>
        </ul>
    </nav>

    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h2>Kirim Masukan & Saran</h2>
            <p>Masukan dan Saran anda sangat berharga bagi pengembangan produk kami.</p>
            <br>
            <form action="" method="post" onsubmit="return validasiSaran()">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email/Nomor WhatsApp</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <label>Pesan / Kritik / Saran</label>
                    <textarea name="pesan" id="pesan" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" name="kirim" class="btn btn-success" style="width: 100%;">Kirim Pesan</button>
            </form>
        </div>
    </div>
    
     <footer style="background: #6b4f3f; color: white; text-align: center; padding: 20px; margin-top: auto;">
        <p>&copy; 2026 <?= $settings['logo_text']; ?>. Dibuat dengan Cinta.</p>
    </footer>

</body>
</html>