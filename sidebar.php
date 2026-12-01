<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="index.html" class="sidebar-brand">
        <i class="bi bi-book"></i>
        <span>SISTEM PERPUS</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="index.php?page=dashboard" aria-current="page" class="sidebar-menu-link 
                    <?php
                    $activePage = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
                    if ($activePage === 'dashboard') {
                        echo "active";
                    }
                    ?>">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="index.php?page=data-user" aria-current="page" class="sidebar-menu-link 
                    <?php if (isset($_GET['page'])) {
                        if (htmlspecialchars($_GET['page']) == 'data-user') {
                            echo "active";
                        }
                    } ?>">
                        <i class="bi bi-people-fill"></i>
                        <span>Data User</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="index.php?page=data-buku" aria-current="page" class="sidebar-menu-link 
                    <?php if (isset($_GET['page'])) {
                        if (htmlspecialchars($_GET['page']) == 'data-buku') {
                            echo "active";
                        }
                    } ?>">
                        <i class="bi bi-bookshelf"></i>
                        <span>Data Buku</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="index.php?page=peminjaman" aria-current="page" class="sidebar-menu-link 
                    <?php if (isset($_GET['page'])) {
                        if (htmlspecialchars($_GET['page']) == 'peminjaman') {
                            echo "active";
                        }
                    } ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="index.php?page=pengembalian" aria-current="page" class="sidebar-menu-link 
                    <?php if (isset($_GET['page'])) {
                        if (htmlspecialchars($_GET['page']) == 'pengembalian') {
                            echo "active";
                        }
                    } ?>">
                        <i class="bi bi-box-arrow-down-right"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="index.php?page=laporan-peminjaman" aria-current="page" class="sidebar-menu-link 
                    <?php if (isset($_GET['page'])) {
                        if (htmlspecialchars($_GET['page']) == 'laporan-peminjaman') {
                            echo "active";
                        }
                    } ?>">
                        <i class="bi bi-journal-text"></i>
                        <span>Laporan Peminjaman</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-profile">
        <a class="nav-link" href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span class="mx-2">Logout</span>
        </a>
    </div>

</div>