<?php
// Koneksi database. Sesuaikan jika username/password MySQL berbeda.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "presensi_siswa";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
