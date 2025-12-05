<?php
// e_kelurahan_admin_v2/penduduk/create.php

$pageTitle = "Tambah Data Penduduk Baru";
require_once __DIR__ . '/../includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = $_POST['nik'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $rt_rw = $_POST['rt_rw'];
    $status_kependudukan = $_POST['status_kependudukan'];

    if (empty($nik) || empty($nama_lengkap) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($alamat) || empty($rt_rw) || empty($status_kependudukan)) {
        $message = "Semua field wajib diisi.";
        $messageType = "error-message";
    } else {
        $sql = "INSERT INTO penduduk (nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, rt_rw, status_kependudukan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $nik, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $rt_rw, $status_kependudukan);

        if ($stmt->execute()) {
            $message = "Data penduduk berhasil ditambahkan!";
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
        <h2>Tambah Data Penduduk Baru</h2>
    </div>

    <?php if ($message): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div>
            <label for="nik">NIK:</label>
            <input type="text" id="nik" name="nik" maxlength="16" required>
        </div>
        <div>
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <div>
            <label for="tempat_lahir">Tempat Lahir:</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" required>
        </div>
        <div>
            <label for="tanggal_lahir">Tanggal Lahir:</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div>
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required></textarea>
        </div>
        <div>
            <label for="rt_rw">RT/RW:</label>
            <input type="text" id="rt_rw" name="rt_rw" placeholder="Contoh: 001/002" required>
        </div>
        <div>
            <label for="status_kependudukan">Status Kependudukan:</label>
            <select id="status_kependudukan" name="status_kependudukan" required>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
                <option value="Pindah">Pindah</option>
                <option value="Meninggal">Meninggal</option>
            </select>
        </div>
        <div class="form-actions">
            <input type="submit" value="Tambah Penduduk" class="btn btn-primary">
            <a href="read.php" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
