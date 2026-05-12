<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('metode_pembayaran');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = sanitize($_POST['nama_metode']);
    $tipe   = sanitize($_POST['tipe_metode']);
    $status = sanitize($_POST['status']);

    mysqli_query(
        $connection,
        "INSERT INTO metode_pembayaran (nama_metode, tipe_metode, status)
         VALUES ('$nama', '$tipe', '$status')"
    );

    header("Location: index.php");
    exit;
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="index.php">Metode Pembayaran</a></li>
    <li class="breadcrumb-item active">Tambah</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card shadow border-0">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bx bx-credit-card"></i> Tambah Metode Pembayaran
        </h5>
      </div>

      <div class="card-body">

        <div class="alert alert-info">
          <i class="bx bx-info-circle"></i>
          Metode pembayaran akan digunakan pada transaksi penjualan.
        </div>

        <form method="post">

          <!-- TIPE METODE -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Tipe Metode</label>
            <select name="tipe_metode" class="form-select" required>
              <option value="">-- Pilih Tipe --</option>
              <option value="Tunai">Tunai</option>
              <option value="Transfer">Transfer Bank</option>
              <option value="Digital">Digital / E-Wallet</option>
            </select>
          </div>

          <!-- NAMA METODE -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Metode Pembayaran</label>
            <input
              type="text"
              name="nama_metode"
              class="form-control"
              placeholder="Contoh: Cash, BCA Transfer, QRIS Dana"
              required
            >
          </div>

          <!-- STATUS -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="Aktif">Aktif</option>
              <option value="Nonaktif">Nonaktif</option>
            </select>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-secondary">
              <i class="bx bx-arrow-back"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-save"></i> Simpan
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>
</div>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
