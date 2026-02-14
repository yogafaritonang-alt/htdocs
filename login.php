<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
session_start();
require 'koneksi.php';

// Cek cookie/session jika sudah login
if(isset($_SESSION['login'])) {
    header("Location: admin/index.php");
    exit;
}

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if(mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if($password == $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['admin'] = $username;
            header("Location: admin/index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <!-- Viewport Tag sangat penting untuk tampilan HP -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background: #2c3e50; justify-content: center; align-items: center; padding: 20px;">

    <!-- Wrapper login dibuat responsif dengan max-width: 100% -->
    <div style="background: white; padding: 30px; border-radius: 10px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
        
        <h2 style="text-align: center; color: #333; margin-bottom: 20px;">Login Admin</h2>
        
        <?php if(isset($error)) : ?>
            <div style="background: #ffdede; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                Username / Password salah!
            </div>
        <?php endif; ?>

        <form action="" method="post">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>

            <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Masuk</button>
        </form>

        <br>

        <a href="index.php" style="display: block; text-align: center; color: #666; text-decoration: none;">&larr; Kembali ke Beranda</a>
    </div>

</body>
</html>