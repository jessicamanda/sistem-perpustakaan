<?php session_start();
include('koneksi.php');
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $appname; ?></title>

  <!-- SEO Optimization -->
  <meta name="description" content="Spark Admin - Premium Bootstrap 5 Admin Dashboard Template">
  <meta name="author" content="Spark Admin Team">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/favicon.ico">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="assets/libs/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/libs/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/libs/apexcharts/apexcharts.css">
  <link rel="stylesheet" href="assets/libs/flatpickr/flatpickr.min.css">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<style>
  .btn-primary {
    background-color: var(--brand-lime);
    border-color: var(--brand-lime);
  }
  .btn-primary:hover {
    background-color: #536719;
    color: white;
    text-decoration: none;
    border-color: #536719;
  }
</style>
<body>
  <?php include('sidebar.php') ?>

  <div class="main-wrapper">

    <?php
    $allowedPages = [
      'dashboard',
      'data-user',
      'data-buku',
      'peminjaman',
      'pengembalian',
      'laporan-peminjaman'
    ];

    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

    if (is_string($page) && in_array($page, $allowedPages, true)) {
      include __DIR__ . '/' . $page . '.php';
    } else {
      include __DIR__ . '/dashboard.php';
    }
    ?>

    <!-- START: Footer Component -->
    <footer class="footer-custom">
      <span class="footer-copy">&copy; 2026 By Kelompok 3</span>
  </div>
  </footer>
  <!-- END: Footer Component -->

  </div>

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
  <script src="assets/libs/flatpickr/flatpickr.min.js"></script>

  <!-- Local dashboard interactions controller -->
  <script src="assets/js/dashboard.js"></script>
</body>

</html>