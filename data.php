<?php
// data.php

// Untuk tujuan debugging: Aktifkan tampilan error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); // Mulai sesi jika Anda menggunakan sesi untuk autentikasi atau lainnya
include_once 'db_connection.php'; // Sertakan file koneksi database

$populationData = [];
$totalPenduduk = 0;
$totalLakiLaki = 0;
$totalPerempuan = 0;
// $totalKK tetap statis karena tidak ada kolom spesifik di tabel penduduk untuk KK
// Dalam aplikasi nyata, ini bisa dihitung dari kolom 'status_dalam_keluarga' atau tabel terpisah
$totalKK = 0; // Set to 0, or query if you have a way to count it from DB

// --- Mulai Pengambilan Data dari Database ---

// Query dasar untuk mengambil data penduduk
$sql_select = "SELECT id, nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, rt_rw, status_kependudukan FROM penduduk WHERE 1=1";
$params = [];
$types = "";

// Menerapkan filter dari GET parameters
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = '%' . strtolower($_GET['search']) . '%';
    $sql_select .= " AND (LOWER(nama_lengkap) LIKE ? OR LOWER(nik) LIKE ?)";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if (isset($_GET['rt']) && !empty($_GET['rt'])) {
    $rtFilter = $_GET['rt'];
    $sql_select .= " AND rt_rw = ?";
    $params[] = $rtFilter;
    $types .= "s";
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $statusFilter = $_GET['status']; // Nilai ENUM di DB harus cocok dengan ini
    $sql_select .= " AND status_kependudukan = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$sql_select .= " ORDER BY nama_lengkap ASC";

$stmt = $conn->prepare($sql_select);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $populationData[] = $row;
}
$stmt->close();

// Mengambil statistik dari database
$result_total = $conn->query("SELECT COUNT(*) AS total FROM penduduk");
if ($result_total) {
    $totalPenduduk = $result_total->fetch_assoc()['total'];
}

$result_male = $conn->query("SELECT COUNT(*) AS total FROM penduduk WHERE jenis_kelamin = 'Laki-laki'");
if ($result_male) {
    $totalLakiLaki = $result_male->fetch_assoc()['total'];
}

$result_female = $conn->query("SELECT COUNT(*) AS total FROM penduduk WHERE jenis_kelamin = 'Perempuan'");
if ($result_female) {
    $totalPerempuan = $result_female->fetch_assoc()['total'];
}

// Untuk total KK, Anda perlu mekanisme di DB untuk menghitungnya.
// Misalnya, jika Anda memiliki kolom 'status_dalam_keluarga' dengan nilai 'Kepala Keluarga'
// $result_kk = $conn->query("SELECT COUNT(*) AS total FROM penduduk WHERE status_dalam_keluarga = 'Kepala Keluarga'");
// if ($result_kk) {
//     $totalKK = $result_kk->fetch_assoc()['total'];
// }
// Jika tidak ada, biarkan 0 atau angka dummy sampai Anda mengimplementasikan fitur itu.

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Data Penduduk - E-Kelurahan Tulang Bawang</title>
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
        .data-table th {
            background-color: #0d6efd;
            color: white;
            vertical-align: middle;
        }
        /* Update class names to match ENUM values in DB, replacing spaces with hyphens */
        .status-aktif {
            color: #198754;
            font-weight: 500;
        }
        .status-tidak-aktif {
            color: #6c757d; /* Gray */
            font-weight: 500;
        }
        .status-pindah {
            color: #dc3545;
            font-weight: 500;
        }
        .status-meninggal {
            color: #dc3545;
            font-weight: 500;
        }
        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .pagination .page-link {
            color: #0d6efd;
        }
        .filter-card {
            border-left: 4px solid #0d6efd;
        }
        .badge-gender {
            font-size: 0.8em;
            padding: 5px 8px;
        }
        /* Update class names to match ENUM values in DB, replacing spaces with hyphens */
        .badge-laki-laki {
            background-color: #0dcaf0;
        }
        .badge-perempuan {
            background-color: #ffc0cb;
            color: #000;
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
                    <a class="nav-link active" aria-current="page" href="data.php"> Data Penduduk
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
            <div class="row mb-4">
                <div class="col-md-6">
                    <h2 class="mb-0">Daftar Penduduk Kelurahan Tulang Bawang</h2>
                </div>
            </div>

            <div class="card filter-card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-filter me-2"></i>Filter Data</h5>
                    <form action="data.php" method="GET">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Cari Nama/NIK</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    <input type="text" class="form-control" id="search" name="search" placeholder="Nama atau NIK..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="rt" class="form-label">RT/RW</label>
                                <select class="form-select" id="rt" name="rt">
                                    <option value="">Semua RT/RW</option>
                                    <?php
                                    // Ambil daftar RT/RW unik dari database
                                    // Buka koneksi lagi sebentar khusus untuk ini atau lakukan sebelum $conn->close()
                                    // Untuk kesederhanaan demo, kita buat koneksi baru jika $conn sudah ditutup
                                    $temp_conn = new mysqli($servername, $username, $password, $dbname);
                                    $rt_rw_list = [];
                                    $result_rt = $temp_conn->query("SELECT DISTINCT rt_rw FROM penduduk ORDER BY rt_rw ASC");
                                    if ($result_rt && $result_rt->num_rows > 0) {
                                        while ($row_rt = $result_rt->fetch_assoc()) {
                                            $rt_rw_list[] = $row_rt['rt_rw'];
                                        }
                                    }
                                    $temp_conn->close(); // Tutup koneksi temporer
                                    
                                    foreach ($rt_rw_list as $rt_option): ?>
                                        <option value="<?= htmlspecialchars($rt_option) ?>" <?= (($_GET['rt'] ?? '') == $rt_option) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($rt_option) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Semua Status</option>
                                    <?php
                                    // Daftar status kependudukan (sesuai ENUM di DB)
                                    $status_options = ['Aktif', 'Tidak Aktif', 'Pindah', 'Meninggal'];
                                    foreach ($status_options as $status_option): ?>
                                        <option value="<?= htmlspecialchars($status_option) ?>" <?= (($_GET['status'] ?? '') == $status_option) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($status_option) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Penduduk</h5>
                            <h2 class="text-primary"><?= number_format($totalPenduduk) ?></h2>
                            <p class="card-text text-muted">Jiwa</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Laki-laki</h5>
                            <h2 class="text-success"><?= number_format($totalLakiLaki) ?></h2>
                            <p class="card-text text-muted"><?= $totalPenduduk > 0 ? round(($totalLakiLaki / $totalPenduduk) * 100, 1) : 0 ?>%</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-danger">
                        <div class="card-body text-center">
                            <h5 class="card-title">Perempuan</h5>
                            <h2 class="text-danger"><?= number_format($totalPerempuan) ?></h2>
                            <p class="card-text text-muted"><?= $totalPenduduk > 0 ? round(($totalPerempuan / $totalPenduduk) * 100, 1) : 0 ?>%</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-warning">
                        <div class="card-body text-center">
                            <h5 class="card-title">Kepala Keluarga</h5>
                            <h2 class="text-warning"><?= number_format($totalKK) ?></h2>
                            <p class="card-text text-muted">KK</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover data-table">
                            <thead>
                                <tr>
                                    <th width="50">No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>TTL</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($populationData)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($populationData as $person): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($person['nik']) ?></td>
                                            <td><?= htmlspecialchars($person['nama_lengkap']) ?></td>
                                            <td><?= htmlspecialchars($person['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($person['tanggal_lahir'])) ?></td>
                                            <td><span class="badge badge-gender badge-<?= strtolower($person['jenis_kelamin']) ?>"><?= htmlspecialchars($person['jenis_kelamin']) ?></span></td>
                                            <td><?= htmlspecialchars($person['alamat']) ?></td>
                                            <td><span class="status-<?= strtolower(str_replace(' ', '-', $person['status_kependudukan'])) ?>"><?= htmlspecialchars($person['status_kependudukan']) ?></span></td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-primary" title="Detail">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-outline-success" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data penduduk yang ditemukan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <nav aria-label="Page navigation" class="mt-4">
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
                    &copy; <a class="border-bottom" href="#">E-Kelurahan Tulang Bawang</a>, All Right Reserved.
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
        $(document).ready(function() {
            // Karena filter sekarang ditangani oleh PHP (server-side), JS ini tidak lagi berfungsi untuk filtering langsung.
            // Form akan disubmit dan PHP akan memfilter.
            // Anda bisa menghapus bagian ini jika tidak ada penggunaan JS filter lagi,
            // atau mengubahnya untuk AJAX live search jika mau.
            /*
            $('#search').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });

            $('#rt').on('change', function() {
                var rtValue = $(this).val();
                if (rtValue === "") {
                    $('tbody tr').show();
                } else {
                    $('tbody tr').each(function() {
                        var rowRt = $(this).find('td:eq(5)').text();
                        $(this).toggle(rowRt.indexOf(rtValue) > -1);
                    });
                }
            });

            $('#status').on('change', function() {
                var statusValue = $(this).val();
                if (statusValue === "") {
                    $('tbody tr').show();
                } else {
                    $('tbody tr').each(function() {
                        var rowStatus = $(this).find('td:eq(6)').text().toLowerCase();
                        $(this).toggle(rowStatus.indexOf(statusValue) > -1);
                    });
                }
            });
            */
        });
    </script>
</body>

</html>