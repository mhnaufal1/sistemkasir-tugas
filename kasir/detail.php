<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('kasir');
require_once '../config/database.php';

$id = (int) $_GET['id'];

/* Ambil data MASTER transaksi */
$trx = mysqli_fetch_assoc(mysqli_query($connection, "
    SELECT t.*, m.nama_metode, u.username, p.nama_pelanggan
    FROM transaksi t
    JOIN metode_pembayaran m ON t.id_metode = m.id_metode
    JOIN users u ON t.id_user = u.id
    LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    WHERE t.id_transaksi = $id
"));

if (!$trx) {
    die("Transaksi tidak ditemukan");
}

/* Ambil data DETAIL transaksi */
$detail = mysqli_query($connection, "
    SELECT d.*, b.nama_barang
    FROM transaksi_detail d
    JOIN barang b ON d.id_barang = b.id
    WHERE d.id_transaksi = $id
");
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2 class="mb-4">Detail Transaksi #<?= $id ?></h2>

<!-- INFO TRANSAKSI (MASTER) -->
<div class="card mb-4">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4">
        <strong>Tanggal</strong><br>
        <?= $trx['tanggal'] ?>
      </div>
      <div class="col-md-4">
        <strong>Kasir</strong><br>
        <?= htmlspecialchars($trx['username']) ?>
      </div>
      <div class="col-md-4">
        <strong>Pelanggan</strong><br>
        <?= $trx['nama_pelanggan'] ? htmlspecialchars($trx['nama_pelanggan']) : 'Umum' ?>
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-4">
        <strong>Metode Pembayaran</strong><br>
        <?= htmlspecialchars($trx['nama_metode']) ?>
      </div>
      <div class="col-md-4">
        <strong>Total</strong><br>
        Rp<?= number_format($trx['total'],0,',','.') ?>
      </div>
    </div>
  </div>
</div>

<!-- DETAIL BARANG (DETAIL) -->
<div class="card">
  <div class="card-body">

    <h5 class="mb-3">Daftar Barang</h5>

    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="table-light">
          <tr>
            <th>Barang</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($d = mysqli_fetch_assoc($detail)): ?>
          <tr>
            <td><?= htmlspecialchars($d['nama_barang']) ?></td>
            <td>Rp<?= number_format($d['harga'],0,',','.') ?></td>
            <td><?= $d['qty'] ?></td>
            <td>Rp<?= number_format($d['subtotal'],0,',','.') ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end">Total</th>
            <th>Rp<?= number_format($trx['total'],0,',','.') ?></th>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="text-end mt-3">
      <a href="riwayat.php" class="btn btn-secondary">
        Kembali
      </a>
      <a href="struk.php?id=<?= $id ?>" target="_blank" class="btn btn-primary">
        Cetak Struk
      </a>
    </div>

  </div>
</div>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
