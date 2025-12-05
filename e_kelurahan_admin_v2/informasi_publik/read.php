<?php
// e_kelurahan_admin_v2/informasi_publik/read.php

$pageTitle = "Manajemen Informasi Publik";
require_once __DIR__ . '/../includes/header.php';

// Ambil semua data informasi publik dan gabungkan dengan nama author (user)
$sql = "SELECT ip.*, u.nama_lengkap AS author_nama FROM informasi_publik ip LEFT JOIN users u ON ip.author_id = u.id ORDER BY ip.tanggal_publikasi DESC";
$result = $conn->query($sql);
$informasi_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $informasi_data[] = $row;
    }
}
?>

<section>
    <div class="section-title">
        <h2>Daftar Informasi Publik</h2>
    </div>

    <a href="create.php" class="btn btn-add">Tambah Informasi Publik Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Ringkasan</th>
                    <th>Konten Lengkap</th>
                    <th>Tanggal Publikasi</th>
                    <th>Author</th>
                    <th>Views</th>
                    <th>Dibuat Pada</th>
                    <th>Diperbarui Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($informasi_data)): ?>
                    <?php foreach ($informasi_data as $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['id']); ?></td>
                            <td><?php echo htmlspecialchars($data['judul']); ?></td>
                            <td><?php echo htmlspecialchars($data['kategori']); ?></td>
                            <td><?php echo htmlspecialchars(substr($data['ringkasan'], 0, 50)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars(substr($data['konten_lengkap'], 0, 50)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_publikasi']); ?></td>
                            <td><?php echo htmlspecialchars($data['author_nama'] ? $data['author_nama'] : 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($data['views_count']); ?></td>
                            <td><?php echo htmlspecialchars($data['created_at']); ?></td>
                            <td><?php echo htmlspecialchars($data['updated_at']); ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus informasi publik ini?');">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11">Tidak ada data informasi publik yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
    