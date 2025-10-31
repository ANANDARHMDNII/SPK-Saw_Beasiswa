<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "spk_beasiswa";

// Koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");
