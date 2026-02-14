<!--Yoga Febrianto Aritonang (240304089) -->
<!--Thabita Isabela Simatupang (240304087) -->
<!--Daniel Parlindungan Simbolon (240304076) -->

<?php
session_start();

$_SESSION = [];

session_unset();

session_destroy();

header("Location: index.php");
exit;
?>
