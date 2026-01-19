<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "guciku";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal");
}

?>

