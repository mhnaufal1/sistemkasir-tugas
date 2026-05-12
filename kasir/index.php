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

/* Ambil master data */
$barangResult = mysqli_query($connection, "SELECT * FROM barang ORDER BY nama_barang");
$pelangganResult = mysqli_query($connection, "SELECT * FROM pelanggan");
$metodeResult = mysqli_query($connection, "SELECT * FROM metode_pembayaran WHERE status='Aktif'");

/* Keranjang (SESSION) */
$cart = $_SESSION['cart'] ?? [];

/* Hitung total */
$total = 0;
foreach ($cart as $item) {
    $total += $item['subtotal'];
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2 class="mb-4">KasirMart – Transaksi</h2>

<div class="card mb-4">
  <div class="card-body">

    <!-- FORM MASTER -->
    <form action="simpan.php" method="post">

      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Pelanggan</label>
          <select name="id_pelanggan" class="form-select">
            <option value="">Umum</option>
            <?php while ($p = mysqli_fetch_assoc($pelangganResult)): ?>
              <option value="<?php echo $p['id_pelanggan']; ?>">
                <?php echo htmlspecialchars($p['nama_pelanggan']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Metode Pembayaran</label>
          <select name="id_metode" class="form-select" required>
            <?php while ($m = mysqli_fetch_assoc($metodeResult)): ?>
              <option value="<?php echo $m['id_metode']; ?>">
                <?php echo htmlspecialchars($m['nama_metode']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <!-- FORM DETAIL -->
      <div class="row align-items-end mb-3">
        <div class="col-md-6">
          <label class="form-label">Barang</label>
          <select name="id_barang" class="form-select" form="addItemForm" required>
            <?php while ($b = mysqli_fetch_assoc($barangResult)): ?>
              <option
                value="<?php echo $b['id']; ?>"
                data-harga="<?php echo $b['harga']; ?>"
              >
                <?php
                  echo htmlspecialchars($b['nama_barang']) .
                       ' - Rp' . number_format($b['harga'], 0, ',', '.');
                ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label">Qty</label>
          <input type="number" name="qty" class="form-control"
                 value="1" min="1" form="addItemForm">
        </div>

        <div class="col-md-2">
          <button type="submit" class="btn btn-success w-100" form="addItemForm">
            + Tambah
          </button>
        </div>
      </div>

      <!-- TABEL DETAIL -->
      <div class="table-responsive mb-3">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Barang</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($cart)): ?>
              <tr>
                <td colspan="5" class="text-center text-muted">
                  Belum ada barang ditambahkan
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($cart as $key => $item): ?>
              <tr>
                <td><?php echo htmlspecialchars($item['nama']); ?></td>
                <td>Rp<?php echo number_format($item['harga'],0,',','.'); ?></td>
                <td><?php echo $item['qty']; ?></td>
                <td>Rp<?php echo number_format($item['subtotal'],0,',','.'); ?></td>
                <td>
                  <a href="hapus_item.php?key=<?php echo $key; ?>"
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('Hapus item ini?')">
                     Hapus
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- TOTAL -->
      <div class="row">
        <div class="col-md-4 ms-auto">
          <label class="form-label">Total</label>
          <input type="text" class="form-control"
                 value="Rp<?php echo number_format($total,0,',','.'); ?>"
                 readonly>
        </div>
      </div>

      <div class="text-end mt-3">
        <button type="submit"
                class="btn btn-primary"
                <?php echo empty($cart) ? 'disabled' : ''; ?>>
          Simpan Transaksi
        </button>
      </div>

    </form>
  </div>
</div>

<!-- FORM TAMBAH ITEM (HIDDEN) -->
<form action="tambah_item.php" method="post" id="addItemForm"></form>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
