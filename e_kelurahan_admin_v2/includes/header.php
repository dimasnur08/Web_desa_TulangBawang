<?php
// e_kelurahan_admin_v2/includes/header.php

session_start(); // Mulai sesi di setiap halaman admin

// Pastikan koneksi database sudah tersedia
require_once __DIR__ . '/../koneksi.php';

/**
 * Fungsi untuk mendapatkan path dasar URL ke root proyek (e_kelurahan_admin_v2/).
 * Ini penting agar link CSS/JS dan navigasi berfungsi dengan benar
 * tidak peduli dari sub-folder mana file PHP diakses.
 */
function getBasePath() {
    // Dapatkan path absolut ke direktori file header.php
    $currentDir = __DIR__;

    // Dapatkan path absolut ke root proyek (e_kelurahan_admin_v2)
    $projectRoot = dirname($currentDir);

    // Dapatkan Document Root dari server web (misal: C:\laragon\www)
    $documentRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

    // Hitung path relatif dari Document Root ke Project Root
    $relativePath = str_replace($documentRoot, '', str_replace('\\', '/', $projectRoot));

    // Pastikan path diawali dengan slash dan tidak diakhiri dengan slash
    $basePath = '/' . trim($relativePath, '/');

    return $basePath;
}


$base = getBasePath(); // Dapatkan base path dinamis
$style_path = $base . '/assets/style.css'; // Path yang benar ke file CSS

// Opsional: Logika autentikasi dan otorisasi
// Jika Anda ingin mengamankan halaman admin, aktifkan kode di bawah ini:
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
//     header("Location: " . $base . "/../login.php"); // Arahkan ke login.php di root folder TTBB
//     exit();
// }


// Variabel untuk judul halaman dinamis
if (!isset($pageTitle)) {
    $pageTitle = "Admin Dashboard e-Kelurahan";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <!-- Link ke file CSS -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars($style_path); ?>">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="logo">Admin E-Kelurahan</div>
            <ul>
                <li><a href="<?php echo htmlspecialchars($base); ?>/users/read.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/penduduk/read.php"><i class="fas fa-user-friends"></i> Penduduk</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/pengajuan_surat/read.php"><i class="fas fa-file-alt"></i> Pengajuan Surat</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/pengaduan/read.php"><i class="fas fa-bullhorn"></i> Pengaduan</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/informasi_publik/read.php"><i class="fas fa-info-circle"></i> Informasi Publik</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/lampiran_surat/read.php"><i class="fas fa-paperclip"></i> Lampiran Surat</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>/lampiran_pengaduan/read.php"><i class="fas fa-folder-open"></i> Lampiran Pengaduan</a></li>
                <li class="logout-item"><a href="<?php echo htmlspecialchars($base); ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <div class="content-area">
            <div class="container">
                <!-- Header konten utama, bisa disesuaikan per halaman jika mau -->
                <header>
                    <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
                </header>
                <main>
