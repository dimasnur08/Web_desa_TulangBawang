<?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

// Tidak ada logika submit form langsung di sini, akan diarahkan ke submit_quick_form.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>E-Kelurahan Tulang Bawang - Sistem Administrasi Desa</title>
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
                    <a class="nav-link active" aria-current="page" href="home.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashbord.php">Dashboard</a>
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
    <div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-4 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid rounded" src="img/OIP-removebg-preview.png" alt="Desa Tulang Bawang">
            </div>
            <div class="col-lg-8 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="display-5 mb-4">Profil Singkat Desa Tulang Bawang</h1>
                <p class="mb-3">
                    Desa Tulang Bawang merupakan salah satu desa yang berada di wilayah Kabupaten Tulang Bawang, Provinsi Lampung. Desa ini dikenal dengan masyarakatnya yang ramah, serta potensi sumber daya alam dan pertanian yang cukup besar.
                </p>
                <p class="mb-3">
                    Dalam rangka meningkatkan pelayanan publik, Desa Rawajitu selatan telah menerapkan sistem informasi berbasis web. Langkah ini bertujuan untuk mempercepat proses administrasi, meningkatkan transparansi, serta mempermudah akses informasi bagi seluruh warga desa.
                </p>
                <p class="mb-3">
                    Dengan sistem ini, warga dapat mengakses layanan seperti pengajuan surat, informasi kependudukan, dan berbagai pengumuman resmi desa secara daring, tanpa harus datang langsung ke kantor desa.
                </p>
                <p class="mb-0">
                    Komitmen pemerintah desa dalam melakukan transformasi digital diharapkan mampu mendukung terwujudnya tata kelola desa yang modern, efisien, dan partisipatif.
                </p>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid facts my-5 py-5" data-parallax="scroll" data-image-src="img/carousel-1.jpg">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                <h1 class="display-4 text-white" data-toggle="counter-up">433570</h1>
                <span class="fs-5 fw-semi-bold text-light">Jumlah Penduduk</span>
            </div>
            <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                <h1 class="display-4 text-white" data-toggle="counter-up">15</h1>
                <span class="fs-5 fw-semi-bold text-light">Jumlah Kecamatan</span>
            </div>
            <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                <h1 class="display-4 text-white" data-toggle="counter-up">3466</h1>
                <span class="fs-5 fw-semi-bold text-light">Luas Wilayah (km²)</span>
            </div>
            <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                <h1 class="display-4 text-white" data-toggle="counter-up">644</h1>
                <span class="fs-5 fw-semi-bold text-light">Kebutuhan Air Minum (L/detik)</span>
            </div>
        </div>
    </div>
</div>
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <p class="fs-5 fw-bold text-primary">Panduan Penggunaan</p>
            <h1 class="display-5 mb-5">Cara Menggunakan Sistem Administrasi Kelurahan Berbasis Web</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="team-item rounded text-center p-4 bg-light h-100">
                    <div class="mb-4">
                        <i class="fa fa-envelope-open-text fa-3x text-primary"></i>
                    </div>
                    <h4 class="mb-2">Pengajuan Surat</h4>
                    <p class="text-muted">Pilih menu <strong>"Layanan Surat"</strong>, lalu isi formulir sesuai kebutuhan. Pastikan semua data diisi lengkap dan benar, seperti: nama lengkap, NIK, alamat, jenis surat yang diajukan, serta unggah dokumen pendukung jika diminta.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="team-item rounded text-center p-4 bg-light h-100">
                    <div class="mb-4">
                        <i class="fa fa-id-card fa-3x text-primary"></i>
                    </div>
                    <h4 class="mb-2">Informasi Kependudukan</h4>
                    <p class="text-muted">Melalui menu <strong>"Data Penduduk"</strong>, warga dapat melihat informasi kependudukan seperti nomor KK, NIK, nama anggota keluarga, dan status administrasi. Data ini ditampilkan berdasarkan hasil input dari petugas kelurahan.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="team-item rounded text-center p-4 bg-light h-100">
                    <div class="mb-4">
                        <i class="fa fa-bullhorn fa-3x text-primary"></i>
                    </div>
                    <h4 class="mb-2">Pengumuman Desa</h4>
                    <p class="text-muted">Klik menu <strong>"Informasi Publik"</strong> untuk membaca informasi terbaru seperti kegiatan desa, jadwal pelayanan, bantuan sosial, dan pengumuman penting lainnya. Pengumuman diperbarui secara berkala oleh admin kelurahan.</p>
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