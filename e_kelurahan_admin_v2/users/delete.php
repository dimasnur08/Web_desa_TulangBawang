<?php
// e_kelurahan_admin_v2/users/delete.php

require_once __DIR__ . '/../koneksi.php'; // Hanya butuh koneksi karena ini adalah script proses, bukan halaman UI

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id === 0) {
        header("Location: read.php?status=error_id_missing");
        exit();
    }

    // Siapkan statement SQL untuk delete
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);

    // Bind parameter dan eksekusi
    $stmt->bind_param("i", $id); // 'i' untuk integer

    if ($stmt->execute()) {
        // Redirect kembali ke daftar user dengan pesan sukses
        header("Location: read.php?status=success_delete");
        exit();
    } else {
        // Redirect dengan pesan error
        header("Location: read.php?status=error_delete&message=" . urlencode($stmt->error));
        exit();
    }
    $stmt->close();
} else {
    // Jika diakses selain dengan metode POST, redirect ke halaman daftar user
    header("Location: read.php?status=error_invalid_method");
    exit();
}

// Tutup koneksi database (opsional di sini karena exit() akan menghentikan script,
// tapi baik untuk praktik yang konsisten)
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
