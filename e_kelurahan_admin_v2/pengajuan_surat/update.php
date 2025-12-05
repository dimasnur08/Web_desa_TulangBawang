<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Edit Pengajuan Surat";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';
$pengajuan = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) {
    header("Location: read.php?status=error_id_missing");
    exit();
}

// Ambil daftar users
$users_sql = "SELECT id, nama_lengkap, nik FROM users ORDER BY nama_lengkap ASC";
$users_result = $conn->query($users_sql);
$allUsers = [];
if ($users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

// Ambil data pengajuan berdasarkan ID
$sql_select = "SELECT * FROM pengajuan_surat WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$pengajuan = $result_select->fetch_assoc();
$stmt_select->close();

if (!$pengajuan) {
    header("Location: read.php?status=error_not_found");
    exit();
}

// Format tanggal untuk datetime-local input
$tanggal_selesai_formatted = $pengajuan['tanggal_selesai'] ? date('Y-m-d\TH:i', strtotime($pengajuan['tanggal_selesai'])) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil nilai dari form
    $id = (int)$_POST['id'];
    $nomor_pengajuan = trim($_POST['nomor_pengajuan']);
    $user_id = isset($_POST['user_id']) && is_numeric($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $nama_pemohon = trim($_POST['nama_pemohon']);
    $nik_pemohon = trim($_POST['nik_pemohon']);
    $alamat_pemohon = trim($_POST['alamat_pemohon']);
    $email_pemohon = trim($_POST['email_pemohon']);
    $telepon_pemohon = trim($_POST['telepon_pemohon']);
    $jenis_surat = trim($_POST['jenis_surat']);
    $tujuan_pengajuan = trim($_POST['tujuan_pengajuan']);
    $status = trim($_POST['status']);
    $catatan_admin = !empty($_POST['catatan_admin']) ? $_POST['catatan_admin'] : null;
    $tanggal_selesai = !empty($_POST['tanggal_selesai']) ? date('Y-m-d H:i:s', strtotime($_POST['tanggal_selesai'])) : null;
    $file_surat_path = trim($_POST['file_surat_path']);

    // Validasi
    if (
        empty($nomor_pengajuan) || empty($nama_pemohon) || empty($nik_pemohon) ||
        empty($alamat_pemohon) || empty($email_pemohon) || empty($telepon_pemohon) ||
        empty($jenis_surat) || empty($tujuan_pengajuan) || empty($status)
    ) {
        $message = "Field wajib harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "UPDATE pengajuan_surat SET 
            nomor_pengajuan = ?, 
            user_id = ?, 
            nama_pemohon = ?, 
            nik_pemohon = ?, 
            alamat_pemohon = ?, 
            email_pemohon = ?, 
            telepon_pemohon = ?, 
            jenis_surat = ?, 
            tujuan_pengajuan = ?, 
            status = ?, 
            catatan_admin = ?, 
            tanggal_selesai = ?, 
            file_surat_path = ?
        WHERE id = ?";

        $stmt = $conn->prepare($sql);

        // Tangani null user_id
        if ($user_id === null) {
            $stmt->bind_param(
                "sssssssssssss",
                $nomor_pengajuan,
                $dummy = null,
                $nama_pemohon,
                $nik_pemohon,
                $alamat_pemohon,
                $email_pemohon,
                $telepon_pemohon,
                $jenis_surat,
                $tujuan_pengajuan,
                $status,
                $catatan_admin,
                $tanggal_selesai,
                $file_surat_path
            );
            $stmt->send_long_data(1, null);
        } else {
            $stmt->bind_param(
                "sisssssssssssi",
                $nomor_pengajuan,
                $user_id,
                $nama_pemohon,
                $nik_pemohon,
                $alamat_pemohon,
                $email_pemohon,
                $telepon_pemohon,
                $jenis_surat,
                $tujuan_pengajuan,
                $status,
                $catatan_admin,
                $tanggal_selesai,
                $file_surat_path,
                $id
            );
        }

        if ($stmt->execute()) {
            header("Location: read.php?update=success");
            exit;
        } else {
            $message = "Gagal memperbarui data. Error: " . $stmt->error;
            $messageType = "error-message";
        }

        $stmt->close();
    }
}
?>

<!-- HTML FORM -->
<section>
    <div class="section-title">
        <h2>Edit Pengajuan Surat: <?php echo htmlspecialchars($pengajuan['nomor_pengajuan'] ?? ''); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($pengajuan['id'] ?? ''); ?>">

        <label for="nomor_pengajuan">Nomor Pengajuan:</label>
        <input type="text" id="nomor_pengajuan" name="nomor_pengajuan" value="<?php echo htmlspecialchars($pengajuan['nomor_pengajuan']); ?>" required>

        <label for="user_id">User (Opsional):</label>
        <select id="user_id" name="user_id">
            <option value="">-- Pilih User --</option>
            <?php foreach ($allUsers as $user): ?>
                <option value="<?= $user['id']; ?>" <?= $pengajuan['user_id'] == $user['id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($user['nama_lengkap']) ?> (NIK: <?= htmlspecialchars($user['nik']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nama_pemohon">Nama Pemohon:</label>
        <input type="text" name="nama_pemohon" value="<?php echo htmlspecialchars($pengajuan['nama_pemohon']); ?>" required>

        <label for="nik_pemohon">NIK Pemohon:</label>
        <input type="text" name="nik_pemohon" maxlength="16" value="<?php echo htmlspecialchars($pengajuan['nik_pemohon']); ?>" required>

        <label for="alamat_pemohon">Alamat Pemohon:</label>
        <textarea name="alamat_pemohon" required><?php echo htmlspecialchars($pengajuan['alamat_pemohon']); ?></textarea>

        <label for="email_pemohon">Email Pemohon:</label>
        <input type="email" name="email_pemohon" value="<?php echo htmlspecialchars($pengajuan['email_pemohon']); ?>" required>

        <label for="telepon_pemohon">Telepon Pemohon:</label>
        <input type="tel" name="telepon_pemohon" value="<?php echo htmlspecialchars($pengajuan['telepon_pemohon']); ?>" required>

        <label for="jenis_surat">Jenis Surat:</label>
        <input type="text" name="jenis_surat" value="<?php echo htmlspecialchars($pengajuan['jenis_surat']); ?>" required>

        <label for="tujuan_pengajuan">Tujuan Pengajuan:</label>
        <textarea name="tujuan_pengajuan" required><?php echo htmlspecialchars($pengajuan['tujuan_pengajuan']); ?></textarea>

        <label for="status">Status:</label>
        <select name="status" required>
            <?php
            $statuses = ["Menunggu", "Diproses", "Selesai", "Ditolak"];
            foreach ($statuses as $s) {
                echo "<option value=\"$s\" " . ($pengajuan['status'] === $s ? 'selected' : '') . ">$s</option>";
            }
            ?>
        </select>

        <label for="catatan_admin">Catatan Admin (Opsional):</label>
        <textarea name="catatan_admin"><?php echo htmlspecialchars($pengajuan['catatan_admin'] ?? ''); ?></textarea>

        <label for="tanggal_selesai">Tanggal Selesai (Opsional):</label>
        <input type="datetime-local" name="tanggal_selesai" value="<?php echo $tanggal_selesai_formatted; ?>">

        <label for="file_surat_path">File Surat Path:</label>
        <input type="text" name="file_surat_path" value="<?php echo htmlspecialchars($pengajuan['file_surat_path'] ?? ''); ?>">

       <div style="margin-top: 20px; display: flex; gap: 10px;">
    <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Perbarui Pengajuan
    </button>
    <a href="read.php" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
        Batal
    </a>
</div>

    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>