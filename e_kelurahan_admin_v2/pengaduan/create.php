<?php
// e_kelurahan_admin_v2/pengaduan/create.php

$pageTitle = "Tambah Pengaduan Baru";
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
    $user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $nama_pelapor = $_POST['nama_pelapor'];
    $nik_pelapor = $_POST['nik_pelapor'];
    $email_pelapor = $_POST['email_pelapor'];
    $telepon_pelapor = $_POST['telepon_pelapor'];
    $alamat_pelapor = $_POST['alamat_pelapor'];
    $kategori = $_POST['kategori'];
    $isi_pengaduan = $_POST['isi_pengaduan'];
    $status = $_POST['status'];
    $tanggapan_admin = $_POST['tanggapan_admin'];

    if (empty($nama_pelapor) || empty($nik_pelapor) || empty($email_pelapor) || empty($telepon_pelapor) || empty($alamat_pelapor) || empty($kategori) || empty($isi_pengaduan) || empty($status)) {
        $message = "Field wajib (*nama_pelapor, nik_pelapor, email_pelapor, telepon_pelapor, alamat_pelapor, kategori, isi_pengaduan, status*) harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO pengaduan (user_id, nama_pelapor, nik_pelapor, email_pelapor, telepon_pelapor, alamat_pelapor, kategori, isi_pengaduan, status, tanggapan_admin) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("isssssssss", $user_id, $nama_pelapor, $nik_pelapor, $email_pelapor, $telepon_pelapor, $alamat_pelapor, $kategori, $isi_pengaduan, $status, $tanggapan_admin);

        if ($stmt->execute()) {
            $message = "Pengaduan berhasil ditambahkan!";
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
        <h2>Tambah Pengaduan Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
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
            <label for="nama_pelapor">Nama Pelapor:</label>
            <input type="text" id="nama_pelapor" name="nama_pelapor" required>
        </div>
        <div>
            <label for="nik_pelapor">NIK Pelapor:</label>
            <input type="text" id="nik_pelapor" name="nik_pelapor" maxlength="16" required>
        </div>
        <div>
            <label for="email_pelapor">Email Pelapor:</label>
            <input type="email" id="email_pelapor" name="email_pelapor" required>
        </div>
        <div>
            <label for="telepon_pelapor">Telepon Pelapor:</label>
            <input type="tel" id="telepon_pelapor" name="telepon_pelapor" required>
        </div>
        <div>
            <label for="alamat_pelapor">Alamat Pelapor:</label>
            <textarea id="alamat_pelapor" name="alamat_pelapor" required></textarea>
        </div>
        <div>
            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" required>
        </div>
        <div>
            <label for="isi_pengaduan">Isi Pengaduan:</label>
            <textarea id="isi_pengaduan" name="isi_pengaduan" required></textarea>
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
            <label for="tanggapan_admin">Tanggapan Admin (Opsional):</label>
            <textarea id="tanggapan_admin" name="tanggapan_admin"></textarea>
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Pengaduan" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
