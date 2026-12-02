<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include 'koneksi.php';

if (!isset($_SESSION['borrow_cart']) || !is_array($_SESSION['borrow_cart'])) {
    $_SESSION['borrow_cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    $borrowed = (int) ($_POST['borrowed'] ?? 0);

    if ($bookId <= 0 || $borrowed <= 0) {
        $_SESSION['borrow_message'] = 'Pilih buku dan jumlah peminjaman yang valid.';
        $_SESSION['borrow_message_type'] = 'danger';
    } else {
        $stmt = $con->prepare("SELECT id, judul, kategori, stok, kode_buku FROM buku WHERE id = ?");
        $stmt->bind_param("i", $bookId);
        $stmt->execute();
        $book = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $alreadyInCart = (int) ($_SESSION['borrow_cart'][$bookId]['jumlah'] ?? 0);
        if (!$book) {
            $_SESSION['borrow_message'] = 'Buku tidak ditemukan.';
            $_SESSION['borrow_message_type'] = 'danger';
        } elseif ($alreadyInCart + $borrowed > (int) $book['stok']) {
            $_SESSION['borrow_message'] = 'Jumlah peminjaman melebihi stok tersedia.';
            $_SESSION['borrow_message_type'] = 'danger';
        } else {
            $_SESSION['borrow_cart'][$bookId] = [
                'id' => (int) $book['id'],
                'judul' => $book['judul'],
                'kategori' => $book['kategori'],
                'jumlah' => $alreadyInCart + $borrowed
            ];
            $_SESSION['borrow_message'] = 'Buku ditambahkan ke daftar peminjaman.';
            $_SESSION['borrow_message_type'] = 'success';
        }
    }

    header("Location: index.php?page=peminjaman&tambah-peminjaman");
    exit();
}

if (isset($_POST['remove_from_cart'])) {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    unset($_SESSION['borrow_cart'][$bookId]);
    header("Location: index.php?page=peminjaman&tambah-peminjaman");
    exit();
}

if (isset($_POST['clear_cart'])) {
    $_SESSION['borrow_cart'] = [];
    header("Location: index.php?page=peminjaman&tambah-peminjaman");
    exit();
}

if (isset($_POST['save_borrow'])) {
    $borrowerName = trim($_POST['borrower_name'] ?? '');
    $programStudy = trim($_POST['program_study'] ?? '');
    $borrowerClass = trim($_POST['borrower_class'] ?? '');
    $borrowerNrp = trim($_POST['borrower_nrp'] ?? '');
    $borrowDate = trim($_POST['borrow_date'] ?? '');
    $returnDate = trim($_POST['return_date'] ?? '');

    if (empty($_SESSION['borrow_cart'])) {
        $_SESSION['borrow_message'] = 'Tambahkan minimal satu buku ke daftar peminjaman.';
        $_SESSION['borrow_message_type'] = 'danger';
    } elseif (
        $borrowerName === '' || $programStudy === '' || $borrowerClass === '' ||
        $borrowerNrp === '' || $borrowDate === '' || $returnDate === ''
    ) {
        $_SESSION['borrow_message'] = 'Lengkapi seluruh data peminjaman.';
        $_SESSION['borrow_message_type'] = 'danger';
    } elseif ($returnDate < $borrowDate) {
        $_SESSION['borrow_message'] = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
        $_SESSION['borrow_message_type'] = 'danger';
    } else {
        $con->begin_transaction();

        try {
            $insert = $con->prepare(
                "INSERT INTO peminjaman
                (nama_peminjam, program_studi, kelas, nrp, buku_id, judul_buku, jumlah, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'dipinjam')"
            );
            $updateStock = $con->prepare("UPDATE buku SET stok = stok - ? WHERE id = ? AND stok >= ?");

            foreach ($_SESSION['borrow_cart'] as $item) {
                $bookId = (int) $item['id'];
                $quantity = (int) $item['jumlah'];

                $select = $con->prepare("SELECT judul FROM buku WHERE id = ? FOR UPDATE");
                $select->bind_param("i", $bookId);
                $select->execute();
                $book = $select->get_result()->fetch_assoc();
                $select->close();

                if (!$book) {
                    throw new RuntimeException('Satu atau lebih buku tidak ditemukan.');
                }

                $updateStock->bind_param("iii", $quantity, $bookId, $quantity);
                if (!$updateStock->execute() || $updateStock->affected_rows !== 1) {
                    throw new RuntimeException('Stok buku tidak mencukupi atau telah berubah.');
                }

                $insert->bind_param(
                    "ssssisiss",
                    $borrowerName,
                    $programStudy,
                    $borrowerClass,
                    $borrowerNrp,
                    $bookId,
                    $book['judul'],
                    $quantity,
                    $borrowDate,
                    $returnDate
                );
                if (!$insert->execute()) {
                    throw new RuntimeException('Gagal menyimpan data peminjaman.');
                }
            }

            $insert->close();
            $updateStock->close();
            $con->commit();

            $_SESSION['borrow_cart'] = [];
            $_SESSION['borrow_message'] = 'Semua data peminjaman berhasil disimpan.';
            $_SESSION['borrow_message_type'] = 'success';
        } catch (Throwable $error) {
            $con->rollback();
            $_SESSION['borrow_message'] = $error instanceof RuntimeException
                ? $error->getMessage()
                : 'Gagal menyimpan data peminjaman.';
            $_SESSION['borrow_message_type'] = 'danger';
        }
    }

    header("Location: index.php?page=peminjaman");
    exit();
}

if (isset($_POST['delete_borrow'])) {
    $borrowId = (int) ($_POST['borrow_id'] ?? 0);

    if ($borrowId > 0) {
        $con->begin_transaction();
        try {
            $stmt = $con->prepare("SELECT buku_id, jumlah, status FROM peminjaman WHERE id = ? FOR UPDATE");
            $stmt->bind_param("i", $borrowId);
            $stmt->execute();
            $borrow = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$borrow) {
                throw new RuntimeException('Data peminjaman tidak ditemukan.');
            }

            $stmt = $con->prepare("DELETE FROM peminjaman WHERE id = ?");
            $stmt->bind_param("i", $borrowId);
            $stmt->execute();
            $stmt->close();

            if ($borrow['status'] === 'dipinjam') {
                $stmt = $con->prepare("UPDATE buku SET stok = stok + ? WHERE id = ?");
                $stmt->bind_param("ii", $borrow['jumlah'], $borrow['buku_id']);
                $stmt->execute();
                $stmt->close();
            }

            $con->commit();
            $_SESSION['borrow_message'] = 'Data peminjaman berhasil dihapus.';
            $_SESSION['borrow_message_type'] = 'success';
        } catch (Throwable $error) {
            $con->rollback();
            $_SESSION['borrow_message'] = 'Gagal menghapus data peminjaman.';
            $_SESSION['borrow_message_type'] = 'danger';
        }
    }

    header("Location: index.php?page=peminjaman");
    exit();
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $searchValue = '%' . $search . '%';
    $stmt = $con->prepare(
        "SELECT id, nama_peminjam, program_studi, kelas, nrp, buku_id, judul_buku,
        jumlah, tanggal_pinjam, tanggal_kembali, status
         FROM peminjaman WHERE nama_peminjam LIKE ?
            OR program_studi LIKE ?
            OR kelas LIKE ?
            OR nrp LIKE ?
         ORDER BY tanggal_pinjam DESC, id DESC"
    );
    $stmt->bind_param("ssss", $searchValue, $searchValue, $searchValue, $searchValue);
    $stmt->execute();
    $borrowResult = $stmt->get_result();
    $stmt->close();
} else {
    $books = $con->query(
        "SELECT * FROM peminjaman GROUP BY nama_peminjam ORDER BY nama_peminjam DESC"
    );
    $borrowResult = $con->query(
        "SELECT id, nama_peminjam, program_studi, kelas, nrp, buku_id, judul_buku,
                jumlah, tanggal_pinjam, tanggal_kembali, status
         FROM peminjaman
         ORDER BY tanggal_pinjam DESC, id DESC"
    );
}
$bookResult = $con->query("SELECT id, judul, kategori, stok, kode_buku FROM buku WHERE stok > 0 ORDER BY judul ASC");
?>

<?php if (isset($_GET['tambah-peminjaman'])): ?>
    <h4 class="mb-3">Tambah Peminjaman Buku</h4>

    <a class="btn btn-primary mb-3 w-auto text-nowrap align-self-start" href="index.php?page=peminjaman">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <?php if (isset($_SESSION['borrow_message'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['borrow_message_type'] ?? 'success') ?> alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['borrow_message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['borrow_message'], $_SESSION['borrow_message_type']); ?>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-6">
            <form method="post">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Tambah Buku ke Daftar</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="borrow_book">Nama Buku</label>
                                <select name="book_id" id="borrow_book" class="form-select" required>
                                    <option value="">Pilih Buku</option>
                                    <?php if ($bookResult): ?>
                                        <?php while ($book = $bookResult->fetch_assoc()):
                                            $cartQuantity = (int) ($_SESSION['borrow_cart'][$book['id']]['jumlah'] ?? 0);
                                            $availableStock = (int) $book['stok'] - $cartQuantity;
                                            if ($availableStock <= 0) continue;
                                        ?>
                                            <option value="<?= (int) $book['id'] ?>"
                                                data-category="<?= htmlspecialchars($book['kategori']) ?>"
                                                data-code="<?= htmlspecialchars($book['kode_buku']) ?>"
                                                data-stock="<?= $availableStock ?>">
                                                <?= htmlspecialchars($book['judul']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrow_code">Kode Buku</label>
                                <input type="text" id="borrow_code" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrow_category">Kategori</label>
                                <input type="text" id="borrow_category" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrow_stock">Stok Tersedia</label>
                                <input type="number" id="borrow_stock" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrow_amount">Jumlah Pinjam</label>
                                <input type="number" name="borrowed" id="borrow_amount" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">
                                    <i class="bi bi-plus-lg"></i> Tambahkan Buku
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-6">
            <form method="post">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Data Peminjam</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="borrower_name">Nama Peminjam</label>
                                <input type="text" name="borrower_name" id="borrower_name" class="form-control" maxlength="200" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="program_study">Program Studi</label>
                                <select name="program_study" id="program_study" class="form-select" required>
                                    <option value="">Pilih Program Studi</option>
                                    <option value="Teknik Elektro">Teknik Elektro</option>
                                    <option value="Teknik Elektro Industri">Teknik Elektro Industri</option>
                                    <option value="Teknik Telekomunikasi">Teknik Telekomunikasi</option>
                                    <option value="Teknologi Rekayasa Internet">Teknologi Rekayasa Internet</option>
                                    <option value="Teknik Rekayasa Keselamatan Kerja">Teknik Rekayasa Keselamatan Kerja</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrower_class">Kelas</label>
                                <input type="text" name="borrower_class" id="borrower_class" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrower_nrp">NRP</label>
                                <input type="text" name="borrower_nrp" id="borrower_nrp" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="borrow_date">Tanggal Pinjam</label>
                                <input type="date" name="borrow_date" id="borrow_date" class="form-control"
                                    value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="return_date">Tanggal Kembali</label>
                                <input type="date" name="return_date" id="return_date" class="form-control"
                                    value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light d-flex justify-content-between">
                        <button type="submit" name="clear_cart" class="btn btn-secondary"
                            onclick="return confirm('Kosongkan daftar buku?');">
                            Kosongkan
                        </button>
                        <button type="submit" name="save_borrow" class="btn btn-primary"
                            onclick="return confirm('Simpan semua buku ke peminjaman?');">
                            <i class="bi bi-save"></i> Simpan Peminjaman
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-card-custom mt-3">
        <div class="table-header-control">
            <strong>Daftar Buku yang Akan Dipinjam</strong>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Buku</th>
                        <th>Kategori</th>
                        <th>Jumlah Pinjam</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($_SESSION['borrow_cart'])): ?>
                        <?php $number = 1; ?>
                        <?php foreach ($_SESSION['borrow_cart'] as $item): ?>
                            <tr>
                                <td><?= $number++ ?></td>
                                <td><?= htmlspecialchars($item['judul']) ?></td>
                                <td><?= htmlspecialchars($item['kategori']) ?></td>
                                <td><?= (int) $item['jumlah'] ?></td>
                                <td class="text-center">
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="book_id" value="<?= (int) $item['id'] ?>">
                                        <button type="submit" name="remove_from_cart" class="table-btn-action delete" title="Hapus dari daftar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada buku dalam daftar peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Peminjaman</h4>
        <button type="button" class="btn btn-sm btn-primary" href="index.php?page=peminjaman&tambah-peminjaman">
            <i class="bi bi-plus-lg"></i> Tambah Peminjaman
        </button>
    </div>
    <div class="card shadow-sm p-3 mb-3">
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="peminjaman">
            <div class="row g-2">
                <div class="col-md-10">
                    <input type="text" class="form-control" name="search"
                        placeholder="Cari data peminjaman berdasarkan nama, program studi, kelas, atau NRP"
                        value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="index.php?page=peminjaman" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <strong>Daftar Buku yang Sedang Dipinjam</strong>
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
                    <?php if ($borrowResult && $borrowResult->num_rows > 0): ?>
                        <?php $number = 1; ?>
                        <?php while ($borrow = $borrowResult->fetch_assoc()):
                            $statusClass = $borrow['status'] === 'dipinjam' ? 'warning' : 'success';
                        ?>
                            <tr>
                                <td><?= $number++ ?></td>
                                <td><?= htmlspecialchars($borrow['nama_peminjam']) ?></td>
                                <td><?= htmlspecialchars($borrow['nrp']) ?></td>
                                <td><?= htmlspecialchars($borrow['judul_buku']) ?></td>
                                <td><?= (int) $borrow['jumlah'] ?></td>
                                <td><?= htmlspecialchars($borrow['tanggal_pinjam']) ?></td>
                                <td><?= htmlspecialchars($borrow['tanggal_kembali']) ?></td>
                                <td><span class="badge bg-warning <?= $statusClass ?>"><?= htmlspecialchars(ucfirst($borrow['status'])) ?></span></td>
                                <td>
                                    <button type="button" class="table-btn-action delete"
                                        title="Hapus data peminjaman"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBorrowModal"
                                        data-id="<?= (int) $borrow['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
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

    <div class="modal fade" id="deleteBorrowModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <form method="post">
                    <input type="hidden" name="borrow_id" id="delete_borrow_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Hapus Peminjaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">Hapus data peminjaman ini?</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="delete_borrow" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookSelect = document.getElementById('borrow_book');
        const codeInput = document.getElementById('borrow_code');
        const categoryInput = document.getElementById('borrow_category');
        const stockInput = document.getElementById('borrow_stock');
        const amountInput = document.getElementById('borrow_amount');
        const borrowDate = document.getElementById('borrow_date');
        const returnDate = document.getElementById('return_date');

        function updateBookInfo() {
            const option = bookSelect.options[bookSelect.selectedIndex];
            const stock = option && option.value ? Number(option.dataset.stock || 0) : 0;
            categoryInput.value = option && option.value ? (option.dataset.category || '') : '';
            codeInput.value = option && option.value ? (option.dataset.code || '') : '';
            stockInput.value = option && option.value ? String(stock) : '';
            amountInput.max = option && option.value ? String(stock) : '';
            if (stock === 0) {
                amountInput.value = '0';
            } else if (Number(amountInput.value) > stock) {
                amountInput.value = String(stock);
            }
        }

        bookSelect.addEventListener('change', updateBookInfo);
        borrowDate.addEventListener('change', function() {
            if (borrowDate.value) {
                const date = new Date(borrowDate.value + 'T00:00:00');
                date.setDate(date.getDate() + 7);
                returnDate.value = date.toISOString().slice(0, 10);
                returnDate.min = borrowDate.value;
            }
        });

        const deleteModal = document.getElementById('deleteBorrowModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                document.getElementById('delete_borrow_id').value = event.relatedTarget.dataset.id;
            });
        }

        updateBookInfo();
    });
</script>