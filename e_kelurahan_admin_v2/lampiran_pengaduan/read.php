<?php
// e_kelurahan_admin_v2/lampiran_pengaduan/read.php

$pageTitle = "Manajemen Lampiran Pengaduan";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data lampiran pengaduan dan gabungkan dengan detail pengaduan
$sql = "SELECT lp.*, p.kategori AS pengaduan_kategori, p.nama_pelapor AS pengaduan_pelapor FROM lampiran_pengaduan lp LEFT JOIN pengaduan p ON lp.pengaduan_id = p.id ORDER BY lp.uploaded_at DESC";
$result = $conn->query($sql);
$lampiran_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lampiran_data[] = $row;
    }
}
?>

<section>
    <div class="section-title">
        <h2>Daftar Lampiran Pengaduan</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Lampiran Pengaduan Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengaduan ID (Pelapor/Kategori)</th>
                    <th>Nama File</th>
                    <th>Path File</th>
                    <th>Tipe File</th>
                    <th>Diunggah Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($lampiran_data)): ?>
                    <?php foreach ($lampiran_data as $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['id']); ?></td>
                            <td><?php echo htmlspecialchars($data['pengaduan_id']); ?> (<?php echo htmlspecialchars($data['pengaduan_pelapor'] ? $data['pengaduan_pelapor'] : 'N/A'); ?> / <?php echo htmlspecialchars($data['pengaduan_kategori'] ? $data['pengaduan_kategori'] : 'N/A'); ?>)</td>
                            <td><?php echo htmlspecialchars($data['file_name']); ?></td>
                            <td><?php echo htmlspecialchars($data['file_path']); ?></td>
                            <td><?php echo htmlspecialchars($data['file_type']); ?></td>
                            <td><?php echo htmlspecialchars($data['uploaded_at']); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lampiran pengaduan ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada data lampiran pengaduan yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
