<?php
session_start(); // Mulai sesi untuk manajemen pengguna
include_once 'e_kelurahan_admin_v2/koneksi.php'; // Sertakan file koneksi database baru Anda

$loginError = false;
$registrationSuccess = false;
$registrationError = '';

// Proses Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = $_POST['username']; // Ambil langsung dari POST
    $password = $_POST['password']; // Ambil langsung dari POST

    // --- LOGIKA HARDCODED ADMIN LOGIN ---
    // PERHATIAN: Ini untuk tujuan demo/development. TIDAK AMAN untuk produksi.
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['user_id'] = 'admin_hardcoded'; // ID dummy untuk admin hardcoded
        $_SESSION['role'] = 'admin';
        header("Location: e_kelurahan_admin_v2/index.php"); // Redirect ke halaman admin panel
        exit();
    }
    // --- AKHIR LOGIKA HARDCODED ADMIN LOGIN ---

    // Jika bukan admin hardcoded, lanjutkan dengan verifikasi database
    $username_db_safe = $conn->real_escape_string($username);
    // Query untuk mencari user berdasarkan NIK atau email
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE nik = ? OR email = ?");
    $stmt->bind_param("ss", $username_db_safe, $username_db_safe);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $hashed_password, $role);
        $stmt->fetch();

        // Verifikasi password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;

            // Redirect berdasarkan role
            if ($role === 'admin') {
                header("Location: e_kelurahan_admin_v2/index.php");
                exit();
            } else {
                header("Location: home.php"); // Halaman utama publik untuk user biasa
                exit();
            }
        } else {
            // Password tidak cocok
            $loginError = true;
        }
    } else {
        // User tidak ditemukan di database
        $loginError = true;
    }
    $stmt->close();
}

// Proses Registrasi (saat form modal disubmit)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
    $nik = $conn->real_escape_string($_POST['nik']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $agree_terms = isset($_POST['agree_terms']) ? 1 : 0;

    if (empty($nama_lengkap) || empty($nik) || empty($email) || empty($password) || empty($confirm_password) || !$agree_terms) {
        $registrationError = "Harap isi semua field yang wajib diisi dan setujui syarat ketentuan!";
    } elseif ($password !== $confirm_password) {
        $registrationError = "Konfirmasi password tidak cocok!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Periksa apakah NIK atau email sudah terdaftar
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE nik = ? OR email = ?");
        $checkStmt->bind_param("ss", $nik, $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $registrationError = "NIK atau Email sudah terdaftar!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, nik, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'warga')");
            $stmt->bind_param("sssss", $nama_lengkap, $nik, $email, $phone, $hashed_password);

            if ($stmt->execute()) {
                $registrationSuccess = true;
            } else {
                $registrationError = "Terjadi kesalahan saat pendaftaran: " . $stmt->error;
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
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

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">

    <style>
        .landing-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/10554366_202012010709420714.avif');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #4e9f3d;
        }
        .btn-landing {
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary-landing {
            background-color: #4e9f3d;
            border-color: #4e9f3d;
            color: white;
        }
        .btn-primary-landing:hover {
            background-color: #3a7a2d;
            border-color: #3a7a2d;
            color: white;
        }
        .btn-outline-landing {
            border: 2px solid #4e9f3d;
            color: #4e9f3d;
        }
        .btn-outline-landing:hover {
            background-color: #4e9f3d;
            color: white;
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
    <div class="container-fluid landing-hero p-0">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 text-white mb-4">Sistem Administrasi Kelurahan Berbasis Web</h1>
                    <h2 class="text-white mb-4">Desa Tulang Bawang</h2>
                    <p class="text-white-50 mb-4">Layanan administrasi desa yang modern, cepat, dan transparan. Akses berbagai layanan kependudukan secara online tanpa harus datang ke kantor kelurahan.</p>

                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div>
                                    <h5 class="text-white mb-0">Pelayanan Cepat</h5>
                                    <small class="text-white-50">Proses administrasi lebih efisien</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fa fa-lock"></i>
                                </div>
                                <div>
                                    <h5 class="text-white mb-0">Aman & Terpercaya</h5>
                                    <small class="text-white-50">Data penduduk terlindungi</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fa fa-clock"></i>
                                </div>
                                <div>
                                    <h5 class="text-white mb-0">24 Jam</h5>
                                    <small class="text-white-50">Akses layanan kapan saja</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fa fa-mobile-alt"></i>
                                </div>
                                <div>
                                    <h5 class="text-white mb-0">Responsif</h5>
                                    <small class="text-white-50">Akses dari perangkat apapun</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="auth-card p-5">
                        <div class="text-center mb-4">
                            <h3 class="mb-2">Masuk ke Sistem</h3>
                            <p class="mb-0">Gunakan akun Anda untuk mengakses layanan</p>
                        </div>

                        <form action="index.php" method="POST">
                            <input type="hidden" name="login" value="1">
                            <div class="mb-3">
                                <label class="form-label" for="username">Username/NIK</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username atau NIK" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                                <label class="form-check-label" for="rememberMe">Ingat saya</label>
                            </div>

                            <?php if ($loginError): ?>
                                <div class="alert alert-danger" role="alert">Username atau password salah!</div>
                            <?php endif; ?>
                            <?php if ($registrationSuccess): ?>
                                <div class="alert alert-success" role="alert">Pendaftaran berhasil! Silakan masuk.</div>
                            <?php endif; ?>
                            <?php if ($registrationError): ?>
                                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($registrationError) ?></div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary-landing w-100 btn-landing mb-3">
                                Masuk
                            </button>
                            <div class="text-center mb-3">
                                <a href="#" class="text-decoration-none">Lupa password?</a>
                            </div>
                            <hr>
                            <div class="text-center">
                                <p class="mb-0">Belum punya akun?</p>
                                <button type="button" class="btn btn-outline-landing btn-landing mt-2" data-bs-toggle="modal" data-bs-target="#registerModal">
                                    <i class="fa fa-user-plus me-2"></i> Daftar Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-5" id="features">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h1 class="display-5 mb-0">Layanan yang Tersedia</h1>
                <hr class="w-25 mx-auto bg-primary border-2 border-primary mt-3">
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-id-card"></i>
                        </div>
                        <h4 class="mb-3">Administrasi Kependudukan</h4>
                        <p class="mb-0">Kelola data penduduk secara digital, pembuatan KK, KTP, dan surat-surat kependudukan lainnya dengan lebih efisien.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-envelope-open-text"></i>
                        </div>
                        <h4 class="mb-3">Pelayanan Surat</h4>
                        <p class="mb-0">Ajukan various jenis surat administrasi seperti surat domisili, keterangan tidak mampu, surat pengantar secara online.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-archive"></i>
                        </div>
                        <h4 class="mb-3">Arsip Digital</h4>
                        <p class="mb-0">Penyimpanan dokumen dan arsip desa secara digital yang aman dan mudah diakses oleh pihak berwenang.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <h4 class="mb-3">Dashboard Statistik</h4>
                        <p class="mb-0">Visualisasi data kependudukan dan administrasi desa untuk membantu pengambilan keputusan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <h4 class="mb-3">Pengaduan Masyarakat</h4>
                        <p class="mb-0">Saluran resmi untuk menyampaikan keluhan, masukan, atau laporan kepada pemerintah desa.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 text-center border rounded h-100">
                        <div class="feature-icon mb-4 mx-auto">
                            <i class="fa fa-bullhorn"></i>
                        </div>
                        <h4 class="mb-3">Informasi Publik</h4>
                        <p class="mb-0">Sumber informasi resmi tentang kegiatan, program, dan pengumuman dari pemerintah desa.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <img src="img/Screenshot 2025-04-30 000849.png" class="img-fluid rounded shadow" alt="Sistem Administrasi Kelurahan">
                </div>
                <div class="col-lg-6">
                    <h2 class="display-6 mb-4">Tentang Sistem Ini</h2>
                    <p class="mb-4">Sistem Administrasi Kelurahan Berbasis Web Desa Tulang Bawang merupakan inovasi digital yang dikembangkan untuk meningkatkan kualitas pelayanan publik di tingkat desa. Sistem ini memungkinkan:</p>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Proses administrasi yang lebih cepat dan transparan</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Pengurangan penggunaan kertas (paperless)</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Akses layanan kapan saja dan dari mana saja</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Penyimpanan data yang lebih aman dan terorganisir</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Monitoring dan evaluasi layanan secara real-time</li>
                    </ul>
                    <p>Sistem ini dikembangkan dengan dukungan penuh dari Pemerintah Kabupaten Tulang Bawang dalam rangka mewujudkan smart village dan pemerintahan yang transparan.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h1 class="display-5 mb-0">Apa Kata Mereka?</h1>
                <hr class="w-25 mx-auto bg-primary border-2 border-primary mt-3">
                <p class="mt-3">Pendapat warga tentang sistem administrasi digital kami</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="p-4 border rounded">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="rounded-circle me-3" width="60" alt="User">
                            <div>
                                <h5 class="mb-0">Budi Santoso</h5>
                                <small>Warga RT 03</small>
                            </div>
                        </div>
                        <p class="mb-0">"Sangat memudahkan, tidak perlu antri lama di kelurahan. Pengajuan surat domisili saya selesai dalam 2 hari kerja saja."</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 border rounded">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle me-3" width="60" alt="User">
                            <div>
                                <h5 class="mb-0">Siti Aminah</h5>
                                <small>Ketua PKK</small>
                            </div>
                        </div>
                        <p class="mb-0">"Sistem ini sangat membantu kami dalam pendataan warga untuk program bantuan sosial. Data lebih akurat dan update."</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 border rounded">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" class="rounded-circle me-3" width="60" alt="User">
                            <div>
                                <h5 class="mb-0">Agus Suparman</h5>
                                <small>Kepala Desa</small>
                            </div>
                        </div>
                        <p class="mb-0">"Transformasi digital ini meningkatkan efisiensi kerja perangkat desa dan transparansi pelayanan kepada masyarakat."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-primary py-5 text-white">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-6 mb-0">Siap Menggunakan Sistem Administrasi Digital Kami?</h2>
                    <p class="mb-0">Daftar sekarang dan nikmati kemudahan layanan administrasi desa secara online.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="#" class="btn btn-light btn-landing px-4 me-2" data-bs-toggle="modal" data-bs-target="#registerModal">
                        <i class="fa fa-user-plus me-2"></i> Daftar
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-landing px-4">
                        <i class="fa fa-sign-in-alt me-2"></i> Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-light footer pt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Kantor Kelurahan</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Merdeka No.123, Tulang Bawang, Lampung</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>(0726) 123456</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>kelurahan@tulangbawang.go.id</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Jam Layanan</h4>
                    <p class="mb-1">Senin - Kamis</p>
                    <h6 class="text-light">08:00 - 15:00</h6>
                    <p class="mb-1">Jumat</p>
                    <h6 class="text-light">08:00 - 14:00</h6>
                    <p class="mb-1">Sabtu - Minggu</p>
                    <h6 class="text-light">Tutup</h6>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Tautan Cepat</h4>
                    <a class="btn btn-link" href="#">Tentang Kami</a>
                    <a class="btn btn-link" href="kontak.php">Kontak</a>
                    <a class="btn btn-link" href="#">FAQ</a>
                    <a class="btn btn-link" href="#">Kebijakan Privasi</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Berlangganan</h4>
                    <p>Dapatkan informasi terbaru tentang layanan dan pengumuman kelurahan.</p>
                    <div class="position-relative w-100">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Email Anda">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Kirim</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">E-Kelurahan Tulang Bawang</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        Developed By <a class="border-bottom" href="#">Tim Pengembang Desa</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Pendaftaran Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="login.php" method="POST">
                        <input type="hidden" name="register" value="1">
                        <div class="mb-3">
                            <label class="form-label" for="namaLengkap">Nama Lengkap</label>
                            <input type="text" class="form-control" id="namaLengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nik">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK sesuai KTP" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email aktif" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor WhatsApp">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="regPassword">Password</label>
                            <input type="password" class="form-control" id="regPassword" name="password" placeholder="Buat password minimal 8 karakter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" placeholder="Ulangi password Anda" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms" required>
                            <label class="form-check-label" for="agreeTerms">Saya menyetujui syarat dan ketentuan</label>
                        </div>
                        <button type="submit" class="btn btn-primary-landing w-100 btn-landing">
                            <i class="fa fa-user-plus me-2"></i> Daftar Sekarang
                        </button>
                    </form>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="mb-0">Sudah punya akun? <a href="#" class="text-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Masuk disini</a></p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Masuk ke Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="login.php" method="POST">
                        <input type="hidden" name="login" value="1">
                        <div class="mb-3">
                            <label class="form-label" for="modalUsername">Username/NIK</label>
                            <input type="text" class="form-control" id="modalUsername" name="username" placeholder="Masukkan username atau NIK" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="modalPassword">Password</label>
                            <input type="password" class="form-control" id="modalPassword" name="password" placeholder="Masukkan password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="modalRememberMe" name="rememberMe">
                            <label class="form-check-label" for="modalRememberMe">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary-landing w-100 btn-landing">
                            Masuk
                        </button>
                        <div class="text-center mt-3">
                            <a href="#" class="text-decoration-none">Lupa password?</a>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="mb-0">Belum punya akun? <a href="#" class="text-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">Daftar disini</a></p>
                </div>
            </div>
        </div>
    </div>


    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>

    <script src="js/main.js"></script>
</body>

</html>
