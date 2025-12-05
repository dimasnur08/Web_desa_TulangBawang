<?php
// e_kelurahan_admin_v2/users/update.php

ini_set('display_errors', 1); // Aktifkan pelaporan kesalahan untuk pengembangan
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Edit Pengguna"; // Judul halaman
require_once __DIR__ . '/../includes/header.php'; // Sertakan header umum

$message = '';
$messageType = '';
$user = null;

// Ambil ID user dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    // Jika ID tidak valid, redirect kembali ke daftar user
    header("Location: read.php?status=error_id_missing");
    exit();
}

// Ambil data user yang akan diedit (baik saat pertama kali halaman dibuka atau setelah gagal update)
// Query ini harus dijalankan sebelum blok POST jika ingin menampilkan data terbaru setelah POST gagal
$sql_select = "SELECT id, nama_lengkap, nik, email, phone, role FROM users WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$user = $result_select->fetch_assoc();
$stmt_select->close();

if (!$user) {
    // Jika user tidak ditemukan setelah mencoba mengambilnya
    header("Location: read.php?status=error_not_found");
    exit();
}

// Jika request adalah POST (form disubmit untuk update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = (int)$_POST['id']; // Ambil ID dari hidden field form
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nik = trim($_POST['nik']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password']; // Password bisa kosong jika tidak diubah
    $role = trim($_POST['role']);

    // Validasi input sederhana
    if (empty($nama_lengkap) || empty($nik) || empty($email) || empty($role)) {
        $message = "Nama Lengkap, NIK, Email, dan Role wajib diisi.";
        $messageType = "error-message";
    } else {
        // Mulai membangun query UPDATE
        $sql = "UPDATE users SET nama_lengkap = ?, nik = ?, email = ?, phone = ?, role = ?";
        $params = [$nama_lengkap, $nik, $email, $phone, $role];
        $types = "sssss";

        // Jika password diisi, update juga passwordnya
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password = ?";
            $params[] = $hashed_password;
            $types .= "s"; // Tambah tipe data string untuk password
        }

        $sql .= " WHERE id = ?";
        $params[] = $id_post; // Tambahkan ID ke parameter terakhir
        $types .= "i"; // Tambah tipe data integer untuk ID

        $stmt = $conn->prepare($sql);
        // Penting: Gunakan operator splat (...) untuk unpack array $params ke argumen bind_param
        // Parameter pertama bind_param adalah string tipe data, lalu diikuti oleh parameter-parameter yang akan di-bind.
        // Array $params di-unpack menjadi argumen terpisah menggunakan ...$params
        $stmt->bind_param($types, ...$params);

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
        <h2>Edit Pengguna: <?php echo htmlspecialchars($user['nama_lengkap']); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
        <div>
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
        </div>
        <div>
            <label for="nik">NIK:</label>
            <input type="text" id="nik" name="nik" maxlength="16" value="<?php echo htmlspecialchars($user['nik']); ?>" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div>
            <label for="phone">Telepon:</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
        </div>
        <div>
            <label for="password">Password (Biarkan kosong jika tidak ingin mengubah):</label>
            <input type="password" id="password" name="password">
        </div>
        <div>
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="warga" <?php echo ($user['role'] === 'warga') ? 'selected' : ''; ?>>Warga</option>
                <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Perbarui Pengguna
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