<?php
// e_kelurahan_admin_v2/lampiran_surat/create.php

$pageTitle = "Tambah Lampiran Surat Baru";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';

// Ambil daftar pengajuan surat untuk dropdown pengajuan_id
$pengajuan_sql = "SELECT id, nomor_pengajuan, nama_pemohon FROM pengajuan_surat ORDER BY tanggal_pengajuan DESC";
$pengajuan_result = $conn->query($pengajuan_sql);
$allPengajuan = [];
if ($pengajuan_result->num_rows > 0) {
    while ($row = $pengajuan_result->fetch_assoc()) {
        $allPengajuan[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pengajuan_id = $_POST['pengajuan_id'];
    $file_name = $_POST['file_name'];
    $file_path = $_POST['file_path']; // Akan diganti dengan logika upload file sebenarnya
    $file_type = $_POST['file_type'];

    if (empty($pengajuan_id) || empty($file_name) || empty($file_path) || empty($file_type)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO lampiran_surat (pengajuan_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("isss", $pengajuan_id, $file_name, $file_path, $file_type);

        if ($stmt->execute()) {
            $message = "Lampiran surat berhasil ditambahkan!";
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
        <h2>Tambah Lampiran Surat Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="pengajuan_id">Pengajuan Surat:</label>
            <select id="pengajuan_id" name="pengajuan_id" required>
                <option value="">-- Pilih Pengajuan Surat --</option>
                <?php foreach ($allPengajuan as $pengajuan_option): ?>
                    <option value="<?php echo htmlspecialchars($pengajuan_option['id']); ?>">
                        <?php echo htmlspecialchars($pengajuan_option['nomor_pengajuan']); ?> - <?php echo htmlspecialchars($pengajuan_option['nama_pemohon']); ?>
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
