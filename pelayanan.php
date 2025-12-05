<?php
// Untuk tujuan debugging: Aktifkan tampilan error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); // Mulai sesi untuk manajemen pengguna
include_once 'db_connection.php'; // Sertakan file koneksi database

$letterSubmitted = false;
$submissionId = '';
$uploadErrors = []; // Array untuk menyimpan pesan kesalahan upload

// Proses pengajuan surat
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['jenisSurat'])) { // Tambahkan isset($_POST['jenisSurat']) untuk membedakan dari post lain jika ada
    // Collect form data
    $namaPemohon = htmlspecialchars($_POST['namaPemohon']);
    $nikPemohon = htmlspecialchars($_POST['nikPemohon']);
    $alamatPemohon = htmlspecialchars($_POST['alamatPemohon']);
    $emailPemohon = htmlspecialchars($_POST['emailPemohon']);
    $teleponPemohon = htmlspecialchars($_POST['teleponPemohon']);
    $jenisSurat = htmlspecialchars($_POST['jenisSurat']);
    $tujuanSurat = htmlspecialchars($_POST['tujuanSurat']);
    $agreeTerms = isset($_POST['agreeTerms']) ? 1 : 0;

    // TODO: Validasi sisi server yang lebih ketat untuk semua input

    // Generate a unique submission number
    $nomor_pengajuan = "SK/" . date("YmdHis") . mt_rand(1000, 9999);

    // Dapatkan user_id jika pengguna login
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    // Prepare and bind for pengajuan_surat table
    $stmt_surat = $conn->prepare("INSERT INTO pengajuan_surat (nomor_pengajuan, user_id, nama_pemohon, nik_pemohon, alamat_pemohon, email_pemohon, telepon_pemohon, jenis_surat, tujuan_pengajuan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $status_default = "Menunggu";
    // Sesuaikan tipe data bind_param jika user_id bisa NULL
    if ($user_id === NULL) {
        $stmt_surat->bind_param("sissssssss", $nomor_pengajuan, $user_id, $namaPemohon, $nikPemohon, $alamatPemohon, $emailPemohon, $teleponPemohon, $jenisSurat, $tujuanSurat, $status_default);
    } else {
        $stmt_surat->bind_param("sssssssss", $nomor_pengajuan, $namaPemohon, $nikPemohon, $alamatPemohon, $emailPemohon, $teleponPemohon, $jenisSurat, $tujuanSurat, $status_default);
    }


    if ($stmt_surat->execute()) {
        $last_pengajuan_id = $conn->insert_id; // Get the ID of the newly inserted application

        // Handle file uploads
        if (isset($_FILES['lampiranSurat']) && count($_FILES['lampiranSurat']['name']) > 0 && $_FILES['lampiranSurat']['name'][0] != '') {
            $uploadDir = 'uploads/letters/'; // Pastikan direktori ini ada dan writable
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) { // Buat direktori secara rekursif
                    $uploadErrors[] = "Gagal membuat direktori upload: " . $uploadDir;
                }
            }

            foreach ($_FILES['lampiranSurat']['name'] as $key => $fileName) {
                if ($_FILES['lampiranSurat']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileTmpName = $_FILES['lampiranSurat']['tmp_name'][$key];
                    $fileSize = $_FILES['lampiranSurat']['size'][$key];
                    $fileType = $_FILES['lampiranSurat']['type'][$key];

                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

                    if (in_array($fileExt, $allowedExtensions)) {
                        if ($fileSize <= 5 * 1024 * 1024) { // Max 5MB
                            $newFileName = uniqid('', true) . "." . $fileExt;
                            $fileDestination = $uploadDir . $newFileName;
                            
                            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                                // Save file info to lampiran_surat table
                                $stmt_lampiran = $conn->prepare("INSERT INTO lampiran_surat (pengajuan_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
                                $stmt_lampiran->bind_param("isss", $last_pengajuan_id, $fileName, $fileDestination, $fileType);
                                if (!$stmt_lampiran->execute()) {
                                    $uploadErrors[] = "Gagal menyimpan info lampiran ke database untuk file: " . htmlspecialchars($fileName) . " - " . $stmt_lampiran->error;
                                }
                                $stmt_lampiran->close();
                            } else {
                                $uploadErrors[] = "Gagal memindahkan file: " . htmlspecialchars($fileName);
                            }
                        } else {
                            $uploadErrors[] = "Ukuran file terlalu besar (maks 5MB): " . htmlspecialchars($fileName);
                        }
                    } else {
                        $uploadErrors[] = "Tipe file tidak diizinkan: " . htmlspecialchars($fileName);
                    }
                } else {
                    $uploadErrors[] = "Error upload file " . htmlspecialchars($fileName) . ": " . $_FILES['lampiranSurat']['error'][$key];
                }
            }
        }
        $letterSubmitted = true;
        $submissionId = $nomor_pengajuan;
    } else {
        echo "<div class='alert alert-danger'>Terjadi kesalahan saat mengajukan surat: " . $stmt_surat->error . "</div>";
    }
    $stmt_surat->close();
}

// Data dummy untuk riwayat pengajuan (seharusnya diambil dari database)
$historyData = [];
// Cek jika user_id tersedia di sesi untuk filter riwayat
$filter_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

if ($filter_user_id !== NULL) {
    // Ambil riwayat pengajuan dari database untuk pengguna yang sedang login
    $sql_history = "SELECT * FROM pengajuan_surat WHERE user_id = ? ORDER BY tanggal_pengajuan DESC LIMIT 5";
    $stmt_history = $conn->prepare($sql_history);
    $stmt_history->bind_param("i", $filter_user_id);
    $stmt_history->execute();
    $result_history = $stmt_history->get_result();

    if ($result_history && $result_history->num_rows > 0) {
        while($row = $result_history->fetch_assoc()) {
            $historyData[] = $row;
        }
    }
    $stmt_history->close();
} else {
    // Jika tidak login, tampilkan pesan bahwa riwayat tidak tersedia
    $historyMessage = "Silakan login untuk melihat riwayat pengajuan Anda.";
}


$conn->close(); // Tutup koneksi database setelah semua operasi selesai
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pelayanan Surat - E-Kelurahan Tulang Bawang</title>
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
        .service-card {
            transition: all 0.3s;
            border-left: 4px solid #0d6efd;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-process {
            background-color: #cce5ff;
            color: #004085;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .document-requirements {
            border-left: 3px solid #0d6efd;
            background-color: #f8f9fa;
            padding: 15px;
        }
        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            font-weight: 500;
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
                    <a class="nav-link active" aria-current="page" href="pelayanan.php"> Pelayanan Surat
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
            <div class="row g-4">
                <div class="col-lg-8">
                    <ul class="nav nav-pills mb-4" id="serviceTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="new-tab" data-bs-toggle="pill" data-bs-target="#new" type="button" role="tab">Ajukan Surat Baru</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="history-tab" data-bs-toggle="pill" data-bs-target="#history" type="button" role="tab">Riwayat Pengajuan</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="serviceTabsContent">
                        <div class="tab-pane fade show active" id="new" role="tabpanel" aria-labelledby="new-tab">
                            <div class="form-section wow fadeInUp" data-wow-delay="0.1s">
                                <h4 class="mb-4">Formulir Pengajuan Surat</h4>
                                <?php if ($letterSubmitted): ?>
                                    <div class="alert alert-success" role="alert">Pengajuan surat Anda berhasil dikirim! Nomor pengajuan: <strong><?= $submissionId ?></strong></div>
                                <?php endif; ?>
                                <?php if (!empty($uploadErrors)): ?>
                                    <?php foreach ($uploadErrors as $error): ?>
                                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <form id="letterForm" method="POST" action="" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="namaPemohon" name="namaPemohon" placeholder="Nama Lengkap" required>
                                                <label for="namaPemohon">Nama Lengkap</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="nikPemohon" name="nikPemohon" placeholder="Nomor NIK" required>
                                                <label for="nikPemohon">Nomor NIK</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="alamatPemohon" name="alamatPemohon" placeholder="Alamat Lengkap" required>
                                                <label for="alamatPemohon">Alamat Lengkap (RT/RW)</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="emailPemohon" name="emailPemohon" placeholder="Alamat Email" required>
                                                <label for="emailPemohon">Alamat Email</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="tel" class="form-control" id="teleponPemohon" name="teleponPemohon" placeholder="Nomor Telepon" required>
                                                <label for="teleponPemohon">Nomor Telepon</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <select class="form-select" id="jenisSurat" name="jenisSurat" required>
                                                    <option selected disabled value="">Pilih Jenis Surat</option>
                                                    <option value="domisili">Surat Keterangan Domisili</option>
                                                    <option value="tidak_mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                                                    <option value="usaha">Surat Keterangan Usaha</option>
                                                    <option value="kelahiran">Surat Keterangan Kelahiran</option>
                                                    <option value="kematian">Surat Keterangan Kematian</option>
                                                    <option value="belum_nikah">Surat Keterangan Belum Menikah</option>
                                                    <option value="lainnya">Surat Keterangan Lainnya</option>
                                                </select>
                                                <label for="jenisSurat">Jenis Surat</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <textarea class="form-control" placeholder="Tujuan pengajuan surat" id="tujuanSurat" name="tujuanSurat" style="height: 100px" required></textarea>
                                                <label for="tujuanSurat">Tujuan Pengajuan</label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="document-requirements">
                                                <h6><i class="fa fa-file-alt text-primary me-2"></i> Persyaratan Dokumen</h6>
                                                <div id="domisiliReq" class="requirement-list" style="display:none;">
                                                    <ul>
                                                        <li>Fotokopi KTP</li>
                                                        <li>Fotokopi KK</li>
                                                        <li>Surat pengantar dari RT/RW</li>
                                                    </ul>
                                                </div>
                                                <div id="tidakMampuReq" class="requirement-list" style="display:none;">
                                                    <ul>
                                                        <li>Fotokopi KTP</li>
                                                        <li>Fotokopi KK</li>
                                                        <li>Surat pengantar dari RT/RW</li>
                                                        <li>Surat keterangan penghasilan</li>
                                                    </ul>
                                                </div>
                                                <div id="usahaReq" class="requirement-list" style="display:none;">
                                                    <ul>
                                                        <li>Fotokopi KTP</li>
                                                        <li>Fotokopi KK</li>
                                                        <li>Surat pengantar dari RT/RW</li>
                                                        <li>Foto lokasi usaha</li>
                                                    </ul>
                                                </div>
                                                <div id="defaultReq" class="requirement-list">
                                                    <p>Silakan pilih jenis surat untuk melihat persyaratan dokumen</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="lampiranSurat" class="form-label">Unggah Dokumen Persyaratan</label>
                                            <input class="form-control" type="file" id="lampiranSurat" name="lampiranSurat[]" multiple required>
                                            <div class="form-text">Unggah dokumen persyaratan dalam format PDF/JPG/PNG (maks. 5MB per file)</div>
                                            <div id="filePreview" class="mt-2 d-flex flex-wrap"></div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="agreeTerms" name="agreeTerms" required>
                                                <label class="form-check-label" for="agreeTerms">
                                                    Saya menyatakan bahwa semua informasi dan dokumen yang diberikan adalah benar dan dapat dipertanggungjawabkan
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary py-3 px-5" type="submit">Ajukan Surat</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                            <div class="wow fadeInUp" data-wow-delay="0.1s">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4>Riwayat Pengajuan Surat</h4>
                                    <div class="input-group" style="width: 300px;">
                                        <input type="text" class="form-control" placeholder="Cari riwayat...">
                                        <button class="btn btn-outline-primary" type="button"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <select class="form-select">
                                            <option selected>Semua Jenis Surat</option>
                                            <option>Domisili</option>
                                            <option>SKTM</option>
                                            <option>Usaha</option>
                                            <option>Kelahiran</option>
                                            <option>Kematian</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <select class="form-select">
                                            <option selected>Semua Status</option>
                                            <option>Menunggu</option>
                                            <option>Diproses</option>
                                            <option>Selesai</option>
                                            <option>Ditolak</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <select class="form-select">
                                            <option selected>Urutkan Terbaru</option>
                                            <option>Urutkan Terlama</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="list-group">
                                    <?php if ($filter_user_id === NULL): ?>
                                        <div class='alert alert-info'><?= $historyMessage ?></div>
                                    <?php elseif (empty($historyData)): ?>
                                        <div class='alert alert-info'>Tidak ada riwayat pengajuan surat untuk Anda.</div>
                                    <?php else: ?>
                                        <?php foreach ($historyData as $row): ?>
                                            <?php
                                            $status_class = '';
                                            switch($row['status']) {
                                                case 'Menunggu': $status_class = 'status-pending'; break;
                                                case 'Diproses': $status_class = 'status-process'; break;
                                                case 'Selesai': $status_class = 'status-completed'; break;
                                                case 'Ditolak': $status_class = 'status-rejected'; break;
                                            }
                                            ?>
                                            <div class="list-group-item mb-3 service-card">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1"><?= htmlspecialchars($row['jenis_surat']) ?></h5>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal_pengajuan'])) ?></small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="status-badge <?= $status_class ?>"><?= htmlspecialchars($row['status']) ?></span>
                                                    <small class="text-muted">No. Pengajuan: <?= htmlspecialchars($row['nomor_pengajuan']) ?></small>
                                                </div>
                                                <p class="mb-1"><?= htmlspecialchars($row['tujuan_pengajuan']) ?></p>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <?php if ($row['status'] == 'Selesai' && !empty($row['file_surat_path'])): ?>
                                                        <small><i class="fa fa-download me-1"></i> <a href="<?= htmlspecialchars($row['file_surat_path']) ?>" target="_blank">Unduh Surat</a></small>
                                                    <?php elseif ($row['status'] == 'Diproses'): ?>
                                                        <small><i class="fa fa-clock me-1"></i> Estimasi selesai: N/A</small>
                                                    <?php elseif ($row['status'] == 'Ditolak'): ?>
                                                        <small><i class="fa fa-info-circle me-1"></i> <a href="#" onclick="alert('Alasan penolakan: <?= htmlspecialchars($row['catatan_admin'] ?? 'Tidak ada alasan spesifik.') ?>'); return false;">Lihat alasan penolakan</a></small>
                                                    <?php endif; ?>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">Detail</a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <nav aria-label="Page navigation" class="mt-4">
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
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="bg-light rounded p-4 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                        <h4 class="mb-4"><i class="fa fa-info-circle text-primary me-2"></i> Informasi Layanan</h4>
                        <div class="mb-3">
                            <h6>Jam Pelayanan</h6>
                            <p class="mb-0">Senin - Jumat: 08.00 - 15.00 WIB<br>
                            Sabtu: 08.00 - 12.00 WIB</p>
                        </div>
                        <div class="mb-3">
                            <h6>Estimasi Penyelesaian</h6>
                            <ul class="mb-0">
                                <li>Surat Domisili: 1-2 hari kerja</li>
                                <li>SKTM: 2-3 hari kerja</li>
                                <li>Surat Usaha: 1-3 hari kerja</li>
                                <li>Surat Kematian: 1 hari kerja</li>
                            </ul>
                        </div>
                        <div>
                            <h6>Biaya Layanan</h6>
                            <p class="mb-0">Semua layanan surat <strong>GRATIS</strong> tanpa biaya apapun</p>
                        </div>
                    </div>
                    
                    <div class="bg-light rounded p-4 wow fadeInUp" data-wow-delay="0.5s">
                        <h4 class="mb-4"><i class="fa fa-question-circle text-primary me-2"></i> Panduan Pengajuan</h4>
                        <div class="accordion" id="guideAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#guide1">
                                        Cara Mengajukan Surat
                                    </button>
                                </h2>
                                <div id="guide1" class="accordion-collapse collapse show" data-bs-parent="#guideAccordion">
                                    <div class="accordion-body">
                                        <ol>
                                            <li>Isi formulir pengajuan dengan lengkap</li>
                                            <li>Unggah dokumen persyaratan</li>
                                            <li>Submit formulir pengajuan</li>
                                            <li>Tunggu notifikasi via email/SMS</li>
                                            <li>Ambil surat di kantor kelurahan atau unduh secara online</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#guide2">
                                        Dokumen yang Dibutuhkan
                                    </button>
                                </h2>
                                <div id="guide2" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                                    <div class="accordion-body">
                                        <p>Persyaratan dokumen berbeda untuk setiap jenis surat. Pastikan Anda:</p>
                                        <ul>
                                            <li>Menyiapkan dokumen asli untuk verifikasi</li>
                                            <li>Mengunggah scan/foto dokumen yang jelas</li>
                                            <li>Mengisi semua informasi dengan benar</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#guide3">
                                        Status Pengajuan
                                    </button>
                                </h2>
                                <div id="guide3" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled">
                                            <li><span class="badge status-pending me-2">Menunggu</span> Pengajuan diterima</li>
                                            <li><span class="badge status-process me-2">Diproses</span> Sedang diverifikasi</li>
                                            <li><span class="badge status-completed me-2">Selesai</span> Surat siap diambil</li>
                                            <li><span class="badge status-rejected me-2">Ditolak</span> Perlu perbaikan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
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
            $('#jenisSurat').change(function() {
                $('.requirement-list').hide();
                var selectedType = $(this).val();
                
                if (selectedType === 'domisili') {
                    $('#domisiliReq').show();
                } else if (selectedType === 'tidak_mampu') {
                    $('#tidakMampuReq').show();
                } else if (selectedType === 'usaha') {
                    $('#usahaReq').show();
                } else {
                    $('#defaultReq').show();
                }
            });
            
            $('#lampiranSurat').on('change', function() {
                $('#filePreview').empty();
                var files = $(this)[0].files;
                
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    var reader = new FileReader();
                    
                    reader.onload = function(e) {
                        var extension = file.name.split('.').pop().toLowerCase();
                        
                        if (extension === 'pdf') {
                            $('#filePreview').append(
                                '<div class="position-relative">' +
                                '<img src="img/pdf-icon.png" class="attachment-thumbnail">' +
                                '<span class="badge bg-danger position-absolute top-0 start-0">PDF</span>' +
                                '<small class="d-block text-truncate" style="width: 100px">' + file.name + '</small>' +
                                '</div>'
                            );
                        } else {
                            $('#filePreview').append(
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
            
            $('#letterForm').on('submit', function(e) {
                if ($('#namaPemohon').val() === '' || $('#nikPemohon').val() === '' || $('#jenisSurat').val() === null || $('#tujuanSurat').val() === '') {
                    alert('Harap isi semua field yang wajib diisi!');
                    e.preventDefault();
                    return false;
                }
                
                if (!$('#agreeTerms').is(':checked')) {
                    alert('Anda harus menyetujui pernyataan sebelum mengajukan surat!');
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>

</html>