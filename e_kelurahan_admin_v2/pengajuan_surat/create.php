<?php
// e_kelurahan_admin_v2/pengajuan_surat/create.php

$pageTitle = "Tambah Pengajuan Surat Baru";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';

// Ambil daftar users untuk dropdown user_id
$users_sql = "SELECT id, nama_lengkap, nik FROM users ORDER BY nama_lengkap ASC";
$users_result = $conn->query($users_sql);
$allUsers = [];
if ($users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_pengajuan = $_POST['nomor_pengajuan'];
    $user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $nama_pemohon = $_POST['nama_pemohon'];
    $nik_pemohon = $_POST['nik_pemohon'];
    $alamat_pemohon = $_POST['alamat_pemohon'];
    $email_pemohon = $_POST['email_pemohon'];
    $telepon_pemohon = $_POST['telepon_pemohon'];
    $jenis_surat = $_POST['jenis_surat'];
    $tujuan_pengajuan = $_POST['tujuan_pengajuan'];
    $status = $_POST['status'];
    $catatan_admin = $_POST['catatan_admin'];
    $file_surat_path = $_POST['file_surat_path']; // Untuk fungsionalitas upload file, ini perlu diubah

    if (empty($nomor_pengajuan) || empty($nama_pemohon) || empty($nik_pemohon) || empty($alamat_pemohon) || empty($email_pemohon) || empty($telepon_pemohon) || empty($jenis_surat) || empty($tujuan_pengajuan) || empty($status)) {
        $message = "Field wajib (*nomor_pengajuan, nama_pemohon, nik_pemohon, alamat_pemohon, email_pemohon, telepon_pemohon, jenis_surat, tujuan_pengajuan, status*) harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO pengajuan_surat (nomor_pengajuan, user_id, nama_pemohon, nik_pemohon, alamat_pemohon, email_pemohon, telepon_pemohon, jenis_surat, tujuan_pengajuan, status, catatan_admin, file_surat_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Perhatikan tipe data: 's' untuk string, 'i' untuk integer (user_id bisa null)
        $stmt->bind_param("sissssssssss", $nomor_pengajuan, $user_id, $nama_pemohon, $nik_pemohon, $alamat_pemohon, $email_pemohon, $telepon_pemohon, $jenis_surat, $tujuan_pengajuan, $status, $catatan_admin, $file_surat_path);

        if ($stmt->execute()) {
            $message = "Pengajuan surat berhasil ditambahkan!";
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
        <h2>Tambah Pengajuan Surat Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="nomor_pengajuan">Nomor Pengajuan:</label>
            <input type="text" id="nomor_pengajuan" name="nomor_pengajuan" required>
        </div>
        <div>
            <label for="user_id">User (Opsional):</label>
            <select id="user_id" name="user_id">
                <option value="">-- Pilih User --</option>
                <?php foreach ($allUsers as $user_option): ?>
                    <option value="<?php echo htmlspecialchars($user_option['id']); ?>">
                        <?php echo htmlspecialchars($user_option['nama_lengkap']); ?> (NIK: <?php echo htmlspecialchars($user_option['nik']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="nama_pemohon">Nama Pemohon:</label>
            <input type="text" id="nama_pemohon" name="nama_pemohon" required>
        </div>
        <div>
            <label for="nik_pemohon">NIK Pemohon:</label>
            <input type="text" id="nik_pemohon" name="nik_pemohon" maxlength="16" required>
        </div>
        <div>
            <label for="alamat_pemohon">Alamat Pemohon:</label>
            <textarea id="alamat_pemohon" name="alamat_pemohon" required></textarea>
        </div>
        <div>
            <label for="email_pemohon">Email Pemohon:</label>
            <input type="email" id="email_pemohon" name="email_pemohon" required>
        </div>
        <div>
            <label for="telepon_pemohon">Telepon Pemohon:</label>
            <input type="tel" id="telepon_pemohon" name="telepon_pemohon" required>
        </div>
        <div>
            <label for="jenis_surat">Jenis Surat:</label>
            <input type="text" id="jenis_surat" name="jenis_surat" required>
        </div>
        <div>
            <label for="tujuan_pengajuan">Tujuan Pengajuan:</label>
            <textarea id="tujuan_pengajuan" name="tujuan_pengajuan" required></textarea>
        </div>
        <div>
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Menunggu">Menunggu</option>
                <option value="Diproses">Diproses</option>
                <option value="Selesai">Selesai</option>
                <option value="Ditolak">Ditolak</option>
            </select>
        </div>
        <div>
            <label for="catatan_admin">Catatan Admin:</label>
            <textarea id="catatan_admin" name="catatan_admin"></textarea>
        </div>
        <div>
            <label for="file_surat_path">File Surat Path (Untuk upload file, ini akan lebih kompleks):</label>
            <input type="text" id="file_surat_path" name="file_surat_path">
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Pengajuan" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
