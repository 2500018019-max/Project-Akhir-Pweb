<?php
$host = "localhost";
$user = "root"; // Username default bawaan Laragon
$pass = "";     // Password default Laragon memang kosong
$db   = "cuppa_db"; // Nama database yang akan kita buat

// Mencoba terhubung ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek jika koneksi gagal
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>