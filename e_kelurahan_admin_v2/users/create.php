<?php
// e_kelurahan_admin_v2/users/create.php

$pageTitle = "Tambah Pengguna Baru"; // Judul halaman
require_once __DIR__ . '/../includes/header.php'; // Sertakan header umum

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $nik = $_POST['nik'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validasi input sederhana
    if (empty($nama_lengkap) || empty($nik) || empty($email) || empty($password) || empty($role)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        // Hash password sebelum menyimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Siapkan statement SQL
        $sql = "INSERT INTO users (nama_lengkap, nik, email, phone, password, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Bind parameter dan eksekusi
        // 'ssssss' menunjukkan tipe data string untuk setiap parameter
        $stmt->bind_param("ssssss", $nama_lengkap, $nik, $email, $phone, $hashed_password, $role);

        if ($stmt->execute()) {
            $message = "Pengguna berhasil ditambahkan!";
            $messageType = "success-message";
            // Opsional: Redirect setelah sukses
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
        <h2>Tambah Pengguna Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <div>
            <label for="nik">NIK:</label>
            <input type="text" id="nik" name="nik" maxlength="16" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="phone">Telepon:</label>
            <input type="tel" id="phone" name="phone">
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="warga">Warga</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Pengguna" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php'; // Sertakan footer umum
?>
