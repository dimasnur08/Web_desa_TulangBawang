<?php
// e_kelurahan_admin_v2/lampiran_surat/read.php

$pageTitle = "Manajemen Lampiran Surat";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data lampiran surat dan gabungkan dengan nomor pengajuan
$sql = "SELECT ls.*, ps.nomor_pengajuan FROM lampiran_surat ls LEFT JOIN pengajuan_surat ps ON ls.pengajuan_id = ps.id ORDER BY ls.uploaded_at DESC";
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
        <h2>Daftar Lampiran Surat</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Lampiran Surat Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengajuan ID (Nomor)</th>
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
                            <td><?php echo htmlspecialchars($data['pengajuan_id']); ?> (<?php echo htmlspecialchars($data['nomor_pengajuan'] ? $data['nomor_pengajuan'] : 'N/A'); ?>)</td>
                            <td><?php echo htmlspecialchars($data['file_name']); ?></td>
                            <td><?php echo htmlspecialchars($data['file_path']); ?></td>
                            <td><?php echo htmlspecialchars($data['file_type']); ?></td>
                            <td><?php echo htmlspecialchars($data['uploaded_at']); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lampiran surat ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada data lampiran surat yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
