<?php
// e_kelurahan_admin_v2/pengajuan_surat/read.php

$pageTitle = "Manajemen Pengajuan Surat";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data pengajuan surat dan gabungkan dengan nama user
$sql = "SELECT ps.*, u.nama_lengkap AS user_nama FROM pengajuan_surat ps LEFT JOIN users u ON ps.user_id = u.id ORDER BY ps.tanggal_pengajuan DESC";
$result = $conn->query($sql);
$pengajuan_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pengajuan_data[] = $row;
    }
}
?>

<section>
    <div class="section-title">
        <h2>Daftar Pengajuan Surat</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Pengajuan Surat Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nomor Pengajuan</th>
                    <th>User</th>
                    <th>Nama Pemohon</th>
                    <th>NIK Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Tanggal Selesai</th>
                    <th>File Surat Path</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pengajuan_data)): ?>
                    <?php foreach ($pengajuan_data as $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($data['nomor_pengajuan'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($data['user_nama'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($data['nama_pemohon'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($data['nik_pemohon'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($data['jenis_surat'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars(substr($data['tujuan_pengajuan'] ?? '', 0, 50)) . ((strlen($data['tujuan_pengajuan'] ?? '') > 50) ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($data['status'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars(substr($data['catatan_admin'] ?? '', 0, 50)) . ((strlen($data['catatan_admin'] ?? '') > 50) ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_pengajuan'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_selesai'] ?? 'Belum Selesai'); ?></td>
                            <td><?php echo htmlspecialchars($data['file_surat_path'] ?? 'N/A'); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo htmlspecialchars($data['id'] ?? ''); ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengajuan surat ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id'] ?? ''); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13">Tidak ada data pengajuan surat yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
