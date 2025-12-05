<?php
// pengaduan.php

// Untuk tujuan debugging: Aktifkan tampilan error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// session_start(); // Mulai sesi untuk manajemen pengguna
include_once 'db_connection.php'; // Sertakan file koneksi database

$complaintSubmitted = false;
$uploadErrors = []; // Array untuk menyimpan pesan kesalahan upload
$historyComplaintsAll = []; // Riwayat semua pengaduan
$historyComplaintsPending = []; // Riwayat pengaduan Menunggu
$historyComplaintsProcess = []; // Riwayat pengaduan Diproses
$historyComplaintsCompleted = []; // Riwayat pengaduan Selesai
$historyMessage = ""; // Pesan jika riwayat tidak tersedia

// Proses pengiriman formulir pengaduan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kategori'])) { // Pastikan ini adalah submit form pengaduan
    // Collect form data
    $nama = htmlspecialchars($_POST['nama']);
    $nik = htmlspecialchars($_POST['nik']);
    $email = htmlspecialchars($_POST['email']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $pengaduan = htmlspecialchars($_POST['pengaduan']);
    $agreeTerms = isset($_POST['agreeTerms']) ? 1 : 0;

    // Dapatkan user_id jika pengguna login, jika tidak, biarkan NULL
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    // Prepare and bind for pengaduan table
    // Perhatikan: string format 'issssssss' di bind_param harus sesuai dengan urutan dan tipe data kolom.
    // user_id (i), nama (s), nik (s), email (s), telepon (s), alamat (s), kategori (s), pengaduan (s), status (s)
    $stmt_pengaduan = $conn->prepare("INSERT INTO pengaduan (user_id, nama_pelapor, nik_pelapor, email_pelapor, telepon_pelapor, alamat_pelapor, kategori, isi_pengaduan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $status_default = "Menunggu";

    // Bind parameter. Jika user_id adalah NULL dan kolom di DB INT NULLABLE, ini akan berfungsi.
    $stmt_pengaduan->bind_param("issssssss", $user_id, $nama, $nik, $email, $telepon, $alamat, $kategori, $pengaduan, $status_default);

    if ($stmt_pengaduan->execute()) {
        $last_pengaduan_id = $conn->insert_id; // Get the ID of the newly inserted complaint

        // Handle file uploads
        if (isset($_FILES['lampiran']) && count($_FILES['lampiran']['name']) > 0 && $_FILES['lampiran']['name'][0] != '') {
            $uploadDir = 'uploads/complaints/'; // Pastikan direktori ini ada dan writable
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) { // Buat direktori secara rekursif
                    $uploadErrors[] = "Gagal membuat direktori upload: " . $uploadDir;
                }
            }

            foreach ($_FILES['lampiran']['name'] as $key => $fileName) {
                // Periksa apakah ada error saat upload file spesifik ini
                if ($_FILES['lampiran']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileTmpName = $_FILES['lampiran']['tmp_name'][$key];
                    $fileSize = $_FILES['lampiran']['size'][$key];
                    $fileType = $_FILES['lampiran']['type'][$key];

                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

                    if (in_array($fileExt, $allowedExtensions)) {
                        if ($fileSize <= 2 * 1024 * 1024) { // Max 2MB
                            $newFileName = uniqid('', true) . "." . $fileExt;
                            $fileDestination = $uploadDir . $newFileName;
                            
                            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                                // Save file info to lampiran_pengaduan table
                                $stmt_lampiran = $conn->prepare("INSERT INTO lampiran_pengaduan (pengaduan_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
                                $stmt_lampiran->bind_param("isss", $last_pengaduan_id, $fileName, $fileDestination, $fileType);
                                if (!$stmt_lampiran->execute()) {
                                    $uploadErrors[] = "Gagal menyimpan info lampiran ke database untuk file: " . htmlspecialchars($fileName) . " - " . $stmt_lampiran->error;
                                }
                                $stmt_lampiran->close();
                            } else {
                                $uploadErrors[] = "Gagal memindahkan file: " . htmlspecialchars($fileName);
                            }
                        } else {
                            $uploadErrors[] = "Ukuran file terlalu besar (maks 2MB): " . htmlspecialchars($fileName);
                        }
                    } else {
                        $uploadErrors[] = "Tipe file tidak diizinkan: " . htmlspecialchars($fileName);
                    }
                } else if ($_FILES['lampiran']['error'][$key] != UPLOAD_ERR_NO_FILE) {
                    // Tangani error upload PHP lainnya, kecuali UPLOAD_ERR_NO_FILE (tidak ada file yang diupload)
                    $uploadErrors[] = "Error upload file " . htmlspecialchars($fileName) . ": Kode error " . $_FILES['lampiran']['error'][$key];
                }
            }
        }
        $complaintSubmitted = true;
    } else {
        echo "<div class='alert alert-danger'>Terjadi kesalahan saat mengirim pengaduan: " . $stmt_pengaduan->error . "</div>";
    }
    $stmt_pengaduan->close();
}

// --- Logika Pengambilan Riwayat Pengaduan untuk Tab ---

// Filter berdasarkan user_id yang sedang login, jika ada
$filter_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

if ($filter_user_id !== NULL) {
    // Fungsi pembantu untuk mengambil data riwayat berdasarkan status
    function getComplaintsByStatus($conn, $userId, $status = null) {
        $complaints = [];
        $sql = "SELECT * FROM pengaduan WHERE user_id = ?";
        $types = "i";
        $params = [$userId];

        if ($status !== null) {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $status;
        }
        $sql .= " ORDER BY tanggal_pengaduan DESC LIMIT 5"; // Mengambil 5 terbaru

        $stmt = $conn->prepare($sql);
        if ($stmt) { // Pastikan prepare berhasil
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()) {
                $complaints[] = $row;
            }
            $stmt->close();
        } else {
            // Error handling jika prepared statement gagal (contoh, salah query)
            error_log("Failed to prepare statement for complaints: " . $conn->error);
        }
        return $complaints;
    }

    $historyComplaintsAll = getComplaintsByStatus($conn, $filter_user_id);
    $historyComplaintsPending = getComplaintsByStatus($conn, $filter_user_id, 'Menunggu');
    $historyComplaintsProcess = getComplaintsByStatus($conn, $filter_user_id, 'Diproses');
    $historyComplaintsCompleted = getComplaintsByStatus($conn, $filter_user_id, 'Selesai');

} else {
    $historyMessage = "Silakan login untuk melihat riwayat pengaduan Anda.";
}

// --- Tutup koneksi database di akhir skrip ---
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pengaduan Warga - E-Kelurahan Tulang Bawang</title>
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
        .complaint-card {
            transition: all 0.3s;
            border-left: 4px solid;
        }
        .complaint-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .status-pending {
            border-left-color: #ffc107;
        }
        .status-process {
            border-left-color: #0dcaf0;
        }
        .status-completed {
            border-left-color: #198754;
        }
        .status-rejected {
            border-left-color: #dc3545;
        }
        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .badge-process {
            background-color: #cce5ff;
            color: #004085;
        }
        .badge-completed {
            background-color: #198754;
        }
        .badge-rejected {
            background-color: #dc3545;
        }
        .tab-content {
            padding: 20px;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
        .attachment-thumbnail {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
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
                    <a class="nav-link " href="home.php">Beranda</a>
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
                    <a class="nav-link active" aria-current="page" href="pengaduan.php">Pengaduan</a>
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
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="form-section wow fadeInUp" data-wow-delay="0.1s">
                        <h3 class="mb-4">Buat Pengaduan Baru</h3>
                        <?php if ($complaintSubmitted): ?>
                            <div class="alert alert-success" role="alert">Pengaduan Anda telah berhasil dikirim! Kami akan segera memprosesnya.</div>
                        <?php endif; ?>
                        <?php if (!empty($uploadErrors)): ?>
                            <?php foreach ($uploadErrors as $error): ?>
                                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <form id="complaintForm" method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="nama">Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nik" name="nik" placeholder="Nomor NIK" required>
                                        <label for="nik">Nomor NIK</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Alamat Email" required>
                                        <label for="email">Alamat Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="Nomor Telepon">
                                        <label for="telepon">Nomor Telepon</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat Lengkap">
                                        <label for="alamat">Alamat Lengkap (RT/RW)</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="kategori" name="kategori" required>
                                            <option selected disabled value="">Pilih Kategori Pengaduan</option>
                                            <option value="infrastruktur">Infrastruktur</option>
                                            <option value="administrasi">Pelayanan Administrasi</option>
                                            <option value="lingkungan">Lingkungan</option>
                                            <option value="sosial">Masalah Sosial</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                        <label for="kategori">Kategori Pengaduan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Isi pengaduan Anda disini" id="pengaduan" name="pengaduan" style="height: 150px" required></textarea>
                                        <label for="pengaduan">Isi Pengaduan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="lampiran" class="form-label">Lampiran (Foto/Dokumen Pendukung)</label>
                                    <input class="form-control" type="file" id="lampiran" name="lampiran[]" multiple>
                                    <div class="form-text">Maksimal 3 file (jpg, png, pdf), ukuran maksimal 2MB per file</div>
                                    <div id="previewContainer" class="mt-2 d-flex flex-wrap"></div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" name="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            Saya menyatakan bahwa informasi yang diberikan adalah benar dan dapat dipertanggungjawabkan
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary py-3 px-5" type="submit">Kirim Pengaduan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light rounded p-4 wow fadeInUp" data-wow-delay="0.3s">
                        <h3 class="mb-4">Informasi Penting</h3>
                        <div class="mb-4">
                            <h5><i class="fa fa-info-circle text-primary me-2"></i> Proses Pengaduan</h5>
                            <p class="mb-0">Pengaduan Anda akan diproses maksimal 3 hari kerja setelah diterima. Anda akan menerima notifikasi via email/SMS.</p>
                        </div>
                        <div class="mb-4">
                            <h5><i class="fa fa-check-circle text-primary me-2"></i> Syarat Pengaduan</h5>
                            <ul class="mb-0">
                                <li>Isi pengaduan harus jelas dan spesifik</li>
                                <li>Lampirkan bukti pendukung jika ada</li>
                                <li>Gunakan bahasa yang sopan dan santun</li>
                            </ul>
                        </div>
                        <div>
                            <h5><i class="fa fa-phone-alt text-primary me-2"></i> Kontak Darurat</h5>
                            <p class="mb-0">Untuk keadaan darurat, silahkan hubungi:<br>
                            <strong>(0726) 654321</strong> (24 Jam)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 wow fadeInUp" data-wow-delay="0.1s">
                <h3 class="mb-4">Riwayat Pengaduan Anda</h3>
                
                <ul class="nav nav-tabs" id="complaintTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">Semua</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">Menunggu</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="process-tab" data-bs-toggle="tab" data-bs-target="#process" type="button" role="tab">Diproses</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">Selesai</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="complaintTabsContent">
                    <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                        <div class="row g-4">
                            <?php if ($filter_user_id === NULL): ?>
                                <div class='col-12'><div class='alert alert-info'><?= $historyMessage ?></div></div>
                            <?php elseif (empty($historyComplaintsAll)): ?>
                                <div class='col-12'><div class='alert alert-info'>Tidak ada riwayat pengaduan untuk Anda.</div></div>
                            <?php else: ?>
                                <?php foreach ($historyComplaintsAll as $row): ?>
                                    <?php
                                    $status_class = '';
                                    $badge_class = '';
                                    switch($row['status']) {
                                        case 'Menunggu': $status_class = 'status-pending'; $badge_class = 'badge-pending'; break;
                                        case 'Diproses': $status_class = 'status-process'; $badge_class = 'badge-process'; break;
                                        case 'Selesai': $status_class = 'status-completed'; $badge_class = 'badge-completed'; break;
                                        case 'Ditolak': $status_class = 'status-rejected'; $badge_class = 'badge-rejected'; break;
                                    }

                                    // Menggunakan koneksi utama untuk sub-query, karena kita pastikan $conn tidak ditutup sampai akhir file
                                    $lampiran_count = 0;
                                    $stmt_count_lampiran = $conn->prepare("SELECT COUNT(*) FROM lampiran_pengaduan WHERE pengaduan_id = ?");
                                    if ($stmt_count_lampiran) { // Pastikan prepare berhasil
                                        $stmt_count_lampiran->bind_param("i", $row['id']);
                                        $stmt_count_lampiran->execute();
                                        $stmt_count_lampiran->bind_result($lampiran_count);
                                        $stmt_count_lampiran->fetch();
                                        $stmt_count_lampiran->close();
                                    } else {
                                        error_log("Failed to prepare statement for lampiran_pengaduan count: " . $conn->error);
                                    }
                                    ?>
                                    <div class="col-12">
                                        <div class="complaint-card card <?= $status_class ?> mb-4">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="badge <?= $badge_class ?> mb-2"><?= htmlspecialchars($row['status']) ?></span>
                                                        <h5 class="card-title"><?= htmlspecialchars($row['kategori']) ?>: <?= substr(htmlspecialchars($row['isi_pengaduan']), 0, 50) ?>...</h5>
                                                        <p class="card-text"><?= htmlspecialchars($row['isi_pengaduan']) ?></p>
                                                    </div>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal_pengaduan'])) ?></small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <div>
                                                        <span class="text-muted me-3"><i class="fa fa-folder me-1"></i> <?= htmlspecialchars($row['kategori']) ?></span>
                                                        <span class="text-muted"><i class="fa fa-paperclip me-1"></i> <?= $lampiran_count ?> Lampiran</span>
                                                    </div>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#" tabindex="-1">Sebelumnya</a>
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
                    
                    <div class="tab-pane fade" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                        <div class="row g-4">
                            <?php if ($filter_user_id === NULL): ?>
                                <div class='col-12'><div class='alert alert-info'><?= $historyMessage ?></div></div>
                            <?php elseif (empty($historyComplaintsPending)): ?>
                                <div class='col-12'><div class='alert alert-info'>Tidak ada pengaduan dalam status menunggu.</div></div>
                            <?php else: ?>
                                <?php foreach ($historyComplaintsPending as $row): ?>
                                    <?php
                                    $status_class = 'status-pending';
                                    $badge_class = 'badge-pending';
                                    $lampiran_count = 0;
                                    $stmt_count_lampiran = $conn->prepare("SELECT COUNT(*) FROM lampiran_pengaduan WHERE pengaduan_id = ?");
                                    if ($stmt_count_lampiran) {
                                        $stmt_count_lampiran->bind_param("i", $row['id']);
                                        $stmt_count_lampiran->execute();
                                        $stmt_count_lampiran->bind_result($lampiran_count);
                                        $stmt_count_lampiran->fetch();
                                        $stmt_count_lampiran->close();
                                    } else {
                                        error_log("Failed to prepare statement for lampiran_pengaduan count: " . $conn->error);
                                    }
                                    ?>
                                    <div class="col-12">
                                        <div class="complaint-card card <?= $status_class ?> mb-4">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="badge <?= $badge_class ?> mb-2"><?= htmlspecialchars($row['status']) ?></span>
                                                        <h5 class="card-title"><?= htmlspecialchars($row['kategori']) ?>: <?= substr(htmlspecialchars($row['isi_pengaduan']), 0, 50) ?>...</h5>
                                                        <p class="card-text"><?= htmlspecialchars($row['isi_pengaduan']) ?></p>
                                                    </div>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal_pengaduan'])) ?></small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <div>
                                                        <span class="text-muted me-3"><i class="fa fa-folder me-1"></i> <?= htmlspecialchars($row['kategori']) ?></span>
                                                        <span class="text-muted"><i class="fa fa-paperclip me-1"></i> <?= $lampiran_count ?> Lampiran</span>
                                                    </div>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="process" role="tabpanel" aria-labelledby="process-tab">
                        <div class="row g-4">
                            <?php if ($filter_user_id === NULL): ?>
                                <div class='col-12'><div class='alert alert-info'><?= $historyMessage ?></div></div>
                            <?php elseif (empty($historyComplaintsProcess)): ?>
                                <div class='col-12'><div class='alert alert-info'>Tidak ada pengaduan dalam status diproses.</div></div>
                            <?php else: ?>
                                <?php foreach ($historyComplaintsProcess as $row): ?>
                                    <?php
                                    $status_class = 'status-process';
                                    $badge_class = 'badge-process';
                                    $lampiran_count = 0;
                                    $stmt_count_lampiran = $conn->prepare("SELECT COUNT(*) FROM lampiran_pengaduan WHERE pengaduan_id = ?");
                                    if ($stmt_count_lampiran) {
                                        $stmt_count_lampiran->bind_param("i", $row['id']);
                                        $stmt_count_lampiran->execute();
                                        $stmt_count_lampiran->bind_result($lampiran_count);
                                        $stmt_count_lampiran->fetch();
                                        $stmt_count_lampiran->close();
                                    } else {
                                        error_log("Failed to prepare statement for lampiran_pengaduan count: " . $conn->error);
                                    }
                                    ?>
                                    <div class="col-12">
                                        <div class="complaint-card card <?= $status_class ?> mb-4">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="badge <?= $badge_class ?> mb-2">Diproses</span>
                                                        <h5 class="card-title"><?= htmlspecialchars($row['kategori']) ?>: <?= substr(htmlspecialchars($row['isi_pengaduan']), 0, 50) ?>...</h5>
                                                        <p class="card-text"><?= htmlspecialchars($row['isi_pengaduan']) ?></p>
                                                    </div>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal_pengaduan'])) ?></small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <div>
                                                        <span class="text-muted me-3"><i class="fa fa-folder me-1"></i> <?= htmlspecialchars($row['kategori']) ?></span>
                                                        <span class="text-muted"><i class="fa fa-paperclip me-1"></i> <?= $lampiran_count ?> Lampiran</span>
                                                    </div>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="completed" role="tabpanel" aria-labelledby="completed-tab">
                        <div class="row g-4">
                            <?php if ($filter_user_id === NULL): ?>
                                <div class='col-12'><div class='alert alert-info'><?= $historyMessage ?></div></div>
                            <?php elseif (empty($historyComplaintsCompleted)): ?>
                                <div class='col-12'><div class='alert alert-info'>Tidak ada pengaduan dalam status selesai.</div></div>
                            <?php else: ?>
                                <?php foreach ($historyComplaintsCompleted as $row): ?>
                                    <?php
                                    $status_class = 'status-completed';
                                    $badge_class = 'badge-completed';
                                    $lampiran_count = 0;
                                    $stmt_count_lampiran = $conn->prepare("SELECT COUNT(*) FROM lampiran_pengaduan WHERE pengaduan_id = ?");
                                    if ($stmt_count_lampiran) {
                                        $stmt_count_lampiran->bind_param("i", $row['id']);
                                        $stmt_count_lampiran->execute();
                                        $stmt_count_lampiran->bind_result($lampiran_count);
                                        $stmt_count_lampiran->fetch();
                                        $stmt_count_lampiran->close();
                                    } else {
                                        error_log("Failed to prepare statement for lampiran_pengaduan count: " . $conn->error);
                                    }
                                    ?>
                                    <div class="col-12">
                                        <div class="complaint-card card <?= $status_class ?> mb-4">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="badge <?= $badge_class ?> mb-2">Selesai</span>
                                                        <h5 class="card-title"><?= htmlspecialchars($row['kategori']) ?>: <?= substr(htmlspecialchars($row['isi_pengaduan']), 0, 50) ?>...</h5>
                                                        <p class="card-text"><?= htmlspecialchars($row['isi_pengaduan']) ?></p>
                                                    </div>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal_pengaduan'])) ?></small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <div>
                                                        <span class="text-muted me-3"><i class="fa fa-folder me-1"></i> <?= htmlspecialchars($row['kategori']) ?></span>
                                                        <span class="text-muted"><i class="fa fa-paperclip me-1"></i> <?= $lampiran_count ?> Lampiran</span>
                                                    </div>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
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
            $('#lampiran').on('change', function() {
                $('#previewContainer').empty();
                var files = $(this)[0].files;
                
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    var reader = new FileReader();
                    
                    reader.onload = function(e) {
                        var extension = file.name.split('.').pop().toLowerCase();
                        
                        if (extension === 'pdf') {
                            $('#previewContainer').append(
                                '<div class="position-relative">' +
                                '<img src="img/pdf-icon.png" class="attachment-thumbnail">' +
                                '<span class="badge bg-danger position-absolute top-0 start-0">PDF</span>' +
                                '<small class="d-block text-truncate" style="width: 100px">' + file.name + '</small>' +
                                '</div>'
                            );
                        } else {
                            $('#previewContainer').append(
                                '<div>' +
                                '<img src="' + e.target.result + '" class="attachment-thumbnail">' +
                                '<small class="d-block text-truncate" style="width: 100px">' + file.name + '</small>' +
                                '</div>'
                            );
                        }
                    }
                    
                    (function(file) {
                        if (file.type.match('image.*')) {
                            reader.readAsDataURL(file);
                        } else {
                            reader.readAsDataURL(file);
                        }
                    })(file);
                }
            });
            
            $('#complaintForm').on('submit', function(e) {
                if ($('#nama').val() === '' || $('#nik').val() === '' || $('#pengaduan').val() === '' || $('#kategori').val() === null) {
                    alert('Harap isi semua field yang wajib diisi!');
                    e.preventDefault();
                    return false;
                }
                
                if (!$('#agreeTerms').is(':checked')) {
                    alert('Anda harus menyetujui pernyataan sebelum mengirim pengaduan!');
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>

</html>