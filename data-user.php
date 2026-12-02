<?php
include 'koneksi.php';
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $searchValue = '%' . $search . '%';
    $stmt = $con->prepare(
        "SELECT *
         FROM peminjaman
         WHERE nama_peminjam LIKE ?
            OR program_studi LIKE ?
            OR kelas LIKE ?
            OR nrp LIKE ?
         ORDER BY tanggal_pinjam DESC"
    );
    $stmt->bind_param("ssss", $searchValue, $searchValue, $searchValue, $searchValue);
    $stmt->execute();
    $books = $stmt->get_result();
    $stmt->close();
} else {
    $books = $con->query("SELECT * FROM peminjaman GROUP BY nama_peminjam ORDER BY nama_peminjam DESC"
    );
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data User</h4>
</div>
<div class="card shadow-sm p-3 mb-3">
    <form method="get" action="index.php">
        <input type="hidden" name="page" value="data-user">
        <div class="row g-2">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search"
                    placeholder="Cari user berdasarkan nama, program studi, kelas, atau NRP"
                    value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search"></i>
                </button>
                <a href="index.php?page=data-user" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Kelas</th>
                    <th>NRP</th>
                    <th>Total Pinjam</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($books && $books->num_rows > 0): ?>
                    <?php $number = 1; ?>
                    <?php while ($book = $books->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $number++ ?></td>
                            <td><?= htmlspecialchars($book['nama_peminjam']) ?></td>
                            <td><?= htmlspecialchars($book['program_studi']) ?></td>
                            <td><?= htmlspecialchars($book['kelas']) ?></td>
                            <td><?= htmlspecialchars($book['nrp']) ?></td>
                            <td><?= (int) $book['jumlah'] ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="table-btn-action delete"
                                        title="Hapus buku"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBookModal"
                                        data-id="<?= (int) $book['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>