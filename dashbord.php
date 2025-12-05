<?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

// Periksa apakah pengguna sudah login
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php'); // Arahkan ke halaman login jika belum login
//     exit();
// }

// Anda bisa mengambil data pengguna dari database jika diperlukan
// $user_id = $_SESSION['user_id'];
// $user_role = $_SESSION['user_role'];

// Contoh: Mengambil jumlah total penduduk dari database
$totalPenduduk = 0;
$result_penduduk = $conn->query("SELECT COUNT(*) AS total FROM penduduk");
if ($result_penduduk) {
    $row_penduduk = $result_penduduk->fetch_assoc();
    $totalPenduduk = $row_penduduk['total'];
}

// ... (logika lain untuk mengambil statistik dinamis dari database)

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard - E-Kelurahan Tulang Bawang</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <link href="img/favicon.ico" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">  

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <div class="container-fluid bg-dark text-light px-0 py-2">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <span class="fa fa-phone-alt me-2"></span>
                    <span>(0726) 123456</span>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <span class="far fa-envelope me-2"></span>
                    <span>kelurahan@tulangbawang.go.id</span>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center mx-n2">
                    <span>Follow Us:</span>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            <h1 class="m-0">E-Kelurahan</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link " href="home.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="dashbord.php">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="data.php"> Data Penduduk
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="pelayanan.php"> Pelayanan Surat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="arsip.php">Arsip Digital</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="informasi.php">Informasi Publik</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kontak.php">Kontak</a>
                </li>
            </ul>
            <a href="index.php" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">
                Login <i class="fa fa-sign-in-alt ms-2"></i>
            </a>
        </div>
    </div>
</nav>
<div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/10554366_202012010709420714.avif" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h1 class="display-1 text-white mb-5 animated slideInDown">Tulang Bawang</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/Screenshot 2025-04-30 000849.png" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-7">
                                    <h1 class="display-1 text-white mb-5 animated slideInDown">Rawajitu Selatan</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <div class="container-fluid top-feature py-5 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-id-card text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Pengelolaan Data Penduduk</h4>
                                <span>Basis data penduduk terpusat mencakup KTP, KK, alamat, dan status kependudukan.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-envelope-open-text text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Pembuatan dan Pengajuan Surat</h4>
                                <span>Ajukan surat domisili, SKTM, dan lainnya secara online tanpa harus ke kantor kelurahan.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-archive text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Manajemen Arsip Digital</h4>
                                <span>Dokumen administrasi tersimpan rapi dan mudah dicari melalui sistem digital.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.7s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5 mt-4" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-comments text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Layanan Pengaduan & Informasi Publik</h4>
                                <span>Warga dapat menyampaikan keluhan dan melihat pengumuman dari kelurahan secara langsung.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.9s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5 mt-4" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-chart-bar text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Dashboard Kelurahan</h4>
                                <span>Menyajikan statistik kependudukan dan data layanan administrasi yang telah dilakukan.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-end">
                <div class="col-lg-3 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid rounded" src="img/OIP-removebg-preview.png" alt="Ilustrasi Kelurahan">
                </div>
    
                <div class="col-lg-6 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                    <h1 class="display-1 text-primary mb-0"><i class="fa fa-building"></i></h1>
                    <p class="text-primary mb-4">Sistem Administrasi Kelurahan</p>
                    <h1 class="display-5 mb-4">Pelayanan Administratif yang Cepat dan Transparan</h1>
                    <p class="mb-4">
                        Sistem ini dirancang untuk mempermudah warga dalam mengakses layanan kelurahan, seperti pengajuan surat, pengaduan, serta akses informasi. 
                        Dengan digitalisasi data dan arsip, setiap layanan menjadi lebih efisien, transparan, dan dapat diakses kapan saja.
                    </p>
                </div>
    
                <div class="col-lg-3 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row g-5">
                        <div class="col-12 col-sm-6 col-lg-12">
                            <div class="border-start ps-4">
                                <i class="fa fa-database fa-3x text-primary mb-3"></i>
                                <h4 class="mb-3">Data Terintegrasi</h4>
                                <span>Semua informasi penduduk tersimpan dalam sistem terpusat untuk kemudahan akses dan akurasi.</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-12">
                            <div class="border-start ps-4">
                                <i class="fa fa-globe fa-3x text-primary mb-3"></i>
                                <h4 class="mb-3">Akses Online</h4>
                                <span>Warga dapat mengurus keperluan administratif dari rumah melalui platform digital.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="fs-5 fw-bold text-primary">Kenapa Memilih Sistem Ini?</p>
                    <h1 class="display-5 mb-4">Alasan Mengapa Sistem Ini Membantu Warga dan Kelurahan</h1>
                    <p class="mb-4">
                        Sistem Administrasi Kelurahan berbasis web hadir untuk menjawab kebutuhan layanan publik yang cepat, transparan, dan efisien. 
                        Warga tidak perlu lagi datang langsung ke kantor untuk mengurus administrasi dasar karena semua tersedia secara online.Proses 
                        pengajuan dokumen menjadi lebih cepat dan efisien, notifikasi status pengajuan pun memberikan kepastian tanpa perlu bolak-balik 
                        ke kantor kelurahan. Selain itu, pengisian data secara digital meminimalisir kesalahan administratif dan meningkatkan 
                        akuntabilitas setiap proses. Warga pun merasakan pelayanan yang lebih baik karena petugas kelurahan dapat fokus pada 
                        tugas yang lebih strategis.
                    </p>
                </div>
    
                <div class="col-lg-6">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="row g-4">
                                <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                                    <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                        <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width: 90px; height: 90px;">
                                            <i class="fa fa-check-circle fa-3x text-primary"></i>
                                        </div>
                                        <h4 class="mb-0">Proses Cepat & Akurat</h4>
                                    </div>
                                </div>
                                <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                                    <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                        <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width: 90px; height: 90px;">
                                            <i class="fa fa-user-shield fa-3x text-primary"></i>
                                        </div>
                                        <h4 class="mb-0">Data Aman & Terintegrasi</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 wow fadeIn" data-wow-delay="0.7s">
                            <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width: 90px; height: 90px;">
                                    <i class="fa fa-laptop-code fa-3x text-primary"></i>
                                </div>
                                <h4 class="mb-0">Akses Mudah 24/7</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid quote my-5 py-5" data-parallax="scroll" data-image-src="img/carousel-2.jpg">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white rounded p-4 p-sm-5 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="display-6 text-center mb-4">Form Pengajuan Surat atau Pengaduan</h1>
                        <p class="text-center mb-4">Isi formulir berikut untuk mengajukan surat keterangan atau menyampaikan pengaduan kepada pihak kelurahan.</p>
                        <form action="submit_quick_form.php" method="POST"> <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-light border-0" id="nama" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="nama">Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-light border-0" id="nik" name="nik" placeholder="NIK" required>
                                        <label for="nik">NIK</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-light border-0" id="alamat" name="alamat" placeholder="Alamat" required>
                                        <label for="alamat">Alamat</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-light border-0" id="jenisSurat" name="jenis_layanan" aria-label="Jenis Layanan" required>
                                            <option selected>Pilih Jenis Layanan</option>
                                            <option value="domisili">Surat Keterangan Domisili</option>
                                            <option value="sktm">Surat Keterangan Tidak Mampu (SKTM)</option>
                                            <option value="pengantar">Surat Pengantar</option>
                                            <option value="pengaduan">Pengaduan Warga</option>
                                        </select>
                                        <label for="jenisSurat">Jenis Layanan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control bg-light border-0" placeholder="Isi keterangan atau pengaduan Anda" id="pesan" name="pesan" style="height: 120px" required></textarea>
                                        <label for="pesan">Keterangan / Pesan</label>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button class="btn btn-primary py-3 px-4" type="submit">Kirim Permohonan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid bg-dark text-light footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-4">Kantor Kelurahan</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Merdeka No.123, Tulang Bawang, Lampung</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>(0726) 123456</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>kelurahan@tulangbawang.go.id</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-square btn-outline-light rounded-circle me-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-square btn-outline-light rounded-circle me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-outline-light rounded-circle me-2" href="#"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-square btn-outline-light rounded-circle me-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-4">Layanan Kelurahan</h4>
                <a class="btn btn-link" href="#">Pengajuan Surat Domisili</a>
                <a class="btn btn-link" href="#">Pembuatan SKTM</a>
                <a class="btn btn-link" href="#">Pengaduan Warga</a>
                <a class="btn btn-link" href="#">Laporan Kependudukan</a>
                <a class="btn btn-link" href="#">Manajemen Arsip</a>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-4">Navigasi Cepat</h4>
                <a class="btn btn-link" href="#">Tentang Sistem</a>
                <a class="btn btn-link" href="kontak.php">Kontak</a>
                <a class="btn btn-link" href="#">Panduan Penggunaan</a>
                <a class="btn btn-link" href="#">Kebijakan Privasi</a>
                <a class="btn btn-link" href="#">Bantuan</a>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-4">Info & Pengumuman</h4>
                <p>Dapatkan informasi terbaru mengenai layanan dan pengumuman kelurahan melalui email.</p>
                <div class="position-relative w-100">
                    <input class="form-control bg-light border-light w-100 py-3 ps-4 pe-5" type="text" placeholder="Masukkan email Anda">
                    <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Kirim</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#">Your Site Name</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/parallax/parallax.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <script src="js/main.js"></script>
</body>

</html>