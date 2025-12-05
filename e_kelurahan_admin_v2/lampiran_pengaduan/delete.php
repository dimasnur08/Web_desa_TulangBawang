<?php
// e_kelurahan_admin_v2/lampiran_pengaduan/delete.php

require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id === 0) {
        header("Location: read.php?status=error_id_missing");
        exit();
    }

    $sql = "DELETE FROM lampiran_pengaduan WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: read.php?status=success_delete");
        exit();
    } else {
        header("Location: read.php?status=error_delete&message=" . urlencode($stmt->error));
        exit();
    }
    $stmt->close();
} else {
    header("Location: read.php?status=error_invalid_method");
    exit();
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
