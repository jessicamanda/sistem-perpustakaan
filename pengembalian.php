<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include 'koneksi.php';

if (isset($_GET['pengembalian'])) {
    $borrowId = (int) $_GET['pengembalian'];

    if ($borrowId > 0) {
        $con->begin_transaction();
        try {
            $stmt = $con->prepare(
                "SELECT id, buku_id, jumlah, status
                 FROM peminjaman
                 WHERE id = ? FOR UPDATE"
            );
            $stmt->bind_param("i", $borrowId);
            $stmt->execute();
            $borrow = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$borrow) {
                throw new RuntimeException('Data peminjaman tidak ditemukan.');
            }

            if ($borrow['status'] === 'dikembalikan') {
                throw new RuntimeException('Buku sudah dikembalikan sebelumnya.');
            }

            $stmt = $con->prepare(
                "UPDATE peminjaman
                 SET status = 'dikembalikan'
                 WHERE id = ?"
            );
            $stmt->bind_param("i", $borrowId);
            $stmt->execute();
            $stmt->close();

            $stmt = $con->prepare("UPDATE buku SET stok = stok + ? WHERE id = ?");
            $stmt->bind_param("ii", $borrow['jumlah'], $borrow['buku_id']);
            $stmt->execute();
            $stmt->close();

            $con->commit();
            $_SESSION['return_message'] = 'Buku berhasil dikembalikan.';
            $_SESSION['return_message_type'] = 'success';
        } catch (Throwable $error) {
            $con->rollback();
            $_SESSION['return_message'] = 'Gagal mengembalikan buku.';
            $_SESSION['return_message_type'] = 'danger';
        }
    }

    header("Location: index.php?page=pengembalian");
    exit();
}

$returnResult = $con->query(
    "SELECT id, nama_peminjam, nrp, judul_buku, jumlah,
            tanggal_pinjam, tanggal_kembali, status
     FROM peminjaman
     ORDER BY tanggal_pinjam DESC, id DESC"
);
?>

<h4 class="mb-3">Pengembalian Buku</h4>

<?php if (isset($_SESSION['return_message'])): ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['return_message_type'] ?? 'success') ?> alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['return_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['return_message'], $_SESSION['return_message_type']); ?>
<?php endif; ?>

<div class="table-card-custom">
    <div class="table-header-control">
        <strong>Daftar Peminjaman dan Pengembalian</strong>
    </div>
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>NRP</th>
                    <th>Nama Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($returnResult && $returnResult->num_rows > 0): ?>
                    <?php $number = 1; ?>
                    <?php while ($borrow = $returnResult->fetch_assoc()):
                        $isBorrowed = $borrow['status'] === 'dipinjam';
                    ?>
                        <tr>
                            <td><?= $number++ ?></td>
                            <td><?= htmlspecialchars($borrow['nama_peminjam']) ?></td>
                            <td><?= htmlspecialchars($borrow['nrp']) ?></td>
                            <td><?= htmlspecialchars($borrow['judul_buku']) ?></td>
                            <td><?= (int) $borrow['jumlah'] ?></td>
                            <td><?= htmlspecialchars($borrow['tanggal_pinjam']) ?></td>
                            <td><?= htmlspecialchars($borrow['tanggal_kembali']) ?></td>
                            <td>
                                <span class="badge <?= $isBorrowed ? 'bg-warning text-dark' : 'bg-success' ?>">
                                    <?= htmlspecialchars(ucfirst($borrow['status'])) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($isBorrowed): ?>
                                    <a href="index.php?page=pengembalian&pengembalian=<?= (int) $borrow['id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Proses pengembalian"
                                        onclick="return confirm('Kembalikan buku ini?');">
                                        <i class="bi bi-check"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">Belum ada data peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>