<?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

// Contoh: Mengambil dokumen terbaru dari database (menggunakan tabel informasi_publik sebagai simulasi arsip)
$latestDocuments = [];
$stmt = $conn->prepare("SELECT judul, ringkasan, tanggal_publikasi, kategori FROM informasi_publik ORDER BY tanggal_publikasi DESC LIMIT 6");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $latestDocuments[] = $row;
}
$stmt->close();

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Arsip Digital - E-Kelurahan Tulang Bawang</title>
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
    
    <style>
        .archive-category {
            transition: all 0.3s;
        }
        .archive-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .document-card {
            border-left: 4px solid #0d6efd;
            transition: all 0.3s;
        }
        .document-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .search-box {
            position: relative;
        }
        .search-box i {
            position: absolute;
            top: 12px;
            left: 15px;
            color: #6c757d;
        }
        .search-box input {
            padding-left: 40px;
        }
    </style>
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
                    <a class="nav-link" href="home.php">Beranda</a>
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
                    <a class="nav-link active" aria-current="page" href="arsip.php">Arsip Digital</a>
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
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" class="form-control form-control-lg" placeholder="Cari dokumen...">
                    </div>
                </div>
                <div class="col-lg-4">
                    <select class="form-select form-select-lg">
                        <option selected>Semua Kategori</option>
                        <option>Surat Keputusan</option>
                        <option>Peraturan Desa</option>
                        <option>Laporan Keuangan</option>
                        <option>Dokumen Penduduk</option>
                        <option>Administrasi Desa</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <select class="form-select form-select-lg">
                        <option selected>Semua Tahun</option>
                        <option>2025</option>
                        <option>2024</option>
                        <option>2023</option>
                        <option>2022</option>
                        <option>2021</option>
                    </select>
                </div>
            </div>

            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-5 mb-4">Kategori Arsip</h1>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-alt fa-3x text-primary"></i>
                        </div>
                        <h4>Surat Keputusan</h4>
                        <p class="mb-0">125 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-contract fa-3x text-primary"></i>
                        </div>
                        <h4>Peraturan Desa</h4>
                        <p class="mb-0">42 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-invoice-dollar fa-3x text-primary"></i>
                        </div>
                        <h4>Laporan Keuangan</h4>
                        <p class="mb-0">78 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-id-card fa-3x text-primary"></i>
                        </div>
                        <h4>Dokumen Penduduk</h4>
                        <p class="mb-0">1,245 dokumen</p>
                    </div>
                </div>
            </div>

            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-5 mb-4">Dokumen Terbaru</h1>
            </div>

            <div class="row g-4">
                <?php foreach ($latestDocuments as $doc): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="document-card bg-light rounded p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge bg-primary"><?= htmlspecialchars($doc['kategori']) ?></span>
                            <small class="text-muted"><?= date('d M Y', strtotime($doc['tanggal_publikasi'])) ?></small>
                        </div>
                        <h4><?= htmlspecialchars($doc['judul']) ?></h4>
                        <p class="mb-3"><?= htmlspecialchars($doc['ringkasan']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">PDF, 1.2 MB</span> <a href="#" class="btn btn-sm btn-primary">Unduh <i class="fa fa-download ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($latestDocuments)): ?>
                    <div class="col-12 text-center">
                        <p>Tidak ada dokumen terbaru yang ditemukan.</p>
                    </div>
                <?php endif; ?>
            </div>

            <nav class="mt-5 wow fadeInUp" data-wow-delay="0.1s">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Sebelumnya</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Selanjutnya</a>
                    </li>
                </ul>
            </nav>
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
                    © <a class="border-bottom" href="#">E-Kelurahan Tulang Bawang</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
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
    
    <script>
        // Fungsi pencarian dokumen (ini masih client-side, bisa diubah jadi AJAX ke PHP)
        $(document).ready(function(){
            $('.search-box input').on('keyup', function(){
                var searchTerm = $(this).val().toLowerCase();
                $('.document-card').each(function(){
                    var cardText = $(this).text().toLowerCase();
                    if(cardText.indexOf(searchTerm) === -1) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                });
            });
            
            // Filter berdasarkan kategori (ini masih client-side)
            $('.form-select').on('change', function(){
                var category = $(this).val();
                if(category === 'Semua Kategori') {
                    $('.document-card').show();
                } else {
                    $('.document-card').each(function(){
                        var badgeText = $(this).find('.badge').text();
                        if(badgeText !== category) {
                            $(this).hide();
                        } else {
                            $(this).show();
                        }
                    });
                }
            });
        });
    </script>
</body>

</html><?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

// Contoh: Mengambil dokumen terbaru dari database (menggunakan tabel informasi_publik sebagai simulasi arsip)
$latestDocuments = [];
$stmt = $conn->prepare("SELECT judul, ringkasan, tanggal_publikasi, kategori FROM informasi_publik ORDER BY tanggal_publikasi DESC LIMIT 6");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $latestDocuments[] = $row;
}
$stmt->close();

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Arsip Digital - E-Kelurahan Tulang Bawang</title>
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
    
    <style>
        .archive-category {
            transition: all 0.3s;
        }
        .archive-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .document-card {
            border-left: 4px solid #0d6efd;
            transition: all 0.3s;
        }
        .document-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .search-box {
            position: relative;
        }
        .search-box i {
            position: absolute;
            top: 12px;
            left: 15px;
            color: #6c757d;
        }
        .search-box input {
            padding-left: 40px;
        }
    </style>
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
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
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
                    <a class="nav-link active" aria-current="page" href="arsip.php">Arsip Digital</a>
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
            <a href="login.php" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">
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
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" class="form-control form-control-lg" placeholder="Cari dokumen...">
                    </div>
                </div>
                <div class="col-lg-4">
                    <select class="form-select form-select-lg">
                        <option selected>Semua Kategori</option>
                        <option>Surat Keputusan</option>
                        <option>Peraturan Desa</option>
                        <option>Laporan Keuangan</option>
                        <option>Dokumen Penduduk</option>
                        <option>Administrasi Desa</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <select class="form-select form-select-lg">
                        <option selected>Semua Tahun</option>
                        <option>2025</option>
                        <option>2024</option>
                        <option>2023</option>
                        <option>2022</option>
                        <option>2021</option>
                    </select>
                </div>
            </div>

            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-5 mb-4">Kategori Arsip</h1>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-alt fa-3x text-primary"></i>
                        </div>
                        <h4>Surat Keputusan</h4>
                        <p class="mb-0">125 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-contract fa-3x text-primary"></i>
                        </div>
                        <h4>Peraturan Desa</h4>
                        <p class="mb-0">42 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-file-invoice-dollar fa-3x text-primary"></i>
                        </div>
                        <h4>Laporan Keuangan</h4>
                        <p class="mb-0">78 dokumen</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="archive-category bg-light rounded text-center p-4">
                        <div class="mb-3">
                            <i class="fa fa-id-card fa-3x text-primary"></i>
                        </div>
                        <h4>Dokumen Penduduk</h4>
                        <p class="mb-0">1,245 dokumen</p>
                    </div>
                </div>
            </div>

            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-5 mb-4">Dokumen Terbaru</h1>
            </div>

            <div class="row g-4">
                <?php foreach ($latestDocuments as $doc): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="document-card bg-light rounded p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge bg-primary"><?= htmlspecialchars($doc['kategori']) ?></span>
                            <small class="text-muted"><?= date('d M Y', strtotime($doc['tanggal_publikasi'])) ?></small>
                        </div>
                        <h4><?= htmlspecialchars($doc['judul']) ?></h4>
                        <p class="mb-3"><?= htmlspecialchars($doc['ringkasan']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">PDF, 1.2 MB</span> <a href="#" class="btn btn-sm btn-primary">Unduh <i class="fa fa-download ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($latestDocuments)): ?>
                    <div class="col-12 text-center">
                        <p>Tidak ada dokumen terbaru yang ditemukan.</p>
                    </div>
                <?php endif; ?>
            </div>

            <nav class="mt-5 wow fadeInUp" data-wow-delay="0.1s">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Sebelumnya</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Selanjutnya</a>
                    </li>
                </ul>
            </nav>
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
                    © <a class="border-bottom" href="#">E-Kelurahan Tulang Bawang</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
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
    
    <script>
        // Fungsi pencarian dokumen (ini masih client-side, bisa diubah jadi AJAX ke PHP)
        $(document).ready(function(){
            $('.search-box input').on('keyup', function(){
                var searchTerm = $(this).val().toLowerCase();
                $('.document-card').each(function(){
                    var cardText = $(this).text().toLowerCase();
                    if(cardText.indexOf(searchTerm) === -1) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                });
            });
            
            // Filter berdasarkan kategori (ini masih client-side)
            $('.form-select').on('change', function(){
                var category = $(this).val();
                if(category === 'Semua Kategori') {
                    $('.document-card').show();
                } else {
                    $('.document-card').each(function(){
                        var badgeText = $(this).find('.badge').text();
                        if(badgeText !== category) {
                            $(this).hide();
                        } else {
                            $(this).show();
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>