<?php
// e_kelurahan_admin_v2/lampiran_pengaduan/create.php

$pageTitle = "Tambah Lampiran Pengaduan Baru";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';

// Ambil daftar pengaduan untuk dropdown pengaduan_id
$pengaduan_sql = "SELECT id, nama_pelapor, kategori FROM pengaduan ORDER BY tanggal_pengaduan DESC";
$pengaduan_result = $conn->query($pengaduan_sql);
$allPengaduan = [];
if ($pengaduan_result->num_rows > 0) {
    while ($row = $pengaduan_result->fetch_assoc()) {
        $allPengaduan[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pengaduan_id = $_POST['pengaduan_id'];
    $file_name = $_POST['file_name'];
    $file_path = $_POST['file_path']; // Akan diganti dengan logika upload file sebenarnya
    $file_type = $_POST['file_type'];

    if (empty($pengaduan_id) || empty($file_name) || empty($file_path) || empty($file_type)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO lampiran_pengaduan (pengaduan_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("isss", $pengaduan_id, $file_name, $file_path, $file_type);

        if ($stmt->execute()) {
            $message = "Lampiran pengaduan berhasil ditambahkan!";
            $messageType = "success-message";
            header("Location: read.php?status=success_add");
            exit();
        } else {
            $message = "Error: " . $stmt->error;
            $messageType = "error-message";
        }
        $stmt->close();
    }
}
?>

<section>
    <div class="section-title">
        <h2>Tambah Lampiran Pengaduan Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="pengaduan_id">Pengaduan:</label>
            <select id="pengaduan_id" name="pengaduan_id" required>
                <option value="">-- Pilih Pengaduan --</option>
                <?php foreach ($allPengaduan as $pengaduan_option): ?>
                    <option value="<?php echo htmlspecialchars($pengaduan_option['id']); ?>">
                        ID: <?php echo htmlspecialchars($pengaduan_option['id']); ?> - Pelapor: <?php echo htmlspecialchars($pengaduan_option['nama_pelapor']); ?> (Kategori: <?php echo htmlspecialchars($pengaduan_option['kategori']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="file_name">Nama File:</label>
            <input type="text" id="file_name" name="file_name" required>
        </div>
        <div>
            <label for="file_path">Path File (Untuk upload file, ini akan lebih kompleks):</label>
            <input type="text" id="file_path" name="file_path" required>
        </div>
        <div>
            <label for="file_type">Tipe File:</label>
            <input type="text" id="file_type" name="file_type" required>
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Lampiran" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
