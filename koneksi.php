<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_absensi_final";
$port = 3307;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>