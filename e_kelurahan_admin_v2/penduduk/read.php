<?php
// e_kelurahan_admin_v2/penduduk/read.php

$pageTitle = "Manajemen Penduduk";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data penduduk dari database
$sql = "SELECT * FROM penduduk ORDER BY created_at DESC";
$result = $conn->query($sql);
$penduduk_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $penduduk_data[] = $row;
    }
}
?>

<section>
    <div class="section-title">
        <h2>Daftar Penduduk</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Data Penduduk Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>RT/RW</th>
                    <th>Status Kependudukan</th>
                    <th>Dibuat Pada</th>
                    <th>Diperbarui Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($penduduk_data)): ?>
                    <?php foreach ($penduduk_data as $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['id']); ?></td>
                            <td><?php echo htmlspecialchars($data['nik']); ?></td>
                            <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($data['tempat_lahir']); ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_lahir']); ?></td>
                            <td><?php echo htmlspecialchars($data['jenis_kelamin']); ?></td>
                            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                            <td><?php echo htmlspecialchars($data['rt_rw']); ?></td>
                            <td><?php echo htmlspecialchars($data['status_kependudukan']); ?></td>
                            <td><?php echo htmlspecialchars($data['created_at']); ?></td>
                            <td><?php echo htmlspecialchars($data['updated_at']); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data penduduk ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12">Tidak ada data penduduk yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
