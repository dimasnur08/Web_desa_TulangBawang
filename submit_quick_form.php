<?php
session_start();
include_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $nik = htmlspecialchars($_POST['nik']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $jenisLayanan = htmlspecialchars($_POST['jenis_layanan']);
    $pesan = htmlspecialchars($_POST['pesan']);

    // Asumsi email dan telepon tidak ada di quick form, jadi bisa diset default atau diambil dari session jika user login
    $email = "default@example.com"; // Sesuaikan atau ambil dari session
    $telepon = "0000000000"; // Sesuaikan atau ambil dari session
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL; // Ambil user_id jika user login

    // Logika untuk Pengajuan Surat atau Pengaduan
    if ($jenisLayanan === 'domisili' || $jenisLayanan === 'sktm' || $jenisLayanan === 'pengantar') {
        // Ini adalah pengajuan surat
        $nomor_pengajuan = "QSURAT/" . date("YmdHis") . rand(100, 999);
        $stmt = $conn->prepare("INSERT INTO pengajuan_surat (nomor_pengajuan, user_id, nama_pemohon, nik_pemohon, alamat_pemohon, email_pemohon, telepon_pemohon, jenis_surat, tujuan_pengajuan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssssss", $nomor_pengajuan, $user_id, $nama, $nik, $alamat, $email, $telepon, $jenisLayanan, $pesan);

        if ($stmt->execute()) {
            header("Location: pelayanan.php?status=success_submit&id=" . $nomor_pengajuan);
        } else {
            header("Location: dashboard.php?status=error&message=" . urlencode($stmt->error));
        }
        $stmt->close();
    } elseif ($jenisLayanan === 'pengaduan') {
        // Ini adalah pengaduan warga
        $stmt = $conn->prepare("INSERT INTO pengaduan (user_id, nama_pelapor, nik_pelapor, alamat_pelapor, email_pelapor, telepon_pelapor, kategori, isi_pengaduan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $kategori_pengaduan = "Umum"; // Default kategori untuk quick form
        $stmt->bind_param("sissssss", $user_id, $nama, $nik, $alamat, $email, $telepon, $kategori_pengaduan, $pesan);

        if ($stmt->execute()) {
            header("Location: pengaduan.php?status=success_submit");
        } else {
            header("Location: dashboard.php?status=error&message=" . urlencode($stmt->error));
        }
        $stmt->close();
    } else {
        header("Location: dashboard.php?status=error&message=" . urlencode("Jenis layanan tidak valid."));
    }

    $conn->close();
    exit();

} else {
    header("Location: dashboard.php");
    exit();
}
?>