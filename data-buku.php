<?php
include 'koneksi.php';
function redirectBookPage()
{
    header("Location: index.php?page=data-buku");
    exit();
}

if (isset($_POST['add_book'])) {
    $code = strtoupper(trim($_POST['book_code'] ?? ''));
    $title = trim($_POST['book_title'] ?? '');
    $author = trim($_POST['book_author'] ?? '');
    $category = trim($_POST['book_category'] ?? '');
    $year = (int) ($_POST['book_year'] ?? 0);
    $stock = (int) ($_POST['book_stock'] ?? 0);

    if ($code === '' || $title === '' || $author === '' || $category === '' || $stock < 0) {
        $_SESSION['book_message'] = 'Semua data buku wajib diisi dengan benar.';
        $_SESSION['book_message_type'] = 'danger';
    } else {
        $stmt = $con->prepare(
            "INSERT INTO buku (kode_buku, judul, penulis, kategori, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssii", $code, $title, $author, $category, $year, $stock);

        if ($stmt->execute()) {
            $_SESSION['book_message'] = 'Buku berhasil ditambahkan.';
            $_SESSION['book_message_type'] = 'success';
        } else {
            $_SESSION['book_message'] = 'Gagal menambahkan buku.';
            $_SESSION['book_message_type'] = 'danger';
        }
        $stmt->close();
    }

    redirectBookPage();
}

if (isset($_POST['update_book'])) {
    $id = (int) ($_POST['book_id'] ?? 0);
    $code = strtoupper(trim($_POST['book_code'] ?? ''));
    $title = trim($_POST['book_title'] ?? '');
    $author = trim($_POST['book_author'] ?? '');
    $category = trim($_POST['book_category'] ?? '');
    $year = (int) ($_POST['book_year'] ?? 0);
    $stock = (int) ($_POST['book_stock'] ?? 0);

    if ($id <= 0 || $code === '' || $title === '' || $author === '' || $category === '' || $stock < 0) {
        $_SESSION['book_message'] = 'Perubahan buku tidak valid.';
        $_SESSION['book_message_type'] = 'danger';
    } else {
        $stmt = $con->prepare(
            "UPDATE buku SET kode_buku = ?, judul = ?, penulis = ?, kategori = ?, tahun_terbit = ?, stok = ? WHERE id = ?"
        );
        $stmt->bind_param("ssssiii", $code, $title, $author, $category, $year, $stock, $id);

        if ($stmt->execute()) {
            $_SESSION['book_message'] = 'Buku berhasil diperbarui.';
            $_SESSION['book_message_type'] = 'success';
        } else {
            $_SESSION['book_message'] = 'Gagal memperbarui buku.';
            $_SESSION['book_message_type'] = 'danger';
        }
        $stmt->close();
    }

    redirectBookPage();
}

if (isset($_POST['delete_book'])) {
    $id = (int) ($_POST['book_id'] ?? 0);

    if ($id > 0) {
        $stmt = $con->prepare("DELETE FROM buku WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['book_message'] = 'Buku berhasil dihapus.';
            $_SESSION['book_message_type'] = 'success';
        } else {
            $_SESSION['book_message'] = 'Gagal menghapus buku.';
            $_SESSION['book_message_type'] = 'danger';
        }
        $stmt->close();
    }

    redirectBookPage();
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $searchValue = '%' . $search . '%';
    $stmt = $con->prepare(
        "SELECT id, kode_buku, judul, penulis, kategori, tahun_terbit, stok
         FROM buku
         WHERE kode_buku LIKE ? OR judul LIKE ? OR penulis LIKE ? OR kategori LIKE ?
         ORDER BY judul ASC"
    );
    $stmt->bind_param("ssss", $searchValue, $searchValue, $searchValue, $searchValue);
    $stmt->execute();
    $books = $stmt->get_result();
    $stmt->close();
} else {
    $books = $con->query(
        "SELECT id, kode_buku, judul, penulis, kategori, tahun_terbit, stok
         FROM buku
         ORDER BY judul ASC"
    );
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Buku</h4>
    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </button>
</div>

<?php if (isset($_SESSION['book_message'])): ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['book_message_type'] ?? 'success') ?> alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['book_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
    unset($_SESSION['book_message']);
    unset($_SESSION['book_message_type']);
    ?>
<?php endif; ?>

<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="add_code">Kode Buku</label>
                            <input type="text" name="book_code" id="add_code" class="form-control"
                                maxlength="50" placeholder="Contoh: BK-001" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="add_title">Judul Buku</label>
                            <input type="text" name="book_title" id="add_title" class="form-control" maxlength="200" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="add_author">Penulis</label>
                            <input type="text" name="book_author" id="add_author" class="form-control" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="add_category">Kategori</label>
                            <input type="text" name="book_category" id="add_category" class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="add_year">Tahun Terbit</label>
                            <input type="number" name="book_year" id="add_year" class="form-control" min="1000" max="2100" value="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="add_stock">Stok</label>
                            <input type="number" name="book_stock" id="add_stock" class="form-control" min="0" value="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_book" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <input type="hidden" name="book_id" id="edit_book_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="edit_code">Kode Buku</label>
                            <input type="text" name="book_code" id="edit_code" class="form-control"
                                maxlength="50" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_title">Judul Buku</label>
                            <input type="text" name="book_title" id="edit_title" class="form-control" maxlength="200" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="edit_author">Penulis</label>
                            <input type="text" name="book_author" id="edit_author" class="form-control" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="edit_category">Kategori</label>
                            <input type="text" name="book_category" id="edit_category" class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="edit_year">Tahun Terbit</label>
                            <input type="number" name="book_year" id="edit_year" class="form-control" min="1000" max="2100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="edit_stock">Stok</label>
                            <input type="number" name="book_stock" id="edit_stock" class="form-control" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_book" class="btn btn-primary">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="book_id" id="delete_book_id">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Hapus buku <strong id="delete_book_title"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_book" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm p-3 mb-3">
    <form method="get" action="index.php">
        <input type="hidden" name="page" value="data-buku">
        <div class="row g-2">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search"
                    placeholder="Cari kode, judul, penulis, atau kategori..."
                    value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search"></i>
                </button>
                <a href="index.php?page=data-buku" class="btn btn-secondary">Reset</a>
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
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($books && $books->num_rows > 0): ?>
                    <?php $number = 1; ?>
                    <?php while ($book = $books->fetch_assoc()):
                        $code = htmlspecialchars($book['kode_buku']);
                        $title = htmlspecialchars($book['judul']);
                        $author = htmlspecialchars($book['penulis']);
                        $category = htmlspecialchars($book['kategori']);
                    ?>
                        <tr>
                            <td><?= $number++ ?></td>
                            <td><strong><?= $code ?></strong></td>
                            <td><?= $title ?></td>
                            <td><?= $author ?></td>
                            <td><?= $category ?></td>
                            <td><?= (int) $book['tahun_terbit'] ?></td>
                            <td><?= (int) $book['stok'] ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="table-btn-action"
                                        title="Edit buku"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editBookModal"
                                        data-id="<?= (int) $book['id'] ?>"
                                        data-code="<?= $code ?>"
                                        data-title="<?= $title ?>"
                                        data-author="<?= $author ?>"
                                        data-category="<?= $category ?>"
                                        data-year="<?= (int) $book['tahun_terbit'] ?>"
                                        data-stock="<?= (int) $book['stok'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="table-btn-action delete"
                                        title="Hapus buku"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBookModal"
                                        data-id="<?= (int) $book['id'] ?>"
                                        data-title="<?= $title ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editBookModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('edit_book_id').value = button.dataset.id;
        document.getElementById('edit_code').value = button.dataset.code;
        document.getElementById('edit_title').value = button.dataset.title;
        document.getElementById('edit_author').value = button.dataset.author;
        document.getElementById('edit_category').value = button.dataset.category;
        document.getElementById('edit_year').value = button.dataset.year;
        document.getElementById('edit_stock').value = button.dataset.stock;
    });

    const deleteModal = document.getElementById('deleteBookModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('delete_book_id').value = button.dataset.id;
        document.getElementById('delete_book_title').textContent = button.dataset.title;
    });
});
</script>
