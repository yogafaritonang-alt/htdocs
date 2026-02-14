<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php

$host = "sql101.infinityfree.com";
$user = "if0_40933489";
$pass = "rK8SsJ0YbO1H";
$db   = "if0_40933489_thayoeat_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}


function query($query) {
    global $koneksi; 
    $result = mysqli_query($koneksi, $query); 

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row; 
    }
    return $rows; 
}
?>
