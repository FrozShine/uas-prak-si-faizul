<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db = "cekstok_lg"; // Ganti dengan nama database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
