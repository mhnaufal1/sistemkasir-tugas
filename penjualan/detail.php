<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('../penjualan/index.php');
$stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$penjualan) redirect('../penjualan/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_lunas'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token.');
    }
    if ($penjualan['status_bayar'] !== 'LUNAS') {
        $updateStmt = mysqli_prepare($connection, "UPDATE `penjualan` SET `status_bayar` = 'LUNAS' WHERE `id` = ?");
        mysqli_stmt_bind_param($updateStmt, "i", $id);
        mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
        $penjualan['status_bayar'] = 'LUNAS';
    }
    redirect($_SERVER['REQUEST_URI']);
}

$details = mysqli_query($connection, "SELECT * FROM `penjualan_detail` WHERE `penjualan_id` = $id");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>
<h2>Detail Penjualan #<?= $penjualan['id'] ?></h2>
<div class="card mb-3">
<div class="card-body">
                    <p><strong>Nomor Bukti:</strong> <?= htmlspecialchars($penjualan['nomor_bukti']) ?></p>
                    <p><strong>Tanggal:</strong> <?= $penjualan['tanggal'] ?></p>
                    <p><strong>Status Bayar:</strong> <span class="badge bg-<?= $penjualan['status_bayar'] === 'aktif' ? 'success' : ($penjualan['status_bayar'] === 'nonaktif' ? 'danger' : 'secondary') ?>"><?= ucfirst(htmlspecialchars($penjualan['status_bayar'])) ?></span></p>
<?php if ($penjualan['status_bayar'] !== 'LUNAS'): ?>
<form method="POST" style="display:inline;">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRFToken()) ?>">
<input type="hidden" name="set_lunas" value="1">
<button type="submit" class="btn btn-success btn-sm mt-2">Set LUNAS</button>
</form>
<?php endif; ?>
</div>
</div>
<div class="d-flex justify-content-between mb-3">
<h3>Daftar Item</h3>
<?php if ($penjualan['status_bayar'] !== 'LUNAS'): ?>
<a href="detailadd.php?penjualan_id=<?= $id ?>" class="btn btn-primary">+ Tambah Item</a>
<?php endif; ?>
</div>
<?php if (mysqli_num_rows($details) > 0): ?>
<table class="table table-striped">
<thead>
<tr>
                            <th>Barang Id</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                            <?php if ($penjualan['status_bayar'] !== 'LUNAS'): ?><th>Aksi</th><?php endif; ?>
</tr>
</thead>
<tbody>
<?php while ($detail = mysqli_fetch_assoc($details)): ?>
<tr>
                        <td><?= htmlspecialchars($detail['barang_id']) ?></td>
                        <td><?= htmlspecialchars($detail['qty']) ?></td>
                        <td class='text-end'><?= number_format((float)($detail['harga'] ?? 0), 0, ',', '.') ?></td>
                        <td class='text-end'><?= number_format((float)($detail['subtotal'] ?? 0), 0, ',', '.') ?></td>

<?php if ($penjualan['status_bayar'] !== 'LUNAS'): ?>
<td>
<a href="detaildelete.php?id=<?= $detail['id'] ?>&master_id=<?=$id;?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">Hapus</a>
</td>
<?php endif; ?>

</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<div class="alert alert-info">Belum ada data detail.</div>
<?php endif; ?>
<a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
