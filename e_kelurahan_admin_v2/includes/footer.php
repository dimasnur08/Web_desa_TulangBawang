<?php
// e_kelurahan_admin_v2/includes/footer.php
// Tutup tag HTML yang dibuka di header.php
?>
        </main>
    </div>
</body>
</html>
<?php
// Pastikan koneksi database ditutup setelah semua script dijalankan
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
