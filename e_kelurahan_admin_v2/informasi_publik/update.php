<?php
// e_kelurahan_admin_v2/informasi_publik/update.php

ini_set('display_errors', 1); // Aktifkan pelaporan kesalahan untuk pengembangan
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Edit Informasi Publik"; // Judul halaman
require_once __DIR__ . '/../includes/header.php'; // Sertakan header umum

$message = '';
$messageType = '';
$informasi = null;

// Ambil ID informasi dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    // Jika ID tidak valid, redirect kembali ke daftar informasi publik
    header("Location: read.php?status=error_id_missing");
    exit();
}

// Ambil daftar users (hanya role 'admin') untuk dropdown author_id
$users_sql = "SELECT id, nama_lengkap, nik FROM users WHERE role = 'admin' ORDER BY nama_lengkap ASC";
$users_result = $conn->query($users_sql);
$allUsers = [];
if ($users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

// Ambil data informasi publik yang akan diedit
// Query ini harus dijalankan sebelum blok POST jika ingin menampilkan data terbaru setelah POST gagal
$sql_select = "SELECT * FROM informasi_publik WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$informasi = $result_select->fetch_assoc();
$stmt_select->close();

if (!$informasi) {
    // Jika informasi tidak ditemukan setelah mencoba mengambilnya
    header("Location: read.php?status=error_not_found");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = (int)$_POST['id']; // Ambil ID dari hidden field form
    $judul = trim($_POST['judul']);
    $kategori = trim($_POST['kategori']);
    $ringkasan = trim($_POST['ringkasan']);
    $konten_lengkap = trim($_POST['konten_lengkap']);
    $author_id = !empty($_POST['author_id']) ? (int)$_POST['author_id'] : null;

    if (empty($judul) || empty($kategori) || empty($ringkasan) || empty($konten_lengkap)) {
        $message = "Field wajib (*judul, kategori, ringkasan, konten_lengkap*) harus diisi.";
        $messageType = "error-message";
    } else {
        $sql = "UPDATE informasi_publik SET judul = ?, kategori = ?, ringkasan = ?, konten_lengkap = ?, author_id = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        // --- Perbaikan di bagian ini ---
        if ($author_id === null) {
            // Deklarasikan variabel null_author_id yang akan berisi NULL
            $null_author_id_param = null;
            $stmt->bind_param(
                "sssssi", // ssss untuk string, s untuk null_author_id_param, i untuk id
                $judul, $kategori, $ringkasan, $konten_lengkap, $null_author_id_param, $id_post
            );
        } else {
            $stmt->bind_param(
                "ssssii", // ssss untuk string, ii untuk author_id dan id
                $judul, $kategori, $ringkasan, $konten_lengkap, $author_id, $id_post
            );
        }
        // --- Akhir perbaikan ---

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
        <h2>Edit Informasi Publik: <?php echo htmlspecialchars($informasi['judul']); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($informasi['id']); ?>">
        <div>
            <label for="judul">Judul:</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($informasi['judul']); ?>" required>
        </div>
        <div>
            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($informasi['kategori']); ?>" required>
        </div>
        <div>
            <label for="ringkasan">Ringkasan:</label>
            <textarea id="ringkasan" name="ringkasan" required><?php echo htmlspecialchars($informasi['ringkasan']); ?></textarea>
        </div>
        <div>
            <label for="konten_lengkap">Konten Lengkap:</label>
            <textarea id="konten_lengkap" name="konten_lengkap" required><?php echo htmlspecialchars($informasi['konten_lengkap']); ?></textarea>
        </div>
        <div>
            <label for="author_id">Author (Opsional):</label>
            <select id="author_id" name="author_id">
                <option value="">-- Pilih Author --</option>
                <?php foreach ($allUsers as $user_option): ?>
                    <option value="<?php echo htmlspecialchars($user_option['id']); ?>" <?php echo ($user_option['id'] == $informasi['author_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user_option['nama_lengkap']); ?> (NIK: <?php echo htmlspecialchars($user_option['nik']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Perbarui Informasi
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