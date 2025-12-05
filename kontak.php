<?php
include_once 'db_connection.php'; // Sertakan file koneksi database

$formSubmitted = false;
$submissionMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Di sini Anda akan menyimpan pesan ke database (jika ada tabel khusus untuk pesan kontak)
    // Atau bisa juga mengirim email. Untuk contoh ini, kita simulasikan sukses saja.

    // Contoh: Insert ke tabel pengaduan sebagai pengaduan kategori "Lainnya"
    // Atau jika ada tabel 'pesan_kontak', gunakan itu.
    // Untuk tujuan demonstrasi dan kesederhanaan, kita bisa memasukkannya ke tabel 'pengaduan'
    // dengan kategori 'Lainnya' atau 'Pesan Kontak'.
    $stmt = $conn->prepare("INSERT INTO pengaduan (nama_pelapor, nik_pelapor, email_pelapor, telepon_pelapor, alamat_pelapor, kategori, isi_pengaduan, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Menunggu')");
    // NIK, telepon, alamat tidak ada di form kontak ini, jadi kita set default atau NULL
    $default_nik = "0000000000000000";
    $default_phone = "";
    $default_alamat = "Tidak diketahui";
    $kategori_pesan = "Pesan Kontak"; // Kategori baru di ENUM pengaduan jika perlu

    // Jika Anda ingin menggunakan tabel 'pesan_kontak' terpisah:
    /*
    CREATE TABLE `pesan_kontak` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `nama` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NOT NULL,
        `subjek` VARCHAR(255) NOT NULL,
        `pesan` TEXT NOT NULL,
        `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    */
    // Dan querynya akan menjadi:
    // $stmt = $conn->prepare("INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");
    // $stmt->bind_param("ssss", $name, $email, $subject, $message);

    // Untuk contoh ini, kita tetap pakai pengaduan table, tapi ini kurang ideal
    // (Harap tambahkan kolom di tabel 'pengaduan' untuk 'subjek' jika ingin simpan subjek pesan kontak)
    $isi_pengaduan_gabungan = "Subjek: " . $subject . "\nIsi: " . $message;
    $stmt = $conn->prepare("INSERT INTO pengaduan (nama_pelapor, nik_pelapor, email_pelapor, telepon_pelapor, alamat_pelapor, kategori, isi_pengaduan, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Menunggu')");
    $stmt->bind_param("sssssss", $name, $default_nik, $email, $default_phone, $default_alamat, $kategori_pesan, $isi_pengaduan_gabungan);


    if ($stmt->execute()) {
        $formSubmitted = true;
        $submissionMessage = "Pesan Anda telah berhasil dikirim! Kami akan segera menghubungi Anda.";
    } else {
        $submissionMessage = "Terjadi kesalahan saat mengirim pesan: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close(); // Tutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Kontak - E-Kelurahan Tulang Bawang</title>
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
        .contact-info-item {
            transition: all 0.3s;
            border-left: 4px solid #0d6efd;
        }
        .contact-info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .contact-form {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
        }
        .map-container {
            height: 100%;
            min-height: 300px;
            border-radius: 10px;
            overflow: hidden;
        }
        .social-media a {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }
        .social-media a:hover {
            background: #0b5ed7;
            transform: translateY(-3px);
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
                        <a class="nav-link" href="arsip.php">Arsip Digital</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="informasi.php">Informasi Publik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="kontak.php">Kontak</a>
                    </li>
                </ul>
                <a href="index.php" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">
                    Login <i class="fa fa-sign-in-alt ms-2"></i>
                </a>
            </div>
        </div>
    </nav>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <p class="fs-5 fw-bold text-primary">Kontak Kami</p>
                <h1 class="display-5 mb-5">Silakan Hubungi Kami Jika Ada Pertanyaan</h1>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-light rounded p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-3">
                                <i class="fa fa-map-marker-alt text-white"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Alamat Kantor</h5>
                                <p class="mb-0">Jl. Merdeka No.123, Kelurahan Tulang Bawang, Kec. Rawajitu Selatan, Kab. Tulang Bawang, Lampung 34567</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-3">
                                <i class="fa fa-phone-alt text-white"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Telepon</h5>
                                <p class="mb-0">(0726) 123456</p>
                                <p class="mb-0">(0726) 654321 (Darurat)</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-3">
                                <i class="fa fa-envelope-open text-white"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Email</h5>
                                <p class="mb-0">kelurahan@tulangbawang.go.id</p>
                                <p class="mb-0">admin@tulangbawang.go.id</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-3">
                                <i class="fa fa-clock text-white"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Jam Pelayanan</h5>
                                <p class="mb-0">Senin - Kamis: 08.00 - 15.00 WIB</p>
                                <p class="mb-0">Jumat: 08.00 - 13.00 WIB</p>
                                <p class="mb-0">Sabtu: 08.00 - 12.00 WIB</p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h5 class="mb-3">Media Sosial</h5>
                            <div class="social-media">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="contact-form">
                        <h4 class="mb-4">Kirim Pesan Langsung</h4>
                        <?php if (!empty($submissionMessage)): ?>
                            <div class="alert alert-info" role="alert"><?= $submissionMessage ?></div>
                        <?php endif; ?>
                        <form id="contactForm" method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nama Anda" required>
                                        <label for="name">Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Anda" required>
                                        <label for="email">Alamat Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subjek" required>
                                        <label for="subject">Subjek Pesan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Tinggalkan pesan Anda disini" id="message" name="message" style="height: 150px" required></textarea>
                                        <label for="message">Isi Pesan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary py-3 px-5" type="submit">Kirim Pesan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d122762.20748390083!2d105.29892591251108!3d-4.410307014743993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3f232d0723f807%3A0xe80479af2db5da65!2sTulang%20bawang!5e0!3m2!1sid!2sid!4v1750928031828!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> 
                                
                    </div>
                </div>
            </div>
            
            <div class="mt-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                    <h2 class="display-5 mb-4">Tim Pelayanan Kelurahan</h2>
                    <p class="mb-0">Berikut adalah tim pelayanan yang siap membantu Anda</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item rounded text-center p-4 bg-light h-100">
                            <img class="img-fluid rounded-circle mb-4" src="img/team-1.jpg" alt="">
                            <h5>Budi Santoso</h5>
                            <p class="text-primary mb-1">Kepala Kelurahan</p>
                            <p class="mb-2"><i class="fa fa-phone-alt me-2"></i>(0726) 123456 ext. 101</p>
                            <p class="mb-0"><i class="fa fa-envelope me-2"></i>budi@tulangbawang.go.id</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-item rounded text-center p-4 bg-light h-100">
                            <img class="img-fluid rounded-circle mb-4" src="img/team-2.jpg" alt="">
                            <h5>Ani Wijaya</h5>
                            <p class="text-primary mb-1">Sekretaris Kelurahan</p>
                            <p class="mb-2"><i class="fa fa-phone-alt me-2"></i>(0726) 123456 ext. 102</p>
                            <p class="mb-0"><i class="fa fa-envelope me-2"></i>ani@tulangbawang.go.id</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-item rounded text-center p-4 bg-light h-100">
                            <img class="img-fluid rounded-circle mb-4" src="img/team-3.jpg" alt="">
                            <h5>Dedi Pratama</h5>
                            <p class="text-primary mb-1">Petugas Kependudukan</p>
                            <p class="mb-2"><i class="fa fa-phone-alt me-2"></i>(0726) 123456 ext. 103</p>
                            <p class="mb-0"><i class="fa fa-envelope me-2"></i>dedi@tulangbawang.go.id</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item rounded text-center p-4 bg-light h-100">
                            <img class="img-fluid rounded-circle mb-4" src="img/team-4.jpg" alt="">
                            <h5>Citra Dewi</h5>
                            <p class="text-primary mb-1">Petugas Pelayanan</p>
                            <p class="mb-2"><i class="fa fa-phone-alt me-2"></i>(0726) 123456 ext. 104</p>
                            <p class="mb-0"><i class="fa fa-envelope me-2"></i>citra@tulangbawang.go.id</p>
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
        $(document).ready(function() {
            // Validasi form kontak
            $('#contactForm').on('submit', function(e) {
                // Client-side validation before submission to PHP
                if ($('#name').val() === '' || $('#email').val() === '' || $('#subject').val() === '' || $('#message').val() === '') {
                    alert('Harap isi semua field yang wajib diisi!');
                    e.preventDefault(); // Prevent form submission
                    return false;
                }
                // The PHP at the top of this file will handle the actual submission and display success message.
            });
        });
    </script>
</body>

</html>