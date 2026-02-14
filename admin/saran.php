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

$saran = query("SELECT * FROM saran ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Masukan Pengunjung</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="admin-wrapper">

        <div class="sidebar">
            <h2>Admin Panel</h2>

            <a href="index.php">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>

            <a href="saran.php" class="active">Lihat Saran</a>

            <a href="../logout.php">Logout</a>
        </div>

        <div class="main-content">

            <h1>Saran & Masukan Pengunjung</h1>

            <div class="grid" style="grid-template-columns: 1fr;">

                <?php foreach($saran as $s) : ?>

                <div class="card" style="
                    padding: 20px; 
                    border-left: 5px solid var(--primary);
                ">
                    
                    <small style="color: #777;">
                        <?= $s['tanggal']; ?>
                    </small>

                    <h3>
                        <?= $s['nama_pengunjung']; ?> 
                        <span style="font-size: 0.8rem; font-weight: normal;">
                            (<?= $s['email']; ?>)
                        </span>
                    </h3>

                    <hr style="border-color: #eee; margin: 10px 0;">

                    <p>"<?= $s['pesan']; ?>"</p>
                </div>

                <?php endforeach; ?>
            </div>

        </div>
    </div>
</body>
</html>
