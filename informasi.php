<?php
session_start();
include_once 'db_connection.php'; // Sertakan file koneksi database

$infoData = [];
$categories = [];
$months = [];

// Ambil semua informasi publik dari database
$result_info = $conn->query("SELECT id, judul, kategori, ringkasan, konten_lengkap, tanggal_publikasi, views_count FROM informasi_publik ORDER BY tanggal_publikasi DESC");

if ($result_info) {
    while ($row = $result_info->fetch_assoc()) {
        $infoData[] = $row;
        // Hitung kategori
        $categories[$row['kategori']] = isset($categories[$row['kategori']]) ? $categories[$row['kategori']] + 1 : 1;
        // Hitung arsip bulan
        $monthYear = date('Y-m', strtotime($row['tanggal_publikasi']));
        $monthName = date('F Y', strtotime($row['tanggal_publikasi']));
        $months[$monthYear] = $monthName;
    }
    krsort($months); // Urutkan bulan secara descending
}

// Untuk informasi penting (3 terbaru)
$importantInfo = array_slice($infoData, 0, 3);

$categoryNames = [
    'pengumuman' => 'Pengumuman Resmi',
    'kegiatan' => 'Kegiatan Kelurahan',
    'bansos' => 'Bantuan Sosial',
    'lowongan' => 'Lowongan Kerja',
    'keuangan' => 'Laporan Keuangan',
    'kesehatan' => 'Informasi Kesehatan',
    'Pesan Kontak' => 'Pesan Kontak', // Tambahkan jika kontak form masuk sini
    'Umum' => 'Umum' // Tambahkan jika pengaduan umum masuk sini
];

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Informasi Publik - Sistem Administrasi Kelurahan</title>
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
    
    <link href="css/informasi.css" rel="stylesheet">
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
                    <a class="nav-link" href="arsip.php">Arsip Digital</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="informasi.php">Informasi Publik</a>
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
            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Kategori Informasi</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush" id="categoryFilter">
                                <li class="list-group-item d-flex justify-content-between align-items-center category-item active" data-category="all">
                                    <span>Semua Kategori</span>
                                    <span class="badge bg-primary rounded-pill"><?= count($infoData) ?></span>
                                </li>
                                <?php
                                foreach ($categories as $categorySlug => $count): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center category-item" data-category="<?= $categorySlug ?>">
                                    <span><?= $categoryNames[$categorySlug] ?? ucfirst($categorySlug) ?></span>
                                    <span class="badge bg-primary rounded-pill"><?= $count ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Arsip Informasi</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush" id="monthFilter">
                                <li class="list-group-item month-item active" data-month="all">Semua Bulan</li>
                                <?php
                                foreach ($months as $monthSlug => $monthName): ?>
                                <li class="list-group-item month-item" data-month="<?= $monthSlug ?>"><?= $monthName ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Informasi Penting</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($importantInfo as $info): ?>
                            <div class="mb-3">
                                <h6><a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#infoModal" data-info-id="<?= $info['id'] ?>"><?= htmlspecialchars($info['judul']) ?></a></h6>
                                <small class="text-muted"><?= date('d M Y', strtotime($info['tanggal_publikasi'])) ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-9">
                    <div class="search-box mb-4 p-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="searchInput" placeholder="Cari informasi...">
                                    <button class="btn btn-primary" type="button" id="searchButton">
                                        <i class="fa fa-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" id="sortSelect">
                                    <option value="newest">Terbaru</option>
                                    <option value="oldest">Terlama</option>
                                    <option value="popular">Paling Banyak Dilihat</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <h3 class="mb-4">Informasi Terbaru</h3>
                        <div class="row g-4" id="highlightedInfo">
                            <?php
                            // Display the latest 2 information for highlighted section
                            $latestHighlighted = array_slice($infoData, 0, 2);
                            foreach ($latestHighlighted as $info):
                            ?>
                            <div class="col-md-6 info-card" data-category="<?= htmlspecialchars($info['kategori']) ?>" data-date="<?= htmlspecialchars($info['tanggal_publikasi']) ?>" data-id="<?= $info['id'] ?>">
                                <div class="card shadow-sm h-100">
                                    <div class="card-body">
                                        <span class="badge bg-secondary mb-2"><?= htmlspecialchars($categoryNames[$info['kategori']] ?? ucfirst($info['kategori'])) ?></span>
                                        <h5 class="card-title"><?= htmlspecialchars($info['judul']) ?></h5>
                                        <p class="card-text text-muted small"><?= htmlspecialchars($info['ringkasan']) ?></p>
                                        <p class="card-text"><small class="text-muted">Diterbitkan pada: <?= date('d M Y', strtotime($info['tanggal_publikasi'])) ?></small></p>
                                        <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#infoModal" data-info-id="<?= $info['id'] ?>">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($latestHighlighted)): ?>
                                <div class="col-12 text-center">
                                    <p>Tidak ada informasi terbaru untuk ditampilkan.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Semua Informasi Publik</h3>
                            <div class="d-flex align-items-center">
                                <span class="me-2">Tampilkan:</span>
                                <select class="form-select form-select-sm w-auto" id="itemsPerPage">
                                    <option value="6">6</option>
                                    <option value="12">12</option>
                                    <option value="24">24</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-4" id="infoContainer">
                            <?php
                            // All information will be rendered and then JavaScript will handle filtering/pagination.
                            foreach ($infoData as $info):
                            ?>
                            <div class="col-md-6 info-card" data-category="<?= htmlspecialchars($info['kategori']) ?>" data-date="<?= htmlspecialchars($info['tanggal_publikasi']) ?>" data-id="<?= $info['id'] ?>">
                                <div class="card shadow-sm h-100">
                                    <div class="card-body">
                                        <span class="badge bg-info mb-2"><?= htmlspecialchars($categoryNames[$info['kategori']] ?? ucfirst($info['kategori'])) ?></span>
                                        <h5 class="card-title"><?= htmlspecialchars($info['judul']) ?></h5>
                                        <p class="card-text text-muted small"><?= htmlspecialchars($info['ringkasan']) ?></p>
                                        <p class="card-text"><small class="text-muted">Diterbitkan pada: <?= date('d M Y', strtotime($info['tanggal_publikasi'])) ?></small></p>
                                        <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#infoModal" data-info-id="<?= $info['id'] ?>">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                             <?php if (empty($infoData)): ?>
                                <div class="col-12 text-center">
                                    <p>Belum ada informasi publik yang tersedia.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center" id="pagination">
                            </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="infoModalLabel">Detail Informasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBodyContent">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" id="printInfo">
                        <i class="fas fa-print me-2"></i>Cetak
                    </button>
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
                    © <a class="border-bottom" href="#">E-Kelurahan Tulang Bawang</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
                </div>
            </div>
        </div>
    </div>

    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        // Data dari PHP harus di-JSON-encode agar bisa diakses di JavaScript
        const INFO_DATA = <?= json_encode($infoData); ?>;
    </script>
    <script src="js/informasi.js"></script>
</body>

</html>