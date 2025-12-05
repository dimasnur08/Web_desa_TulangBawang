<?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namaLengkap = htmlspecialchars($_POST['nama_lengkap']);
    $nik = htmlspecialchars($_POST['nik']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $password = $_POST['password']; // Password plain text
    $confirmPassword = $_POST['confirm_password']; // Password konfirmasi
    $agreeTerms = isset($_POST['agree_terms']) ? 1 : 0;

    // Validasi input
    if (empty($namaLengkap) || empty($nik) || empty($email) || empty($password) || empty($confirmPassword) || !$agreeTerms) {
        header("Location: login.php?registration_error=incomplete_fields");
        exit();
    }

    if ($password !== $confirmPassword) {
        header("Location: login.php?registration_error=password_mismatch");
        exit();
    }

    // Hash password sebelum menyimpan
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah NIK atau email sudah terdaftar
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE nik = ? OR email = ?");
    $stmt_check->bind_param("ss", $nik, $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        header("Location: login.php?registration_error=duplicate_user"); // User sudah ada
        $stmt_check->close();
        $conn->close();
        exit();
    }
    $stmt_check->close();

    // Masukkan data user baru ke database
    $stmt_insert = $conn->prepare("INSERT INTO users (nama_lengkap, nik, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'warga')");
    $stmt_insert->bind_param("sssss", $namaLengkap, $nik, $email, $phone, $hashedPassword);

    if ($stmt_insert->execute()) {
        header("Location: login.php?registration_success=true"); // Registrasi berhasil
    } else {
        header("Location: login.php?registration_error=db_error"); // Error database
    }
    $stmt_insert->close();
} else {
    // Jika diakses langsung tanpa POST request
    header("Location: login.php");
}

$conn->close(); // Tutup koneksi database
exit();
?>