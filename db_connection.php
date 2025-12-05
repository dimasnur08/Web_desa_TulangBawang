<?php
// Pengaturan koneksi database
$servername = "localhost"; // Biasanya 'localhost' untuk server lokal
$username = "root";       // Username database Anda (default XAMPP/WAMP adalah 'root')
$password = "";           // Password database Anda (default XAMPP/WAMP biasanya kosong)
$dbname = "e_kelurahan_db"; // Nama database yang sudah Anda buat

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set karakter set untuk koneksi
$conn->set_charset("utf8mb4");
?>