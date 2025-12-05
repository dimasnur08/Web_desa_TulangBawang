<?php
// e_kelurahan_admin_v2/lampiran_pengaduan/update.php

$pageTitle = "Edit Lampiran Pengaduan";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';
$lampiran = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: read.php?status=error_id_missing");
    exit();
}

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
    $id = $_POST['id'];
    $pengaduan_id = $_POST['pengaduan_id'];
    $file_name = $_POST['file_name'];
    $file_path = $_POST['file_path']; // Akan diganti dengan logika upload file sebenarnya
    $file_type = $_POST['file_type'];

    if (empty($pengaduan_id) || empty($file_name) || empty($file_path) || empty($file_type)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        $sql = "UPDATE lampiran_pengaduan SET pengaduan_id = ?, file_name = ?, file_path = ?, file_type = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("isssi", $pengaduan_id, $file_name, $file_path, $file_type, $id);

        if ($stmt->execute()) {
            $message = "Lampiran pengaduan berhasil diperbarui!";
            $messageType = "success-message";
            header("Location: read.php?status=success_update");
            exit();
        } else {
            $message = "Error: " . $stmt->error;
            $messageType = "error-message";
        }
        $stmt->close();
    }
}

// Ambil data lampiran yang akan diedit
$sql_select = "SELECT * FROM lampiran_pengaduan WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$lampiran = $result_select->fetch_assoc();
$stmt_select->close();

if (!$lampiran) {
    header("Location: read.php?status=error_not_found");
    exit();
}
?>

<section>
    <div class="section-title">
        <h2>Edit Lampiran Pengaduan: <?php echo htmlspecialchars($lampiran['file_name']); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($lampiran['id']); ?>">
        <div>
            <label for="pengaduan_id">Pengaduan:</label>
            <select id="pengaduan_id" name="pengaduan_id" required>
                <option value="">-- Pilih Pengaduan --</option>
                <?php foreach ($allPengaduan as $pengaduan_option): ?>
                    <option value="<?php echo htmlspecialchars($pengaduan_option['id']); ?>" <?php echo ($pengaduan_option['id'] == $lampiran['pengaduan_id']) ? 'selected' : ''; ?>>
                        ID: <?php echo htmlspecialchars($pengaduan_option['id']); ?> - Pelapor: <?php echo htmlspecialchars($pengaduan_option['nama_pelapor']); ?> (Kategori: <?php echo htmlspecialchars($pengaduan_option['kategori']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="file_name">Nama File:</label>
            <input type="text" id="file_name" name="file_name" value="<?php echo htmlspecialchars($lampiran['file_name']); ?>" required>
        </div>
        <div>
            <label for="file_path">Path File (Untuk upload file, ini akan lebih kompleks):</label>
            <input type="text" id="file_path" name="file_path" value="<?php echo htmlspecialchars($lampiran['file_path']); ?>" required>
        </div>
        <div>
            <label for="file_type">Tipe File:</label>
            <input type="text" id="file_type" name="file_type" value="<?php echo htmlspecialchars($lampiran['file_type']); ?>" required>
        </div>
        <div class="form-actions">
            <input type="submit" value="Perbarui Lampiran" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Batal</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
