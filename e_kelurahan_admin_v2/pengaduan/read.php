<?php
// e_kelurahan_admin_v2/pengaduan/read.php

$pageTitle = "Manajemen Pengaduan";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data pengaduan dan gabungkan dengan nama user
$sql = "SELECT p.*, u.nama_lengkap AS user_nama FROM pengaduan p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.tanggal_pengaduan DESC";
$result = $conn->query($sql);
$pengaduan_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pengaduan_data[] = $row;
    }
}
?>

<section>
    <div class="section-title">
        <h2>Daftar Pengaduan</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Pengaduan Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Nama Pelapor</th>
                    <th>NIK Pelapor</th>
                    <th>Email Pelapor</th>
                    <th>Telepon Pelapor</th>
                    <th>Kategori</th>
                    <th>Isi Pengaduan</th>
                    <th>Status</th>
                    <th>Tanggapan Admin</th>
                    <th>Tanggal Pengaduan</th>
                    <th>Tanggal Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pengaduan_data)): ?>
                    <?php foreach ($pengaduan_data as $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['id']); ?></td>
                            <td><?php echo htmlspecialchars($data['user_nama'] ? $data['user_nama'] : 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($data['nama_pelapor']); ?></td>
                            <td><?php echo htmlspecialchars($data['nik_pelapor']); ?></td>
                            <td><?php echo htmlspecialchars($data['email_pelapor']); ?></td>
                            <td><?php echo htmlspecialchars($data['telepon_pelapor']); ?></td>
                            <td><?php echo htmlspecialchars($data['kategori']); ?></td>
                            <td><?php echo htmlspecialchars(substr($data['isi_pengaduan'], 0, 50)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($data['status']); ?></td>
                            <td><?php echo htmlspecialchars(substr($data['tanggapan_admin'], 0, 50)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_pengaduan']); ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_tanggapan'] ? $data['tanggal_tanggapan'] : 'Belum Ada'); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13">Tidak ada data pengaduan yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
