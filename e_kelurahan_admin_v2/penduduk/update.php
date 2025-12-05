<?php
// e_kelurahan_admin_v2/penduduk/update.php

ini_set('display_errors', 1); // Aktifkan pelaporan kesalahan untuk pengembangan
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Edit Data Penduduk"; // Judul halaman
require_once __DIR__ . '/../includes/header.php'; // Sertakan header umum

$message = '';
$messageType = '';
$penduduk = null;

// Ambil ID penduduk dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    // Jika ID tidak valid, redirect kembali ke daftar penduduk
    header("Location: read.php?status=error_id_missing");
    exit();
}

// Ambil data penduduk yang akan diedit (baik saat pertama kali halaman dibuka atau setelah gagal update)
// Query ini harus dijalankan sebelum blok POST jika ingin menampilkan data terbaru setelah POST gagal
$sql_select = "SELECT * FROM penduduk WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$penduduk = $result_select->fetch_assoc();
$stmt_select->close();

if (!$penduduk) {
    // Jika penduduk tidak ditemukan setelah mencoba mengambilnya
    header("Location: read.php?status=error_not_found");
    exit();
}

// Jika request adalah POST (form disubmit untuk update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = (int)$_POST['id']; // Ambil ID dari hidden field form
    $nik = trim($_POST['nik']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $alamat = trim($_POST['alamat']);
    $rt_rw = trim($_POST['rt_rw']);
    $status_kependudukan = trim($_POST['status_kependudukan']);

    // Validasi input sederhana
    if (empty($nik) || empty($nama_lengkap) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($alamat) || empty($rt_rw) || empty($status_kependudukan)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        $sql = "UPDATE penduduk SET nik = ?, nama_lengkap = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, alamat = ?, rt_rw = ?, status_kependudukan = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $nik, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $rt_rw, $status_kependudukan, $id_post);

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
        <h2>Edit Data Penduduk: <?php echo htmlspecialchars($penduduk['nama_lengkap']); ?></h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($penduduk['id']); ?>">
        <div>
            <label for="nik">NIK:</label>
            <input type="text" id="nik" name="nik" maxlength="16" value="<?php echo htmlspecialchars($penduduk['nik']); ?>" required>
        </div>
        <div>
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($penduduk['nama_lengkap']); ?>" required>
        </div>
        <div>
            <label for="tempat_lahir">Tempat Lahir:</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?php echo htmlspecialchars($penduduk['tempat_lahir']); ?>" required>
        </div>
        <div>
            <label for="tanggal_lahir">Tanggal Lahir:</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($penduduk['tanggal_lahir']); ?>" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="Laki-laki" <?php echo ($penduduk['jenis_kelamin'] === 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo ($penduduk['jenis_kelamin'] === 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>
        <div>
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($penduduk['alamat']); ?></textarea>
        </div>
        <div>
            <label for="rt_rw">RT/RW:</label>
            <input type="text" id="rt_rw" name="rt_rw" placeholder="Contoh: 001/002" value="<?php echo htmlspecialchars($penduduk['rt_rw']); ?>" required>
        </div>
        <div>
            <label for="status_kependudukan">Status Kependudukan:</label>
            <select id="status_kependudukan" name="status_kependudukan" required>
                <option value="Aktif" <?php echo ($penduduk['status_kependudukan'] === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="Tidak Aktif" <?php echo ($penduduk['status_kependudukan'] === 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                <option value="Pindah" <?php echo ($penduduk['status_kependudukan'] === 'Pindah') ? 'selected' : ''; ?>>Pindah</option>
                <option value="Meninggal" <?php echo ($penduduk['status_kependudukan'] === 'Meninggal') ? 'selected' : ''; ?>>Meninggal</option>
            </select>
        </div>
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Perbarui Penduduk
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