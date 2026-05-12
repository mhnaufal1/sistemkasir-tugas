<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();

require_once '../lib/auth.php';
require_once '../lib/functions.php';
require_once '../config/database.php';

requireAuth();
if (getUserRole() !== 'admin') {
    redirect('../login.php');
}

/* ===============================
   DATA DASHBOARD (REAL)
================================ */

// Master Data
$totalBarang = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM barang")
)[0];

$totalKategori = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM kategori")
)[0];

$totalSupplier = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM supplier")
)[0];

$totalPelanggan = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM pelanggan")
)[0];

$totalUser = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM users")
)[0];

// Transaksi
$totalTransaksi = mysqli_fetch_row(
    mysqli_query($connection, "SELECT COUNT(*) FROM transaksi")
)[0];

$totalPendapatan = mysqli_fetch_row(
    mysqli_query($connection, "SELECT IFNULL(SUM(total),0) FROM transaksi")
)[0];

// Transaksi hari ini
$today = date('Y-m-d');
$transaksiHariIni = mysqli_fetch_row(
    mysqli_query(
        $connection,
        "SELECT COUNT(*) FROM transaksi WHERE DATE(tanggal)='$today'"
    )
)[0];
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2 class="mb-4">Dashboard Admin</h2>

<!-- STATISTIK UTAMA -->
<div class="row g-3 mb-4">

  <div class="col-md-3">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Total Barang</div>
        <div class="stat-value"><?= $totalBarang ?></div>
        <i class="bi bi-box-seam stat-icon text-primary"></i>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Kategori</div>
        <div class="stat-value"><?= $totalKategori ?></div>
        <i class="bi bi-tags stat-icon text-info"></i>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Supplier</div>
        <div class="stat-value"><?= $totalSupplier ?></div>
        <i class="bi bi-truck stat-icon text-success"></i>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Pelanggan</div>
        <div class="stat-value"><?= $totalPelanggan ?></div>
        <i class="bi bi-person-badge stat-icon text-warning"></i>
      </div>
    </div>
  </div>

</div>

<div class="row g-3 mb-4">

  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Total Users</div>
        <div class="stat-value"><?= $totalUser ?></div>
        <i class="bi bi-people stat-icon text-secondary"></i>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Total Transaksi</div>
        <div class="stat-value"><?= $totalTransaksi ?></div>
        <i class="bi bi-receipt stat-icon text-primary"></i>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="stat-title">Pendapatan</div>
        <div class="stat-value">
          Rp<?= number_format($totalPendapatan,0,',','.') ?>
        </div>
        <i class="bi bi-cash-stack stat-icon text-success"></i>
      </div>
    </div>
  </div>

</div>

<!-- INFO TAMBAHAN -->
<div class="card">
  <div class="card-body">
    <h5 class="mb-2">Transaksi Hari Ini</h5>
    <p class="fs-4 fw-bold">
      <?= $transaksiHariIni ?> Transaksi
    </p>
    <p class="text-muted mb-0">
      Data ini diambil langsung dari tabel transaksi.
    </p>
  </div>
</div>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
        