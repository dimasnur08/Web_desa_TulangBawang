<?php
// e_kelurahan_admin_v2/logout.php

session_start(); // Mulai sesi

// Hancurkan semua variabel sesi
$_SESSION = array();

// Jika ingin menghancurkan sesi, hapus juga cookie sesi.
// Catatan: Ini akan menghancurkan sesi, dan bukan hanya data sesi!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan sesi
session_destroy();

// Redirect ke halaman login utama di direktori TTBB
// Asumsi e_kelurahan_admin_v2 adalah subdirektori dari TTBB,
// jadi kita perlu naik satu level direktori untuk mencapai login.php
header("Location: ../index.php");
exit();
?>
