<?php
// e_kelurahan_admin_v2/informasi_publik/create.php

$pageTitle = "Tambah Informasi Publik Baru";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';

// Ambil daftar users untuk dropdown author_id
$users_sql = "SELECT id, nama_lengkap, nik FROM users WHERE role = 'admin' ORDER BY nama_lengkap ASC"; // Asumsi hanya admin yang bisa jadi author
$users_result = $conn->query($users_sql);
$allUsers = [];
if ($users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $ringkasan = $_POST['ringkasan'];
    $konten_lengkap = $_POST['konten_lengkap'];
    $author_id = !empty($_POST['author_id']) ? (int)$_POST['author_id'] : null;

    if (empty($judul) || empty($kategori) || empty($ringkasan) || empty($konten_lengkap)) {
        $message = "Field wajib (*judul, kategori, ringkasan, konten_lengkap*) harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO informasi_publik (judul, kategori, ringkasan, konten_lengkap, author_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ssssi", $judul, $kategori, $ringkasan, $konten_lengkap, $author_id);

        if ($stmt->execute()) {
            $message = "Informasi Publik berhasil ditambahkan!";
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
        <h2>Tambah Informasi Publik Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="judul">Judul:</label>
            <input type="text" id="judul" name="judul" required>
        </div>
        <div>
            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" required>
        </div>
        <div>
            <label for="ringkasan">Ringkasan:</label>
            <textarea id="ringkasan" name="ringkasan" required></textarea>
        </div>
        <div>
            <label for="konten_lengkap">Konten Lengkap:</label>
            <textarea id="konten_lengkap" name="konten_lengkap" required></textarea>
        </div>
        <div>
            <label for="author_id">Author (Opsional):</label>
            <select id="author_id" name="author_id">
                <option value="">-- Pilih Author --</option>
                <?php foreach ($allUsers as $user_option): ?>
                    <option value="<?php echo htmlspecialchars($user_option['id']); ?>">
                        <?php echo htmlspecialchars($user_option['nama_lengkap']); ?> (NIK: <?php echo htmlspecialchars($user_option['nik']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Informasi" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
