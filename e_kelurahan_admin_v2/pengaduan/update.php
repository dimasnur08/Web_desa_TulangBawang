<?php
// e_kelurahan_admin_v2/pengaduan/update.php

ini_set('display_errors', 1); // Aktifkan pelaporan kesalahan untuk pengembangan
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Edit Pengaduan"; // Judul halaman
require_once __DIR__ . '/../includes/header.php'; // Sertakan header umum

$message = '';
$messageType = '';
$pengaduan = null;

// Ambil ID pengaduan dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    // Jika ID tidak valid, redirect kembali ke daftar pengaduan
    header("Location: read.php?status=error_id_missing");
    exit();
}

// Ambil daftar users untuk dropdown user_id
$users_sql = "SELECT id, nama_lengkap, nik FROM users ORDER BY nama_lengkap ASC";
$users_result = $conn->query($users_sql);
$allUsers = [];
if ($users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

// Ambil data pengaduan yang akan diedit (baik saat pertama kali halaman dibuka atau setelah gagal update)
// Query ini harus dijalankan sebelum blok POST jika ingin menampilkan data terbaru setelah POST gagal
$sql_select = "SELECT * FROM pengaduan WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$pengaduan = $result_select->fetch_assoc();
$stmt_select->close();

if (!$pengaduan) {
    // Jika pengaduan tidak ditemukan setelah mencoba mengambilnya
    header("Location: read.php?status=error_not_found");
    exit();
}

// Format tanggal untuk datetime-local input, agar nilai yang ditampilkan di form sesuai
$tanggal_tanggapan_formatted = $pengaduan['tanggal_tanggapan'] ? date('Y-m-d\TH:i', strtotime($pengaduan['tanggal_tanggapan'])) : '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = (int)$_POST['id']; // Ambil ID dari hidden field form
    $user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $nama_pelapor = trim($_POST['nama_pelapor']);
    $nik_pelapor = trim($_POST['nik_pelapor']);
    $email_pelapor = trim($_POST['email_pelapor']);
    $telepon_pelapor = trim($_POST['telepon_pelapor']);
    $alamat_pelapor = trim($_POST['alamat_pelapor']);
    $kategori = trim($_POST['kategori']);
    $isi_pengaduan = trim($_POST['isi_pengaduan']);
    $status = trim($_POST['status']);
    // Tangani tanggapan_admin dan tanggal_tanggapan agar bisa NULL
    $tanggapan_admin = !empty($_POST['tanggapan_admin']) ? trim($_POST['tanggapan_admin']) : null;
    $tanggal_tanggapan_input = !empty($_POST['tanggal_tanggapan']) ? date('Y-m-d H:i:s', strtotime($_POST['tanggal_tanggapan'])) : null;

    if (empty($nama_pelapor) || empty($nik_pelapor) || empty($email_pelapor) || empty($telepon_pelapor) || empty($alamat_pelapor) || empty($kategori) || empty($isi_pengaduan) || empty($status)) {
        $message = "Field wajib (*Nama Pelapor, NIK Pelapor, Email Pelapor, Telepon Pelapor, Alamat Pelapor, Kategori, Isi Pengaduan, Status*) harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "UPDATE pengaduan SET user_id = ?, nama_pelapor = ?, nik_pelapor = ?, email_pelapor = ?, telepon_pelapor = ?, alamat_pelapor = ?, kategori = ?, isi_pengaduan = ?, status = ?, tanggapan_admin = ?, tanggal_tanggapan = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        // Perhatikan tipe data untuk bind_param, terutama untuk user_id yang bisa null
        // Jika user_id adalah null, kita harus menanganinya secara khusus karena bind_param memerlukan tipe data eksplisit.
        if ($user_id === null) {
            $stmt->bind_param(
                "sssssssssssi", // S string untuk user_id (null), s untuk sisanya, i untuk id
                $dummy_null = null, // Placeholder untuk user_id
                $nama_pelapor, $nik_pelapor, $email_pelapor, $telepon_pelapor, $alamat_pelapor,
                $kategori, $isi_pengaduan, $status, $tanggapan_admin, $tanggal_tanggapan_input, $id_post
            );
            $stmt->send_long_data(0, null); // Mengatur parameter pertama (indeks 0) menjadi NULL
        } else {
            $stmt->bind_param(
                "issssssssssi",
                $user_id, $nama_pelapor, $nik_pelapor, $email_pelapor, $telepon_pelapor, $alamat_pelapor,
                $kategori, $isi_pengaduan, $status, $tanggapan_admin, $tanggal_tanggapan_input, $id_post
            );
        }

        if ($stmt->execute()) {
            // Redirect setelah sukses update
            header("Location: read.php?status=success_update");
            exit();
        } else {
            $message = "Gagal memperbarui data. Error: " . $stmt->error;
            $messageType = "error-message";
        }
        $stmt->close();
    }
}
?>

<section>
    <div class="section-title">
        <h2>Edit Pengaduan: <?php echo htmlspecialchars($pengaduan['nama_pelapor']); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($pengaduan['id']); ?>">
        <div>
            <label for="user_id">User (Opsional):</label>
            <select id="user_id" name="user_id">
                <option value="">-- Pilih User --</option>
                <?php foreach ($allUsers as $user_option): ?>
                    <option value="<?php echo htmlspecialchars($user_option['id']); ?>" <?php echo ($user_option['id'] == $pengaduan['user_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user_option['nama_lengkap']); ?> (NIK: <?php echo htmlspecialchars($user_option['nik']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="nama_pelapor">Nama Pelapor:</label>
            <input type="text" id="nama_pelapor" name="nama_pelapor" value="<?php echo htmlspecialchars($pengaduan['nama_pelapor']); ?>" required>
        </div>
        <div>
            <label for="nik_pelapor">NIK Pelapor:</label>
            <input type="text" id="nik_pelapor" name="nik_pelapor" maxlength="16" value="<?php echo htmlspecialchars($pengaduan['nik_pelapor']); ?>" required>
        </div>
        <div>
            <label for="email_pelapor">Email Pelapor:</label>
            <input type="email" id="email_pelapor" name="email_pelapor" value="<?php echo htmlspecialchars($pengaduan['email_pelapor']); ?>" required>
        </div>
        <div>
            <label for="telepon_pelapor">Telepon Pelapor:</label>
            <input type="tel" id="telepon_pelapor" name="telepon_pelapor" value="<?php echo htmlspecialchars($pengaduan['telepon_pelapor']); ?>" required>
        </div>
        <div>
            <label for="alamat_pelapor">Alamat Pelapor:</label>
            <textarea id="alamat_pelapor" name="alamat_pelapor" required><?php echo htmlspecialchars($pengaduan['alamat_pelapor']); ?></textarea>
        </div>
        <div>
            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($pengaduan['kategori']); ?>" required>
        </div>
        <div>
            <label for="isi_pengaduan">Isi Pengaduan:</label>
            <textarea id="isi_pengaduan" name="isi_pengaduan" required><?php echo htmlspecialchars($pengaduan['isi_pengaduan']); ?></textarea>
        </div>
        <div>
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Menunggu" <?php echo ($pengaduan['status'] === 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                <option value="Diproses" <?php echo ($pengaduan['status'] === 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                <option value="Selesai" <?php echo ($pengaduan['status'] === 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                <option value="Ditolak" <?php echo ($pengaduan['status'] === 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
            </select>
        </div>
        <div>
            <label for="tanggapan_admin">Tanggapan Admin (Opsional):</label>
            <textarea id="tanggapan_admin" name="tanggapan_admin"><?php echo htmlspecialchars($pengaduan['tanggapan_admin'] ?? ''); ?></textarea>
        </div>
        <div>
            <label for="tanggal_tanggapan">Tanggal Tanggapan (Opsional):</label>
            <input type="datetime-local" id="tanggal_tanggapan" name="tanggal_tanggapan" value="<?php echo $tanggal_tanggapan_formatted; ?>">
        </div>
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Perbarui Pengaduan
            </button>
            <a href="read.php" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                Batal
            </a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php'; // Sertakan footer umum
?>